<?php
declare(strict_types=1);

$lab4StudentPath = __DIR__ . '/../../Lab4/Student.php';
if (is_file($lab4StudentPath)) {
    require_once $lab4StudentPath;
}

if (!class_exists('Student')) {
    class Student
    {
        public int $id;
        public string $studentcode;
        public string $fullname;
        public string $phone;
        public string $gender;
        public string $created_at;

        public function __construct(array $row = [])
        {
            $this->id          = (int)($row['id'] ?? 0);
            $this->studentcode = (string)($row['studentcode'] ?? '');
            $this->fullname    = (string)($row['fullname'] ?? '');
            $this->phone       = (string)($row['phone'] ?? '');
            $this->gender      = (string)($row['gender'] ?? '');
            $this->created_at  = (string)($row['created_at'] ?? '');
        }
    }
}

$host = '127.0.0.1';
$db   = 'lethanhdat_mydb1';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$keyword = trim((string)($_GET['q'] ?? ''));
$editId  = (int)($_GET['edit'] ?? 0);
$message = '';
$error   = '';
$editStudent = null;
/** @var Student[] $students */
$students = [];
$pdo = null;

try {
    $dsn = "mysql:host={$host};dbname={$db};charset={$charset}";
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action      = (string)($_POST['action'] ?? '');
        $id          = (int)($_POST['id'] ?? 0);
        $studentcode = trim((string)($_POST['studentcode'] ?? ''));
        $fullname    = trim((string)($_POST['fullname'] ?? ''));
        $phone       = trim((string)($_POST['phone'] ?? ''));
        $gender      = trim((string)($_POST['gender'] ?? 'Nam'));

        if ($action === 'create') {
            $stmt = $pdo->prepare(
                'INSERT INTO students (studentcode, fullname, phone, gender)
                 VALUES (:studentcode, :fullname, :phone, :gender)'
            );
            $stmt->execute([
                ':studentcode' => $studentcode,
                ':fullname'    => $fullname,
                ':phone'       => $phone,
                ':gender'      => $gender,
            ]);
            $message = 'Thêm sinh viên thành công.';
        } elseif ($action === 'update' && $id > 0) {
            $stmt = $pdo->prepare(
                'UPDATE students
                 SET studentcode = :studentcode, fullname = :fullname, phone = :phone, gender = :gender
                 WHERE id = :id'
            );
            $stmt->execute([
                ':id'          => $id,
                ':studentcode' => $studentcode,
                ':fullname'    => $fullname,
                ':phone'       => $phone,
                ':gender'      => $gender,
            ]);
            $message = 'Cập nhật sinh viên thành công.';
        } elseif ($action === 'delete' && $id > 0) {
            $stmt = $pdo->prepare('DELETE FROM students WHERE id = :id');
            $stmt->execute([':id' => $id]);
            $message = 'Xóa sinh viên thành công.';
        }
    }

    if ($editId > 0) {
        $stmt = $pdo->prepare('SELECT * FROM students WHERE id = :id');
        $stmt->execute([':id' => $editId]);
        $row = $stmt->fetch();
        if ($row) {
            $editStudent = new Student($row);
        }
    }

    if ($keyword !== '') {
        $stmt = $pdo->prepare(
            'SELECT id, studentcode, fullname, phone, gender, created_at
             FROM students
             WHERE fullname LIKE :keyword
             ORDER BY id ASC'
        );
        $stmt->execute([':keyword' => '%' . $keyword . '%']);
    } else {
        $stmt = $pdo->prepare(
            'SELECT id, studentcode, fullname, phone, gender, created_at
             FROM students
             ORDER BY id ASC'
        );
        $stmt->execute();
    }

    foreach ($stmt->fetchAll() as $row) {
        $students[] = new Student($row);
    }
} catch (PDOException $e) {
    $error = 'Lỗi cơ sở dữ liệu: ' . $e->getMessage();
} finally {
    $pdo = null;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý sinh viên - PDO CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-4">
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="m-0">DANH SÁCH SINH VIÊN</h3>
        <button class="btn btn-success" data-bs-toggle="collapse" data-bs-target="#formBox">+ Thêm sinh viên</button>
    </div>

    <?php if ($message !== ''): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>
    <?php if ($error !== ''): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <div class="collapse <?= $editStudent ? 'show' : '' ?> mb-3" id="formBox">
        <form method="post" class="card card-body">
            <input type="hidden" name="action" value="<?= $editStudent ? 'update' : 'create' ?>">
            <input type="hidden" name="id" value="<?= $editStudent ? $editStudent->id : 0 ?>">
            <div class="row g-2">
                <div class="col-md-2">
                    <input type="text" name="studentcode" class="form-control" placeholder="Mã SV" required
                           value="<?= htmlspecialchars($editStudent->studentcode ?? '', ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="col-md-4">
                    <input type="text" name="fullname" class="form-control" placeholder="Họ tên" required
                           value="<?= htmlspecialchars($editStudent->fullname ?? '', ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="col-md-2">
                    <input type="text" name="phone" class="form-control" placeholder="Điện thoại"
                           value="<?= htmlspecialchars($editStudent->phone ?? '', ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="col-md-2">
                    <select name="gender" class="form-select">
                        <?php $g = $editStudent->gender ?? 'Nam'; ?>
                        <option value="Nam" <?= $g === 'Nam' ? 'selected' : '' ?>>Nam</option>
                        <option value="Nữ" <?= $g === 'Nữ' ? 'selected' : '' ?>>Nữ</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-1">
                    <button type="submit" class="btn btn-primary w-100"><?= $editStudent ? 'Lưu' : 'Thêm' ?></button>
                    <?php if ($editStudent): ?>
                        <a href="test-pdo4.php" class="btn btn-secondary">Hủy</a>
                    <?php endif; ?>
                </div>
            </div>
        </form>
    </div>

    <form method="get" class="row g-2 mb-2">
        <div class="col">
            <input type="text" name="q" class="form-control" placeholder="Nguyễn"
                   value="<?= htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary">Tìm kiếm</button>
        </div>
    </form>

    <p class="text-muted small">Tìm thấy <?= count($students) ?> sinh viên</p>

    <table class="table table-bordered bg-white align-middle">
        <thead>
            <tr>
                <th>STT</th>
                <th>Mã SV</th>
                <th>Họ tên</th>
                <th>Giới tính</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as $i => $sv): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($sv->studentcode, ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($sv->fullname, ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($sv->gender, ENT_QUOTES, 'UTF-8') ?></td>
                    <td class="d-flex gap-1">
                        <a href="?edit=<?= $sv->id ?><?= $keyword !== '' ? '&q=' . urlencode($keyword) : '' ?>"
                           class="btn btn-warning btn-sm">Sửa</a>
                        <form method="post" onsubmit="return confirm('Xóa sinh viên này?');" class="m-0">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $sv->id ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>