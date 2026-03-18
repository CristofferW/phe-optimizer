-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 20/10/2025 às 23:20
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `phebanco`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `comandos`
--

CREATE TABLE `comandos` (
  `id` int(11) NOT NULL,
  `nome` varchar(255) DEFAULT NULL,
  `comando` text DEFAULT NULL,
  `categoria` varchar(50) NOT NULL DEFAULT 'geral',
  `ordem` int(11) DEFAULT 0,
  `reverso` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `comandos`
--

INSERT INTO `comandos` (`id`, `nome`, `comando`, `categoria`, `ordem`, `reverso`) VALUES
(2, 'Desabilitar animações visuais.bat', '@echo off\r\nreg add \"HKCU\\Control Panel\\Desktop\\WindowMetrics\" /v MinAnimate /t REG_SZ /d 0 /f\r\nreg add \"HKCU\\Software\\Microsoft\\Windows\\CurrentVersion\\Explorer\\VisualEffects\" /v VisualFXSetting /t REG_DWORD /d 2 /f\r\nreg add \"HKCU\\Software\\Microsoft\\Windows\\DWM\" /v EnableAeroPeek /t REG_DWORD /d 0 /f\r\nreg add \"HKCU\\Software\\Microsoft\\Windows\\DWM\" /v Animations /t REG_DWORD /d 0 /f\r\necho Animações visuais desabilitadas com sucesso.\r\n', 'geral', 1, '@echo off\r\nreg add \"HKCU\\Control Panel\\Desktop\\WindowMetrics\" /v MinAnimate /t REG_SZ /d 1 /f\r\nreg add \"HKCU\\Software\\Microsoft\\Windows\\CurrentVersion\\Explorer\\VisualEffects\" /v VisualFXSetting /t REG_DWORD /d 1 /f\r\nreg add \"HKCU\\Software\\Microsoft\\Windows\\DWM\" /v EnableAeroPeek /t REG_DWORD /d 1 /f\r\nreg add \"HKCU\\Software\\Microsoft\\Windows\\DWM\" /v Animations /t REG_DWORD /d 1 /f\r\necho Animações visuais reativadas.\r\n'),
(3, 'Desativar aplicativos em segundo plano.bat', '@echo off\r\nreg add \"HKCU\\Software\\Microsoft\\Windows\\CurrentVersion\\BackgroundAccessApplications\" /v GlobalUserDisabled /t REG_DWORD /d 1 /f\r\necho Aplicativos em segundo plano desativados.\r\n', 'geral', 2, '@echo off\r\nreg add \"HKCU\\Software\\Microsoft\\Windows\\CurrentVersion\\BackgroundAccessApplications\" /v GlobalUserDisabled /t REG_DWORD /d 0 /f\r\necho Aplicativos em segundo plano reativados.\r\n'),
(4, 'Ativar o Modo de Jogo.bat', '@echo off\r\nreg add \"HKCU\\Software\\Microsoft\\GameBar\" /v AllowAutoGameMode /t REG_DWORD /d 1 /f\r\nreg add \"HKCU\\Software\\Microsoft\\GameBar\" /v AutoGameModeEnabled /t REG_DWORD /d 1 /f\r\necho Modo de Jogo ativado.\r\n', 'geral', 3, '@echo off\r\nreg add \"HKCU\\Software\\Microsoft\\GameBar\" /v AllowAutoGameMode /t REG_DWORD /d 0 /f\r\nreg add \"HKCU\\Software\\Microsoft\\GameBar\" /v AutoGameModeEnabled /t REG_DWORD /d 0 /f\r\necho Modo de Jogo desativado.\r\n'),
(5, 'Ajustar para melhor desempenho nas configurações avançadas.bat', '@echo off\r\nreg add \"HKCU\\Software\\Microsoft\\Windows\\CurrentVersion\\Explorer\\VisualEffects\" /v VisualFXSetting /t REG_DWORD /d 2 /f\r\necho Sistema ajustado para melhor desempenho visual.\r\n', 'geral', 4, '@echo off\r\nreg add \"HKCU\\Software\\Microsoft\\Windows\\CurrentVersion\\Explorer\\VisualEffects\" /v VisualFXSetting /t REG_DWORD /d 1 /f\r\necho Sistema ajustado para melhor aparência.\r\n'),
(6, 'Remover programas da inicialização automática.bat', '@echo off\r\nreg delete \"HKCU\\Software\\Microsoft\\Windows\\CurrentVersion\\Run\" /f\r\nreg delete \"HKLM\\Software\\Microsoft\\Windows\\CurrentVersion\\Run\" /f\r\necho Programas de inicialização removidos.\r\n', 'geral', 4, ''),
(7, 'Desabilitar serviços não essenciais.bat', '@echo off\r\nsc config \"SysMain\" start= disabled\r\nsc config \"DiagTrack\" start= disabled\r\nsc config \"WSearch\" start= disabled\r\necho Serviços não essenciais desabilitados.\r\n', 'geral', 5, '@echo off\r\nsc config \"SysMain\" start= auto\r\nsc config \"DiagTrack\" start= auto\r\nsc config \"WSearch\" start= delayed-auto\r\necho Serviços restaurados.\r\n'),
(8, 'Desativar notificações do Windows Defender.bat', '@echo off\r\nreg add \"HKLM\\Software\\Policies\\Microsoft\\Windows Defender Security Center\\Notifications\" /v DisableEnhancedNotifications /t REG_DWORD /d 1 /f\r\necho Notificações do Windows Defender desativadas.\r\n', 'geral', 6, '@echo off\r\nreg delete \"HKLM\\Software\\Policies\\Microsoft\\Windows Defender Security Center\\Notifications\" /v DisableEnhancedNotifications /f\r\necho Notificações do Windows Defender reativadas.\r\n'),
(9, 'Remover ícones e widgets do Menu Iniciar.bat', '@echo off\r\nreg add \"HKCU\\Software\\Microsoft\\Windows\\CurrentVersion\\Feeds\" /v ShellFeedsTaskbarViewMode /t REG_DWORD /d 2 /f\r\nreg add \"HKCU\\Software\\Microsoft\\Windows\\CurrentVersion\\Feeds\" /v IsFeedsAvailable /t REG_DWORD /d 0 /f\r\necho Widgets e ícones do Menu Iniciar removidos.\r\n', 'geral', 7, '@echo off\r\nreg delete \"HKCU\\Software\\Microsoft\\Windows\\CurrentVersion\\Feeds\" /v ShellFeedsTaskbarViewMode /f\r\nreg delete \"HKCU\\Software\\Microsoft\\Windows\\CurrentVersion\\Feeds\" /v IsFeedsAvailable /f\r\necho Widgets e ícones do Menu Iniciar restaurados.\r\n'),
(10, 'Desabilitar sugestões e dicas do Windows.bat', '@echo off\r\nreg add \"HKCU\\Software\\Microsoft\\Windows\\CurrentVersion\\ContentDeliveryManager\" /v SubscribedContent-338387Enabled /t REG_DWORD /d 0 /f\r\nreg add \"HKCU\\Software\\Microsoft\\Windows\\CurrentVersion\\ContentDeliveryManager\" /v SubscribedContent-310093Enabled /t REG_DWORD /d 0 /f\r\nreg add \"HKCU\\Software\\Microsoft\\Windows\\CurrentVersion\\ContentDeliveryManager\" /v SoftLandingEnabled /t REG_DWORD /d 0 /f\r\necho Sugestões e dicas do Windows desativadas.\r\n', 'geral', 8, '@echo off\r\nreg add \"HKCU\\Software\\Microsoft\\Windows\\CurrentVersion\\ContentDeliveryManager\" /v SubscribedContent-338387Enabled /t REG_DWORD /d 1 /f\r\nreg add \"HKCU\\Software\\Microsoft\\Windows\\CurrentVersion\\ContentDeliveryManager\" /v SubscribedContent-310093Enabled /t REG_DWORD /d 1 /f\r\nreg add \"HKCU\\Software\\Microsoft\\Windows\\CurrentVersion\\ContentDeliveryManager\" /v SoftLandingEnabled /t REG_DWORD /d 1 /f\r\necho Sugestões e dicas do Windows reativadas.\r\n'),
(11, 'Remover Xbox.bat', '@echo off\r\n:: Remove vários componentes Xbox (Win 10/11)\r\npowershell -NoProfile -ExecutionPolicy Bypass -Command ^\r\n  \"Get-AppxPackage -AllUsers *XboxGamingOverlay* | Remove-AppxPackage; ^\r\n   Get-AppxPackage -AllUsers *XboxGameOverlay* | Remove-AppxPackage; ^\r\n   Get-AppxPackage -AllUsers *XboxIdentityProvider* | Remove-AppxPackage; ^\r\n   Get-AppxPackage -AllUsers *Xbox.TCUI* | Remove-AppxPackage; ^\r\n   Get-AppxPackage -AllUsers *GamingApp* | Remove-AppxPackage; ^\r\n   Get-AppxPackage -AllUsers *Xbox* | Remove-AppxPackage; ^\r\n   Get-AppxProvisionedPackage -Online | Where-Object DisplayName -Like \'*Xbox*\' | Remove-AppxProvisionedPackage -Online\"\r\n\r\necho Componentes Xbox removidos (quando presentes).\r\n', 'desinstalar', 1, '@echo off\r\n:: Restaura apps padrão do Windows para todos os usuários (pode demorar)\r\npowershell -NoProfile -ExecutionPolicy Bypass -Command ^\r\n  \"Get-AppxPackage -AllUsers | ForEach-Object {Try {Add-AppxPackage -DisableDevelopmentMode -Register ($_.InstallLocation + \'\\AppxManifest.xml\')} Catch {}}\"\r\necho Tentativa de restaurar componentes padrão concluída.\r\n'),
(12, 'Remover Cortana.bat', '@echo off\r\n:: Cortana (Microsoft.549981C3F5F10) - Win 10/11 (foi descontinuada em versões recentes)\r\npowershell -NoProfile -ExecutionPolicy Bypass -Command ^\r\n  \"Get-AppxPackage -AllUsers Microsoft.549981C3F5F10 | Remove-AppxPackage; ^\r\n   Get-AppxProvisionedPackage -Online | Where-Object DisplayName -eq \'Microsoft.549981C3F5F10\' | Remove-AppxProvisionedPackage -Online\"\r\necho Cortana removida (se instalada).\r\n', 'desinstalar', 2, '@echo off\r\npowershell -NoProfile -ExecutionPolicy Bypass -Command ^\r\n  \"Get-AppxPackage -AllUsers | ForEach-Object {Try {Add-AppxPackage -DisableDevelopmentMode -Register ($_.InstallLocation + \'\\AppxManifest.xml\')} Catch {}}\"\r\necho Restauração genérica aplicada.\r\n'),
(13, 'Remover OneDrive.bat', '@echo off\r\n:: Fecha e desinstala o OneDrive\r\ntaskkill /f /im OneDrive.exe >NUL 2>&1\r\nif exist \"%SystemRoot%\\SysWOW64\\OneDriveSetup.exe\" (\r\n  \"%SystemRoot%\\SysWOW64\\OneDriveSetup.exe\" /uninstall\r\n) else (\r\n  \"%SystemRoot%\\System32\\OneDriveSetup.exe\" /uninstall\r\n)\r\n\r\n:: Remove pastas residuais (opcional)\r\nrd /s /q \"%UserProfile%\\OneDrive\" 2>NUL\r\nrd /s /q \"%LocalAppData%\\Microsoft\\OneDrive\" 2>NUL\r\nrd /s /q \"%ProgramData%\\Microsoft OneDrive\" 2>NUL\r\n\r\necho OneDrive desinstalado.\r\n', 'desinstalar', 3, '@echo off\r\n:: Reinstala o OneDrive\r\nif exist \"%SystemRoot%\\SysWOW64\\OneDriveSetup.exe\" (\r\n  \"%SystemRoot%\\SysWOW64\\OneDriveSetup.exe\" /install\r\n) else (\r\n  \"%SystemRoot%\\System32\\OneDriveSetup.exe\" /install\r\n)\r\necho OneDrive reinstalado (pode exigir login).\r\n'),
(14, 'Remover 3D Viewer.bat', '@echo off\r\npowershell -NoProfile -ExecutionPolicy Bypass -Command ^\r\n  \"Get-AppxPackage -AllUsers Microsoft.3DViewer | Remove-AppxPackage; ^\r\n   Get-AppxProvisionedPackage -Online | Where-Object DisplayName -eq \'Microsoft.3DViewer\' | Remove-AppxProvisionedPackage -Online\"\r\necho 3D Viewer removido.\r\n', 'desinstalar', 4, '@echo off\r\npowershell -NoProfile -ExecutionPolicy Bypass -Command ^\r\n  \"Get-AppxPackage -AllUsers | ForEach-Object {Try {Add-AppxPackage -DisableDevelopmentMode -Register ($_.InstallLocation + \'\\AppxManifest.xml\')} Catch {}}\"\r\n'),
(15, 'Remover Groove Music.bat', '@echo off\r\npowershell -NoProfile -ExecutionPolicy Bypass -Command ^\r\n  \"Get-AppxPackage -AllUsers Microsoft.ZuneMusic | Remove-AppxPackage; ^\r\n   Get-AppxProvisionedPackage -Online | Where-Object DisplayName -eq \'Microsoft.ZuneMusic\' | Remove-AppxProvisionedPackage -Online\"\r\necho Groove Music removido.\r\n', 'desinstalar', 5, '@echo off\r\npowershell -NoProfile -ExecutionPolicy Bypass -Command ^\r\n  \"Get-AppxPackage -AllUsers | ForEach-Object {Try {Add-AppxPackage -DisableDevelopmentMode -Register ($_.InstallLocation + \'\\AppxManifest.xml\')} Catch {}}\"\r\n'),
(16, 'Remover Filmes e TV.bat', '@echo off\r\npowershell -NoProfile -ExecutionPolicy Bypass -Command ^\r\n  \"Get-AppxPackage -AllUsers Microsoft.ZuneVideo | Remove-AppxPackage; ^\r\n   Get-AppxProvisionedPackage -Online | Where-Object DisplayName -eq \'Microsoft.ZuneVideo\' | Remove-AppxProvisionedPackage -Online\"\r\necho Filmes e TV removido.\r\n', 'desinstalar', 6, '@echo off\r\npowershell -NoProfile -ExecutionPolicy Bypass -Command ^\r\n  \"Get-AppxPackage -AllUsers | ForEach-Object {Try {Add-AppxPackage -DisableDevelopmentMode -Register ($_.InstallLocation + \'\\AppxManifest.xml\')} Catch {}}\"\r\n'),
(17, 'Remover People.bat', '@echo off\r\npowershell -NoProfile -ExecutionPolicy Bypass -Command ^\r\n  \"Get-AppxPackage -AllUsers Microsoft.People | Remove-AppxPackage; ^\r\n   Get-AppxProvisionedPackage -Online | Where-Object DisplayName -eq \'Microsoft.People\' | Remove-AppxProvisionedPackage -Online\"\r\necho People removido.\r\n', 'desinstalar', 7, '@echo off\r\npowershell -NoProfile -ExecutionPolicy Bypass -Command ^\r\n  \"Get-AppxPackage -AllUsers | ForEach-Object {Try {Add-AppxPackage -DisableDevelopmentMode -Register ($_.InstallLocation + \'\\AppxManifest.xml\')} Catch {}}\"\r\n'),
(18, 'Remover Skype.bat', '@echo off\r\npowershell -NoProfile -ExecutionPolicy Bypass -Command ^\r\n  \"Get-AppxPackage -AllUsers Microsoft.SkypeApp | Remove-AppxPackage; ^\r\n   Get-AppxProvisionedPackage -Online | Where-Object DisplayName -eq \'Microsoft.SkypeApp\' | Remove-AppxProvisionedPackage -Online\"\r\necho Skype removido (versão Store).\r\n', 'desinstalar', 8, '@echo off\r\npowershell -NoProfile -ExecutionPolicy Bypass -Command ^\r\n  \"Get-AppxPackage -AllUsers | ForEach-Object {Try {Add-AppxPackage -DisableDevelopmentMode -Register ($_.InstallLocation + \'\\AppxManifest.xml\')} Catch {}}\"\r\n'),
(19, 'Ativar Ultimate Performance.bat', '@echo off\r\npowercfg -duplicatescheme 8c5e7fda-e8bf-4a96-9a85-a6e23a8c635c\r\npowercfg -setactive 8c5e7fda-e8bf-4a96-9a85-a6e23a8c635c', 'energia', 0, '@echo off\r\nsetlocal enabledelayedexpansion\r\necho Ativando apenas o Equilibrado e removendo todos os demais...\r\n\r\nset \"BAL=381b4222-f694-41f0-9685-ff5bb260df2e\"\r\n\r\n:: Ativa o Equilibrado\r\npowercfg -setactive %BAL%\r\n\r\n:: Remove qualquer outro plano (inclusive Alto/Power Saver/Ultimate e duplicados)\r\nfor /f \"tokens=3 delims=: \" %%G in (\'powercfg -list ^| findstr /i \"GUID\"\') do (\r\n  set \"GUID=%%G\"\r\n  if /I not \"!GUID!\"==\"%BAL%\" (\r\n    echo Removendo plano %%G ...\r\n    powercfg -delete %%G >nul 2>&1\r\n  )\r\n)\r\n\r\necho Pronto: apenas o Equilibrado permanece.\r\nendlocal\r\n');

-- --------------------------------------------------------

--
-- Estrutura para tabela `sugestoes`
--

CREATE TABLE `sugestoes` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `texto` text NOT NULL,
  `curtidas` int(11) DEFAULT 0,
  `resposta` text DEFAULT NULL,
  `data_criacao` timestamp NOT NULL DEFAULT current_timestamp(),
  `categoria` varchar(50) DEFAULT 'Geral'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `sugestoes_likes`
--

CREATE TABLE `sugestoes_likes` (
  `id` int(11) NOT NULL,
  `sugestao_id` int(11) DEFAULT NULL,
  `usuario_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `user_script_runs`
--

CREATE TABLE `user_script_runs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL,
  `file_relpath` varchar(255) NOT NULL,
  `total_blocos` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `user_script_run_items`
--

CREATE TABLE `user_script_run_items` (
  `id` int(11) NOT NULL,
  `run_id` int(11) NOT NULL,
  `comando_id` int(11) NOT NULL,
  `nome` varchar(255) NOT NULL,
  `comando_text` mediumtext NOT NULL,
  `reverso_text` mediumtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `tipo` varchar(20) DEFAULT 'usuario',
  `reset_token` varchar(100) DEFAULT NULL,
  `reset_expira` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha`, `tipo`, `reset_token`, `reset_expira`) VALUES
(6, 'Cristoffer Wanzinck', 'cristofferwanzinck@gmail.com', '$2y$10$yqyH98TiPi8.X2vRjYs0KezCv/6VuGxYs2MRWZvNwekbgUVkbU8Gy', 'admin', NULL, NULL);

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `comandos`
--
ALTER TABLE `comandos`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `sugestoes`
--
ALTER TABLE `sugestoes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Índices de tabela `sugestoes_likes`
--
ALTER TABLE `sugestoes_likes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sugestao_id` (`sugestao_id`,`usuario_id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Índices de tabela `user_script_runs`
--
ALTER TABLE `user_script_runs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Índices de tabela `user_script_run_items`
--
ALTER TABLE `user_script_run_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `run_id` (`run_id`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `comandos`
--
ALTER TABLE `comandos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT de tabela `sugestoes`
--
ALTER TABLE `sugestoes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de tabela `sugestoes_likes`
--
ALTER TABLE `sugestoes_likes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de tabela `user_script_runs`
--
ALTER TABLE `user_script_runs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT de tabela `user_script_run_items`
--
ALTER TABLE `user_script_run_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=88;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `sugestoes`
--
ALTER TABLE `sugestoes`
  ADD CONSTRAINT `sugestoes_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Restrições para tabelas `sugestoes_likes`
--
ALTER TABLE `sugestoes_likes`
  ADD CONSTRAINT `sugestoes_likes_ibfk_1` FOREIGN KEY (`sugestao_id`) REFERENCES `sugestoes` (`id`),
  ADD CONSTRAINT `sugestoes_likes_ibfk_2` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Restrições para tabelas `user_script_runs`
--
ALTER TABLE `user_script_runs`
  ADD CONSTRAINT `user_script_runs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `user_script_run_items`
--
ALTER TABLE `user_script_run_items`
  ADD CONSTRAINT `user_script_run_items_ibfk_1` FOREIGN KEY (`run_id`) REFERENCES `user_script_runs` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
