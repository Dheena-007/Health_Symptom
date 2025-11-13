--
-- This script will populate your database with basic medical data.
--

-- First, clear any old data to prevent conflicts.
DELETE FROM `symptom_condition_map`;
DELETE FROM `symptoms`;
DELETE FROM `conditions`;

--
-- 1. Insert Conditions (The illnesses)
--
INSERT INTO `conditions` (`id`, `name`, `description`) VALUES
(1, 'Common Cold', 'A mild viral infection of the nose and throat, causing symptoms like a runny nose and sneezing.'),
(2, 'Influenza (Flu)', 'A contagious respiratory illness caused by influenza viruses. Symptoms are often more severe than a cold.'),
(3, 'Migraine', 'A type of headache that can cause severe throbbing pain, usually on one side of the head.'),
(4, 'Allergic Rhinitis', 'An allergic reaction that causes sneezing, congestion, an itchy nose, and a sore throat.');

--
-- 2. Insert Symptoms (The individual symptoms)
--
INSERT INTO `symptoms` (`id`, `symptom`) VALUES
(1, 'fever'),
(2, 'cough'),
(3, 'headache'),
(4, 'sore throat'),
(5, 'runny nose'),
(6, 'body aches'),
(7, 'fatigue'),
(8, 'sneezing');

--
-- 3. Map Symptoms to Conditions (This is the most important part)
-- We use a 'weight' to show how strong a symptom is for a condition.
--
INSERT INTO `symptom_condition_map` (`symptom_id`, `condition_id`, `weight`) VALUES
-- Common Cold Symptoms
(2, 1, 1.0), -- cough -> Common Cold
(4, 1, 1.0), -- sore throat -> Common Cold
(5, 1, 1.0), -- runny nose -> Common Cold
(8, 1, 1.0), -- sneezing -> Common Cold

-- Influenza (Flu) Symptoms
(1, 2, 1.5), -- fever (strong indicator) -> Flu
(2, 2, 1.0), -- cough -> Flu
(3, 2, 1.0), -- headache -> Flu
(6, 2, 1.5), -- body aches (strong indicator) -> Flu
(7, 2, 1.2), -- fatigue -> Flu

-- Migraine Symptoms
(3, 3, 2.0), -- headache (very strong indicator) -> Migraine

-- Allergic Rhinitis Symptoms
(5, 4, 1.0), -- runny nose -> Allergic Rhinitis
(8, 4, 1.2); -- sneezing (stronger indicator) -> Allergic Rhinitis