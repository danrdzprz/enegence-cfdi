<?php

namespace Src\PAC\Domain\Contracts;

use Src\PAC\Application\DTOs\Create\CfdiDto;

interface PACCfdiContract
{
    public function createCfdi(CfdiDto $data);

    public function getCfdi(string $id);

    public function cancelCFDI(string $id);

    public function downloadCFDI($type, string $id);
}
