<?php 
include 'config.php'; 

// 1. ใช้ Try-Catch ครอบการดึงข้อมูลเพื่อป้องกันหน้าขาว (White Screen of Death) หาก DB มีปัญหา
try {
    $stmt = $pdo->query("SELECT * FROM members ORDER BY created_at DESC");
    // ดึงข้อมูลทั้งหมดมาเก็บใน Array เพื่อเช็คจำนวนได้ง่าย
    $members = $stmt->fetchAll(); 
} catch (PDOException $e) {
    $error_msg = "เกิดข้อผิดพลาดในการดึงข้อมูล: " . $e->getMessage();
    $members = []; // กำหนดเป็น Array ว่างเพื่อไม่ให้ Loop พัง
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบจัดการสมาชิกมหาวิทยาลัย</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Sarabun', sans-serif; background-color: #f4f7f6; }
        .main-card { border: none; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark bg-primary mb-5 shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="index.php">🎓 University Admin</a>
        </div>
    </nav>

    <div class="container">
        <?php if (isset($error_msg)): ?>
            <div class="alert alert-danger shadow-sm"><?= $error_msg ?></div>
        <?php endif; ?>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>รายชื่อสมาชิกในระบบ</h4>
            <a href="add_member.php" class="btn btn-success shadow-sm">+ เพิ่มสมาชิกใหม่</a>
        </div>

        <div class="card main-card">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="py-3 ps-4">รหัสสมาชิก</th>
                            <th>ชื่อ-นามสกุล</th>
                            <th>คณะ</th>
                            <th class="text-center">จัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($members) > 0): ?>
                            <?php foreach ($members as $row): ?>
                                <tr>
                                    <td class="ps-4 fw-bold"><?= htmlspecialchars($row['member_id']) ?></td>
                                    <td><?= htmlspecialchars($row['fullname']) ?></td>
                                    <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($row['faculty']) ?></span></td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            <a href="edit_member.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-warning">แก้ไข</a>
                                            <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('ยืนยันการลบ?')">ลบ</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    <div class="text-muted">
                                        <p class="mb-1">ยังไม่มีข้อมูลสมาชิกในฐานข้อมูล</p>
                                        <small>กดปุ่ม "เพิ่มสมาชิกใหม่" เพื่อเริ่มต้นใช้งาน</small>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>