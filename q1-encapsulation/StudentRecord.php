<?php
declare(strict_types=1);

// Name: Godwin Oppong | Student ID: 22463037 | Question 1
class StudentRecord
{
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        if (!preg_match('/^\d{8}$/', $studentId)) {
            throw new InvalidArgumentException('Student ID must be exactly 8 digits.');
        }

        $this->setName($name);
    }

    public function setName(string $name): void
    {
        $cleanName = trim($name);

        if ($cleanName === '') {
            throw new InvalidArgumentException('Name cannot be empty.');
        }

        $this->name = $cleanName;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        $validCourseCode = preg_match('/^[A-Z]{4} \d{3}$/', $courseCode) === 1;
        $validScore = $score >= 0 && $score <= 100;
        $courseAlreadyAdded = array_key_exists($courseCode, $this->scores);

        if (!$validCourseCode || !$validScore || $courseAlreadyAdded) {
            return false;
        }

        $this->scores[$courseCode] = $score;
        return true;
    }

    public function getScore(string $courseCode): ?float
    {
        if (!array_key_exists($courseCode, $this->scores)) {
            return null;
        }

        return $this->scores[$courseCode];
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        if (count($this->scores) === 0) {
            return 0.0;
        }

        $total = array_sum($this->scores);
        $average = $total / count($this->scores);
        return round($average, 2);
    }

    public function getGrade(string $courseCode): string
    {
        $score = $this->getScore($courseCode);

        if ($score === null) {
            return 'N/A';
        }

        return match (true) {
            $score >= 80 => 'A',
            $score >= 75 => 'B+',
            $score >= 70 => 'B',
            $score >= 65 => 'C+',
            $score >= 60 => 'C',
            $score >= 55 => 'D+',
            $score >= 50 => 'D',
            $score >= 45 => 'E',
            default => 'F',
        };
    }
}
