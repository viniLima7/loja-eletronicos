CREATE DATABASE IF NOT EXISTS loja_eletronicos;

USE loja_eletronicos;

DROP TABLE IF EXISTS produtos;

CREATE TABLE produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    categoria VARCHAR(50) NOT NULL,
    preco DECIMAL(10, 2) NOT NULL,
    quantidade_estoque INT NOT NULL
);

INSERT INTO
    produtos (nome, categoria, preco, quantidade_estoque)
VALUES
    ('Smartphone Galaxy A54', 'Celulares', 1899.90, 25),
    ('Notebook Inspiron 15', 'Notebooks', 3299.00, 12),
    ('Fone de Ouvido Bluetooth', 'Audio', 249.90, 40),
    ('Smart TV 50 polegadas 4K', 'TVs', 2199.00, 8),
    ('Mouse Gamer Optico', 'Perifericos', 129.90, 60),
    ('Teclado Mecanico ABNT2', 'Perifericos', 289.90, 35),
    ('Caixa de Som Bluetooth', 'Audio', 179.90, 50),
    ('Carregador Portatil 10000mAh', 'Acessorios', 99.90, 70),
    ('Monitor LED 24 polegadas', 'Monitores', 799.00, 18),
    ('Console de Videogame', 'Consoles', 3999.00, 6);