<?php
/**
 * MedChem Laboratory - Database Configuration & Helper
 * Compatible with XAMPP / phpMyAdmin (MySQL / MariaDB)
 */

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'medchem_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

/**
 * Returns a shared PDO instance or null if database is not yet initialized.
 */
function getDbConnection(): ?PDO
{
    static $pdo = null;
    static $attempted = false;

    if ($attempted) {
        return $pdo;
    }
    $attempted = true;

    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', DB_HOST, DB_NAME, DB_CHARSET);
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
        PDO::ATTR_TIMEOUT            => 1,
    ];

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    } catch (PDOException $e) {
        // Gracefully return null so pages render with built-in fallback data
        // until database/medchem.sql is imported via phpMyAdmin.
        $pdo = null;
    }

    return $pdo;
}

/**
 * Fetch all lab divisions with fallback data if DB is offline.
 */
function getLabDivisions(): array
{
    $pdo = getDbConnection();
    if ($pdo) {
        try {
            $stmt = $pdo->query('SELECT * FROM lab_divisions ORDER BY display_order ASC');
            $rows = $stmt->fetchAll();
            if (!empty($rows)) {
                return $rows;
            }
        } catch (PDOException $e) {
            // Fall through to default dataset
        }
    }

    return [
        [
            'id' => 1,
            'slug' => 'chemistry-laboratory',
            'name' => 'Chemistry Laboratory',
            'tagline' => 'Water, Wastewater, Food, Chemical & Environmental Analysis',
            'description' => 'Our Chemistry Laboratory focuses on precision testing and analytical profiling of drinking water, industrial wastewater, food & beverages, agricultural inputs, and complex chemical and environmental samples to safeguard environmental safety and regulatory compliance.',
            'accent_color' => '#1B9CE5',
            'icon_name' => 'flask-conical',
        ],
        [
            'id' => 2,
            'slug' => 'medical-laboratory',
            'name' => 'Medical Laboratory',
            'tagline' => 'Clinical Diagnostics, Haematology, Biochemistry & Urinalysis',
            'description' => 'Our Medical Laboratory provides reliable clinical diagnostic services including full blood counts, biochemical panels, urinalysis, serology, and preventive health screening—delivering fast, accurate results to support clinicians and patient healthcare.',
            'accent_color' => '#1FA84F',
            'icon_name' => 'microscope',
        ],
    ];
}

/**
 * Fetch lab services optionally filtered by division slug.
 */
function getLabServices(?string $divisionSlug = null): array
{
    $pdo = getDbConnection();
    if ($pdo) {
        try {
            if ($divisionSlug) {
                $stmt = $pdo->prepare(
                    'SELECT s.*, d.slug AS division_slug, d.name AS division_name
                     FROM lab_services s
                     INNER JOIN lab_divisions d ON d.id = s.division_id
                     WHERE d.slug = :slug
                     ORDER BY s.display_order ASC'
                );
                $stmt->execute([':slug' => $divisionSlug]);
            } else {
                $stmt = $pdo->query(
                    'SELECT s.*, d.slug AS division_slug, d.name AS division_name
                     FROM lab_services s
                     INNER JOIN lab_divisions d ON d.id = s.division_id
                     ORDER BY s.display_order ASC'
                );
            }
            $rows = $stmt->fetchAll();
            if (!empty($rows)) {
                return $rows;
            }
        } catch (PDOException $e) {
            // Fall through to default dataset
        }
    }

    $fallback = [
        [
            'division_id' => 1, 'division_slug' => 'chemistry-laboratory', 'division_name' => 'Chemistry Laboratory',
            'category' => 'Water Analysis', 'title' => 'Potable & Drinking Water Quality',
            'summary' => 'Comprehensive physico-chemical and microbiological evaluation for municipal, bottled, RO, and well water against SLS 614 and WHO standards.',
            'parameters' => 'pH, Turbidity, TDS, Electrical Conductivity, Total Hardness, Chloride, Iron, Nitrate, Nitrite, E. coli & Total Coliforms',
            'turnaround_time' => '24 - 48 Hours', 'sample_type' => 'Sterile Water Bottle (500 mL - 1 L)', 'is_featured' => 1,
        ],
        [
            'division_id' => 1, 'division_slug' => 'chemistry-laboratory', 'division_name' => 'Chemistry Laboratory',
            'category' => 'Wastewater & Effluent', 'title' => 'Industrial Wastewater & CEA Compliance',
            'summary' => 'Regulatory effluent monitoring for factories, hotels, and treatment plants ensuring full compliance with Central Environmental Authority (CEA) discharge tolerances.',
            'parameters' => 'BOD5, COD, TSS, Oil & Grease, Ammoniacal Nitrogen, Heavy Metals (Pb, Cr, Cd, Cu, Zn), Sulfides, Phenols',
            'turnaround_time' => '3 - 5 Working Days', 'sample_type' => 'Composite / Grab Effluent Sample', 'is_featured' => 1,
        ],
        [
            'division_id' => 1, 'division_slug' => 'chemistry-laboratory', 'division_name' => 'Chemistry Laboratory',
            'category' => 'Food & Beverage', 'title' => 'Food Safety & Nutritional Profiling',
            'summary' => 'Analytical testing for food manufacturers, exporters, and hospitality operators covering chemical composition, preservatives, contaminants, and shelf-life stability.',
            'parameters' => 'Moisture, Ash, Protein, Fat, Brix, Acidity, Heavy Metals, Aflatoxins, Preservatives, Total Plate Count, Salmonella',
            'turnaround_time' => '3 - 5 Working Days', 'sample_type' => 'Sealed Food Sample (250 g)', 'is_featured' => 1,
        ],
        [
            'division_id' => 1, 'division_slug' => 'chemistry-laboratory', 'division_name' => 'Chemistry Laboratory',
            'category' => 'Chemical & Environmental', 'title' => 'Soil, Fertilizer & Industrial Chemicals',
            'summary' => 'Quantitative chemical assay and trace-element characterization for agricultural soils, organic/inorganic fertilizers, raw materials, and environmental matrices.',
            'parameters' => 'NPK Ratio, Organic Carbon, Heavy Metal Screening, Moisture, pH, Cation Exchange, Purity Assay',
            'turnaround_time' => '2 - 4 Working Days', 'sample_type' => 'Clean Polythene / Glass Container', 'is_featured' => 0,
        ],
        [
            'division_id' => 2, 'division_slug' => 'medical-laboratory', 'division_name' => 'Medical Laboratory',
            'category' => 'Blood Testing', 'title' => 'Clinical Haematology & Coagulation',
            'summary' => 'Automated cell-counting and peripheral blood morphology supporting routine checkups, pre-operative screening, and haematological investigations.',
            'parameters' => 'Full Blood Count (FBC/CBC), Haemoglobin, ESR, Blood Grouping & Rh, Platelet Count, PT/INR, APTT, Reticulocyte Count',
            'turnaround_time' => 'Same Day (2 - 4 Hours)', 'sample_type' => 'EDTA / Citrate Whole Blood', 'is_featured' => 1,
        ],
        [
            'division_id' => 2, 'division_slug' => 'medical-laboratory', 'division_name' => 'Medical Laboratory',
            'category' => 'Blood Testing', 'title' => 'Clinical Biochemistry & Metabolic Panels',
            'summary' => 'High-throughput photometric and ISE assays for organ function, lipid metabolism, and glycaemic control.',
            'parameters' => 'Fasting Blood Glucose, HbA1c, Lipid Profile, Liver Function Test (LFT), Renal Function Test (RFT), Serum Electrolytes, Uric Acid',
            'turnaround_time' => 'Same Day (3 - 6 Hours)', 'sample_type' => 'Serum / Fluoride-Oxalate Blood', 'is_featured' => 1,
        ],
        [
            'division_id' => 2, 'division_slug' => 'medical-laboratory', 'division_name' => 'Medical Laboratory',
            'category' => 'Urine Testing', 'title' => 'Routine Urinalysis & Microbiology Culture',
            'summary' => 'Complete physical, chemical, and microscopic urine examination alongside targeted culture and antibiotic susceptibility testing.',
            'parameters' => 'Urine Full Report (UFR), Microalbumin, Urine Sugar & Ketones, Urine Culture & ABST, 24-Hour Urinary Protein',
            'turnaround_time' => 'Same Day (UFR) / 48h (Culture)', 'sample_type' => 'Midstream Sterile Urine Container', 'is_featured' => 1,
        ],
        [
            'division_id' => 2, 'division_slug' => 'medical-laboratory', 'division_name' => 'Medical Laboratory',
            'category' => 'Serology & Immunology', 'title' => 'Hormone Assays & Infectious Screening',
            'summary' => 'Sensitive immunoassay testing for endocrine health, inflammatory markers, and infectious disease diagnostics.',
            'parameters' => 'TSH, Free T3, Free T4, CRP, Dengue NS1 & IgG/IgM, Hepatitis B & C, HIV Screening, Vitamin D, Ferritin',
            'turnaround_time' => 'Same Day - 24 Hours', 'sample_type' => 'Clotted Serum Sample', 'is_featured' => 0,
        ],
    ];

    if ($divisionSlug) {
        return array_values(array_filter($fallback, fn($item) => $item['division_slug'] === $divisionSlug));
    }
    return $fallback;
}

/**
 * Fetch quality standards with fallback.
 */
function getQualityStandards(): array
{
    $pdo = getDbConnection();
    if ($pdo) {
        try {
            $rows = $pdo->query('SELECT * FROM quality_standards ORDER BY display_order ASC')->fetchAll();
            if (!empty($rows)) {
                return $rows;
            }
        } catch (PDOException $e) {
            // Fall through
        }
    }

    return [
        ['code' => 'ISO/IEC 17025', 'title' => 'Testing & Calibration Competence', 'description' => 'Analytical methods in our Chemistry division are aligned with ISO/IEC 17025 principles, ensuring metrological traceability, validated methods, and uncertainty estimation.', 'pillar' => 'Analytical Precision'],
        ['code' => 'ISO 15189', 'title' => 'Medical Laboratory Quality', 'description' => 'Clinical diagnostics follow ISO 15189 quality management practices from pre-analytical sample integrity to verified post-analytical reporting.', 'pillar' => 'Clinical Integrity'],
        ['code' => 'IQC & EQA', 'title' => 'Internal & External Quality Control', 'description' => 'Daily multi-level internal quality controls paired with inter-laboratory proficiency testing ensure zero-compromise analytical accuracy.', 'pillar' => 'Continuous Verification'],
        ['code' => 'GLP & SOP', 'title' => 'Standard Operating Procedures', 'description' => 'Every instrument calibration, reagent lot, and sample chain-of-custody is logged under strict Good Laboratory Practice protocols.', 'pillar' => 'Traceability'],
    ];
}

/**
 * Fetch training & consultancy programs with fallback.
 */
function getTrainingPrograms(): array
{
    $pdo = getDbConnection();
    if ($pdo) {
        try {
            $rows = $pdo->query('SELECT * FROM training_programs ORDER BY display_order ASC')->fetchAll();
            if (!empty($rows)) {
                return $rows;
            }
        } catch (PDOException $e) {
            // Fall through
        }
    }

    return [
        ['type' => 'Training', 'title' => 'ISO/IEC 17025 & ISO 15189 Quality Management Workshop', 'audience' => 'Lab Managers, QA Officers & Analysts', 'duration' => '3 Days (Hands-On)', 'description' => 'Practical training on laboratory documentation, internal auditing, method validation, and measurement uncertainty.', 'deliverables' => 'Certificate of Competence, SOP Templates, Audit Checklists'],
        ['type' => 'Training', 'title' => 'Water & Wastewater Analytical Techniques', 'audience' => 'Environmental Officers & Plant Operators', 'duration' => '2 Days (Lab + Theory)', 'description' => 'Hands-on instrumental and wet-chemistry training covering BOD, COD, TSS, spectrophotometry, and sampling protocols.', 'deliverables' => 'Practical Lab Manual, Sampling SOP Guide, Assessment Certificate'],
        ['type' => 'Training', 'title' => 'Clinical Phlebotomy, Biosafety & Pre-Analytical QA', 'audience' => 'Medical Lab Technicians & Healthcare Staff', 'duration' => '2 Days', 'description' => 'Best practices in venipuncture, sample preservation, biohazard containment, and error reduction.', 'deliverables' => 'Biosafety Kit Guide, Competency Assessment'],
        ['type' => 'Consultancy', 'title' => 'Laboratory Setup & Accreditation Readiness', 'audience' => 'Industrial & Clinical Startups', 'duration' => 'Custom Engagement', 'description' => 'End-to-end advisory on laboratory floor-plan design, equipment selection, SOP authoring, and accreditation gap-analysis.', 'deliverables' => 'Facility Layout Blueprint, Equipment Spec Sheet, Gap Audit Report'],
        ['type' => 'Consultancy', 'title' => 'Effluent Monitoring & CEA Regulatory Advisory', 'audience' => 'Manufacturing, Apparel & Food Industries', 'duration' => 'Ongoing / Retainer', 'description' => 'Root-cause chemical diagnostics for effluent treatment plants (ETP) and ongoing environmental compliance reporting.', 'deliverables' => 'Monthly Compliance Dossier, Treatment Optimization Plan'],
    ];
}

/**
 * Safe HTML output helper.
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
