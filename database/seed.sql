USE nr_projetos;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
SET NAMES utf8mb4;

-- ==========================================
-- DADOS DE DEMONSTRAÇÃO: USUÁRIOS
-- ==========================================

INSERT INTO `usuarios` (`usuario_id`, `nome`, `email`, `senha`, `tipo`) VALUES
(5, 'Ana Luiza', 'ana@nr.com', '$2y$12$mfA2Cxn8IH2wRLql/KyHQ.hLtZKEb8tOqSqPXYrQ.ce3b7d4fBKhG', 'patrocinador'),
(6, 'Luan Monteiro', 'luan@nr.com', '$2y$12$3tieg8vQwfHMEG/DuqSmwelSA5ESO3mR9.slzMfcMNE2wdysxZREi', 'funcionario'),
(11, 'Luara Cavalheiro', 'luara@nr.com', '$2y$12$6N1IPIOVr0moYjB3Alpf.ONHB7xrtqPpwPf.Co9ZceApO/jQfF1B6', 'funcionario'),
(16, 'Elisângela Fabiana', 'eli@nr.com', '$2y$12$aVKFjI2AERQl6JQ6YtOJ5uo3./xcJNM3OGQn3Xc8Yb6RohcI5BUse', 'patrocinador'),
(17, 'Alvaro Marcos', 'alvaro@nr.com', '$2y$12$ZVVgU4FZvnjHOfHKLT24JO2j8JEsanB/d0fycydJEWn68p1gtHQzG', 'cliente'),
(30, 'Ana Julia', 'anajulia@nr.com', '$2y$12$4EIOA5.1g0r1rHf9CB.g/OZs7Sg4KIl6.MRfM4WuV67Ca.7IExP3m', 'funcionario'),
(31, 'Thiago', 'thiago@nr.com', '$2y$12$6DASbHMImdK4nqhQdgTOO.ug6W0NuDfI6BAozmqyMLo8F75iAV5IS', 'cliente'),
(32, 'Ricardo Morais', 'ricardo@nr.com', '$2y$12$.44oS1H8Ccc.zf7/fUW2qe3A2Q58EVg75d.lOJb8xMDgV2AG43.fW', 'cliente'),
(33, 'Enzo Ferreira', 'enzo@nr.com', '$2y$12$GkMWjKdWc0pUExKM9hhLke25BKjD31dDtkVNzA.eeUPOnCx9FlFMC', 'patrocinador'),
(34, 'Vitor Alves', 'vitor@nr.com', '$2y$12$fUtlnW4yQcPzJr1ExAR2/O9rhylhyC1PkDBYVeXpQ.jMWXtCyzVHK', 'patrocinador'),
(39, 'Nicolas', 'nico@nr.com', '$2y$12$gM4SZi6ZX0Grel08Ve1Z8uP04UeawhNeR6t0sIcq9xAfbhnpGlatS', 'cliente'),
(48, 'alexandra', 'ale@nr.com', '$2y$12$74iU9JqELxa1BEuKtxYUaO2X0HnG2Fw3aRL.L6AwPNaU9HGmiPuIG', 'funcionario'),
(53, 'Marcelo', 'marc@nr.com', '$2y$12$Zt1/0xbr/ZDxvoq90BbXEOr5EMl/pyLd7HrNSP9O3hvTHEz5vBrOm', 'funcionario');


-- ==========================================
-- DADOS DE DEMONSTRAÇÃO: PROJETOS
-- ==========================================

INSERT INTO `projetos` (`projeto_id`, `nome`, `descricao`, `responsavel_id`, `cliente_id`, `orcamento`, `data_inicio`, `data_fim`, `status`) VALUES
(1, 'Mineração', 'Encontra e coleta de petróleo em áreas vazias.', 11, 3, 120000.00, '2026-11-12', '2026-12-12', 'concluido'),
(2, 'Planta de beneficiamento de minério', 'Projeto básico e detalhamento da planta de beneficiamento.', 6, 3, 250000.00, '2025-12-11', '2027-05-13', 'em_andamento'),
(3, 'Inspeção de estruturas metálicas', 'Inspeção e laudo de estruturas metálicas de uma planta industrial.', 30, 32, 200000.00, '2026-12-10', '2027-02-27', 'em_andamento'),
(4, 'Modernização de Plataforma Offshore', 'atualização de equipamentos e estruturas de uma plataforma de exploração de petróleo.', 11, 32, 300000.00, '2027-03-20', '2027-11-11', 'planejamento');


-- ==========================================
-- DADOS DE DEMONSTRAÇÃO: PARTICIPANTES
-- ==========================================

INSERT INTO `participantes` (`participante_id`, `projeto_id`, `usuario_id`, `funcao`) VALUES
(4, 1, 5, NULL),
(5, 1, 6, NULL),
(6, 2, 4, 'investidor'),
(7, 3, 6, NULL),
(8, 1, 1, NULL),
(9, 1, 4, NULL),
(10, 3, 34, NULL),
(11, 2, 6, NULL),
(12, 4, 33, 'Investidor'),
(13, 1, 30, NULL);


-- ==========================================
-- DADOS DE DEMONSTRAÇÃO: PROJETOS E ÁREAS
-- ==========================================

INSERT INTO `projetos_areas` (`projeto_area_id`, `projeto_id`, `area_id`) VALUES
(10, 1, 3),
(11, 1, 1),
(12, 1, 4),
(15, 2, 3),
(16, 2, 6),
(17, 3, 3),
(18, 3, 6),
(19, 3, 5),
(20, 4, 2),
(21, 4, 5);

COMMIT;