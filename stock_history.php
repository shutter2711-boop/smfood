<?php
require_once 'check_auth.php';
require_admin(); // 🔒 ล็อกสิทธิ์เฉพาะแอดมิน
require_once 'db.php';

// ดึงข้อมูลประวัติการเบิกและเชื่อมตารางสินค้าเพื่อให้แสดงชื่อสินค้าและรหัสสินค้าได้ด้วย
try {
    $sql = "
        SELECT m.*, p.product_code, p.product_name 
        FROM stock_movements m 
        INNER JOIN products p ON m.product_id = p.id 
        ORDER BY m.created_at DESC 
        LIMIT 100
    ";
    $logs = $pdo->query($sql)->fetchAll();
} catch (PDOException $e) {
    die("เกิดข้อผิดพลาดในการดึงข้อมูลประวัติ: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ประวัติการเข้า-ออก - สุมาลี ฟู๊ด</title>
    <link href="https://fonts.googleapis.com/css2?family=Anuphan:wght@400;600;700&family=Sarabun:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Sarabun', sans-serif; background-color: #f5f6f8; margin: 0; display: flex; }
        
        .main-content { margin-left: 260px; flex-grow: 1; padding: 40px; min-height: 100vh; box-sizing: border-box; }
        .header-title { font-family: 'Anuphan', sans-serif; font-size: 28px; color: #6B1D4F; margin-bottom: 25px; }
        
        .content-card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #f8f9fa; color: #6B1D4F; padding: 14px 15px; text-align: left; border-bottom: 2px solid #edf2f7; font-weight: 600; font-size: 15px; }
        td { padding: 14px 15px; border-bottom: 1px solid #edf2f7; font-size: 15px; color: #333; }
        tr:hover { background-color: #fafbfc; }
        
        .badge-out { color: #EF4444; background: #FEE2E2; padding: 4px 10px; border-radius: 20px; font-size: 13px; font-weight: bold; display: inline-block; }
        .text-danger { color: #EF4444; font-weight: bold; }
    </style>
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <h1 class="header-title"><i class="fa-solid fa-clock-rotate-left"></i> ประวัติการเคลื่อนไหวสต๊อกสินค้า</h1>
        
        <div class="content-card">
            <table>
                <thead>
                    <tr>
                        <th style="width: 15%;">วัน-เวลา</th>
                        <th style="width: 35%;">รายการสินค้า</th>
                        <th style="width: 10%;">ประเภท</th>
                        <th style="width: 10%;">จำนวน</th>
                        <th style="width: 30%;">ผู้ทำรายการ / หมายเหตุ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($logs) > 0): ?>
                        <?php foreach ($logs as $row): ?>
                            <tr>
                                <td><i class="fa-regular fa-calendar-days"></i> <?php echo date('d/m/Y H:i', strtotime($row['created_at'])); ?> น.</td>
                                <td>
                                    <strong>[<?php echo htmlspecialchars($row['product_code']); ?>]</strong> 
                                    <?php echo htmlspecialchars($row['product_name']); ?>
                                </td>
                                <td><span class="badge-out">เบิกออก</span></td>
                                <td class="text-danger">- <?php echo number_format($row['quantity']); ?> ชิ้น</td>
                                <td><i class="fa-solid fa-user-tag" style="color: #6B1D4F;"></i> <?php echo htmlspecialchars($row['notes']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align: center; color: #888; padding: 40px;">
                                <i class="fa-solid fa-box-open" style="font-size: 30px; margin-bottom: 10px; display: block; color: #ccc;"></i>
                                ยังไม่มีประวัติการทำรายการเบิกสินค้าในระบบคลังสินค้า
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>