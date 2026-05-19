<?php
require_once 'check_auth.php';
require_admin(); // 🔒 ล็อกเฉพาะผู้จัดการ
require_once 'db.php';

$success = ''; $error = '';
$id = $_GET['id'] ?? 0;

// ดึงข้อมูลสินค้าเดิมมาแสดงในฟอร์มตอนเปิดหน้าเว็บครั้งแรก
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id");
$stmt->execute(['id' => $id]);
$product = $stmt->fetch();

if (!$product) {
    die("ไม่พบข้อมูลสินค้าชิ้นนี้ในระบบครับ");
}

// ⬇️ โค้ดชุดที่พี่ถามหา จะอยู่ตรงบล็อกเงื่อนไขนี้ครับ (เมื่อมีการกดปุ่มบันทึกแก้ไข)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_name = trim($_POST['product_name']);
    $cost_price = floatval($_POST['cost_price']);
    $selling_price = floatval($_POST['selling_price']);
    $stock_qty = intval($_POST['stock_qty']);
    $product_unit = $_POST['product_unit']; // บรรทัดที่ 1: รับค่าหน่วยนับจากฟอร์ม

    try {
        // บรรทัดที่ 2: คำสั่ง SQL ที่ปรับปรุงให้รองรับการ Update หน่วยนับ (product_unit)
        $sql = "UPDATE products SET product_name = :name, cost_price = :cost, selling_price = :sell, stock_qty = :qty, product_unit = :unit WHERE id = :id";
        $stmt_update = $pdo->prepare($sql);
        $stmt_update->execute([
            'name' => $product_name,
            'cost' => $cost_price,
            'sell' => $selling_price,
            'qty' => $stock_qty,
            'unit' => $product_unit,
            'id' => $id
        ]);
        
        $success = "อัปเดตข้อมูลสินค้าเรียบร้อยแล้ว!";
        
        // ดึงข้อมูลที่เพิ่งอัปเดตใหม่มาแสดงผลในฟอร์มอีกครั้ง
        $stmt->execute(['id' => $id]);
        $product = $stmt->fetch();
    } catch (PDOException $e) {
        $error = "เกิดข้อผิดพลาดในการอัปเดต: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>แก้ไขสินค้า - สุมาลี ฟู๊ด</title>
    <link href="https://fonts.googleapis.com/css2?family=Anuphan:wght@400;600;700&family=Sarabun:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Sarabun', sans-serif; background-color: #f5f6f8; margin: 0; display: flex; }
        .main-content { margin-left: 260px; flex-grow: 1; padding: 40px; min-height: 100vh; box-sizing: border-box; }
        .form-card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.03); max-width: 600px; border-top: 5px solid #D97706; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: bold; }
        .form-control { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; font-family: 'Sarabun'; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .btn-submit { background-color: #D97706; color: white; padding: 12px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; width: 100%; font-size: 16px; }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>
    <div class="main-content">
        <h1 style="font-family: 'Anuphan'; color: #6B1D4F; margin-bottom: 25px;"><i class="fa-solid fa-pen-to-square"></i> แก้ไขข้อมูลสินค้า</h1>
        <div class="form-card">
            <?php if ($success): ?><div style="color:green; margin-bottom:15px; font-weight:bold;"><i class="fa-solid fa-circle-check"></i> <?php echo $success; ?></div><?php endif; ?>
            <?php if ($error): ?><div style="color:red; margin-bottom:15px; font-weight:bold;"><i class="fa-solid fa-circle-exclamation"></i> <?php echo $error; ?></div><?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label>รหัสสินค้า (ไม่สามารถแก้ไขได้)</label>
                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($product['product_code']); ?>" disabled style="background:#eee;">
                </div>
                <div class="form-group">
                    <label>ชื่อสินค้า</label>
                    <input type="text" name="product_name" class="form-control" required value="<?php echo htmlspecialchars($product['product_name']); ?>">
                </div>
                <div class="grid-2">
                    <div class="form-group">
                        <label>ต้นทุน (บาท)</label>
                        <input type="number" step="0.01" name="cost_price" class="form-control" required value="<?php echo $product['cost_price']; ?>">
                    </div>
                    <div class="form-group">
                        <label>ราคาขาย (บาท)</label>
                        <input type="number" step="0.01" name="selling_price" class="form-control" required value="<?php echo $product['selling_price']; ?>">
                    </div>
                </div>
                
                <div class="grid-2">
                    <div class="form-group">
                        <label>จำนวนคงเหลือในคลัง</label>
                        <input type="number" name="stock_qty" class="form-control" required value="<?php echo $product['stock_qty']; ?>">
                    </div>
                    <div class="form-group">
                        <label>หน่วยนับสินค้า</label>
                        <select name="product_unit" class="form-control" required>
                            <option value="ชิ้น" <?php echo ($product['product_unit'] == 'ชิ้น') ? 'selected' : ''; ?>>ชิ้น</option>
                            <option value="กิโลกรัม (กก.)" <?php echo ($product['product_unit'] == 'กิโลกรัม (กก.)') ? 'selected' : ''; ?>>กิโลกรัม (กก.)</option>
                            <option value="ตัน" <?php echo ($product['product_unit'] == 'ตัน') ? 'selected' : ''; ?>>ตัน</option>
                            <option value="ถุง" <?php echo ($product['product_unit'] == 'ถุง') ? 'selected' : ''; ?>>ถุง</option>
                            <option value="กล่อง" <?php echo ($product['product_unit'] == 'กล่อง') ? 'selected' : ''; ?>>กล่อง</option>
                            <option value="ลัง" <?php echo ($product['product_unit'] == 'ลัง') ? 'selected' : ''; ?>>ลัง</option>
                        </select>
                    </div>
                </div>
                
                <button type="submit" class="btn-submit"><i class="fa-solid fa-save"></i> บันทึกการเปลี่ยนแปลง</button>
                <a href="check_product.php" style="display:block; text-align:center; margin-top:15px; color:#666; text-decoration:none; font-size:14px;">ยกเลิกและกลับหน้าเช็คสินค้า</a>
            </form>
        </div>
    </div>
</body>
</html>