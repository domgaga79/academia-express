CREATE TABLE IF NOT EXISTS empresas (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(160) NOT NULL,
  cnpj VARCHAR(20) NULL,
  whatsapp VARCHAR(30) NULL,
  email VARCHAR(160) NULL,
  endereco VARCHAR(255) NULL,
  logo_url VARCHAR(255) NULL,
  cor_primaria VARCHAR(20) NOT NULL DEFAULT '#0d6efd',
  plano_sistema VARCHAR(40) NOT NULL DEFAULT 'FREE',
  status ENUM('ativa','inativa','bloqueada') NOT NULL DEFAULT 'ativa',
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS usuarios (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  empresa_id INT UNSIGNED NOT NULL,
  nome VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL,
  senha_hash VARCHAR(255) NOT NULL,
  role ENUM('admin','gerente','recepcao','professor','financeiro') NOT NULL DEFAULT 'recepcao',
  status ENUM('ativo','inativo') NOT NULL DEFAULT 'ativo',
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_usuario_email (email),
  KEY idx_usuario_empresa (empresa_id),
  CONSTRAINT fk_usuarios_empresa FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS alunos (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  empresa_id INT UNSIGNED NOT NULL,
  nome VARCHAR(160) NOT NULL,
  cpf VARCHAR(20) NULL,
  nascimento DATE NULL,
  whatsapp VARCHAR(30) NULL,
  email VARCHAR(160) NULL,
  endereco VARCHAR(255) NULL,
  foto_url VARCHAR(255) NULL,
  emergencia_nome VARCHAR(160) NULL,
  emergencia_whatsapp VARCHAR(30) NULL,
  observacoes_medicas TEXT NULL,
  status ENUM('ativo','inativo','inadimplente','bloqueado') NOT NULL DEFAULT 'ativo',
  token_publico VARCHAR(80) NOT NULL,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  atualizado_em DATETIME NULL,
  KEY idx_alunos_empresa_nome (empresa_id, nome),
  UNIQUE KEY uq_aluno_token (token_publico),
  CONSTRAINT fk_alunos_empresa FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS planos_academia (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  empresa_id INT UNSIGNED NOT NULL,
  nome VARCHAR(120) NOT NULL,
  descricao TEXT NULL,
  valor DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  duracao_dias INT NOT NULL DEFAULT 30,
  limite_acessos INT NULL,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_planos_empresa (empresa_id),
  CONSTRAINT fk_planos_empresa FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS matriculas (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  empresa_id INT UNSIGNED NOT NULL,
  aluno_id INT UNSIGNED NOT NULL,
  plano_id INT UNSIGNED NOT NULL,
  data_inicio DATE NOT NULL,
  data_fim DATE NOT NULL,
  status ENUM('ativa','encerrada','cancelada') NOT NULL DEFAULT 'ativa',
  valor DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_matriculas_empresa_aluno (empresa_id, aluno_id),
  CONSTRAINT fk_matriculas_empresa FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE,
  CONSTRAINT fk_matriculas_aluno FOREIGN KEY (aluno_id) REFERENCES alunos(id) ON DELETE CASCADE,
  CONSTRAINT fk_matriculas_plano FOREIGN KEY (plano_id) REFERENCES planos_academia(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS mensalidades (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  empresa_id INT UNSIGNED NOT NULL,
  aluno_id INT UNSIGNED NOT NULL,
  matricula_id INT UNSIGNED NULL,
  descricao VARCHAR(180) NOT NULL DEFAULT 'Mensalidade',
  competencia VARCHAR(7) NOT NULL,
  vencimento DATE NOT NULL,
  valor DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  desconto DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  acrescimo DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  status ENUM('pendente','pago','cancelado') NOT NULL DEFAULT 'pendente',
  metodo_pagamento VARCHAR(40) NULL,
  data_pagamento DATE NULL,
  observacao TEXT NULL,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  atualizado_em DATETIME NULL,
  KEY idx_mensalidades_empresa_status (empresa_id, status, vencimento),
  CONSTRAINT fk_mensalidades_empresa FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE,
  CONSTRAINT fk_mensalidades_aluno FOREIGN KEY (aluno_id) REFERENCES alunos(id) ON DELETE CASCADE,
  CONSTRAINT fk_mensalidades_matricula FOREIGN KEY (matricula_id) REFERENCES matriculas(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS checkins (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  empresa_id INT UNSIGNED NOT NULL,
  aluno_id INT UNSIGNED NOT NULL,
  usuario_id INT UNSIGNED NULL,
  origem VARCHAR(40) NOT NULL DEFAULT 'Recepção',
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_checkins_empresa_data (empresa_id, criado_em),
  CONSTRAINT fk_checkins_empresa FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE,
  CONSTRAINT fk_checkins_aluno FOREIGN KEY (aluno_id) REFERENCES alunos(id) ON DELETE CASCADE,
  CONSTRAINT fk_checkins_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS professores (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  empresa_id INT UNSIGNED NOT NULL,
  nome VARCHAR(140) NOT NULL,
  whatsapp VARCHAR(30) NULL,
  email VARCHAR(160) NULL,
  especialidade VARCHAR(160) NULL,
  status ENUM('ativo','inativo') NOT NULL DEFAULT 'ativo',
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_professores_empresa (empresa_id),
  CONSTRAINT fk_professores_empresa FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS exercicios (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  empresa_id INT UNSIGNED NOT NULL,
  nome VARCHAR(160) NOT NULL,
  grupo_muscular VARCHAR(80) NULL,
  equipamento VARCHAR(120) NULL,
  nivel ENUM('iniciante','intermediario','avancado') NOT NULL DEFAULT 'iniciante',
  descricao TEXT NULL,
  video_url VARCHAR(255) NULL,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_exercicios_empresa (empresa_id, nome),
  CONSTRAINT fk_exercicios_empresa FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS treinos (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  empresa_id INT UNSIGNED NOT NULL,
  aluno_id INT UNSIGNED NOT NULL,
  professor_id INT UNSIGNED NULL,
  titulo VARCHAR(120) NOT NULL,
  objetivo VARCHAR(255) NULL,
  data_inicio DATE NULL,
  validade DATE NULL,
  status ENUM('ativo','concluido','cancelado') NOT NULL DEFAULT 'ativo',
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_treinos_empresa_aluno (empresa_id, aluno_id),
  CONSTRAINT fk_treinos_empresa FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE,
  CONSTRAINT fk_treinos_aluno FOREIGN KEY (aluno_id) REFERENCES alunos(id) ON DELETE CASCADE,
  CONSTRAINT fk_treinos_professor FOREIGN KEY (professor_id) REFERENCES professores(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS treino_itens (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  empresa_id INT UNSIGNED NOT NULL,
  treino_id INT UNSIGNED NOT NULL,
  exercicio_id INT UNSIGNED NOT NULL,
  ordem INT NOT NULL DEFAULT 1,
  series VARCHAR(40) NULL,
  repeticoes VARCHAR(40) NULL,
  carga VARCHAR(40) NULL,
  descanso VARCHAR(40) NULL,
  observacoes VARCHAR(255) NULL,
  KEY idx_treino_itens (treino_id, ordem),
  CONSTRAINT fk_treino_itens_empresa FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE,
  CONSTRAINT fk_treino_itens_treino FOREIGN KEY (treino_id) REFERENCES treinos(id) ON DELETE CASCADE,
  CONSTRAINT fk_treino_itens_exercicio FOREIGN KEY (exercicio_id) REFERENCES exercicios(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS avaliacoes_fisicas (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  empresa_id INT UNSIGNED NOT NULL,
  aluno_id INT UNSIGNED NOT NULL,
  professor_id INT UNSIGNED NULL,
  peso DECIMAL(6,2) NULL,
  altura DECIMAL(4,2) NULL,
  imc DECIMAL(6,2) NULL,
  gordura_percentual DECIMAL(6,2) NULL,
  massa_magra DECIMAL(6,2) NULL,
  cintura DECIMAL(6,2) NULL,
  quadril DECIMAL(6,2) NULL,
  braco DECIMAL(6,2) NULL,
  coxa DECIMAL(6,2) NULL,
  observacoes TEXT NULL,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_avaliacoes_empresa_aluno (empresa_id, aluno_id, criado_em),
  CONSTRAINT fk_avaliacoes_empresa FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE,
  CONSTRAINT fk_avaliacoes_aluno FOREIGN KEY (aluno_id) REFERENCES alunos(id) ON DELETE CASCADE,
  CONSTRAINT fk_avaliacoes_professor FOREIGN KEY (professor_id) REFERENCES professores(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS aulas (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  empresa_id INT UNSIGNED NOT NULL,
  professor_id INT UNSIGNED NULL,
  nome VARCHAR(140) NOT NULL,
  descricao TEXT NULL,
  dia_semana TINYINT NOT NULL DEFAULT 1,
  horario_inicio TIME NOT NULL,
  horario_fim TIME NOT NULL,
  vagas INT NOT NULL DEFAULT 20,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_aulas_empresa (empresa_id, dia_semana, horario_inicio),
  CONSTRAINT fk_aulas_empresa FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE,
  CONSTRAINT fk_aulas_professor FOREIGN KEY (professor_id) REFERENCES professores(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS aula_inscricoes (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  empresa_id INT UNSIGNED NOT NULL,
  aula_id INT UNSIGNED NOT NULL,
  aluno_id INT UNSIGNED NOT NULL,
  data_aula DATE NOT NULL,
  status ENUM('inscrito','presente','cancelado') NOT NULL DEFAULT 'inscrito',
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_aula_inscricao (aula_id, aluno_id, data_aula),
  CONSTRAINT fk_aula_inscricoes_empresa FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE,
  CONSTRAINT fk_aula_inscricoes_aula FOREIGN KEY (aula_id) REFERENCES aulas(id) ON DELETE CASCADE,
  CONSTRAINT fk_aula_inscricoes_aluno FOREIGN KEY (aluno_id) REFERENCES alunos(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS produtos (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  empresa_id INT UNSIGNED NOT NULL,
  nome VARCHAR(160) NOT NULL,
  categoria VARCHAR(100) NULL,
  preco DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  custo DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  estoque DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  estoque_minimo DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_produtos_empresa (empresa_id, nome),
  CONSTRAINT fk_produtos_empresa FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS estoque_movimentos (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  empresa_id INT UNSIGNED NOT NULL,
  produto_id INT UNSIGNED NOT NULL,
  tipo ENUM('entrada','saida','ajuste') NOT NULL,
  quantidade DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  observacao VARCHAR(255) NULL,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_estoque_empresa FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE,
  CONSTRAINT fk_estoque_produto FOREIGN KEY (produto_id) REFERENCES produtos(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS caixas (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  empresa_id INT UNSIGNED NOT NULL,
  usuario_abertura_id INT UNSIGNED NOT NULL,
  usuario_fechamento_id INT UNSIGNED NULL,
  aberto_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  fechado_em DATETIME NULL,
  saldo_inicial DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  total_entradas DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  total_saidas DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  total_vendas DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  saldo_final DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  status ENUM('aberto','fechado') NOT NULL DEFAULT 'aberto',
  observacao TEXT NULL,
  KEY idx_caixas_empresa_status (empresa_id, status),
  CONSTRAINT fk_caixas_empresa FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE,
  CONSTRAINT fk_caixas_abertura FOREIGN KEY (usuario_abertura_id) REFERENCES usuarios(id),
  CONSTRAINT fk_caixas_fechamento FOREIGN KEY (usuario_fechamento_id) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS vendas (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  empresa_id INT UNSIGNED NOT NULL,
  aluno_id INT UNSIGNED NULL,
  usuario_id INT UNSIGNED NOT NULL,
  caixa_id INT UNSIGNED NULL,
  total DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  forma_pagamento VARCHAR(40) NOT NULL DEFAULT 'Pix',
  status ENUM('pago','cancelado') NOT NULL DEFAULT 'pago',
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_vendas_empresa_data (empresa_id, criado_em),
  CONSTRAINT fk_vendas_empresa FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE,
  CONSTRAINT fk_vendas_aluno FOREIGN KEY (aluno_id) REFERENCES alunos(id) ON DELETE SET NULL,
  CONSTRAINT fk_vendas_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
  CONSTRAINT fk_vendas_caixa FOREIGN KEY (caixa_id) REFERENCES caixas(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS venda_itens (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  empresa_id INT UNSIGNED NOT NULL,
  venda_id INT UNSIGNED NOT NULL,
  produto_id INT UNSIGNED NOT NULL,
  quantidade DECIMAL(10,2) NOT NULL DEFAULT 1.00,
  preco DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  total DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  CONSTRAINT fk_venda_itens_empresa FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE,
  CONSTRAINT fk_venda_itens_venda FOREIGN KEY (venda_id) REFERENCES vendas(id) ON DELETE CASCADE,
  CONSTRAINT fk_venda_itens_produto FOREIGN KEY (produto_id) REFERENCES produtos(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS logs (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  empresa_id INT UNSIGNED NOT NULL,
  usuario_id INT UNSIGNED NULL,
  acao VARCHAR(255) NOT NULL,
  tabela VARCHAR(80) NULL,
  alvo_id INT UNSIGNED NULL,
  ip VARCHAR(60) NULL,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_logs_empresa (empresa_id, criado_em),
  CONSTRAINT fk_logs_empresa FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE,
  CONSTRAINT fk_logs_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

