<?php

namespace Src\PAC\Domain\Entities;

final class Item
{
    public function __construct(
        public readonly string $IdProduct,
        public readonly string $Description,
        public readonly string $ProductCode,
        public readonly string $UnitCode,
        public readonly string $TaxObject,
        public readonly float $Quantity,
        public readonly float $UnitPrice,
        public readonly float $Subtotal,
        public readonly ?float $Discount,
        public readonly float $Total,
        public readonly array $Taxes,
    ) {
    }

    public static function create(array $data): static
    {
        return new self(
            IdProduct: $data['IdProduct'],
            Description: $data['Description'],
            ProductCode: $data['ProductCode'],
            UnitCode: $data['UnitCode'],
            TaxObject: $data['TaxObject'],
            Quantity: $data['Quantity'],
            UnitPrice: $data['UnitPrice'],
            Subtotal: $data['Subtotal'],
            Discount: $data['Discount'] ?? null,
            Total: $data['Total'],
            Taxes: $data['Taxes'],
        );
    }

    public function toArray(): array
    {
        return [
            'IdProduct' => $this->IdProduct,
            'Description' => $this->Description,
            'ProductCode' => $this->ProductCode,
            'UnitCode' => $this->UnitCode,
            'TaxObject' => $this->TaxObject,
            'Quantity' => $this->Quantity,
            'UnitPrice' => $this->UnitPrice,
            'Subtotal' => $this->Subtotal,
            'Discount' => $this->Discount ?? null,
            'Total' => $this->Total,
            'Taxes' => $this->Taxes,
        ];
    }
}
