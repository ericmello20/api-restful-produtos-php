-- CRIAÇÃO DA DATABASE
CREATE DATABASE web;
-- UTILIZANDO DATABASE
USE web;
-- CRIAÇÃO DA TABELA produtos
CREATE TABLE produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    preco DECIMAL(10, 2)
);
-- INSERÇÃO DE ALGUNS DADOS
INSERT INTO
    produtos (nome, preco)
VALUES ('Pepsi 2L', 10.0),
    ('Biscoito Goiabinha', 4.40),
    ('Pipoca', 3.90);