CREATE DATABASE saep_db_beatriz;

USE saep_db_beatriz;

CREATE TABLE professor (
    id_professor INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
    nome_professor VARCHAR(50) NOT NULL,
    email_professor VARCHAR(50) NOT NULL,
    senha_professor VARCHAR(50) NOT NULL
);

CREATE TABLE turma (
    id_turma INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
    nome_turma VARCHAR(50) NOT NULL,
    fk_professor INT NOT NULL,
    FOREIGN KEY (fk_professor) REFERENCES professor(id_professor)
);

CREATE TABLE atividade(
    id_atividade INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
    descricao VARCHAR(50) NOT NULL,
    fk_turma INT NOT NULL,
    FOREIGN KEY (fk_turma) REFERENCES turma(id_turma)
);