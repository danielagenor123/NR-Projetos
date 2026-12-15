CREATE DATABASE IF NOT EXISTS nr_projetos CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE nr_projetos;

DROP TABLE IF EXISTS projetos_areas;
DROP TABLE IF EXISTS participantes;
DROP TABLE IF EXISTS projetos;
DROP TABLE IF EXISTS areas;
DROP TABLE IF EXISTS usuarios;

CREATE TABLE usuarios (
    usuario_id INT AUTO_INCREMENT PRIMARY KEY,
    nome       VARCHAR(100) NOT NULL,
    email      VARCHAR(150) NOT NULL UNIQUE,
    senha      VARCHAR(255) NOT NULL,
    tipo       ENUM('administrador', 'funcionario', 'cliente', 'patrocinador') NOT NULL
);

CREATE TABLE areas (
    area_id   INT AUTO_INCREMENT PRIMARY KEY,
    nome      VARCHAR(100) NOT NULL UNIQUE,
    descricao TEXT
);

CREATE TABLE projetos (
    projeto_id     INT AUTO_INCREMENT PRIMARY KEY,
    nome           VARCHAR(150) NOT NULL,
    descricao      TEXT,
    responsavel_id INT NOT NULL,
    cliente_id     INT NOT NULL,
    orcamento      DECIMAL(15,2) NOT NULL DEFAULT 0,
    data_inicio    DATE NOT NULL,
    data_fim       DATE NOT NULL,
    status         ENUM('planejamento', 'em_andamento', 'concluido') NOT NULL DEFAULT 'planejamento',
    FOREIGN KEY (responsavel_id) REFERENCES usuarios(usuario_id),
    FOREIGN KEY (cliente_id)     REFERENCES usuarios(usuario_id)
);

CREATE TABLE participantes (
    participante_id INT AUTO_INCREMENT PRIMARY KEY,
    projeto_id      INT NOT NULL,
    usuario_id      INT NOT NULL,
    funcao          VARCHAR(100),
    FOREIGN KEY (projeto_id) REFERENCES projetos(projeto_id) ON DELETE CASCADE,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(usuario_id) ON DELETE CASCADE
);

CREATE TABLE projetos_areas (
    projeto_area_id INT AUTO_INCREMENT PRIMARY KEY,
    projeto_id      INT NOT NULL,
    area_id         INT NOT NULL,
    FOREIGN KEY (projeto_id) REFERENCES projetos(projeto_id) ON DELETE CASCADE,
    FOREIGN KEY (area_id)    REFERENCES areas(area_id) ON DELETE CASCADE
);

INSERT INTO areas (nome, descricao) VALUES
('Mineração',            'Projetos da área de mineração.'),
('Gás natural e óleo',   'Projetos de gás natural e óleo.'),
('Energias renováveis',  'Projetos de energias renováveis.'),
('Petróleo',             'Projetos da área de petróleo.'),
('Indústria pesada',     'Projetos da área de indústria pesada.'),
('Fertilizantes',        'Projetos da área de fertilizantes.');
