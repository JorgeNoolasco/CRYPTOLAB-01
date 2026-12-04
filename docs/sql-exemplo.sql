-- Arquivo: docs/sql-exemplo.sql
-- Função: ilustra colunas apropriadas para guardar hash de senha e e-mail.
-- Uso: exemplo de leitura; esta plataforma não executa nem conecta a este SQL.
-- Data: 2026-12-03.

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    senha_hash VARCHAR(255) NOT NULL
);

-- Consulta parametrizada ilustrativa, preparada no PHP com PDO::prepare().
-- INSERT INTO usuarios (email, senha_hash) VALUES (:email, :senha_hash);
