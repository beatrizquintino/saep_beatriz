USE saep_db_beatriz;

INSERT INTO professor (nome_professor, email_professor, senha_professor) VALUES
('Marcio Costa', 'mariocosta@email.com', '1234'),
('Ana Santos', 'anasantos@email.com', 'abcd'),
('Pedro Silva', 'pedrosilva@email.com', 'ab34');

INSERT INTO turmas (nome_turma, fk_professor) VALUES
('Matemática 1A', 1),
('História 2B', 2),
('Física 3C', 3);

INSERT INTO atividade (descricao_atividade, fk_turma) VALUES
('Prova de Álgebra', 1),
('Trabalho sobre Revolução Francesa', 2),
('Experimento de Movimento Uniforme', 3);