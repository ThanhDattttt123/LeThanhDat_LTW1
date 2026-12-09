<?php
// Đặt đoạn mã PHP nhận và xử lý dữ liệu ở đầu file, trước phần giao diện HTML
$fullname = "";
$age = "";
$email = "";
$gender = "";
$mclass = "";
$genderText = "";

if (isset($_GET['fullname'])) {
    $fullname = $_GET['fullname'] ?? "";
    $age = $_GET['age'] ?? "";
    $email = $_GET['email'] ?? "";
    $gender = $_GET['gender'] ?? "";
    $mclass = $_GET['mclass'] ?? "";

    // Xác định giới tính hiển thị
    $genderText = ($gender == "1") ? "Nam" : (($gender == "2") ? "Nữ" : "Khác");
}

require __DIR__ . "/includes/header.php";
?>

<main class="container my-5">
    <section class="mb-5 shadow p-4 mx-auto rounded bg-white" style="max-width: 500px;">
        <h2 class="mb-4 text-center">Thông tin sinh viên</h2>

        <form action="form-get.php" method="get">
            <!-- Họ và tên -->
            <div class="mb-3">
                <label for="fullname" class="form-label">Họ và tên</label>
                <input type="text" class="form-control" id="fullname" name="fullname" required>
            </div>

            <!-- Tuổi -->
            <div class="mb-3">
                <label for="age" class="form-label">Tuổi</label>
                <input type="number" class="form-control" id="age" name="age" min="1" max="120" required>
            </div>

            <!-- Email -->
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>

            <!-- Giới tính (Radio) -->
            <div class="mb-3 mt-3">
                <label class="form-label d-block">Giới tính:</label>
                <div class="form-check form-check-inline">
                    <input type="radio" class="form-check-input" id="gender1" name="gender" value="1" checked>
                    <label class="form-check-label" for="gender1">Nam</label>
                </div>
                <div class="form-check form-check-inline">
                    <input type="radio" class="form-check-input" id="gender2" name="gender" value="2">
                    <label class="form-check-label" for="gender2">Nữ</label>
                </div>
                <div class="form-check form-check-inline">
                    <input type="radio" class="form-check-input" id="gender3" name="gender" value="3">
                    <label class="form-check-label" for="gender3">Khác</label>
                </div>
            </div>

            <!-- Lớp (Select) -->
            <div class="mb-4">
                <label for="mclass" class="form-label">Lớp</label>
                <select class="form-select" id="mclass" name="mclass" required>
                    <option value="" selected disabled>-- Chọn lớp --</option>
                    <option value="Lớp Lập trình Web 1 - Nhóm 01">Lớp Lập trình Web 1 - Nhóm 01</option>
                    <option value="Lớp Lập trình Web 1 - Nhóm 02">Lớp Lập trình Web 1 - Nhóm 02</option>
                    <option value="Lớp Lập trình Web 1 - Nhóm 03">Lớp Lập trình Web 1 - Nhóm 03</option>
                </select>
            </div>

            <!-- Nút Gửi & Làm lại -->
            <div class="d-flex justify-content-center gap-3">
                <button type="submit" class="btn btn-primary px-4">Gửi</button>
                <button type="reset" class="btn btn-secondary px-4">Làm lại</button>
            </div>
        </form>

        <!-- Hiển thị kết quả bên dưới Form bằng Bootstrap 5 Card và Table -->
        <?php if (isset($_GET['fullname'])): ?>
            <div class="card mt-4">
                <div class="card-header bg-primary text-white fw-bold">
                    Thông tin đã nhập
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
    </section>
</main>

<?php require __DIR__ . "/includes/footer.php"; ?>