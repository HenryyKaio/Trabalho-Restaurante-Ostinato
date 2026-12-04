CREATE TABLE `pedidos` (
  `id`  int AUTO_INCREMENT NOT NULL,
  `nome` varchar(65) NOT NULL,
  `cliente` varchar(50) NOT NULL,
  `tamPorcao` varchar(1) DEFAULT NULL,
  `tipo` varchar(9) NOT NULL,
  `acomp` varchar(25) DEFAULT NULL,
  `preco (R$)` float NOT NULL,
  constraint pk_pedidos primary key(id)
)