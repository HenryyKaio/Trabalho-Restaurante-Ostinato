<?php

require_once("Prato.php");

class Entrada extends Prato{

    #[Override]
    public function getTipo()
    {
        return "Entrada";
    }

    public function GetAcomp(){
        return null;
    }

    public function GetPorc(){
        return $this->tamPorc;
    }

}
