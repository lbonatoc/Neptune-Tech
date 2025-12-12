-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 12/12/2025 às 22:38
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
(2, 'PaginaInicial', 'pagina_inicial', 'SiteController', 'paginaInicial', 1, '2025-08-24 18:23:23', '2025-12-11 16:55:25', 0, NULL),
(3, 'editarPerfil', 'atualizar/perfil', 'UsuarioController', 'atualizarUsuario', 1, '2025-08-24 19:03:29', '2025-12-10 19:27:33', 0, NULL),
(4, 'CarregarViewRecuperarSenha', 'recuperar_senha', 'siteController', 'recuperarSenha', 1, '2025-08-24 20:32:55', '2025-12-12 18:52:17', 0, NULL),
(5, 'Denuncias', 'denuncias_user', 'DenunciasController', 'listarPorUsuario', 1, '2025-08-24 20:52:52', '2025-12-09 00:41:46', 0, NULL),
(6, 'novas_denuncias', 'novas_denuncias', 'SiteController', 'novasDenuncias', 1, '2025-08-24 22:43:29', '2025-08-24 22:43:29', 0, NULL),
(7, 'RelatoriosGerais', 'relatorios', 'RelatoriosController', 'relatoriosGraficos', 1, '2025-08-24 23:27:38', '2025-12-10 17:59:23', 0, NULL),
(8, 'relatorios_tecnicos', 'relatorios_tecnicos', 'SiteController', 'relatoriosTecnicos', 1, '2025-08-24 23:49:49', '2025-08-24 23:49:49', 0, NULL),
(9, 'Listagem_relatorios', 'listagem_relatorios', 'RelatoriosController', 'listarPorFinalizadas', 1, '2025-08-25 03:42:30', '2025-12-09 23:37:48', 0, NULL),
(10, 'DetalhesRelatorios', 'visualizar_relatorio', 'RelatoriosController', 'detalheRelatorio', 1, '2025-08-25 03:52:15', '2025-12-10 00:18:26', 0, NULL),
(11, 'Gerencia_denuncias', 'gerencia_denuncias', 'SiteController', 'gerenciaDenuncias', 1, '2025-08-25 04:04:37', '2025-08-25 04:04:37', 0, NULL),
(12, 'PermissoesUser', 'permissoes_user', 'UsuarioController', 'listarUsuarios', 1, '2025-08-25 04:15:52', '2025-12-10 12:56:11', 0, NULL),
(13, 'AtulizarModeracao', 'usuario/atualizarModeracao', 'UsuarioController', 'atualizarModeracaoUsuario', 1, '2025-08-25 04:32:57', '2025-12-10 15:52:04', 0, NULL),
(14, 'Configuracoes', 'configuracoes', 'UsuarioController', 'abrirConfiguracoes', 1, '2025-08-25 04:46:49', '2025-12-10 19:09:23', 0, NULL),
(15, 'EditarModeracao', 'editar/moderacao', 'UsuarioController', 'editarModeracao', 1, '2025-10-27 20:38:40', '2025-12-10 13:50:47', 0, NULL),
(16, 'cadastroUsuario', 'cadastro/usuario', 'UsuarioController', 'inserirUsuario', 1, '2025-10-27 23:08:56', '2025-12-04 00:42:14', 0, NULL),
(17, 'editarUsuario', 'editar_usuario', 'UsuarioController', 'editarUsuario', 1, '2025-10-28 03:20:10', '2025-12-04 00:41:55', 0, NULL),
(18, 'alterarUsuario', 'usuario/atualizar', 'UsuarioController', 'atualizarUsuario', 1, '2025-11-04 01:12:04', '2025-12-04 00:38:51', 0, NULL),
(19, 'excluirUsuario', 'usuario/excluir', 'UsuarioController', 'excluirUsuario', 1, '2025-12-03 22:53:03', '2025-12-03 23:00:31', 0, NULL),
(20, 'Login', 'login', 'LoginController', 'autenticar', 1, '2025-12-06 00:38:14', '2025-12-06 00:41:51', 0, NULL),
(21, 'CriarDenuncias', 'denuncias/inserir', 'DenunciasController', 'inserir', 1, '2025-12-06 18:26:58', '2025-12-06 18:26:58', 0, NULL),
(22, 'EditarDenuncias', 'editar_denuncias', 'DenunciasController', 'editarDenuncia', 1, '2025-12-06 20:11:52', '2025-12-08 01:43:40', 0, NULL),
(23, 'AtualizarDenuncia', 'denuncia/atualizar', 'DenunciasController', 'alterar', 1, '2025-12-08 01:47:46', '2025-12-08 01:47:46', 0, NULL),
(24, 'DetalhesDenuncias', 'detalhes_denuncias', 'DenunciasController', 'detalhesDenuncia', 1, '2025-12-08 17:19:47', '2025-12-08 17:20:21', 0, NULL),
(25, 'ExcluirDenuncia', 'denuncia/excluir', 'DenunciasController', 'excluir', 1, '2025-12-08 19:08:58', '2025-12-08 19:10:06', 0, NULL),
(26, 'ListarDenuncias', 'denuncias/listar', 'DenunciasController', 'listar', 1, '2025-12-08 22:50:41', '2025-12-08 22:50:41', 0, NULL),
(27, 'CriarRelatorioApartirDenuncia', 'relatorio/denuncia/selecionar', 'RelatoriosController', 'selecionarDenuncia', 1, '2025-12-09 04:52:31', '2025-12-09 18:20:09', 0, NULL),
(28, 'InserirRelatorio', 'relatorio/inserir', 'RelatoriosController', 'inserir', 1, '2025-12-09 21:16:32', '2025-12-09 21:16:32', 0, NULL),
(29, 'RelatoriosUser', 'relatorios_user', 'RelatoriosController', 'listarPorUsuarioId', 1, '2025-12-10 01:34:00', '2025-12-10 01:35:27', 0, NULL),
(30, 'EditarRelatorios', 'editarRelatorios', 'RelatoriosController', 'editarRelatorios', 1, '2025-12-10 01:52:45', '2025-12-10 01:53:59', 0, NULL),
(31, 'alterarRelatorio', 'relatorio/alterar', 'RelatoriosController', 'alterar', 1, '2025-12-10 02:10:01', '2025-12-10 02:10:01', 0, NULL),
(32, 'CarregarCadastro', 'cadastro', 'SiteController', 'cadastro', 1, '2025-12-11 16:57:08', '2025-12-11 16:57:08', 0, NULL),
(33, 'Logout', 'logout', 'LoginController', 'logout', 1, '2025-12-11 20:16:28', '2025-12-11 20:16:28', 0, NULL),
(34, 'ExcluirRelatorios', 'excluirRelatorios', 'RelatoriosController', 'excluir', 1, '2025-12-12 17:35:57', '2025-12-12 17:35:57', 0, NULL),
(35, 'RecuperarSenha', 'redefinir/senha', 'LoginController', 'recuperarSenha', 1, '2025-12-12 18:53:10', '2025-12-12 19:01:22', 0, NULL),
(36, 'Erro404', 'error404', 'ErrorController', 'erro404', 1, '2025-12-12 19:49:33', '2025-12-12 19:49:33', 0, NULL),
(37, 'Erro401', 'error401', 'ErrorController', 'erro401', 1, '2025-12-12 19:49:33', '2025-12-12 19:49:33', 0, NULL),
(38, 'Erro500', 'error500', 'ErrorController', 'erro500', 1, '2025-12-12 19:49:33', '2025-12-12 19:49:33', 0, NULL),
(39, 'CarregarErro404', 'Erro404', 'SiteController', 'erro404', 1, '2025-12-12 19:54:02', '2025-12-12 20:02:35', 0, NULL),
(40, 'CarregarErro401', 'Erro401', 'SiteController', 'erro401', 1, '2025-12-12 19:54:02', '2025-12-12 20:02:39', 0, NULL),
(41, 'CarregarErro500', 'Erro500', 'SiteController', 'erro500', 1, '2025-12-12 19:54:02', '2025-12-12 20:02:42', 0, NULL),
(42, 'VisualizarRelatoriSobreDenuncia', 'visualizar_relatorio_denuncia', 'RelatoriosController', 'relatorioDenuncia', 1, '2025-12-12 20:59:24', '2025-12-12 21:01:00', 0, NULL);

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
