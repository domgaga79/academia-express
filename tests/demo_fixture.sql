-- Dados totalmente ficticios. Somente banco descartavel de CI.
INSERT INTO alunos (empresa_id,nome,email,token_publico,status) VALUES (@empresa,'Aluno Demo Ana','ana@example.invalid','demo-ana-ci','ativo'),(@empresa,'Aluno Demo Bruno','bruno@example.invalid','demo-bruno-ci','ativo'),(@empresa,'Aluno Demo Carla','carla@example.invalid','demo-carla-ci','ativo');
INSERT INTO planos_academia (empresa_id,nome,valor,duracao_dias) VALUES (@empresa,'Plano Mensal',99.90,30),(@empresa,'Plano Trimestral',269.90,90),(@empresa,'Plano Anual',899.90,365);
SET @aluno=(SELECT MIN(id) FROM alunos WHERE empresa_id=@empresa);
SET @aluno2=(SELECT MAX(id) FROM alunos WHERE empresa_id=@empresa);
INSERT INTO mensalidades (empresa_id,aluno_id,competencia,vencimento,valor,status,data_pagamento) VALUES (@empresa,@aluno,DATE_FORMAT(CURRENT_DATE,'%Y-%m'),DATE_ADD(CURRENT_DATE,INTERVAL 3 DAY),99.90,'pendente',NULL),(@empresa,@aluno2,DATE_FORMAT(CURRENT_DATE,'%Y-%m'),DATE_SUB(CURRENT_DATE,INTERVAL 2 DAY),99.90,'pendente',NULL),(@empresa,@aluno,DATE_FORMAT(CURRENT_DATE,'%Y-%m'),CURRENT_DATE,99.90,'pago',CURRENT_DATE);
INSERT INTO checkins (empresa_id,aluno_id) VALUES (@empresa,@aluno),(@empresa,@aluno2);
INSERT INTO professores (empresa_id,nome,especialidade) VALUES (@empresa,'Professor Demo','Musculacao');
INSERT INTO treinos (empresa_id,aluno_id,titulo,objetivo,data_inicio) VALUES (@empresa,@aluno,'Treino Demo A','Condicionamento fisico',CURRENT_DATE);

SET @plano=(SELECT MIN(id) FROM planos_academia WHERE empresa_id=@empresa);
INSERT INTO matriculas (empresa_id,aluno_id,plano_id,data_inicio,data_fim,valor) VALUES (@empresa,@aluno,@plano,CURRENT_DATE,DATE_ADD(CURRENT_DATE,INTERVAL 30 DAY),99.90),(@empresa,@aluno2,@plano,CURRENT_DATE,DATE_ADD(CURRENT_DATE,INTERVAL 30 DAY),99.90);
