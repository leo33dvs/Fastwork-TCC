-- Script para adicionar colunas necessárias na tabela usuarios
-- Execute este script no seu banco de dados MySQL

USE fastwork1;

-- Adicionar coluna para foto de perfil
ALTER TABLE usuarios ADD COLUMN foto VARCHAR(255) NULL AFTER email;

-- Adicionar coluna para idade
ALTER TABLE usuarios ADD COLUMN idade INT NULL AFTER foto;

-- Adicionar coluna para profissão
ALTER TABLE usuarios ADD COLUMN profissao VARCHAR(100) NULL AFTER idade;

-- Adicionar coluna para descrição
ALTER TABLE usuarios ADD COLUMN descricao TEXT NULL AFTER profissao;

-- Verificar se as colunas foram adicionadas
DESCRIBE usuarios; 