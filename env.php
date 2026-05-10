<?php

// cơ sở dữ liệu
const HOST      = "localhost";
const DBNAME    = "wd20203";
const USERNAME  = "root";
const PASSWORD  = "";
const PORT      = 3306;


// thư mục gốc

const ROOT_DIR = __DIR__ . "/";

// đƯỜNG DẪN WEBSITE

const ROOT_URL = "http://localhost/DA1_WD20203/";
// Đường dẫn website đến admin
const ADMIN_URL = ROOT_URL . "admin/";

define('ADMIN_ASSET', ROOT_URL . 'assets/');

try {
    $conn = new PDO(
        "mysql:host=" . HOST . ";dbname=" . DBNAME . ";port=" . PORT . ";charset=utf8",
        USERNAME,
        PASSWORD
    );
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Kết nối database thất bại: " . $e->getMessage());
}