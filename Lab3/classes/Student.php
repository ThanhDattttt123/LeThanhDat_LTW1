<?php

class Student
{
    // Properties - Thuộc tính
    public string $studentId;
    public string $fullName;
    public string $gender;
    public int $birthYear;
    public float $scoreHtml;
    public float $scoreCss;
    public float $scorePhp;

    // Constructor - Phương thức khởi tạo
    public function __construct(
        string $studentId,
        string $fullName,
        string $gender,
        int $birthYear,
        float $scoreHtml,
        float $scoreCss,
        float $scorePhp
    ) {
        $this->studentId = $studentId;
        $this->fullName = $fullName;
        $this->gender = $gender;
        $this->birthYear = $birthYear;
        $this->scoreHtml = $scoreHtml;
        $this->scoreCss = $scoreCss;
        $this->scorePhp = $scorePhp;
    }

    // ======= Methods =======

    /**
     * Tính tổng điểm 3 môn
     * @return float
     */
    public function getTotalScore(): float
    {
        return $this->scoreHtml + $this->scoreCss + $this->scorePhp;
    }

    /**
     * Trả về tuổi của sinh viên dựa trên năm sinh
     * @return int
     */
    public function getAge(): int
    {
        return (int)date("Y") - $this->birthYear;
    }

    /**
     * Trả về điểm trung bình 3 môn (làm tròn 2 chữ số thập phân)
     * @return float
     */
    public function getAverage(): float
    {
        return round($this->getTotalScore() / 3, 2);
    }

    /**
     * Trả về xếp loại dựa trên điểm trung bình
     * @return string
     */
    public function getRank(): string
    {
        $avg = $this->getAverage();

        if ($avg >= 9.0) {
            return "Xuất sắc";
        } elseif ($avg >= 8.0) {
            return "Giỏi";
        } elseif ($avg >= 6.5) {
            return "Khá";
        } elseif ($avg >= 5.0) {
            return "Trung bình";
        } else {
            return "Yếu";
        }
    }

    /**
     * Kiểm tra điều kiện đạt học bổng (Điểm TB >= 8.0 và không có môn nào dưới 6.5)
     * @return string
     */
    public function getScholarship(): string
    {
        if (
            $this->getAverage() >= 8.0 &&
            $this->scoreHtml >= 6.5 &&
            $this->scoreCss >= 6.5 &&
            $this->scorePhp >= 6.5
        ) {
            return "Đạt học bổng";
        }
        return "Không";
    }

    /**
     * Hiển thị thông tin sinh viên dạng 1 dòng <tr> trong bảng
     * @return void
     */
    public function showInfo(): void
    {
        echo "<tr>";
        echo "<td>{$this->studentId}</td>";
        echo "<td>{$this->fullName}</td>";
        echo "<td class='text-center'>{$this->gender}</td>";
        echo "<td class='text-center'>{$this->birthYear}</td>";
        echo "<td class='text-center'>" . $this->getAge() . "</td>";
        echo "<td class='text-center'>{$this->scoreHtml}</td>";
        echo "<td class='text-center'>{$this->scoreCss}</td>";
        echo "<td class='text-center'>{$this->scorePhp}</td>";
        echo "<td class='text-center fw-bold'>" . $this->getTotalScore() . "</td>";
        echo "<td class='text-center'>" . $this->getAverage() . "</td>";
        echo "<td class='text-center'>{$this->getRank()}</td>";
        echo "<td class='text-center'>{$this->getScholarship()}</td>";
        echo "</tr>";
    }
}