<?php
require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/Student.php";

class StudentDAOPDO
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = DatabasePDO::getConnection();
    }

    private function mapRowToStudent(array $row): Student
    {
        $student = new Student(
            (string)($row["studentcode"] ?? $row["studentCode"] ?? ""),
            (string)($row["fullname"] ?? $row["fullName"] ?? ""),
            isset($row["phone"]) ? (string)$row["phone"] : "",
            (string)($row["gender"] ?? "")
        );

        if (isset($row["id"]) && property_exists($student, "id")) {
            $student->id = (int)$row["id"];
        }
        $createdAt = $row["created_at"] ?? $row["createdAt"] ?? null;
        if ($createdAt !== null && property_exists($student, "createdAt")) {
            $student->createdAt = (string)$createdAt;
        }

        return $student;
    }

    public function getAll(): array
    {
        $sql = "SELECT id, studentcode, fullname, phone, gender, created_at
                FROM students
                ORDER BY id DESC";
        $stmt = $this->conn->query($sql);

        $students = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $students[] = $this->mapRowToStudent($row);
        }
        return $students;
    }

    public function getById(int $id): ?Student
    {
        $sql = "SELECT id, studentcode, fullname, phone, gender, created_at
                FROM students
                WHERE id = :id
                LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([":id" => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? $this->mapRowToStudent($row) : null;
    }

    public function search(string $keyword): array
    {
        $sql = "SELECT id, studentcode, fullname, phone, gender, created_at
                FROM students
                WHERE fullname LIKE :keyword
                ORDER BY id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([":keyword" => "%" . trim($keyword) . "%"]);

        $students = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $students[] = $this->mapRowToStudent($row);
        }
        return $students;
    }

    public function insert(Student $student): bool
    {
        $sql = "INSERT INTO students (studentcode, fullname, phone, gender)
                VALUES (:studentcode, :fullname, :phone, :gender)";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ":studentcode" => $student->studentCode,
            ":fullname"    => $student->fullName,
            ":phone"       => $student->phone,
            ":gender"      => $student->gender,
        ]);
    }

    public function update(Student $student): bool
    {
        $sql = "UPDATE students
                SET studentcode = :studentcode,
                    fullname = :fullname,
                    phone = :phone,
                    gender = :gender
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ":id"          => $student->id,
            ":studentcode" => $student->studentCode,
            ":fullname"    => $student->fullName,
            ":phone"       => $student->phone,
            ":gender"      => $student->gender,
        ]);
    }

    public function delete(int $id): bool
    {
        $sql = "DELETE FROM students WHERE id = :id";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([":id" => $id]);
    }
}