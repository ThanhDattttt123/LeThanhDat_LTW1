<?php

require_once __DIR__ . "/dao/StudentDAO.php";

if (!isset($_GET["id"])) {
    header("Location: student_index.php");
    exit;
}

$id = (int)$_GET["id"];
$studentDAO = new StudentDAO();
$student = $studentDAO->getById($id);

if ($student === null) {
    require_once __DIR__ . "/includes/header.php";
    ?>
    <main class="container mt-4">
        <div class="alert alert-warning">
            Không tìm thấy thông tin sinh viên!
        </div>
        <a href="student_index.php" class="btn btn-secondary">Quay lại</a>
    </main>
    <?php
    require_once __DIR__ . "/includes/footer.php";
    exit;
}

$studentCode = $student->studentCode;
$fullName = $student->fullName;
$phone = $student->phone ?? "";
$gender = $student->gender;
$errors = [];
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $studentCode = trim($_POST["studentCode"] ?? "");
    $fullName = trim($_POST["fullName"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $gender = $_POST["gender"] ?? "Nam";

    if ($studentCode === "") {
        $errors[] = "Mã sinh viên không được để trống.";
    }
    if ($fullName === "") {
        $errors[] = "Họ và tên không được để trống.";
    }
    if (!in_array($gender, ["Nam", "Nữ", "Male", "Female"], true)) {
        $errors[] = "Giới tính không hợp lệ.";
    }

    if (empty($errors)) {
        $updatedStudent = new Student(
            $studentCode,
            $fullName,
            $phone !== "" ? $phone : null,
            $gender
        );
        $updatedStudent->id = $id;

        if ($studentDAO->update($updatedStudent)) {
            header("Location: student_index.php");
            exit;
        } else {
            $message = "Cập nhật sinh viên thất bại!";
        }
    }
}

require_once __DIR__ . "/includes/header.php";
?>
<main class="container mt-4">
    <h2>Cập nhật sinh viên</h2>

    <?php if (!empty($errors)) { ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $error) { ?>
                    <li><?= htmlspecialchars($error); ?></li>
                <?php } ?>
            </ul>
        </div>
    <?php } ?>

    <?php if ($message !== "") { ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($message); ?>
        </div>
    <?php } ?>

    <form method="post">
        <div class="mb-3">
            <label class="form-label">Mã sinh viên</label>
            <input
                type="text"
                name="studentCode"
                class="form-control"
                value="<?= htmlspecialchars($studentCode); ?>"
                required
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Họ và tên</label>
            <input
                type="text"
                name="fullName"
                class="form-control"
                value="<?= htmlspecialchars($fullName); ?>"
                required
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Số điện thoại</label>
            <input
                type="text"
                name="phone"
                class="form-control"
                value="<?= htmlspecialchars($phone); ?>"
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Giới tính</label>
            <div class="form-check">
                <input
                    class="form-check-input"
                    type="radio"
                    name="gender"
                    value="Nam"
                    <?= ($gender === "Nam" || $gender === "Male") ? "checked" : ""; ?>
                >
                <label class="form-check-label">Nam</label>
            </div>
            <div class="form-check">
                <input
                    class="form-check-input"
                    type="radio"
                    name="gender"
                    value="Nữ"
                    <?= ($gender === "Nữ" || $gender === "Female") ? "checked" : ""; ?>
                >
                <label class="form-check-label">Nữ</label>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Lưu</button>
        <a href="student_index.php" class="btn btn-secondary">Quay lại</a>
    </form>
</main>
<?php
require_once __DIR__ . "/includes/footer.php";
?>