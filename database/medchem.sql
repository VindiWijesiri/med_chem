-- ============================================================================
-- MedChem Laboratory - Chemical and Medical Laboratory
-- Database Schema & Seed Data for phpMyAdmin / MySQL (MariaDB 10.4+)
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `medchem_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `medchem_db`;

-- ----------------------------------------------------------------------------
-- 1. Laboratory Divisions (Two Specialised Divisions from PDF)
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `lab_divisions` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `slug` VARCHAR(60) NOT NULL UNIQUE,
  `name` VARCHAR(120) NOT NULL,
  `tagline` VARCHAR(200) NOT NULL,
  `description` TEXT NOT NULL,
  `accent_color` VARCHAR(20) NOT NULL DEFAULT '#1B9CE5',
  `icon_name` VARCHAR(50) NOT NULL DEFAULT 'flask',
  `display_order` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `lab_divisions` (`slug`, `name`, `tagline`, `description`, `accent_color`, `icon_name`, `display_order`) VALUES
('chemistry-laboratory',
 'Chemistry Laboratory',
 'Water, Wastewater, Food, Chemical & Environmental Analysis',
 'Our Chemistry Laboratory focuses on precision testing and analytical profiling of drinking water, industrial wastewater, food & beverages, agricultural inputs, and complex chemical and environmental samples to safeguard environmental safety and regulatory compliance.',
 '#1B9CE5',
 'flask-conical',
 1),
('medical-laboratory',
 'Medical Laboratory',
 'Clinical Diagnostics, Haematology, Biochemistry & Urinalysis',
 'Our Medical Laboratory provides reliable clinical diagnostic services including full blood counts, biochemical panels, urinalysis, serology, and preventive health screening—delivering fast, accurate results to support clinicians and patient healthcare.',
 '#1FA84F',
 'microscope',
 2)
ON DUPLICATE KEY UPDATE
  `name` = VALUES(`name`),
  `tagline` = VALUES(`tagline`),
  `description` = VALUES(`description`);

-- ----------------------------------------------------------------------------
-- 2. Laboratory Services & Tests
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `lab_services` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `division_id` INT UNSIGNED NOT NULL,
  `category` VARCHAR(100) NOT NULL,
  `title` VARCHAR(160) NOT NULL,
  `summary` TEXT NOT NULL,
  `parameters` TEXT NOT NULL COMMENT 'Comma-separated list of key parameters',
  `turnaround_time` VARCHAR(80) NOT NULL DEFAULT '24 - 48 Hours',
  `sample_type` VARCHAR(100) NOT NULL DEFAULT 'Standard Sample',
  `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
  `display_order` INT UNSIGNED NOT NULL DEFAULT 1,
  CONSTRAINT `fk_services_division` FOREIGN KEY (`division_id`) REFERENCES `lab_divisions`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `lab_services` (`division_id`, `category`, `title`, `summary`, `parameters`, `turnaround_time`, `sample_type`, `is_featured`, `display_order`) VALUES
-- Chemistry Laboratory (division_id = 1)
(1, 'Water Analysis', 'Potable & Drinking Water Quality', 'Comprehensive physico-chemical and microbiological evaluation for municipal, bottled, RO, and well water against SLS 614 and WHO standards.', 'pH, Turbidity, TDS, Electrical Conductivity, Total Hardness, Chloride, Iron, Nitrate, Nitrite, E. coli & Total Coliforms', '24 - 48 Hours', 'Sterile Water Bottle (500 mL - 1 L)', 1, 1),
(1, 'Wastewater & Effluent', 'Industrial Wastewater & CEA Compliance', 'Regulatory effluent monitoring for factories, hotels, and treatment plants ensuring full compliance with Central Environmental Authority (CEA) discharge tolerances.', 'BOD5, COD, TSS, Oil & Grease, Ammoniacal Nitrogen, Heavy Metals (Pb, Cr, Cd, Cu, Zn), Sulfides, Phenols', '3 - 5 Working Days', 'Composite / Grab Effluent Sample', 1, 2),
(1, 'Food & Beverage', 'Food Safety & Nutritional Profiling', 'Analytical testing for food manufacturers, exporters, and hospitality operators covering chemical composition, preservatives, contaminants, and shelf-life stability.', 'Moisture, Ash, Protein, Fat, Brix, Acidity, Heavy Metals, Aflatoxins, Preservatives, Total Plate Count, Salmonella', '3 - 5 Working Days', 'Sealed Food Sample (250 g)', 1, 3),
(1, 'Chemical & Environmental', 'Soil, Fertilizer & Industrial Chemicals', 'Quantitative chemical assay and trace-element characterization for agricultural soils, organic/inorganic fertilizers, raw materials, and environmental matrices.', 'NPK Ratio, Organic Carbon, Heavy Metal Screening, Moisture, pH, Cation Exchange, Purity Assay', '2 - 4 Working Days', 'Clean Polythene / Glass Container', 0, 4),

-- Medical Laboratory (division_id = 2)
(2, 'Blood Testing', 'Clinical Haematology & Coagulation', 'Automated cell-counting and peripheral blood morphology supporting routine checkups, pre-operative screening, and haematological investigations.', 'Full Blood Count (FBC/CBC), Haemoglobin, ESR, Blood Grouping & Rh, Platelet Count, PT/INR, APTT, Reticulocyte Count', 'Same Day (2 - 4 Hours)', 'EDTA / Citrate Whole Blood', 1, 5),
(2, 'Blood Testing', 'Clinical Biochemistry & Metabolic Panels', 'High-throughput photometric and ISE assays for organ function, lipid metabolism, and glycaemic control.', 'Fasting Blood Glucose, HbA1c, Lipid Profile, Liver Function Test (LFT), Renal Function Test (RFT), Serum Electrolytes, Uric Acid', 'Same Day (3 - 6 Hours)', 'Serum / Fluoride-Oxalate Blood', 1, 6),
(2, 'Urine Testing', 'Routine Urinalysis & Microbiology Culture', 'Complete physical, chemical, and microscopic urine examination alongside targeted culture and antibiotic susceptibility testing.', 'Urine Full Report (UFR), Microalbumin, Urine Sugar & Ketones, Urine Culture & ABST, 24-Hour Urinary Protein', 'Same Day (UFR) / 48h (Culture)', 'Midstream Sterile Urine Container', 1, 7),
(2, 'Serology & Immunology', 'Hormone Assays & Infectious Screening', 'Sensitive immunoassay testing for endocrine health, inflammatory markers, and infectious disease diagnostics.', 'TSH, Free T3, Free T4, CRP, Dengue NS1 & IgG/IgM, Hepatitis B & C, HIV Screening, Vitamin D, Ferritin', 'Same Day - 24 Hours', 'Clotted Serum Sample', 0, 8);

-- ----------------------------------------------------------------------------
-- 3. Quality Policy & Standards
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `quality_standards` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `code` VARCHAR(40) NOT NULL,
  `title` VARCHAR(150) NOT NULL,
  `description` TEXT NOT NULL,
  `pillar` VARCHAR(80) NOT NULL,
  `display_order` TINYINT UNSIGNED NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `quality_standards` (`code`, `title`, `description`, `pillar`, `display_order`) VALUES
('ISO/IEC 17025', 'Testing & Calibration Competence', 'Analytical methods in our Chemistry division are aligned with ISO/IEC 17025 principles, ensuring metrological traceability, validated methods, and uncertainty estimation.', 'Analytical Precision', 1),
('ISO 15189', 'Medical Laboratory Quality', 'Clinical diagnostics follow ISO 15189 quality management practices from pre-analytical sample integrity to verified post-analytical reporting.', 'Clinical Integrity', 2),
('IQC & EQA', 'Internal & External Quality Control', 'Daily multi-level internal quality controls paired with inter-laboratory proficiency testing ensure zero-compromise analytical accuracy.', 'Continuous Verification', 3),
('GLP & SOP', 'Standard Operating Procedures', 'Every instrument calibration, reagent lot, and sample chain-of-custody is logged under strict Good Laboratory Practice protocols.', 'Traceability', 4);

-- ----------------------------------------------------------------------------
-- 4. Training & Consultancy Programs
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `training_programs` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `type` ENUM('Training', 'Consultancy') NOT NULL,
  `title` VARCHAR(160) NOT NULL,
  `audience` VARCHAR(120) NOT NULL,
  `duration` VARCHAR(60) NOT NULL,
  `description` TEXT NOT NULL,
  `deliverables` TEXT NOT NULL,
  `display_order` TINYINT UNSIGNED NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `training_programs` (`type`, `title`, `audience`, `duration`, `description`, `deliverables`, `display_order`) VALUES
('Training', 'ISO/IEC 17025 & ISO 15189 Quality Management Workshop', 'Lab Managers, QA Officers & Analysts', '3 Days (Hands-On)', 'Practical training on laboratory documentation, internal auditing, method validation, and measurement uncertainty.', 'Certificate of Competence, SOP Templates, Audit Checklists', 1),
('Training', 'Water & Wastewater Analytical Techniques', 'Environmental Officers & Plant Operators', '2 Days (Lab + Theory)', 'Hands-on instrumental and wet-chemistry training covering BOD, COD, TSS, spectrophotometry, and sampling protocols.', 'Practical Lab Manual, Sampling SOP Guide, Assessment Certificate', 2),
('Training', 'Clinical Phlebotomy, Biosafety & Pre-Analytical QA', 'Medical Lab Technicians & Healthcare Staff', '2 Days', 'Best practices in venipuncture, sample preservation, biohazard containment, and error reduction.', 'Biosafety Kit Guide, Competency Assessment', 3),
('Consultancy', 'Laboratory Setup & Accreditation Readiness', 'Industrial & Clinical Startups', 'Custom Engagement', 'End-to-end advisory on laboratory floor-plan design, equipment selection, SOP authoring, and accreditation gap-analysis.', 'Facility Layout Blueprint, Equipment Spec Sheet, Gap Audit Report', 4),
('Consultancy', 'Effluent Monitoring & CEA Regulatory Advisory', 'Manufacturing, Apparel & Food Industries', 'Ongoing / Retainer', 'Root-cause chemical diagnostics for effluent treatment plants (ETP) and ongoing environmental compliance reporting.', 'Monthly Compliance Dossier, Treatment Optimization Plan', 5);

-- ----------------------------------------------------------------------------
-- 5. Contact Inquiries & Sample Booking Requests
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `contact_inquiries` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `full_name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(40) NOT NULL,
  `division` VARCHAR(80) NOT NULL DEFAULT 'General Inquiry',
  `subject` VARCHAR(180) NOT NULL,
  `message` TEXT NOT NULL,
  `status` ENUM('new', 'in_review', 'resolved') NOT NULL DEFAULT 'new',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 6. Training & Consultancy Requests
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `consultancy_requests` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `organization_name` VARCHAR(150) NOT NULL,
  `contact_person` VARCHAR(120) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(40) NOT NULL,
  `program_type` ENUM('Training', 'Consultancy') NOT NULL DEFAULT 'Training',
  `program_title` VARCHAR(180) NOT NULL,
  `participants_count` INT UNSIGNED NOT NULL DEFAULT 1,
  `notes` TEXT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
