-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 16-10-2024 a las 02:56:40
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `nature-future`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cuidados`
--

CREATE TABLE `cuidados` (
  `idcuidado` int(11) NOT NULL,
  `descripcion` mediumtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `cuidados`
--

INSERT INTO `cuidados` (`idcuidado`, `descripcion`) VALUES
(2, '<b>Riego</b><br> El riego es esencial para el crecimiento de las plantas. Asegúrate de regar tu planta con la frecuencia adecuada, dependiendo del tipo de planta y el clima. Es importante no sobrecargar la planta con demasiado agua, ya que esto puede causar la pudrición de las raíces.'),
(5, '<b>Iluminación</b><br> La iluminación es esencial para el crecimiento de las plantas. Asegúrate de que tu planta reciba la cantidad adecuada de luz, ya sea directa o indirecta. La iluminación directa es ideal para plantas que requieren mucha luz, como las plantas de interior, mientras que la iluminación indirecta es mejor para plantas que prefieren la sombra, como las plantas de exterior.'),
(6, '<b>Humedad</b><br> La humedad es importante para el crecimiento de las plantas. Asegúrate de que el aire esté lo suficientemente húmedo para tu planta. La humedad ideal para las plantas es entre 40% y 60%.'),
(7, '<b>Suelo</b><br> El suelo es importante para el crecimiento de las plantas. Asegúrate de que el suelo esté bien drenado y tenga los nutrientes adecuados. Es importante no sobrecargar el suelo con demasiado fertilizante, ya que esto puede causar daños a la planta.'),
(8, '<b>Fertilización</b><br> La fertilización es importante para el crecimiento de las plantas. Asegúrate de fertilizar tu planta con un fertilizante equilibrado. Es importante no sobrecargar la planta con demasiado fertilizante, ya que esto puede causar daños a la planta.'),
(9, '<b>Poda</b><br> La poda es importante para mantener la forma y el tamaño de la planta. Asegúrate de podar tu planta regularmente. La poda también puede ayudar a controlar el crecimiento de la planta y a promover la producción de flores y frutos.'),
(10, '<b>Aseo</b><br> Inspecciona regularmente tus plantas en busca de hojas muertas o moribundas y elimínalas para prevenir la propagación de enfermedades y fomentar el crecimiento saludable.'),
(11, '<b>Control de enfermedades</b><br> Las enfermedades pueden dañar a las plantas. Asegúrate de controlar las enfermedades regularmente. Las enfermedades comunes incluyen la pudrición, la marchitez y el moho.'),
(13, '<b>Temperatura</b><br> La temperatura ideal para las plantas varía según el tipo de planta. Asegúrate de que tu planta esté en un lugar con una temperatura adecuada. La mayoría de las plantas prefieren temperaturas entre 15°C y 25°C, aunque algunas plantas tropicales pueden requerir temperaturas más altas.'),
(14, '<b>Control de plagas</b><br> Las plagas pueden dañar a las plantas. Asegúrate de controlar las plagas regularmente. Las plagas comunes incluyen ácaros, pulgones, cochinillas y hormigas.'),
(15, '<b>Repotting</b><br> El repotting es importante para dar a la planta un nuevo suelo y un nuevo contenedor. Asegúrate de repotting tu planta regularmente. El repotting también puede ayudar a controlar el crecimiento de la planta y a promover la producción de flores y frutos.'),
(16, '<b>No sobrecargar</b><br> No sobrecargar la planta con demasiado agua o fertilizante. Esto puede causar daños a la planta y reducir su crecimiento.'),
(17, '<b>No subestimar</b><br> No subestimar la importancia de la iluminación y la temperatura. Estos factores pueden afectar significativamente el crecimiento y la salud de la planta.'),
(18, '<b>Observar</b><br> Observar la planta regularmente para detectar cualquier problema. Esto puede ayudar a prevenir enfermedades y plagas.'),
(19, '<b>Investigar</b><br> Investigar sobre el tipo de planta que tienes y sus necesidades específicas. Esto puede ayudar a proporcionar los mejores cuidados para la planta. (Recuerda que aquí puedes encontrar la información de tu planta favorita).'),
(20, '<b>Paciencia</b><br> Tener paciencia y no esperar resultados in mediatos. El crecimiento de las plantas puede ser lento, pero con los cuidados adecuados, la planta puede crecer fuerte y saludable.'),
(21, '<b>Pulgones</b><br> Los pulgones son pequeños insectos que se alimentan de la savia de la planta. Pueden causar daños a la planta y reducir su crecimiento.'),
(22, '<b>Ácaros</b><br> Los ácaros son pequeños insectos que se alimentan de la savia de la planta. Pueden causar daños a la planta y reducir su crecimiento.'),
(23, '<b>Cochinillas</b><br> Las cochinillas son pequeños insectos que se alimentan de la savia de la planta. Pueden causar daños a la planta y reducir su crecimiento.'),
(24, '<b>Hormigas</b><br> Las hormigas pueden dañar a las plantas al alimentarse de la savia. Pueden causar daños a la planta y reducir su crecimiento.'),
(25, '<b>Gusanos</b><br> Los gusanos pueden dañar a las plantas al alimentarse de la raíz. Pueden causar daños a la planta y reducir su crecimiento.'),
(26, '<b>Pudrición</b><br> La pudrición es una enfermedad que causa la descomposición de la planta. Puede ser causada por la sobrecarga de agua o la falta de drenaje en el suelo.'),
(27, '<b>Marchitez</b><br> La marchitez es una enfermedad que causa la sequedad y la muerte de la planta. Puede ser causada por la falta de agua o la exposición a temperaturas extremas.'),
(28, '<b>Manchas</b><br> Las manchas son una enfermedad que causa la formación de manchas en la hoja de la planta. Puede ser causada por la sobrecarga de agua o la falta de drenaje en el suelo.'),
(29, '<b>Moho</b><br> El moho es una enfermedad que causa la formación de un moho blanco en la planta. Puede ser causada por la sobrecarga de agua o la falta de drenaje en el suelo.'),
(30, '<b>Virus</b><br> Los virus pueden dañar a las plantas al alterar su crecimiento y desarrollo. Pueden ser causados por la exposición a insectos o la falta de cuidados adecuados.');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cuidadosplanta`
--

CREATE TABLE `cuidadosplanta` (
  `idcuidadosplanta` int(11) NOT NULL,
  `idcuidado` int(11) NOT NULL,
  `idplanta` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `planta`
--

CREATE TABLE `planta` (
  `idplantas` int(11) NOT NULL,
  `idtipoplanta` int(11) DEFAULT NULL,
  `idtipoclima` int(11) DEFAULT NULL,
  `nombre` varchar(50) NOT NULL,
  `nombrecientifico` varchar(50) NOT NULL,
  `descripcion` longtext DEFAULT NULL,
  `foto` varchar(50) NOT NULL,
  `metodosiembra` longtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `planta`
--

INSERT INTO `planta` (`idplantas`, `idtipoplanta`, `idtipoclima`, `nombre`, `nombrecientifico`, `descripcion`, `foto`, `metodosiembra`) VALUES
(1, 12, 1, 'Pepinos', 'Cucumis sativus', 'l Los pepinos son hortalizas refrescantes de color verde.                 Cuidado: Pleno sol, suelo bien drenado, riego constante, y espacio para que las plantas se extiendan.', 'pepinos-825x350.gif', 'Cuidados para Cultivar Pepinos Preparación del Suelo: <br>  Enriquecer el suelo con compost o estiércol bien descompuesto. <br> Asegurarse de que el suelo tenga buen drenaje y sea ligeramente ácido, con un pH entre 6.0 y 6.8. <br><br> Siembra: <br>  Sembrar directamente en el suelo cuando la temperatura del suelo esté al menos a 15°C. <br> Plantar las semillas a una profundidad de 2-3 cm. <br> Espaciar las plantas a unos 30-50 cm de distancia y las filas a unos 90-120 cm. <br> Para variedades trepadoras, proporcionar soporte como enrejados o estacas. <br><br> Riego: <br>  Mantener el suelo constantemente húmedo, pero no encharcado. <br> Regar en la base de las plantas y evitar mojar las hojas para prevenir enfermedades fúngicas. <br><br> Fertilización: <br>  Aplicar un fertilizante balanceado (10-10-10) antes de la siembra y después cada 3-4 semanas. <br> Evitar el exceso de nitrógeno, ya que puede fomentar el crecimiento de hojas en detrimento de la producción de frutos. <br><br> Control de Plagas y Enfermedades: <br>  Vigilar y controlar plagas comunes como pulgones, ácaros, escarabajos del pepino y gusanos del pepino. <br> Prevenir enfermedades fúngicas proporcionando un buen espaciamiento entre plantas y evitando el riego por aspersión. <br><br> Cosecha: <br>  Los pepinos están listos para cosecharse entre 50 y 70 días después de la siembra, dependiendo de la variedad. <br> Cosechar los pepinos cuando aún estén tiernos y antes de que las semillas dentro se desarrollen demasiado. <br> Cortar los pepinos del tallo con un cuchillo afilado o tijeras de podar. <br><br> Recomendaciones Adicionales Rotación de Cultivos: Es importante rotar los cultivos de pepinos con otras plantas no cucurbitáceas para mantener la salud del suelo. <br> Asociación de Cultivos: Los pepinos se desarrollan bien junto a plantas como maíz, frijoles y girasoles, pero evitar plantarlos cerca de patatas y melones. <br><br> Siguiendo estos cuidados, los pepinos prosperarán y te proporcionarán una abundante cosecha.'),
(2, 12, 1, 'Col rizada', 'Brassica oleracea', 'La col rizada es una verdura de hojas rizadas y altamente nutritiva.                 Cuidado: Pleno sol en climas frescos, suelo rico en materia orgánica, riego regular y cosecha de las hojas exteriores.', 'col rizada.jpg', 'Cuidados para Cultivar Col Rizada Preparación del Suelo: <br>  Enriquecer el suelo con compost o estiércol bien descompuesto. <br> Asegurarse de que el suelo tenga buen drenaje y sea ligeramente ácido a neutro, con un pH entre 6.0 y 7.0. <br><br> Siembra: <br>  Sembrar las semillas directamente en el suelo a una profundidad de 1-1.5 cm, o iniciar en bandejas de semilleros para trasplantar después. <br> Espaciar las plantas a unos 30-45 cm de distancia y las filas a unos 60-90 cm. <br> La col rizada se puede sembrar en primavera y otoño, ya que tolera bien las temperaturas frías. <br><br> Riego: <br>  Mantener el suelo uniformemente húmedo, pero no encharcado. <br> Regar en la base de las plantas y evitar mojar las hojas para prevenir enfermedades fúngicas. <br><br> Fertilización: <br>  Aplicar un fertilizante balanceado o rico en nitrógeno antes de la siembra y durante el crecimiento para promover el desarrollo de hojas. <br> Evitar el exceso de fertilización para prevenir un crecimiento excesivo y débil. <br'),
(3, 12, 2, 'Tomates', 'Solanum lycopersicum', 'Los tomates son plantas anuales que producen frutos comestibles de diversos colores y formas. Les gusta el sol, necesitan riego regular y suelo bien drenado. Requieren poda y soporte para crecer. Se deben proteger de plagas y enfermedades comunes.', 'tomatoes.jpg', 'Cuidados para Cultivar Tomates\r\nPreparación del Suelo: <br>\r\n\r\nEnriquecer el suelo con compost o estiércol bien descompuesto. <br>\r\nAsegurarse de que el suelo tenga buen drenaje y sea ligeramente ácido, con un pH entre 6.0 y 6.8. <br><br>\r\nSiembra: <br>\r\n\r\nSembrar las semillas en bandejas de semilleros a una profundidad de 0.5 cm y trasplantar después de 6-8 semanas, cuando las plantas tengan al menos dos conjuntos de hojas verdaderas. <br>\r\nTrasplantar las plántulas a una distancia de 45-60 cm entre plantas y 90-120 cm entre filas. <br>\r\nPlantar cuando haya pasado el riesgo de heladas y la temperatura del suelo sea al menos 15°C. <br><br>\r\nRiego: <br>\r\n\r\nMantener el suelo uniformemente húmedo, especialmente durante la floración y formación de frutos. <br>\r\nEvitar mojar las hojas para prevenir enfermedades fúngicas. <br><br>\r\nFertilización: <br>\r\n\r\nAplicar un fertilizante balanceado antes de la siembra y durante el crecimiento. <br>\r\nEvitar el exceso de nitrógeno, ya que puede fomentar el crecimiento de hojas en detrimento de la producción de frutos. <br><br>\r\nSoporte y Poda: <br>\r\n\r\nProporcionar soporte mediante estacas, jaulas o enrejados para mantener las plantas erguidas y los frutos fuera del suelo. <br>\r\nPodar las hojas inferiores y los brotes laterales para mejorar la circulación del aire y la exposición al sol. <br><br>\r\nControl de Plagas y Enfermedades: <br>\r\n\r\nVigilar y controlar plagas comunes como pulgones, ácaros, gusanos del tomate, y escarabajos. <br>\r\nPrevenir enfermedades fúngicas proporcionando un buen espaciamiento entre plantas y evitando el riego por aspersión. <br><br>\r\nCosecha: <br>\r\n\r\nLos tomates están listos para cosecharse entre 60 y 85 días después del trasplante, dependiendo de la variedad. <br>\r\nCosechar los tomates cuando estén completamente coloreados y ligeramente firmes al tacto. <br>\r\nCortar los frutos con un cuchillo afilado o tijeras de podar, dejando un pequeño tallo unido al fruto. <br><br>\r\nRecomendaciones Adicionales\r\nRotación de Cultivos: Es importante rotar los cultivos de tomates con otras plantas no solanáceas para mantener la salud del suelo. <br>\r\nAsociación de Cultivos: Los tomates se desarrollan bien junto a plantas como albahaca, zanahorias y cebollas, pero evitar plantarlos cerca de patatas, ya que comparten algunas plagas y enfermedades. <br><br>\r\nSiguiendo estos cuidados, los tomates prosperarán y te proporcionarán una abundante cosecha.'),
(4, 14, 1, 'Pimientos', 'Capsicum spp', 'Plantas anuales que producen frutos comestibles en variedades dulces y picantes. Les gusta el sol y el suelo bien drenado.', 'pimiento_tabasco.jpg', 'Cuidados para Cultivar Pimientos\r\nPreparación del Suelo: <br>\r\n\r\nEnriquecer el suelo con compost o estiércol bien descompuesto. <br>\r\nAsegurarse de que el suelo tenga buen drenaje y sea ligeramente ácido, con un pH entre 6.0 y 6.8. <br><br>\r\nSiembra: <br>\r\n\r\nSembrar las semillas en bandejas de semilleros a una profundidad de 0.5 cm y trasplantar después de 6-8 semanas, cuando las plantas tengan al menos dos conjuntos de hojas verdaderas. <br>\r\nTrasplantar las plántulas a una distancia de 45-60 cm entre plantas y 90-120 cm entre filas. <br><br>\r\nCuidados: <br>\r\n\r\nRiego: Regular, mantén el suelo constantemente húmedo pero no encharcado. <br>\r\nFertilización: Uso de fertilizante equilibrado. <br>\r\nControl: Vigila plagas y enfermedades.'),
(5, 12, 2, 'Zanahorias ', 'Daucus carota', 'Las zanahorias son raíces comestibles de color naranja.                 Cuidado: Suelo suelto y profundo, riego regular pero no excesivo, y control de maleza', 'zanahoria.jpg', 'Cuidados para Cultivar Zanahorias Preparación del Suelo: <br>  Enriquecer el suelo con compost bien descompuesto, evitando el estiércol fresco, que puede causar bifurcaciones en las raíces. <br> Asegurarse de que el suelo esté suelto, bien drenado y libre de piedras, con un pH entre 6.0 y 6.8. <br><br> Siembra: <br>  Sembrar directamente en el suelo a una profundidad de 0.5-1 cm. <br> Espaciar las semillas a unos 2-3 cm de distancia y las filas a unos 30-45 cm. <br> Aclarar las plántulas a unos 5-8 cm de distancia para permitir el crecimiento adecuado de las raíces. <br> Las zanahorias prefieren climas frescos y se pueden sembrar en primavera y otoño. <br><br> Riego: <br>  Mantener el suelo uniformemente húmedo, especialmente durante la germinación y el desarrollo temprano de las raíces. <br> Regar profundamente y con menos frecuencia para fomentar el crecimiento de raíces profundas. <br><br> Fertilización: <br>  Evitar el exceso de nitrógeno, ya que puede fomentar el crecimiento de follaje en detrimento de las raíces. <br> Aplicar un fertilizante balanceado o uno bajo en nitrógeno y alto en fósforo y potasio. <br><br> Control de Plagas y Enfermedades: <br>  Vigilar y controlar plagas comunes como la mosca de la zanahoria, pulgones y nematodos. <br> Prevenir enfermedades fúngicas proporcionando un buen drenaje y evitando el riego excesivo. <br><br> Cosecha: <br>  Las zanahorias están listas para cosecharse entre 70 y 80 días después de la siembra, dependiendo de la variedad. <br> Cosechar cuando las raíces alcancen el tamaño deseado, generalmente entre 1.5 y 2.5 cm de diámetro. <br> Aflojar el suelo alrededor de las zanahorias antes de tirarlas suavemente para evitar que se rompan. <br><br> Recomendaciones Adicionales Rotación de Cultivos: Es importante rotar los cultivos de zanahorias con otras plantas no apiáceas para mantener la salud del suelo y reducir la presión de plagas y enfermedades. <br> Asociación de Cultivos: Las zanahorias se desarrollan bien junto a plantas como tomates, lechugas y cebollas, pero evitar plantarlas cerca de hinojo y eneldo. <br><br> Siguiendo estos cuidados, las zanahorias prosperarán y te proporcionarán una abundante cosecha.'),
(6, 4, 2, ' Orquídea', 'Orchidaceae', 'La orquídea es una planta floral exótica y elegante que se caracteriza por sus flores grandes y vistosas.', 'orquideas.jpg', 'Cuidado:\r\n<br><br> Iluminación: La orquídea necesita una iluminación moderada, pero no directa. La luz indirecta es ideal para esta planta. <br><br> Riego: El riego debe ser cuidadoso, ya que la planta no tolera el exceso de agua. Se recomienda regar una vez a la semana, pero asegurándose de que el suelo esté húmedo pero no empapado. <br><br> Temperatura: La temperatura ideal es entre 15°C y 24°C. La orquídea no tolera temperaturas extremas, por lo que es importante mantenerla en un lugar con una temperatura constante. <br><br> Fertilización: La orquídea necesita un fertilizante equilibrado y rico en nutrientes. Se recomienda fertilizar una vez al mes, pero asegurándose de que el fertilizante esté específicamente diseñado para orquídeas. <br><br> Humedad: La orquídea necesita un ambiente húmedo, pero no empapado. Se recomienda mantener la humedad en un nivel del 40-60%. <br><br> Poda: La orquídea necesita una poda regular para mantener su forma y promover el crecimiento de nuevas flores. Se recomienda podar las flores muertas y las hojas dañadas.'),
(7, 6, 2, 'Cilantro', 'Coriandrum sativum', 'El cilantro es una hierba aromática que se utiliza comúnmente en la cocina para agregar sabor a los platos.', 'cilantro.jpg', 'Cuidado:\r\n<br><br> Iluminación: El cilantro necesita una iluminación moderada. La luz directa puede ser perjudicial para esta planta, por lo que es importante proporcionarle sombra parcial. <br><br> Riego: El riego debe ser regular, pero no excesivo. Se recomienda regar una vez a la semana, pero asegurándose de que el suelo esté húmedo pero no empapado. <br><br> Temperatura: La temperatura ideal es entre 15°C y 25°C. El cilantro no tolera temperaturas extremas, por lo que es importante mantenerlo en un lugar con una temperatura constante. <br><br> Fertilización: El cilantro necesita un fertilizante equilibrado y rico en nutrientes. Se recomienda fertilizar una vez al mes, pero asegurándose de que el fertilizante esté específicamente diseñado para hierbas. <br><br> Poda: El cilantro necesita una poda regular para mantener su forma y promover el crecimiento de nuevas hojas. Se recomienda podar las hojas muertas y las flores.'),
(8, 21, 1, 'Limón', 'Citrus limon', 'El limón es un árbol frutal que produce frutos cítricos ácidos y aromáticos.', 'limon.jpeg', 'Cuidado: <br><br> Iluminación: El limón necesita una iluminación directa y abundante. La luz solar es esencial para el crecimiento y la producción de frutos. <br><br> Riego: El riego debe ser regular, pero no excesivo. Se recomienda regar una vez a la semana, pero asegurándose de que el suelo esté húmedo pero no empapado. <br><br> Temperatura: La temperatura ideal es entre 15°C y 30°C. El limón no tolera temperaturas extremas, por lo que es importante mantenerlo en un lugar con una temperatura constante. <br><br> Fertilización: El limón necesita un fertilizante equilibrado y rico en nutrientes. Se recomienda fertilizar una vez al mes, pero asegurándose de que el fertilizante esté específicamente diseñado para árboles frutales. <br><br> Poda: El limón necesita una poda regular para mantener su forma y promover el crecimiento de nuevas ramas. Se recomienda podar las ramas muertas y las hojas dañadas.  Mango  Nombre: Mango Nombre científico: Mangifera indica Descripción: El mango es un árbol frutal que produce frutos dulces y aromáticos. Tipo de planta: Árbol Tipo de clima: Cálido Cuidado: <br><br> Iluminación: El mango necesita una iluminación directa y abundante. La luz solar es esencial para el crecimiento y la producción de frutos. <br><br> Riego: El riego debe ser regular, pero no excesivo. Se recomienda regar una vez a la semana, pero asegurándose de que el suelo esté húmedo pero no empapado. <br><br> Temperatura: La temperatura ideal es entre 15°C y 30°C. El mango no tolera temperaturas extremas, por lo que es importante mantenerlo en un lugar con una temperatura constante. <br><br> Fertilización: El mango necesita un fertilizante equilibrado y rico en nutrientes. Se recomienda fertilizar una vez al mes, pero asegurándose de que el fertilizante esté específicamente diseñado para árboles frutales. <br><br> Poda: El mango necesita una poda regular para mantener su forma y promover el crecimiento de nuevas ramas. Se recomienda podar las ramas muertas y las hojas dañadas.'),
(9, 14, 2, ' Cebolla', 'Allium cepa', 'La cebolla es una planta bulbosa que se utiliza comúnmente en la cocina para agregar sabor a los platos.', 'cebollas.jpeg', 'Cuidado: <br><br> Iluminación: La cebolla necesita una iluminación moderada. La luz directa puede ser perjudicial para esta planta, por lo que es importante proporcionarle sombra parcial. <br><br> Riego: El riego debe ser regular, pero no excesivo. Se recomienda regar una vez a la semana, pero asegurándose de que el suelo esté húmedo pero no empapado. <br><br> Temperatura: La temperatura ideal es entre 10°C y 20°C. La cebolla no tolera temperaturas extremas, por lo que es importante mantenerla en un lugar con una temperatura constante. <br><br> Fertilización: La cebolla necesita un fertilizante equilibrado y rico en nutrientes. Se recomienda fertilizar una vez al mes, pero asegurándose de que el fertilizante esté específicamente diseñado para bulbos. <br><br> Poda: La cebolla necesita una poda regular para mantener su forma y promover el crecimiento de nuevas hojas. Se recomienda podar las hojas muertas y las flores.'),
(10, 18, 2, 'Lechuga', 'Lactuca sativa', ' La lechuga es una planta que produce hojas verdes y crujientes.', 'lechuga.jpg', 'Cuidado: <br><br> Iluminación: La lechuga necesita una iluminación moderada. La luz directa puede ser perjudicial para esta planta, por lo que es importante proporcionarle sombra parcial. <br><br> Riego: El riego debe ser regular, pero no excesivo. Se recomienda regar una vez a la semana, pero asegurándose de que el suelo esté húmedo pero no empapado. <br><br> Temperatura: La temperatura ideal es entre 10°C y 20°C. La lechuga no tolera temperaturas extremas, por lo que es importante mantenerla en un lugar con una temperatura constante. <br><br> Fertilización: La lechuga necesita un fertilizante equilibrado y rico en nutrientes. Se recomienda fertilizar una vez al mes, pero asegurándose de que el fertilizante esté específicamente diseñado para hojas. <br><br> Poda: La lechuga necesita una poda regular para mantener su forma y promover el crecimiento de nuevas hojas. Se recomienda podar las hojas muertas y las flores.'),
(11, 18, 2, 'Espinacas', ' Spinacia oleracea', 'Las espinacas son una planta que produce hojas verdes y ricas en nutrientes.', 'espinacas.webp', 'Cuidado: <br><br> Iluminación: Las espinacas necesitan una iluminación moderada. La luz directa puede ser perjudicial para esta planta, por lo que es importante proporcionarle sombra parcial. <br><br> Riego: El riego debe ser regular, pero no excesivo. Se recomienda regar una vez a la semana, pero asegurándose de que el suelo esté húmedo pero no empapado. <br><br> Temperatura: La temperatura ideal es entre 10°C y 20°C. Las espinacas no toleran temperaturas extremas, por lo que es importante mantenerlas en un lugar con una temperatura constante. <br><br> Fertilización: Las espinacas necesitan un fertilizante equilibrado y rico en nutrientes. Se recomienda fertilizar una vez al mes, pero asegurándose de que el fertilizante esté específicamente diseñado para hojas. <br><br> Poda: Las espinacas necesitan una poda regular para mantener su forma y promover el crecimiento de nuevas hojas. Se recomienda podar las hojas muertas y las flores.'),
(12, 4, 2, 'Brócoli', 'Brassica oleracea', ' El brócoli es una planta que produce flores comestibles y ricas en nutrientes.', 'brocoli.webp', 'Cuidado: <br><br> Iluminación: El brócoli necesita una iluminación moderada. La luz directa puede ser perjudicial para esta planta, por lo que es importante proporcionarle sombra parcial. <br><br> Riego: El riego debe ser regular, pero no excesivo. Se recomienda regar una vez a la semana, pero asegurándose de que el suelo esté húmedo pero no empapado. <br><br> Temperatura: La temperatura ideal es entre 10°C y 20°C. El brócoli no tolera temperaturas extremas, por lo que es importante mantenerlo en un lugar con una temperatura constante. <br><br> Fertilización: El brócoli necesita un fertilizante equilibrado y rico en nutrientes. Se recomienda fertilizar una vez al mes, pero asegurándose de que el fertilizante esté específicamente diseñado para flores. <br><br> Poda: El brócoli necesita una poda regular para mantener su forma y promover el crecimiento de nuevas flores. Se recomienda podar las flores muertas y las hojas.'),
(13, 19, 2, 'Calabacines', ' Cucurbita pepo', ' Los calabacines son una planta que produce frutos comestibles y ricos en nutrientes.', 'pepo.jpg', 'Cuidado: <br><br> Iluminación: Los calabacines necesitan una iluminación moderada. La luz directa puede ser perjudicial para esta planta, por lo que es importante proporcionarle sombra parcial. <br><br> Riego: El riego debe ser regular, pero no excesivo. Se recomienda regar una vez a la semana, pero asegurándose de que el suelo esté húmedo pero no empapado. <br><br> Temperatura: La temperatura ideal es entre 15°C y 25°C. Los calabacines no toleran temperaturas extremas, por lo que es importante mantenerlos en un lugar con una temperatura constante. <br><br> Fertilización: Los calabacines necesitan un fertilizante equilibrado y rico en nutrientes. Se recomienda fertilizar una vez al mes, pero asegurándose de que el fertilizante esté específicamente diseñado para frutas. <br><br> Poda: Los calabacines necesitan una poda regular para mantener su forma y promover el crecimiento de nuevas hojas. Se recomienda podar las hojas muertas y las flores.'),
(14, 3, 2, 'Judías verdes', 'Phaseolus vulgaris', ' Las judías verdes son una planta que produce vainas comestibles y ricas en nutrientes.', 'judias verdes.jpeg', 'Cuidado: <br><br> Iluminación: Las judías verdes necesitan una iluminación moderada. La luz directa puede ser perjudicial para esta planta, por lo que es importante proporcionarle sombra parcial. <br><br> Riego: El riego debe ser regular, pero no excesivo. Se recomienda regar una vez a la semana, pero asegurándose de que el suelo esté húmedo pero no empapado. <br><br> Temperatura: La temperatura ideal es entre 15°C y 25°C. Las judías verdes no toleran temperaturas extremas, por lo que es importante mantenerlas en un lugar con una temperatura constante. <br><br> Fertilización: Las judías verdes necesitan un fertilizante equilibrado y rico en nutrientes. Se recomienda fertilizar una vez al mes, pero asegurándose de que el fertilizante esté específicamente diseñado para legumbres. <br><br> Poda: Las judías verdes necesitan una poda regular para mantener su forma y promover el crecimiento de nuevas hojas. Se recomienda podar las hojas muertas y las flores.'),
(15, 23, 2, 'Remolachas', ' Beta vulgaris', 'Las remolachas son una planta que produce raíces comestibles y ricas en nutrientes.', 'remolachas.jpg', 'Cuidado: <br><br> Iluminación: Las remolachas necesitan una iluminación moderada. La luz directa puede ser perjudicial para esta planta, por lo que es importante proporcionarle sombra parcial. <br><br> Riego: El riego debe ser regular, pero no excesivo. Se recomienda regar una vez a la semana, pero asegurándose de que el suelo esté húmedo pero no empapado. <br><br> Temperatura: La temperatura ideal es entre 10°C y'),
(16, 18, 2, 'Acelgas', 'Beta vulgaris', 'Las acelgas son una planta que produce hojas comestibles y ricas en nutrientes.', 'acelgas.jpg', 'Cuidado: <br><br> Iluminación: Las acelgas necesitan una iluminación moderada. La luz directa puede ser perjudicial para esta planta, por lo que es importante proporcionarle sombra parcial. <br><br> Riego: El riego debe ser regular, pero no excesivo. Se recomienda regar una vez a la semana, pero asegurándose de que el suelo esté húmedo pero no empapado. <br><br> Temperatura: La temperatura ideal es entre 10°C y 20°C. Las acelgas no toleran temperaturas extremas, por lo que es importante mantenerlas en un lugar con una temperatura constante. <br><br> Fertilización: Las acelgas necesitan un fertilizante equilibrado y rico en nutrientes. Se recomienda fertilizar una vez al mes, pero asegurándose de que el fertilizante esté específicamente diseñado para hojas. <br><br> Poda: Las acelgas necesitan una poda regular para mantener su forma y promover el crecimiento de nuevas hojas. Se recomienda podar las hojas muertas y las flores.'),
(17, 18, 2, 'Perejil rizado', 'Petroselinum crispum', '  El perejil rizado es una planta que produce hojas comestibles y ricas en nutrientes.', 'perejil.jpg', 'Cuidado: <br><br> Iluminación: El perejil necesita una iluminación moderada. La luz directa puede ser perjudicial para esta planta, por lo que es importante proporcionarle sombra parcial. <br><br> Riego: El riego debe ser regular, pero no excesivo. Se recomienda regar una vez a la semana, pero asegurándose de que el suelo esté húmedo pero no empapado. <br><br> Temperatura: La temperatura ideal es entre 10°C y 20°C. El perejil no tolera temperaturas extremas, por lo que es importante mantenerlo en un lugar con una temperatura constante. <br><br> Fertilización: El perejil necesita un fertilizante equilibrado y rico en nutrientes. Se recomienda fertilizar una vez al mes, pero asegurándose de que el fertilizante esté específicamente diseñado para hojas. <br><br> Poda: El perejil necesita una poda regular para mantener su forma y promover el crecimiento de nuevas hojas. Se recomienda podar las hojas muertas y las flores.'),
(18, 4, 2, ' Tulipanes', 'Tulipa gesneriana', 'Los tulipanes son una planta que produce flores comestibles y ricas en nutrientes.', 'tulipanes.jpg', 'Cuidado: <br><br> Iluminación: Los tulipanes necesitan una iluminación moderada. La luz directa puede ser perjudicial para esta planta, por lo que es importante proporcionarle sombra parcial. <br><br> Riego: El riego debe ser regular, pero no excesivo. Se recomienda regar una vez a la semana, pero asegurándose de que el suelo esté húmedo pero no empapado. <br><br> Temperatura: La temperatura ideal es entre 10°C y 20°C. Los tulipanes no toleran temperaturas extremas, por lo que es importante mantenerlos en un lugar con una temperatura constante. <br><br> Fertilización: Los tulipanes necesitan un fertilizante equilibrado y rico en nutrientes. Se recomienda fertilizar una vez al mes, pero asegurándose de que el fertilizante esté específicamente diseñado para flores. <br><br> Poda: Los tulipanes necesitan una poda regular para mantener su forma y promover el crecimiento de nuevas flores. Se recomienda podar las flores muertas y las hojas.'),
(19, 18, 2, 'Albahaca', ' Ocimum basilicum', 'La albahaca es una planta que produce hojas comestibles y ricas en nutrientes.', 'albahaca.webp', 'Cuidado: <br><br> Iluminación: La albahaca necesita una iluminación moderada. La luz directa puede ser perjudicial para esta planta, por lo que es importante proporcionarle sombra parcial. <br><br> Riego: El riego debe ser regular, pero no excesivo. Se recomienda regar una vez a la semana, pero asegurándose de que el suelo esté húmedo pero no empapado. <br><br> Temperatura: La temperatura ideal es entre 10°C y 20°C. La albahaca no tolera temperaturas extremas, por lo que es importante mantenerla en un lugar con una temperatura constante. <br><br> Fertilización: La albahaca necesita un fertilizante equilibrado y rico en nutrientes. Se recomienda fertilizar una vez al mes, pero asegurándose de que el fertilizante esté específicamente diseñado para hojas. <br><br> Poda: La albahaca necesita una poda regular para mantener su forma y promover el crecimiento de nuevas hojas. Se recomienda podar las hojas muertas y las flores.'),
(20, 18, 2, 'Hinojo', ' Foeniculum vulgare', ' El hinojo es una planta que produce hojas comestibles y ricas en nutrientes.', 'hinojo.jpeg', 'Cuidado: <br><br> Iluminación: El hinojo necesita una iluminación moderada. La luz directa puede ser perjudicial para esta planta, por lo que es importante proporcionarle sombra parcial. <br><br> Riego: El riego debe ser regular, pero no excesivo. Se recomienda regar una vez a la semana, pero asegurándose de que el suelo esté húmedo pero no empapado. <br><br> Temperatura: La temperatura ideal es entre 10°C y 20°C. El hinojo no tolera temperaturas extremas, por lo que es importante mantenerlo en un lugar con una temperatura constante. <br><br> Fertilización: El hinojo necesita un fertilizante equilibrado y rico en nutrientes. Se recomienda fertilizar una vez al mes, pero asegurándose de que el fertilizante esté específicamente diseñado para hojas. <br><br> Poda: El hinojo necesita una poda regular para mantener su forma y promover el crecimiento de nuevas hojas. Se recomienda podar las hojas muertas y las flores.'),
(21, 18, 2, 'Puerros', 'Allium ampeloprasum', 'Los puerros son una planta que produce hojas comestibles y ricas en nutrientes.', 'pure.jpg', 'Cuidado: <br><br> Iluminación: Los puerros necesitan una iluminación moderada. La luz directa puede ser perjudicial para esta planta, por lo que es importante proporcionarle sombra parcial. <br><br> Riego: El riego debe ser regular, pero no excesivo. Se recomienda regar una vez a la semana, pero asegurándose de que el suelo esté húmedo pero no empapado. <br><br> Temperatura: La temperatura ideal es entre 10°C y 20°C. Los puerros no toleran temperaturas extremas, por lo que es importante mantenerlos en un lugar con una temperatura constante. <br><br> Fertilización: Los puerros necesitan un fertilizante equilibrado y rico en nutrientes. Se recomienda fertilizar una vez al mes, pero asegurándose de que el fertilizante esté específicamente diseñado para hojas. <br><br> Poda: Los puerros necesitan una poda regular para mantener su forma y promover el crecimiento de nuevas hojas. Se recomienda podar las hojas muertas y las flores.'),
(22, 18, 2, ' Rúcula', 'Eruca sativa', ' La rúcula es una planta que produce hojas comestibles y ricas en nutrientes.', 'rúcula.jpeg', 'Cuidado: <br><br> Iluminación: La rúcula necesita una iluminación moderada. La luz directa puede ser perjudicial para esta planta, por lo que es importante proporcionarle sombra parcial. <br><br> Riego: El riego debe ser regular, pero no excesivo. Se recomienda regar una vez a la semana, pero asegurándose de que el suelo esté húmedo pero no empapado. <br><br> Temperatura: La temperatura ideal es entre 10°C y 20°C. La rúcula no tolera temperaturas extremas, por lo que es importante mantenerla en un lugar con una temperatura constante. <br><br> Fertilización: La rúcula necesita un fertilizante equilibrado y rico en nutrientes. Se recomienda fertilizar una vez al mes, pero asegurándose de que el fertilizante esté específicamente diseñado para hojas. <br><br> Poda: La rúcula necesita una poda regular para mantener su forma y promover el crecimiento de nuevas hojas. Se recomienda podar las hojas muertas y las flores.'),
(23, 4, 2, 'Rosas', 'Rosa spp.', ' Las rosas son una planta que produce flores comestibles y ricas en nutrientes.', 'Rosas.jpeg', 'Cuidado: <br><br> Iluminación: Las rosas necesitan una iluminación moderada. La luz directa puede ser perjudicial para esta planta, por lo que es importante proporcionarle sombra parcial. <br><br> Riego: El riego debe ser regular, pero no excesivo. Se recomienda regar una vez a la semana, pero asegurándose de que el suelo esté húmedo pero no empapado. <br><br> Temperatura: La temperatura ideal es entre 10°C y 20°C. Las rosas no toleran temperaturas extremas, por lo que es importante mantenerlas en un lugar con una temperatura constante. <br><br> Fertilización: Las rosas necesitan un fertilizante equilibrado y rico en nutrientes. Se recomienda fertilizar una vez al mes, pero asegurándose de que el fertilizante esté específicamente diseñado para flores. <br><br> Poda: Las rosas necesitan una poda regular para mantener su forma y promover el crecimiento de nuevas flores. Se recomienda podar las flores muertas y las hojas.'),
(24, 4, 2, 'Girasol', 'Helianthus annuus', 'El girasol es una planta que produce flores comestibles y ricas en nutrientes.', 'Girasoles.jpeg', 'Cuidado<br><br>  Iluminación: El girasol necesita una iluminación moderada. La luz directa puede ser perjudicial para esta planta, por lo que es importante proporcionarle sombra parcial. <br><br>  Riego: El riego debe ser regular, pero no excesivo. Se recomienda regar una vez a la semana, pero asegurándose de que el suelo esté húmedo pero no empapado. <br><br>  Temperatura: La temperatura ideal es entre 10°C y 20°C. El girasol no tolera temperaturas extremas, por lo que es importante mantenerlo en un lugar con una temperatura constante. <br><br>  Fertilización: El girasol necesita un fertilizante equilibrado y rico en nutrientes. Se recomienda fertilizar una vez al mes, pero asegurándose de que el fertilizante esté específicamente diseñado para flores. <br><br>  Poda: El girasol necesita una poda regular para mantener su forma y promover el crecimiento de nuevas flores. Se recomienda podar las flores muertas y las hojas. <br><br>  Suelo: El girasol prefiere un suelo bien drenado y rico en nutrientes. Se recomienda agregar compost o estiércol al suelo para mejorar su fertilidad. <br><br>  Pestes y enfermedades: El girasol es susceptible a pestes y enfermedades como los pulgones, los ácaros y la roya. Se recomienda utilizar insecticidas y fungicidas específicos para controlar estas plagas. <br><br>  Consejos adicionales  El girasol es una planta anual, por lo que es importante sembrar nuevas semillas cada año para asegurar una buena producción de flores. <br><br>  El girasol puede crecer muy alto, por lo que es importante proporcionarle un soporte para que no se incline o se caiga. <br><br>  El girasol es una planta muy versátil y puede ser utilizado en una variedad de aplicaciones, como la producción de aceite, la alimentación de aves y la decoración de jardines.'),
(25, 15, 2, 'Sabila', 'Aloe vera', ' La sabila es una planta suculenta que produce hojas gruesas y carnosas que contienen un gel transparente con propiedades medicinales.', 'sabila.jpg', 'Cuidado: <br><br> Iluminación: La sabila prefiere la luz directa, pero puede tolerar la sombra parcial. <br><br> Riego: El riego debe ser moderado, ya que la sabila es susceptible a la pudrición si se riega en exceso. <br><br> Temperatura: La temperatura ideal es entre 15°C y 25°C. <br><br> Fertilización: La sabila no requiere fertilización frecuente, pero puede beneficiarse de un fertilizante equilibrado una vez al mes. <br><br> Poda: La sabila no requiere poda regular, pero se pueden eliminar las hojas muertas o dañadas. <br><br> Suelo: La sabila prefiere un suelo bien drenado y rico en nutrientes.'),
(26, 21, 2, 'Mandarina', ' Citrus reticulata', 'La mandarina es un árbol frutal que produce frutos pequeños y redondos con una piel fácil de pelar y un sabor dulce y ácido.', 'mandarina.jpeg', 'Cuidado: <br><br> Iluminación: La mandarina prefiere la luz directa y puede tolerar la sombra parcial. <br><br> Riego: El riego debe ser regular, pero no excesivo, ya que la mandarina es susceptible a la pudrición si se riega en exceso. <br><br> Temperatura: La temperatura ideal es entre 10°C y 25°C. <br><br> Fertilización: La mandarina requiere un fertilizante equilibrado y rico en nutrientes una vez al mes. <br><br> Poda: La mandarina requiere poda regular para mantener su forma y promover el crecimiento de nuevas ramas. <br><br> Suelo: La mandarina prefiere un suelo bien drenado y rico en nutrientes.'),
(27, 21, 2, 'Aguacate', 'Persea americana', ' El aguacate es un árbol frutal que produce frutos grandes y redondos con una piel verde y un sabor rico y cremoso.', 'aguacates.jpg', 'Cuidado: <br><br> Iluminación: El aguacate prefiere la luz directa y puede tolerar la sombra parcial. <br><br> Riego: El riego debe ser regular, pero no excesivo, ya que el aguacate es susceptible a la pudrición si se riega en exceso. <br><br> Temperatura: La temperatura ideal es entre 10°C y 25°C. <br><br> Fertilización: El aguacate requiere un fertilizante equilibrado y rico en nutrientes una vez al mes. <br><br> Poda: El aguacate requiere poda regular para mantener su forma y promover el crecimiento de nuevas ramas. <br><br> Suelo: El aguacate prefiere un suelo bien drenado y rico en nutrientes.'),
(28, 22, 1, 'Piña', 'Ananas comosus', ' La piña es una planta tropical que produce frutos grandes y redondos con una piel dura y un sabor dulce y ácido.', 'piña.jpg', 'Cuidado: <br><br> Iluminación: La piña prefiere la luz directa y puede tolerar la sombra parcial. <br><br> Riego: El riego debe ser regular, pero no excesivo, ya que la piña es susceptible a la pudrición si se riega en exceso. <br><br> Temperatura: La temperatura ideal es entre 20°C y 30°C. <br><br> Fertilización: La piña requiere un fertilizante equilibrado y rico en nutrientes una vez al mes. <br><br> Poda: La piña requiere poda regular para mantener su forma y promover el crecimiento de nuevas hojas. <br><br> Suelo: La piña prefiere un suelo bien drenado y rico en nutrientes.'),
(29, 2, 2, 'Pino', 'Pinus spp.', 'El pino es un árbol conífero que produce hojas en forma de agujas y conos que contienen semillas.', 'brandonpino.jpg', 'Cuidado: <br><br> Iluminación: El pino prefiere la luz directa y puede tolerar la sombra parcial. <br><br> Riego: El riego debe ser moderado, ya que el pino es susceptible a la pudrición si se riega en exceso. <br><br> Temperatura: La temperatura ideal es entre 10°C y 25°C. <br><br> Fertilización: El pino requiere un fertilizante equilibrado y rico en nutrientes una vez al mes. <br><br> Poda: El pino requiere poda regular para mantener su forma y promover el crecimiento de nuevas ramas. <br><br> Suelo: El pino prefiere un suelo bien drenado y rico en nutrientes.'),
(30, 21, 6, 'Mango', 'Mangifera indica', ' El mango es un árbol frutal que produce frutos grandes y redondos con una piel suave y un sabor dulce y jugoso.', 'mango.jpeg', 'Cuidado: <br><br> Iluminación: El mango prefiere la luz directa y puede tolerar la sombra parcial. <br><br> Riego: El riego debe ser regular, pero no excesivo, ya que el mango es susceptible a la pudrición si se riega en exceso. <br><br> Temperatura: La temperatura ideal es entre 20°C y 30°C. <br><br> Fertilización: El mango requiere un fertilizante equilibrado y rico en nutrientes una vez al mes. <br><br> Poda: El mango requiere poda regular para mantener su forma y promover el crecimiento de nuevas ramas. <br><br> Suelo: El mango prefiere un suelo bien drenado y rico en nutrientes.'),
(31, 3, 2, 'Mora', 'Rubus spp.', ' La mora es una planta trepadora que produce frutos pequeños y redondos con una piel suave y un sabor dulce y ácido.', 'mora.jpeg', 'Cuidado: <br><br> Iluminación: La mora prefiere la luz directa y puede tolerar la sombra parcial. <br><br> Riego: El riego debe ser regular, pero no excesivo, ya que la mora es susceptible a la pudrición si se riega en exceso. <br><br> Temperatura: La temperatura ideal es entre 10°C y 25°C. <br><br> Fertilización: La mora requiere un fertilizante equilibrado y rico en nutrientes una vez al mes. <br><br> Poda: La mora requiere poda regular para mantener su forma y promover el crecimiento de nuevas ramas. <br><br> Suelo: La mora prefiere un suelo bien drenado y rico en nutrientes.'),
(32, 23, 2, 'Papa', 'Solanum tuberosum', ' La papa es una planta tuberosa que produce tubérculos comestibles con una piel suave y un sabor dulce y nutrido.', 'francisco.jpg', 'Cuidado: <br><br> Iluminación: La papa prefiere la luz directa y puede tolerar la sombra parcial. <br><br> Riego: El riego debe ser regular, pero no excesivo, ya que la papa es susceptible a la pudrición si se riega en exceso. <br><br> Temperatura: La temperatura ideal es entre 10°C y 20°C. <br><br> Fertilización: La papa requiere un fertilizante equilibrado y rico en nutrientes una vez al mes. <br><br> Poda: La papa no requiere poda regular, pero se pueden eliminar las hojas muertas o dañadas. <br><br> Suelo: La papa prefiere un suelo bien drenado y rico en nutrientes.'),
(33, 8, 6, 'Palma de azúcar', 'Caryota urens', ' La palma de azúcar es una planta de gran tamaño que puede alcanzar hasta 15 metros de altura. Tiene hojas grandes y palmeadas que pueden medir hasta 3 metros de largo.', 'Caryota urens.jpg', 'Cuidado: <br><br> Iluminación: La palma de azúcar prefiere la luz directa y puede tolerar la sombra parcial. <br><br> Riego: El riego debe ser regular, pero no excesivo, ya que la palma de azúcar es susceptible a la pudrición si se riega en exceso. <br><br> Temperatura: La temperatura ideal es entre 20°C y 30°C. <br><br> Fertilización: La palma de azúcar requiere un fertilizante equilibrado y rico en nutrientes una vez al mes. <br><br> Poda: La palma de azúcar requiere poda regular para mantener su forma y promover el crecimiento de nuevas hojas. <br><br> Suelo: La palma de azúcar prefiere un suelo bien drenado y rico en nutrientes.'),
(34, 8, 6, ' Palma de lipstick', 'Cyrtostachys renda', ' La palma de lipstick es una planta de tamaño mediano que puede alcanzar hasta 6 metros de altura. Tiene hojas largas y estrechas que pueden medir hasta 2 metros de largo.', 'Cyrtostachys renda.png', 'Cuidado: <br><br> Iluminación: La palma de lipstick prefiere la luz directa y puede tolerar la sombra parcial. <br><br> Riego: El riego debe ser regular, pero no excesivo, ya que la palma de lipstick es susceptible a la pudrición si se riega en exceso. <br><br> Temperatura: La temperatura ideal es entre 20°C y 30°C. <br><br> Fertilización: La palma de lipstick requiere un fertilizante equilibrado y rico en nutrientes una vez al mes. <br><br> Poda: La palma de lipstick requiere poda regular para mantener su forma y promover el crecimiento de nuevas hojas. <br><br> Suelo: La palma de lipstick prefiere un suelo bien drenado y rico en nutrientes.'),
(35, 24, 6, ' Palma enana', 'Chamaerops humilis', 'La palma enana es una planta de tamaño pequeño que puede alcanzar hasta 2 metros de altura. Tiene hojas grandes y palmeadas que pueden medir hasta 1 metro de largo.', 'Chamaerops humilis.jpg', 'Cuidado: <br><br> Iluminación: La palma enana prefiere la luz directa y puede tolerar la sombra parcial. <br><br> Riego: El riego debe ser regular, pero no excesivo, ya que la palma enana es susceptible a la pudrición si se riega en exceso. <br><br> Temperatura: La temperatura ideal es entre 15°C y 25°C. <br><br> Fertilización: La palma enana requiere un fertilizante equilibrado y rico en nutrientes una vez al mes. <br><br> Poda: La palma enana requiere poda regular para mantener su forma y promover el crecimiento de nuevas hojas. <br><br> Suelo: La palma enana prefiere un suelo bien drenado y rico en nutrientes.'),
(36, 8, 6, 'Coco', 'Cocos nucifera', 'El coco es una planta de gran tamaño que puede alcanzar hasta 30 metros de altura. Tiene hojas grandes y palmeadas que pueden medir hasta 6 metros de largo.', 'Cocos nucifera.jpg', 'Cuidado: <br><br> Iluminación: El coco prefiere la luz directa y puede tolerar la sombra parcial. <br><br> Riego: El riego debe ser regular, pero no excesivo, ya que el coco es susceptible a la pudrición si se riega en exceso. <br><br> Temperatura: La temperatura ideal es entre 20°C y 30°C. <br><br> Fertilización: El coco requiere un fertilizante equilibrado y rico en nutrientes una vez al mes. <br><br> Poda: El coco requiere poda regular para mantener su forma y promover el crecimiento de nuevas hojas. <br><br> Suelo: El coco prefiere un suelo bien drenado y rico en nutrientes.'),
(37, 8, 6, 'Palma de parlor', ' Chamaedorea elegans', 'La palma de parlor es una planta de tamaño mediano que puede alcanzar hasta 4 metros de altura. Tiene hojas largas y estrechas que pueden medir hasta 2 metros de largo.', 'Chamaedorea-Elegans.jpg', 'Cuidado: <br><br> Iluminación: La palma de parlor prefiere la luz directa y puede tolerar la sombra parcial. <br><br> Riego: El riego debe ser regular, pero no excesivo, ya que la palma de parlor es susceptible a la pudrición si se riega en exceso. <br><br> Temperatura: La temperatura ideal es entre 20°C y 30°C. <br><br> Fertilización: La palma de parlor requiere un fertilizante equilibrado y rico en nutrientes una vez al mes. <br><br> Poda: La palma de parlor requiere poda regular para mantener su forma y promover el crecimiento de nuevas hojas. <br><br> Suelo: La palma de parlor prefiere un suelo bien drenado y rico en nutrientes.'),
(38, 8, 6, ' Palma de Kentia', ' Howea forsteriana', ' La palma de Kentia es una planta de tamaño mediano que puede alcanzar hasta 4 metros de altura. Tiene hojas largas y estrechas que pueden medir hasta 2 metros de largo.', 'palma.jpeg', 'Cuidado: <br><br> Iluminación: La palma de Kentia prefiere la luz indirecta y puede tolerar la sombra parcial. <br><br> Riego: El riego debe ser regular, pero no excesivo, ya que la palma de Kentia es susceptible a la pudrición si se riega en exceso. <br><br> Temperatura: La temperatura ideal es entre 20°C y 25°C. <br><br> Fertilización: La palma de Kentia requiere un fertilizante equilibrado y rico en nutrientes una vez al mes. <br><br> Poda: La palma de Kentia requiere poda regular para mantener su forma y promover el crecimiento de nuevas hojas. <br><br> Suelo: La palma de Kentia prefiere un suelo bien drenado y rico en nutrientes.'),
(39, 14, 6, ' Plátano', ' Musa acuminata', ' El plátano es una planta de tamaño grande que puede alcanzar hasta 6 metros de altura. Tiene hojas largas y estrechas que pueden medir hasta 2 metros de largo.', 'platano.jpg', 'Cuidado: <br><br> Iluminación: El plátano prefiere la luz directa y puede tolerar la sombra parcial. <br><br> Riego: El riego debe ser regular, pero no excesivo, ya que el plátano es susceptible a la pudrición si se riega en exceso. <br><br> Temperatura: La temperatura ideal es entre 20°C y 30°C. <br><br> Fertilización: El plátano requiere un fertilizante equilibrado y rico en nutrientes una vez al mes. <br><br> Poda: El plátano requiere poda regular para mantener su forma y promover el crecimiento de nuevas hojas. <br><br> Suelo: El plátano prefiere un suelo bien drenado y rico en nutrientes.'),
(40, 19, 6, 'Banano', ' Musa balbisiana', ' El banano es una planta de tamaño grande que puede alcanzar hasta 6 metros de altura. Tiene hojas largas y estrechas que pueden medir hasta 2 metros de largo.', 'banano.png', 'Cuidado: <br><br> Iluminación: El banano prefiere la luz directa y puede tolerar la sombra parcial. <br><br> Riego: El riego debe ser regular, pero no excesivo, ya que el banano es susceptible a la pudrición si se riega en exceso. <br><br> Temperatura: La temperatura ideal es entre 20°C y 30°C. <br><br> Fertilización: El banano requiere un fertilizante equilibrado y rico en nutrientes una vez al mes. <br><br> Poda: El banano requiere poda regular para mantener su forma y promover el crecimiento de nuevas hojas. <br><br> Suelo: El banano prefiere un suelo bien drenado y rico en nutrientes.'),
(41, 24, 2, 'Champiñones', 'Agaricus bisporus', ' Los champiñones son un tipo de hongo que crece en suelo rico en nutrientes. Pueden alcanzar hasta 10 cm de altura y tienen un sombrero redondo y estrecho.', 'Agaricus bisporus.jpg', 'Cuidado: <br><br> Iluminación: Los champiñones prefieren la oscuridad o la luz indirecta. <br><br> Riego: El riego debe ser regular, pero no excesivo, ya que los champiñones son susceptibles a la pudrición si se riegan en exceso. <br><br> Temperatura: La temperatura ideal es entre 10°C y 20°C. <br><br> Fertilización: Los champiñones requieren un suelo rico en nutrientes y un fertilizante equilibrado. <br><br> Poda: No se requiere poda regular, pero se debe eliminar cualquier hongo que esté dañado o enfermo. <br><br> Suelo: Los champiñones prefieren un suelo rico en nutrientes y con un pH entre 5,5 y 6,5.'),
(42, 19, 2, 'Pimentón', ' Capsicum annuum', 'El pimentón es una planta de tamaño mediano que puede alcanzar hasta 1 metro de altura. Tiene hojas largas y estrechas que pueden medir hasta 10 cm de largo.', 'pimenton-clasico.jpeg', 'Cuidado: <br><br> Iluminación: El pimentón prefiere la luz directa y puede tolerar la sombra parcial. <br><br> Riego: El riego debe ser regular, pero no excesivo, ya que el pimentón es susceptible a la pudrición si se riega en exceso. <br><br> Temperatura: La temperatura ideal es entre 15°C y 25°C. <br><br> Fertilización: El pimentón requiere un fertilizante equilibrado y rico en nutrientes una vez al mes. <br><br> Poda: El pimentón requiere poda regular para mantener su forma y promover el crecimiento de nuevas hojas. <br><br> Suelo: El pimentón prefiere un suelo bien drenado y rico en nutrientes.'),
(43, 4, 2, 'Claveles', ' Dianthus caryophyllus', 'Los claveles son una planta de tamaño mediano que puede alcanzar hasta 1 metro de altura. Tienen hojas largas y estrechas que pueden medir hasta 10 cm de largo.', 'claveles.jpg', 'Cuidado:  Iluminación: Los claveles prefieren la luz solar directa, pero también pueden tolerar la sombra parcial. Es importante proporcionarles al menos 4-6 horas de luz solar directa al día. Riego: Los claveles necesitan un riego regular, pero no excesivo. Es importante mantener el suelo húmedo, pero no encharcado. Temperatura: Los claveles prefieren temperaturas templadas, entre 15-25°C. No toleran bien las temperaturas extremas, ya sea muy calientes o muy frías. Suelo: Los claveles prefieren suelos bien drenados y ricos en materia orgánica. Es importante agregar compost o estiércol al suelo para mejorar su fertilidad. Fertilización: Los claveles necesitan una fertilización regular para mantener su crecimiento y producción de flores. Es importante utilizar un fertilizante equilibrado y seguir las instrucciones del fabricante. Poda: Los claveles necesitan una poda regular para mantener su forma y promover el crecimiento de nuevas flores. Es importante eliminar las flores muertas y las hojas dañadas. Consejos adicionales:  Los claveles son una planta perenne, lo que significa que pueden vivir varios años si se les proporciona el cuidado adecuado. Los claveles son una excelente opción para jardines de rocas o jardines de flores, ya que son fáciles de cuidar y pueden tolerar condiciones adversas. Los claveles también se pueden utilizar como planta de interior, siempre y cuando se les proporcione la iluminación y el cuidado adecuados.'),
(44, 20, 2, 'Cebolla de rama', 'Allium fistulosum', ' La cebolla de rama es una planta de tamaño mediano que puede alcanzar hasta 1 metro de altura. Tiene hojas largas y estrechas que pueden medir hasta 10 cm de largo.', 'Cebolla de rama.jpg', 'Cuidado: <br><br> Iluminación: La cebolla de rama prefiere la luz directa y puede tolerar la sombra parcial. <br><br> Riego: El riego debe ser regular, pero no excesivo, ya que la cebolla de rama es susceptible a la pudrición si se riega en exceso. <br><br> Temperatura: La temperatura ideal es entre 10°C y 20°C. <br><br> Fertilización: La cebolla de rama requiere un fertilizante equilibrado y rico en nutrientes una vez al mes. <br><br> Poda: La cebolla de rama requiere poda regular para mantener su forma y promover el crecimiento de nuevas hojas. <br><br> Suelo: La cebolla de rama prefiere un suelo bien drenado y rico en nutrientes.');
INSERT INTO `planta` (`idplantas`, `idtipoplanta`, `idtipoclima`, `nombre`, `nombrecientifico`, `descripcion`, `foto`, `metodosiembra`) VALUES
(57, 6, 6, 'Basil', 'Ocimum basilicum', '<b>Descripción:</b> El Basil es una planta aromática con hojas verdes brillantes y flores blancas. Originaria de India y África, se utiliza como condimento en la cocina y tiene propiedades medicinales.', 'Basil.jpeg', '<b>Método de Siembra:</b> Cuidado: <br><br> Iluminación: El Basil prefiere la luz directa y puede tolerar la sombra parcial. <br><br> Riego: El riego debe ser regular, pero no excesivo, ya que el Basil es susceptible a la pudrición si se riega en exceso. <br><br> Temperatura: La temperatura ideal es entre 15°C y 25°C. <br><br> Fertilización: El Basil requiere un fertilizante equilibrado y rico en nutrientes una vez al mes. <br><br> Poda: El Basil requiere poda regular para mantener su forma y promover el crecimiento de nuevas hojas. <br><br> Suelo: El Basil prefiere un suelo bien drenado y rico en nutrientes. <br><br> Plagas: El Basil es susceptible a plagas como áfidos, trips y cochinillas. Para alejarlas, se puede utilizar insecticidas naturales como el jabón insecticida o aceite de neem.'),
(58, 5, 10, 'Cactus Saguaro', 'Carnegiea gigantea', '<b>Lugar de Origen:</b> Desiertos del suroeste de EE. UU. <b>Descripción:</b> <br><br> El saguaro es un cactus icónico con una altura que puede alcanzar hasta 15 metros y una vida de más de 150 años. Sus brazos se desarrollan con la edad y produce flores blancas en primavera.', 'carnegiea gigantea.jpeg', '<b>Método de Siembra:</b> <br><br> Cuidado: <br><br>  Iluminación: Requiere luz solar plena. <br><br> Riego: Riego escaso, principalmente en la temporada de crecimiento. <br><br> Temperatura: Ideal entre 20°C y 40°C. <br><br> Fertilización: Fertilizante para cactus en primavera. <br><br> Poda: No requiere poda, pero eliminar ramas secas es beneficioso. <br><br> Suelo: Suelo arenoso y bien drenado. <br><br> <b>Plagas:</b> Pulgones y cochinillas. Insecticida natural: Infusión de ajo o jabón insecticida diluido.'),
(59, 5, 8, 'Cactus Barril', 'Ferocactus spp.', '<b>Lugar de Origen:</b> Regiones desérticas de América del Norte <b>Descripción:</b> <br><br> Este cactus tiene una forma redondeada y puede crecer hasta 1 metro de altura. Sus espinas son largas y prominentes, y florece en tonos amarillos o rojos.', 'Ferocactus spp.jpeg', '<b>Método de Siembra:</b> <br><br> Cuidado: <br><br>  Iluminación: Necesita luz solar directa. <br><br> Riego: Moderado; dejar secar el sustrato entre riegos. <br><br> Temperatura: Ideal entre 15°C y 30°C. <br><br> Fertilización: Fertilizante para suculentas en la primavera. <br><br> Poda: No requiere poda, pero se pueden quitar espinas muertas. <br><br> Suelo: Suelo arenoso y bien drenado. <br><br> <b>Plagas:</b> Cochinillas y pulgones. Insecticida natural: Mezcla de agua con jabón para aplicar sobre las hojas.'),
(60, 15, 6, 'Cactus de Navidad', 'Schlumbergera spp.', '<b>Lugar de Origen:</b> Selvas tropicales de Brasil <b>Descripción:</b> <br><br> Este cactus tiene segmentos planos y produce flores vibrantes en invierno, típicamente en colores rosa, rojo o blanco. Es popular como planta de interior.', 'Schlumbergera spp.jpeg', '<b>Método de Siembra:</b> <br><br> Cuidado: <br><br>  Iluminación: Prefiere luz indirecta brillante. <br><br> Riego: Riego regular, manteniendo el sustrato ligeramente húmedo. <br><br> Temperatura: Ideal entre 15°C y 25°C. <br><br> Fertilización: Fertilizante para suculentas durante el crecimiento activo. <br><br> Poda: Podar después de la floración para mantener la forma. <br><br> Suelo: Mezcla para suculentas que drene bien. <br><br> <b>Plagas:</b> Pulgones y ácaros. Insecticida natural: Solución de agua y aceite de neem para rociar.'),
(61, 15, 8, 'Cactus Lóbulo', 'Opuntia spp', '<b>Lugar de Origen:</b> América del Norte y del Sur <b>Descripción:</b> <br><br> Conocido también como nopal, este cactus tiene segmentos planos y puede producir flores amarillas y frutos comestibles.', 'Opuntia spp.jpeg', '<b>Método de Siembra:</b> <br><br> Cuidado: <br><br>  Iluminación: Necesita luz solar directa. <br><br> Riego: Riego moderado; permitir que el sustrato se seque entre riegos. <br><br> Temperatura: Ideal entre 15°C y 30°C. <br><br> Fertilización: Fertilizante equilibrado en primavera. <br><br> Poda: Retirar segmentos muertos o dañados. <br><br> Suelo: Suelo arenoso y bien drenado. <br><br> <b>Plagas:</b> Cochinillas y pulgones. Insecticida natural: Infusión de ajo para rociar sobre las hojas.'),
(62, 15, 8, 'Cactus de Fuego', 'Echinopsis spp', '<b>Lugar de Origen:</b> América del Sur <b>Descripción:</b> <br><br> Este cactus es conocido por sus flores brillantes y vibrantes que suelen florecer en primavera y verano.', 'Echinopsis spp.jpeg', '<b>Método de Siembra:</b> <br><br> Cuidado: <br><br>  Iluminación: Prefiere luz solar directa. <br><br> Riego: Riego escaso; dejar secar entre riegos. <br><br> Temperatura: Ideal entre 20°C y 30°C. <br><br> Fertilización: Fertilizante para cactus en primavera. <br><br> Poda: No requiere poda, pero se pueden quitar flores marchitas. <br><br> Suelo: Suelo arenoso y bien drenado. <br><br> <b>Plagas:</b> Pulgones y cochinillas. Insecticida natural: Mezcla de agua y jabón insecticida para rociar.'),
(63, 26, 2, 'Roble', 'Quercus spp', '<b>Lugar de Origen:</b> Regiones templadas de América, Europa y Asia <b>Descripción:</b> <br><br> Árbol de gran tamaño con hojas lobuladas y frutos en forma de bellota. Es conocido por su durabilidad y se usa en muebles y pisos.', 'Quercus spp.jpeg', '<b>Método de Siembra:</b> <br><br> Cuidado: <br><br>  Iluminación: Prefiere pleno sol. <br><br> Riego: Moderado; mantener el suelo húmedo en el establecimiento. <br><br> Temperatura: Ideal entre 10°C y 30°C. <br><br> Fertilización: Fertilizante equilibrado en primavera. <br><br> Poda: Poda para dar forma y eliminar ramas muertas. <br><br> Suelo: Suelo bien drenado y rico en nutrientes. <br><br> <b>Plagas:</b> Gusanos de la corteza y escarabajos. Insecticida natural: Infusión de ajo para rociar.'),
(65, 26, 2, 'Álamo', 'Populus spp', '<b>Lugar de Origen:</b> Regiones templadas de todo el mundo <b>Descripción:</b> <br><br> Árbol de crecimiento rápido, con hojas grandes y una corteza suave. Se utiliza en la producción de papel y madera.', 'Populus spp.jpeg', '<b>Método de Siembra:</b> <br><br> Cuidado: <br><br>  Iluminación: Prefiere pleno sol. <br><br> Riego: Requiere riego regular, especialmente en el establecimiento. <br><br> Temperatura: Ideal entre 15°C y 25°C. <br><br> Fertilización: Fertilizante equilibrado en primavera. <br><br> Poda: Poda para dar forma y eliminar ramas dañadas. <br><br> Suelo: Suelo húmedo y bien drenado. <br><br> <b>Plagas:</b> Pulgones y orugas. Insecticida natural: Solución de agua y aceite de neem.'),
(66, 14, 2, ' Lavanda', 'Lavandula spp', '<b>Lugar de Origen:</b> Región mediterránea <b>Descripción:</b> <br><br> Arbusto aromático conocido por sus flores moradas y su uso en perfumería y aromaterapia.', 'Lavandula spp.jpeg', '<b>Método de Siembra:</b> <br><br> Cuidado: <br><br>  Iluminación: Necesita luz solar plena. <br><br> Riego: Moderado; tolera la sequía. <br><br> Temperatura: Ideal entre 15°C y 25°C. <br><br> Fertilización: Fertilizante bajo en nitrógeno una vez al año. <br><br> Poda: Poda después de la floración para mantener la forma. <br><br> Suelo: Suelo bien drenado y arenoso. <br><br> <b>Plagas:</b> Pulgones y mosca blanca. Insecticida natural: Infusión de ajo.'),
(67, 14, 6, 'Hibisco', 'Hibiscus rosa-sinensis', '<b>Lugar de Origen:</b> Regiones tropicales de Asia <b>Descripción:</b> <br><br> Arbusto ornamental con grandes flores coloridas. Se usa en decoración y como planta de jardín.', 'Hibisco.jpg', '<b>Método de Siembra:</b> <br><br> Cuidado: <br><br>  Iluminación: Prefiere luz solar directa. <br><br> Riego: Riego regular; mantener el sustrato húmedo. <br><br> Temperatura: Ideal entre 20°C y 30°C. <br><br> Fertilización: Fertilizante líquido cada 2-4 semanas. <br><br> Poda: Poda para dar forma y eliminar flores marchitas. <br><br> Suelo: Suelo bien drenado y rico en nutrientes. <br><br> <b>Plagas:</b> Pulgones y cochinillas. Insecticida natural: Solución de agua y jabón insecticida.');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `plantasfav`
--

CREATE TABLE `plantasfav` (
  `idplantasfav` int(11) NOT NULL,
  `idplanta` int(11) NOT NULL,
  `idusuario` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `plantasfav`
--

INSERT INTO `plantasfav` (`idplantasfav`, `idplanta`, `idusuario`) VALUES
(17, 6, 9),
(11, 23, 4),
(14, 24, 4),
(12, 35, 4),
(13, 37, 4),
(10, 38, 4),
(9, 48, 27),
(8, 50, 9);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipoclima`
--

CREATE TABLE `tipoclima` (
  `idtipoclima` int(11) NOT NULL,
  `descripciontipoclima` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tipoclima`
--

INSERT INTO `tipoclima` (`idtipoclima`, `descripciontipoclima`) VALUES
(1, 'Calido'),
(2, 'Templado'),
(3, 'Frio'),
(4, 'Humedo'),
(5, 'Seco'),
(6, 'Tropical'),
(8, 'Desértico'),
(9, 'Subtropical'),
(10, 'Cactus gigante');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipodocumento`
--

CREATE TABLE `tipodocumento` (
  `idtipodoc` int(11) NOT NULL,
  `descripciontipodoc` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tipodocumento`
--

INSERT INTO `tipodocumento` (`idtipodoc`, `descripciontipodoc`) VALUES
(1, 'cedula'),
(2, 'tarjeta de identidad'),
(8, 'Pasaporte'),
(11, 'Cedula de extranjería');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tiposplanta`
--

CREATE TABLE `tiposplanta` (
  `idtipoplanta` int(11) NOT NULL,
  `descripciontipoplanta` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tiposplanta`
--

INSERT INTO `tiposplanta` (`idtipoplanta`, `descripciontipoplanta`) VALUES
(1, 'Arbusto'),
(2, 'Arbol'),
(3, 'Enredadera'),
(4, 'Flor'),
(5, 'Cactus'),
(6, 'Hierbas'),
(7, 'Plantas sin flores'),
(8, 'Palmera'),
(9, 'Xerófita'),
(10, 'Hidrófita'),
(11, 'Halófila'),
(12, 'Anuales'),
(13, 'Bienales'),
(14, 'Perennes'),
(15, 'Suculentas'),
(16, 'Helechos'),
(17, 'Higuerones'),
(18, 'Hoja'),
(19, 'Fruta'),
(20, 'Raíz'),
(21, 'Árbol frutal'),
(22, 'Planta tropical'),
(23, 'Tuberculo'),
(24, 'Hongo'),
(26, 'Árbol caducifolio'),
(27, 'Árbol caducifolio'),
(28, ''),
(29, 'Árbol caducifolio');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipousuario`
--

CREATE TABLE `tipousuario` (
  `idtipousuario` int(11) NOT NULL,
  `descripciontipousuario` varchar(45) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tipousuario`
--

INSERT INTO `tipousuario` (`idtipousuario`, `descripciontipousuario`) VALUES
(1, 'Administrador'),
(2, 'Usuario');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `idusuario` int(11) NOT NULL,
  `idtipodoc` int(11) NOT NULL,
  `idtipousuario` int(11) NOT NULL,
  `identificacion` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `apellido` varchar(50) NOT NULL,
  `fechas` timestamp NOT NULL DEFAULT current_timestamp(),
  `clave` varchar(50) NOT NULL,
  `numero` varchar(15) NOT NULL,
  `correo` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`idusuario`, `idtipodoc`, `idtipousuario`, `identificacion`, `name`, `apellido`, `fechas`, `clave`, `numero`, `correo`) VALUES
(4, 1, 2, 33816156, 'carlos estratega', 'goodman', '2024-05-23 19:05:37', '1111', '952878949637', 'johansonsxcarlet@gamil.com'),
(9, 2, 1, 1138098768, 'JAXOF', 'Programer', '0000-00-00 00:00:00', '12345', '89123913291498u', 'jj@gmail.com'),
(10, 1, 1, 2147483647, 'fhddyj', 'btrbyrvyr', '2024-09-14 01:02:51', 'fucking life', '23435388', 'kkkllj@gmail.cum'),
(11, 2, 2, 2147483647, 'Pepita', 'perez', '2024-09-14 01:05:35', '2323', '5567635356654', 'Pepitape@gmail.com'),
(12, 1, 1, 2147483647, 'Pepito', 'perez', '2024-09-14 01:07:01', '2222', '678387467409', 'Pepitope@gmail.com'),
(14, 1, 2, 114563355, 'Valentina', 'Parrado Ramirez', '2024-09-14 01:32:30', '1601', '3218346468', 'Valeparrado@gmail.com'),
(15, 2, 2, 1236666458, 'Kevin', 'Urbiñez Granados', '2024-09-14 01:33:35', 'cr7GOD', '3215684783', 'Kevinur@gmail.com'),
(16, 1, 2, 1345554079, 'Brandon', 'Pino Ortiz', '2024-09-14 01:34:51', 'Milucha', '3217760899', 'Brandonpinoor@gmail.com'),
(17, 1, 2, 1145676881, 'Andres Camilo ', 'Hidalgo Yandel', '2024-09-14 01:36:47', 'Subtronix', '3213449028', 'Andreshidalgo@gmail.com'),
(18, 2, 1, 2147483647, 'Nicolas', 'Duque ocampo', '2024-09-14 01:38:31', 'Lacabra', '32187567366', 'Nicoduque@gmail.com'),
(19, 2, 2, 2147483647, 'Mariana', 'Cardona Arboleda', '2024-09-14 01:41:07', '0708', '3215648850', 'Mariarboleda@gmail.com'),
(20, 2, 1, 2147483647, 'Tulio', 'Peugeot Mbappe', '2024-09-14 01:42:28', '2022', '32156664765', 'mbappe@gmail.com'),
(21, 2, 2, 2147483647, 'Samuel', 'Cardona Guerra', '2024-09-14 01:44:29', 'Samu16', '3215664555', 'Samucard@gmail.com'),
(22, 2, 1, 2147483647, 'Mauricio', 'Ardila Perdomo', '2024-09-14 01:47:18', '2007', '3215645667', 'Mauper@gmail.com'),
(23, 2, 1, 2147483647, 'Marly Julieth', 'Durán Palomares', '2024-09-14 01:49:26', '078821', '3188905636', 'Julieth87@gmail.com'),
(24, 11, 2, 2147483647, 'Gilberto', 'Villareal Durán', '2024-09-20 22:22:36', 'Gil12345', '3214556475777', 'Gilberto@gmail.com'),
(25, 1, 2, 2147483647, 'Hernesto', 'villagran Duarte', '2024-09-20 22:25:21', 'Hernesto XDDDDD', '234353664636236', 'Hernest@gmail.com'),
(26, 2, 1, 2147483647, 'Hermes', 'perez', '2024-09-21 17:47:45', 'HermesGodofwar', '32145556774', 'Hermetico@gmail.com'),
(27, 1, 2, 9, 'Jim Miller', 'Miller', '2024-09-27 12:02:44', 'Miller Gaming', '23435388', 'MillerGamin@unatco.cz');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `cuidados`
--
ALTER TABLE `cuidados`
  ADD PRIMARY KEY (`idcuidado`);

--
-- Indices de la tabla `cuidadosplanta`
--
ALTER TABLE `cuidadosplanta`
  ADD PRIMARY KEY (`idcuidadosplanta`),
  ADD UNIQUE KEY `idcuidado` (`idcuidado`,`idplanta`),
  ADD KEY `idplanta` (`idplanta`);

--
-- Indices de la tabla `planta`
--
ALTER TABLE `planta`
  ADD PRIMARY KEY (`idplantas`),
  ADD KEY `fk_idtipoplanta` (`idtipoplanta`),
  ADD KEY `fk_idtipoclima` (`idtipoclima`);

--
-- Indices de la tabla `plantasfav`
--
ALTER TABLE `plantasfav`
  ADD PRIMARY KEY (`idplantasfav`),
  ADD KEY `idplanta` (`idplanta`,`idusuario`),
  ADD KEY `idusuario` (`idusuario`);

--
-- Indices de la tabla `tipoclima`
--
ALTER TABLE `tipoclima`
  ADD PRIMARY KEY (`idtipoclima`);

--
-- Indices de la tabla `tipodocumento`
--
ALTER TABLE `tipodocumento`
  ADD PRIMARY KEY (`idtipodoc`);

--
-- Indices de la tabla `tiposplanta`
--
ALTER TABLE `tiposplanta`
  ADD PRIMARY KEY (`idtipoplanta`);

--
-- Indices de la tabla `tipousuario`
--
ALTER TABLE `tipousuario`
  ADD PRIMARY KEY (`idtipousuario`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`idusuario`),
  ADD KEY `idtipodoc` (`idtipodoc`,`idtipousuario`),
  ADD KEY `idtipousuario` (`idtipousuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `cuidados`
--
ALTER TABLE `cuidados`
  MODIFY `idcuidado` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT de la tabla `cuidadosplanta`
--
ALTER TABLE `cuidadosplanta`
  MODIFY `idcuidadosplanta` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `planta`
--
ALTER TABLE `planta`
  MODIFY `idplantas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT de la tabla `plantasfav`
--
ALTER TABLE `plantasfav`
  MODIFY `idplantasfav` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT de la tabla `tipoclima`
--
ALTER TABLE `tipoclima`
  MODIFY `idtipoclima` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `tipodocumento`
--
ALTER TABLE `tipodocumento`
  MODIFY `idtipodoc` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `tiposplanta`
--
ALTER TABLE `tiposplanta`
  MODIFY `idtipoplanta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT de la tabla `tipousuario`
--
ALTER TABLE `tipousuario`
  MODIFY `idtipousuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `idusuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `cuidadosplanta`
--
ALTER TABLE `cuidadosplanta`
  ADD CONSTRAINT `cuidadosplanta_ibfk_1` FOREIGN KEY (`idcuidado`) REFERENCES `cuidados` (`idcuidado`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `planta`
--
ALTER TABLE `planta`
  ADD CONSTRAINT `fk_idtipoclima` FOREIGN KEY (`idtipoclima`) REFERENCES `tipoclima` (`idtipoclima`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_idtipoplanta` FOREIGN KEY (`idtipoplanta`) REFERENCES `tiposplanta` (`idtipoplanta`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `plantasfav`
--
ALTER TABLE `plantasfav`
  ADD CONSTRAINT `plantasfav_ibfk_1` FOREIGN KEY (`idusuario`) REFERENCES `usuario` (`idusuario`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
