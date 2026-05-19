<?php
require_once 'check_auth.php';
require_once 'db.php';

$is_manager = ($_SESSION['role'] === 'admin'); // เช็คว่าเป็นผู้จัดการไหม
$success = ''; $error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!$is_manager) { die("คุณไม่มีสิทธิ์ทำรายการนี้ครับ"); }

    $code = trim($_POST['machine_code']);
    $name = trim($_POST['machine_name']);
    $status = $_POST['status'];
    $last = !empty($_POST['last_main']) ? $_POST['last_main'] : null;
    $next = !empty($_POST['next_main']) ? $_POST['next_main'] : null;

    try {
        $stmt = $pdo->prepare("INSERT INTO machines (machine_code, machine_name, status, last_maintenance, next_maintenance) VALUES (:code, :name, :status, :last, :next)");
        $stmt->execute(['code'=>$code, 'name'=>$name, 'status'=>$status, 'last'=>$last, 'next'=>$next]);
        $success = "บันทึกข้อมูลเครื่องจักรใหม่เรียบร้อย!";
    } catch (PDOException $e) {
        $error = "เกิดข้อผิดพลาด: รหัสเครื่องจักรอาจจะซ้ำในระบบ";
    }
}

$machines = $pdo->query("SELECT * FROM machines ORDER BY machine_code ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>สถานะเครื่องจักร - สุมาลี ฟู๊ด</title>
    <link href="https://fonts.googleapis.com/css2?family=Anuphan:wght@400;600;700&family=Sarabun:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Sarabun', sans-serif; background-color: #f5f6f8; margin: 0; display: flex; }
        .main-content { margin-left: 260px; flex-grow: 1; padding: 40px; box-sizing: border-box; min-height: 100vh; }
        .grid-manager { display: grid; grid-template-columns: 1fr 2fr; gap: 30px; }
        .grid-view { display: block; }
        .content-card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.03); margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-control { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; font-family: 'Sarabun'; }
        .btn { background: #6B1D4F; color: white; border: none; padding: 12px; width: 100%; border-radius: 6px; font-weight: bold; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 14px 12px; text-align: left; border-bottom: 1px solid #edf2f7; font-size: 15px; }
        th { background: #f8f9fa; color: #6B1D4F; font-weight: 600; }
        .status-ready { color: #22C55E; font-weight: bold; }
        .status-maintenance { color: #D97706; font-weight: bold; }
        .status-repair { color: #EF4444; font-weight: bold; }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>
    <div class="main-content">
        <h1 style="font-family: 'Anuphan'; color:#6B1D4F; margin-bottom: 25px;">
            <i class="fa-solid fa-gears"></i> 
            <?php echo $is_manager ? 'ระบบจัดการข้อมูลเครื่องจักร (ผู้จัดการ)' : 'รายงานสถานะเครื่องจักรในโรงงาน'; ?>
        </h1>
        
        <div class="<?php echo $is_manager ? 'grid-manager' : 'grid-view'; ?>">
            
            <?php if ($is_manager): ?>
                <div class="content-card">
                    <h3 style="font-family: 'Anuphan'; margin-bottom: 15px;">เพิ่มเครื่องจักร</h3>
                    <?php if($success): ?><div style="color:green; margin-bottom:10px; font-weight:bold;"><?php echo $success; ?></div><?php endif; ?>
                    <?php if($error): ?><div style="color:red; margin-bottom:10px; font-weight:bold;"><?php echo $error; ?></div><?php endif; ?>
                    <form method="POST">
                        <div class="form-group"><label>รหัสเครื่องจักร</label><input type="text" name="machine_code" class="form-control" required></div>
                        <div class="form-group"><label>ชื่อเครื่องจักร</label><input type="text" name="machine_name" class="form-control" required></div>
                        <div class="form-group">
                            <label>สถานะ</label>
                            <select name="status" class="form-control">
                                <option value="READY">READY - พร้อมใช้งาน</option>
                                <option value="MAINTENANCE">MAINTENANCE - ซ่อมบำรุง</option>
                                <option value="REPAIR">REPAIR - ชำรุด</option>
                            </select>
                        </div>
                        <div class="form-group"><label>ซ่อมล่าสุด</label><input type="date" name="last_main" class="form-control"></div>
                        <div class="form-group"><label>เช็คครั้งต่อไป</label><input type="date" name="next_main" class="form-control"></div>
                        <button type="submit" class="btn">บันทึกข้อมูล</button>
                    </form>
                </div>
            <?php endif; ?>

            <div class="content-card">
                <h3 style="font-family: 'Anuphan'; margin-bottom: 15px;">ตารางสถานะเครื่องจักร</h3>
                <table>
                    <thead>
                        <tr><th>รหัส</th><th>ชื่อเครื่องจักร</th><th>สถานะ</th><th>เช็คครั้งต่อไป</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($machines as $row): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($row['machine_code']); ?></strong></td>
                                <td><?php echo htmlspecialchars($row['machine_name']); ?></td>
                                <td>
                                    <?php if($row['status'] == 'READY'): ?>
                                        <span class="status-ready"><i class="fa-solid fa-circle-check"></i> พร้อมใช้งาน</span>
                                    <?php elseif($row['status'] == 'MAINTENANCE'): ?>
                                        <span class="status-maintenance"><i class="fa-solid fa-screwdriver-wrench"></i> บำรุงรักษา</span>
                                    <?php else: ?>
                                        <span class="status-repair"><i class="fa-solid fa-triangle-exclamation"></i> ชำรุด</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo $row['next_maintenance'] ? date('d/m/Y', strtotime($row['next_maintenance'])) : '-'; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</body>
</html>