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
            $this->id         = (int)($row['id'] ?? 0);
            $this->studentcode = (string)($row['studentcode'] ?? '');
            $this->fullname   = (string)($row['fullname'] ?? '');
            $this->phone      = (string)($row['phone'] ?? '');
            $this->gender     = (string)($row['gender'] ?? '');
            $this->created_at = (string)($row['created_at'] ?? '');
        }
    }
}

$host = '127.0.0.1';
$db   = 'lethanhdat_mydb1';$user = 'root';
$pass = '';$charset = 'utf8mb4';

$keyword = trim((string)($_GET['q'] ?? ''));
/** @var Student[] $students */$students = [];
$error = '';$pdo = null;

try {
    $dsn = "mysql:host={$host};dbname={$db};charset={$charset}";
    $pdo = new PDO($dsn, $user,$pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);

    if ($keyword !== '') {$sql = 'SELECT id, studentcode, fullname, phone, gender, created_at
                FROM students
                WHERE fullname LIKE :keyword
                ORDER BY id ASC';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':keyword' => '\%' .$keyword . '%']);
    } else {
        $sql = 'SELECT id, studentcode, fullname, phone, gender, created_at
                FROM students
                ORDER BY id ASC';
        $stmt =$pdo->prepare($sql);$stmt->execute();
    }

    foreach ($stmt->fetchAll() as$row) {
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
    <title>Danh sách sinh viên - PDO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-4">
<div class="container">
    <h3 class="mb-3">DANH SÁCH SINH VIÊN</h3>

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

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <table class="table table-bordered bg-white">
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
            <?php if (!$students): ?>
                <tr><td colspan="5" class="text-center text-muted">Không có dữ liệu</td></tr>
            <?php endif; ?>
            <?php foreach ($students as $i =>$sv): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($sv->studentcode, ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($sv->fullname, ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($sv->phone, ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($sv->gender, ENT_QUOTES, 'UTF-8') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>