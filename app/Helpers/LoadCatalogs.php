<?php

namespace App\Helpers;

use Src\PAC\Domain\Contracts\PACCatalogContract;

class LoadCatalogs
{
    private PACCatalogContract $catalogService;

    public function __construct(PACCatalogContract $catalogService)
    {
        $this->catalogService = $catalogService;
    }

    public function loadCatalogs(): array
    {
        $catalogs['TipoDeComprobante'] = $this->catalogService->catalogsCfdiTypes();
        $catalogs['Moneda'] = $this->catalogService->catalogsCurrencies();
        $catalogs['FormaPago'] = $this->catalogService->catalogsPaymentForms();
        $catalogs['MetodoPago'] = $this->catalogService->catalogsPaymentMethods();
        $catalogs['RegimenFiscal'] = $this->catalogService->catalogsFiscalRegimens();
        $catalogs['UsoCFDI'] = $this->catalogService->catalogsCfdiUses();
        $catalogs['ClaveUnidad'] = $this->catalogService->catalogsUnits();
        $catalogs['ClaveProdServ'] = $this->catalogService->catalogsProductsOrServices('Servicio');
        $catalogs['NameIds'] = $this->catalogService->catalogsNameIds();
        return $catalogs;
    }
    // catalogs has Name And Value attributes render as key value pair for select options
    function renderCatalogsAsSelectOptions(array $catalogs, string $defaultValue = ''): string
    {
        return implode('', array_map(fn($item) => "<option value=\"{$item['Value']}\" " . ($item['Value'] === $defaultValue ? 'selected' : '') . ">{$item['Name']}</option>", $catalogs));
    }

    // for NameIds catalog, render with NAme and Type as key value pair for select options
    public function renderNameIdsAsSelectOptions(array $catalogs, string $defaultValue = ''): string
    {
        return implode('', array_map(fn($item) => "<option value=\"{$item['Name']}\" " . ($item['Name'] === $defaultValue ? 'selected' : '') . ">{$item['Name']} ({$item['Type']})</option>", $catalogs));
    }

    // for units catalog, render with Name and ShortName as key value pair for select options
    public function renderUnitsAsSelectOptions(array $catalogs, string $defaultValue = ''): string
    {
        return implode('', array_map(fn($item) => "<option value=\"{$item['Value']}\" " . ($item['Value'] === $defaultValue ? 'selected' : '') . ">{$item['Name']} ({$item['ShortName']})</option>", $catalogs));
    }

    // for key units catalog, render with Value and Value as key value pair for select options
    public function renderKeyUnitsAsSelectOptions(array $catalogs, string $defaultValue = ''): string
    {
        return implode('', array_map(fn($item) => "<option value=\"{$item['Value']}\" " . ($item['Value'] === $defaultValue ? 'selected' : '') . ">{$item['Value']}</option>", $catalogs));
    }
}
