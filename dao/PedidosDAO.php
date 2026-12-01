<?php

require_once("util/Conexao.php");
require_once("modelo/Principal.php");
require_once("modelo/Entrada.php");
require_once("modelo/Sobremesa.php");
require_once("modelo/Prato.php");

class PedidosDAO
{


    public function RegistrarPedido(Prato $pedido)
    {
        $sql = "INSERT INTO pedidos (nome, cliente, tamPorcao, tipo, acomp, `preco(R$)`) values (?, ?, ?, ?, ?, ?)";
        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);



        if ($pedido instanceof Principal) {
            $stm->execute(
                array(
                    $pedido->getNome(),
                    $pedido->getCliente(),
                    $pedido->getTamPorc(),
                    $pedido->GetTipo(),
                    $pedido->GetAcomp(),
                    $pedido->getPreco()
                )
            );
        } else if ($pedido instanceof Entrada) {
            $stm->execute(
                array(
                    $pedido->getNome(),
                    $pedido->getCliente(),
                    $pedido->getTamPorc(),
                    $pedido->getTipo(),
                    null,
                    $pedido->getPreco()
                )
            );
        } else if ($pedido instanceof Sobremesa) {
            $stm->execute(
                array(
                    $pedido->getNome(),
                    $pedido->getCliente(),
                    null,
                    $pedido->getTipo(),
                    null,
                    $pedido->getPreco()
                )
            );
        }
    }

    public function ListarPedidos(){
        $sql = "SELECT * FROM pedidos";
        $conexao = Conexao::getConexao();

        $stm = $conexao->prepare($sql);
        $stm->execute();

        $dados = $stm->fetchAll();
        $pedidos = $this->Mapear($dados);

        return $pedidos;
    }

    public function ListarPorCliente($nomeCliente){
        $sql = "SELECT * FROM pedidos WHERE cliente = '$nomeCliente'";
        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute();

        $dados = $stm->fetchAll();
        $pedidos = $this->Mapear($dados);

        return $pedidos;
    }

    private function Mapear(array $dados): array{
        $pedidos = array();

        foreach($dados as $d){
            $tipo = strtolower($d['tipo']);
            $pedido = null;

            if($tipo == "entrada"){
                $pedido = new Entrada;
                 $pedido->setTamPorc($d['tamPorcao']);
            } else if($tipo == "principal"){
                $pedido = new Principal;
                $pedido->setAcompanhamento($d['acomp']);
                 $pedido->setTamPorc($d['tamPorcao']);
            } else if($tipo == "sobremesa"){
                $pedido = new Sobremesa;
            } else{
                continue;
            }

            $pedido->setId($d['id']);
            $pedido->setCliente($d['cliente']);
            $pedido->setNome($d['nome']);
            $pedido->setPreco($d['preco(R$)']);
            array_push($pedidos, $pedido);

        }

        return $pedidos;
    }
}
