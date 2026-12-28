<?php
declare(strict_types=1);

// ADZINYO VICTORIA | 22461089 | Q1

class StudentRecord
{
    /** @var array<string, float> Scores keyed by course code. */
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        if (preg_match('/^\d{8}$/', $studentId) !== 1) {
            throw new InvalidArgumentException("Student ID must be exactly 8 digits. Got: '$studentId'");
        }
        $this->setName($name);
    }

    public function setName(string $name): void
    {
        $name = trim($name);
        if ($name === '') {
            throw new InvalidArgumentException('Name cannot be empty.');
        }
        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        // Course code must be 4 capital letters, a space and 3 digits (for example DCIT 201).
        if (preg_match('/^[A-Z]{4} \d{3}$/', $courseCode) !== 1) {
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
        if ($this->scores === []) {
            return 0.0;
        }
        return round(array_sum($this->scores) / count($this->scores), 2);
    }

    public function getGrade(string $courseCode): string
    {
        if (!array_key_exists($courseCode, $this->scores)) {
            return 'N/A';
        }
        return match (true) {
            $this->scores[$courseCode] >= 80 => 'A',
            $this->scores[$courseCode] >= 75 => 'B+',
            $this->scores[$courseCode] >= 70 => 'B',
            $this->scores[$courseCode] >= 65 => 'C+',
            $this->scores[$courseCode] >= 60 => 'C',
            $this->scores[$courseCode] >= 55 => 'D+',
            $this->scores[$courseCode] >= 50 => 'D',
            $this->scores[$courseCode] >= 45 => 'E',
            default => 'F',
        };
    }
}
