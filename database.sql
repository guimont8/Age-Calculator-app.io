-- ============================================
-- Script de Criação do Banco de Dados
-- E-commerce de Camisas
-- MySQL/MariaDB
-- ============================================

-- Criar banco de dados
DROP DATABASE IF EXISTS ecommerce_camisas;
CREATE DATABASE ecommerce_camisas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ecommerce_camisas;

-- ============================================
-- Tabela de Usuários
-- ============================================
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    tipo ENUM('admin', 'comum') DEFAULT 'comum',
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_tipo (tipo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Tabela de Categorias
-- ============================================
CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_nome (nome)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Tabela de Produtos
-- ============================================
CREATE TABLE produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(200) NOT NULL,
    descricao TEXT,
    preco DECIMAL(10, 2) NOT NULL,
    imagem_url VARCHAR(500),
    categoria_id INT NOT NULL,
    usuario_id INT NOT NULL,
    estoque INT DEFAULT 0,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_atualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE CASCADE,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    INDEX idx_categoria (categoria_id),
    INDEX idx_usuario (usuario_id),
    INDEX idx_preco (preco)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Tabela de Carrinho
-- ============================================
CREATE TABLE carrinho (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    produto_id INT NOT NULL,
    quantidade INT DEFAULT 1,
    data_adicao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (produto_id) REFERENCES produtos(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_product (usuario_id, produto_id),
    INDEX idx_usuario (usuario_id),
    INDEX idx_produto (produto_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Inserir Dados Iniciais
-- ============================================

-- Usuários de teste
-- Senha para todos: 123456
INSERT INTO usuarios (nome, email, senha, tipo) VALUES
('Administrador', 'admin@ecommerce.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('João Silva', 'joao@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'comum'),
('Maria Santos', 'maria@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'comum');

-- Categorias
INSERT INTO categorias (nome, descricao) VALUES
('Camisas Básicas', 'Camisas lisas e básicas para o dia a dia'),
('Camisas Estampadas', 'Camisas com estampas variadas e modernas'),
('Camisas Esportivas', 'Camisas para prática de esportes e atividades físicas'),
('Camisas Polo', 'Camisas polo clássicas e elegantes'),
('Camisas Manga Longa', 'Camisas de manga longa para todas as ocasiões');

-- Produtos
INSERT INTO produtos (nome, descricao, preco, imagem_url, categoria_id, usuario_id, estoque) VALUES
-- Camisas Básicas (categoria 1, usuário admin)
('Camisa Básica Branca', 'Camisa 100% algodão, cor branca, ideal para o dia a dia', 49.90, 'https://via.placeholder.com/300x400/FFFFFF/000000?text=Camisa+Branca', 1, 1, 50),
('Camisa Básica Preta', 'Camisa 100% algodão, cor preta, confortável e versátil', 49.90, 'https://via.placeholder.com/300x400/000000/FFFFFF?text=Camisa+Preta', 1, 1, 45),
('Camisa Básica Cinza', 'Camisa 100% algodão, cor cinza mescla', 49.90, 'https://via.placeholder.com/300x400/808080/FFFFFF?text=Camisa+Cinza', 1, 1, 40),
('Camisa Básica Azul Marinho', 'Camisa 100% algodão, cor azul marinho', 49.90, 'https://via.placeholder.com/300x400/000080/FFFFFF?text=Camisa+Azul', 1, 1, 35),

-- Camisas Estampadas (categoria 2, usuário João)
('Camisa Estampa Floral', 'Camisa com estampa floral moderna e colorida', 69.90, 'https://via.placeholder.com/300x400/FF69B4/FFFFFF?text=Floral', 2, 2, 30),
('Camisa Estampa Geométrica', 'Camisa com estampa geométrica abstrata', 69.90, 'https://via.placeholder.com/300x400/4169E1/FFFFFF?text=Geometrica', 2, 2, 25),
('Camisa Estampa Listrada', 'Camisa com listras horizontais clássicas', 64.90, 'https://via.placeholder.com/300x400/FF6347/FFFFFF?text=Listrada', 2, 2, 28),
('Camisa Estampa Tropical', 'Camisa com estampa de folhas tropicais', 74.90, 'https://via.placeholder.com/300x400/00CED1/FFFFFF?text=Tropical', 2, 2, 20),

-- Camisas Esportivas (categoria 3, usuário Maria)
('Camisa Dry Fit Vermelha', 'Camisa esportiva com tecnologia dry fit', 79.90, 'https://via.placeholder.com/300x400/DC143C/FFFFFF?text=Dry+Fit', 3, 3, 40),
('Camisa Running Preta', 'Camisa para corrida com tecido respirável', 84.90, 'https://via.placeholder.com/300x400/000000/FFFFFF?text=Running', 3, 3, 35),
('Camisa Fitness Azul', 'Camisa para academia e treinos', 79.90, 'https://via.placeholder.com/300x400/1E90FF/FFFFFF?text=Fitness', 3, 3, 30),
('Camisa Ciclismo Verde', 'Camisa específica para ciclismo', 89.90, 'https://via.placeholder.com/300x400/32CD32/FFFFFF?text=Ciclismo', 3, 3, 25),

-- Camisas Polo (categoria 4, usuário admin)
('Polo Clássica Branca', 'Camisa polo branca com gola e botões', 89.90, 'https://via.placeholder.com/300x400/F5F5F5/000000?text=Polo+Branca', 4, 1, 30),
('Polo Clássica Azul', 'Camisa polo azul marinho elegante', 89.90, 'https://via.placeholder.com/300x400/191970/FFFFFF?text=Polo+Azul', 4, 1, 28),
('Polo Listrada', 'Camisa polo com listras finas', 94.90, 'https://via.placeholder.com/300x400/B0C4DE/000000?text=Polo+Listrada', 4, 1, 22),

-- Camisas Manga Longa (categoria 5, usuário João)
('Manga Longa Básica Preta', 'Camisa manga longa 100% algodão preta', 59.90, 'https://via.placeholder.com/300x400/000000/FFFFFF?text=ML+Preta', 5, 2, 35),
('Manga Longa Básica Branca', 'Camisa manga longa 100% algodão branca', 59.90, 'https://via.placeholder.com/300x400/FFFFFF/000000?text=ML+Branca', 5, 2, 32),
('Manga Longa Térmica', 'Camisa manga longa térmica para frio', 79.90, 'https://via.placeholder.com/300x400/696969/FFFFFF?text=Termica', 5, 2, 20),
('Manga Longa Estampada', 'Camisa manga longa com estampa moderna', 69.90, 'https://via.placeholder.com/300x400/8B4513/FFFFFF?text=ML+Estampada', 5, 2, 18);

-- ============================================
-- Views úteis
-- ============================================

-- View para produtos com informações completas
CREATE VIEW vw_produtos_completos AS
SELECT 
    p.id,
    p.nome,
    p.descricao,
    p.preco,
    p.imagem_url,
    p.estoque,
    p.data_criacao,
    c.nome AS categoria_nome,
    c.id AS categoria_id,
    u.nome AS vendedor_nome,
    u.id AS vendedor_id,
    u.email AS vendedor_email
FROM produtos p
INNER JOIN categorias c ON p.categoria_id = c.id
INNER JOIN usuarios u ON p.usuario_id = u.id;

-- View para carrinho com detalhes
CREATE VIEW vw_carrinho_detalhes AS
SELECT 
    car.id,
    car.usuario_id,
    car.quantidade,
    car.data_adicao,
    p.id AS produto_id,
    p.nome AS produto_nome,
    p.preco AS produto_preco,
    p.imagem_url AS produto_imagem,
    (car.quantidade * p.preco) AS subtotal,
    u.nome AS usuario_nome,
    u.email AS usuario_email
FROM carrinho car
INNER JOIN produtos p ON car.produto_id = p.id
INNER JOIN usuarios u ON car.usuario_id = u.id;

-- ============================================
-- Procedures úteis
-- ============================================

DELIMITER $$

-- Procedure para adicionar produto ao carrinho
CREATE PROCEDURE sp_adicionar_ao_carrinho(
    IN p_usuario_id INT,
    IN p_produto_id INT,
    IN p_quantidade INT
)
BEGIN
    DECLARE v_estoque INT;
    
    -- Verificar estoque disponível
    SELECT estoque INTO v_estoque FROM produtos WHERE id = p_produto_id;
    
    IF v_estoque >= p_quantidade THEN
        -- Inserir ou atualizar carrinho
        INSERT INTO carrinho (usuario_id, produto_id, quantidade)
        VALUES (p_usuario_id, p_produto_id, p_quantidade)
        ON DUPLICATE KEY UPDATE quantidade = quantidade + p_quantidade;
        
        SELECT 'Produto adicionado ao carrinho com sucesso!' AS mensagem;
    ELSE
        SELECT 'Estoque insuficiente!' AS mensagem;
    END IF;
END$$

-- Procedure para calcular total do carrinho
CREATE PROCEDURE sp_calcular_total_carrinho(IN p_usuario_id INT)
BEGIN
    SELECT 
        SUM(car.quantidade * p.preco) AS total,
        SUM(car.quantidade) AS total_itens
    FROM carrinho car
    INNER JOIN produtos p ON car.produto_id = p.id
    WHERE car.usuario_id = p_usuario_id;
END$$

DELIMITER ;

-- ============================================
-- Informações de Acesso
-- ============================================
-- 
-- Usuário Admin:
--   Email: admin@ecommerce.com
--   Senha: 123456
--
-- Usuário Comum (João):
--   Email: joao@email.com
--   Senha: 123456
--
-- Usuário Comum (Maria):
--   Email: maria@email.com
--   Senha: 123456
--
-- ============================================

SELECT 'Banco de dados criado com sucesso!' AS status;
SELECT COUNT(*) AS total_usuarios FROM usuarios;
SELECT COUNT(*) AS total_categorias FROM categorias;
SELECT COUNT(*) AS total_produtos FROM produtos;
