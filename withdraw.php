<?php
require_once 'check_auth.php';
require_admin(); // ล็อกสิทธิ์ Admin
require_once 'db.php';

$success = ''; $error = '';

// ดึงรายชื่อสินค้ามาใส่ Dropdown
$products_list = $pdo->query("SELECT id, product_code, product_name, stock_qty FROM products ORDER BY product_code ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_id = intval($_POST['product_id']);
    $withdraw_qty = intval($_POST['withdraw_qty']);
    $notes = trim($_POST['notes']);

    // เช็คจำนวนสินค้าในคลังก่อนเบิก
    $stmt_check = $pdo->prepare("SELECT stock_qty, product_name FROM products WHERE id = :id");
    $stmt_check->execute(['id' => $product_id]);
    $product = $stmt_check->fetch();

    if ($product['stock_qty'] < $withdraw_qty) {
        $error = "สต๊อกไม่พอ! '{$product['product_name']}' เหลือแค่ {$product['stock_qty']} ชิ้น";
    } else {
        try {
            $pdo->beginTransaction();

            // 1. หักยอดสต๊อกสินค้า
            $stmt_update = $pdo->prepare("UPDATE products SET stock_qty = stock_qty - :qty WHERE id = :id");
            $stmt_update->execute(['qty' => $withdraw_qty, 'id' => $product_id]);

            // 2. บันทึกประวัติเคลื่อนไหว (เก็บประวัติพนักงานที่ล็อกอินอยู่ด้วย)
            $log_notes = $_SESSION['fullname'] . " เบิกออก: " . $notes;
            $stmt_log = $pdo->prepare("INSERT INTO stock_movements (product_id, action_type, quantity, notes) VALUES (:id, 'OUT', :qty, :notes)");
            $stmt_log->execute(['id' => $product_id, 'qty' => $withdraw_qty, 'notes' => $log_notes]);

            $pdo->commit();
            $success = "ตัดสต๊อกและบันทึกประวัติเรียบร้อยแล้ว!";
            
            // รีเฟรชรายชื่อสินค้าใหม่
            $products_list = $pdo->query("SELECT id, product_code, product_name, stock_qty FROM products ORDER BY product_code ASC")->fetchAll();
        } catch (PDOException $e) {
            $pdo->rollBack();
            $error = "เกิดข้อผิดพลาด: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>เบิกสินค้า - สุมาลี ฟู๊ด</title>
    <link href="https://fonts.googleapis.com/css2?family=Anuphan:wght@400;600;700&family=Sarabun:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { font-family: 'Sarabun', sans-serif; background-color: #f5f6f8; margin: 0; display: flex; }
        .main-content { margin-left: 260px; flex-grow: 1; padding: 40px; box-sizing: border-box; }
        .form-card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.03); max-width: 600px; border-top: 5px solid #EF4444; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: bold; }
        .form-control { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; font-family: 'Sarabun'; }
        .btn-submit { background-color: #EF4444; color: white; padding: 12px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; width: 100%; font-size: 16px; }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>
    <div class="main-content">
        <h1 style="font-family: 'Anuphan'; color: #EF4444; margin-bottom: 25px;"><i class="fa-solid fa-dolly"></i> เบิกสินค้าออกจากคลัง (ตัดสต๊อก)</h1>
        <div class="form-card">
            <?php if ($success): ?><div style="color:green; margin-bottom:15px; font-weight:bold;"><?php echo $success; ?></div><?php endif; ?>
            <?php if ($error): ?><div style="color:red; margin-bottom:15px; font-weight:bold;"><?php echo $error; ?></div><?php endif; ?>
            <form method="POST">
                <div class="form-group">
                    <label>เลือกสินค้าในคลัง</label>
                    <select name="product_id" class="form-control" required>
                        <option value="" disabled selected>-- เลือกสินค้า --</option>
                        <?php foreach ($products_list as $item): ?>
                            <option value="<?php echo $item['id']; ?>">
                                [<?php echo htmlspecialchars($item['product_code']); ?>] <?php echo htmlspecialchars($item['product_name']); ?> (เหลือ: <?php echo $item['stock_qty']; ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>จำนวนที่เบิก (ชิ้น)</label>
                    <input type="number" name="withdraw_qty" class="form-control" min="1" required>
                </div>
                <div class="form-group">
                    <label>หมายเหตุ / รายละเอียดการเบิก</label>
                    <input type="text" name="notes" class="form-control" placeholder="เช่น นำส่งหน้าโรงงานเตา 1" required>
                </div>
                <button type="submit" class="btn-submit"><i class="fa-solid fa-check-circle"></i> ยืนยันการตัดสต๊อก</button>
            </form>
        </div>
    </div>
</body>
</html>