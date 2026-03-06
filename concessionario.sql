-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Creato il: Mar 06, 2026 alle 18:17
-- Versione del server: 10.4.32-MariaDB
-- Versione PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `concessionario`
--

-- --------------------------------------------------------

--
-- Struttura della tabella `automobili`
--

CREATE TABLE `automobili` (
  `id` int(11) NOT NULL,
  `marca` varchar(50) NOT NULL,
  `modello` varchar(50) NOT NULL,
  `anno_immatricolazione` varchar(50) NOT NULL,
  `colore` varchar(50) NOT NULL,
  `chilometraggio` double NOT NULL,
  `prezzo` double NOT NULL,
  `tipo_alimentazione` enum('benzina','diesel','ibrida','elettrica') NOT NULL,
  `tipo` enum('berlina','suv','station vegon','coupe') NOT NULL,
  `stato` enum('disponibile','venduta','in arrivo') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `automobili`
--

INSERT INTO `automobili` (`id`, `marca`, `modello`, `anno_immatricolazione`, `colore`, `chilometraggio`, `prezzo`, `tipo_alimentazione`, `tipo`, `stato`) VALUES
(1, 'Fiat', 'Panda', '2019', 'Bianco', 45000, 8500, 'benzina', 'berlina', 'venduta'),
(2, 'Alfa Romeo', 'Stelvio', '2021', 'Rosso Alfa', 25000, 38000, 'diesel', 'suv', 'venduta'),
(3, 'Audi', 'A4 Avant', '2018', 'Nero', 89000, 22500, 'diesel', 'station vegon', 'venduta'),
(4, 'Tesla', 'Model 3', '2022', 'Blu', 15000, 42000, 'elettrica', 'berlina', 'disponibile'),
(5, 'BMW', 'X5', '2020', 'Grigio Scuro', 60000, 55000, 'ibrida', 'suv', 'venduta'),
(6, 'Toyota', 'Yaris', '2021', 'Bianco Perla', 30000, 16000, 'ibrida', 'berlina', 'venduta'),
(7, 'Jeep', 'Renegade', '2019', 'Arancione', 55000, 19500, 'diesel', 'suv', 'disponibile'),
(8, 'Mercedes', 'Classe C Coupe', '2017', 'Argento', 95000, 28000, 'benzina', 'coupe', 'venduta'),
(9, 'Volkswagen', 'Golf 8', '2020', 'Blu Notte', 40000, 21000, 'benzina', 'berlina', 'in arrivo'),
(10, 'Ford', 'Puma', '2022', 'Rosso', 12000, 24000, 'ibrida', 'suv', 'venduta'),
(11, 'Peugeot', '208', '2023', 'Giallo', 5000, 18500, 'benzina', 'berlina', 'disponibile'),
(12, 'Renault', 'Clio', '2018', 'Nero', 70000, 11000, 'diesel', 'berlina', 'venduta'),
(13, 'Audi', 'Q3', '2021', 'Grigio Daytona', 35000, 39000, 'diesel', 'suv', 'disponibile'),
(14, 'Smart', 'EQ Fortwo', '2020', 'Nero/Bianco', 20000, 14500, 'elettrica', 'berlina', 'venduta'),
(15, 'Porsche', 'Macan', '2019', 'Blu', 58000, 62000, 'benzina', 'suv', 'in arrivo'),
(16, 'Lancia', 'Ypsilon', '2021', 'Avorio', 28000, 12500, 'ibrida', 'berlina', 'disponibile'),
(17, 'Volvo', 'V60', '2018', 'Bianco', 110000, 20000, 'diesel', 'station vegon', 'venduta'),
(18, 'Mazda', 'MX-5', '2016', 'Rosso', 65000, 18000, 'benzina', 'coupe', 'disponibile'),
(19, 'Nissan', 'Qashqai', '2019', 'Nero', 52000, 19000, 'diesel', 'suv', 'venduta'),
(20, 'Hyundai', 'Tucson', '2022', 'Grigio', 18000, 29000, 'ibrida', 'suv', 'disponibile'),
(21, 'Ferrari', 'Roma', '2023', 'Argento Nurburgring', 2000, 215000, 'benzina', 'coupe', 'in arrivo'),
(22, 'Dacia', 'Duster', '2020', 'Arancione', 45000, 13500, '', 'suv', 'disponibile'),
(23, 'Mini', 'Cooper SE', '2021', 'Verde British', 22000, 26000, 'elettrica', 'berlina', 'venduta');

-- --------------------------------------------------------

--
-- Struttura della tabella `clienti`
--

CREATE TABLE `clienti` (
  `id` int(11) NOT NULL,
  `nome` varchar(50) NOT NULL,
  `cognome` varchar(50) NOT NULL,
  `codice_fiscale` varchar(16) NOT NULL,
  `data_nascita` date NOT NULL,
  `telefono` varchar(15) DEFAULT NULL,
  `email` varchar(50) NOT NULL,
  `indirizzo` varchar(50) NOT NULL,
  `tipo_cliente` enum('privato','azienda') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `clienti`
--

INSERT INTO `clienti` (`id`, `nome`, `cognome`, `codice_fiscale`, `data_nascita`, `telefono`, `email`, `indirizzo`, `tipo_cliente`) VALUES
(1, 'Mario', 'Rossi', 'RSSMRA80A01H501U', '1980-01-01', '3331234567', 'mario.rossi@email.it', 'Via Roma 10, Milano', 'privato'),
(2, 'Luca', 'Bianchi', 'BNCLCU75B12F205Z', '1975-02-12', '3339876543', 'luca.bianchi@email.com', 'Corso Italia 20, Roma', 'privato'),
(3, 'Giulia', 'Verdi', 'VRDGLI90C55L219K', '1990-03-15', '3201122334', 'giulia.verdi@email.it', 'Piazza Duomo 5, Torino', 'privato'),
(4, 'Tech Solutions', 'SRL', '01234567891', '2010-05-20', '021234567', 'info@techsolutions.it', 'Via Innovazione 1, Milano', 'azienda'),
(5, 'Francesco', 'Neri', 'NRIFNC85D20A944P', '1985-04-20', '3475566778', 'francesco.neri@libero.it', 'Viale dei Pini 8, Napoli', 'privato'),
(6, 'Elena', 'Gialli', 'GLLLNE95E60D612X', '1995-05-30', '3389900112', 'elena.gialli@gmail.com', 'Via Garibaldi 33, Firenze', 'privato'),
(7, 'Trasporti Veloci', 'SPA', '09876543210', '2005-09-10', '069876543', 'amm@trasportiveloci.com', 'Zona Industriale 4, Bologna', 'azienda'),
(8, 'Alessandro', 'Ferrari', 'FRRLSN82F15G478Q', '1982-06-15', '3923344556', 'alex.ferrari@hotmail.com', 'Via Dante 12, Verona', 'privato'),
(9, 'Maria', 'Esposito', 'SPSMRA78G45F839W', '1978-07-25', '3312233445', 'maria.esposito@virgilio.it', 'Corso Umberto 90, Palermo', 'privato'),
(10, 'Roberto', 'Rizzo', 'RZZRRT60H10C351J', '1960-08-10', '3407788990', 'roberto.rizzo@email.it', 'Via Mazzini 4, Bari', 'privato'),
(11, 'Green Energy', 'SCARL', '11223344556', '2018-01-15', '011223344', 'contact@greenenergy.eu', 'Via del Sole 2, Padova', 'azienda'),
(12, 'Sara', 'Lombardi', 'LMBSRA88I52E472Y', '1988-09-12', '3490011223', 'sara.lombardi@gmail.com', 'Via Venezia 15, Trieste', 'privato'),
(13, 'Davide', 'Moretti', 'MRTDDV92L18H501A', '1992-10-18', '3356677889', 'davide.moretti@email.com', 'Piazza della Libertà 7, Genova', 'privato'),
(14, 'Chiara', 'Romano', 'RMNCHR84M65D969S', '1984-11-25', '3284455667', 'chiara.romano@outlook.it', 'Via dei Fiori 22, Catania', 'privato'),
(15, 'Edilizia Moderna', 'SAS', '05566778899', '2000-03-30', '055123456', 'ufficio@ediliziamoderna.it', 'Viale Europa 100, Firenze', 'azienda'),
(16, 'Stefano', 'Conte', 'CNTSFN73A15L736V', '1973-01-15', '3938899001', 'stefano.conte@email.it', 'Via Leopardi 6, Ancona', 'privato'),
(17, 'Laura', 'De Luca', 'DLCLRA91B58F205M', '1991-02-28', '3345566778', 'laura.deluca@gmail.com', 'Corso Cavour 50, Perugia', 'privato'),
(18, 'Marco', 'Santoro', 'SNTMRC86C22A089P', '1986-03-22', '3481122339', 'marco.santoro@libero.it', 'Via Manzoni 18, Cagliari', 'privato'),
(20, 'Valentina', 'Marini', 'MRNVNT96D60H501T', '1996-04-10', '3293344551', 'vale.marini@email.com', 'Piazza S. Marco 3, Venezia', 'privato'),
(21, 'Giovanni', 'Greco', 'GRCGNN55E15L219R', '1955-05-15', '3382233441', 'giovanni.greco@email.it', 'Via Appia 99, Roma', 'privato'),
(22, 'Simona', 'Gallo', 'GLLSMN89F62F839U', '1989-06-22', '3467788992', 'simona.gallo@hotmail.it', 'Viale Kennedy 12, Pescara', 'privato');

-- --------------------------------------------------------

--
-- Struttura della tabella `utenti`
--

CREATE TABLE `utenti` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL COMMENT 'Qui salveremo l''hash della password',
  `ruolo` enum('admin','normale') NOT NULL DEFAULT 'normale'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `utenti`
--

INSERT INTO `utenti` (`id`, `username`, `password`, `ruolo`) VALUES
(1, 'lori_lancioni', '$2y$10$SKJ4uzgt9/FdJgPNXFu3DOJvGsigvI0/5TlfZqnRayf8GiRsseLKy', 'admin'),
(7, 'utentead', '$2y$10$IS25xG92VqfXvJZyJqBfDO1LFyH3535zg66RcxzKLgX.sGO1Gn25a', 'admin'),
(9, 'utente1', '$2y$10$SJ.173.2E6f7/jms9SIsMO8cj7HaLT.UIGtrPbh7a30w4FJWZsiqK', 'normale');

-- --------------------------------------------------------

--
-- Struttura della tabella `vendite`
--

CREATE TABLE `vendite` (
  `id` int(11) NOT NULL,
  `id_automobile` int(11) NOT NULL,
  `id_cliente` int(11) NOT NULL,
  `data_vendita` date NOT NULL,
  `prezzo_finale` double NOT NULL,
  `metodo_pagamento` enum('contanti','finanziamneto','permuta') NOT NULL,
  `venditore_responsabile` varchar(50) NOT NULL,
  `note_aggiuntive` varchar(500) NOT NULL,
  `stato_contratto` enum('firmato','in attesa','annullato') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `vendite`
--

INSERT INTO `vendite` (`id`, `id_automobile`, `id_cliente`, `data_vendita`, `prezzo_finale`, `metodo_pagamento`, `venditore_responsabile`, `note_aggiuntive`, `stato_contratto`) VALUES
(1, 1, 1, '2025-01-15', 8300, 'contanti', 'Paolo Verdi', 'Sconto applicato per pagamento immediato', 'firmato'),
(2, 2, 4, '2025-02-10', 37500, 'finanziamneto', 'Luca Neri', 'Finanziamento aziendale 36 mesi', 'firmato'),
(3, 3, 2, '2024-11-20', 22000, 'finanziamneto', 'Paolo Verdi', 'Inclusi 2 tagliandi omaggio', 'firmato'),
(4, 5, 7, '2024-12-05', 54000, 'finanziamneto', 'Marco Rossi', 'Leasing per direttivo aziendale', 'firmato'),
(5, 6, 3, '2025-03-01', 15800, 'permuta', 'Sara Blu', 'Ritiro usato Fiat Punto (valore 2000)', 'firmato'),
(6, 8, 5, '2024-10-15', 27500, 'contanti', 'Luca Neri', 'Nessuna nota', 'firmato'),
(7, 10, 6, '2025-01-20', 23500, 'finanziamneto', 'Paolo Verdi', 'Anticipo 5000 euro', 'firmato'),
(8, 12, 8, '2024-09-10', 10500, 'contanti', 'Sara Blu', 'Auto per neopatentato', 'firmato'),
(9, 14, 11, '2025-02-28', 14000, 'finanziamneto', 'Marco Rossi', 'Flotta green aziendale', 'firmato'),
(10, 17, 9, '2024-12-12', 19500, 'permuta', 'Luca Neri', 'Permuta parziale con moto', 'firmato'),
(11, 19, 10, '2025-01-05', 18800, 'finanziamneto', 'Sara Blu', 'Finanziamento tasso zero promozionale', 'firmato'),
(12, 23, 12, '2025-03-10', 25500, 'contanti', 'Paolo Verdi', 'Installazione wallbox inclusa', 'firmato'),
(13, 13, 13, '2025-04-01', 39000, 'finanziamneto', 'Marco Rossi', 'Cliente interessato, attesa approvazione finanziaria', 'in attesa'),
(14, 9, 14, '2025-04-05', 21000, 'contanti', 'Luca Neri', 'Auto in arrivo, prenotata', 'in attesa'),
(16, 4, 15, '2024-12-20', 42000, 'finanziamneto', 'Sara Blu', 'Annullato per mancata approvazione leasing', 'annullato'),
(17, 16, 16, '2025-02-15', 12500, 'permuta', 'Marco Rossi', 'Annullato, cliente ha cambiato idea', 'annullato'),
(18, 18, 17, '2025-03-20', 17500, 'contanti', 'Luca Neri', 'Trattativa in corso', 'in attesa'),
(19, 21, 18, '2025-04-15', 215000, 'contanti', 'Direttore Vendite', 'Cliente VIP, attesa bonifico caparra', 'in attesa'),
(20, 22, 20, '2025-03-05', 13500, 'finanziamneto', 'Sara Blu', 'Pratica finanziamento in lavorazione', 'in attesa'),
(21, 7, 21, '2025-04-02', 19000, 'permuta', 'Paolo Verdi', 'Valutazione usato in corso', 'in attesa');

--
-- Indici per le tabelle scaricate
--

--
-- Indici per le tabelle `automobili`
--
ALTER TABLE `automobili`
  ADD PRIMARY KEY (`id`);

--
-- Indici per le tabelle `clienti`
--
ALTER TABLE `clienti`
  ADD PRIMARY KEY (`id`);

--
-- Indici per le tabelle `utenti`
--
ALTER TABLE `utenti`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indici per le tabelle `vendite`
--
ALTER TABLE `vendite`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_cliente` (`id_cliente`),
  ADD KEY `id_automobile` (`id_automobile`);

--
-- AUTO_INCREMENT per le tabelle scaricate
--

--
-- AUTO_INCREMENT per la tabella `automobili`
--
ALTER TABLE `automobili`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT per la tabella `clienti`
--
ALTER TABLE `clienti`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT per la tabella `utenti`
--
ALTER TABLE `utenti`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT per la tabella `vendite`
--
ALTER TABLE `vendite`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- Limiti per le tabelle scaricate
--

--
-- Limiti per la tabella `vendite`
--
ALTER TABLE `vendite`
  ADD CONSTRAINT `vendite_ibfk_1` FOREIGN KEY (`id_automobile`) REFERENCES `automobili` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `vendite_ibfk_2` FOREIGN KEY (`id_cliente`) REFERENCES `clienti` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
