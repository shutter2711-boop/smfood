<?php
require_once 'check_auth.php';
require_once 'db.php';

$is_manager = ($_SESSION['role'] === 'admin'); // เช็คว่าเป็นผู้จัดการไหม
$products = $pdo->query("SELECT * FROM products ORDER BY product_code ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>เช็คสินค้า - สุมาลี ฟู๊ด</title>
    <link href="https://fonts.googleapis.com/css2?family=Anuphan:wght@400;600;700&family=Sarabun:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Sarabun', sans-serif; background-color: #f5f6f8; margin: 0; display: flex; }
        .main-content { margin-left: 260px; flex-grow: 1; padding: 40px; box-sizing: border-box; min-height: 100vh; }
        .content-card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.03); }
        
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 14px 15px; text-align: left; border-bottom: 1px solid #edf2f7; font-size: 15px; }
        th { background: #f8f9fa; color: #6B1D4F; font-weight: 600; }
        tr:hover { background-color: #fafbfc; }
        
        .btn-edit { color: #D97706; text-decoration: none; font-size: 18px; margin-right: 15px; }
        .btn-delete { color: #EF4444; text-decoration: none; font-size: 18px; border: none; background: none; cursor: pointer; }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>
    <div class="main-content">
        <h1 style="font-family: 'Anuphan'; color:#6B1D4F; margin-bottom: 25px;"><i class="fa-solid fa-boxes-stacked"></i> รายการสินค้าคงคลัง</h1>
        <div class="content-card">
            <table>
                <thead>
                    <tr>
                        <th>รหัสสินค้า</th>
                        <th>ชื่อสินค้า</th>
                        <th>ราคาทุน</th>
                        <th>ราคาขาย</th>
                        <th>คงเหลือ</th>
                        <?php if ($is_manager): ?>
                            <th style="text-align: center;">จัดการ</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $row): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($row['product_code']); ?></strong></td>
                            <td><?php echo htmlspecialchars($row['product_name']); ?></td>
                            <td>฿<?php echo number_format($row['cost_price'],2); ?></td>
                            <td>฿<?php echo number_format($row['selling_price'],2); ?></td>
                            <td style="font-weight:bold;"><?php echo number_format($row['stock_qty']); ?> ชิ้น</td>
                            
                            <?php if ($is_manager): ?>
                                <td style="text-align: center;">
                                    <a href="edit_product.php?id=<?php echo $row['id']; ?>" class="btn-edit" title="แก้ไขสินค้า"><i class="fa-solid fa-pen-to-square"></i></a>
                                    <a href="delete_product.php?id=<?php echo $row['id']; ?>" class="btn-delete" title="ลบสินค้า" onclick="return confirm('คุณแน่ใจหรือไม่ว่าต้องการลบสินค้าชิ้นนี้ออกจากคลัง?');"><i class="fa-solid fa-trash"></i></a>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>