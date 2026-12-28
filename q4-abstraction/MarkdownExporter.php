<?php
declare(strict_types=1);

// ADZINYO VICTORIA | 22461089 | Q4

class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'md';
    }

    protected function formatHeader(array $columns): string
    {
        $heading = '# ' . $this->title;
        $header = '| ' . implode(' | ', $columns) . ' |';
        $separator = '| ' . implode(' | ', array_map(static fn(string $column): string => '---', $columns)) . ' |';
        return $heading . "\n\n" . $header . "\n" . $separator;
    }

    protected function formatRow(array $row): string
    {
        $values = array_map(static fn($value): string => (string) $value, array_values($row));
        return '| ' . implode(' | ', $values) . ' |';
    }

    protected function formatFooter(int $count): string
    {
        return "\n" . parent::formatFooter($count);
    }
}
