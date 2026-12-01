<?php

require_once("Prato.php");

class Sobremesa extends Prato
{

    #[Override]
    public function GetTipo()
    {
        return "Sobremesa";
    }

    public function GetAcomp(){
        return null;
    }

    #[Override]
    public function GetPorc()
    {
        return null;
    }
}
