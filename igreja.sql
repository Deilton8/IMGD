-- ============================================================
-- IMGD — Base de Dados Completa (ficheiro único)
-- ============================================================
-- Este ficheiro cria, sozinho, toda a estrutura de que o sistema
-- precisa para funcionar. Não é necessário nenhum outro ficheiro
-- .sql além deste.
--
-- Como usar:
--   mysql -u SEU_USUARIO -p NOME_DA_BASE < igreja.sql
--
-- Ou pelo phpMyAdmin: Importar > escolher este ficheiro > Executar.
--
-- O script é seguro para reexecutar (recria as tabelas do zero
-- todas as vezes que for corrido — não faça isto numa base já em
-- produção com dados que queira manter).
--
-- Nota sobre tabelas antigas: numa versão anterior do sistema,
-- sermões, publicações e eventos viviam em três tabelas separadas
-- (`sermoes`, `publicacoes`, `eventos`, cada uma com a sua própria
-- tabela de mídia associada). O código atual já não usa nenhuma
-- delas — tudo passa pela tabela unificada `conteudos` abaixo — por
-- isso não fazem parte deste ficheiro.
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET NAMES utf8mb4;
SET time_zone = "+00:00";
START TRANSACTION;

-- Permite reexecutar este ficheiro em segurança.
DROP TABLE IF EXISTS `midia_conteudos`;
DROP TABLE IF EXISTS `auth_logs`;
DROP TABLE IF EXISTS `conteudos`;
DROP TABLE IF EXISTS `midia`;
DROP TABLE IF EXISTS `mensagens_contato`;
DROP TABLE IF EXISTS `usuarios`;

-- ------------------------------------------------------------
-- usuarios — contas de acesso ao painel administrativo
-- ------------------------------------------------------------
CREATE TABLE `usuarios` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `nome` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `papel` enum('admin','editor') NOT NULL DEFAULT 'editor',
  `status` enum('ativo','inativo') NOT NULL DEFAULT 'ativo',
  `remember_token` varchar(100) DEFAULT NULL,
  `remember_expires` datetime DEFAULT NULL,
  `reset_token` varchar(100) DEFAULT NULL,
  `reset_expires` datetime DEFAULT NULL,
  `ultimo_login` datetime DEFAULT NULL,
  `tentativas_login` int(11) DEFAULT 0,
  `criado_em` datetime DEFAULT current_timestamp(),
  `atualizado_em` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `reset_token` (`reset_token`),
  KEY `remember_token` (`remember_token`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- auth_logs — auditoria de login/logout. Também é usada para o
-- bloqueio por força-bruta: as tentativas falhadas são contadas
-- diretamente aqui (por e-mail e por IP), em vez de na sessão do
-- navegador, para que não possam ser contornadas limpando cookies.
-- ------------------------------------------------------------
CREATE TABLE `auth_logs` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `usuario_id` int(10) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `user_agent` text DEFAULT NULL,
  `tipo` enum('login_success','login_failed','logout','password_reset','token_used') NOT NULL,
  `descricao` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `usuario_id` (`usuario_id`),
  KEY `email` (`email`),
  KEY `ip_address` (`ip_address`),
  KEY `tipo` (`tipo`),
  KEY `created_at` (`created_at`),
  CONSTRAINT `auth_logs_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- conteudos — tabela unificada de sermões, publicações e eventos
-- (cada registo usa apenas os campos relevantes para o seu `tipo`)
-- ------------------------------------------------------------
CREATE TABLE `conteudos` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `tipo` enum('sermao','publicacao','evento') NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `conteudo` text DEFAULT NULL,
  `pregador` varchar(255) DEFAULT NULL,
  `categoria` enum('testemunho','aviso','blog') DEFAULT NULL,
  `publicado_em` datetime DEFAULT NULL,
  `local` varchar(255) DEFAULT NULL,
  `data_inicio` datetime DEFAULT NULL,
  `data_fim` datetime DEFAULT NULL,
  `data` date DEFAULT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'rascunho',
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp(),
  `atualizado_em` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `tipo` (`tipo`),
  KEY `status` (`status`),
  KEY `tipo_status` (`tipo`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- midia — ficheiros enviados (imagens, vídeos, áudio, PDF)
-- ------------------------------------------------------------
CREATE TABLE `midia` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `caminho_arquivo` varchar(255) NOT NULL,
  `nome_arquivo` varchar(255) NOT NULL,
  `tipo_mime` varchar(255) NOT NULL,
  `tipo_arquivo` enum('imagem','video','audio','documento') NOT NULL,
  `tamanho` int(10) NOT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- midia_conteudos — associação (N:N) entre midia e conteudos
-- ------------------------------------------------------------
CREATE TABLE `midia_conteudos` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `midia_id` int(10) NOT NULL,
  `conteudo_id` int(10) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_midia_conteudo` (`midia_id`,`conteudo_id`),
  KEY `conteudo_id` (`conteudo_id`),
  CONSTRAINT `fk_mc_midia` FOREIGN KEY (`midia_id`) REFERENCES `midia` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_mc_conteudo` FOREIGN KEY (`conteudo_id`) REFERENCES `conteudos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- mensagens_contato — mensagens recebidas pelo formulário público
-- ------------------------------------------------------------
CREATE TABLE `mensagens_contato` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `nome` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `assunto` varchar(255) NOT NULL,
  `mensagem` text NOT NULL,
  `lida` tinyint(1) NOT NULL DEFAULT 0,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `lida` (`lida`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================
-- Usuário administrador inicial
-- ============================================================
-- Sem isto, ninguém consegue entrar no painel (/admin/login) numa
-- instalação nova, já que criar utilizadores exige já estar logado.
--
--   E-mail:  admin@imgd.org.mz
--   Senha:   TrocarSenha@2026!
--
-- >>> IMPORTANTE: entre com estes dados e troque a senha
-- >>> imediatamente em "Meu Perfil", ou apague este utilizador e
-- >>> crie o seu próprio depois de gerar um hash novo com:
-- >>> php -r "echo password_hash('sua-senha-aqui', PASSWORD_BCRYPT);"
-- ============================================================
INSERT INTO `usuarios` (`nome`, `email`, `senha`, `papel`, `status`) VALUES
('Administrador', 'admin@imgd.org.mz', '$2y$10$M/u4/.d7I4sYiD4xB8NjAOw3cK7K11iErxEmJGykNY9x9gYh7fBAm', 'admin', 'ativo');

COMMIT;
