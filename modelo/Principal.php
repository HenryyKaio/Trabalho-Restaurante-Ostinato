<?php

require_once("Prato.php");

class Principal extends Prato{

private ?string $acompanhamento;

    #[Override]
    public function GetTipo()
    {
        return "Principal";
    }

    public function GetAcomp(){
            return $this->acompanhamento;
    }

    public function GetPorc(){
        return $this->TamPorc;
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