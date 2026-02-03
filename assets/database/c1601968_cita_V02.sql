-- phpMyAdmin SQL Dump
-- version 4.9.11
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Feb 02, 2026 at 05:43 PM
-- Server version: 5.7.44-log
-- PHP Version: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `c1601968_cita`
--

-- --------------------------------------------------------

--
-- Table structure for table `citas`
--

CREATE TABLE `citas` (
  `id_cita` int(11) NOT NULL,
  `tipo_cita` enum('cliente','evento') DEFAULT 'cliente',
  `id_cliente` int(11) DEFAULT NULL,
  `nombre_evento` varchar(200) DEFAULT NULL,
  `ubicacion_evento` varchar(300) DEFAULT NULL,
  `id_vendedor` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `hora` time NOT NULL,
  `observaciones` text,
  `latitud` decimal(10,8) DEFAULT NULL COMMENT 'Latitud de la ubicación cuando se marcó como realizada',
  `longitud` decimal(11,8) DEFAULT NULL COMMENT 'Longitud de la ubicación cuando se marcó como realizada',
  `evidencia_foto` varchar(500) DEFAULT NULL,
  `evidencia_public_id` varchar(255) DEFAULT NULL,
  `fecha_realizada` datetime DEFAULT NULL COMMENT 'Fecha y hora en que se marcó como realizada',
  `estado_visita` enum('pendiente','realizada','cancelada') DEFAULT 'pendiente',
  `creada_por` int(11) DEFAULT NULL,
  `fecha_creacion` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `citas`
--

INSERT INTO `citas` (`id_cita`, `tipo_cita`, `id_cliente`, `nombre_evento`, `ubicacion_evento`, `id_vendedor`, `fecha`, `hora`, `observaciones`, `latitud`, `longitud`, `evidencia_foto`, `evidencia_public_id`, `fecha_realizada`, `estado_visita`, `creada_por`, `fecha_creacion`) VALUES
(23, 'cliente', 453, NULL, NULL, 16, '2026-02-14', '06:25:00', 'Prueba Evento', NULL, NULL, NULL, NULL, NULL, 'pendiente', 1, '2026-02-02 17:25:34'),
(24, 'cliente', 457, NULL, NULL, 16, '2026-02-07', '17:31:00', 'asd', '7.91967177', '-72.45352412', NULL, NULL, '2026-02-02 17:35:51', 'realizada', 1, '2026-02-02 17:29:04');

-- --------------------------------------------------------

--
-- Table structure for table `clientes`
--

CREATE TABLE `clientes` (
  `id_cliente` int(11) NOT NULL,
  `nombre_cliente` varchar(100) NOT NULL,
  `id_zona` int(11) DEFAULT NULL,
  `direccion` varchar(150) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `observaciones` text
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `clientes`
--

INSERT INTO `clientes` (`id_cliente`, `nombre_cliente`, `id_zona`, `direccion`, `telefono`, `observaciones`) VALUES
(292, 'AGRICOLA LLANOGRANDE S.A.S', 1, 'Chitaga, Norte de santander', NULL, 'ZONA 1'),
(293, 'AGROANIMAL AGROPECUARIA VETERINARIA S.A.S', 1, 'Cucuta, Norte de santander', NULL, 'ZONA 1'),
(294, 'AGROMAQUINARIA LOS ANDES S.A.S', 1, 'Cucuta, Norte de santander', NULL, 'ZONA 1'),
(295, 'AGRONORTE CHITAGA S.A.S', 1, 'Chitaga, Norte de santander', NULL, 'ZONA 1'),
(296, 'AGROPECUARIA LOS MORA S.A.S', 1, 'Pamplona, Norte de santander', NULL, 'ZONA 1'),
(297, 'AGROPECUARIA MUNDO AGRICOLA CHITAGÁ S.A.S', 1, 'Chitaga, Norte de santander', NULL, 'ZONA 1'),
(298, 'ALVARADO SERRANO & CIA S.C.A ALSER DISTRIBUCIONES', 1, 'Cucuta, Norte de santander', NULL, 'ZONA 1'),
(299, 'ALVARO SIERRA JAIMES', 1, 'Pamplona, Norte de santander', NULL, 'ZONA 1'),
(300, 'ANGEL GABRIEL LIZCANO', 1, 'los patios, Norte de santander', NULL, 'ZONA 1'),
(301, 'BONANZA 2000 AGROPECUARIA LTDA', 1, 'Cucuta, Norte de santander', NULL, 'ZONA 1'),
(302, 'CAMPO VERDE SAS', 1, 'Motiscua, Norte de santander', NULL, 'ZONA 1'),
(303, 'CASAGRI S.A.S', 1, 'Cucuta, Norte de santander', NULL, 'ZONA 1'),
(304, 'CIRO ANTONIO CHONA VERA', 1, 'Pamplona, Norte de santander', NULL, 'ZONA 1'),
(305, 'DUMAR FABIAN RODRIGUEZ', 1, 'Pamplona, Norte de santander', NULL, 'ZONA 1'),
(306, 'GUILLERMO ALEXANDER PABON DIAZ', 1, 'Cucuta, Norte de santander', NULL, 'ZONA 1'),
(307, 'ITALO ENRIQUE DADAMO RONDON', 1, 'Arauca, Santander', NULL, 'ZONA 1'),
(308, 'LA HUERTA DISTRIBUCIONES SAS', 1, 'Silos, Norte de santander', NULL, 'ZONA 1'),
(309, 'LA SEPTIMA DISTRIBUCIONES AGROPECUARIAS S.A.S', 1, 'Pamplona, Norte de santander', NULL, 'ZONA 1'),
(310, 'LUZ ALBA PORTILLA SUAREZ', 1, 'Silos, Norte de santander', NULL, 'ZONA 1'),
(311, 'NUBIA ANDREA VILLAMIZAR VILLAMIZAR', 1, 'silos, Norte de santander', NULL, 'ZONA 1'),
(312, 'VICTOR JULIO QUINTERO GOMEZ', 1, 'Cucuta, Norte de santander', NULL, 'ZONA 1'),
(313, 'VILLARROZ S.A', 1, 'Cucuta, Norte de santander', NULL, 'ZONA 1'),
(314, 'AGROPECUARIA LATORRE', 1, 'Pamplona, Norte de santander', NULL, 'ZONA 1'),
(315, 'ANGIE PAOLA ACUÑA HERNANDEZ', 1, 'Pamplona, Norte de santander', NULL, 'ZONA 1'),
(316, 'AGROINVERSIONES EL JORNALERO', 2, 'Malaga GR, Santander', NULL, 'ZONA 2'),
(317, 'AGROVETERINARIA EL SANTUARIO NIÑO PICO S.A.S', 2, 'Paramo, Santander', NULL, 'ZONA 2'),
(318, 'ALEXANDER CASTRO RIBERO', 2, 'Curiti, Santander', NULL, 'ZONA 2'),
(319, 'ALMACEN VITACAMPO S.A.S', 2, 'Paramo, Santander', NULL, 'ZONA 2'),
(320, 'ALVARO GOMEZ VILLAMIZAR', 2, 'Sangil, Santander', NULL, 'ZONA 2'),
(321, 'AMPARO TARAZONA', 2, 'Playon, Santander', NULL, 'ZONA 2'),
(322, 'ANGEL MARIA SALINAS CALDERON', 2, 'Cerrito GR, Santander', NULL, 'ZONA 2'),
(323, 'ANTONIO MARIA JAIMES BERMUDEZ', 2, 'Guaca GR, Santander', NULL, 'ZONA 2'),
(324, 'BELKY SULAY CHIVATA ORTIZ', 2, 'Malaga GR, Santander', NULL, 'ZONA 2'),
(325, 'CENTRAL AGROPECUARIA TODO CAMPO S.A.S', 2, 'Malaga GR, Santander', NULL, 'ZONA 2'),
(326, 'CLAUDIA LUCIA SARMIENTO ESTUPIÑAN', 2, 'Socorro, Santander', NULL, 'ZONA 2'),
(327, 'CLAUDIA LUCIA SARMIENTO ESTUPIÑAN (BARBOSA)', 2, 'Barbosa, Santander', NULL, 'ZONA 2'),
(328, 'CLAUDIA LUCIA SARMIENTO ESTUPIÑAN (SOCORRO)', 2, 'Socorro, Santander', NULL, 'ZONA 2'),
(329, 'DORIS ELENA PINZON LOPEZ', 2, 'Enciso GR, Santander', NULL, 'ZONA 2'),
(330, 'EDITH YOLANDA BERMUDEZ JAIMES', 2, 'Guaca GR, Santander', NULL, 'ZONA 2'),
(331, 'EDWARD ALFONSO RIBERO RANGEL', 2, 'Socorro, Santander', NULL, 'ZONA 2'),
(332, 'EIMAR ESTUPIÑAN ORDUZ', 2, 'Malaga GR, Santander', NULL, 'ZONA 2'),
(333, 'ELSA MARIA HERNANDEZ ZIPA', 2, 'Sangil, Santander', NULL, 'ZONA 2'),
(334, 'ESTHER DAYANNA CARDENAS VEGA', 2, 'Coromoro, Santander', NULL, 'ZONA 2'),
(335, 'FABIO ALBERTO RINCON QUINTERO', 2, 'Capitanejo GR, Santander', NULL, 'ZONA 2'),
(336, 'FLOR  ANGELA MOGOLLON LEON', 2, 'Capitanejo GR, Santander', NULL, 'ZONA 2'),
(337, 'FRANKY RENE ANTOLINEZ PEÑA', 2, 'Cerrito GR, Santander', NULL, 'ZONA 2'),
(338, 'GENY RINCON HERNANDEZ', 2, 'San andres GR, Santander', NULL, 'ZONA 2'),
(339, 'GERARDO BALLESTEROS MACIAS', 2, 'Villanueva, Santander', NULL, 'ZONA 2'),
(340, 'GILBERTO PEREZ JAIMES', 2, 'Capitanejo GR, Santander', NULL, 'ZONA 2'),
(341, 'HECTOR MANUEL MANRIQUE VELANDIA', 2, 'Capitanejo GR, Santander', NULL, 'ZONA 2'),
(342, 'HENRY QUINTERO GALVIS (OIBA)', 2, 'Oiba, Santander', NULL, 'ZONA 2'),
(343, 'HENRY QUINTERO GALVIS (SOCORRO)', 2, 'Socorro, Santander', NULL, 'ZONA 2'),
(344, 'HILDA PEREZ CACERES', 2, 'Socorro, Santander', NULL, 'ZONA 2'),
(345, 'IVAN ALONSO DELGADO SEPULVEDA', 2, 'Guaca GR, Santander', NULL, 'ZONA 2'),
(346, 'JAIME JIMENEZ RUEDA', 2, 'Villanueva, Santander', NULL, 'ZONA 2'),
(347, 'JAIME ROMERO RIOS', 2, 'Mogotes, Santander', NULL, 'ZONA 2'),
(348, 'JAIRO ANDRES PARDO ROJAS', 2, 'Socorro, Santander', NULL, 'ZONA 2'),
(349, 'JHOAN ANDRES SANCHEZ PADILLA', 2, 'Paramo, Santander', NULL, 'ZONA 2'),
(350, 'JOSE ASCENCION MONSALVE BERMUDEZ', 2, 'Guaca GR, Santander', NULL, 'ZONA 2'),
(351, 'JOSE LUIS BARAJAS MERCHAN', 2, 'Concepción GR, Santander', NULL, 'ZONA 2'),
(352, 'JULIO VICENTE DELGADO PARDO', 2, 'Florian, Santander', NULL, 'ZONA 2'),
(353, 'LEIDY PAOLA ORTIZ LEON', 2, 'Socorro, Santander', NULL, 'ZONA 2'),
(354, 'LEIDY YORLEY CARDENAS ALMEIDA', 2, 'Malaga GR, Santander', NULL, 'ZONA 2'),
(355, 'LIA CLAVEL RAMIREZ BECERRA', 2, 'San andres GR, Santander', NULL, 'ZONA 2'),
(356, 'LUIS DELFIN MARTINEZ CARRILLO', 2, 'Capitanejo GR, Santander', NULL, 'ZONA 2'),
(357, 'LUZ STELLA PELAYO GIL', 2, 'Oiba, Santander', NULL, 'ZONA 2'),
(358, 'MARGARITA DUARTE BONILLA', 2, 'Enciso GR, Santander', NULL, 'ZONA 2'),
(359, 'MARIA EDELMIRA PORRAS SANTAMARIA', 2, 'Socorro, Santander', NULL, 'ZONA 2'),
(360, 'MARINA ACOSTA AMAYA', 2, 'Villanueva, Santander', NULL, 'ZONA 2'),
(361, 'MARIO SANTIESTEBAN MARTINEZ', 2, 'Concepción GR, Santander', NULL, 'ZONA 2'),
(362, 'MAURICIO  GOMEZ MORA', 2, 'Bucaramanga, Santander', NULL, 'ZONA 2'),
(363, 'MERVIN RAUL PARRA CARREÑO', 2, 'Guapota, Santander', NULL, 'ZONA 2'),
(364, 'MIRIAN SILVA RAVELO', 2, 'Malaga GR, Santander', NULL, 'ZONA 2'),
(365, 'NESTOR JAVIER SANCHEZ SANTOS', 2, 'Paramo, Santander', NULL, 'ZONA 2'),
(366, 'OSCAR VALDIVIESO  VERGARA', 2, 'Valle De San Jose, Santander', NULL, 'ZONA 2'),
(367, 'PEDRO ARAQUE MUÑOZ', 2, 'Gambita, Santander', NULL, 'ZONA 2'),
(368, 'PEDRO JESUS RODRIGUEZ', 2, 'Guaca GR, Santander', NULL, 'ZONA 2'),
(369, 'PRIMAGRO. S.A.S', 2, 'Sangil, Santander', NULL, 'ZONA 2'),
(370, 'PRIMAGRO. S.A.S (SAN GIL)', 2, 'Sangil, Santander', NULL, 'ZONA 2'),
(371, 'PRIMAGRO. S.A.S (SANTA ROSA)', 2, 'Santa Rosa, Santander', NULL, 'ZONA 2'),
(372, 'RICARDO CHIVATA CALDERON', 2, 'Cerrito GR, Santander', NULL, 'ZONA 2'),
(373, 'ROSA MAGALY VILLAMIZAR', 2, 'Cerrito GR, Santander', NULL, 'ZONA 2'),
(374, 'RUBEN DARIO REYES ARDILA', 2, 'Charala, Santander', NULL, 'ZONA 2'),
(375, 'TEODORO PEREZ', 2, 'Paramo, Santander', NULL, 'ZONA 2'),
(376, 'UNISANTANDER S.A.S (HATO 3)', 2, 'Sangil, Santander', NULL, 'ZONA 2'),
(377, 'UNISANTANDER S.A.S (Oiba)', 2, 'Oiba, Santander', NULL, 'ZONA 2'),
(378, 'UNISANTANDER S.A.S (Sangil)', 2, 'Sangil, Santander', NULL, 'ZONA 2'),
(379, 'UNISANTANDER S.A.S (SARAVENA)', 2, 'Saravena, Arauca', NULL, 'ZONA 2'),
(380, 'UNISANTANDER S.A.S (Socorro)', 2, 'Socorro, Santander', NULL, 'ZONA 2'),
(381, 'VICTORIA FERNANDA DIAZ RINCON', 2, 'Capitanejo GR, Santander', NULL, 'ZONA 2'),
(382, 'WILLMAR FABIAN PEREZ LADINO', 2, 'Malaga GR, Santander', NULL, 'ZONA 2'),
(383, 'YORGUIN SOLANO MATAJIRA', 2, 'Guaca GR, Santander', NULL, 'ZONA 2'),
(384, 'LUIS ESTEBAN CACERES LANDAZABAL', 2, 'Curiti, Santander', NULL, 'ZONA 2'),
(385, 'ANYI PAOLA MORENO FORERO', 2, 'Sangil, Santander', NULL, 'ZONA 2'),
(386, 'OSCAR VALDIVIESO VERGARA', 2, 'Valle De San Jose, Santander', NULL, 'ZONA 2'),
(387, 'ADONAIS PEREZ PRADO', 3, 'Ocaña, Norte de santander', NULL, 'ZONA 3'),
(388, 'AIDE MARIA SANCHEZ BALLESTEROS', 3, 'Ocaña, Norte de santander', NULL, 'ZONA 3'),
(389, 'ALMACEN AGRICOLA AMIAGRO SAS', 3, 'Abrego, Norte de santander', NULL, 'ZONA 3'),
(390, 'ALONSO CASTILLO  CARDENAS', 3, 'Ocaña, Norte de santander', NULL, 'ZONA 3'),
(391, 'ALVARO AVENDAÑO MORA', 3, 'Ocaña, Norte de santander', NULL, 'ZONA 3'),
(392, 'ALVARO TRIGOS PALACIO', 3, 'Ocaña, Norte de santander', NULL, 'ZONA 3'),
(393, 'ARMANDO PAREDES QUINTERO', 3, 'Ocaña, Norte de santander', NULL, 'ZONA 3'),
(394, 'CRISTIAN MIGUEL VERJEL IBAÑEZ', 3, 'Ocaña, Norte de santander', NULL, 'ZONA 3'),
(395, 'DANUIL GOMEZ PEREZ', 3, 'Abrego, Norte de santander', NULL, 'ZONA 3'),
(396, 'DEYANIRA SUAREZ', 3, 'Ocaña, Norte de santander', NULL, 'ZONA 3'),
(397, 'DIEGO  ARMANDO MORA  CONTRERAS', 3, 'Ocaña, Norte de santander', NULL, 'ZONA 3'),
(398, 'DIOMAR PEÑARANDA  VERGEL', 3, 'Abrego, Norte de santander', NULL, 'ZONA 3'),
(399, 'ELY ROPERO JIMENEZ', 3, 'Abrego, Norte de santander', NULL, 'ZONA 3'),
(400, 'EVERYN  MELISSA PEREZ SANJUAN', 3, 'Ocaña, Norte de santander', NULL, 'ZONA 3'),
(401, 'FARUK ELADIO ROCHELS VARGAS', 3, 'Ocaña, Norte de santander', NULL, 'ZONA 3'),
(402, 'FEDERACION RED DE PRODUCTORES DEL CATATUMBO Y PROVINCIA DE OCAÑA Y SUR DEL CESAR', 3, 'Ocaña, Norte de santander', NULL, 'ZONA 3'),
(403, 'FERNANDO MARIO NAVARRO ASCANIO', 3, 'Ocaña, Norte de santander', NULL, 'ZONA 3'),
(404, 'GERMAN TORRADO PEÑARANDA', 3, 'Abrego, Norte de santander', NULL, 'ZONA 3'),
(405, 'GIOVANY QUINTERO QUINTERO', 3, 'Ocaña, Norte de santander', NULL, 'ZONA 3'),
(406, 'GLADYS MARIA PEREZ', 3, 'Ocaña, Norte de santander', NULL, 'ZONA 3'),
(407, 'GLOBALAGRO DISTRIBUCIONES ZOMAC SAS', 3, 'Ocaña, Norte de santander', NULL, 'ZONA 3'),
(408, 'GRICELDINA DURAN DURAN', 3, 'Ocaña, Norte de santander', NULL, 'ZONA 3'),
(409, 'GRUPO EMPRESARIAL ROMERO SERRANO S.A.S.', 3, 'Ocaña, Norte de santander', NULL, 'ZONA 3'),
(410, 'HERNAN SANCHEZ BALLESTEROS', 3, 'Ocaña, Norte de santander', NULL, 'ZONA 3'),
(411, 'HILDA JULIANA QUINTERO HERRERA', 3, 'Rio de Oro, Norte de santander', NULL, 'ZONA 3'),
(412, 'HUBER FERNANDO SANCHEZ PEREZ', 3, 'Ocaña, Norte de santander', NULL, 'ZONA 3'),
(413, 'ILVANIA DURAN VERGEL', 3, 'Abrego, Norte de santander', NULL, 'ZONA 3'),
(414, 'JAIRO JACOME CLARO', 3, 'Abrego, Norte de santander', NULL, 'ZONA 3'),
(415, 'JESUS DANIEL TORO TRILLOS', 3, 'Ocaña, Norte de santander', NULL, 'ZONA 3'),
(416, 'JESUS ELI ANGARITA ASCANIO', 3, 'Teorama, Norte de santander', NULL, 'ZONA 3'),
(417, 'JHON JAIRO NAVARRO PEÑARANDA', 3, 'Abrego, Norte de santander', NULL, 'ZONA 3'),
(418, 'JHONY EDWAR PEREZ GARCIA', 3, 'Ocaña, Norte de santander', NULL, 'ZONA 3'),
(419, 'JOHAN  ANDREY NAVARRO  SANTOS', 3, 'Ocaña, Norte de santander', NULL, 'ZONA 3'),
(420, 'JOSE ANDRES SANCHEZ  AREVALO', 3, 'Abrego, Norte de santander', NULL, 'ZONA 3'),
(421, 'JOSE GUERRERO LINDARTE', 3, 'Convención, Norte de santander', NULL, 'ZONA 3'),
(422, 'JUAN PABLO GOMEZ MORA', 3, 'Ocaña, Norte de santander', NULL, 'ZONA 3'),
(423, 'KAREN MIREYA SALAZAR VARGAS', 3, 'Ocaña, Norte de santander', NULL, 'ZONA 3'),
(424, 'LEONARDO PICON CARVAJALINO', 3, 'Ocaña, Norte de santander', NULL, 'ZONA 3'),
(425, 'LEONEL GOMEZ TORRADO', 3, 'Abrego, Norte de santander', NULL, 'ZONA 3'),
(426, 'LIZETH GALVAN  PACHECHO', 3, 'La Playa, Norte de santander', NULL, 'ZONA 3'),
(427, 'LUDY VEGA  CARRASCAL', 3, 'Ocaña, Norte de santander', NULL, 'ZONA 3'),
(428, 'LUIS FELIPEZ IBAÑEZ PEREZ', 3, 'Ocaña, Norte de santander', NULL, 'ZONA 3'),
(429, 'LUIS JAVIER VELASQUEZ VELASQUEZ', 3, 'Ocaña, Norte de santander', NULL, 'ZONA 3'),
(430, 'LUIS MIGUEL AREVALO DURAN', 3, 'Abrego, Norte de santander', NULL, 'ZONA 3'),
(431, 'MANUEL MARIA PEREZ AREVALO', 3, 'Abrego, Norte de santander', NULL, 'ZONA 3'),
(432, 'MARLENY BAYONA ANDRADE', 3, 'Abrego, Norte de santander', NULL, 'ZONA 3'),
(433, 'MILAIDY NAVARRO  SUAREZ', 3, 'Ocaña, Norte de santander', NULL, 'ZONA 3'),
(434, 'NANCY TERESA LUNA AREVALO', 3, 'Ocaña, Norte de santander', NULL, 'ZONA 3'),
(435, 'NUMAEL TORRADO TORRADO', 3, 'Abrego, Norte de santander', NULL, 'ZONA 3'),
(436, 'OMAR GOMEZ GONZALEZ', 3, 'Ocaña, Norte de santander', NULL, 'ZONA 3'),
(437, 'PIEDAD DE JESUS MIER VILLALOBOS', 3, 'Ocaña, Norte de santander', NULL, 'ZONA 3'),
(438, 'REINEL NAVARRO AVENDAÑO', 3, 'Abrego, Norte de santander', NULL, 'ZONA 3'),
(439, 'SANDRA PAOLA BACCA PARADA', 3, 'La Playa, Norte de santander', NULL, 'ZONA 3'),
(440, 'URBINA PATIÑO S.A.S', 3, 'Ocaña, Norte de santander', NULL, 'ZONA 3'),
(441, 'VETERINARIA PROFESIONAL S.A.S', 3, 'Abrego, Norte de santander', NULL, 'ZONA 3'),
(442, 'WILDEN EFREN BACCA BAYONA', 3, 'Abrego, Norte de santander', NULL, 'ZONA 3'),
(443, 'YANITZA RODRIGUEZ ARIAS', 3, 'Ocaña, Norte de santander', NULL, 'ZONA 3'),
(444, 'YESID CONTRERAS  PACHECO', 3, 'Ocaña, Norte de santander', NULL, 'ZONA 3'),
(445, 'YULIER MARTINEZ AVILA', 3, 'Ocaña, Norte de santander', NULL, 'ZONA 3'),
(446, 'YULIETH AVILA ORTIZ', 3, 'Ocaña, Norte de santander', NULL, 'ZONA 3'),
(447, 'MOISES  DE JESUS URBINA   RINCON', 3, 'Ocaña, Norte de santander', NULL, 'ZONA 3'),
(448, 'EDWAR GOMEZ PEREZ', 3, 'Abrego, Norte de santander', NULL, 'ZONA 3'),
(449, 'WILLIAN ANIR VILLAMIZAR MORENO', 3, 'Abrego, Norte de santander', NULL, 'ZONA 3'),
(450, 'RAQUEL CABALLERO BUSTOS', 3, 'Abrego, Norte de santander', NULL, 'ZONA 3'),
(451, 'DANILO EDUARDO ARENAS NAVARRO', 3, 'Abrego, Norte de santander', NULL, 'ZONA 3'),
(452, 'ABELARDO HERRERA HERRERA', 4, 'Giron, Santander', NULL, 'ZONA 4'),
(453, 'ABRAHAM GAMBOA   GOMEZ', 4, 'Rionegro, Santander', NULL, 'ZONA 4'),
(454, 'AGROFERRETERIA DISTRIBUIDORA Y COMERCIALIZADORA EL MORICHAL SAS ZESE', 4, 'Saravena, Arauca', NULL, 'ZONA 4'),
(455, 'AGROINSUMOS CASA VERDE S.A.S', 4, 'Piedecuesta, Santander', NULL, 'ZONA 4'),
(456, 'AGROINSUMOS LOS LUCEROS S.A.S', 4, 'Tame, Arauca', NULL, 'ZONA 4'),
(457, 'AGROPAISA S.A.S  (Central de Abastos)', 4, 'Giron, Santander', NULL, 'ZONA 4'),
(458, 'AGROPAISA S.A.S (CHOCOITA)', 4, 'Giron, Santander', NULL, 'ZONA 4'),
(459, 'AGROPAISA S.A.S (COTA)', 4, 'Bucaramanga, Santander', NULL, 'ZONA 4'),
(460, 'AGROPAISA S.A.S (CRA 16)', 4, 'Bucaramanga, Santander', NULL, 'ZONA 4'),
(461, 'AGROPAISA S.A.S (PRINCIPAL)', 4, 'Bucaramanga, Santander', NULL, 'ZONA 4'),
(462, 'AGROPAISA S.A.S (PUYANA)', 4, 'Lebríja, Santander', NULL, 'ZONA 4'),
(463, 'AGROPAISA S.A.S (QUEBRADA SECA)', 4, 'Bucaramanga, Santander', NULL, 'ZONA 4'),
(464, 'AGROPAISA S.A.S(LEBRIJA)', 4, 'Lebríja, Santander', NULL, 'ZONA 4'),
(465, 'AGROPAISA1 S.A.S', 4, 'Bucaramanga, Santander', NULL, 'ZONA 4'),
(466, 'AGROSANTANDER N.S S.A.S', 4, 'Cimitarra, Santander', NULL, 'ZONA 4'),
(467, 'AGROVETERINARIA MORALES SAS', 4, 'Fortul, Arauca', NULL, 'ZONA 4'),
(468, 'AGROVETERINARIA RIO AGRO S.A.S', 4, 'San Pablo, Santander', NULL, 'ZONA 4'),
(469, 'ALMACEN AGROPECUARIO AGROGAN S.A.S ZOMAC', 4, 'Saravena, Arauca', NULL, 'ZONA 4'),
(470, 'ALMACEN VETERINARIO EL GANADERO SAS', 4, 'Cimitarra, Santander', NULL, 'ZONA 4'),
(471, 'ALVARO DE JESUS SANCHEZ FAJARDO', 4, 'Bucaramanga, Santander', NULL, 'ZONA 4'),
(472, 'ANDRES NIEVES SALAMANCA', 4, 'Cimitarra, Santander', NULL, 'ZONA 4'),
(473, 'ARIOSTO ACEVEDO RAMIREZ', 4, 'San Vicente de Chucuri, Santander', NULL, 'ZONA 4'),
(474, 'ASOCIACION DE PRODUCTORES AGROPECUARIOS CRISTALES PIEDECUESTA', 4, 'Piedecuesta, Santander', NULL, 'ZONA 4'),
(475, 'BERCELI ARIZA MALDONADO', 4, 'Floridablanca, Santander', NULL, 'ZONA 4'),
(476, 'BIO-ORGANICOS DEL NORTE SAS', 4, 'Piedecuesta, Santander', NULL, 'ZONA 4'),
(477, 'BONANZA 2000 - AGROPECUARIA LTDA', 4, 'Bucaramanga, Santander', NULL, 'ZONA 4'),
(478, 'BRAYAN ALEXANDER RIOS CRUZ', 4, 'Fortul, Arauca', NULL, 'ZONA 4'),
(479, 'CARLOS ANDRES PEREZ MELGAJERO', 4, 'Mesa de los santos, Santander', NULL, 'ZONA 4'),
(480, 'CASA AGROPECUARIA CASAGRO LTDA', 4, 'Bucaramanga, Santander', NULL, 'ZONA 4'),
(481, 'CHEMICAL AGRO', 4, 'Bucaramanga, Santander', NULL, 'ZONA 4'),
(482, 'COMERCIALIZADORA AGROCARARE S.A.S', 4, 'Landazuri, Santander', NULL, 'ZONA 4'),
(483, 'CRISTIAN CAMILO PARDO ISAZA', 4, 'Cimitarra, Santander', NULL, 'ZONA 4'),
(484, 'DACARSA EU', 4, 'Giron, Santander', NULL, 'ZONA 4'),
(485, 'DANIEL ALBERTO FONTECHA TIRADO', 4, 'Cimitarra, Santander', NULL, 'ZONA 4'),
(486, 'DIMARY SMITH JIMENEZ MARTINEZ', 4, 'Bucaramanga, Santander', NULL, 'ZONA 4'),
(487, 'DISTRIBUCIONES TODO TERRENO S.A.S', 4, 'Bucaramanga, Santander', NULL, 'ZONA 4'),
(488, 'DISTRIBUIDORA AGROPLAN S.A.S', 4, 'Berlin, Santander', NULL, 'ZONA 4'),
(489, 'EDER MARTIN PRADA PINZON', 4, 'Bucaramanga, Santander', NULL, 'ZONA 4'),
(490, 'EDGAR JESUS LIZCANO BLANCO', 4, 'Fortul, Arauca', NULL, 'ZONA 4'),
(491, 'EDUAR JAVIER HERNANDEZ HERNANDEZ', 4, 'Piedecuesta, Santander', NULL, 'ZONA 4'),
(492, 'ELCIDA SILVA DUARTE', 4, 'San Vicente de Chucuri, Santander', NULL, 'ZONA 4'),
(493, 'FERRECAMPO S.A.S', 4, 'Bucaramanga, Santander', NULL, 'ZONA 4'),
(494, 'FERRECAMPO S.A.S (CENTROABASTOS)', 4, 'Bucaramanga, Santander', NULL, 'ZONA 4'),
(495, 'FERRECAMPO S.A.S (PIEDECUESTA)', 4, 'Bucaramanga, Santander', NULL, 'ZONA 4'),
(496, 'FERRECAMPO S.A.S (QUEBRADASECA)', 4, 'Bucaramanga, Santander', NULL, 'ZONA 4'),
(497, 'FERROAGRARIO EL CEBOLLAL S.A.S', 4, 'Berlin, Santander', NULL, 'ZONA 4'),
(498, 'GANADERIA MANZANARES S.A.S', 4, 'Cimitarra, Santander', NULL, 'ZONA 4'),
(499, 'GANADERIA PABON S.A.S', 4, 'Saravena, Arauca', NULL, 'ZONA 4'),
(500, 'GILBERTO MAYORGA CARVAJAL', 4, 'Rionegro, Santander', NULL, 'ZONA 4'),
(501, 'GRADISUR SAS', 4, 'San Pablo, Bolivar', NULL, 'ZONA 4'),
(502, 'GUILLERMO RODRIGUEZ ZARATE', 4, 'Berlin, Santander', NULL, 'ZONA 4'),
(503, 'GUISELLE DANIELA ESTEVEZ  CASTILLO', 4, 'Landazuri, Santander', NULL, 'ZONA 4'),
(504, 'HECTOR JAVIER PINZON DOMINGUEZ', 4, 'Bucaramanga, Santander', NULL, 'ZONA 4'),
(505, 'HELIO JAIMES SANDOVAL', 4, 'Piedecuesta, Santander', NULL, 'ZONA 4'),
(506, 'IVAN ANDRES GALVIS HERNANDEZ', 4, 'Giron, Santander', NULL, 'ZONA 4'),
(507, 'JAIME HORACIO DUQUE TORO', 4, 'Piedecuesta, Santander', NULL, 'ZONA 4'),
(508, 'JAIME LUIS PRADA RUEDA', 4, 'Giron, Santander', NULL, 'ZONA 4'),
(509, 'JENNY LIZETH ACEVEDO ALVAREZ', 4, 'Bucaramanga, Santander', NULL, 'ZONA 4'),
(510, 'JESUS MORALES PINEDA', 4, 'Fortul, Arauca', NULL, 'ZONA 4'),
(511, 'JHON JAIRO MARTINEZ PARDO', 4, 'Bucaramanga, Santander', NULL, 'ZONA 4'),
(512, 'JOHN ALEXANDER BARRIOS PEDRAZA', 4, 'Berlin, Santander', NULL, 'ZONA 4'),
(513, 'JORGE WILLYS TORRES', 4, 'Saravena, Arauca', NULL, 'ZONA 4'),
(514, 'JUAN CARLOS ACEVEDO RIOS', 4, 'Arauquita, Arauca', NULL, 'ZONA 4'),
(515, 'JUAN CARLOS PEREZ SILVA', 4, 'Tame, Arauca', NULL, 'ZONA 4'),
(516, 'JUAN MANUEL PATIÑO CASTAÑO', 4, 'Piedecuesta, Santander', NULL, 'ZONA 4'),
(517, 'JUAN PABLO LIZARAZO VILLAMIZAR', 4, 'Berlin, Santander', NULL, 'ZONA 4'),
(518, 'LA CASONA DEL CAMPO EL PROGRESO S.A.S.', 4, 'Giron, Santander', NULL, 'ZONA 4'),
(519, 'LAURA  MILENA MORALES RUEDA', 4, 'Bucaramanga, Santander', NULL, 'ZONA 4'),
(520, 'LAURA MARCELA ULLOA ACOSTA', 4, 'San Vicente de Chucuri, Santander', NULL, 'ZONA 4'),
(521, 'LEDIS VELASQUEZ MANCO', 4, 'San Pablo, Bolivar', NULL, 'ZONA 4'),
(522, 'LIZETH VANESSA ARCHILA PATARROYO', 4, 'San Vicente de Chucuri, Santander', NULL, 'ZONA 4'),
(523, 'LUDVING  RAMIRO ORDUZ JAIMES', 4, 'Bucaramanga, Santander', NULL, 'ZONA 4'),
(524, 'LUIS ALFONSO PINZON VARGAS', 4, 'Landazuri, Santander', NULL, 'ZONA 4'),
(525, 'LUIS CARLOS QUIÑONEZ QUIÑONEZ', 4, 'Bucaramanga, Santander', NULL, 'ZONA 4'),
(526, 'LUIS OSNAIDER MARTINEZ HERRERA', 4, 'San Pablo, Bolivar', NULL, 'ZONA 4'),
(527, 'LUZ MARINA PRADA NIÑO', 4, 'Bucaramanga, Santander', NULL, 'ZONA 4'),
(528, 'MARCO ANTONIO ORTIZ DELGADO', 4, 'Fortul, Arauca', NULL, 'ZONA 4'),
(529, 'MARCO JULIO DUQUE GIRALDO', 4, 'Cimitarra, Santander', NULL, 'ZONA 4'),
(530, 'MARIA CECILIA TASCON OLARTE', 4, 'Cimitarra, Santander', NULL, 'ZONA 4'),
(531, 'MARIA ERNESTINA MORALES MAYORGA', 4, 'Playon, Santander', NULL, 'ZONA 4'),
(532, 'MARIA EUGENIA CAMACHO YATE', 4, 'Giron, Santander', NULL, 'ZONA 4'),
(533, 'MARIA JULIANA PARRA GOMEZ', 4, 'San Vicente de Chucuri, Santander', NULL, 'ZONA 4'),
(534, 'MARTIN ALVAREZ REYES', 4, 'Lebríja, Santander', NULL, 'ZONA 4'),
(535, 'MARYURY LISETH MORENO CARDENAS', 4, 'Fortul, Arauca', NULL, 'ZONA 4'),
(536, 'MAURICIO GOMEZ MANTILLA', 4, 'Bucaramanga, Santander', NULL, 'ZONA 4'),
(537, 'NORALBA CORREA  PACHECO', 4, 'Bucaramanga, Santander', NULL, 'ZONA 4'),
(538, 'ORANGE EXPORT S.A.S', 4, 'Piedecuesta, Santander', NULL, 'ZONA 4'),
(539, 'ORFA PATRICIA MARIN ARANGO', 4, 'Cimitarra, Santander', NULL, 'ZONA 4'),
(540, 'ORLANDO GUTIERREZ RUEDA', 4, 'Zapatoca, Santander', NULL, 'ZONA 4'),
(541, 'PATRICIA SERRANO FLOREZ', 4, 'Fortul, Arauca', NULL, 'ZONA 4'),
(542, 'PEDRO ANTONIO GOMEZ PLATA', 4, 'Giron, Santander', NULL, 'ZONA 4'),
(543, 'PROVEEDORES VETERINARIOS DE SANTANDER S.A.S', 4, 'Bucaramanga, Santander', NULL, 'ZONA 4'),
(544, 'QUIMICUR S.A.S', 4, 'Cimitarra, Santander', NULL, 'ZONA 4'),
(545, 'REPRESENTACIONES GANADERAS LTDA', 4, 'Bucaramanga, Santander', NULL, 'ZONA 4'),
(546, 'SAMUEL ANDRES SAAD CARVAJAL', 4, 'Bucaramanga, Santander', NULL, 'ZONA 4'),
(547, 'SAMUEL DE JESUS MERCADO RODRIGUEZ', 4, 'San Pablo, Bolivar', NULL, 'ZONA 4'),
(548, 'SERGIO ANDRES MORALES CASTILLA', 4, 'Bucaramanga, Santander', NULL, 'ZONA 4'),
(549, 'SERRANO & CIA S.A.S LA HACIENDA', 4, 'Bucaramanga, Santander', NULL, 'ZONA 4'),
(550, 'TELMO J DIAZ Y CIA SA', 4, 'Bogota, Santander', NULL, 'ZONA 4'),
(551, 'UNISANTANDER S.A.S', 4, 'Bucaramanga, Santander', NULL, 'ZONA 4'),
(552, 'UNISANTANDER S.A.S (CRA 19)', 4, 'Bucaramanga, Santander', NULL, 'ZONA 4'),
(553, 'VETERINARIA LA RED  SAS', 4, 'Bucaramanga, Santander', NULL, 'ZONA 4'),
(554, 'YEGNY PALACIO AREVALO', 4, 'Bucaramanga, Santander', NULL, 'ZONA 4'),
(555, 'SOLUCIONES INTEGRALES ROMAN S.A.S', 4, 'Bucaramanga, Santander', NULL, 'ZONA 4'),
(556, 'AGRICULTURA ORGANICA AGRICULTURA ORGANICA', 5, 'Fonseca, Cesar', NULL, 'ZONA 5'),
(557, 'AGROCESAR LIMITADA', 5, 'Valledupar, Cesar', NULL, 'ZONA 5'),
(558, 'AGROPAISA S.A.S', 5, 'Bucaramanga, Santander', NULL, 'ZONA 5'),
(559, 'AGROPAISA S.A.S (BODEGA)', 5, 'Bucaramanga, Santander', NULL, 'ZONA 5'),
(560, 'AGROPAISA S.A.S(PROVINCIA DE SOTO)', 5, 'Bucaramanga, Santander', NULL, 'ZONA 5'),
(561, 'ALMACEN AGROPECUARIO AGROVET', 5, 'Valledupar, Cesar', NULL, 'ZONA 5'),
(562, 'ARMANDO DEL CRISTO TEJADA GUERRERO', 5, 'Barranquilla, Atlantico', NULL, 'ZONA 5'),
(563, 'CAMPOALEGRE BIOLOGICOS LTDA', 5, 'Aguachica, Cesar', NULL, 'ZONA 5'),
(564, 'CATATUMBO AGRICOLA Y VETERINARIA S.A.S', 5, 'Bucaramanga, Santander', NULL, 'ZONA 5'),
(565, 'DIEGO JULIAN GOMEZ SANABRIA', 5, 'Bucaramanga, Santander', NULL, 'ZONA 5'),
(566, 'ERWING FERNANDO ROJAS RIOS', 5, 'Bucaramanga, Santander', NULL, 'ZONA 5'),
(567, 'GENY KARINA BAYONA BAYONA', 5, 'Valledupar, Cesar', NULL, 'ZONA 5'),
(568, 'LENIS PATRICIA DIAZ ESTRADA', 5, 'Valledupar, Cesar', NULL, 'ZONA 5'),
(569, 'MAGNOLIA BUITRAGO CONTRERAS', 5, 'Fonseca, GUAJIRA', NULL, 'ZONA 5'),
(570, 'MAXCOTAS CENTER S.A.S', 5, 'Pamplona, Norte de santander', NULL, 'ZONA 5'),
(571, 'MILTON MAURICIO CASTILLO CASTILLO', 5, 'Barbosa, Santander', NULL, 'ZONA 5'),
(572, 'SEMBRADOS Y FRUTAS VALLE ALTO S.A.S.', 5, 'Itagui, Antioquia', NULL, 'ZONA 5'),
(573, 'SINDY  MARCELA SIERRA  CARRILLO', 5, 'Fonseca, Cesar', NULL, 'ZONA 5'),
(574, 'SUPERCAMPO ML S.A.S', 5, 'Bucaramanga, Santander', NULL, 'ZONA 5'),
(575, 'UNIONAGRO S.A', 5, 'Bucaramanga, Santander', NULL, 'ZONA 5'),
(576, 'UNISANTANDER S.A.S(QUEBRADASECA)', 5, 'Bucaramanga, Santander', NULL, 'ZONA 5'),
(577, 'AMC CONSTRUCTORA S.A.S', 5, 'CODAZY, Cesar', NULL, 'ZONA 5'),
(578, 'DANILO JACOME ROPERO', 5, 'La paz, Cesar', NULL, 'ZONA 5'),
(579, 'YOVANY GUERRERO ALVAREZ', 5, 'Ocaña, Norte de santander', NULL, 'ZONA 5');

-- --------------------------------------------------------

--
-- Table structure for table `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  `rol` enum('admin','vendedor') NOT NULL DEFAULT 'vendedor',
  `id_zona` int(11) DEFAULT NULL,
  `estado` enum('activo','inactivo') NOT NULL DEFAULT 'activo',
  `fecha_registro` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombre`, `correo`, `contrasena`, `rol`, `id_zona`, `estado`, `fecha_registro`) VALUES
(1, 'Administrador', 'admin@araragricola.com', 'admin123', 'admin', NULL, 'activo', '2026-01-29 17:42:18'),
(12, 'JUAN PABLO ARIAS', 'juan.arias@araragricola.com', 'ararzona3', 'vendedor', 3, 'activo', '2026-01-30 22:35:12'),
(13, 'NATALIA SUAREZ', 'natalia.suarez@araragricola.com', 'ararzona1', 'vendedor', 1, 'activo', '2026-01-30 22:35:12'),
(14, 'ALVARO GOMEZ', 'alvaro.gomez@araragricola.com', 'ararzona2', 'vendedor', 2, 'activo', '2026-01-30 22:35:12'),
(15, 'JHOAN LEZAMA', 'jhoan.lezama@araragricola.com', 'ararzona4', 'vendedor', 4, 'activo', '2026-01-30 22:35:12'),
(16, 'ADRIAN PACHECO', 'adrian.pacheco@araragricola.com', 'ararzona31', 'vendedor', 5, 'activo', '2026-01-30 22:35:12');

-- --------------------------------------------------------

--
-- Table structure for table `zonas`
--

CREATE TABLE `zonas` (
  `id_zona` int(11) NOT NULL,
  `nombre_zona` varchar(100) NOT NULL,
  `descripcion` text
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `zonas`
--

INSERT INTO `zonas` (`id_zona`, `nombre_zona`, `descripcion`) VALUES
(1, 'ZONA 1', 'Norte de Santander - Zona 1'),
(2, 'ZONA 2', 'Santander - Zona 2'),
(3, 'ZONA 3', 'Norte de Santander - Zona 3'),
(4, 'ZONA 4', 'Santander, Arauca y Bolívar - Zona 4'),
(5, 'ZONA 5', 'Cesar, Atlántico, Guajira y Antioquia - Zona 5');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `citas`
--
ALTER TABLE `citas`
  ADD PRIMARY KEY (`id_cita`),
  ADD KEY `fk_citas_cliente` (`id_cliente`),
  ADD KEY `fk_citas_vendedor` (`id_vendedor`),
  ADD KEY `fk_citas_creador` (`creada_por`),
  ADD KEY `idx_tipo_cita` (`tipo_cita`);

--
-- Indexes for table `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id_cliente`),
  ADD KEY `fk_clientes_zona` (`id_zona`);

--
-- Indexes for table `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `correo` (`correo`),
  ADD KEY `idx_usuarios_zona` (`id_zona`);

--
-- Indexes for table `zonas`
--
ALTER TABLE `zonas`
  ADD PRIMARY KEY (`id_zona`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `citas`
--
ALTER TABLE `citas`
  MODIFY `id_cita` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id_cliente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=580;

--
-- AUTO_INCREMENT for table `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `zonas`
--
ALTER TABLE `zonas`
  MODIFY `id_zona` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `citas`
--
ALTER TABLE `citas`
  ADD CONSTRAINT `fk_citas_cliente` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id_cliente`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_citas_creador` FOREIGN KEY (`creada_por`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_citas_vendedor` FOREIGN KEY (`id_vendedor`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `clientes`
--
ALTER TABLE `clientes`
  ADD CONSTRAINT `fk_clientes_zona` FOREIGN KEY (`id_zona`) REFERENCES `zonas` (`id_zona`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `fk_usuarios_zona` FOREIGN KEY (`id_zona`) REFERENCES `zonas` (`id_zona`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
