<?php
declare(strict_types=1);

// ADZINYO VICTORIA | 22461089 | Q4

class CsvExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'csv';
    }

    protected function formatHeader(array $columns): string
    {
        return implode(',', $columns);
    }

    protected function formatRow(array $row): string
    {
        $values = array_map(static fn($value): string => (string) $value, array_values($row));
        return implode(',', $values);
    }

    protected function formatFooter(int $count): string
    {
        // A line that starts with # is a comment in many CSV readers.
        return '# ' . parent::formatFooter($count);
    }
}
