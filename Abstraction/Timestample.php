
<?php
declare(strict_types=1);

// Name: Acheampong Prince Ryan  22455191 Q4

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}
