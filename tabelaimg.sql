SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
-- SET time_zone = "+00:00";

SET NAMES utf8;

--
-- Base de Dados: `banco`
--
create database banco;
use banco;
-- --------------------------------------------------------

--
-- Estrutura da tabela `tabelaimg`
--

CREATE TABLE IF NOT EXISTS tabelaimg (
  Id int NOT NULL AUTO_INCREMENT PRIMARY KEY,
  Modelo varchar(50),
  Marca varchar(30),
  Motor varchar(20),
  DataCad datetime NOT NULL,
  Imagem varchar(30)
) DEFAULT CHARSET=utf8 AUTO_INCREMENT=6;

--
-- Extraindo dados da tabela `tabelaimg`
--

INSERT INTO tabelaimg (Modelo, Marca, Motor, DataCad, Imagem) VALUES
('CB 600F Hornet', 'Honda', '600cc 4cil', '2024-01-15 10:30:00', 'hornet.jpg'),
('MT-07', 'Yamaha', '689cc 2cil', '2024-02-20 14:45:00', 'mt07.jpg'),
('Duke 390', 'KTM', '373cc Mono', '2024-03-10 09:00:00', 'duke390.jpg'),
('Ninja 400', 'Kawasaki', '399cc 2cil', '2024-04-05 16:20:00', 'ninja400.pngg'),
('V-Strom 650', 'Suzuki', '645cc 2cil', '2024-05-18 11:55:00', 'vstrom650.png');
