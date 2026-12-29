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
            $this->studentCode =$studentCode;
            $this->fullName =$fullName;
            $this->phone =$phone;
            $this->gender =$gender;
        }
    }
}

$host = 'localhost';$port = 3306;
$database = 'lethanhdat_mydb1';
$username = 'root';$password = '';

$keyword = trim($_GET['q'] ?? '');$students = [];
$error = '';$conn = null;
$stmt = null;

try {
    $dsn = "mysql:host={$host};port={$port};dbname={$database};charset=utf8mb4";
    $conn = new PDO($dsn, $username,$password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    if ($keyword !== '') {$sql = 'SELECT id, studentcode, fullname, phone, gender, created_at
                FROM students
                WHERE fullname LIKE :keyword
                ORDER BY id ASC';
        $stmt = $conn->prepare($sql);
        $stmt->execute([':keyword' => '\%' .$keyword . '%']);
    } else {
        $sql = 'SELECT id, studentcode, fullname, phone, gender, created_at
                FROM students
                ORDER BY id ASC';
        $stmt =$conn->prepare($sql);$stmt->execute();
    }

    foreach ($stmt->fetchAll() as $row) {$studentCode = (string)($row['studentcode'] ?? $row['studentCode'] ?? '');
        $fullName    = (string)($row['fullname'] ?? $row['fullName'] ?? '');$phone       = isset($row['phone']) ? (string)$row['phone'] : '';
        $gender      = (string)($row['gender'] ?? '');

        $s = new Student($studentCode,$fullName, $phone,$gender);
        if (isset($row['id']) && property_exists($s, 'id')) {
            $s->id = (int)$row['id'];
        }
        $createdAt = $row['created_at'] ?? $row['createdAt'] ?? null;
        if ($createdAt !== null && property_exists($s, 'createdAt')) {
            $s->createdAt = (string)$createdAt;
        }
        $students[] =$s;
    }
} catch (PDOException $e) {$error = 'Lỗi PDO: ' . $e->getMessage();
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
    <title>Danh sách sinh viên - PDO MySQL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4" style="max-width: 860px;">
    <div class="card shadow-sm">
        <div class="card-body">
            <h4 class="fw-bold mb-3">DANH SÁCH SINH VIÊN</h4>

            <form method="GET" class="row g-2 mb-2">
                <div class="col">
                    <input type="text" name="q" class="form-control" placeholder="Nhập họ tên (VD: Nguyễn)"
                           value="<?= htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary">Tìm kiếm</button>
                </div>
            </form>

            <?php if ($error !== ''): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
            <?php else: ?>
                <div class="text-muted small mb-3">Tìm thấy <?= count($students) ?> sinh viên</div>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>STT</th>
                                <th>Mã SV</th>
                                <th>Họ tên</th>
                                <th>Điện thoại</th>
                                <th>Giới tính</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (empty($students)): ?>
                            <tr><td colspan="5" class="text-center text-muted">Không có dữ liệu</td></tr>
                        <?php else: ?>
                            <?php foreach ($students as $i =>$sv): ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    <td><?= htmlspecialchars((string)$sv->studentCode, ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars((string)$sv->fullName, ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars((string)$sv->phone, ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars((string)$sv->gender, ENT_QUOTES, 'UTF-8') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>