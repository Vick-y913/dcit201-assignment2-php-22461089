<?php
declare(strict_types=1);

// ADZINYO VICTORIA | 22461089 | Q4

// Saves the export as output/<basename>.<extension> and returns the file path.
function saveReport(Exportable $e, array $rows, string $basename): string
{
    if (preg_match('/^[A-Za-z0-9_-]+$/', $basename) !== 1) {
        throw new InvalidArgumentException("Basename may only contain letters, digits, underscore and hyphen. Got: '$basename'");
    }

    $outputDir = __DIR__ . DIRECTORY_SEPARATOR . 'output';
    if (!is_dir($outputDir)) {
        mkdir($outputDir, 0777, true);
    }

    $path = $outputDir . DIRECTORY_SEPARATOR . $basename . '.' . $e->getFileExtension();
    file_put_contents($path, $e->export($rows));
    return $path;
}
