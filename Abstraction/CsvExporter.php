
<?php
declare(strict_types=1);

// Name: Acheampong Prince Ryan  22455191 Q4

require_once 'ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(',', $columns);
    }

    protected function formatRow(array $row): string
    {
        return implode(',', array_map(
            fn($value) => (string) $value,
            array_values($row)
        ));
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}
