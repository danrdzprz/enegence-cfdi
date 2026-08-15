<?php

namespace Src\PAC\Domain\Contracts;

interface PACCatalogContract
{
    public function catalogsProductsOrServices(string $keyword);

    public function catalogsUnits(string $keyword );//

    public function catalogsCurrencies(string $keyword );//

    public function catalogsPaymentForms( );//

    public function catalogsPaymentMethods();//

    public function catalogsCfdiTypes();//

    public function catalogsCfdiUses();//

    public function catalogsNameIds( );

    public function catalogsFiscalRegimens();//
}
