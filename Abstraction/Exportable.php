
<?php
declare(strict_types=1);

// Name: Acheampong Prince Ryan  22455191 Q4

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
