<?php

namespace Src\PAC\Infrastructure\Repositories;

use Src\PAC\Domain\Contracts\PACCfdiContract;
use Src\PAC\Application\DTOs\Create\CfdiDto as CreateCfdiBillDto;
use Src\PAC\Application\DTOs\Result\CfdiDTO as CfdiEntity;

use GuzzleHttp\Client;
use Guzzle\Http\Exception\ClientErrorResponseException;
use GuzzleHttp\Psr7;
use GuzzleHttp\Exception\ClientException;

use Exception;
use Throwable;

use Src\PAC\Infrastructure\Exceptions\CfdiValidationException;

use App\Helpers\LoadEnv;

class PACCfdi implements PACCfdiContract
{
    private $facturama_conf = [
        'host' => ''
    ];
    private $token = null;
    private $client = null;

    public function __construct()
    {
        $env = new LoadEnv();

        $this->facturama_conf['host'] = $env['FACTURAMA_HOST'];

        $this->token = base64_encode("{$env['FACTURAMA_USER']}:{$env['FACTURAMA_PASSWORD']}");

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
    public function createCfdi(CreateCfdiBillDto $data)
    {
        try {
            $body = json_encode($data->toArray());
            
            $response = $this->client->request(
                'POST',
                "{$this->facturama_conf['host']}/api-lite/3/cfdis",
                [
                    'headers' => [
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Basic' . ' ' . $this->token,
                    ],
                    'body' => $body
                ]
            );
            $data = json_decode($response->getBody(), true);
            
            return CfdiEntity::create($data);
        } catch (ClientException $e) {

            try {
               $response = json_decode($e->getResponse()->getBody()->getContents(), true);
                if(isset($response["ModelState"])) {
                    throw new CfdiValidationException($response["ModelState"], $response["Message"], Response::HTTP_BAD_REQUEST);
                }
                if(isset($response["Message"])) {
                    throw new Exception( $response["Message"], Response::HTTP_BAD_REQUEST);
                }
            } catch (Throwable $th) {
                throw $th;
            }
            throw new Exception($e->getResponse()->getBody()->getContents() , 1);
        }
    }

    /**
     * Catalogo productos y servicios
     *
     * @param  string  $serial
     * @return string
     */
    public function getCfdi($id)
    {
        try {
            if(!$id){
                return null;
            }
            
            $response = $this->client->request(
                'GET',
                "{$this->facturama_conf['host']}/api-lite/Cfdis/{$id}",
                [
                    'headers' => [
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Basic' . ' ' . $this->token,
                    ]
                ]
            );
            $data = json_decode($response->getBody(), true);
            return $data;
        } catch (ClientException $e) {
            $response = $e->getResponse()->getBody()->getContents();
            throw new Exception($response , 1);
        }
    }

    /**
     * Catalogo productos y servicios
     *
     * @param  string  $serial
     * @return string
     */
    public function cancelCFDI($id)
    {
        try {
            
            $response = $this->client->request(
                'DELETE',
                "{$this->facturama_conf['host']}/api-lite/cfdis/{$id}",
                [
                    'headers' => [
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Basic' . ' ' . $this->token,
                    ]
                ]
            );
            $data = json_decode($response->getBody(), true);
            return $data;
        } catch (ClientException $e) {
            $response = $e->getResponse()->getBody()->getContents();
            throw new Exception($response , 1);
        }
    }

    /**
     * Catalogo productos y servicios
     *
     * @param  string  $serial
     * @return string
     */
    public function downloadCFDI($type,$id)
    {
        try {
            
            $response = $this->client->request(
                'GET',
                "{$this->facturama_conf['host']}/Cfdi/{$type}/issuedLite/{$id}",
                [
                    'headers' => [
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Basic' . ' ' . $this->token,
                    ],
                ]
            );
            $data = json_decode($response->getBody(), true);
            return $data;
        } catch (ClientException $e) {
            
            $response = json_decode($e->getResponse()->getBody()->getContents(), true);

            if( $response ){

                if(isset($response["ModelState"])) {
                    throw new CfdiValidationException($response["ModelState"], $response["Message"], Response::HTTP_BAD_REQUEST);
                }
                if(isset($response["Message"])) {
                    throw new Exception( $response["Message"], Response::HTTP_BAD_REQUEST);
                }

            }

            throw new Exception( $e->getResponse()->getReasonPhrase(), $e->getResponse()->getStatusCode());

        }
    }
}