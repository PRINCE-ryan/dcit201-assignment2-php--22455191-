
<?php
declare(strict_types=1);

// Name: Acheampong Prince Ryan  22455191 Q4

require_once 'ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $header = "# " . $this->title . "\n\n";

        $header .= "| " . implode(" | ", $columns) . " |";

        $header .= "\n|";

        foreach ($columns as $column) {
            $header .= " --- |";
        }

        return $header;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(
            " | ",
            array_map(
                fn($value) => (string) $value,
                array_values($row)
            )
        ) . " |";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}
