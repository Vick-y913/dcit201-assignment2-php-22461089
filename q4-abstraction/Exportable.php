<?php
declare(strict_types=1);

// ADZINYO VICTORIA | 22461089 | Q4

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
