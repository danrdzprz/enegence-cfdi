<?php
namespace Src\PAC\Application\DTOs\CFDI;

final class CfdiDTO
{
    public function __construct(
        public readonly string $Id,
        public readonly string $CfdiType,
        public readonly string $Type,
        public readonly string $Serie,
        public readonly string $Folio,
        public readonly string $Date,
        public readonly string $CertNumber,
        public readonly string $PaymentTerms,
        public readonly ?string $PaymentConditions,
        public readonly string $PaymentMethod,
        public readonly string $ExpeditionPlace,
        public readonly float $ExchangeRate,
        public readonly string $Currency,
        public readonly float $Subtotal,
        public readonly float $Discount,
        public readonly float $Total,
        public readonly string $Observations,
        public readonly Issuer $Issuer,
        public readonly Receiver $Receiver,
        public readonly array $Items,
        public readonly array $Taxes,
        public readonly Complement $Complement,
        public readonly string $Status,
        public readonly string $OriginalString
    ) {
       
    }

    public static function create(array $data): CfdiEntity
    {
        return new CfdiEntity(
            $data['Id'],
            $data['CfdiType'],
            $data['Type'],
            $data['Serie'],
            $data['Folio'],
            $data['Date'],
            $data['CertNumber'],
            $data['PaymentTerms'],
            $data['PaymentConditions'] ?? null,
            $data['PaymentMethod'],
            $data['ExpeditionPlace'],
            $data['ExchangeRate'],
            $data['Currency'],
            $data['Subtotal'],
            $data['Discount'],
            $data['Total'],
            $data['Observations'],
            Issuer::create($data['Issuer']),
            Receiver::create($data['Receiver']),
            array_map(fn($item) => Item::create($item), $data['Items']),
            array_map(fn($tax) => Tax::create($tax), $data['Taxes']),
            Complement::create($data['Complement']),
            $data['Status'],
            $data['OriginalString']
        );
    }

    public function toArray(): array
    {
        return [
            'Id' => $this->Id,
            'CfdiType' => $this->CfdiType,
            'Type' => $this->Type,
            'Serie' => $this->Serie,
            'Folio' => $this->Folio,
            'Date' => $this->Date,
            'CertNumber' => $this->CertNumber,
            'PaymentTerms' => $this->PaymentTerms,
            'PaymentConditions' => $this->PaymentConditions,
            'PaymentMethod' => $this->PaymentMethod,
            'ExpeditionPlace' => $this->ExpeditionPlace,
            'ExchangeRate' => $this->ExchangeRate,
            'Currency' => $this->Currency,
            'Subtotal' => $this->Subtotal,
            'Discount' => $this->Discount,
            'Total' => $this->Total,
            'Observations' => $this->Observations,
            'Issuer' => $this->Issuer->toArray(),
            'Receiver' => $this->Receiver->toArray(),
            'Items' => array_map(fn($item) => $item->toArray(), $this->Items),
            'Taxes' => array_map(fn($tax) => $tax->toArray(), $this->Taxes),
            'Complement' => $this->Complement->toArray(),
            'Status' => $this->Status,
            'OriginalString' => $this->OriginalString,
        ];
    }
}

class Issuer
{

    public function __construct(
        public readonly string $FiscalRegime, 
        public readonly string $Rfc, 
        public readonly string $TaxName, 
        public readonly string $Phone
        )
    {
    }

    public static function create(array $data): Issuer
    {
        return new self(
            $data['FiscalRegime'],
            $data['Rfc'],
            $data['TaxName'],
            $data['Phone']
        );
    }

    public function toArray(): array
    {
        return [
            'FiscalRegime' => $this->FiscalRegime,
            'Rfc' => $this->Rfc,
            'TaxName' => $this->TaxName,
            'Phone' => $this->Phone,
        ];
    }
}

class Receiver
{
    public function __construct(
        public readonly string $Rfc, 
        public readonly string $Name
    )
    {}

    public static function create(array $data): Receiver
    {
        return new self(
            $data['Rfc'],
            $data['Name']
        );
    }

    public function toArray(): array
    {
        return [
            'Rfc' => $this->Rfc,
            'Name' => $this->Name,
        ];
    }
}

class Item
{

    public function __construct(
        public readonly string $ProductCode,
        public readonly ?string $IdentificationNumber,
        public readonly string $UnitCode,
        public readonly float $Discount,
        public readonly int $Quantity,
        public readonly string $Unit,
        public readonly string $Description,
        public readonly float $UnitValue,
        public readonly float $Total
    ) {
    }

    public static function create(array $data): Item
    {
        return new self(
            $data['ProductCode'],
            $data['IdentificationNumber'] ?? null,
            $data['UnitCode'],
            $data['Discount'],
            $data['Quantity'],
            $data['Unit'],
            $data['Description'],
            $data['UnitValue'],
            $data['Total']
        );
    }

    public function toArray(): array
    {
        return [
            'ProductCode' => $this->ProductCode,
            'IdentificationNumber' => $this->IdentificationNumber,
            'UnitCode' => $this->UnitCode,
            'Discount' => $this->Discount,
            'Quantity' => $this->Quantity,
            'Unit' => $this->Unit,
            'Description' => $this->Description,
            'UnitValue' => $this->UnitValue,
            'Total' => $this->Total,
        ];
    }
}

class Tax
{
    public function __construct(
        public readonly float $Total,
        public readonly string $Name,
        public readonly float $Rate,
        public readonly string $Type
    )
    {
    }

    public static function create(array $data): Tax
    {
        return new self(
            $data['Total'],
            $data['Name'],
            $data['Rate'],
            $data['Type']
        );
    }

    public function toArray(): array
    {
        return [
            'Total' => $this->Total,
            'Name' => $this->Name,
            'Rate' => $this->Rate,
            'Type' => $this->Type,
        ];
    }
}

class Complement
{
    public function __construct(
        public readonly TaxStamp $TaxStamp
        )
    {
    }
    public static function create(array $data): Complement
    {
        return new self(
            TaxStamp::create($data['TaxStamp'])
        );
    }

    public function toArray(): array
    {
        return [
            'TaxStamp' => $this->TaxStamp->toArray(),
        ];
    }
}

class TaxStamp
{
    public function __construct(
        public readonly string $Uuid,
        public readonly string $Date,
        public readonly string $CfdiSign,
        public readonly string $SatCertNumber,
        public readonly string $SatSign,
        public readonly string $RfcProvCertif,
        public readonly string $AutNumProvCertif
    ) {
    }

    public static function create(array $data): TaxStamp
    {
        return new self(
            $data['Uuid'],
            $data['Date'],
            $data['CfdiSign'],
            $data['SatCertNumber'],
            $data['SatSign'],
            $data['RfcProvCertif'],
            $data['AutNumProvCertif']
        );
    }
    public function toArray(): array
    {
        return [
            'Uuid' => $this->Uuid,
            'Date' => $this->Date,
            'CfdiSign' => $this->CfdiSign,
            'SatCertNumber' => $this->SatCertNumber,
            'SatSign' => $this->SatSign,
            'RfcProvCertif' => $this->RfcProvCertif,
            'AutNumProvCertif' => $this->AutNumProvCertif,
        ];
    }
}