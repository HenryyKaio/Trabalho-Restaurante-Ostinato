<?php


require_once("modelo/Entrada.php");
require_once("modelo/Principal.php");
require_once("modelo/Sobremesa.php");
require_once("dao/PedidosDAO.php");


$pedidoDAO = new PedidosDAO();
$opcao = 0;


do {

    echo "=====Registro de pedidos:=====\n";
    echo "\n[1] Registrar pedido\n";
    echo "[2] Listar pedidos\n";
    echo "[3] Listar por cliente\n";
    echo "[4] Buscar pedido\n";
    echo "[5] Remover pedido\n";
    echo "[0] Sair\n\n";
    echo "==============================\n";
    $opcao = readline();

    switch ($opcao) {
        case '1':
            $acomp = null;
            $pedido = null;
            $tipoPedido = strtolower(readline("Qual é o tipo de prato?: "));
            if ($tipoPedido == "entrada") {
                $pedido = new Entrada();
                $pedido->setTamPorc(strtoupper(readline("Tamanho da porção(P/M/G): ")));
            } else if ($tipoPedido == "principal") {
                $pedido = new Principal();
                $acomp = strtolower(readline("Acompanhamento: "));
                if ($acomp == "" or $acomp == "não") {
                    $acomp = "Sem acompanhamento";
                }
                $pedido->setAcompanhamento($acomp);
                $pedido->setTamPorc(strtoupper(readline("Tamanho da porção(P/M/G): ")));
            } else if ($tipoPedido == "sobremesa") {
                $pedido = new Sobremesa();
            } else {
                echo "Tipo inválido.\n";
                break;
            }
            $pedido->setNome(readline("Descrição do pedido: "));
            $pedido->setCliente(strtolower(readline("Nome do cliente: ")));
            $pedido->setPreco(readline("Qual o preço do pedido? "));
            $pedidoDAO->RegistrarPedido($pedido);

            echo "\nPedido registrado com sucesso!\n\n";
            break;

        case '2':
            $pedidos = $pedidoDAO->listarPedidos();
            if (count($pedidos) > 0) {
                foreach ($pedidos as $p) {
                    echo $p . "\n";
                }
            } else {
                echo "\n\nNão há pedidos registrados!\n";
            }
            break;

        case '3': // Lembrar de colocar o LIKE no Select para buscar o nome mesmo se colocar só o primeiro nome
            $nomeCliente = strtolower(readline("Qual é o nome do cliente que você deseja listar? "));
            $pedidos = $pedidoDAO->listarPorCliente($nomeCliente);
            if (count($pedidos) > 0) {
                //Pedir para o professor como tratar esse erro aqui
                foreach ($pedidos as $p) {
                    echo $p . "\n";
                }
            } else {
                echo "\n\nNão há pedidos desse cliente registrados!\n";
            }
            break;


        case '4':
            $idBuscar = readline("Informe o id do pedido que você quer buscar: ");
            $pedidoBuscado = $pedidoDAO->buscarPedido($idBuscar);
            if($pedidoBuscado != null){
                echo $pedidoBuscado . "\n";
            } else {
                echo "Pedido não encontrado.\n";
            }
            break;

        case '5':
            $idRemover = readline("Qual é o id do pedido que você quer remover? ");
            $pedidoExiste = $pedidoDAO->buscarPedido($idRemover);
            if($pedidoExiste != null){
                $pedidoDAO->removerPedido($idRemover);
                echo "Pedido removido com sucesso!\n";
            } else {
                echo "Pedido não encontrado para remover.\n";
            }
            break;


        default:
            break;
    }
} while ($opcao != 0);
