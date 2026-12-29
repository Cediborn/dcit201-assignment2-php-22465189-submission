<?php
declare(strict_types=1);

// Name: Adjei Damien Ntiamoah
// Student ID: 22465189
// Question 1: Encapsulation

class StudentRecord
{
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        if (!preg_match('/^\d{8}$/', $studentId)) {
            throw new InvalidArgumentException("Student ID must contain exactly 8 digits.");
        }

        $this->setName($name);
    }

    public function setName(string $name): void
    {
        $name = trim($name);

        if ($name === '') {
            throw new InvalidArgumentException("Name cannot be empty.");
        }

        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        if (!preg_match('/^[A-Z]{4} \d{3}$/', $courseCode)) {
            return false;
        }

        if ($score < 0 || $score > 100 || array_key_exists($courseCode, $this->scores)) {
            return false;
        }

        $this->scores[$courseCode] = $score;
        return true;
    }

    public function getScore(string $courseCode): ?float
    {
        return $this->scores[$courseCode] ?? null;
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        if ($this->scores === []) {
            return 0.0;
        }

        return round(array_sum($this->scores) / count($this->scores), 2);
    }

    public function getGrade(string $courseCode): string
    {
        $score = $this->getScore($courseCode);

        if ($score === null) {
            return "N/A";
        }

        return match (true) {
            $score >= 80 => "A",
            $score >= 75 => "B+",
            $score >= 70 => "B",
            $score >= 65 => "C+",
            $score >= 60 => "C",
            $score >= 55 => "D+",
            $score >= 50 => "D",
            $score >= 45 => "E",
            default => "F",
        };
    }
}

echo "=== STUDENT ACADEMIC RECORD ===\n";

try {
    $record = new StudentRecord("22465189", "Adjei Damien Ntiamoah");

    echo "Student: " . $record->getName() . "\n";
    echo "Student ID: " . $record->studentId . "\n\n";

    echo "Adding scores:\n";
    var_export($record->addScore("DCIT 201", 85.0)); echo " - DCIT 201\n";
    var_export($record->addScore("MATH 121", 78.0)); echo " - MATH 121\n";
    var_export($record->addScore("STAT 111", 66.0)); echo " - STAT 111\n";

    echo "\nRejected entries:\n";
    var_export($record->addScore("DCIT 202", 105.0)); echo " - score above 100\n";
    var_export($record->addScore("DCIT 201", 90.0)); echo " - duplicate course\n";
    var_export($record->addScore("dcit-201", 70.0)); echo " - badly formatted course code\n";

    echo "\n\nCourse count: " . $record->getCourseCount() . "\n";
    echo "Average: " . number_format($record->getAverage(), 2) . "\n";
    echo "DCIT 201 grade: " . $record->getGrade("DCIT 201") . "\n";
    echo "MATH 121 grade: " . $record->getGrade("MATH 121") . "\n";
    echo "STAT 111 grade: " . $record->getGrade("STAT 111") . "\n";
    echo "Unknown course grade: " . $record->getGrade("DCIT 299") . "\n";

    echo "\nException demonstrations:\n";
    try {
        $record->setName("   ");
    } catch (InvalidArgumentException $e) {
        echo "Empty name rejected: " . $e->getMessage() . "\n";
    }

    try {
        echo $record->scores;
    } catch (Error $e) {
        echo "Private scores access denied: " . $e->getMessage() . "\n";
    }

    try {
        $record->studentId = "12345678";
    } catch (Error $e) {
        echo "Readonly student ID cannot be changed: " . $e->getMessage() . "\n";
    }
} catch (InvalidArgumentException $e) {
    echo "Record creation failed: " . $e->getMessage() . "\n";
}
