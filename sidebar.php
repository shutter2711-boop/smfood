<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$current_page = basename($_SERVER['PHP_SELF']);

$role = $_SESSION['role'] ?? 'viewer';
$is_manager = ($role === 'admin'); // ผู้จัดการ (จัดการระบบ)
$is_boss = ($role === 'boss');     // ประธาน (ดูอย่างเดียว)
$is_viewer = ($role === 'viewer'); // พนักงาน (ดูอย่างเดียว)

// ตั้งชื่อตำแหน่งแสดงบนหัว Sidebar
$role_title = 'พนักงานทั่วไป';
if ($is_manager) { $role_title = 'ผู้จัดการ (Admin)'; }
if ($is_boss) { $role_title = 'ประธานบริษัท (CEO)'; }
?>
<div class="sidebar">
    <div style="text-align: center; margin-bottom: 25px; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 15px;">
        <img src="logo.png" alt="Logo" style="width: 120px; background: white; padding: 8px; border-radius: 8px; margin-bottom: 10px;">
        <div style="font-size: 14px; font-weight: bold;"><?php echo htmlspecialchars($_SESSION['fullname']); ?></div>
        <span style="font-size: 11px; background: <?php echo $is_boss ? '#6FB134' : 'rgba(255,255,255,0.2)'; ?>; padding: 2px 8px; border-radius: 10px; margin-top: 5px; display: inline-block; color: white;">
            <?php echo $role_title; ?>
        </span>
    </div>

    <ul class="nav-menu">
        <li><a href="index.php" class="nav-item <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>"><i class="fa-solid fa-chart-pie"></i> แดชบอร์ด</a></li>
        <li><a href="check_product.php" class="nav-item <?php echo ($current_page == 'check_product.php') ? 'active' : ''; ?>"><i class="fa-solid fa-boxes-stacked"></i> ตรวจเช็คสินค้า</a></li>
        <li><a href="manage_machines.php" class="nav-item <?php echo ($current_page == 'manage_machines.php') ? 'active' : ''; ?>"><i class="fa-solid fa-gears"></i> <?php echo $is_manager ? 'จัดการเครื่องจักร' : 'ดูสถานะเครื่องจักร'; ?></a></li>
        
        <?php if ($is_manager): ?>
            <li style="padding: 10px 0 5px 15px; font-size: 11px; color: #E8A798; font-weight: bold;">ส่วนการจัดการ (MANAGER)</li>
            <li><a href="add_product.php" class="nav-item <?php echo ($current_page == 'add_product.php') ? 'active' : ''; ?>"><i class="fa-solid fa-plus-circle"></i> เพิ่มสินค้าใหม่</a></li>
            <li><a href="withdraw.php" class="nav-item <?php echo ($current_page == 'withdraw.php') ? 'active' : ''; ?>"><i class="fa-solid fa-dolly"></i> เบิกสินค้า</a></li>
            <li><a href="stock_history.php" class="nav-item <?php echo ($current_page == 'stock_history.php') ? 'active' : ''; ?>"><i class="fa-solid fa-clock-rotate-left"></i> ประวัติการเข้า-ออก</a></li>
            <li><a href="add_user.php" class="nav-item <?php echo ($current_page == 'add_user.php') ? 'active' : ''; ?>"><i class="fa-solid fa-users-gear"></i> เพิ่มผู้ใช้งานระบบ</a></li>
        <?php endif; ?>
    </ul>

    <a href="logout.php" class="btn-logout"><i class="fa-solid fa-right-from-bracket"></i> ออกจากระบบ</a>
</div>

<style>
    .sidebar { width: 260px; background-color: #6B1D4F; min-height: 100vh; padding: 25px 20px; color: #ffffff; position: fixed; top: 0; left: 0; box-sizing: border-box; }
    .nav-menu { list-style: none; padding: 0; margin: 0; }
    .nav-item { padding: 12px 15px; border-radius: 8px; margin-bottom: 5px; display: flex; align-items: center; gap: 12px; color: rgba(255,255,255,0.8); text-decoration: none; font-size: 15px; transition: 0.3s; }
    .nav-item:hover, .nav-item.active { background-color: #6FB134; color: #ffffff; font-weight: bold; }
    .btn-logout { position: absolute; bottom: 20px; left: 20px; right: 20px; text-align: center; background: #EF4444; color: white; text-decoration: none; padding: 12px; border-radius: 8px; font-weight: bold; display: block; }
</style>