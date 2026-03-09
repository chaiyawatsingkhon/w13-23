<?php 
include 'db.php'; 

// --- ส่วนการลบข้อมูล (Delete) ---
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM project_status WHERE status_id = ?");
    $stmt->execute([$id]);
    header("Location: manage_status.php");
}

// --- ส่วนการเพิ่มข้อมูล (Create) ---
if(isset($_POST['add'])){
    $name = $_POST['status_name'];
    $desc = $_POST['description'];
    $stmt = $conn->prepare("INSERT INTO project_status (status_name, description) VALUES (?, ?)");
    $stmt->execute([$name, $desc]);
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>จัดการ Project Status</title>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h2 class="mb-4">จัดการข้อมูล Project Status</h2>
        
        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <form method="POST" class="row g-3">
                    <div class="col-md-4">
                        <input type="text" name="status_name" class="form-control" placeholder="ชื่อสถานะ" required>
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="description" class="form-control" placeholder="คำอธิบาย">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" name="add" class="btn btn-success w-100">บันทึก</button>
                    </div>
                </form>
            </div>
        </div>

        <table class="table table-white table-striped shadow-sm">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>ชื่อสถานะ</th>
                    <th>รายละเอียด</th>
                    <th>การจัดการ</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $conn->query("SELECT * FROM project_status ORDER BY status_id DESC");
                while ($row = $stmt->fetch()) {
                    echo "<tr>
                            <td>{$row['status_id']}</td>
                            <td>{$row['status_name']}</td>
                            <td>{$row['description']}</td>
                            <td>
                                <a href='?delete={$row['status_id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"ยืนยันการลบ?\")'>ลบ</a>
                            </td>
                          </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>