
<?php
declare(strict_types=1);

// Name: Acheampong Prince Ryan  22455191 Q3

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
