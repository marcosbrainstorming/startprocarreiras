-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 14/07/2026 às 18:18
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
-- Banco de dados: `startprocarreiras`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `cursos`
--

CREATE TABLE `cursos` (
  `id` int(11) NOT NULL,
  `eixo_id` int(11) NOT NULL,
  `nome_curso` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `eixos_perfis`
--

CREATE TABLE `eixos_perfis` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `descricao_perfil` text NOT NULL,
  `resumo_profissao` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `eixos_perfis`
--

INSERT INTO `eixos_perfis` (`id`, `nome`, `descricao_perfil`, `resumo_profissao`) VALUES
(1, 'ENFERMAGEM', 'Perfil focado no cuidado, empatia e dedicação ao próximo.', 'O profissional atua na assistência direta a pacientes, primeiros socorros e promoção da saúde.'),
(2, 'ESTÉTICA', 'Perfil detalhista, focado na saúde estética e cosmetologia avançada.', 'Atua na aplicação de treatments corporais e faciais, visando a saúde da pele e o bem-estar integrado.'),
(3, 'NUTRIÇÃO', 'Perfil focado em bem-estar, ciência dos alimentos e qualidade de vida.', 'Atua no planejamento alimentar, avaliação nutricional e desenvolvimento de dietas saudáveis.'),
(4, 'GASTRONOMIA', 'Perfil criativo, dinâmico e apaixonado pela arte culinária.', 'Atua na criação, gestão e execução de pratos e cardápios em restaurantes e eventos.'),
(5, 'GESTÃO', 'Perfil analítico, estratégico e com forte espírito de liderança.', 'Atua no suporte a processos administrativos, logística, finanças e tomada de decisões corporativas.'),
(6, 'BELEZA', 'Perfil focado na transformação visual, estilo e aumento da autoestima.', 'Atua no embelezamento capilar, design de imagem e serviços especializados de salão.'),
(7, 'TECNOLOGIA (DESENVOLVIMENTO DE SISTEMAS)', 'Perfil lógico, focado em inovações, códigos e resolução de problemas estruturados.', 'Atua criando softwares, codificando aplicações web/mobile e automatizando sistemas organizacionais.');

-- --------------------------------------------------------

--
-- Estrutura para tabela `perguntas`
--

CREATE TABLE `perguntas` (
  `id` int(11) NOT NULL,
  `enunciado` text NOT NULL,
  `ordem` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `perguntas`
--

INSERT INTO `perguntas` (`id`, `enunciado`, `ordem`) VALUES
(1, 'Em um projeto de equipe, qual papel você assume naturalmente?', 1),
(2, 'Qual tipo de desafio mais desperta o seu interesse no dia a dia?', 2),
(3, 'Se você fosse abrir uma empresa hoje, qual seria o seu foco principal?', 3),
(4, 'Qual ferramenta ou ambiente de trabalho mais combina com você?', 4),
(5, 'Como você prefere resolver um problema complexo?', 5),
(6, 'Qual dessas atividades mais te daria satisfação profissional?', 6);

-- --------------------------------------------------------

--
-- Estrutura para tabela `respostas_alternativas`
--

CREATE TABLE `respostas_alternativas` (
  `id` int(11) NOT NULL,
  `pergunta_id` int(11) NOT NULL,
  `texto_alternativa` text NOT NULL,
  `eixo_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `respostas_alternativas`
--

INSERT INTO `respostas_alternativas` (`id`, `pergunta_id`, `texto_alternativa`, `eixo_id`) VALUES
(1, 1, 'O líder que organiza as tarefas, metas e finanças do grupo.', 5),
(2, 1, 'O especialista técnico que desenvolve os sistemas e ferramentas.', 7),
(3, 1, 'O apoio focado no cuidado direto, acolhimento e saúde das pessoas.', 1),
(4, 1, 'O criativo que planeja a experiência dos sabores e a apresentação.', 4),
(5, 2, 'Criar aplicativos, programar rotinas ou automatizar processos tecnológicos.', 7),
(6, 2, 'Negociar contratos, analisar investimentos e coordenar equipes.', 5),
(7, 2, 'Avaliar e planejar tratamentos faciais e corporais avançados de cuidados com a pele.', 2),
(8, 2, 'Criar cardápios equilibrados e entender o impacto dos alimentos na saúde.', 3),
(9, 3, 'Uma empresa de consultoria administrativa, logística ou marketing.', 5),
(10, 3, 'Um restaurante renomado, confeitaria gourmet ou buffet de eventos.', 4),
(11, 3, 'Um salão de beleza moderno focado em cortes, colorimetria e penteados.', 6),
(12, 3, 'Um centro de atendimento domiciliar de saúde e cuidados clínicos.', 1),
(13, 4, 'Computadores potentes, editores de código e infraestrutura de redes.', 7),
(14, 4, 'Clínicas integradas, aparelhos de alta tecnologia estética e bem-estar.', 2),
(15, 4, 'Ambulatórios de orientação, cozinhas experimentais e avaliação nutricional.', 3),
(16, 4, 'Estúdios de imagem pessoal, maquiagem e transformação visual.', 6),
(17, 5, 'Mantendo a calma para agir sob pressão e priorizar a integridade do paciente.', 1),
(18, 5, 'Analisando dados estruturados, planilhas e otimizando processos de negócios.', 5),
(19, 5, 'Desbravando linhas de código, testando funções e corrigindo bugs.', 7),
(20, 5, 'Improvisando técnicas com agilidade culinária e foco em soluções rápidas.', 4),
(21, 6, 'Trabalhar com rejuvenescimento, cosmetologia e terapias integrativas.', 2),
(22, 6, 'Dominar técnicas avançadas de corte de cabelo, barbearia e design pessoal.', 6),
(23, 6, 'Promover a qualidade de vida através da reeducação alimentar.', 3),
(24, 6, 'Criar experiências gastronômicas marcantes combinando técnicas e temperos.', 4);

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `usuario`, `senha`, `criado_em`) VALUES
(1, 'Administrador Senac', 'admin@teste.com', '123', '2026-07-09 19:28:04');

-- --------------------------------------------------------

--
-- Estrutura para tabela `visitantes`
--

CREATE TABLE `visitantes` (
  `id` int(11) NOT NULL,
  `nome` varchar(150) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `whatsapp` varchar(20) DEFAULT NULL,
  `eixo_resultado_id` int(11) DEFAULT NULL,
  `data_cadastro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `cursos`
--
ALTER TABLE `cursos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `eixo_id` (`eixo_id`);

--
-- Índices de tabela `eixos_perfis`
--
ALTER TABLE `eixos_perfis`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `perguntas`
--
ALTER TABLE `perguntas`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `respostas_alternativas`
--
ALTER TABLE `respostas_alternativas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pergunta_id` (`pergunta_id`),
  ADD KEY `eixo_id` (`eixo_id`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuario` (`usuario`);

--
-- Índices de tabela `visitantes`
--
ALTER TABLE `visitantes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `eixo_resultado_id` (`eixo_resultado_id`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `cursos`
--
ALTER TABLE `cursos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `eixos_perfis`
--
ALTER TABLE `eixos_perfis`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de tabela `perguntas`
--
ALTER TABLE `perguntas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `respostas_alternativas`
--
ALTER TABLE `respostas_alternativas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `visitantes`
--
ALTER TABLE `visitantes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `cursos`
--
ALTER TABLE `cursos`
  ADD CONSTRAINT `cursos_ibfk_1` FOREIGN KEY (`eixo_id`) REFERENCES `eixos_perfis` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `respostas_alternativas`
--
ALTER TABLE `respostas_alternativas`
  ADD CONSTRAINT `respostas_alternativas_ibfk_1` FOREIGN KEY (`pergunta_id`) REFERENCES `perguntas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `respostas_alternativas_ibfk_2` FOREIGN KEY (`eixo_id`) REFERENCES `eixos_perfis` (`id`);

--
-- Restrições para tabelas `visitantes`
--
ALTER TABLE `visitantes`
  ADD CONSTRAINT `visitantes_ibfk_1` FOREIGN KEY (`eixo_resultado_id`) REFERENCES `eixos_perfis` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
