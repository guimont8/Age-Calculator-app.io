-- Script de inicialização do banco de dados
-- E-commerce de Camisas

-- Criar banco de dados
CREATE DATABASE IF NOT EXISTS ecommerce_camisas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ecommerce_camisas;

-- Tabela de usuários
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    tipo ENUM('admin', 'comum') DEFAULT 'comum',
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_tipo (tipo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de categorias
CREATE TABLE IF NOT EXISTS categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_nome (nome)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de produtos
CREATE TABLE IF NOT EXISTS produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(200) NOT NULL,
    descricao TEXT,
    preco DECIMAL(10, 2) NOT NULL,
    imagem_url VARCHAR(255),
    categoria_id INT NOT NULL,
    usuario_id INT NOT NULL,
    estoque INT DEFAULT 0,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE CASCADE,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    INDEX idx_categoria (categoria_id),
    INDEX idx_usuario (usuario_id),
    INDEX idx_nome (nome)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de carrinho
CREATE TABLE IF NOT EXISTS carrinho (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    produto_id INT NOT NULL,
    quantidade INT DEFAULT 1,
    data_adicao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (produto_id) REFERENCES produtos(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_product (usuario_id, produto_id),
    INDEX idx_usuario (usuario_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Inserir usuários de teste
-- Senha para ambos: 123456
INSERT INTO usuarios (nome, email, senha, tipo) VALUES
('Administrador', 'admin@loja.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('João Silva', 'joao@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'comum'),
('Maria Santos', 'maria@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'comum');

-- Inserir categorias
INSERT INTO categorias (nome, descricao) VALUES
('Camisas Básicas', 'Camisas lisas e básicas para o dia a dia'),
('Camisas Estampadas', 'Camisas com estampas variadas e modernas'),
('Camisas Esportivas', 'Camisas para prática de esportes'),
('Camisas Polo', 'Camisas polo clássicas e elegantes');

-- Inserir produtos de exemplo
INSERT INTO produtos (nome, descricao, preco, imagem_url, categoria_id, usuario_id, estoque) VALUES
('Camisa Branca Básica', 'Camisa 100% algodão, cor branca, ideal para o dia a dia', 49.90, 'https://via.placeholder.com/300x400/FFFFFF/000000?text=Camisa+Branca', 1, 1, 50),
('Camisa Preta Básica', 'Camisa 100% algodão, cor preta, confortável e versátil', 49.90, 'https://via.placeholder.com/300x400/000000/FFFFFF?text=Camisa+Preta', 1, 1, 45),
('Camisa Azul Marinho', 'Camisa azul marinho, tecido de qualidade premium', 59.90, 'https://via.placeholder.com/300x400/000080/FFFFFF?text=Camisa+Azul', 1, 2, 30),
('Camisa Estampada Floral', 'Camisa com estampa floral moderna e colorida', 79.90, 'https://via.placeholder.com/300x400/FF69B4/FFFFFF?text=Floral', 2, 2, 25),
('Camisa Listrada', 'Camisa com listras horizontais, estilo casual', 69.90, 'https://via.placeholder.com/300x400/4169E1/FFFFFF?text=Listrada', 2, 2, 35),
('Camisa Esportiva Dry-Fit', 'Camisa esportiva com tecnologia dry-fit, ideal para treinos', 89.90, 'https://via.placeholder.com/300x400/32CD32/FFFFFF?text=Dry-Fit', 3, 1, 40),
('Camisa Polo Branca', 'Camisa polo clássica branca, elegante e confortável', 99.90, 'https://via.placeholder.com/300x400/F5F5F5/000000?text=Polo+Branca', 4, 1, 20),
('Camisa Polo Azul', 'Camisa polo azul royal, perfeita para ocasiões casuais', 99.90, 'https://via.placeholder.com/300x400/4169E1/FFFFFF?text=Polo+Azul', 4, 3, 22);
