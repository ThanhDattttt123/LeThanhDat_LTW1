<?php

require_once __DIR__ . "/dao/StudentDAO.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: student_index.php");
    exit;
}

if (!isset($_POST["id"]) || !is_numeric($_POST["id"])) {
    $errorMessage = "ID sinh viên không hợp lệ!";
} else {
    $id = (int)$_POST["id"];
    $studentDAO = new StudentDAO();
    $student = $studentDAO->getById($id);

    if ($student === null) {
        $errorMessage = "Không tìm thấy sinh viên cần xóa!";
    } else {
        if ($studentDAO->delete($id)) {
            header("Location: student_index.php");
            exit;
        } else {
            $errorMessage = "Xóa sinh viên thất bại!";
        }
    }
}

require_once __DIR__ . "/includes/header.php";
?>
<main class="container mt-4">
    <div class="alert alert-danger">
        <?= htmlspecialchars($errorMessage); ?>
    </div>
    <a href="student_index.php" class="btn btn-secondary">Quay lại</a>
</main>
<?php
require_once __DIR__ . "/includes/footer.php";
?>