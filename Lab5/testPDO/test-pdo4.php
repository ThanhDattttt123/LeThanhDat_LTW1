<?php
$studentClassPath = __DIR__ . '/../../Lab4/models/Student.php';
if (file_exists($studentClassPath)) {
    require_once $studentClassPath;
} else {
    class Student {
        public ?int $id = null;
        public string $studentCode = '';
        public string $fullName = '';
        public ?string $phone = null;
        public string $gender = 'Nam';
        public ?string $createdAt = null;

        public function __construct(
            string $studentCode = '',
            string $fullName = '',
            ?string $phone = null,
            string $gender = 'Nam'
        ) {
            $this->studentCode = $studentCode;
            $this->fullName = $fullName;
            $this->phone = $phone;
            $this->gender = $gender;
        }
    }
}

$host = 'localhost';
$port = 3306;
$database = 'lethanhdat_mydb1';
$username = 'root';
$password = '';

$keyword = trim($_GET['q'] ?? '');
$editStudent = null;
$message = '';
$error = '';
$conn = null;
$stmt = null;

try {
    $dsn = "mysql:host={$host};port={$port};dbname={$database};charset=utf8mb4";
    $conn = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? '';

        if ($action === 'create') {
            $stmt = $conn->prepare(
                'INSERT INTO students (studentcode, fullname, phone, gender)
                 VALUES (:studentcode, :fullname, :phone, :gender)'
            );
            $stmt->execute([
                ':studentcode' => trim($_POST['studentcode'] ?? ''),
                ':fullname'    => trim($_POST['fullname'] ?? ''),
                ':phone'       => trim($_POST['phone'] ?? ''),
                ':gender'      => $_POST['gender'] ?? 'Nam',
            ]);
            $message = 'Thêm sinh viên thành công.';
        } elseif ($action === 'update') {
            $stmt = $conn->prepare(
                'UPDATE students
                 SET studentcode = :studentcode, fullname = :fullname, phone = :phone, gender = :gender
                 WHERE id = :id'
            );
            $stmt->execute([
                ':id'          => (int)($_POST['id'] ?? 0),
                ':studentcode' => trim($_POST['studentcode'] ?? ''),
                ':fullname'    => trim($_POST['fullname'] ?? ''),
                ':phone'       => trim($_POST['phone'] ?? ''),
                ':gender'      => $_POST['gender'] ?? 'Nam',
            ]);
            $message = 'Cập nhật sinh viên thành công.';
        } elseif ($action === 'delete') {
            $stmt = $conn->prepare('DELETE FROM students WHERE id = :id');
            $stmt->execute([':id' => (int)($_POST['id'] ?? 0)]);
            $message = 'Xóa sinh viên thành công.';
        }
    }

    if (isset($_GET['edit_id'])) {
        $stmt = $conn->prepare('SELECT id, studentcode, fullname, phone, gender FROM students WHERE id = :id');
        $stmt->execute([':id' => (int)$_GET['edit_id']]);
        $editStudent = $stmt->fetch() ?: null;
    }

    if ($keyword !== '') {
        $stmt = $conn->prepare(
            'SELECT id, studentcode, fullname, phone, gender, created_at
             FROM students WHERE fullname LIKE :keyword ORDER BY id ASC'
        );
        $stmt->execute([':keyword' => '%' . $keyword . '%']);
    } else {
        $stmt = $conn->prepare(
            'SELECT id, studentcode, fullname, phone, gender, created_at
             FROM students ORDER BY id ASC'
        );
        $stmt->execute();
    }

    $students = [];
    foreach ($stmt->fetchAll() as $row) {
        $s = new Student(
            (string)($row['studentcode'] ?? $row['studentCode'] ?? ''),
            (string)($row['fullname'] ?? $row['fullName'] ?? ''),
            isset($row['phone']) ? (string)$row['phone'] : '',
            (string)($row['gender'] ?? '')
        );
        if (isset($row['id']) && property_exists($s, 'id')) {
            $s->id = (int)$row['id'];
        }
        $createdAt = $row['created_at'] ?? $row['createdAt'] ?? null;
        if ($createdAt !== null && property_exists($s, 'createdAt')) {
            $s->createdAt = (string)$createdAt;
        }
        $students[] = $s;
    }
} catch (PDOException $e) {
    $error = 'Lỗi PDO: ' . $e->getMessage();
} catch (Throwable $e) {
    $error = 'Lỗi: ' . $e->getMessage();
} finally {
    $stmt = null;
    $conn = null;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>CRUD Sinh viên - PDO MySQL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4" style="max-width: 920px;">
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="fw-bold mb-0">DANH SÁCH SINH VIÊN</h4>
                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#createModal">+ Thêm sinh viên</button>
            </div>

            <?php if ($message !== ''): ?>
                <div class="alert alert-success"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
            <?php if ($error !== ''): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <form method="GET" class="row g-2 mb-2">
                <div class="col">
                    <input type="text" name="q" class="form-control" placeholder="Nhập họ tên (VD: Nguyễn)"
                           value="<?= htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary">Tìm kiếm</button>
                </div>
            </form>

            <div class="text-muted small mb-3">Tìm thấy <?= count($students) ?> sinh viên</div>

            <?php if ($editStudent): ?>
                <form method="POST" class="border rounded p-3 mb-3 bg-white">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" value="<?= (int)$editStudent['id'] ?>">
                    <div class="fw-semibold mb-2">Sửa sinh viên #<?= (int)$editStudent['id'] ?></div>
                    <div class="row g-2">
                        <div class="col-md-2"><input type="text" name="studentcode" class="form-control" required value="<?= htmlspecialchars((string)$editStudent['studentcode'], ENT_QUOTES, 'UTF-8') ?>"></div>
                        <div class="col-md-4"><input type="text" name="fullname" class="form-control" required value="<?= htmlspecialchars((string)$editStudent['fullname'], ENT_QUOTES, 'UTF-8') ?>"></div>
                        <div class="col-md-3"><input type="text" name="phone" class="form-control" value="<?= htmlspecialchars((string)$editStudent['phone'], ENT_QUOTES, 'UTF-8') ?>"></div>
                        <div class="col-md-3">
                            <select name="gender" class="form-select">
                                <option value="Nam" <?= ($editStudent['gender'] ?? '') === 'Nam' ? 'selected' : '' ?>>Nam</option>
                                <option value="Nữ" <?= ($editStudent['gender'] ?? '') === 'Nữ' ? 'selected' : '' ?>>Nữ</option>
                            </select>
                        </div>
                    </div>
                    <div class="mt-2">
                        <button type="submit" class="btn btn-warning btn-sm">Lưu cập nhật</button>
                        <a href="test-pdo4.php" class="btn btn-secondary btn-sm">Hủy</a>
                    </div>
                </form>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table align-middle">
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
                            <td><?= htmlspecialchars((string)$sv->studentCode, ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string)$sv->fullName, ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string)$sv->gender, ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="d-flex gap-1">
                                <a class="btn btn-warning btn-sm" href="?edit_id=<?= (int)$sv->id ?><?= $keyword !== '' ? '&q=' . urlencode($keyword) : '' ?>">Sửa</a>
                                <form method="POST" onsubmit="return confirm('Xóa sinh viên này?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= (int)$sv->id ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="createModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Thêm sinh viên</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body vstack gap-2">
                <input type="hidden" name="action" value="create">
                <input type="text" name="studentcode" class="form-control" placeholder="Mã SV (VD: SV007)" required>
                <input type="text" name="fullname" class="form-control" placeholder="Họ tên" required>
                <input type="text" name="phone" class="form-control" placeholder="Điện thoại">
                <select name="gender" class="form-select">
                    <option value="Nam">Nam</option>
                    <option value="Nữ">Nữ</option>
                </select>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-success">Lưu</button>
            </div>
        </form>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>