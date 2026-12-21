-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 31, 2026 at 06:01 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `physics_lab`
--

-- --------------------------------------------------------

--
-- Table structure for table `fridge_instruments`
--

CREATE TABLE `fridge_instruments` (
  `id` int(11) NOT NULL,
  `instrument_name` varchar(100) NOT NULL,
  `category` varchar(50) DEFAULT NULL,
  `quantity` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fridge_instruments`
--

INSERT INTO `fridge_instruments` (`id`, `instrument_name`, `category`, `quantity`) VALUES
(1, 'Ammonium Dihydrogen Phosphate', 'Chemical', 3),
(2, 'Diammonium Hydrogen Phosphate', 'Chemical', 3),
(3, 'Aluminium Nitrate', 'Chemical', 4),
(4, 'Phosphorous Pentoxide', 'Chemical', 1),
(5, 'Lithium Nitrate', 'Chemical', 3),
(6, 'Thio urea', 'Chemical', 2),
(7, 'Moleculan Sieves', 'Chemical', 1),
(8, 'Sodium Chloride', 'Chemical', 1),
(9, 'Calcium Oxide', 'Chemical', 1),
(10, 'Glycerol', 'Chemical', 1),
(11, 'HCL', 'Chemical', 3),
(12, 'TiO₂', 'Chemical', 1),
(13, 'Urea', 'Chemical', 3),
(14, 'Li Metal', 'Chemical', 1),
(15, 'Antimony Nitrate', 'Chemical', 1),
(16, 'Cupric Nitrate', 'Chemical', 1),
(17, 'Nickel Nitrate', 'Chemical', 2),
(18, 'Potassium Chloride', 'Chemical', 1),
(19, 'Bismuth Nitrate', 'Chemical', 1),
(20, 'Silica Bowl', 'Crucible', 1),
(21, 'Silica Crucible old', 'Crucible', 7),
(22, 'Silica Crucible New(Small)', 'Crucible', 8),
(23, 'Crucible New Lid(Various Singes) 1 Box with Some metal pices', 'Crucible', 28),
(24, 'Specrometer', 'Crucible', 1),
(25, 'Solar Panel', 'Crucible', 1),
(26, 'Electromagnet PowerSupply', 'Crucible', 1),
(27, 'Photo Phone', 'Crucible', 1);

-- --------------------------------------------------------

--
-- Table structure for table `pg_instruments`
--

CREATE TABLE `pg_instruments` (
  `id` int(11) NOT NULL,
  `instrument_name` varchar(100) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `good_qty` int(11) DEFAULT 0,
  `bad_qty` int(11) DEFAULT 0,
  `discard_qty` int(11) DEFAULT 0,
  `used_by` varchar(50) DEFAULT NULL,
  `academic_year` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pg_instruments`
--

INSERT INTO `pg_instruments` (`id`, `instrument_name`, `category`, `quantity`, `good_qty`, `bad_qty`, `discard_qty`, `used_by`, `academic_year`) VALUES
(2, 'Electromagnet & Power Supply', 'Electronics', 4, 3, 1, 0, 'I PG & II PG', '2025-2026'),
(3, 'Search Coil', 'Non Electronics', 3, 2, 0, 0, 'I PG & II PG', '2025-2026'),
(4, 'Quartz Wave Plate', 'Non Electronics', 1, 1, 0, 0, 'I PG & II PG', '2025-2026'),
(5, 'Ark & Spark Stand', 'Non Electronics', 1, 1, 0, 0, 'I PG & II PG', '2025-2026'),
(6, 'Mercury Lamp', 'Non Electronics', 1, 1, 1, 0, 'I PG & II PG', '2025-2026'),
(7, 'Mercury Ark Source (Bulb+Power Supply)', 'Non Electronics', 3, 3, 0, 0, 'I PG & II PG', '2025-2026'),
(8, 'Spot Galvano Meter', 'Electronics', 4, 4, 0, 0, 'I PG & II PG', '2025-2026'),
(9, 'Gauss Meter', 'Electronics', 1, 1, 0, 0, 'I PG & II PG', '2025-2026'),
(10, 'R.F. Single Generator', 'Non Electronics', 1, 1, 0, 0, 'I PG & II PG', '2025-2026'),
(11, 'Micrometer Slide Comparator', 'Non Electronics', 1, 1, 0, 0, 'I PG & II PG', '2025-2026'),
(12, 'R.F. Oscillator - A Part of Ultrasonic Diffraction App', 'Non Electronics', 1, 1, 0, 0, 'I PG & II PG', '2025-2026'),
(13, 'Sunshine Recorder', 'Non Electronics', 3, 1, 0, 0, 'I PG & II PG', '2025-2026'),
(14, 'Taby Perot Etalon with Attachment', 'Non Electronics', 2, 1, 0, 0, 'I PG & II PG', '2025-2026'),
(15, 'Digital Gauss Meter', 'Non Electronics', 1, 2, 0, 0, 'I PG & II PG', '2025-2026'),
(16, 'Hyperbolic Fringes and Elliptic Fringes ', 'Non Electronics', 4, 6, 0, 0, 'I PG & II PG', '2025-2026'),
(17, 'Spectrometer', 'Non Electronics', 2, 2, 0, 0, 'I PG & II PG', '2025-2026'),
(18, 'Travelling Microscope', 'Non Electronics', 6, 4, 0, 0, 'I PG', '2025-2026'),
(19, 'Polaroids (2 with Spectrometer)', 'Non Electronics', 1, 6, 0, 0, 'I PG', '2025-2026'),
(20, 'Glass Filters', 'Consumable', 2, 1, 0, 0, 'I PG', '2025-2026'),
(21, 'Universal Interferometer', 'Non Electronics', 2, 2, 0, 0, 'I PG', '2025-2026'),
(22, 'Sodium Lamp', 'Non Electronics', 2, 1, 1, 0, 'I PG', '2025-2026'),
(23, 'Cinst. Devition Spectrometer', 'Non Electronics', 1, 2, 0, 0, 'I PG', '2025-2026'),
(24, 'Michelson Interferometer', 'Non Electronics', 2, 2, 0, 0, 'I PG & II PG', '2025-2026'),
(25, 'Fiber Optic Communication Kit - Holmare', 'Non Electronics', 1, 2, 0, 0, 'I PG & II PG', '2025-2026'),
(26, 'Single Pan Balance (Guoy Balance)', ' Non Electronics', 1, 1, 0, 0, 'I PG & II PG', '2025-2026'),
(27, 'Servo Stabiliser', ' Electronics', 5, 1, 0, 0, 'I PG & II PG', '2025-2026'),
(28, 'Digital Balance', 'Non Electronics', 1, 5, 0, 0, 'I PG & II PG', '2025-2026'),
(29, 'Ultrasonic Interferometer for Solids', 'Non Electronics', 3, 1, 0, 0, 'I PG & II PG', '2025-2026'),
(30, 'Microprocessor 8085 with 8086 module - MINMAX', 'Electronics', 3, 3, 0, 0, 'I PG & II PG', '2025-2026'),
(31, 'Digital Storage Oscilloscope (CRO)', 'Electronics', 7, 7, 0, 0, 'I PG & II PG', '2025-2026'),
(32, 'Transmission line tester with LCR Bridge', 'Non Electronics', 1, 1, 0, 0, 'I PG & II PG', '2025-2026'),
(33, 'CRO - Pacific', 'Electronics', 6, 6, 0, 0, 'I PG', '2025-2026'),
(34, 'Digital IC Trainer Kit', 'Electronics', 8, 8, 0, 0, 'I PG', '2025-2026'),
(35, 'Digi-opamp', 'Electronics', 2, 2, 0, 0, 'I PG', '2025-2026'),
(36, 'Devices Work Bench', 'Non Electronics', 1, 1, 0, 0, 'I PG', '2025-2026'),
(37, 'Function Generator - Rajs', 'Electronics', 1, 1, 0, 0, 'I PG', '2025-2026'),
(38, 'Function Generator - Testronics', 'Electronics', 1, 1, 0, 0, 'I PG', '2025-2026'),
(39, 'Function Generator - IEC', 'Electronics', 4, 4, 0, 0, 'I PG', '2025-2026'),
(40, 'Function Generator - HIL 2821', 'Electronics', 2, 2, 0, 0, 'I PG', '2025-2026'),
(41, 'Function Generator - Pacific', 'Electronics', 4, 4, 0, 0, 'I PG', '2025-2026'),
(42, 'Function Generator - MRO Tech', 'Electronics', 1, 1, 0, 0, 'I PG', '2025-2026'),
(43, 'Function Generator - Gurukulam', 'Electronics', 1, 1, 0, 0, 'I PG', '2025-2026'),
(44, 'Function Generator - Aplab', 'Electronics', 3, 3, 0, 0, 'I PG', '2025-2026'),
(45, 'Pulse Generator - Aplab', 'Electronics', 1, 1, 0, 0, 'I PG', '2025-2026'),
(46, 'Audio Frequency Oscillator - MM ELEC.', 'Electronics', 1, 1, 0, 0, 'I PG & II PG', '2025-2026'),
(47, 'Audio Frequency Oscillator - HARTRON', 'Electronics', 9, 9, 0, 0, 'I PG & II PG', '2025-2026'),
(48, 'Dual Power Supply - MEGATECH', 'Electronics', 8, 8, 0, 0, 'I PG & II PG', '2025-2026'),
(49, 'Dual Power Supply - IEC', 'Electronics', 1, 6, 0, 0, 'I PG & II PG', '2025-2026'),
(50, 'Audio Frequency Oscillator - HARITRON', 'Electronics', 9, 9, 0, 0, 'I PG & II PG', '2025-2026'),
(51, 'Audio Frequency Oscillator - M.M ELECTRONICS', 'Electronics', 1, 1, 0, 0, 'I PG & II PG', '2025-2026'),
(52, 'Audio Frequency Oscillator - MITRONICS', 'Electronics', 1, 1, 0, 0, 'I PG & II PG', '2025-2026'),
(53, 'Transistor Power Supply - IE', 'Electronics', 8, 8, 0, 0, 'I PG & II PG', '2025-2026'),
(54, 'Transistor Power Supply - IEC', 'Electronics', 4, 4, 0, 0, 'I PG & II PG', '2025-2026'),
(55, 'Transistor Power Supply MEGA TECH', 'Electronics', 2, 2, 0, 0, 'I PG & II PG', '2025-2026'),
(56, 'Curie Temp Kit', 'Electronics', 1, 2, 0, 0, 'I PG & II PG', '2025-2026'),
(57, 'Hall Effect Set Up', 'Non Electronics', 2, 1, 1, 0, 'I PG & II PG', '2025-2026'),
(58, 'Microprocessor Gurukulam', 'Electronics', 6, 6, 0, 0, 'I PG & II PG', '2025-2026'),
(59, 'Resistance Box 1-50000', 'Electronics', 24, 24, 0, 0, 'I PG & II PG', '2025-2026'),
(60, 'Resistance Box 1-5000', 'Electronics', 6, 6, 0, 0, 'I PG & II PG', '2025-2026'),
(61, 'Decade Condenser', 'Electronics', 8, 8, 0, 0, 'I PG & II PG', '2025-2026'),
(62, 'Head Phone', 'Electronics', 7, 7, 0, 0, 'I PG & II PG', '2025-2026'),
(63, 'Manual Ind. Coil', 'Electronics', 2, 2, 0, 0, 'I PG & II PG', '2025-2026'),
(64, 'Battery Eliminator', 'Electronics', 6, 6, 0, 0, 'I PG & II PG', '2025-2026'),
(65, 'Condenser', 'Electronics', 9, 9, 0, 0, 'I PG & II PG', '2025-2026'),
(66, '8051 Microcontroller', 'Electronics', 2, 2, 0, 0, 'I PG & II PG', '2025-2026'),
(67, 'Diode Laser Module', 'Non Electronics', 2, 2, 0, 0, 'I PG & II PG', '2025-2026'),
(68, 'Detector Output', 'Non Electronics', 2, 2, 0, 0, 'I PG & II PG', '2025-2026'),
(69, 'Multimeter - AGRONIC', 'Electronics', 4, 2, 0, 0, 'I PG & II PG', '2025-2026'),
(70, 'Rheostat', 'Non Electronics', 10, 4, 0, 0, 'I PG & II PG', '2025-2026'),
(71, 'Plug key - Single', 'Non Electronics', 9, 10, 0, 0, 'I PG & II PG', '2025-2026'),
(72, 'Plug key - Double', 'Non Electronics', 4, 9, 0, 0, 'I PG & II PG', '2025-2026'),
(73, 'Sequence key', 'Non Electronics', 6, 4, 0, 0, 'I PG & II PG', '2025-2026'),
(74, 'Commutator', 'Non Electronics', 2, 6, 0, 0, 'I PG & II PG', '2025-2026'),
(75, 'Ammeter', 'Non Electronics', 17, 2, 0, 0, 'I PG & II PG', '2025-2026'),
(76, 'Milliameter (AC-2, DC-15)', 'Electronics', 17, 17, 0, 0, 'I PG & II PG', '2025-2026'),
(77, 'CRO - AGRONIC', 'Electronics', 2, 2, 0, 0, 'I PG & II PG', '2025-2026'),
(78, 'CRO - RADART', 'Electronics', 3, 3, 0, 0, 'I PG & II PG', '2025-2026'),
(79, 'CRO - PHILIPS', 'Electronics', 1, 1, 0, 0, 'I PG & II PG', '2025-2026'),
(80, 'Solenoid Inductor', 'Non Electronics', 3, 3, 0, 0, 'I PG & II PG', '2025-2026'),
(81, 'Telescope 7 Scale', 'Non Electronics', 2, 2, 0, 0, 'I PG & II PG', '2025-2026'),
(82, 'Gas Discharge Tube', 'Non Electronics', 8, 8, 0, 0, 'I PG & II PG', '2025-2026'),
(83, 'High Voltage Transformer for Discharge', 'Non Electronics', 1, 1, 0, 0, 'I PG & II PG', '2025-2026'),
(84, 'App', 'Non-Electronics', 4, 4, 0, 0, 'I PG & II PG', '2025-2026'),
(85, 'Microwave Studies Kit', 'Electronics', 1, 1, 0, 0, 'Not Use', '2025-2026');

-- --------------------------------------------------------

--
-- Table structure for table `store_instruments`
--

CREATE TABLE `store_instruments` (
  `id` int(11) NOT NULL,
  `cupboard_no` varchar(50) NOT NULL,
  `instrument_name` varchar(100) NOT NULL,
  `good_qty` int(11) NOT NULL DEFAULT 0,
  `bad_qty` int(11) NOT NULL DEFAULT 0,
  `discard_qty` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `store_instruments`
--

INSERT INTO `store_instruments` (`id`, `cupboard_no`, `instrument_name`, `good_qty`, `bad_qty`, `discard_qty`) VALUES
(1, '1', 'Sona meter', 12, 0, 7),
(2, '1', 'Spot Galvanometer', 4, 0, 0),
(3, '2', 'Linenr Expansion Apparautus', 16, 0, 1),
(4, '3', 'Pontentiometer', 34, 0, 0),
(5, '3', 'Pencil Jockey', 14, 0, 0),
(6, '4', 'Resonance Apparatus Glass', 0, 0, 6),
(7, '4', 'Fall Plate', 0, 0, 4),
(8, '4', 'Boyle\'s Law Apparatus', 0, 0, 2),
(9, '5', 'Meter Bridge', 36, 0, 0),
(10, '5', 'Defln Magneyo Meter Frames', 18, 0, 0),
(11, '5', 'Inclined Plane', 6, 0, 0),
(12, '6', 'Iron Stand', 38, 0, 0),
(13, '6', 'Iron Stand For Toraional Pendulum\\', 3, 0, 0),
(14, '6', 'Liquid Lens Apparatus', 9, 0, 0),
(15, '7(Top)', 'Searle\'s Torsional Balance', 8, 0, 0),
(16, '7(Top)', 'Adjustable Slit', 2, 0, 0),
(17, '7(Top)', 'Quincke\'s disc (Surface Tension)', 2, 0, 0),
(18, '7(Top)', 'Borda Pendulum', 1, 0, 0),
(19, '7(Top)', 'Carrier Knife Edges', 11, 0, 0),
(20, '7(Bottom)', 'Lamp House', 17, 0, 0),
(21, '7(Bottom)', 'Wooden Screen', 9, 0, 0),
(22, '7(Bottom)', 'Glass Screen', 6, 0, 0),
(23, '7(Bottom)', 'Lens Holder Metal', 7, 0, 0),
(24, '7(Bottom)', 'Lens Holder Wood', 9, 0, 0),
(25, '7(Bottom)', 'Vibration Magnoto Meter Box', 0, 0, 18),
(26, '8', 'Carry Foster\'s Bridge', 10, 0, 0),
(27, '8', 'Spritit Lamp', 5, 0, 0),
(28, '8', 'Fild along the axis of a coil', 4, 0, 0),
(29, '8', 'Searte\'s Viscometer', 1, 0, 0),
(30, '8', 'Fly Wheel', 1, 0, 0),
(31, '9(Top)', 'Fild along the axis of a coil', 2, 0, 0),
(32, '9(Top)', 'Spare coil', 4, 0, 0),
(33, '9(Top)', 'Hystersis Apparatus', 11, 0, 0),
(34, '13', 'Travelling Microscope', 4, 0, 0),
(35, '14', 'Bifilar Pendulum', 11, 0, 0),
(36, '14', 'Photo Cell', 5, 0, 0),
(37, '14', 'Ball Ended Megnets', 11, 0, 0),
(38, '14', 'Compass Needle', 28, 0, 0),
(39, '14', 'Double Optic Lever', 1, 0, 0),
(40, '14', 'U-Tube', 3, 0, 0),
(41, '14', 'Qₙ–σ Apparatus', 0, 0, 0),
(42, '14', 'Screw Gauge', 11, 0, 0),
(43, '14', 'Vernier Calipers', 6, 0, 0),
(44, '15(Top)', 'Induction Coil', 3, 0, 0),
(45, '15(Top)', 'Earth Indusctor', 2, 0, 0),
(46, '15(Top)', 'X-Ray unit', 2, 0, 0),
(47, '15(Top)', 'Electromagnet', 2, 0, 0),
(48, '15', 'Searle\'s Thermal Conductivity Apparatus', 6, 0, 0),
(49, '15', 'Blackend Calurimater', 4, 0, 0),
(50, '15', 'Rough Balance', 1, 0, 0),
(51, '15', 'Rheostat', 14, 0, 0),
(52, '15', 'Air Cell Apparatus', 4, 0, 0),
(53, '15', 'Universal Mirror', 2, 0, 0),
(54, '15', 'Pendulum Bobs', 23, 0, 0),
(55, '16', 'Resonance Apparatus Metal', 13, 0, 8),
(56, '16', 'Hare\'s Apparatus', 6, 0, 16),
(57, '16', 'Mohr\'s Pinchknocks', 38, 0, 0),
(58, '16', 'Hoffman\'s Clips', 62, 0, 0),
(59, '17', 'Anchor ring', 3, 0, 6),
(60, '17', 'Solenoid Inductor', 0, 0, 8),
(61, '17', 'Tangeent Galvanometer Frames', 34, 0, 8),
(62, '17', 'Spiral Spring', 6, 0, 0),
(63, '17', 'Post Office Box', 7, 0, 6),
(64, '18(Top)', 'Static Torison Apparatus', 15, 0, 0),
(65, '18(Top)', 'Physical Balance', 5, 0, 19),
(66, '18', 'Convex Lens', 39, 0, 0),
(67, '18', 'Concave', 23, 0, 0),
(68, '18', 'Cancave Mirror', 17, 0, 0),
(69, '18', 'Convex Mirror', 8, 0, 0),
(70, '18', 'Kohlraush bkridge', 5, 0, 0),
(71, '18', 'Quill tupe', 4, 0, 0),
(72, '18', 'Sample Rod', 10, 0, 0),
(73, '18', 'Forbe\'s Conductivity Apparatus', 1, 0, 0),
(74, '18', 'Compound Pendulum', 1, 0, 0),
(75, '18', 'Searle\'s Friction Cone Apparatus', 4, 0, 0),
(76, '18', 'Young\'s Modulus Apparatus', 8, 0, 0),
(77, '19(Top)', 'Hydro Meter Jar (Big)', 18, 0, 0),
(78, '19(Top)', 'Hydra Meter Jar (Small)', 16, 0, 0),
(79, '19(Top)', 'Measuring Jar (Big)', 3, 0, 0),
(80, '19(Top)', 'Measuring Jar (Small)', 5, 0, 0),
(81, '19', 'Volume Resonator Flask (Big)', 11, 0, 0),
(82, '19', 'Pipette', 2, 0, 0),
(83, '20', 'Glass Through', 4, 0, 0),
(84, '20', 'Funnel (Big)', 2, 0, 0),
(85, '20', 'Funnel (Small)', 11, 0, 0),
(86, '20', 'Ostwald\'s Viscometer', 5, 0, 0),
(87, '20', 'U-Tupe', 5, 0, 0),
(88, '20', 'Kundt\'s Tube', 5, 0, 0),
(89, '20', 'Test a Tube Float', 24, 0, 0),
(90, '20', 'Jally\'s Bulb', 9, 0, 0),
(91, '20', 'Measuring Jar (10ml)', 1, 0, 0),
(92, '20', 'Test Tibe (Small)', 12, 0, 0),
(93, '20', 'Culture Tube With Lid', 12, 0, 0),
(94, '20', 'Test Tube (Small)', 12, 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `ug1_instruments`
--

CREATE TABLE `ug1_instruments` (
  `id` int(11) NOT NULL,
  `instrument_name` varchar(100) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `good_qty` int(11) DEFAULT 0,
  `bad_qty` int(11) DEFAULT 0,
  `discard_qty` int(11) DEFAULT 0,
  `quantity` int(11) DEFAULT NULL,
  `used_by` varchar(50) DEFAULT NULL,
  `academic_year` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ug1_instruments`
--

INSERT INTO `ug1_instruments` (`id`, `instrument_name`, `category`, `good_qty`, `bad_qty`, `discard_qty`, `quantity`, `used_by`, `academic_year`) VALUES
(1, 'Ballistic Galvano meter', 'General', 23, 0, 0, 23, 'Not Used', '2025-2026'),
(2, 'Resistance 100Ω', 'General', 1, 0, 0, 8, 'II UG & III UG', '2025-2026'),
(3, 'Resistance 20Ω', 'General', 6, 0, 0, 6, 'II UG & III UG', '2025-2026'),
(4, 'Resistance 10Ω ', 'General', 6, 0, 0, 10, 'II UG & III UG', '2025-2026'),
(5, 'Resistance 5Ω', 'General', 10, 0, 0, 22, 'II UG & III UG', '2025-2026'),
(6, 'Resistance 2Ω', 'General', 22, 0, 0, 10, 'II UG & III UG', '2025-2026'),
(7, 'Resistance 1Ω', 'General', 16, 0, 0, 5, 'II UG & III UG', '2025-2026'),
(8, 'Resistance 0.5Ω', 'General', 5, 0, 0, 8, 'II UG & III UG', '2025-2026'),
(9, 'Resistance 0.1Ω', 'General', 8, 0, 0, 4, 'II UG & III UG', '2025-2026'),
(10, 'Resistance 0.08Ω', 'General', 4, 0, 0, 3, 'II UG & III UG', '2025-2026'),
(11, 'Resistance 0.06Ω', 'General', 3, 0, 0, 6, 'II UG & III UG', '2025-2026'),
(12, 'Resistance 0.05Ω', 'General', 6, 0, 0, 4, 'II UG & III UG', '2025-2026'),
(13, 'Resistance 0.04Ω', 'General', 4, 0, 0, 4, 'II UG & III UG', '2025-2026'),
(14, 'Resistance 0.03Ω', 'General', 9, 0, 0, 4, 'II UG & III UG', '2025-2026'),
(15, 'Resistance 0.02Ω', 'General', 4, 0, 0, 4, 'II UG & III UG', '2025-2026'),
(16, 'Resistance 0.01Ω', 'General', 9, 0, 0, 4, 'II UG & III UG', '2025-2026'),
(17, 'Condenser Boxes(Small)', 'General', 22, 0, 0, 4, 'II UG & III UG', '2025-2026'),
(18, 'Iron Stand', 'General', 53, 0, 0, 53, 'All', '2025-2026'),
(19, 'Clamp ', 'General', 58, 0, 0, 58, 'All', '2025-2026'),
(20, 'Callender & Barnes apparatus', 'General', 5, 0, 0, 53, 'I UG & II UG', '2025-2026'),
(21, 'Intance Coil', 'General', 10, 18, 0, 10, 'Not Used', '2025-2026'),
(22, 'Hair Drier', 'General', 1, 3, 0, 1, 'I UG & Allied', '2025-2026'),
(23, 'Lamp and Scale', 'General', 16, 0, 0, 16, 'NOT USED', '2025-2026'),
(24, 'Iron Stand ', 'General', 16, 0, 0, 16, 'Not Used', '2025-2026'),
(25, 'Iron Stand (Small)', 'General', 16, 0, 0, 16, 'Not Used', '2025-2026'),
(26, 'IC -  Treiner Kit', 'Electronics', 24, 7, 0, 24, 'III UG & Allied', '2025-2026'),
(27, 'Capacitor 0.25 MFD (Samco)', 'General', 4, 0, 0, 4, 'II UG & III UG', '2025-2026'),
(29, 'Capacitor 0.1 MFD', 'General', 4, 0, 0, 4, 'II UG & III UG', '2025-2026'),
(30, 'Capacitor 0.50 MFD', 'General', 4, 0, 0, 4, 'II UG & III UG', '2025-2026'),
(31, 'Voltmeter (0-3v) besto', 'General', 6, 0, 0, 6, 'II UG & III UG', '2025-2026'),
(32, 'Milliameter (0-3 MA)', 'General', 6, 0, 0, 6, 'II UG & III UG', '2025-2026'),
(33, 'Milliameter (0-50 UA)', 'General', 6, 0, 0, 6, 'II UG & III UG', '2025-2026'),
(34, 'Measuring Jar (Glass Ideams) 100ml', 'Consumable', 4, 0, 0, 4, 'For Project', '2025-2026'),
(35, 'Measuring Jar (Glass Ideams) 25ml', 'Consumable', 5, 0, 0, 5, 'For Project', '2025-2026'),
(36, 'Measuring Jar (Glass Ideams) 10ml', 'Consumable', 4, 0, 0, 4, 'For Project', '2025-2026'),
(37, 'Steri Plan Glass Big (Petris)', 'Consumable', 15, 0, 0, 15, 'For Project', '2025-2026'),
(38, 'Steri Plan Glass Small', 'Consumable', 20, 0, 0, 20, 'For Project', '2025-2026'),
(39, 'Funnel', 'General', 10, 0, 0, 10, 'For project', '2025-2026'),
(40, 'Pipettes 25ml', 'Consumable', 4, 0, 0, 4, 'For Project', '2025-2026'),
(41, 'Pipettes 10ml', 'Consumable', 2, 0, 0, 2, 'For Project', '2025-2026'),
(42, 'Pipettes 5ml', 'Consumable', 12, 0, 0, 12, 'For Project', '2025-2026'),
(43, 'Spectro meter', 'General', 4, 0, 0, 4, 'all', '2025-2026'),
(44, 'Caddo - Function Generator', 'Electronics', 1, 0, 0, 1, 'II UG & III UG', '2025-2026'),
(45, 'Scientific - Function Generator', 'Electronics', 6, 0, 0, 6, 'not use', '2025-2026'),
(46, 'Pacific - Function Generator', 'Electronics', 2, 0, 0, 2, 'not use', '2025-2026'),
(47, 'AF Generator Philips', 'Electronics', 2, 0, 0, 2, 'not use', '2025-2026'),
(48, 'AF Generator Pico', 'Electronics', 2, 0, 0, 2, 'not use', '2025-2026'),
(49, 'AF Generator Mrotek', 'Electronics', 2, 0, 0, 2, 'not use', '2025-2026'),
(50, 'AF Generator Aplab', 'Electronics', 2, 0, 0, 2, 'not use', '2025-2026'),
(51, 'AF Generator IEC', 'Electronics', 2, 0, 0, 2, 'not use', '2025-2026'),
(52, 'AF Oscillator Radart', 'Electronics', 2, 0, 0, 2, 'Not Used', '2025-2026'),
(53, 'AF Oscillator Haritron', 'Electronics', 5, 0, 0, 5, 'II UG', '2025-2026'),
(54, 'Dual Transister power Supply (Besto)', 'Electronics', 5, 0, 0, 5, 'ug&allied', '2025-2026'),
(55, 'Dual Transister power Supply (Samco)', 'Electronics', 3, 0, 0, 3, 'not use', '2025-2026'),
(56, 'Dual Transister power Supply (Ycoo)', 'Electronics', 6, 0, 0, 6, 'II UG', '2025-2026'),
(57, 'Transister power Supply - IEC', 'Electronics', 15, 7, 0, 15, 'III UG', '2025-2026'),
(58, 'Dual Power Supply - IEC', 'Electronics', 5, 1, 0, 5, 'III UG', '2025-2026'),
(59, 'Transister Power Supply - IEC', 'Electronics', 3, 3, 0, 3, 'not use', '2025-2026'),
(60, 'Speaker', 'Electronics', 4, 2, 0, 4, 'not use', '2025-2026'),
(61, 'Power Amplifier (Tape - Tuner)', 'Electronics', 2, 0, 0, 2, 'II UG & III UG', '2025-2026'),
(62, 'Head phone', 'Electronics', 10, 0, 0, 10, 'not use', '2025-2026'),
(63, 'LCR Bridge - Radart', 'Electronics', 1, 0, 0, 1, 'not use', '2025-2026'),
(64, 'VTVM - Simpson', 'Electronics', 1, 1, 0, 1, 'not use', '2025-2026'),
(65, 'VTVM - Raji', 'Electronics', 1, 1, 0, 1, 'Not Used', '2025-2026'),
(66, 'VTVM - Philips', 'Electronics', 1, 1, 0, 1, 'not use', '2025-2026'),
(67, 'Multimeter Simpson', 'Electronics', 4, 4, 0, 4, 'not use', '2025-2026'),
(68, 'Multimeter sakura', 'Electronics', 1, 1, 0, 1, 'not use', '2025-2026'),
(69, 'Multimeter Escort', 'Electronics', 2, 2, 0, 2, 'not use', '2025-2026'),
(70, 'Loyd\'s mirror', 'General', 2, 0, 0, 2, 'not use', '2025-2026'),
(71, 'Pohd\'s Commutator', 'General', 10, 0, 0, 10, 'not use', '2025-2026'),
(72, 'Commutator Rotating Tape', 'General', 9, 0, 0, 9, 'not use', '2025-2026'),
(73, 'Small angled prism', 'General', 4, 0, 0, 4, 'not use', '2025-2026'),
(74, 'Glass Slab', 'General', 20, 0, 0, 20, 'not use', '2025-2026'),
(75, 'Gylindrical Magnet', 'General', 4, 0, 0, 4, 'Not Used', '2025-2026'),
(76, 'mirror magnet meter', 'General', 10, 0, 0, 10, 'not use', '2025-2026'),
(77, 'Alnico Magnets - \"3\"', 'General', 60, 0, 0, 60, 'II UG', '2025-2026'),
(78, 'Alnico Magnets - \"2\"', 'General', 34, 0, 0, 34, 'II UG', '2025-2026'),
(79, 'Pin Expt Prism', 'General', 3, 0, 0, 3, 'Not Used', '2025-2026'),
(80, ' Ammeter', 'General', 15, 15, 0, 15, 'I, II & III UG', '2025-2026'),
(81, 'milliammter - DC', 'General', 10, 17, 0, 10, 'all', '2025-2026'),
(82, 'Milliammter - AC', 'General', 6, 3, 0, 6, 'all', '2025-2026'),
(83, 'Voltmeter', 'General', 20, 20, 0, 20, 'all', '2025-2026'),
(84, 'Mill Volt Meter', 'General', 6, 0, 0, 6, 'all', '2025-2026'),
(85, 'Galvano meter', 'General', 11, 38, 0, 11, 'all', '2025-2026'),
(86, 'Micro meter', 'General', 15, 0, 0, 15, 'all', '2025-2026'),
(87, 'CRO (Philps)', 'Electronics', 0, 5, 0, 0, 'III UG', '2025-2026'),
(88, 'Adio Frequency oscillator', 'Electronics', 10, 10, 0, 10, 'III UG', '2025-2026'),
(89, 'CRO - Caddo 800', 'Electronics', 5, 0, 0, 5, 'III UG', '2025-2026'),
(90, 'CRO - Caddo 804', 'Electronics', 3, 1, 0, 3, 'III UG', '2025-2026'),
(91, 'Scientech CRO', 'Electronics', 6, 5, 0, 6, 'I UG', '2025-2026'),
(92, 'Accumulator', 'Electronics', 8, 4, 0, 1, 'I, II & III UG', '2025-2026'),
(93, 'Daniel cell', 'Electronics', 6, 2, 0, 8, 'I, II & III UG', '2025-2026'),
(94, 'Decade Condenser (Big)', 'General', 10, 18, 0, 6, 'I, II & III UG', '2025-2026'),
(95, 'Condenser', 'General', 4, 0, 0, 10, 'II UG & III UG', '2025-2026'),
(96, 'Key', 'General', 4, 0, 0, 4, 'II UG & III UG', '2025-2026'),
(97, 'Standard Resistance 5Ω', 'General', 4, 0, 0, 5, 'II UG & III UG', '2025-2026'),
(98, 'Standard Resistance 1Ω', 'General', 2, 0, 0, 1, 'II UG & III UG', '2025-2026'),
(99, 'Standard Resistance 4Ω', 'General', 2, 0, 0, 4, 'II UG & III UG', '2025-2026'),
(100, 'Glass with Coil (Carry faster Bridge)', 'General', 0, 0, 0, 0, '', '2025-2026'),
(101, 'Charge & Discharge', 'General', 37, 0, 0, 37, 'not use', '2025-2026'),
(102, 'Tap Key', 'General', 13, 0, 0, 13, 'not use', '2025-2026'),
(103, 'Sequence Key', 'General', 16, 0, 0, 16, 'not use', '2025-2026'),
(104, 'Plug Key - Double', 'General', 20, 6, 0, 20, 'all', '2025-2026'),
(105, 'Plug Key - Single', 'General', 10, 8, 0, 10, 'all', '2025-2026'),
(106, 'Commutator - Plug type', 'General', 30, 6, 0, 30, 'all', '2025-2026'),
(107, 'Resistance Box (1-50000)', 'General', 18, 22, 0, 18, 'II UG & III UG', '2025-2026'),
(108, 'Resistance Box (1-500Ω)', 'General', 5, 0, 0, 5, 'II UG & III UG', '2025-2026'),
(109, 'Resistance Box (0.01-0.5Ω)', 'General', 2, 0, 0, 2, 'II UG & III UG', '2025-2026'),
(110, 'Resistance Box (1-100Ω)', 'General', 10, 0, 0, 10, 'II UG & III UG', '2025-2026'),
(111, 'Resistance Box Plug 1-10', 'General', 0, 18, 0, 0, 'not use', '2025-2026'),
(112, 'Resistance Box Plug 1-4', 'General', 0, 6, 0, 0, 'not use', '2025-2026'),
(113, 'Rheostat - Low Range', 'General', 15, 5, 0, 15, 'all', '2025-2026'),
(114, 'Rheostat - High Range', 'General', 6, 4, 0, 6, 'all', '2025-2026'),
(115, 'Polari Meter', 'General', 0, 6, 0, 0, 'Not Used', '2025-2026'),
(116, 'Polari Meter', 'General', 0, 4, 0, 0, 'not use', '2025-2026'),
(117, 'Tubes', 'General', 6, 4, 0, 6, 'Not Used', '2025-2026'),
(118, 'Travelling Microscope', 'General', 0, 6, 0, 5, 'Not Used', '2025-2026'),
(119, 'Horizontal', 'General', 0, 5, 0, 0, 'not use', '2025-2026'),
(120, 'Condending Lens', 'General', 10, 0, 0, 10, 'all', '2025-2026'),
(121, 'Newton\'s Ring Apparatus', 'General', 9, 0, 0, 9, 'all', '2025-2026'),
(123, '1 MHZ Function Generator ', 'Electronics', 2, 0, 0, 2, 'I, II & III UG', '2025-2026'),
(124, 'Testroinx Signal Generator', 'Electronics', 6, 0, 0, 6, 'I, II & III UG', '2025-2026'),
(125, 'Frequncymeter', 'Electronics', 6, 0, 0, 5, 'III UG', '2025-2026'),
(126, 'Function Generator (SEI)', 'Electronics', 5, 5, 0, 6, 'II UG', '2025-2026'),
(127, 'Gate Power Supply (5v)', 'Electronics', 8, 4, 0, 8, 'all', '2025-2026'),
(128, 'Battery Eliminator', 'Electronics', 12, 0, 0, 12, 'not use', '2025-2026'),
(129, 'Transister Power Supply Unicon', 'Electronics', 0, 6, 0, 0, 'not use', '2025-2026'),
(130, 'Transister Power Supply Hariston', 'Electronics', 0, 6, 0, 0, 'not use', '2025-2026'),
(131, 'Transister Power Supply Raja\'s', 'Electronics', 0, 2, 0, 0, 'not use', '2025-2026'),
(132, 'Transister Power Supply Tel', 'Electronics', 0, 1, 0, 0, 'not use', '2025-2026'),
(133, 'Transister Power Supply Radart', 'Electronics', 0, 4, 0, 0, 'not use', '2025-2026'),
(134, 'Transister Power Supply unicoo', 'Electronics', 0, 7, 0, 0, 'Not Used', '2025-2026'),
(135, 'Transister Power Supply pandian', 'Electronics', 10, 0, 0, 10, 'not use', '2025-2026'),
(136, 'Transister Power Supply Magnatic', 'Electronics', 8, 0, 0, 8, 'Not Used', '2025-2026'),
(137, 'Dual Power Supply Magnatic', 'Electronics', 2, 0, 0, 2, 'I UG', '2025-2026'),
(138, 'CRO-PHILIPS', 'Electronics', 0, 2, 0, 0, 'Not Used', '2025-2026'),
(139, 'Oscilloscope POS-2015 MHZ', 'Electronics', 2, 0, 0, 2, 'II UG & III UG', '2025-2026'),
(140, 'Scientec 4005OC', 'Electronics', 2, 4, 0, 1, 'II UG & III UG', '2025-2026'),
(141, 'Caddo 4060C', 'Electronics', 1, 0, 0, 2, 'II UG & III UG', '2025-2026'),
(142, 'Samco (Kumar scientech)', 'Electronics', 1, 1, 0, 1, 'II UG & III UG', '2025-2026'),
(143, 'Radio set', 'Electronics', 2, 0, 0, 4, 'Not Used', '2025-2026'),
(144, 'Power Unit For Valve Expts', 'Electronics', 4, 0, 0, 2, 'I, II & III UG', '2025-2026'),
(145, 'IC check', 'Electronics', 2, 0, 0, 6, 'II UG', '2025-2026'),
(147, 'Power unit for valve experts', 'Electronics', 4, 0, 0, 3, 'II UG', '2025-2026'),
(148, 'Spot Galvanometer', 'General', 3, 0, 0, 9, 'III UG', '2025-2026'),
(149, 'Grating', 'General', 20, 0, 0, 20, 'all', '2025-2026'),
(150, 'Biprism', 'General', 10, 0, 0, 10, 'all', '2025-2026'),
(151, 'Air Wedge Apparatus', 'General', 1, 0, 0, 1, 'all', '2025-2026'),
(152, 'Reading Lens', 'General', 10, 0, 0, 10, 'all', '2025-2026'),
(153, 'Hollow Prism', 'General', 23, 0, 0, 23, 'all', '2025-2026'),
(154, 'Spirit level', 'General', 7, 0, 0, 7, 'all', '2025-2026'),
(155, 'Prism', 'General', 8, 0, 0, 8, 'all', '2025-2026'),
(156, 'Illuminated fluid glass (Torch Magnifer)', 'General', 20, 0, 0, 20, 'all', '2025-2026'),
(157, 'Callite Prism', 'General', 4, 0, 0, 4, 'II UG', '2025-2026'),
(158, 'Field Along the Axis Apparatus', 'General', 2, 0, 0, 2, 'II UG', '2025-2026'),
(159, 'Field Along the Axis Apparatus', 'General', 2, 2, 0, 2, 'not use', '2025-2026'),
(160, 'Ammeter', 'General', 22, 0, 0, 22, 'not use', '2025-2026'),
(161, 'Volt meter', 'General', 17, 0, 0, 17, 'not use', '2025-2026'),
(162, 'Battery Substitute', 'General', 7, 0, 0, 7, 'not use', '2025-2026'),
(163, 'Battery Substitute', 'Electronics', 38, 0, 0, 38, 'not use', '2025-2026'),
(164, 'Laboratary Bottle 500ml', 'Consumable', 10, 0, 0, 10, 'For Project', '2025-2026'),
(165, 'Laboratary Bottle 250ml', 'Consumable', 10, 0, 0, 10, 'For Project', '2025-2026'),
(166, 'Multimeter RSD', 'General', 0, 2, 0, 2, 'All', '2025-2026'),
(167, 'Multimeter Digi Com', 'General', 1, 0, 0, 1, 'All', '2025-2026'),
(168, 'Multimeter Agronic', 'General', 1, 0, 0, 1, 'All', '2025-2026'),
(169, 'Multimeter Sumuwa', 'General', 0, 2, 0, 2, 'Not Used', '2025-2026'),
(170, ' Multimeter Sanwa', 'General', 0, 2, 0, 2, 'Not Used', '2025-2026'),
(171, 'Multimeter HTC', 'Electronics', 0, 1, 0, 1, 'not used', '2025-2026'),
(172, 'Multimeter MECO', 'Electronics', 0, 1, 0, 1, 'not used', '2025-2026'),
(173, 'Battery Substitute', 'Electronics', 0, 38, 0, 38, 'not use', '2025-2026'),
(174, 'Deflection Magnato meter', 'General', 0, 66, 0, 66, 'not use', '2025-2026'),
(175, 'Hartly Oscillator', 'General', 0, 1, 0, 1, 'not use', '2025-2026'),
(176, 'Spectro meter', 'General', 4, 0, 0, 4, 'all', '2025-2026'),
(177, 'Sodium Vapour lamp', 'General', 3, 0, 0, 3, 'all', '2025-2026'),
(178, 'Mercury Vapour Lamp', 'General', 1, 0, 0, 1, 'all', '2025-2026'),
(179, 'Wood Board', 'General', 0, 13, 0, 13, 'not use', '2025-2026'),
(180, 'Volt meter', 'General', 0, 10, 0, 10, 'not use', '2025-2026'),
(181, 'Millameter', 'General', 0, 6, 0, 6, 'not use', '2025-2026'),
(182, 'Galvano meter', 'General', 4, 0, 0, 4, 'all', '2025-2026'),
(183, 'Spectro meter', 'General', 2, 2, 0, 4, NULL, '2025-2026'),
(184, 'Spectro meter', 'General', 1, 3, 0, 4, NULL, '2025-2026'),
(185, 'Spectro meter', 'General', 1, 3, 0, 4, NULL, '2025-2026');

-- --------------------------------------------------------

--
-- Table structure for table `ug_instruments`
--

CREATE TABLE `ug_instruments` (
  `id` int(11) NOT NULL,
  `instrument_name` varchar(100) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `good_qty` int(11) DEFAULT 0,
  `bad_qty` int(11) DEFAULT 0,
  `discard_qty` int(11) DEFAULT 0,
  `used_by` varchar(50) DEFAULT NULL,
  `academic_year` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ug_instruments`
--

INSERT INTO `ug_instruments` (`id`, `instrument_name`, `category`, `quantity`, `good_qty`, `bad_qty`, `discard_qty`, `used_by`, `academic_year`) VALUES
(1, 'Static Torison apparatus', 'General', 8, 8, 0, 0, 'I UG', '2025-2026'),
(2, 'Iron Stant', 'General', 7, 6, 1, 0, 'I UG', '2025-2026'),
(3, 'Iron Clamp', 'General', 19, 17, 2, 0, 'I UG & II UG', '2025-2026'),
(4, 'Iron Boss Heads', 'General', 17, 15, 2, 0, 'I UG & II UG', '2025-2026'),
(5, 'Burrete Woodern Stand', 'General', 12, 11, 1, 0, 'I UG & II UG', '2025-2026'),
(6, 'Hars Apparatus', 'General', 3, 2, 1, 0, 'I UG & II UG', '2025-2026'),
(7, 'Drawing Board', 'General', 26, 26, 0, 0, 'I UG & II UG', '2025-2026'),
(8, 'Beakers 1000ml', 'Consumable', 11, 11, 0, 0, 'I UG & II UG', '2025-2026'),
(9, 'Beakers 500ml', 'Consumable', 10, 10, 0, 0, 'I UG & II UG', '2025-2026'),
(10, 'Iron Stand', 'General', 10, 10, 0, 0, 'I UG & II UG', '2025-2026'),
(11, 'Iron Stand Clamb', 'General', 11, 11, 0, 0, 'I UG & II UG', '2025-2026'),
(12, 'Iron Stand Boss Head', 'General', 11, 11, 0, 0, 'I UG & III UG', '2025-2026'),
(13, 'Jolly Bulb Apparatus', 'General', 11, 11, 0, 0, 'not used', '2025-2026'),
(14, 'Stop Clock', 'General', 22, 22, 0, 0, 'not used', '2025-2026'),
(15, 'Stop Watch', 'General', 50, 15, 35, 0, 'I UG', '2025-2026'),
(16, 'Timer', 'General', 1, 1, 0, 0, 'I UG', '2025-2026'),
(17, 'Number set', 'General', 2, 2, 0, 0, 'not used', '2025-2026'),
(18, 'Calculator', 'General', 2, 2, 0, 0, 'I UG', '2025-2026'),
(19, 'Screw Gauge', 'General', 32, 32, 0, 0, 'I UG', '2025-2026'),
(20, 'Vernier Calibers', 'General', 30, 30, 0, 0, 'I UG', '2025-2026'),
(21, 'High Restance 10000', 'Non-Electronics,Electronics', 28, 28, 0, 0, 'I UG', '2025-2026'),
(22, 'High Restance 5000', 'Non-Electronics,Electronics', 14, 14, 0, 0, 'I UG & II UG', '2025-2026'),
(23, 'DPDT Switch', 'Electronics', 40, 40, 0, 0, 'I UG & II UG', '2025-2026'),
(24, 'Tuinig Fork(15*8)', 'General', 120, 120, 0, 0, 'I UG & II UG', '2025-2026'),
(25, 'Spherometer', 'General', 29, 29, 0, 0, 'All UG', '2025-2026'),
(26, 'Tripat Stand', 'General', 14, 8, 6, 0, 'I UG', '2025-2026'),
(27, 'Balance', 'General', 1, 1, 0, 0, 'Store Room', '2025-2026'),
(28, 'Telescope', 'General', 18, 8, 10, 0, 'All UG', '2025-2026'),
(29, 'Scale', 'General', 27, 27, 0, 0, 'I UG & II UG', '2025-2026'),
(30, 'Optic Lever', 'General', 14, 14, 0, 0, 'I UG', '2025-2026'),
(31, 'Beam fer Bending expts(Iron)', 'General', 16, 16, 0, 0, 'I UG', '2025-2026'),
(32, 'Travelling Microscope', 'General', 9, 5, 4, 0, 'I UG & II UG', '2025-2026'),
(33, 'Jaegar\'s Apparatus', 'General', 10, 10, 0, 0, 'not used', '2025-2026'),
(35, 'Knife Edges', 'General', 30, 30, 0, 0, 'I UG', '2025-2026'),
(36, 'Weight Bix', 'General', 30, 30, 0, 0, 'I UG', '2025-2026'),
(37, 'Melde\'s Apparatus', 'General', 17, 17, 0, 0, 'I UG', '2025-2026'),
(38, 'Metre Scale', 'General', 74, 74, 0, 0, 'I UG & II UG', '2025-2026'),
(39, 'Meter Scale', 'General', 74, 74, 0, 0, 'I UG & II UG', '2025-2026'),
(40, 'Half Metre Scale', 'General', 58, 58, 0, 0, 'I UG & II UG', '2025-2026'),
(41, 'Travelling Microscope', 'General', 2, 2, 0, 0, 'I UG & II UG', '2025-2026'),
(42, 'Torisional pendulum Disc', 'General', 10, 10, 0, 0, 'I UG', '2025-2026'),
(43, 'Torisional pendulum Rod', 'General', 2, 2, 0, 0, 'I UG', '2025-2026'),
(44, 'Digital Balance', 'General', 3, 1, 2, 0, 'I UG', '2025-2026'),
(45, 'Meld\'s String Apparatus', 'General', 4, 4, 0, 0, 'I UG', '2025-2026'),
(46, 'G-clamp', 'General', 34, 34, 0, 0, 'I UG', '2025-2026'),
(47, 'Lees Disc', 'General', 11, 11, 0, 0, 'I UG', '2025-2026'),
(48, 'Termo couple', 'General', 13, 13, 0, 0, 'I UG', '2025-2026'),
(49, 'Spring Balance', 'General', 44, 44, 0, 0, 'I UG', '2025-2026'),
(50, 'Spherical calorimeter', 'General', 22, 22, 0, 0, 'I UG', '2025-2026'),
(51, 'Coil Grass', 'General', 28, 28, 0, 0, 'not used', '2025-2026'),
(52, 'Boss Heads', 'General', 53, 53, 0, 0, 'All UG', '2025-2026'),
(53, 'Coil Glass', 'Consumable', 28, 28, 0, 0, 'not used', '2025-2026'),
(54, 'Calorimeter(Big)', 'General', 0, 0, 0, 0, 'not used', '2025-2026'),
(55, 'Calorimeter(Small)', 'General', 0, 0, 0, 0, 'I UG', '2025-2026'),
(56, 'Calorimeter Spherical', 'General', 0, 0, 0, 0, 'I UG', '2025-2026'),
(57, 'Joule\'s Heating Coil', 'General', 0, 0, 0, 0, 'not used', '2025-2026'),
(58, 'Lechlanche Cell', 'General', 15, 15, 0, 0, 'not used', '2025-2026'),
(59, 'Daniel Cell', 'General', 12, 12, 0, 0, 'not used', '2025-2026'),
(60, 'Thermometer 360 degree', 'Consumable', 0, 0, 0, 0, 'I UG & III UG', '2025-2026'),
(61, 'Thermometer 50*1/10', 'Consumable', 0, 0, 0, 0, 'I UG & III UG', '2025-2026'),
(62, 'Thermometer 50*1/5', 'Consumable', 0, 0, 0, 0, 'I UG & III UG', '2025-2026'),
(63, 'Thermometer 100*1', 'Consumable', 0, 0, 0, 0, 'I UG & III UG', '2025-2026'),
(64, 'Thermometer 100*1/10', 'Consumable', 0, 0, 0, 0, 'I UG & III UG', '2025-2026'),
(65, 'Thermometer 100*1/2', 'Consumable', 0, 0, 0, 0, 'I UG & III UG', '2025-2026'),
(66, 'Copper Vessel(Big)', 'General', 0, 0, 0, 0, 'III UG', '2025-2026'),
(67, 'Stream Generator', 'General', 0, 0, 0, 0, 'III UG', '2025-2026'),
(68, 'Solid Heater', 'General', 0, 0, 0, 0, 'III UG', '2025-2026'),
(69, 'Specific Gravity Bottle', 'General', 0, 0, 0, 0, 'III UG', '2025-2026'),
(70, 'Electronics Heater', 'General', 5, 3, 2, 0, 'III UG', '2025-2026');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`) VALUES
(1, 'admin', '1234'),
(2, 'lab', 'lab123');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `fridge_instruments`
--
ALTER TABLE `fridge_instruments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pg_instruments`
--
ALTER TABLE `pg_instruments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `store_instruments`
--
ALTER TABLE `store_instruments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ug1_instruments`
--
ALTER TABLE `ug1_instruments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ug_instruments`
--
ALTER TABLE `ug_instruments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `fridge_instruments`
--
ALTER TABLE `fridge_instruments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `pg_instruments`
--
ALTER TABLE `pg_instruments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=86;

--
-- AUTO_INCREMENT for table `store_instruments`
--
ALTER TABLE `store_instruments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=95;

--
-- AUTO_INCREMENT for table `ug1_instruments`
--
ALTER TABLE `ug1_instruments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=187;

--
-- AUTO_INCREMENT for table `ug_instruments`
--
ALTER TABLE `ug_instruments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=72;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
