<?php

use Src\PAC\Domain\Contracts\PACCatalogContract;


class LoadCatalogs
{
    private PACCatalogContract $catalogService;

    public function __construct(PACCatalogContract $catalogService)
    {
        $this->catalogService = $catalogService;
    }

    public function loadCatalogs(array &$catalogs): void
    {
        foreach ($catalogs as $key => $type) {
            try {
                $values = cdfiCatalogValues($type);
                $catalogs[$key] = $values;
            } catch (RuntimeException $e) {
                // Manejar el error según sea necesario, por ejemplo, registrar el error o mostrar un mensaje.
                error_log("Error al cargar el catálogo '{$type}': " . $e->getMessage());
                $catalogs[$key] = []; // Asignar un arreglo vacío en caso de error.
            }
        }
    }
}