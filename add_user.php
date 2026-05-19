<?php
require_once 'check_auth.php';
require_admin(); // 🔒 ล็อกสิทธิ์เฉพาะผู้จัดการ (Admin) เท่านั้นที่เข้ามาเพิ่มยูสเซอร์ได้
require_once 'db.php';

$success = ''; $error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_username = trim($_POST['username']);
    $new_password = $_POST['password']; 
    $fullname = trim($_POST['fullname']);
    $role = $_POST['role'];

    // เช็คชื่อผู้ใช้ซ้ำในระบบ
    $stmt_check = $pdo->prepare("SELECT id FROM users WHERE username = :user");
    $stmt_check->execute(['user' => $new_username]);
    
    if ($stmt_check->rowCount() > 0) {
        $error = "ชื่อผู้ใช้งานนี้ถูกใช้ไปแล้ว กรุณาเปลี่ยนใหม่ครับ";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO users (username, password, role, fullname) VALUES (:user, :pass, :role, :name)");
            $stmt->execute([
                'user' => $new_username,
                'pass' => $new_password,
                'role' => $role,
                'name' => $fullname
            ]);
            $success = "สร้างบัญชีผู้ใช้งานใหม่สำเร็จเรียบร้อย!";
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
    <title>เพิ่มผู้ใช้ - สุมาลี ฟู๊ด</title>
    <link href="https://fonts.googleapis.com/css2?family=Anuphan:wght@400;600;700&family=Sarabun:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Sarabun', sans-serif; background-color: #f5f6f8; margin: 0; display: flex; }
        .main-content { margin-left: 260px; flex-grow: 1; padding: 40px; box-sizing: border-box; min-height: 100vh; }
        .form-card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.03); max-width: 500px; border-top: 5px solid #6B1D4F; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: bold; }
        .form-control { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; font-family: 'Sarabun'; }
        .btn-submit { background-color: #6B1D4F; color: white; padding: 12px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; width: 100%; font-size: 16px; transition: 0.3s; }
        .btn-submit:hover { background-color: #4a1036; }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <h1 style="font-family: 'Anuphan'; color: #6B1D4F; margin-bottom: 25px;"><i class="fa-solid fa-users-gear"></i> เพิ่มพนักงานผู้ใช้งานระบบ</h1>
        
        <div class="form-card">
            <?php if ($success): ?><div style="color:green; margin-bottom:15px; font-weight:bold;"><i class="fa-solid fa-circle-check"></i> <?php echo $success; ?></div><?php endif; ?>
            <?php if ($error): ?><div style="color:red; margin-bottom:15px; font-weight:bold;"><i class="fa-solid fa-circle-exclamation"></i> <?php echo $error; ?></div><?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label>ชื่อ-นามสกุล (สำหรับแสดงผล)</label>
                    <input type="text" name="fullname" class="form-control" required placeholder="เช่น ท่านประธาน สมชาย">
                </div>
                
                <div class="form-group">
                    <label>ชื่อผู้ใช้งาน (Username)</label>
                    <input type="text" name="username" class="form-control" required placeholder="ภาษาอังกฤษหรือตัวเลขเท่านั้น">
                </div>
                
                <div class="form-group">
                    <label>รหัสผ่าน (Password)</label>
                    <input type="password" name="password" class="form-control" required placeholder="กำหนดรหัสผ่าน">
                </div>
                
                <div class="form-group">
                    <label>ระดับสิทธิ์การเข้าถึงระบบ</label>
                    <select name="role" class="form-control" required>
                        <option value="viewer">พนักงานทั่วไป (Viewer) - ดูสต๊อกทั่วไป</option>
                        <option value="admin">ผู้จัดการ (Admin) - จัดการสต๊อก/เครื่องจักร/ระบบ</option>
                        <option value="boss">ประธานบริษัท (Boss) - ดูภาพรวมและข้อมูลการเงิน</option>
                    </select>
                </div>
                
                <button type="submit" class="btn-submit"><i class="fa-solid fa-save"></i> บันทึกบัญชีผู้ใช้ใหม่</button>
            </form>
        </div>
    </div>
</body>
</html>