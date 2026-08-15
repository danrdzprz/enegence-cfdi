<?php

namespace Src\PAC\Infrastructure\Repositories;

use Src\PAC\Domain\Contracts\PACCatalogContract;

use GuzzleHttp\Client;
use GuzzleHttp\Psr7;
use GuzzleHttp\Exception\ClientException;

use App\Helpers\LoadEnv;

class PACCatalogRepository implements PACCatalogContract
{
    private $facturama_conf = [
        'host' => ''
    ];
    private $token = null;
    private $client = null;

    public function __construct()
    {
        $env = new LoadEnv();


        $this->facturama_conf['host'] = $env->get('FACTURAMA_HOST');

        $this->token = base64_encode("{$env->get('FACTURAMA_USER')}:{$env->get('FACTURAMA_PASSWORD')}");

        $this->client = new Client([
            'verify' => false,
        ]);
    }

    /**
     * Catalogo productos y servicios
     *
     * @param  string  $serial
     * @return string
     */
    public function catalogsProductsOrServices($keyword = "desarrollo")
    {
        $response = $this->client->request(
            'GET',
            "{$this->facturama_conf['host']}/Catalogs/ProductsOrServices?keyword={$keyword}",
            [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Authorization' => 'Basic' . ' ' . $this->token,
                ]
            ]
        );
        $data = json_decode($response->getBody(), true);
        return $data;
    }


     /**
     * Catalogo productos y servicios
     *
     * @param  string  $serial
     * @return string
     */
    public function catalogsUnits(?string $keyword = null)
    {
        $route =  ! empty( $keyword ) ? "{$this->facturama_conf['host']}/Catalogs/Units?keyword={$keyword}" : "{$this->facturama_conf['host']}/Catalogs/Units";
        $response = $this->client->request(
            'GET',
            $route,
            [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Authorization' => 'Basic' . ' ' . $this->token,
                ]
            ]
        );
        $data = json_decode($response->getBody(), true);
        return $data;
    }

     /**
     * Catalogo monedas
     *
     * @param  string  $serial
     * @return string
     */
    public function catalogsCurrencies($keyword = "")
    {
        $response = $this->client->request(
            'GET',
            "{$this->facturama_conf['host']}/Catalogs/Currencies?keyword={$keyword}",
            [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Authorization' => 'Basic' . ' ' . $this->token,
                ]
            ]
        );
        $data = json_decode($response->getBody(), true);
        return $data;
    }

    /**
     * Catalogo formas de pago
     *
     * @param  string  $serial
     * @return string
     */
    public function catalogsPaymentForms()
    {

        // $route =  ! isset( $keyword ) ? "{$this->facturama_conf['host']}/Catalogs/PaymentForms?keyword={$keyword}" : "{$this->facturama_conf['host']}/Catalogs/PaymentForms";
        $route = "{$this->facturama_conf['host']}/Catalogs/PaymentForms";
        $response = $this->client->request(
            'GET',
            $route,
            [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Authorization' => 'Basic' . ' ' . $this->token,
                ]
            ]
        );
        $data = json_decode($response->getBody(), true);
        return $data;
    }

    /**
     * Catalogo NameIds
     *
     * @param  string  $serial
     * @return string
     */
    public function catalogsNameIds()
    {
        $response = $this->client->request(
            'GET',
            "{$this->facturama_conf['host']}/Catalogs/NameIds",
            [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Authorization' => 'Basic' . ' ' . $this->token,
                ]
            ]
        );
        $data = json_decode($response->getBody(), true);
        return $data;
    }

    /**
     * Catalogo metodos de pago
     *
     * @param  string  $serial
     * @return string
     */
    public function catalogsPaymentMethods()
    {
        $response = $this->client->request(
            'GET',
            "{$this->facturama_conf['host']}/Catalogs/PaymentMethods",
            [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Authorization' => 'Basic' . ' ' . $this->token,
                ]
            ]
        );
        $data = json_decode($response->getBody(), true);
        return $data;
    }

     /**
     * Catalogo tipos de comprobante
     *
     * @param  string  $serial
     * @return string
     */
    public function catalogsCfdiTypes()
    {
        $response = $this->client->request(
            'GET',
            "{$this->facturama_conf['host']}/Catalogs/CfdiTypes",
            [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Authorization' => 'Basic' . ' ' . $this->token,
                ]
            ]
        );
        $data = json_decode($response->getBody(), true);
        return $data;
    }

    /**
     * Catalogo usos de CFDI
     *
     * @param  string  $serial
     * @return string
     */
    public function catalogsCfdiUses()
    {
        $response = $this->client->request(
            'GET',
            "{$this->facturama_conf['host']}/Catalogs/CfdiUses",
            [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Authorization' => 'Basic' . ' ' . $this->token,
                ]
            ]
        );
        $data = json_decode($response->getBody(), true);
        return $data;
    }

    /**
     * Catalogo regimenes fiscales
     *
     * @param  string  $serial
     * @return string
     */
    public function catalogsFiscalRegimens()
    {
        $response = $this->client->request(
            'GET',
            "{$this->facturama_conf['host']}/Catalogs/FiscalRegimens",
            [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Authorization' => 'Basic' . ' ' . $this->token,
                ]
            ]
        );
        $data = json_decode($response->getBody(), true);
        return $data;
    }
}