<h1 align="center"> Enegence - Generación y validación de CFDI 4.0  </h1>

## :hammer: Librerías usadas

- `guzzle`: Para consultar catalogos de PAC en entorno de stage

## Comandos

```bash

# levantar contenedores
$ docker compose up -d

# bajar contenedores
$ docker compose down

# ejecutar validación de CFDI de prueba
$ enegence-cfdi/app/console php validate.php

# revisión de código estático
$ ./vendor/bin/phpcbf

# corregir errors de código estático
$ ./vendor/bin/phpcs
```

## Requisitos para versión consola

- `PHP 8.4` 
- `Composer` 


## Requisitos para versión web

- `Docker` 

## Instalación Para ejecutar versión web

* Clonar repositorio
* Copiar .env.example como .env
* En la carpeta .docker copiar .env.example como .env
* En directorio .docker ejecutar docker compose up -d
* Entrar al contenedor de php => docker exec -ti enegence-cfdi-app bash

## Instalación Para ejecutar versión consola

* Clonar repositorio
* Dentro de la carpeta raíz ejecutar => composer install
* Dentro de la carpeta app/console, ejecutar => php validate.php
* Genera el XML en el directorio app/Xmls

## URL de temporal del proyecto
https://cfdi.devone.dpdns.org