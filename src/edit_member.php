<?php 
include 'config.php'; 

$id = $_GET['id'];
// 1. ดึงข้อมูลเดิมออกมาโชว์ในฟอร์ม
$stmt = $pdo->prepare("SELECT * FROM members WHERE id = ?");
$stmt->execute([$id]);
$member = $stmt->fetch();

if (!$member) {
    die("ไม่พบข้อมูลสมาชิก");
}

// 2. เมื่อมีการกดปุ่มบันทึก (Update)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $member_id = $_POST['member_id'];
    $fullname = $_POST['fullname'];
    $faculty = $_POST['faculty'];
    
    $sql = "UPDATE members SET member_id = ?, fullname = ?, faculty = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    
    try {
        $stmt->execute([$member_id, $fullname, $faculty, $id]);
        header("Location: index.php");
        exit();
    } catch (PDOException $e) {
        $error = "เกิดข้อผิดพลาดในการอัปเดต: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>แก้ไขข้อมูลสมาชิก</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body { font-family: 'Sarabun', sans-serif; }</style>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow border-warning">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0">แก้ไขข้อมูล: <?= htmlspecialchars($member['fullname']) ?></h5>
                    </div>
                    <div class="card-body">
                        <?php if(isset($error)): ?>
                            <div class="alert alert-danger"><?= $error ?></div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">รหัสนักศึกษา/บุคลากร</label>
                                <input type="text" name="member_id" class="form-control" 
                                       value="<?= htmlspecialchars($member['member_id']) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">ชื่อ-นามสกุล</label>
                                <input type="text" name="fullname" class="form-control" 
                                       value="<?= htmlspecialchars($member['fullname']) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">คณะต้นสังกัด</label>
                                <select name="faculty" class="form-select" required>
                                    <?php 
                                    $faculties = ["วิศวกรรมศาสตร์", "เทคโนโลยีสารสนเทศ", "บริหารธุรกิจ", "ศิลปศาสตร์"];
                                    foreach($faculties as $f) {
                                        $selected = ($member['faculty'] == $f) ? "selected" : "";
                                        echo "<option value='$f' $selected>$f</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-warning text-white">บันทึกการแก้ไข</button>
                                <a href="index.php" class="btn btn-light border">ยกเลิก</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>