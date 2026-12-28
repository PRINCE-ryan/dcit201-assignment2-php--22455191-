
<?php
declare(strict_types=1);

// Name: Acheampong Prince Ryan  22455191 Q4

require_once 'Exportable.php';

function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {
    $directory = __DIR__ . '/output';

    if (!is_dir($directory)) {
        mkdir($directory, 0777, true);
    }

    if (
        $basename === '' ||
        basename($basename) !== $basename
    ) {
        throw new InvalidArgumentException(
            "Invalid report filename."
        );
    }

    $filePath = $directory . '/'
        . $basename . '.' . $e->getFileExtension();

    $result = file_put_contents(
        $filePath,
        $e->export($rows)
    );

    if ($result === false) {
        throw new RuntimeException(
            "Could not save report."
        );
    }

    return $filePath;
}
