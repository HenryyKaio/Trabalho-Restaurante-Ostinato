<?php


require_once("modelo/Entrada.php");
require_once("modelo/Principal.php");
require_once("modelo/Sobremesa.php");
require_once("dao/pedidosDAO.php");


$pedidoDAO = new PedidosDAO();
$opcao = 0;


do {
    
echo "=====Registro de pedidos:=====\n";
echo "\n[1] Registrar pedido\n";
echo "[2] Listar pedidos\n";
echo "[3] Remover pedido\n";
echo "[4] Buscar pedido\n";
echo "[0] Sair\n\n";
echo "==============================\n";
$opcao = readline();

switch ($opcao) {
    case '1':
        $tipoPedido = strtolower(readline("Qual é o tipo do pedido?: "));
        $pedido = null;
        if($tipoPedido == "entrada"){
            $pedido = new Entrada();
        } else if($tipoPedido == "principal"){
            $pedido = new Principal();
            $acomp = strtolower(readline("Acompanhamento: "));
            if($acomp == "não"){
                $pedido->GetAcomp();
            } else{
                $pedido->GetAcomp($acomp);
            }
        } else if($tipoPedido == "sobremesa"){
            $pedio = new Sobremesa();
        } else {
            echo "Tipo inválido.\n";
            break;
        }
        $pedido->setNome(readline("Descrição do pedido: "));
        $pedido->setQtd(readline("Quantidade do pedido: "));
        $pedido->setTamPorc(readline("Tamanho da porção(P/M/G): "));
        $pedido->setPreco(readline("Qual o preço do prato? "));
        $pedidoDAO->RegistrarPedido($pedido);

        break;
    
    default:
        break;
}



} while ($opcao != 0);