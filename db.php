<?php
// แก้ไขข้อมูลให้ตรงกับที่โฮสติ้งจริงให้มาครับ
$host = 'localhost'; // บางโฮสติ้งอาจต้องใช้เลข IP หรือ localhost ตามเดิม
$db   = 'ชื่อฐานข้อมูลบนโฮสติ้ง'; // เปลี่ยนตรงนี้
$user = 'ชื่อผู้ใช้ฐานข้อมูลบนโฮสติ้ง'; // เปลี่ยนตรงนี้
$pass = 'รหัสผ่านฐานข้อมูลบนโฮสติ้ง'; // เปลี่ยนตรงนี้
$charset = 'utf8mb4';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=$charset", $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (\PDOException $e) {
    die("เชื่อมต่อฐานข้อมูลล้มเหลว: " . $e->getMessage());
}
?>