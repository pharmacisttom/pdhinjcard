<?php

/**
 * Universal URL & Asset Helper Functions
 * Supports both standard URLs and Query-string routing without mod_rewrite
 */

if (!function_exists('url')) {
    function url($path = '') {
        $path = '/' . ltrim($path, '/');
        if ($path === '/' || $path === '') {
            return '/pdhinjcard/index.php';
        }
        return '/pdhinjcard/index.php?r=' . $path;
    }
}

if (!function_exists('asset')) {
    function asset($path = '') {
        $path = '/' . ltrim($path, '/');
        return '/pdhinjcard/public' . $path;
    }
}
