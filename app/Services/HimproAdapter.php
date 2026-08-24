<?php

namespace App\Services;

use PDO;

class HimproAdapter {
    private $pdo;

    public function __construct() {
        $config = require __DIR__ . '/../../config/database.php';
        $dbConfig = $config['himpro'];
        $dsn = "mysql:host={$dbConfig['host']};charset={$dbConfig['charset']}";
        // Note: We don't specify dbname in DSN because we query across 'pt' and 'opd' databases.
        $this->pdo = new PDO($dsn, $dbConfig['user'], $dbConfig['pass']);
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $this->pdo->exec("SET NAMES {$dbConfig['charset']}");
    }

    private function decodeThai($str) {
        if (!$str) return "";
        if (preg_match('//u', $str)) return $str;
        $decoded = @iconv("TIS-620", "UTF-8//IGNORE", $str);
        if (!$decoded) $decoded = @iconv("Windows-874", "UTF-8//IGNORE", $str);
        return $decoded ? $decoded : $str;
    }

    private function mapPatient($row) {
        if (!$row) return null;
        return [
            'hn' => $row['hn'],
            'cid' => $row['cardid'],
            'prefix' => $this->decodeThai($row['pttitle']),
            'fname' => $this->decodeThai($row['ptfname']),
            'lname' => $this->decodeThai($row['ptlname']),
            'dob' => $row['ptdob'],
            'phone' => $row['ptphone']
        ];
    }

    public function searchPatient($keyword) {
        $keyword = $this->decodeThai($keyword); // In case it's utf8, we might need to convert it to TIS-620 for querying?
        // Actually, since SET NAMES tis620 is used, PDO might handle it, or we should encode it.
        $keywordTis = @iconv("UTF-8", "TIS-620//IGNORE", $keyword);
        if (!$keywordTis) $keywordTis = $keyword;

        $stmt = $this->pdo->prepare("
            SELECT hn, cardid, pttitle, ptfname, ptlname, ptdob, ptphone 
            FROM pt.pt 
            WHERE hn LIKE :kw 
               OR cardid LIKE :kw 
               OR ptfname LIKE :kw_tis 
               OR ptlname LIKE :kw_tis
               OR CONCAT(ptfname, ' ', ptlname) LIKE :kw_tis
            ORDER BY hn DESC
            LIMIT 50
        ");
        $stmt->execute([
            'kw' => '%' . $keyword . '%',
            'kw_tis' => '%' . trim($keywordTis) . '%'
        ]);
        
        $results = [];
        while ($row = $stmt->fetch()) {
            $results[] = $this->mapPatient($row);
        }
        return $results;
    }

    public function getPatientByHN($hn) {
        $stmt = $this->pdo->prepare("SELECT hn, cardid, pttitle, ptfname, ptlname, ptdob, ptphone FROM pt.pt WHERE hn = :hn LIMIT 1");
        $stmt->execute(['hn' => $hn]);
        return $this->mapPatient($stmt->fetch());
    }

    public function getPatientByCID($cid) {
        $stmt = $this->pdo->prepare("SELECT hn, cardid, pttitle, ptfname, ptlname, ptdob, ptphone FROM pt.pt WHERE cardid = :cid LIMIT 1");
        $stmt->execute(['cid' => $cid]);
        return $this->mapPatient($stmt->fetch());
    }

    public function getLatestVisit($hn) {
        $stmt = $this->pdo->prepare("
            SELECT regdate as vstdate, timereg as vsttime, doctor, clinic as department, docno as vn 
            FROM opd.opd 
            WHERE hn = :hn 
            ORDER BY regdate DESC, timereg DESC 
            LIMIT 1
        ");
        $stmt->execute(['hn' => $hn]);
        $row = $stmt->fetch();
        if (!$row) return null;

        return [
            'vn' => $row['vn'] ?? date('ymd').'00001',
            'vstdate' => $row['vstdate'],
            'vsttime' => $row['vsttime'],
            'department' => $this->decodeThai($row['department']),
            'doctor' => $this->decodeThai($row['doctor'])
        ];
    }

    public function getDrugAllergy($hn) {
        $stmt = $this->pdo->prepare("SELECT listname, symptom, typestage FROM pt.ptallergy WHERE hn = :hn");
        $stmt->execute(['hn' => $hn]);
        $results = [];
        while ($row = $stmt->fetch()) {
            $results[] = [
                'agent' => $this->decodeThai($row['listname']),
                'symptom' => $this->decodeThai($row['symptom']),
                'severity' => $this->decodeThai($row['typestage'])
            ];
        }
        return $results;
    }

    public function getCurrentMedication($hn) {
        return [];
    }

    public function getInjectionOrders($hn) {
        return [];
    }

    public function getDoctorOrder($vn) {
        return [];
    }

    public function searchDrugFromHIS($keyword) {
        $keyword = $this->decodeThai($keyword);
        $keywordTis = @iconv("UTF-8", "TIS-620//IGNORE", $keyword);
        if (!$keywordTis) $keywordTis = $keyword;

        // In itemlist, Name is trade/generic name, itemcode is the code
        $stmt = $this->pdo->prepare("
            SELECT itemcode, Name as name, strength, dosage_form, unit 
            FROM hos.itemlist 
            WHERE (itemcode LIKE :kw OR Name LIKE :kw_tis OR Name LIKE :kw) 
            AND no_use != 1 
            LIMIT 20
        ");
        
        $kw = '%' . $keyword . '%';
        $kw_tis = '%' . $keywordTis . '%';
        
        $stmt->execute([
            'kw' => $kw,
            'kw_tis' => $kw_tis
        ]);
        
        $results = [];
        while ($row = $stmt->fetch()) {
            $results[] = [
                'id' => $row['itemcode'],
                'text' => $this->decodeThai($row['name']) . ' ' . $this->decodeThai($row['strength']),
                'drug_code' => $row['itemcode'],
                'name' => $this->decodeThai($row['name']),
                'strength' => $this->decodeThai($row['strength']),
                'dosage_form' => $this->decodeThai($row['dosage_form']),
                'unit' => $this->decodeThai($row['unit'])
            ];
        }
        return $results;
    }
}
