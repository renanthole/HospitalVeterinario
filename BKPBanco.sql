-- phpMyAdmin SQL Dump
-- version 4.8.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 15-Ago-2019 às 02:28
-- Versão do servidor: 10.1.34-MariaDB
-- PHP Version: 7.2.8

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hospitalveterinario`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `animais`
--

CREATE TABLE `animais` (
  `ID` int(11) NOT NULL,
  `IDClientes` int(11) NOT NULL,
  `IDEspecies` int(11) NOT NULL,
  `IDRacas` int(11) NOT NULL,
  `IDPortes` int(11) NOT NULL,
  `Nome` varchar(250) NOT NULL,
  `Pelagem` varchar(250) NOT NULL,
  `DataNascimento` date DEFAULT NULL,
  `Peso` double(18,2) DEFAULT NULL,
  `Sexo` bit(1) DEFAULT NULL,
  `Castrado` bit(1) DEFAULT NULL,
  `Obito` bit(1) DEFAULT NULL,
  `DataCadastro` datetime DEFAULT NULL,
  `UsuarioCadastro` varchar(250) DEFAULT NULL,
  `Ativo` bit(1) DEFAULT NULL,
  `Foto` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `animais`
--

INSERT INTO `animais` (`ID`, `IDClientes`, `IDEspecies`, `IDRacas`, `IDPortes`, `Nome`, `Pelagem`, `DataNascimento`, `Peso`, `Sexo`, `Castrado`, `Obito`, `DataCadastro`, `UsuarioCadastro`, `Ativo`, `Foto`) VALUES
(6, 1, 2, 2, 1, 'Apollo', 'Branca', '2013-10-01', 10.00, b'1', b'1', b'0', '2019-06-17 20:27:55', 'rrdoliveira', b'1', NULL),
(7, 2, 2, 2, 1, 'Maia Dog', 'Branca', '2013-10-01', 10.00, b'0', b'1', b'0', '2019-06-17 20:28:16', 'rrdoliveira', b'1', NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `atendimentos`
--

CREATE TABLE `atendimentos` (
  `ID` int(11) NOT NULL,
  `IDAnimal` int(11) NOT NULL,
  `IDTipoAtendimento` int(11) NOT NULL,
  `IDMedico` int(11) NOT NULL,
  `IDMotivoAlta` int(11) DEFAULT NULL,
  `IDLeitos` int(11) DEFAULT NULL,
  `DataInicio` datetime NOT NULL,
  `DataAlta` datetime DEFAULT NULL,
  `Ativo` bit(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `atendimentos`
--

INSERT INTO `atendimentos` (`ID`, `IDAnimal`, `IDTipoAtendimento`, `IDMedico`, `IDMotivoAlta`, `IDLeitos`, `DataInicio`, `DataAlta`, `Ativo`) VALUES
(3, 6, 4, 7, NULL, 0, '2019-06-17 21:32:02', '2019-06-19 00:00:00', b'0'),
(4, 7, 3, 7, 1, 0, '2019-06-17 22:01:15', '2019-07-20 10:26:20', b'0'),
(5, 6, 1, 7, 1, 0, '2019-06-20 22:56:03', '2019-07-20 15:06:25', b'0'),
(6, 6, 3, 7, 1, 0, '2019-07-20 15:40:56', '2019-07-20 15:41:28', b'0'),
(7, 6, 1, 7, 1, 1, '2019-07-20 15:47:41', '2019-07-20 15:53:59', b'0'),
(8, 7, 3, 7, NULL, 2, '2019-07-20 19:00:53', NULL, b'1'),
(9, 6, 1, 7, 1, 3, '2019-07-21 08:47:52', '2019-08-02 20:04:20', b'0'),
(10, 6, 1, 7, NULL, 2, '2019-08-02 20:03:26', NULL, b'1');

-- --------------------------------------------------------

--
-- Estrutura da tabela `clientes`
--

CREATE TABLE `clientes` (
  `ID` int(11) NOT NULL,
  `Nome` varchar(250) NOT NULL,
  `DataNascimento` date DEFAULT NULL,
  `Celular` varchar(15) DEFAULT NULL,
  `Telefone` varchar(15) DEFAULT NULL,
  `Email` varchar(250) DEFAULT NULL,
  `CPF` varchar(15) NOT NULL,
  `RG` varchar(20) NOT NULL,
  `CEP` varchar(20) DEFAULT NULL,
  `Rua` varchar(250) DEFAULT NULL,
  `Bairro` varchar(250) DEFAULT NULL,
  `Numero` varchar(250) DEFAULT NULL,
  `Cidade` varchar(250) DEFAULT NULL,
  `Estado` varchar(250) DEFAULT NULL,
  `Ativo` bit(1) DEFAULT NULL,
  `DataCadastro` datetime DEFAULT NULL,
  `UsuarioCadastro` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `clientes`
--

INSERT INTO `clientes` (`ID`, `Nome`, `DataNascimento`, `Celular`, `Telefone`, `Email`, `CPF`, `RG`, `CEP`, `Rua`, `Bairro`, `Numero`, `Cidade`, `Estado`, `Ativo`, `DataCadastro`, `UsuarioCadastro`) VALUES
(1, 'Renan Rodrigues de Oliveira', '1996-08-26', '(17) 99743-8768', '(17) 3423-1541', 'renan_zip2@hotmail.com', '459.677.518-40', '49943626x', '15504030', 'Rua Timbiras', 'SÃ£o Cosme', '220', 'Votuporanga', 'SP', b'1', '2019-06-13 01:04:13', 'rrdoliveira'),
(2, 'Jhenifer Naiara Brachine da Silva', '1999-02-12', '(17) 99198-8992', '(17) 99198-8992', 'a@a.com', '111.111.111-11', '11111111111', '15504030', 'Rua Timbiras', 'SÃ£o Cosme', '111', 'Votuporanga', 'SP', b'1', '2019-06-14 19:38:54', 'rrdoliveira');

-- --------------------------------------------------------

--
-- Estrutura da tabela `especies`
--

CREATE TABLE `especies` (
  `ID` int(11) NOT NULL,
  `Nome` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `especies`
--

INSERT INTO `especies` (`ID`, `Nome`) VALUES
(1, 'Gatos'),
(2, 'Caninos');

-- --------------------------------------------------------

--
-- Estrutura da tabela `fichacirurgica`
--

CREATE TABLE `fichacirurgica` (
  `ID` int(11) NOT NULL,
  `IDAtendimentos` int(11) NOT NULL,
  `Operador` int(11) NOT NULL,
  `PrimeiroAssistence` int(11) NOT NULL,
  `SegundoAssistence` int(11) NOT NULL,
  `TerceiroAssistence` int(11) NOT NULL,
  `Anestesista` int(11) NOT NULL,
  `PreAnestesia` int(11) DEFAULT NULL,
  `Anestesia` int(11) DEFAULT NULL,
  `InicioCirurgia` time DEFAULT NULL,
  `TerminoCirurgia` time DEFAULT NULL,
  `DiagnosticoPreOperatorio` text,
  `TecnicaCirurgica` varchar(250) DEFAULT NULL,
  `DiagnosticoPosOperatorio` text,
  `Ocorrencia` text,
  `DescricaoCirurgica` text,
  `UsuarioCadastro` varchar(250) NOT NULL,
  `DataDocumento` datetime NOT NULL,
  `UsuarioAlteracao` varchar(250) DEFAULT NULL,
  `DataAlteracao` datetime DEFAULT NULL,
  `Ativo` bit(1) DEFAULT NULL,
  `Finalizado` bit(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `fichacirurgica`
--

INSERT INTO `fichacirurgica` (`ID`, `IDAtendimentos`, `Operador`, `PrimeiroAssistence`, `SegundoAssistence`, `TerceiroAssistence`, `Anestesista`, `PreAnestesia`, `Anestesia`, `InicioCirurgia`, `TerminoCirurgia`, `DiagnosticoPreOperatorio`, `TecnicaCirurgica`, `DiagnosticoPosOperatorio`, `Ocorrencia`, `DescricaoCirurgica`, `UsuarioCadastro`, `DataDocumento`, `UsuarioAlteracao`, `DataAlteracao`, `Ativo`, `Finalizado`) VALUES
(4, 4, 1, 2, 3, 4, 1, 1, 1, '10:30:00', '11:30:00', 'asd', 'qwe', 'zxc', 'lkj', 'uyrutyru', 'rrdoliveira', '2019-07-18 22:45:57', NULL, NULL, b'1', b'1');

-- --------------------------------------------------------

--
-- Estrutura da tabela `fichaclinica`
--

CREATE TABLE `fichaclinica` (
  `ID` int(11) NOT NULL,
  `IDAtendimentos` int(11) NOT NULL,
  `QueixaPrincipal` text NOT NULL,
  `TR` varchar(250) NOT NULL,
  `FC` varchar(250) NOT NULL,
  `FR` varchar(250) NOT NULL,
  `TPC` varchar(250) NOT NULL,
  `MR` varchar(250) NOT NULL,
  `Hidratacao` varchar(250) NOT NULL,
  `QueixaAtual` text,
  `OutrosSintomas` text,
  `ManejoGeral` text,
  `SaudePregressa` text,
  `QueixasAdicionais` text,
  `PulsoArterial` varchar(250) DEFAULT NULL,
  `EstadoNutricional` varchar(250) DEFAULT NULL,
  `Comportamento` varchar(250) DEFAULT NULL,
  `Mucosas` varchar(250) DEFAULT NULL,
  `NivelConsciencia` varchar(250) DEFAULT NULL,
  `CavidadeOral` varchar(250) DEFAULT NULL,
  `Ectoparasitas` varchar(250) DEFAULT NULL,
  `PosturaMovimentacao` varchar(250) DEFAULT NULL,
  `Abdome` varchar(250) DEFAULT NULL,
  `PeleAnexos` varchar(250) DEFAULT NULL,
  `Linfatico` varchar(250) DEFAULT NULL,
  `Orelhas` varchar(250) DEFAULT NULL,
  `Olhos` varchar(250) DEFAULT NULL,
  `Respiratorio` varchar(250) DEFAULT NULL,
  `Circulatorio` varchar(250) DEFAULT NULL,
  `Digestorio` varchar(250) DEFAULT NULL,
  `Urinario` varchar(250) DEFAULT NULL,
  `Genital` varchar(250) DEFAULT NULL,
  `Locomotor` varchar(250) DEFAULT NULL,
  `Nervoso` varchar(250) DEFAULT NULL,
  `Ativo` bit(1) DEFAULT NULL,
  `DataDocumento` datetime DEFAULT NULL,
  `UsuarioCadastro` varchar(250) DEFAULT NULL,
  `DataAlteracao` datetime DEFAULT NULL,
  `UsuarioAlteracao` varchar(250) DEFAULT NULL,
  `Finalizado` bit(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `fichaclinica`
--

INSERT INTO `fichaclinica` (`ID`, `IDAtendimentos`, `QueixaPrincipal`, `TR`, `FC`, `FR`, `TPC`, `MR`, `Hidratacao`, `QueixaAtual`, `OutrosSintomas`, `ManejoGeral`, `SaudePregressa`, `QueixasAdicionais`, `PulsoArterial`, `EstadoNutricional`, `Comportamento`, `Mucosas`, `NivelConsciencia`, `CavidadeOral`, `Ectoparasitas`, `PosturaMovimentacao`, `Abdome`, `PeleAnexos`, `Linfatico`, `Orelhas`, `Olhos`, `Respiratorio`, `Circulatorio`, `Digestorio`, `Urinario`, `Genital`, `Locomotor`, `Nervoso`, `Ativo`, `DataDocumento`, `UsuarioCadastro`, `DataAlteracao`, `UsuarioAlteracao`, `Finalizado`) VALUES
(18, 4, 'asdasdas', '5', '5', '5', '55', '5', '+', 'asdasd', 'sadasd', 'asdasd', 'asdasd', 'asdasd', 'Regular', 'Caquetico', 'Apatico', 'Rosadas', 'Alerta', 'Anormal', 'Nao', 'Anormal', 'Anormal', 'Anormal', 'Anormal', 'Anormal', 'Anormal', 'Anormal', 'Anormal', 'Anormal', 'Anormal', 'Anormal', 'Anormal', 'Anormal', b'1', '2019-07-17 20:43:15', 'rrdoliveira', NULL, NULL, b'1');

-- --------------------------------------------------------

--
-- Estrutura da tabela `fichainternacao`
--

CREATE TABLE `fichainternacao` (
  `ID` int(11) NOT NULL,
  `IDAtendimentos` int(11) NOT NULL,
  `Descricao` text NOT NULL,
  `DataDocumento` datetime DEFAULT NULL,
  `UsuarioCadastro` varchar(250) DEFAULT NULL,
  `Ativo` bit(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `fichainternacao`
--

INSERT INTO `fichainternacao` (`ID`, `IDAtendimentos`, `Descricao`, `DataDocumento`, `UsuarioCadastro`, `Ativo`) VALUES
(1, 8, 'UMA DIPIRONA', '2019-08-08 17:02:55', 'rrdoliveira', b'1'),
(2, 8, 'UM DORFLEX', '2019-08-08 17:03:21', 'rrdoliveira', b'1');

-- --------------------------------------------------------

--
-- Estrutura da tabela `funcionarios`
--

CREATE TABLE `funcionarios` (
  `ID` int(11) NOT NULL,
  `IDTipoFuncionarios` int(11) DEFAULT NULL,
  `IDEmpresas` int(11) DEFAULT NULL,
  `CRMV` varchar(50) DEFAULT NULL,
  `Nome` varchar(250) NOT NULL,
  `DataNascimento` date DEFAULT NULL,
  `Celular` varchar(15) DEFAULT NULL,
  `Telefone` varchar(15) DEFAULT NULL,
  `Email` varchar(250) DEFAULT NULL,
  `CPF` varchar(15) NOT NULL,
  `RG` varchar(20) NOT NULL,
  `CEP` varchar(20) DEFAULT NULL,
  `Rua` varchar(250) DEFAULT NULL,
  `Bairro` varchar(250) DEFAULT NULL,
  `Numero` varchar(250) DEFAULT NULL,
  `Cidade` varchar(250) DEFAULT NULL,
  `Estado` varchar(250) DEFAULT NULL,
  `DataContratacao` date DEFAULT NULL,
  `Ativo` bit(1) DEFAULT NULL,
  `DataCadastro` datetime DEFAULT NULL,
  `UsuarioCadastro` varchar(250) DEFAULT NULL,
  `DataDesativado` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `funcionarios`
--

INSERT INTO `funcionarios` (`ID`, `IDTipoFuncionarios`, `IDEmpresas`, `CRMV`, `Nome`, `DataNascimento`, `Celular`, `Telefone`, `Email`, `CPF`, `RG`, `CEP`, `Rua`, `Bairro`, `Numero`, `Cidade`, `Estado`, `DataContratacao`, `Ativo`, `DataCadastro`, `UsuarioCadastro`, `DataDesativado`) VALUES
(1, 13, 1, '', 'Jhenifer Naiara Brachine da Silva', '1999-02-12', '(17) 99205-5941', '', '', '342.595.368-00', '38.170.245-5', '15503165', 'Rua Rio Negro', 'COHAB', '2513', 'Votuporanga', 'SP', '2017-02-06', b'1', '2019-06-16 12:41:50', 'rrdoliveira', NULL),
(2, 2, 1, '', 'Renan Rodrigues de Oliveira', '1996-08-26', '(17) 99743-8768', '(17) 3423-1541', 'renan_zip2@hotmail.com', '459.677.518-40', '49.943.626-X', '15504030', 'Rua Timbiras', 'SÃ£o Cosme', '220', 'Votuporanga', 'SP', '2019-01-07', b'1', '2019-06-16 16:37:32', 'jbrachine', NULL),
(3, 2, 1, '', '', '0000-00-00', '', '', '', '', '', '', '', '', '', '', '', '0000-00-00', b'1', '2019-08-05 21:16:30', 'rrdoliveira', NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `itensprescricao`
--

CREATE TABLE `itensprescricao` (
  `ID` int(11) NOT NULL,
  `IDMedicamentos` int(11) DEFAULT NULL,
  `IDExames` int(11) DEFAULT NULL,
  `Nome` varchar(500) NOT NULL,
  `Ativo` bit(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `itensprescricao`
--

INSERT INTO `itensprescricao` (`ID`, `IDMedicamentos`, `IDExames`, `Nome`, `Ativo`) VALUES
(1, 1, NULL, 'Dipirona 50ML', b'1');

-- --------------------------------------------------------

--
-- Estrutura da tabela `leitos`
--

CREATE TABLE `leitos` (
  `ID` int(11) NOT NULL,
  `Nome` varchar(250) NOT NULL,
  `Disponivel` bit(1) DEFAULT NULL,
  `Ativo` bit(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `leitos`
--

INSERT INTO `leitos` (`ID`, `Nome`, `Disponivel`, `Ativo`) VALUES
(1, 'L01', b'1', b'1'),
(2, 'L02', b'0', b'1'),
(3, 'L03', b'1', b'1'),
(4, 'L04', b'1', b'1'),
(5, 'L05', b'1', b'1'),
(6, 'L06', b'1', b'1'),
(7, 'L07', b'1', b'1'),
(8, 'L08', b'1', b'1'),
(9, 'L09', b'1', b'1'),
(10, 'L10', b'1', b'1');

-- --------------------------------------------------------

--
-- Estrutura da tabela `medicamentos`
--

CREATE TABLE `medicamentos` (
  `ID` int(11) NOT NULL,
  `IDTipoUso` int(11) NOT NULL,
  `IDUnidades` int(11) NOT NULL,
  `Nome` varchar(500) NOT NULL,
  `Descricao` text,
  `Custo` float(10,2) NOT NULL,
  `PrecoVenda` float(10,2) NOT NULL,
  `DataInclusao` datetime DEFAULT NULL,
  `UsuarioCadastro` varchar(250) DEFAULT NULL,
  `Ativo` bit(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `medicamentos`
--

INSERT INTO `medicamentos` (`ID`, `IDTipoUso`, `IDUnidades`, `Nome`, `Descricao`, `Custo`, `PrecoVenda`, `DataInclusao`, `UsuarioCadastro`, `Ativo`) VALUES
(1, 0, 0, 'Dipirona', NULL, 0.00, 0.00, NULL, NULL, NULL),
(2, 1, 1, 'MINESULIDA', 'SEM DESCRICAO', 20.00, 45.00, '2019-08-05 22:03:47', 'RRDOLIVEIRA', b'1');

-- --------------------------------------------------------

--
-- Estrutura da tabela `motivoaltas`
--

CREATE TABLE `motivoaltas` (
  `ID` int(11) NOT NULL,
  `Nome` varchar(250) NOT NULL,
  `Ativo` bit(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `motivoaltas`
--

INSERT INTO `motivoaltas` (`ID`, `Nome`, `Ativo`) VALUES
(1, 'Alta Melhorada', b'1');

-- --------------------------------------------------------

--
-- Estrutura da tabela `permissoes`
--

CREATE TABLE `permissoes` (
  `ID` int(11) NOT NULL,
  `Nome` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `permissoes`
--

INSERT INTO `permissoes` (`ID`, `Nome`) VALUES
(1, 'Administrador');

-- --------------------------------------------------------

--
-- Estrutura da tabela `portes`
--

CREATE TABLE `portes` (
  `ID` int(11) NOT NULL,
  `Nome` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `portes`
--

INSERT INTO `portes` (`ID`, `Nome`) VALUES
(1, 'Pequeno');

-- --------------------------------------------------------

--
-- Estrutura da tabela `racas`
--

CREATE TABLE `racas` (
  `ID` int(11) NOT NULL,
  `IDEspecies` int(11) NOT NULL,
  `Nome` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `racas`
--

INSERT INTO `racas` (`ID`, `IDEspecies`, `Nome`) VALUES
(1, 1, 'Persa'),
(2, 2, 'Shih Tzu');

-- --------------------------------------------------------

--
-- Estrutura da tabela `receituarios`
--

CREATE TABLE `receituarios` (
  `ID` int(11) NOT NULL,
  `IDAtendimentos` int(11) NOT NULL,
  `Texto` text NOT NULL,
  `Ativo` bit(1) DEFAULT NULL,
  `Finalizado` bit(1) DEFAULT NULL,
  `UsuarioCadastro` varchar(250) NOT NULL,
  `DataDocumento` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `receituarios`
--

INSERT INTO `receituarios` (`ID`, `IDAtendimentos`, `Texto`, `Ativo`, `Finalizado`, `UsuarioCadastro`, `DataDocumento`) VALUES
(3, 4, 'toma um remedinho bem', b'1', b'1', 'rrdoliveira', '2019-07-15 22:35:03');

-- --------------------------------------------------------

--
-- Estrutura da tabela `tipoatendimento`
--

CREATE TABLE `tipoatendimento` (
  `ID` int(11) NOT NULL,
  `Nome` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `tipoatendimento`
--

INSERT INTO `tipoatendimento` (`ID`, `Nome`) VALUES
(1, 'INTERNACAO'),
(3, 'URGENCIA/EMERGENCIA'),
(4, 'AMBULATORIAL');

-- --------------------------------------------------------

--
-- Estrutura da tabela `tipofuncionarios`
--

CREATE TABLE `tipofuncionarios` (
  `ID` int(11) NOT NULL,
  `Nome` varchar(250) NOT NULL,
  `Ativo` bit(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `tipofuncionarios`
--

INSERT INTO `tipofuncionarios` (`ID`, `Nome`, `Ativo`) VALUES
(1, 'MÃ©dico VeterinÃ¡rio', b'1'),
(2, 'Administrador', b'1'),
(13, 'Alunos', b'1');

-- --------------------------------------------------------

--
-- Estrutura da tabela `tipouso`
--

CREATE TABLE `tipouso` (
  `ID` int(11) NOT NULL,
  `Nome` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `tipouso`
--

INSERT INTO `tipouso` (`ID`, `Nome`) VALUES
(1, 'ORAL');

-- --------------------------------------------------------

--
-- Estrutura da tabela `unidades`
--

CREATE TABLE `unidades` (
  `ID` int(11) NOT NULL,
  `Nome` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `unidades`
--

INSERT INTO `unidades` (`ID`, `Nome`) VALUES
(1, 'CAIXA');

-- --------------------------------------------------------

--
-- Estrutura da tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `ID` int(11) NOT NULL,
  `IDUsuario` int(11) NOT NULL,
  `IDFuncionario` int(11) NOT NULL,
  `IDPermissao` int(11) NOT NULL,
  `Usuario` varchar(250) NOT NULL,
  `Nome` varchar(250) NOT NULL,
  `DataNascimento` date DEFAULT NULL,
  `Descricao` text,
  `CPF` varchar(20) DEFAULT NULL,
  `Email` varchar(250) DEFAULT NULL,
  `DataCadastro` datetime NOT NULL,
  `Senha` varchar(250) NOT NULL,
  `AlterarSenha` bit(1) NOT NULL,
  `Ativo` bit(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `usuarios`
--

INSERT INTO `usuarios` (`ID`, `IDUsuario`, `IDFuncionario`, `IDPermissao`, `Usuario`, `Nome`, `DataNascimento`, `Descricao`, `CPF`, `Email`, `DataCadastro`, `Senha`, `AlterarSenha`, `Ativo`) VALUES
(7, 0, 1, 1, 'jbrachine', 'Jhenifer Naiara Brachine da Silva', '1999-02-12', 'Aluna - Medicina Veterinaria', '342.595.368-00', 'jheniferbrachine@gmail.com', '2019-06-16 16:14:58', '202cb962ac59075b964b07152d234b70', b'0', b'1'),
(8, 0, 2, 1, 'rrdoliveira', 'Renan Rodrigues de Oliveira', '1996-08-26', 'Administrador do Sistema', '459.677.518-40', 'renan_zip2@hotmail.com', '2019-06-16 16:38:44', '202cb962ac59075b964b07152d234b70', b'0', b'1'),
(9, 0, 0, 0, '', '', '0000-00-00', '', '', '', '2019-08-14 19:45:36', 'd41d8cd98f00b204e9800998ecf8427e', b'1', b'1');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `animais`
--
ALTER TABLE `animais`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `atendimentos`
--
ALTER TABLE `atendimentos`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `especies`
--
ALTER TABLE `especies`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `fichacirurgica`
--
ALTER TABLE `fichacirurgica`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `fichaclinica`
--
ALTER TABLE `fichaclinica`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `IDAtendimentos` (`IDAtendimentos`);

--
-- Indexes for table `fichainternacao`
--
ALTER TABLE `fichainternacao`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `funcionarios`
--
ALTER TABLE `funcionarios`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `itensprescricao`
--
ALTER TABLE `itensprescricao`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `leitos`
--
ALTER TABLE `leitos`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `medicamentos`
--
ALTER TABLE `medicamentos`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `motivoaltas`
--
ALTER TABLE `motivoaltas`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `permissoes`
--
ALTER TABLE `permissoes`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `portes`
--
ALTER TABLE `portes`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `racas`
--
ALTER TABLE `racas`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `IDEspecies` (`IDEspecies`);

--
-- Indexes for table `receituarios`
--
ALTER TABLE `receituarios`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `tipoatendimento`
--
ALTER TABLE `tipoatendimento`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `tipofuncionarios`
--
ALTER TABLE `tipofuncionarios`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `tipouso`
--
ALTER TABLE `tipouso`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `unidades`
--
ALTER TABLE `unidades`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `animais`
--
ALTER TABLE `animais`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `atendimentos`
--
ALTER TABLE `atendimentos`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `clientes`
--
ALTER TABLE `clientes`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `especies`
--
ALTER TABLE `especies`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `fichacirurgica`
--
ALTER TABLE `fichacirurgica`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `fichaclinica`
--
ALTER TABLE `fichaclinica`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `fichainternacao`
--
ALTER TABLE `fichainternacao`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `funcionarios`
--
ALTER TABLE `funcionarios`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `itensprescricao`
--
ALTER TABLE `itensprescricao`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `leitos`
--
ALTER TABLE `leitos`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `medicamentos`
--
ALTER TABLE `medicamentos`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `motivoaltas`
--
ALTER TABLE `motivoaltas`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `permissoes`
--
ALTER TABLE `permissoes`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `portes`
--
ALTER TABLE `portes`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `racas`
--
ALTER TABLE `racas`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `receituarios`
--
ALTER TABLE `receituarios`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tipoatendimento`
--
ALTER TABLE `tipoatendimento`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tipofuncionarios`
--
ALTER TABLE `tipofuncionarios`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `tipouso`
--
ALTER TABLE `tipouso`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `unidades`
--
ALTER TABLE `unidades`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Limitadores para a tabela `fichaclinica`
--
ALTER TABLE `fichaclinica`
  ADD CONSTRAINT `fichaclinica_ibfk_1` FOREIGN KEY (`IDAtendimentos`) REFERENCES `atendimentos` (`ID`);

--
-- Limitadores para a tabela `racas`
--
ALTER TABLE `racas`
  ADD CONSTRAINT `racas_ibfk_1` FOREIGN KEY (`IDEspecies`) REFERENCES `especies` (`ID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
