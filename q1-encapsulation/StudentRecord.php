<?php

declare(strict_types=1);

//Nana Abena Frema Agyemang
//22451577
//Question: 1 - Encapsulation

class StudentRecord
{
    public array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {

        if (strlen($studentId) !== 8 || !ctype_digit($studentId)) {
            throw new InvalidArgumentException(
                "Student ID must contain exactly 8 digits."
            );
        }

    }

    public function setName(string $name): void
    {
        $name = trim($name);

        if ($name === "") {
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
        if (preg_match('/^[A-Z]{4} [0-9]{3}$/', $courseCode) !== 1) {
            return false;
        }

        if ($score < 0 || $score > 100) {
            return false;
        }

        if (array_key_exists($courseCode, $this->scores)) {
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
        if (count($this->scores) === 0) {
            return 0.0;
        }

        $total = array_sum($this->scores);

        $average = $total / count($this->scores);

        return round($average, 2);
    }

    public function getGrade(string $courseCode): string
    {
        if (!array_key_exists($courseCode, $this->scores)) {
            return "N/A";
        }

        $score = $this->scores[$courseCode];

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