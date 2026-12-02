-- Age in Move — estrutura da base de dados (MySQL 5.7+ / MariaDB 10.3+)
-- Criada automaticamente pelo instalador (api/instalar.php). Em alternativa, importe este ficheiro no phpMyAdmin.
-- Os dados clínicos ficam na tabela aim_registos, cifrados (AES-256-GCM) com a chave do ficheiro de configuração.

CREATE TABLE IF NOT EXISTS aim_utilizadores (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  email VARCHAR(190) NOT NULL,
  nome VARCHAR(190) NOT NULL,
  senha VARCHAR(255) NOT NULL,
  rev BIGINT UNSIGNED NOT NULL DEFAULT 0,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  criado DATETIME NOT NULL,
  ultimo_acesso DATETIME NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS aim_sessoes (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  utilizador_id INT UNSIGNED NOT NULL,
  token_hash CHAR(64) CHARACTER SET ascii NOT NULL,
  criada DATETIME NOT NULL,
  vista DATETIME NOT NULL,
  expira DATETIME NOT NULL,
  agente VARCHAR(255) NOT NULL DEFAULT '',
  PRIMARY KEY (id),
  UNIQUE KEY uq_token (token_hash),
  KEY ix_utilizador (utilizador_id),
  CONSTRAINT fk_sessoes_utilizador FOREIGN KEY (utilizador_id) REFERENCES aim_utilizadores (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS aim_registos (
  utilizador_id INT UNSIGNED NOT NULL,
  colecao VARCHAR(32) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  rid VARCHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  dados MEDIUMTEXT CHARACTER SET ascii NULL,
  apagado TINYINT(1) NOT NULL DEFAULT 0,
  seq BIGINT UNSIGNED NOT NULL,
  atualizado DATETIME NOT NULL,
  dispositivo VARCHAR(40) CHARACTER SET ascii NOT NULL DEFAULT '',
  PRIMARY KEY (utilizador_id, colecao, rid),
  KEY ix_seq (utilizador_id, seq),
  CONSTRAINT fk_registos_utilizador FOREIGN KEY (utilizador_id) REFERENCES aim_utilizadores (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS aim_reposicoes (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  utilizador_id INT UNSIGNED NOT NULL,
  token_hash CHAR(64) CHARACTER SET ascii NOT NULL,
  criada DATETIME NOT NULL,
  expira DATETIME NOT NULL,
  usado TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (id),
  UNIQUE KEY uq_token (token_hash),
  KEY ix_utilizador (utilizador_id),
  CONSTRAINT fk_reposicoes_utilizador FOREIGN KEY (utilizador_id) REFERENCES aim_utilizadores (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS aim_tentativas (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  chave VARCHAR(120) CHARACTER SET ascii NOT NULL,
  em DATETIME NOT NULL,
  PRIMARY KEY (id),
  KEY ix_chave (chave, em)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS aim_acessos (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  utilizador_id INT UNSIGNED NULL,
  acao VARCHAR(40) NOT NULL,
  em DATETIME NOT NULL,
  ip VARCHAR(45) NOT NULL DEFAULT '',
  agente VARCHAR(255) NOT NULL DEFAULT '',
  PRIMARY KEY (id),
  KEY ix_utilizador (utilizador_id, em)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
