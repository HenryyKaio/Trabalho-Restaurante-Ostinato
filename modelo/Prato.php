<?php


abstract class Prato
{

    protected int $id;
    protected string $nome;
    protected int $qtd;
    protected string $TamPorc;
    protected string $tipo;
    protected float $preco;
    protected ?string $acompanhamento;

    abstract public function GetTipo();
    abstract public function GetAcomp();


    /**
     * Get the value of nome
     */
    public function getNome(): string
    {
        return $this->nome;
    }

    /**
     * Set the value of nome
     */
    public function setNome(string $nome): self
    {
        $this->nome = $nome;

        return $this;
    }

    /**
     * Get the value of qtd
     */
    public function getQtd(): int
    {
        return $this->qtd;
    }

    /**
     * Set the value of qtd
     */
    public function setQtd(int $qtd): self
    {
        $this->qtd = $qtd;

        return $this;
    }

    /**
     * Get the value of TamPorc
     */
    public function getTamPorc(): string
    {
        return $this->TamPorc;
    }

    /**
     * Set the value of TamPorc
     */
    public function setTamPorc(string $TamPorc): self
    {
        $this->TamPorc = $TamPorc;

        return $this;
    }

    /**
     * Get the value of tipo
     */

    /**
     * Set the value of tipo
     */
    public function setTipo(string $tipo): self
    {
        $this->tipo = $tipo;

        return $this;
    }

    /**
     * Get the value of preco
     */
    public function getPreco(): float
    {
        return $this->preco;
    }

    /**
     * Set the value of preco
     */
    public function setPreco(float $preco): self
    {
        $this->preco = $preco;

        return $this;
    }
}
