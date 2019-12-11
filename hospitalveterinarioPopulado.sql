-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 11-Dez-2019 às 19:45
-- Versão do servidor: 10.4.6-MariaDB
-- versão do PHP: 7.3.8

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `hospitalveterinario`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `agendamentos`
--

CREATE TABLE `agendamentos` (
  `ID` int(11) NOT NULL,
  `IDAnimais` int(11) NOT NULL,
  `IDMedicos` int(11) NOT NULL,
  `IDMotivoAgendamento` int(11) NOT NULL,
  `DataAgendamento` date NOT NULL,
  `HoraAgendamento` time NOT NULL,
  `UsuarioCadastro` varchar(250) DEFAULT NULL,
  `DataCadastro` datetime DEFAULT NULL,
  `Ativo` bit(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `agendamentos`
--

INSERT INTO `agendamentos` (`ID`, `IDAnimais`, `IDMedicos`, `IDMotivoAgendamento`, `DataAgendamento`, `HoraAgendamento`, `UsuarioCadastro`, `DataCadastro`, `Ativo`) VALUES
(10, 28, 1, 1, '2019-12-11', '22:00:00', 'rrdoliveira', '2019-12-11 15:34:12', b'1');

-- --------------------------------------------------------

--
-- Estrutura da tabela `agendas`
--

CREATE TABLE `agendas` (
  `ID` int(11) NOT NULL,
  `IDMedicos` int(11) NOT NULL,
  `IDHorariosAgendas` int(11) NOT NULL,
  `Ativo` bit(1) DEFAULT NULL,
  `UsuarioCadastro` varchar(250) DEFAULT NULL,
  `DataCadastro` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `agendas`
--

INSERT INTO `agendas` (`ID`, `IDMedicos`, `IDHorariosAgendas`, `Ativo`, `UsuarioCadastro`, `DataCadastro`) VALUES
(1, 1, 1, b'1', 'rrdoliveira', '2019-12-06 20:58:08');

-- --------------------------------------------------------

--
-- Estrutura da tabela `animais`
--

CREATE TABLE `animais` (
  `ID` int(11) NOT NULL,
  `IDClientes` int(11) NOT NULL,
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

INSERT INTO `animais` (`ID`, `IDClientes`, `IDRacas`, `IDPortes`, `Nome`, `Pelagem`, `DataNascimento`, `Peso`, `Sexo`, `Castrado`, `Obito`, `DataCadastro`, `UsuarioCadastro`, `Ativo`, `Foto`) VALUES
(27, 8, 9, 1, 'Pingo', 'Preto', '2015-10-01', 5.00, b'1', b'1', b'0', '2019-12-11 15:29:42', 'rrdoliveira', b'1', NULL),
(28, 8, 9, 1, 'Juju', 'Caramelo', '2016-02-01', 2.00, b'1', b'1', b'0', '2019-12-11 15:30:21', 'rrdoliveira', b'1', NULL),
(29, 9, 12, 3, 'Boneca', 'Branco', '2017-06-01', 180.00, b'1', b'1', b'0', '2019-12-11 15:31:36', 'rrdoliveira', b'1', NULL),
(30, 10, 6, 2, 'Garfield', 'Caramelo', '2018-08-10', 10.00, b'1', b'1', b'0', '2019-12-11 15:32:52', 'rrdoliveira', b'1', NULL);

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
(25, 27, 1, 1, NULL, 1, '2019-12-11 15:34:49', NULL, b'1'),
(26, 29, 3, 1, NULL, 2, '2019-12-11 15:35:20', NULL, b'1');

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
(8, 'Gabriela Priscila Emanuelly Gomes', '1981-06-22', '(15) 98529-8757', '', '', '104.475.864-32', '42.270.738-7', '18103-645', 'Rua Esperia Vial Rosa', 'Jardim Amalia', '2531', 'Sorocaba', 'SP', b'1', '2019-12-11 15:13:59', 'rrdoliveira'),
(9, 'Lorenzo Luiz Iago Barros', '1958-04-03', '(98) 99124-7897', '', '', '696.995.742-08', '43.161.031-9', '65900-480', 'Rua Y', 'Centro', '8742', 'Imperatriz', 'MA', b'1', '2019-12-11 15:14:45', 'rrdoliveira'),
(10, 'Elias MÃ¡rio FÃ¡bio FogaÃ§a', '1943-06-22', '(85) 99975-9709', '', '', '490.647.435-76', '14.624.944-6', '60842-330', 'Rua Palmira', 'Messejana', '754', 'Fortaleza', 'CE', b'1', '2019-12-11 15:15:29', 'rrdoliveira'),
(11, 'Andrea Emilly Vanessa Rezende', '1979-06-15', '(85) 98216-8946', '', '', '365.962.059-91', '40.948.459-3', '60440-160', 'Avenida Carneiro de MendonÃ§a', 'DemÃ³crito Rocha', '27921', 'Fortaleza', 'CE', b'1', '2019-12-11 15:16:20', 'rrdoliveira'),
(12, 'LuÃ­s Pedro da Rocha', '1972-12-04', '(98) 98105-6222', '', '', '183.342.388-78', '12.682.085-5', '65026-420', 'Vila ConceiÃ§Ã£o', 'Apicum', '7413', 'SÃ£o LuÃ­s', 'MA', b'1', '2019-12-11 15:17:09', 'rrdoliveira');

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
(1, 'Felinos'),
(2, 'Caninos'),
(8, 'SuÃ­nos'),
(9, 'Bovinos'),
(10, 'Equinos');

-- --------------------------------------------------------

--
-- Estrutura da tabela `eutanasia`
--

CREATE TABLE `eutanasia` (
  `ID` int(11) NOT NULL,
  `IDAtendimentos` int(11) NOT NULL,
  `Ativo` bit(1) DEFAULT NULL,
  `Finalizado` bit(1) DEFAULT NULL,
  `UsuarioCadastro` varchar(250) NOT NULL,
  `DataDocumento` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Estrutura da tabela `exames`
--

CREATE TABLE `exames` (
  `ID` int(11) NOT NULL,
  `Nome` varchar(250) NOT NULL,
  `DataCadastro` datetime DEFAULT NULL,
  `UsuarioCadastro` varchar(250) NOT NULL,
  `Ativo` bit(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `exames`
--

INSERT INTO `exames` (`ID`, `Nome`, `DataCadastro`, `UsuarioCadastro`, `Ativo`) VALUES
(8, 'Urina', '2019-12-11 15:38:36', 'rrdoliveira', b'1'),
(9, 'Hemograma', '2019-12-11 15:38:41', 'rrdoliveira', b'1'),
(10, 'RX Cranio', '2019-12-11 15:38:49', 'rrdoliveira', b'1');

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
  `DiagnosticoPreOperatorio` text DEFAULT NULL,
  `TecnicaCirurgica` varchar(250) DEFAULT NULL,
  `DiagnosticoPosOperatorio` text DEFAULT NULL,
  `Ocorrencia` text DEFAULT NULL,
  `DescricaoCirurgica` text DEFAULT NULL,
  `UsuarioCadastro` varchar(250) NOT NULL,
  `DataDocumento` datetime NOT NULL,
  `UsuarioAlteracao` varchar(250) DEFAULT NULL,
  `DataAlteracao` datetime DEFAULT NULL,
  `Ativo` bit(1) DEFAULT NULL,
  `Finalizado` bit(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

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
  `QueixaAtual` text DEFAULT NULL,
  `OutrosSintomas` text DEFAULT NULL,
  `ManejoGeral` text DEFAULT NULL,
  `SaudePregressa` text DEFAULT NULL,
  `QueixasAdicionais` text DEFAULT NULL,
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
(28, 26, 'Vomitos constante', '37', '110', '20', '80', '30', '+', 'Vomitos com sinais de sangramento', 'NA', 'NA', 'NA', 'NA', 'Regular', 'Caquetico', 'Apatico', 'Rosadas', 'Alerta', 'Anormal', 'Nao', 'Anormal', 'Anormal', 'Anormal', 'Anormal', 'Anormal', 'Anormal', 'Anormal', 'Anormal', 'Anormal', 'Anormal', 'Anormal', 'Anormal', 'Anormal', b'1', '2019-12-11 15:36:46', 'rrdoliveira', NULL, NULL, b'1');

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

-- --------------------------------------------------------

--
-- Estrutura da tabela `fornecedores`
--

CREATE TABLE `fornecedores` (
  `id` int(11) NOT NULL,
  `tpfornecedor` int(11) NOT NULL,
  `nomefantasia` varchar(250) NOT NULL,
  `razaosocial` varchar(250) NOT NULL,
  `cpfcnpj` varchar(50) NOT NULL,
  `rgie` varchar(50) NOT NULL,
  `telefone` varchar(50) NOT NULL,
  `cep` varchar(50) DEFAULT NULL,
  `rua` varchar(250) DEFAULT NULL,
  `bairro` varchar(250) DEFAULT NULL,
  `numero` varchar(50) DEFAULT NULL,
  `cidade` varchar(250) DEFAULT NULL,
  `estado` varchar(50) DEFAULT NULL,
  `complemento` varchar(250) DEFAULT NULL,
  `email` varchar(250) DEFAULT NULL,
  `observacao` varchar(250) DEFAULT NULL,
  `usuariocadastro` varchar(250) DEFAULT NULL,
  `datacadastro` datetime DEFAULT NULL,
  `dataatualizacao` datetime DEFAULT NULL,
  `usuarioatualizacao` varchar(250) DEFAULT NULL,
  `ativo` bit(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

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
(2, 2, 1, '', 'Renan Rodrigues de Oliveira', '1996-08-26', '(17) 99743-8768', '(17) 3423-1541', 'renan_zip2@hotmail.com', '459.677.518-40', '49.943.626-X', '15504030', 'Rua Timbiras', 'SÃ£o Cosme', '220', 'Votuporanga', 'SP', '2019-01-07', b'1', '2019-06-16 16:37:32', 'jbrachine', NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `horariosagendas`
--

CREATE TABLE `horariosagendas` (
  `ID` int(11) NOT NULL,
  `SegundaFeira` bit(1) DEFAULT NULL,
  `TercaFeira` bit(1) DEFAULT NULL,
  `QuartaFeira` bit(1) DEFAULT NULL,
  `QuintaFeira` bit(1) DEFAULT NULL,
  `SextaFeira` bit(1) DEFAULT NULL,
  `Sabado` bit(1) DEFAULT NULL,
  `Domingo` bit(1) DEFAULT NULL,
  `HorarioInicio` time DEFAULT NULL,
  `HorarioTermino` time DEFAULT NULL,
  `TempoConsulta` time DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `horariosagendas`
--

INSERT INTO `horariosagendas` (`ID`, `SegundaFeira`, `TercaFeira`, `QuartaFeira`, `QuintaFeira`, `SextaFeira`, `Sabado`, `Domingo`, `HorarioInicio`, `HorarioTermino`, `TempoConsulta`) VALUES
(1, b'1', b'1', b'1', b'1', b'1', b'0', b'0', '08:00:00', '12:30:00', '00:15:00');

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
(7, 3, 0, 'Dipirona 50 ML', b'1'),
(8, 4, 0, 'Nimesulida 50 ML', b'1'),
(9, 3, 0, 'Dipirona 100ML', b'1'),
(10, 0, 8, 'Coleta de Urina', b'1'),
(11, 0, 9, 'Hemograma', b'1');

-- --------------------------------------------------------

--
-- Estrutura da tabela `itprescrito`
--

CREATE TABLE `itprescrito` (
  `ID` int(11) NOT NULL,
  `IDPrescricoes` int(11) NOT NULL,
  `IDItemPrescrito` int(11) NOT NULL,
  `DataCadastro` datetime DEFAULT NULL,
  `Suspenso` bit(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `itprescrito`
--

INSERT INTO `itprescrito` (`ID`, `IDPrescricoes`, `IDItemPrescrito`, `DataCadastro`, `Suspenso`) VALUES
(18, 22, 7, '2019-12-11 15:42:59', b'0'),
(19, 23, 11, '2019-12-11 15:43:16', b'0');

-- --------------------------------------------------------

--
-- Estrutura da tabela `laboratorios`
--

CREATE TABLE `laboratorios` (
  `id` int(11) NOT NULL,
  `nomefantasia` varchar(250) NOT NULL,
  `razaosocial` varchar(250) NOT NULL,
  `cnpj` varchar(50) NOT NULL,
  `ie` varchar(50) DEFAULT NULL,
  `telefone` varchar(50) NOT NULL,
  `cep` varchar(50) DEFAULT NULL,
  `rua` varchar(250) DEFAULT NULL,
  `bairro` varchar(250) DEFAULT NULL,
  `numero` varchar(50) DEFAULT NULL,
  `cidade` varchar(250) DEFAULT NULL,
  `estado` varchar(50) DEFAULT NULL,
  `complemento` varchar(250) DEFAULT NULL,
  `email` varchar(250) DEFAULT NULL,
  `observacao` varchar(250) DEFAULT NULL,
  `usuariocadastro` varchar(250) DEFAULT NULL,
  `datacadastro` datetime DEFAULT NULL,
  `dataatualizacao` datetime DEFAULT NULL,
  `usuarioatualizacao` varchar(250) DEFAULT NULL,
  `ativo` bit(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Estrutura da tabela `laudos`
--

CREATE TABLE `laudos` (
  `ID` int(11) NOT NULL,
  `IDPrescricoes` int(11) NOT NULL,
  `arquivo` varchar(250) NOT NULL,
  `DataCadastro` datetime DEFAULT NULL,
  `UsuarioCadastro` varchar(250) NOT NULL,
  `Ativo` bit(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `laudos`
--

INSERT INTO `laudos` (`ID`, `IDPrescricoes`, `arquivo`, `DataCadastro`, `UsuarioCadastro`, `Ativo`) VALUES
(6, 23, '31d8ca5f664cc62af35d56624f339fde.pdf', '2019-12-11 15:44:49', 'rrdoliveira', b'1');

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
(1, 'L01', b'0', b'1'),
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
  `Descricao` text DEFAULT NULL,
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
(3, 1, 1, 'DIPIRONA', '', 2.00, 3.00, '2019-12-11 15:39:08', 'RRDOLIVEIRA', b'1'),
(4, 1, 1, 'NIMESULIDA', '', 3.00, 4.00, '2019-12-11 15:39:30', 'RRDOLIVEIRA', b'1'),
(5, 1, 1, 'ANTIFUNGICO', '', 100.00, 110.00, '2019-12-11 15:40:22', 'RRDOLIVEIRA', b'1'),
(6, 1, 1, 'ANTIPULGAS', '', 80.00, 99.00, '2019-12-11 15:40:36', 'RRDOLIVEIRA', b'1');

-- --------------------------------------------------------

--
-- Estrutura da tabela `motivoagendamentos`
--

CREATE TABLE `motivoagendamentos` (
  `ID` int(11) NOT NULL,
  `Nome` varchar(250) NOT NULL,
  `Ativo` bit(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `motivoagendamentos`
--

INSERT INTO `motivoagendamentos` (`ID`, `Nome`, `Ativo`) VALUES
(1, 'Retorno', b'1');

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
  `Nome` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `permissoes`
--

INSERT INTO `permissoes` (`ID`, `Nome`) VALUES
(1, 'Administrador'),
(2, 'Usuário');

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
(1, 'Pequeno'),
(2, 'Medio'),
(3, 'Grande');

-- --------------------------------------------------------

--
-- Estrutura da tabela `prescricoes`
--

CREATE TABLE `prescricoes` (
  `ID` int(11) NOT NULL,
  `IDAtendimentos` int(11) NOT NULL,
  `DataDocumento` datetime NOT NULL,
  `UsuarioCadastro` varchar(250) NOT NULL,
  `Ativo` bit(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `prescricoes`
--

INSERT INTO `prescricoes` (`ID`, `IDAtendimentos`, `DataDocumento`, `UsuarioCadastro`, `Ativo`) VALUES
(22, 26, '2019-12-11 15:42:59', 'rrdoliveira', b'1'),
(23, 26, '2019-12-11 15:43:16', 'rrdoliveira', b'1');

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
(2, 2, 'Shih Tzu'),
(3, 1, 'Gato-de-Bengala'),
(4, 1, 'LeÃ£o'),
(5, 1, 'OnÃ§a'),
(6, 1, 'Siames'),
(7, 1, 'Azul Russo'),
(8, 1, 'Angora'),
(9, 2, 'Pug'),
(10, 1, 'Poodle'),
(11, 2, 'Maltes'),
(12, 10, 'Quarto de Milha'),
(13, 10, 'Frisio'),
(14, 9, 'Angus'),
(15, 9, 'Chianina');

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
(42, 26, 'Aplicar dipirona a cada 2 horas', b'1', b'1', 'rrdoliveira', '2019-12-11 15:37:08');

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
  `agendamentos` bit(1) NOT NULL,
  `atendimentos` bit(1) NOT NULL,
  `listaatendimentos` bit(1) NOT NULL,
  `relatoriosatendimento` bit(1) NOT NULL,
  `cadastroclientes` bit(1) NOT NULL,
  `cadastroanimais` bit(1) NOT NULL,
  `cadastrotabelas` bit(1) NOT NULL,
  `relatorioscadastro` bit(1) NOT NULL,
  `Ativo` bit(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `tipofuncionarios`
--

INSERT INTO `tipofuncionarios` (`ID`, `Nome`, `agendamentos`, `atendimentos`, `listaatendimentos`, `relatoriosatendimento`, `cadastroclientes`, `cadastroanimais`, `cadastrotabelas`, `relatorioscadastro`, `Ativo`) VALUES
(1, 'MÃ©dico VeterinÃ¡rio', b'0', b'0', b'0', b'0', b'0', b'0', b'0', b'0', b'1'),
(2, 'Administrador', b'1', b'1', b'1', b'1', b'1', b'1', b'1', b'1', b'1'),
(13, 'Aluno', b'0', b'0', b'0', b'0', b'0', b'0', b'0', b'0', b'1'),
(17, 'Recepcionista', b'1', b'1', b'0', b'1', b'1', b'1', b'1', b'1', b'1');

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
  `IDFuncionario` int(11) NOT NULL,
  `IDPermissao` int(11) DEFAULT NULL,
  `Usuario` varchar(250) NOT NULL,
  `Nome` varchar(250) NOT NULL,
  `DataNascimento` date DEFAULT NULL,
  `Descricao` text DEFAULT NULL,
  `CPF` varchar(20) DEFAULT NULL,
  `Email` varchar(250) DEFAULT NULL,
  `DataCadastro` datetime NOT NULL,
  `Senha` varchar(250) NOT NULL,
  `AlterarSenha` bit(1) NOT NULL,
  `UsuarioCadastro` varchar(250) NOT NULL,
  `Ativo` bit(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `usuarios`
--

INSERT INTO `usuarios` (`ID`, `IDFuncionario`, `IDPermissao`, `Usuario`, `Nome`, `DataNascimento`, `Descricao`, `CPF`, `Email`, `DataCadastro`, `Senha`, `AlterarSenha`, `UsuarioCadastro`, `Ativo`) VALUES
(7, 1, 1, 'jbrachine', 'Jhenifer Naiara Brachine da Silva', '1999-02-12', 'Aluna - Medicina Veterinaria', '342.595.368-00', 'jheniferbrachine@gmail.com', '2019-06-16 16:14:58', '202cb962ac59075b964b07152d234b70', b'0', '', b'1'),
(8, 2, 1, 'rrdoliveira', 'Renan Rodrigues de Oliveira', '1996-08-26', 'Administrador do Sistema', '459.677.518-40', 'renan_zip2@hotmail.com', '2019-06-16 16:38:44', '202cb962ac59075b964b07152d234b70', b'0', '', b'1');

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `agendamentos`
--
ALTER TABLE `agendamentos`
  ADD PRIMARY KEY (`ID`);

--
-- Índices para tabela `agendas`
--
ALTER TABLE `agendas`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `IDMedicos` (`IDMedicos`),
  ADD KEY `IDHorariosAgendas` (`IDHorariosAgendas`);

--
-- Índices para tabela `animais`
--
ALTER TABLE `animais`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `IDClientes` (`IDClientes`),
  ADD KEY `IDPortes` (`IDPortes`);

--
-- Índices para tabela `atendimentos`
--
ALTER TABLE `atendimentos`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `IDAnimal` (`IDAnimal`),
  ADD KEY `IDMedico` (`IDMedico`),
  ADD KEY `IDTipoAtendimento` (`IDTipoAtendimento`),
  ADD KEY `IDMotivoAlta` (`IDMotivoAlta`);

--
-- Índices para tabela `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`ID`);

--
-- Índices para tabela `especies`
--
ALTER TABLE `especies`
  ADD PRIMARY KEY (`ID`);

--
-- Índices para tabela `eutanasia`
--
ALTER TABLE `eutanasia`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `IDAtendimentos` (`IDAtendimentos`);

--
-- Índices para tabela `exames`
--
ALTER TABLE `exames`
  ADD PRIMARY KEY (`ID`);

--
-- Índices para tabela `fichacirurgica`
--
ALTER TABLE `fichacirurgica`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `IDAtendimentos` (`IDAtendimentos`);

--
-- Índices para tabela `fichaclinica`
--
ALTER TABLE `fichaclinica`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `IDAtendimentos` (`IDAtendimentos`);

--
-- Índices para tabela `fichainternacao`
--
ALTER TABLE `fichainternacao`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `IDAtendimentos` (`IDAtendimentos`);

--
-- Índices para tabela `fornecedores`
--
ALTER TABLE `fornecedores`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `funcionarios`
--
ALTER TABLE `funcionarios`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `IDTipoFuncionarios` (`IDTipoFuncionarios`);

--
-- Índices para tabela `horariosagendas`
--
ALTER TABLE `horariosagendas`
  ADD PRIMARY KEY (`ID`);

--
-- Índices para tabela `itensprescricao`
--
ALTER TABLE `itensprescricao`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `itensprescricao_ibfk_1` (`IDMedicamentos`),
  ADD KEY `itensprescricao_ibfk_2` (`IDExames`);

--
-- Índices para tabela `itprescrito`
--
ALTER TABLE `itprescrito`
  ADD PRIMARY KEY (`ID`);

--
-- Índices para tabela `laboratorios`
--
ALTER TABLE `laboratorios`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `laudos`
--
ALTER TABLE `laudos`
  ADD PRIMARY KEY (`ID`);

--
-- Índices para tabela `leitos`
--
ALTER TABLE `leitos`
  ADD PRIMARY KEY (`ID`);

--
-- Índices para tabela `medicamentos`
--
ALTER TABLE `medicamentos`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `IDTipoUso` (`IDTipoUso`),
  ADD KEY `IDUnidades` (`IDUnidades`);

--
-- Índices para tabela `motivoagendamentos`
--
ALTER TABLE `motivoagendamentos`
  ADD PRIMARY KEY (`ID`);

--
-- Índices para tabela `motivoaltas`
--
ALTER TABLE `motivoaltas`
  ADD PRIMARY KEY (`ID`);

--
-- Índices para tabela `permissoes`
--
ALTER TABLE `permissoes`
  ADD PRIMARY KEY (`ID`);

--
-- Índices para tabela `portes`
--
ALTER TABLE `portes`
  ADD PRIMARY KEY (`ID`);

--
-- Índices para tabela `prescricoes`
--
ALTER TABLE `prescricoes`
  ADD PRIMARY KEY (`ID`);

--
-- Índices para tabela `racas`
--
ALTER TABLE `racas`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `IDEspecies` (`IDEspecies`);

--
-- Índices para tabela `receituarios`
--
ALTER TABLE `receituarios`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `IDAtendimentos` (`IDAtendimentos`);

--
-- Índices para tabela `tipoatendimento`
--
ALTER TABLE `tipoatendimento`
  ADD PRIMARY KEY (`ID`);

--
-- Índices para tabela `tipofuncionarios`
--
ALTER TABLE `tipofuncionarios`
  ADD PRIMARY KEY (`ID`);

--
-- Índices para tabela `tipouso`
--
ALTER TABLE `tipouso`
  ADD PRIMARY KEY (`ID`);

--
-- Índices para tabela `unidades`
--
ALTER TABLE `unidades`
  ADD PRIMARY KEY (`ID`);

--
-- Índices para tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `IDFuncionario` (`IDFuncionario`),
  ADD KEY `IDPermissao` (`IDPermissao`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `agendamentos`
--
ALTER TABLE `agendamentos`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de tabela `agendas`
--
ALTER TABLE `agendas`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `animais`
--
ALTER TABLE `animais`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT de tabela `atendimentos`
--
ALTER TABLE `atendimentos`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT de tabela `clientes`
--
ALTER TABLE `clientes`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de tabela `especies`
--
ALTER TABLE `especies`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de tabela `eutanasia`
--
ALTER TABLE `eutanasia`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `exames`
--
ALTER TABLE `exames`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de tabela `fichacirurgica`
--
ALTER TABLE `fichacirurgica`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `fichaclinica`
--
ALTER TABLE `fichaclinica`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT de tabela `fichainternacao`
--
ALTER TABLE `fichainternacao`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de tabela `funcionarios`
--
ALTER TABLE `funcionarios`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `horariosagendas`
--
ALTER TABLE `horariosagendas`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `itensprescricao`
--
ALTER TABLE `itensprescricao`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de tabela `itprescrito`
--
ALTER TABLE `itprescrito`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT de tabela `laboratorios`
--
ALTER TABLE `laboratorios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `laudos`
--
ALTER TABLE `laudos`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `leitos`
--
ALTER TABLE `leitos`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de tabela `medicamentos`
--
ALTER TABLE `medicamentos`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `motivoagendamentos`
--
ALTER TABLE `motivoagendamentos`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `motivoaltas`
--
ALTER TABLE `motivoaltas`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `permissoes`
--
ALTER TABLE `permissoes`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `portes`
--
ALTER TABLE `portes`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `prescricoes`
--
ALTER TABLE `prescricoes`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT de tabela `racas`
--
ALTER TABLE `racas`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de tabela `receituarios`
--
ALTER TABLE `receituarios`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT de tabela `tipoatendimento`
--
ALTER TABLE `tipoatendimento`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `tipofuncionarios`
--
ALTER TABLE `tipofuncionarios`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT de tabela `tipouso`
--
ALTER TABLE `tipouso`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `unidades`
--
ALTER TABLE `unidades`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `agendas`
--
ALTER TABLE `agendas`
  ADD CONSTRAINT `agendas_ibfk_1` FOREIGN KEY (`IDMedicos`) REFERENCES `funcionarios` (`ID`),
  ADD CONSTRAINT `agendas_ibfk_2` FOREIGN KEY (`IDHorariosAgendas`) REFERENCES `horariosagendas` (`ID`);

--
-- Limitadores para a tabela `animais`
--
ALTER TABLE `animais`
  ADD CONSTRAINT `animais_ibfk_1` FOREIGN KEY (`IDClientes`) REFERENCES `clientes` (`ID`),
  ADD CONSTRAINT `animais_ibfk_3` FOREIGN KEY (`IDPortes`) REFERENCES `portes` (`ID`);

--
-- Limitadores para a tabela `atendimentos`
--
ALTER TABLE `atendimentos`
  ADD CONSTRAINT `atendimentos_ibfk_1` FOREIGN KEY (`IDAnimal`) REFERENCES `animais` (`ID`),
  ADD CONSTRAINT `atendimentos_ibfk_2` FOREIGN KEY (`IDMedico`) REFERENCES `funcionarios` (`ID`),
  ADD CONSTRAINT `atendimentos_ibfk_3` FOREIGN KEY (`IDTipoAtendimento`) REFERENCES `tipoatendimento` (`ID`),
  ADD CONSTRAINT `atendimentos_ibfk_4` FOREIGN KEY (`IDMotivoAlta`) REFERENCES `motivoaltas` (`ID`);

--
-- Limitadores para a tabela `eutanasia`
--
ALTER TABLE `eutanasia`
  ADD CONSTRAINT `eutanasia_ibfk_1` FOREIGN KEY (`IDAtendimentos`) REFERENCES `atendimentos` (`ID`);

--
-- Limitadores para a tabela `fichacirurgica`
--
ALTER TABLE `fichacirurgica`
  ADD CONSTRAINT `fichacirurgica_ibfk_1` FOREIGN KEY (`IDAtendimentos`) REFERENCES `atendimentos` (`ID`);

--
-- Limitadores para a tabela `fichaclinica`
--
ALTER TABLE `fichaclinica`
  ADD CONSTRAINT `fichaclinica_ibfk_1` FOREIGN KEY (`IDAtendimentos`) REFERENCES `atendimentos` (`ID`);

--
-- Limitadores para a tabela `fichainternacao`
--
ALTER TABLE `fichainternacao`
  ADD CONSTRAINT `fichainternacao_ibfk_1` FOREIGN KEY (`IDAtendimentos`) REFERENCES `atendimentos` (`ID`);

--
-- Limitadores para a tabela `funcionarios`
--
ALTER TABLE `funcionarios`
  ADD CONSTRAINT `funcionarios_ibfk_1` FOREIGN KEY (`IDTipoFuncionarios`) REFERENCES `tipofuncionarios` (`ID`);

--
-- Limitadores para a tabela `medicamentos`
--
ALTER TABLE `medicamentos`
  ADD CONSTRAINT `medicamentos_ibfk_1` FOREIGN KEY (`IDTipoUso`) REFERENCES `tipouso` (`ID`),
  ADD CONSTRAINT `medicamentos_ibfk_2` FOREIGN KEY (`IDUnidades`) REFERENCES `unidades` (`ID`);

--
-- Limitadores para a tabela `racas`
--
ALTER TABLE `racas`
  ADD CONSTRAINT `racas_ibfk_1` FOREIGN KEY (`IDEspecies`) REFERENCES `especies` (`ID`);

--
-- Limitadores para a tabela `receituarios`
--
ALTER TABLE `receituarios`
  ADD CONSTRAINT `receituarios_ibfk_1` FOREIGN KEY (`IDAtendimentos`) REFERENCES `atendimentos` (`ID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
