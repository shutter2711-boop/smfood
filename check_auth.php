<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ถ้ายังไม่ได้ล็อกอิน ให้ดีดไปหน้า login.php
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href='login.php';</script>";
    exit();
}

// ฟังก์ชันล็อกหน้าสำหรับผู้จัดการ (Admin) เท่านั้น
function require_admin() {
    if ($_SESSION['role'] !== 'admin') {
        echo "<script>alert('เฉพาะผู้จัดการเท่านั้นที่มีสิทธิ์จัดการในหน้านี้ครับ'); window.location.href='index.php';</script>";
        exit();
    }
}
?>