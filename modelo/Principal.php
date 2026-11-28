<?php

require_once("Prato.php");

class Principal extends Prato{

    #[Override]
    public function GetTipo()
    {
        return "Principal";
    }

    public function GetAcomp($acomp = null){
         $this->acompanhamento = $acomp;
    }

    /**
     * Get the value of acompanhamento
     */
    public function getAcompanhamento(): string
    {
        return $this->acompanhamento;
    }

    /**
     * Set the value of acompanhamento
     */
    public function setAcompanhamento(string $acompanhamento): self
    {
        $this->acompanhamento = $acompanhamento;

        return $this;
    }
}