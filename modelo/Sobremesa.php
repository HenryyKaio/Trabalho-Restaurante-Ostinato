<?php

require_once("Prato.php");

class Sobremesa extends Prato
{

    #[Override]
    public function GetTipo()
    {
        return "Sobremesa";
    }

    public function GetAcomp()
    {
        $this->acompanhamento = null;
    }
}
