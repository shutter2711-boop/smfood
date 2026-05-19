<?php
require_once 'check_auth.php';
require_admin(); 
require_once 'db.php';

$success = ''; $error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_code = trim($_POST['product_code']);
    $product_name = trim($_POST['product_name']);
    $cost_price = floatval($_POST['cost_price']);
    $selling_price = floatval($_POST['selling_price']);
    $stock_qty = intval($_POST['stock_qty']);
    $product_unit = $_POST['product_unit'];

    $stmt_check = $pdo->prepare("SELECT id FROM products WHERE product_code = :code");
    $stmt_check->execute(['code' => $product_code]);
    
    if ($stmt_check->rowCount() > 0) {
        $error = "รหัสสินค้านี้มีในระบบแล้ว กรุณาใช้รหัสอื่นครับ";
    } else {
        try {
            $sql = "INSERT INTO products (product_code, product_name, cost_price, selling_price, stock_qty, product_unit) 
                    VALUES (:code, :name, :cost, :sell, :qty, :unit)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'code' => $product_code,
                'name' => $product_name,
                'cost' => $cost_price,
                'sell' => $selling_price,
                'qty' => $stock_qty,
                'unit' => $product_unit
            ]);
            $success = "เพิ่มสินค้าใหม่เข้าคลังเรียบร้อยแล้ว!";
        } catch (PDOException $e) {
            $error = "เกิดข้อผิดพลาด: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>เพิ่มสินค้า - สุมาลี ฟู๊ด</title>
    <link href="https://fonts.googleapis.com/css2?family=Anuphan:wght@400;600;700&family=Sarabun:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Sarabun', sans-serif; background-color: #f5f6f8; margin: 0; display: flex; }
        .main-content { margin-left: 260px; flex-grow: 1; padding: 40px; box-sizing: border-box; }
        
        /* สไตล์กล่องหมายเหตุคำแนะนำ (Help Card) */
        .help-card { background-color: #FFFBEB; border-left: 5px solid #D97706; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.02); max-width: 600px; margin-bottom: 25px; color: #92400E; }
        .help-card h3 { font-family: 'Anuphan'; font-size: 16px; margin-bottom: 8px; display: flex; align-items: center; gap: 8px; }
        .help-card ul { margin-left: 20px; font-size: 14px; line-height: 1.6; }
        
        .form-card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.03); max-width: 600px; border-top: 5px solid #6FB134; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: bold; }
        .form-control { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; font-family: 'Sarabun'; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .btn-submit { background-color: #6FB134; color: white; padding: 12px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; width: 100%; font-size: 16px; }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>
    <div class="main-content">
        <h1 style="font-family: 'Anuphan'; color: #6B1D4F; margin-bottom: 25px;"><i class="fa-solid fa-plus-circle"></i> เพิ่มสินค้าใหม่</h1>
        
        <div class="help-card">
            <h3><i class="fa-solid fa-lightbulb"></i> คำแนะนำ: กรณีสินค้าชนิดเดียวกันแต่มีหลายราคา/หลายขนาด</h3>
            <p style="font-size: 14px; margin-bottom: 5px; font-weight: 600;">เพื่อการคำนวณยอดเงินและสต๊อกที่ถูกต้อง ให้แยกบันทึกโดยใส่วงเล็บต่อท้ายชื่อสินค้า ดังนี้:</p>
            <ul>
                <li><strong>แยกตามขนาด/น้ำหนัก:</strong> กระเทียมเจียว (ถุง 500g), กระเทียมเจียว (ถุง 1kg)</li>
                <li><strong>แยกตามเกรดสินค้า:</strong> หอมเจียว (เกรด A), หอมเจียว (เกรด B ปนแป้ง)</li>
                <li><strong>แยกตามล็อตต้นทุน:</strong> หากกระเทียมสดปรับราคา ให้ระบุล็อต เช่น กระเทียมเจียว (ล็อต พ.ค. 69)</li>
            </ul>
        </div>

        <div class="form-card">
            <?php if ($success): ?><div style="color:green; margin-bottom:15px; font-weight:bold;"><?php echo $success; ?></div><?php endif; ?>
            <?php if ($error): ?><div style="color:red; margin-bottom:15px; font-weight:bold;"><?php echo $error; ?></div><?php endif; ?>
            <form method="POST">
                <div class="form-group">
                    <label>รหัสสินค้า</label>
                    <input type="text" name="product_code" class="form-control" required placeholder="เช่น GAR-A-1KG">
                </div>
                <div class="form-group">
                    <label>ชื่อสินค้า</label>
                    <input type="text" name="product_name" class="form-control" required placeholder="เช่น กระเทียมเจียว (เกรด A - 1 กก.)">
                </div>
                <div class="grid-2">
                    <div class="form-group">
                        <label>ต้นทุน (บาท)</label>
                        <input type="number" step="0.01" name="cost_price" class="form-control" required placeholder="0.00">
                    </div>
                    <div class="form-group">
                        <label>ราคาขาย (บาท)</label>
                        <input type="number" step="0.01" name="selling_price" class="form-control" required placeholder="0.00">
                    </div>
                </div>
                <div class="grid-2">
                    <div class="form-group">
                        <label>จำนวนเริ่มต้น</label>
                        <input type="number" name="stock_qty" class="form-control" required placeholder="0">
                    </div>
                    <div class="form-group">
                        <label>หน่วยนับสินค้า</label>
                        <select name="product_unit" class="form-control" required>
                            <option value="ชิ้น">ชิ้น</option>
                            <option value="กิโลกรัม (กก.)">กิโลกรัม (กก.)</option>
                            <option value="ตัน">ตัน</option>
                            <option value="ถุง">ถุง</option>
                            <option value="กล่อง">กล่อง</option>
                            <option value="ลัง">ลัง</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn-submit"><i class="fa-solid fa-save"></i> บันทึกข้อมูลสินค้า</button>
            </form>
        </div>
    </div>
</body>
</html>