<?php

require_once("Prato.php");

class Principal extends Prato{

private ?string $acompanhamento;

    #[Override]
    public function getTipo()
    {
        return "Principal";
    }

    public function GetAcomp(){
            return $this->acompanhamento;
    }

    public function GetPorc(){
        return $this->tamPorc;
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
