<?php

require_once("util/Conexao.php");
require_once("modelo/Principal.php");
require_once("modelo/Entrada.php");
require_once("modelo/Sobremesa.php");
require_once("modelo/Prato.php");

class PedidosDAO{


public function RegistrarPedido(Prato $pedido){
    $sql = "INSERT INTO pedidos (nome, qtd, tamPorcao, tipo, acomp, preco) values (?, ?, ?, ?, ?, ?)";
    $conexao = Conexao::getConexao();
    $stm = $conexao->prepare($sql);
    $stm->execute(
        array(
            $pedido->getNome(),
            $pedido->getQtd(),
            $pedido->getTamPorc(),
            $pedido->GetTipo(),
            $pedido->GetAcomp(),
            $pedido->getPreco()
        )
    );


}

}