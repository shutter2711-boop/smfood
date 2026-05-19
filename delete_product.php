<?php
require_once 'check_auth.php';
require_admin(); // 🔒 ล็อกเฉพาะผู้จัดการ
require_once 'db.php';

$id = $_GET['id'] ?? 0;

if ($id > 0) {
    try {
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = :id");
        $stmt->execute(['id' => $id]);
        echo "<script>alert('ลบสินค้าออกจากคลังเรียบร้อยแล้วครับ'); window.location.href='check_product.php';</script>";
    } catch (PDOException $e) {
        echo "<script>alert('ไม่สามารถลบสินค้านี้ได้ เนื่องจากมีการเชื่อมโยงประวัติการเบิกสินค้าอยู่ครับ'); window.location.href='check_product.php';</script>";
    }
} else {
    header("Location: check_product.php");
}
exit();
?>