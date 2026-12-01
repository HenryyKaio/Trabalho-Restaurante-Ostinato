<?php


abstract class Prato
{

    protected int $id;
    protected string $nome;
    protected ?string $TamPorc;
    protected string $tipo;
    protected float $preco;
    protected string $cliente;

    abstract public function GetTipo();
    abstract public function GetAcomp();
    abstract public function GetPorc();

    public function __toString()
    {
        $dados = $this->id . " | " . $this->nome . " | " . $this->cliente . " | ";
        $dados .= $this->getTipo() . " | "  . " | " . "R$" . $this->preco . " | ". $this->GetPorc() . " | ";
        $dados .= $this->GetAcomp() . "\n";
        return $dados;
    }


    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): self
    {
        $this->id = $id;

        return $this;
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function setNome(string $nome): self
    {
        $this->nome = $nome;

        return $this;
    }

    public function getTamPorc(): string
    {
        return $this->TamPorc;
    }

    public function setTamPorc(string $TamPorc): self
    {
        $this->TamPorc = $TamPorc;

        return $this;
    }

    public function setTipo(string $tipo): self
    {
        $this->tipo = $tipo;

        return $this;
    }

    public function getPreco(): float
    {
        return $this->preco;
    }

    public function setPreco(float $preco): self
    {
        $this->preco = $preco;

        return $this;
    }

    public function getCliente(): string
    {
        return $this->cliente;
    }

    public function setCliente(string $cliente): self
    {
        $this->cliente = $cliente;

        return $this;
    }
}
