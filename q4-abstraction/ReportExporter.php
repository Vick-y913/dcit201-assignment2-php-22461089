<?php
declare(strict_types=1);

// ADZINYO VICTORIA | 22461089 | Q4

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    // The header line for the first row's column names.
    abstract protected function formatHeader(array $columns): string;

    // One line for each data row.
    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return 'Number of records: ' . $count . ' | ' . $this->stamp($this->date);
    }

    // The export steps are the same for every exporter, so this method is final.
    final public function export(array $rows): string
    {
        if ($rows === []) {
            throw new InvalidArgumentException('Cannot export an empty report.');
        }
        $first = reset($rows);
        $columns = array_keys($first);

        $lines = [];
        $lines[] = $this->formatHeader($columns);
        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }
        $lines[] = $this->formatFooter(count($rows));

        return implode("\n", $lines) . "\n";
    }
}
