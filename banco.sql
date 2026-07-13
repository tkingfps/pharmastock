CREATE DATABASE IF NOT EXISTS pharma_stock CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pharma_stock;

-- 1. Tabela de Fornecedores
CREATE TABLE fornecedores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    razao_social VARCHAR(150) NOT NULL,
    cnpj VARCHAR(18) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL,
    telefone VARCHAR(20) NOT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Tabela de Medicamentos e Insumos
CREATE TABLE produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    categoria ENUM("Medicamento", "Insumo", "Controlado") NOT NULL,
    lote VARCHAR(50) NOT NULL,
    validade DATE NOT NULL,
    quantidade INT NOT NULL DEFAULT 0,
    preco DECIMAL(10,2) NOT NULL,
    fornecedor_id INT,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (fornecedor_id) REFERENCES fornecedores(id) ON DELETE SET NULL,
    INDEX idx_nome (nome),
    INDEX idx_validade (validade)
) ENGINE=InnoDB;

-- 3. Tabela de Log de Movimentacoes
CREATE TABLE movimentacoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    produto_id INT NOT NULL,
    tipo ENUM("Entrada", "Saida") NOT NULL,
    quantidade INT NOT NULL,
    operador VARCHAR(100) NOT NULL,
    justificativa TEXT NOT NULL,
    data_movimento TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (produto_id) REFERENCES produtos(id) ON DELETE CASCADE,
    INDEX idx_data (data_movimento)
) ENGINE=InnoDB;