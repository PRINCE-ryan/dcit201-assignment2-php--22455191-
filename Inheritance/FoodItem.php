
<?php
declare(strict_types=1);

// Name: Acheampong Prince Ryan  22455191 Q2

require_once 'Product.php';

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate
    ) {
        $date = DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $expiryDate
        );

        if (
            $date === false ||
            $date->format('Y-m-d') !== $expiryDate
        ) {
            throw new InvalidArgumentException(
                "Expiry date must be in Y-m-d format."
            );
        }

        parent::__construct($name, $price, $sku);
    }

    public function isExpired(string $today): bool
    {
        return $this->expiryDate < $today;
    }

    protected function getAdditionalDetails(): string
    {
        return "Expiry Date: " . $this->expiryDate;
    }
}
