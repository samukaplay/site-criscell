-- Banco de dados para o site Criscell


-- Tabela de Servicos de Manutencao
 CREATE TABLE IF NOT EXISTS `servicos` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `cliente` VARCHAR(100) NOT NULL,
  `modelo` VARCHAR(100) NOT NULL,
  `defeito` TEXT NOT NULL,
  `valor` DECIMAL(10,2) NOT NULL,
  `status` VARCHAR(50) DEFAULT 'Pendente',
  `data_cadastro` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabela de Produtos a Venda
 CREATE TABLE IF NOT EXISTS `produtos` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nome` VARCHAR(100) NOT NULL,
  `categoria` VARCHAR(50) NOT NULL,
  `preco` DECIMAL(10,2) NOT NULL,
  `descricao` TEXT,
  `estoque` INT DEFAULT 1,
  `data_cadastro` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dados Iniciais para Teste
INSERT INTO `servicos` (`cliente`, `modelo`, `defeito`, `valor`, `status`) VALUES
('Carlos Silva', 'iPhone 11', 'Troca de Tela Frontal', 350.00, 'Concluído'),
('Ana Maria', 'Samsung S20', 'Troca de Bateria', 180.00, 'Em Andamento');

INSERT INTO `produtos` (`nome`, `categoria`, `preco`, `descricao`, `estoque`) VALUES
('Carregador Rápido Tipo-C', 'Acessórios', 45.00, 'Carregador 20W compatível com Android e iOS', 10),
('Película de Vidro 3D', 'Proteção', 25.00, 'Película ultra resistente para vários modelos', 15);
