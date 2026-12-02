CREATE DATABASE IF NOT EXISTS shelfy
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE shelfy;

CREATE TABLE usuario (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha_hash VARCHAR(255) NOT NULL,
    tipo VARCHAR(20) NOT NULL DEFAULT 'leitor',
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    foto_perfil VARCHAR(255) NULL
);

CREATE TABLE livro (
    id_livro INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(200) NOT NULL,
    autor VARCHAR(150) NOT NULL,
    genero VARCHAR(80) NOT NULL,
    sinopse TEXT NOT NULL,
    texto_livro LONGTEXT NOT NULL,
    capa_url VARCHAR(255),
    pdf_arquivo VARCHAR(64) NULL,
    criado_em DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE leitura (
    id_leitura INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    id_livro INT NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'em_andamento',
    progresso_percentual INT NOT NULL DEFAULT 0,
    posicao_texto INT NOT NULL DEFAULT 0,
    iniciado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
    concluido_em DATETIME NULL,

    FOREIGN KEY (id_usuario)
        REFERENCES usuario(id_usuario)
        ON DELETE CASCADE,

    FOREIGN KEY (id_livro)
        REFERENCES livro(id_livro)
        ON DELETE CASCADE,

    UNIQUE (id_usuario, id_livro)
);


CREATE TABLE sessao_leitura (
    id_sessao_leitura INT AUTO_INCREMENT PRIMARY KEY,
    id_leitura INT NOT NULL,
    inicio_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fim_em DATETIME NULL,
    duracao_segundos INT NOT NULL DEFAULT 0,
    status VARCHAR(20) NOT NULL DEFAULT 'ativa',
    chave_envio CHAR(32) NULL,
    UNIQUE KEY uq_sessao_chave_envio (chave_envio),
    FOREIGN KEY (id_leitura)
        REFERENCES leitura(id_leitura)
        ON DELETE CASCADE
);

CREATE TABLE avaliacao (
    id_avaliacao INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    nota TINYINT NOT NULL,
    comentario TEXT,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em DATETIME NULL,

    FOREIGN KEY (id_usuario)
        REFERENCES usuario(id_usuario)
        ON DELETE CASCADE,

    UNIQUE (id_usuario),

    CONSTRAINT chk_nota
        CHECK (nota BETWEEN 1 AND 5)
);

CREATE TABLE desafio (
    id_desafio INT AUTO_INCREMENT PRIMARY KEY,
    enunciado TEXT NOT NULL,
    alternativa_a VARCHAR(255) NOT NULL,
    alternativa_b VARCHAR(255) NOT NULL,
    alternativa_c VARCHAR(255) NOT NULL,
    alternativa_d VARCHAR(255) NOT NULL,
    resposta_correta CHAR(1) NOT NULL,
    tema VARCHAR(100) NOT NULL,
    dificuldade VARCHAR(20) NOT NULL DEFAULT 'facil',
    data_desafio DATE NOT NULL UNIQUE,
    explicacao TEXT,
    criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT chk_resposta_desafio
        CHECK (resposta_correta IN ('A', 'B', 'C', 'D'))
);

CREATE TABLE resposta_desafio (
    id_resposta_desafio INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    id_desafio INT NOT NULL,
    alternativa_marcada CHAR(1) NOT NULL,
    respondido_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (id_usuario)
        REFERENCES usuario(id_usuario)
        ON DELETE CASCADE,

    FOREIGN KEY (id_desafio)
        REFERENCES desafio(id_desafio)
        ON DELETE CASCADE,

    UNIQUE (id_usuario, id_desafio),

    CONSTRAINT chk_alternativa_marcada
        CHECK (alternativa_marcada IN ('A', 'B', 'C', 'D'))
);

CREATE TABLE avaliacao_livro (
    id_avaliacao_livro INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    id_livro INT NOT NULL,
    nota TINYINT NOT NULL,
    comentario TEXT,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em DATETIME NULL,

    FOREIGN KEY (id_usuario)
        REFERENCES usuario(id_usuario)
        ON DELETE CASCADE,

    FOREIGN KEY (id_livro)
        REFERENCES livro(id_livro)
        ON DELETE CASCADE,

    UNIQUE (id_usuario, id_livro),

    CONSTRAINT chk_nota_livro
        CHECK (nota BETWEEN 1 AND 5)
);

CREATE TABLE questionario_habitos (
    id_questionario_habitos INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    etapa VARCHAR(10) NOT NULL,
    dias_leitura_semana TINYINT UNSIGNED NOT NULL,
    minutos_leitura_dia SMALLINT UNSIGNED NOT NULL,
    dificuldade_concentracao TINYINT UNSIGNED NOT NULL,
    motivacao_leitura TINYINT UNSIGNED NOT NULL,
    minutos_redes_sociais SMALLINT UNSIGNED NOT NULL,
    genero_preferido VARCHAR(80),
    respondido_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (id_usuario)
        REFERENCES usuario(id_usuario)
        ON DELETE CASCADE,

    UNIQUE (id_usuario, etapa),

    CONSTRAINT chk_etapa
        CHECK (etapa IN ('inicial', 'final')),

    CONSTRAINT chk_dias_leitura
        CHECK (dias_leitura_semana BETWEEN 0 AND 7),

    CONSTRAINT chk_concentracao
        CHECK (dificuldade_concentracao BETWEEN 1 AND 5),

    CONSTRAINT chk_motivacao
        CHECK (motivacao_leitura BETWEEN 1 AND 5)
);
