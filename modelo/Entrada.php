<?php

require_once("Prato.php");

class Entrada extends Prato{

    #[Override]
    public function GetTipo()
    {
        return "Entrada";
    }

        public function GetAcomp(){
         $this->acompanhamento = null;
    }

}