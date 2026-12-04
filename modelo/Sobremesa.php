<?php

require_once("Prato.php");

class Sobremesa extends Prato
{

    #[Override]
    public function getTipo()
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
