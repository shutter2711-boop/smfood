<?php
require_once 'check_auth.php';
require_once 'db.php';

$role = $_SESSION['role'];
$is_manager = ($role === 'admin');
$is_boss = ($role === 'boss');

// สิทธิ์ที่สามารถดูตัวเลขการเงินได้ (ให้ทั้งผู้จัดการ และ ประธานบริษัท เห็นได้)
$can_see_finance = ($is_manager || $is_boss);

// ดึงรายการสินค้าทั้งหมด
$products = $pdo->query("SELECT * FROM products ORDER BY product_code ASC")->fetchAll();

// คำนวณตัวเลขทางการเงิน
$total_cost = 0; $total_value = 0; $total_profit = 0;
if ($can_see_finance) {
    $finance = $pdo->query("SELECT SUM(cost_price*stock_qty) as cost, SUM(selling_price*stock_qty) as value FROM products")->fetch();
    $total_cost = $finance['cost'] ?? 0;
    $total_value = $finance['value'] ?? 0;
    $total_profit = $total_value - $total_cost;
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>แดชบอร์ด - สุมาลี ฟู๊ด</title>
    <link href="https://fonts.googleapis.com/css2?family=Anuphan:wght@400;600;700&family=Sarabun:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Sarabun', sans-serif; background-color: #f5f6f8; margin: 0; display: flex; }
        .main-content { margin-left: 260px; flex-grow: 1; padding: 40px; min-height: 100vh; box-sizing: border-box; }
        .header-title { font-family: 'Anuphan', sans-serif; font-size: 28px; color: #6B1D4F; margin-bottom: 25px; }
        .finance-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px; }
        .finance-card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.02); border-bottom: 4px solid #6B1D4F; }
        .card-title { font-size: 14px; color: #888; margin-bottom: 8px; font-weight: 600; }
        .amount { font-family: 'Anuphan'; font-size: 24px; font-weight: bold; color: #6B1D4F; }
        .content-card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.02); }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 14px 15px; text-align: left; border-bottom: 1px solid #edf2f7; font-size: 15px; }
        th { background: #f8f9fa; color: #6B1D4F; font-weight: 600; }
        tr:hover { background-color: #fafbfc; }
        .text-cost { color: #6B1D4F; font-weight: 500; }
        .text-sell { color: #6FB134; font-weight: 500; }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>
    <div class="main-content">
        <h1 class="header-title">แดชบอร์ดสรุปยอดคลังสินค้า</h1>
        
        <?php if ($can_see_finance): ?>
            <div class="finance-grid">
                <div class="finance-card">
                    <div class="card-title"><i class="fa-solid fa-wallet"></i> มูลค่าต้นทุนรวมในคลัง</div>
                    <div class="amount">฿ <?php echo number_format($total_cost, 2); ?></div>
                </div>
                <div class="finance-card">
                    <div class="card-title"><i class="fa-solid fa-money-bill-wave"></i> มูลค่าราคาขายรวม</div>
                    <div class="amount">฿ <?php echo number_format($total_value, 2); ?></div>
                </div>
                <div class="finance-card" style="border-bottom-color:#6FB134;">
                    <div class="card-title" style="color:#6FB134;"><i class="fa-solid fa-coins"></i> คาดการณ์กำไรสุทธิ</div>
                    <div class="amount" style="color:#6FB134;">฿ <?php echo number_format($total_profit, 2); ?></div>
                </div>
            </div>
        <?php endif; ?>

        <div class="content-card">
            <h3 style="font-family: 'Anuphan'; color: #6B1D4F;"><i class="fa-solid fa-list-ol"></i> จำนวนรายการสินค้าคงเหลือ</h3>
            <table>
                <thead>
                    <tr>
                        <th>รหัสสินค้า</th>
                        <th>ชื่อสินค้า / รายการ</th>
                        <?php if ($can_see_finance): ?>
                            <th>ราคาทุน</th>
                        <?php endif; ?>
                        <th>ราคาขาย</th>
                        <th>จำนวนคงเหลือ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $row): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($row['product_code']); ?></strong></td>
                            <td><?php echo htmlspecialchars($row['product_name']); ?></td>
                            <?php if ($can_see_finance): ?>
                                <td class="text-cost">฿<?php echo number_format($row['cost_price'], 2); ?></td>
                            <?php endif; ?>
                            <td class="text-sell">฿<?php echo number_format($row['selling_price'], 2); ?></td>
                            <td><span style="font-weight:bold;"><?php echo number_format($row['stock_qty']); ?> ชิ้น</span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>