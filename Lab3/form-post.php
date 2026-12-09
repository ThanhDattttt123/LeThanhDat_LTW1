$errors = [];
$fullname = "";
$age = "";
$email = "";
$gender = "1";
$mclass = "";
$genderText = "";

$validGenders = ["1", "2", "3"];
$validClasses = [
    "Lớp Lập trình Web 1 - Nhóm 01",
    "Lớp Lập trình Web 1 - Nhóm 02",
    "Lớp Lập trình Web 1 - Nhóm 03",
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Nhận dữ liệu từ Form
    $fullname = trim($_POST['fullname'] ?? '');
    $age = trim($_POST['age'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $gender = $_POST['gender'] ?? '';
    $mclass = $_POST['mclass'] ?? '';

    // 1. Kiểm tra Họ và tên: Không được để trống, ít nhất 5 ký tự
    if (empty($fullname)) {
        $errors[] = "Họ và tên không được để trống.";
    } elseif (mb_strlen($fullname, 'UTF-8') < 5) {
        $errors[] = "Họ và tên phải có ít nhất 5 ký tự.";
    }

    // 2. Kiểm tra Tuổi: Số nguyên từ 18 đến 60
    $ageInt = filter_var($age, FILTER_VALIDATE_INT, [
        "options" => [
            "min_range" => 18,
            "max_range" => 60,
        ]
    ]);
    if ($age === "" || $ageInt === false) {
        $errors[] = "Tuổi phải là số nguyên trong khoảng từ 18 đến 60.";
    } else {
        $age = (string)$ageInt;
    }

    // 3. Kiểm tra Email: Không được để trống, đúng định dạng Email
    if (empty($email)) {
        $errors[] = "Email không được để trống.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email không hợp lệ.";
    }

    // 4. Kiểm tra Giới tính: Bắt buộc chọn giá trị hợp lệ
    if (!in_array($gender, $validGenders, true)) {
        $errors[] = "Vui lòng chọn giới tính hợp lệ.";
    } else {
        $genderText = ($gender === "1") ? "Nam" : (($gender === "2") ? "Nữ" : "Khác");
    }

    // 5. Kiểm tra Lớp: Bắt buộc chọn giá trị hợp lệ
    if (empty($mclass) || !in_array($mclass, $validClasses, true)) {
        $errors[] = "Vui lòng chọn lớp hợp lệ.";
    }
}

require __DIR__ . "/includes/header.php";
?>

<main class="container my-5">
    <section class="mb-5 shadow p-4 mx-auto rounded bg-white" style="max-width: 540px;">
        <h2 class="mb-4 text-center">Thông tin sinh viên (POST + Validation)</h2>

        <form action="form-post.php" method="post" novalidate>
            <!-- Họ và tên -->
            <div class="mb-3">
                <label for="fullname" class="form-label">Họ và tên</label>
                <input
                    type="text"
                    class="form-control"
                    id="fullname"
                    name="fullname"
                    value="<?= htmlspecialchars($fullname) ?>"
                    required
                >
            </div>

            <!-- Tuổi -->
            <div class="mb-3">
                <label for="age" class="form-label">Tuổi</label>
                <input
                    type="number"
                    class="form-control"
                    id="age"
                    name="age"
                    min="18"
                    max="60"
                    value="<?= htmlspecialchars($age) ?>"
                    required
                >
            </div>

            <!-- Email -->
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input
                    type="email"
                    class="form-control"
                    id="email"
                    name="email"
                    value="<?= htmlspecialchars($email) ?>"
                    required
                >
            </div>

            <!-- Giới tính (Radio) -->
            <div class="mb-3 mt-3">
                <label class="form-label d-block">Giới tính:</label>
                <div class="form-check form-check-inline">
                    <input
                        type="radio"
                        class="form-check-input"
                        id="gender1"
                        name="gender"
                        value="1"
                        <?= ($gender === "1") ? "checked" : "" ?>
                    >
                    <label class="form-check-label" for="gender1">Nam</label>
                </div>
                <div class="form-check form-check-inline">
                    <input
                        type="radio"
                        class="form-check-input"
                        id="gender2"
                        name="gender"
                        value="2"
                        <?= ($gender === "2") ? "checked" : "" ?>
                    >
                    <label class="form-check-label" for="gender2">Nữ</label>
                </div>
                <div class="form-check form-check-inline">
                    <input
                        type="radio"
                        class="form-check-input"
                        id="gender3"
                        name="gender"
                        value="3"
                        <?= ($gender === "3") ? "checked" : "" ?>
                    >
                    <label class="form-check-label" for="gender3">Khác</label>
                </div>
            </div>

            <!-- Lớp (Select) -->
            <div class="mb-4">
                <label for="mclass" class="form-label">Lớp</label>
                <select class="form-select" id="mclass" name="mclass" required>
                    <option value="" <?= ($mclass === "") ? "selected" : "" ?> disabled>-- Chọn lớp --</option>
                    <?php foreach ($validClasses as $classItem): ?>
                        <option
                            value="<?= htmlspecialchars($classItem) ?>"
                            <?= ($mclass === $classItem) ? "selected" : "" ?>
                        >
                            <?= htmlspecialchars($classItem) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Nút Gửi & Làm lại -->
            <div class="d-flex justify-content-center gap-3">
                <button type="submit" class="btn btn-primary px-4">Gửi</button>
                <button type="reset" class="btn btn-secondary px-4">Làm lại</button>
            </div>
        </form>

        <!-- Hiển thị kết quả bên dưới Form -->
        <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
            <?php if (count($errors) > 0): ?>
                <div class="alert alert-danger mt-4" role="alert">
                    <strong>Vui lòng kiểm tra lại dữ liệu:</strong>
                    <ul class="mb-0 mt-1">
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php else: ?>
                <div class="card mt-4">
                    <div class="card-header bg-success text-white fw-bold">
                        Thông tin sinh viên hợp lệ
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-bordered mb-0">
                            <tbody>
                                <tr>
                                    <th width="35%">Họ và tên</th>
                                    <td><?= htmlspecialchars($fullname) ?></td>
                                </tr>
                                <tr>
                                    <th>Tuổi</th>
                                    <td><?= htmlspecialchars($age) ?></td>
                                </tr>
                                <tr>
                                    <th>Email</th>
                                    <td><?= htmlspecialchars($email) ?></td>
                                </tr>
                                <tr>
                                    <th>Giới tính</th>
                                    <td><?= htmlspecialchars($genderText) ?></td>
                                </tr>
                                <tr>
                                    <th>Lớp</th>
                                    <td><?= htmlspecialchars($mclass) ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </section>
</main>

<?php require __DIR__ . "/includes/footer.php"; ?>