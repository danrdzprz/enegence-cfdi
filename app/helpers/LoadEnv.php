<?php

namespace App\Helpers;

use RuntimeException;

class LoadEnv
{
    public function __construct()
    {
        $filePath = __DIR__ . '/../../.env';

        if (!file_exists($filePath)) {
            throw new RuntimeException("El archivo .env no existe en la ruta especificada: $filePath");
        }

        $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            if (strpos(trim($line), '#') === 0) {
                continue; // Ignorar comentarios
            }
            [$name, $value] = explode('=', $line, 2);
            $_ENV[trim($name)] = trim($value);
        }
    }

    public function get(string $name): ?string
    {  
        return $_ENV[$name] ?? null;
    }
}