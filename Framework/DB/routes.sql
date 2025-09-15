-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 25/08/2025 às 07:08
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `qts`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `routes`
--

CREATE TABLE `routes` (
  `id` int(11) NOT NULL,
  `nome_rota` varchar(100) NOT NULL COMMENT 'O Nome da Rota DEVE ser Unico no Sistema!!! Não pode conter espaços no nome!!\r\n',
  `slug` varchar(255) NOT NULL,
  `controller` varchar(255) NOT NULL,
  `action` varchar(255) NOT NULL,
  `status` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_dynamic` tinyint(1) DEFAULT 0,
  `pattern` varchar(255) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `routes`
--

INSERT INTO `routes` (`id`, `nome_rota`, `slug`, `controller`, `action`, `status`, `created_at`, `updated_at`, `is_dynamic`, `pattern`) VALUES
(1, 'index', '', 'SiteController', 'index', 1, '2025-08-23 23:52:19', '2025-08-24 18:22:02', 0, NULL),
(2, 'Página Inicial', 'pagina_inicial', 'SiteController', 'paginaInicial', 1, '2025-08-24 18:23:23', '2025-08-24 18:23:23', 0, NULL),
(3, 'Cadastro', 'cadastro', 'SiteController', 'cadastro', 1, '2025-08-24 19:03:29', '2025-08-24 19:03:29', 0, NULL),
(4, 'recuperar_senha', 'recuperacao_senha', 'SiteController', 'recuperarSenha', 1, '2025-08-24 20:32:55', '2025-08-24 20:32:55', 0, NULL),
(5, 'Denuncias', 'denuncias_user', 'SiteController', 'denunciasUser', 1, '2025-08-24 20:52:52', '2025-08-24 22:17:54', 0, NULL),
(6, 'novas_denuncias', 'novas_denuncias', 'SiteController', 'novasDenuncias', 1, '2025-08-24 22:43:29', '2025-08-24 22:43:29', 0, NULL),
(7, 'relatorios', 'relatorios', 'SiteController', 'relatorios', 1, '2025-08-24 23:27:38', '2025-08-24 23:27:38', 0, NULL),
(8, 'relatorios_tecnicos', 'relatorios_tecnicos', 'SiteController', 'relatoriosTecnicos', 1, '2025-08-24 23:49:49', '2025-08-24 23:49:49', 0, NULL),
(9, 'Listagem_relatorios', 'listagem_relatorios', 'SiteController', 'listagemRelatorios', 1, '2025-08-25 03:42:30', '2025-08-25 03:42:30', 0, NULL),
(10, 'Detalhes_Relatorios', 'detalhes_relatorios', 'SiteController', 'detalhesRelatorios', 1, '2025-08-25 03:52:15', '2025-08-25 03:58:16', 0, NULL),
(11, 'Gerencia_denuncias', 'gerencia_denuncias', 'SiteController', 'gerenciaDenuncias', 1, '2025-08-25 04:04:37', '2025-08-25 04:04:37', 0, NULL),
(12, 'Permissoes_user', 'permissoes_user', 'SiteController', 'permissoesUser', 1, '2025-08-25 04:15:52', '2025-08-25 04:15:52', 0, NULL),
(13, 'Editar_denuncia', 'editar_denuncia', 'SiteController', 'EditarDenuncia', 1, '2025-08-25 04:32:57', '2025-08-25 04:32:57', 0, NULL),
(14, 'Configuracoes', 'configuracoes', 'SiteController', 'configuracoes', 1, '2025-08-25 04:46:49', '2025-08-25 04:46:49', 0, NULL);

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `routes`
--
ALTER TABLE `routes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`(191));

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `routes`
--
ALTER TABLE `routes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
