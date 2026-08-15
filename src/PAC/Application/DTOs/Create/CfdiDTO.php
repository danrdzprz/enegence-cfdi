<?php

namespace Src\PAC\Application\DTOs\Create;

use Src\PAC\Application\DTOs\Create\Items;

class CreateCfdiBillDto
{
    public function __construct(
        public string $Folio,
        public array $Issuer,
        public string $ExpeditionPlace,
        public array $Receiver,
        public string $PaymentForm,
        public string $PaymentMethod,
        public string $CfdiType,
        public string $Currency,
        public string $Date,
        public string $Total,
        public ?string $Observations,
        public Items $Items,
        public ?string $LogoUrl = null,
        public ?string $CurrencyExchangeRate = null
    ) {
    }

    public static function create(array $data)
    {
        return new self(
            Folio: $data["Folio"],
            Issuer: $data["Issuer"],
            ExpeditionPlace: $data["ExpeditionPlace"],
            Receiver: $data["Receiver"],
            PaymentForm: $data["PaymentForm"],
            PaymentMethod: $data["PaymentMethod"],
            CfdiType: $data["CfdiType"],
            Currency: $data["Currency"],
            Date: $data["Date"],
            Total: $data["Total"],
            Observations: $data["Observations"] ?? null,
            Items: Items::create($data["Items"]),
            LogoUrl: $data["LogoUrl"] ?? null,
            CurrencyExchangeRate: $data["CurrencyExchangeRate"] ?? null
        );
    }

    public function toArray(): array
    {
        return [
            'Folio' => $this->Folio,
            'Issuer' => $this->Issuer,
            'ExpeditionPlace' => $this->ExpeditionPlace,
            'Receiver' => $this->Receiver,
            'PaymentForm' => $this->PaymentForm,
            'PaymentMethod' => $this->PaymentMethod,
            'CfdiType' => $this->CfdiType,
            'Currency' => $this->Currency,
            'Date' => $this->Date,
            'Total' => $this->Total,
            'Observations' => $this->Observations,
            'Items' => $this->Items->toArray(),
            'LogoUrl' => $this->LogoUrl,
            'CurrencyExchangeRate' => $this->CurrencyExchangeRate,
        ];
    }
}
