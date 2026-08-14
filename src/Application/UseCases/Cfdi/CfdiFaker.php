<?php

namespace Src\Application\UseCases\Cfdi;

use RuntimeException;

class CfdiFaker
{
    public function generateFakeSeal(): string
    {
        return base64_encode(random_bytes(256));
    }

    public function generateFakeCertificateNumber(): string
    {
        $number = '';

        for ($i = 0; $i < 20; $i++) {
            $number .= (string) random_int(0, 9);
        }

        return $number;
    }

    public function generateFakeCertificate(): string
    {
        return base64_encode(random_bytes(512));
    }
}
