# PDH Injection Card

ระบบบัตรฉีดยาตามนัด (Injection Appointment Management System) สำหรับโรงพยาบาลปลวกแดง

## Features
- เชื่อมต่อข้อมูลผู้ป่วยจากระบบ HIS (Himpro) 
- สร้างตารางนัดฉีดยาอัตโนมัติ (คำนวณวันนัดตามความถี่)
- ระบบปฏิทินแสดงนัดหมาย (FullCalendar)
- บันทึกประวัติการฉีดและจัดการผู้ป่วยขาดนัด (No Show)
- พิมพ์บัตรนัดฉีดยาขนาด A5 (สร้างไฟล์ PDF)
- ระบบบัญชียาฉีด (Drug Injection Master)
- รายงานสถิติและ Audit Log

## Requirements
- PHP 8.2+
- MySQL / MariaDB
- Composer (สำหรับติดตั้ง mPDF และ QRCode library)
- Web Server (Apache/Nginx) พร้อมรองรับ URL Rewriting

## Installation & Setup

1. **Clone or Extract files** ไปที่ root document ของ web server (เช่น `htdocs/pdhinjcard`)
2. **Database Setup**: 
   - นำเข้าไฟล์ SQL จาก `database/pdh_injection.sql` เข้าสู่ฐานข้อมูล (เช่น สร้างฐานข้อมูลชื่อ `pdhinjcard`)
3. **Environment Configuration**:
   - แก้ไขไฟล์ `config/database.php`
     - ส่วน `app`: ใส่ข้อมูลเชื่อมต่อกับฐานข้อมูลของระบบนี้
     - ส่วน `himpro`: ใส่ข้อมูลเชื่อมต่อกับ HIS Himpro (Read-only)
   - แก้ไขไฟล์ `config/app.php` ให้ตรงกับ Base URL ที่ใช้งาน
4. **Composer Dependencies**:
   - รันคำสั่งต่อไปนี้ในโฟลเดอร์ root ของโปรเจค เพื่อติดตั้ง Library ที่จำเป็น
   ```bash
   composer require mpdf/mpdf chillerlan/php-qrcode
   ```
5. **Folder Permissions**:
   - โฟลเดอร์ `storage/` และโฟลเดอร์ย่อยข้างใน ต้องกำหนดสิทธิ์ให้ Web Server สามารถเขียนได้ (Write permission)

## Default Admin User
- **Username**: `admin`
- **Password**: `password123`
*(กรุณาเปลี่ยนรหัสผ่านทันทีเมื่อเริ่มใช้งานจริง)*

## Himpro Integration (TODO)
ขณะนี้ `app/Services/HimproAdapter.php` เป็น Mock Adapter สำหรับทดสอบ
ในการใช้งานจริงกับระบบของโรงพยาบาล ให้แก้ไขคำสั่ง SQL ภายใน Class `HimproAdapter` ให้ดึงข้อมูลจากตารางจริงของ Himpro Database

## Security Recommendations
- ห้ามนำไฟล์ระบบไว้ใน directory ที่อนุญาตให้ listing ได้ (แก้ไขโดยใช้ `.htaccess` ซึ่งเตรียมไว้ให้แล้ว)
- ใช้รหัสผ่านที่รัดกุมสำหรับ Database User
- User สำหรับ HIS Himpro ต้องถูกจำกัดสิทธิ์ให้เป็น **Read-only** เท่านั้น

---
*Developed as per Pluakdaeng Hospital Requirements*
