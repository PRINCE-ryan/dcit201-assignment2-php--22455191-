
<?php
declare(strict_types=1);

// Name: Acheampong Prince Ryan  22455191 Q2

require_once 'ElectronicItem.php';

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGB
    ) {
        parent::__construct(
            $name,
            $price,
            $sku,
            $warrantyMonths
        );
    }

    protected function getAdditionalDetails(): string
    {
        return parent::getAdditionalDetails()
            . " | Storage: " . $this->storageGB . "GB";
    }
}
