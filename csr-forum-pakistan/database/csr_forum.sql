-- ============================================================
-- CSR Forum Pakistan — Full Database Schema + Seed Data
-- How to use: Open phpMyAdmin → Import → select this file
-- ============================================================

CREATE DATABASE IF NOT EXISTS csr_forum_pk
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE csr_forum_pk;

-- --------------------------------------------------------
-- Site-wide settings (editable directly in phpMyAdmin)
-- --------------------------------------------------------
CREATE TABLE site_settings (
  setting_key   VARCHAR(100) PRIMARY KEY,
  setting_value TEXT
) ENGINE=InnoDB;

INSERT INTO site_settings VALUES
('site_name',       'CSR Forum Pakistan'),
('site_tagline',    'Empowering Communities Through CSR'),
('founded_year',    '2022'),
('contact_email',   'info@csrforum.pk'),
('contact_phone',   '+92 21 1234 5678'),
('contact_address', 'Karachi, Sindh, Pakistan'),
('social_facebook', 'https://facebook.com/csrforumpk'),
('social_twitter',  'https://x.com/csrforumpk'),
('social_linkedin', 'https://linkedin.com/company/csrforumpk'),
('social_instagram','https://instagram.com/csrforumpk'),
('about_intro',     'CSR Forum Pakistan is a platform dedicated to promoting corporate social responsibility, sustainability, and social impact initiatives across Pakistan. We bridge the gap between corporate organizations, NGOs, and underserved communities to create sustainable and meaningful impact.'),
('about_mission',   'To create an empowered Pakistan by fostering collaboration between corporations, development organizations, civil society, and communities to implement impactful CSR initiatives.'),
('about_vision',    'To redefine Corporate Social Responsibility as a strategic tool that drives sustainable social transformation and improves lives across Pakistan.');

-- --------------------------------------------------------
-- Impact stats (ledger strip on homepage + impact page)
-- --------------------------------------------------------
CREATE TABLE impact_stats (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  label         VARCHAR(100) NOT NULL,
  value         VARCHAR(50)  NOT NULL,
  display_order INT DEFAULT 0
) ENGINE=InnoDB;

INSERT INTO impact_stats (label, value, display_order) VALUES
('Students Engaged',      '10,000+', 1),
('Partner Organizations', '50+',      2),
('Projects Completed',    '30+',      3),
('Cities Reached',        '12+',      4);

-- --------------------------------------------------------
-- Programs
-- --------------------------------------------------------
CREATE TABLE programs (
  id                INT AUTO_INCREMENT PRIMARY KEY,
  title             VARCHAR(150) NOT NULL,
  slug              VARCHAR(180) NOT NULL UNIQUE,
  summary           VARCHAR(320),
  overview          TEXT,
  objectives        TEXT,
  target_audience   VARCHAR(255),
  impact            TEXT,
  image             VARCHAR(255),
  registration_open TINYINT(1) DEFAULT 1,
  status            ENUM('draft','published') DEFAULT 'published',
  created_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO programs
  (title, slug, summary, overview, objectives, target_audience, impact, image, registration_open, status)
VALUES
('LeadSIP',
 'leadsip',
 'A leadership and social impact program equipping youth to drive community change across Pakistan.',
 'LeadSIP (Leadership & Social Impact Program) is CSR Forum Pakistan''s flagship youth development initiative. It equips young people aged 18–28 with leadership skills, mentorship connections, and structured community project experience.',
 'Build grassroots leadership capacity in Pakistani youth.\nConnect participants with corporate and NGO mentors.\nDeliver at least one measurable community project per cohort.',
 'University students and young professionals aged 18–28',
 'Over 2,000 youth trained since launch, with 150+ community projects delivered across 8 cities.',
 '', 1, 'published'),

('CSLP',
 'cslp',
 'Community Service Learning Program combining structured learning with real hands-on service.',
 'CSLP pairs academic learning with structured community service, helping university students understand Pakistan''s social challenges while actively contributing to solutions in their own cities.',
 'Promote civic responsibility among university students.\nPair academic learning with direct service hours.\nDocument measurable community outcomes each semester.',
 'College and university students (all disciplines)',
 'Active in 12 cities with 800+ student volunteers engaged annually.',
 '', 1, 'published'),

('Ascend',
 'ascend',
 'A social entrepreneurship incubator supporting early-stage ventures with mentorship and tools.',
 'Ascend provides early-stage social entrepreneurs with a structured 12-week incubation program, connecting them with mentors, seed funding networks, and peer cohorts working on Pakistan''s most pressing development challenges.',
 'Identify and select high-potential social ventures.\nDeliver structured curriculum on business model and impact measurement.\nConnect founders to investors and corporate partners.',
 'Early-stage social entrepreneurs and impact-driven startup founders',
 '40+ ventures incubated; ventures supported over 5,000 indirect beneficiaries collectively.',
 '', 1, 'published'),

('Impact Week',
 'impact-week',
 'CSR Forum Pakistan''s annual flagship conference for corporate leaders, NGOs, and government.',
 'Impact Week is the largest CSR conference in Pakistan, gathering 500+ delegates each year from corporations, development organizations, and government to share CSR best practices, launch new partnerships, and recognise outstanding social impact work.',
 'Create a platform for cross-sector dialogue on CSR and sustainability.\nShowcase impactful CSR case studies and success stories.\nFacilitate new partnerships and collaborative projects.',
 'Corporate CSR teams, NGO leaders, government officials, media, and students',
 'Attended by 500+ delegates and 80+ organizations in each annual edition.',
 '', 1, 'published');

-- --------------------------------------------------------
-- Program registrations
-- --------------------------------------------------------
CREATE TABLE program_registrations (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  program_id INT NOT NULL,
  full_name  VARCHAR(150) NOT NULL,
  email      VARCHAR(150) NOT NULL,
  phone      VARCHAR(30),
  message    TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (program_id) REFERENCES programs(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- --------------------------------------------------------
-- CSR Initiatives
-- --------------------------------------------------------
CREATE TABLE csr_initiatives (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  title        VARCHAR(150) NOT NULL,
  slug         VARCHAR(180) NOT NULL UNIQUE,
  category     VARCHAR(100),
  organization VARCHAR(150),
  summary      VARCHAR(320),
  description  TEXT,
  image        VARCHAR(255),
  status       ENUM('draft','published') DEFAULT 'published',
  created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO csr_initiatives
  (title, slug, category, organization, summary, description, image, status)
VALUES
('Clean Water for Schools',
 'clean-water-for-schools',
 'Community Development',
 'Partner Corporate Group',
 'Installing clean water filtration systems in 60 public schools across rural Sindh.',
 'In partnership with a leading corporate group, CSR Forum Pakistan coordinated the installation of water filtration units across 60 public schools in rural Sindh. The project directly benefited over 18,000 students and staff who previously had no access to safe drinking water on school premises. Installations were completed in under six months, with maintenance training provided to school management committees.',
 '', 'published'),

('Urban Tree Plantation Drive',
 'urban-tree-plantation-drive',
 'Climate Action',
 'Green Pakistan Coalition',
 'A city-wide drive planting 25,000 saplings with corporate teams and volunteers.',
 'Over 25,000 saplings were planted across Karachi and Lahore through a coordinated volunteer and corporate-employee plantation campaign. The drive engaged over 1,200 volunteers from 18 corporate partners over four weekends. All plantation sites were GPS-tagged for monitoring, with a 12-month survival audit built into the project design.',
 '', 'published'),

('Women in Tech Fellowship',
 'women-in-tech-fellowship',
 'Youth Empowerment',
 'TechForward Pakistan',
 'A fellowship equipping 300 women from underserved areas with digital and freelancing skills.',
 'The Women in Tech Fellowship trained 300 women from low-income communities in Karachi, Lahore, and Multan in digital literacy, design tools, and freelancing platforms. Within six months of graduation, 65% of participants had secured income-generating digital work. The program is now in its second cohort with expansion to Peshawar and Quetta planned for 2026.',
 '', 'published');

-- --------------------------------------------------------
-- Impact Stories
-- --------------------------------------------------------
CREATE TABLE impact_stories (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  title      VARCHAR(150) NOT NULL,
  slug       VARCHAR(180) NOT NULL UNIQUE,
  category   VARCHAR(100),
  summary    VARCHAR(320),
  content    TEXT,
  image      VARCHAR(255),
  status     ENUM('draft','published') DEFAULT 'published',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO impact_stories (title, slug, category, summary, content, image, status)
VALUES
('From Volunteer to Changemaker',
 'from-volunteer-to-changemaker',
 'Youth Achievement',
 'How a LeadSIP graduate returned to her hometown and launched a literacy program serving 200 children a week.',
 'Ayesha joined LeadSIP in 2023 as a final-year education student from Multan, uncertain about what she could actually do with a degree. Two weeks into the program''s community project module, she had a plan. By the time she graduated from LeadSIP that December, she had already run her first three tutoring sessions in her neighbourhood.\n\nToday, her initiative — Community Qalam — runs six days a week in a borrowed room in Multan''s Wapda Town neighbourhood. Over 200 children between ages 6 and 14 attend regularly. Ayesha has brought in four other LeadSIP alumni as volunteer teachers, and three local businesses now sponsor stationary and books.\n\n"CSR Forum gave me a structure to turn an idea into a plan," she says. "And a community of people who took it seriously before I did."',
 '', 'published'),

('Restoring the Mangroves of Thatta',
 'restoring-the-mangroves',
 'Environmental Project',
 'A coastal project that revived 40 hectares of mangrove forest and restored fish stock for local fishing communities.',
 'For decades, the mangrove forests along the Sindh coastline near Thatta have been shrinking — cleared for shrimp farming, damaged by pollution, and starved of freshwater by upstream diversions. For the fishing communities who depend on the estuary, that degradation has meant falling catches and rising vulnerability to storm surges.\n\nIn 2024, CSR Forum Pakistan partnered with three corporate sponsors and a local coastal conservation NGO to plant and protect 40 hectares of mangrove across four sites near Thatta. Over 300 local community members were trained and employed as forest guards and nursery workers.\n\nOne year later, the project''s monitoring team recorded a 28% increase in juvenile fish species in the restored zones — and not a single site suffered serious damage during the 2024 monsoon cyclone season.',
 '', 'published');

-- --------------------------------------------------------
-- News & Updates
-- --------------------------------------------------------
CREATE TABLE news (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  title        VARCHAR(150) NOT NULL,
  slug         VARCHAR(180) NOT NULL UNIQUE,
  category     VARCHAR(100),
  excerpt      VARCHAR(320),
  content      TEXT,
  image        VARCHAR(255),
  status       ENUM('draft','published') DEFAULT 'published',
  published_at DATE,
  created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO news (title, slug, category, excerpt, content, image, status, published_at)
VALUES
('CSR Forum Pakistan Announces Impact Week 2026',
 'impact-week-2026-announcement',
 'Announcement',
 'Registration is now open for our flagship annual CSR conference. Over 500 delegates and 80 organizations are expected to attend.',
 'CSR Forum Pakistan is pleased to announce that registration for Impact Week 2026 is now open. This year''s conference will be held in Karachi and will bring together more than 500 delegates from corporations, NGOs, and government bodies to discuss the future of CSR and sustainability in Pakistan.\n\nThe event will feature keynote addresses, panel discussions on ESG reporting, a startup showcase from Ascend alumni, and an awards ceremony recognising Pakistan''s most impactful CSR projects of the year.\n\nEarly registration is available until 31 May 2026. Visit the Get Involved page or contact us directly to reserve your spot.',
 '', 'published', '2026-04-01'),

('LeadSIP Expands to Five New Cities in 2026',
 'leadsip-expansion-2026',
 'Program Update',
 'LeadSIP will now reach youth in Multan, Peshawar, Quetta, Hyderabad, and Faisalabad through a new partnership.',
 'Thanks to a new partnership with a consortium of corporate sponsors, the LeadSIP youth leadership program will expand to five additional cities in 2026 — Multan, Peshawar, Quetta, Hyderabad, and Faisalabad — effectively doubling the program''s geographic reach.\n\nEach new city will run an initial cohort of 60 participants through the full 12-week LeadSIP curriculum, with local NGOs onboarded as delivery partners. Applications for the new city cohorts open in May 2026.\n\n"This expansion means that for the first time, a young person in Quetta has the same leadership development opportunity as one in Karachi," said CSR Forum Pakistan''s program director.',
 '', 'published', '2026-03-12');

-- --------------------------------------------------------
-- Partners
-- --------------------------------------------------------
CREATE TABLE partners (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  name          VARCHAR(150) NOT NULL,
  logo          VARCHAR(255),
  website       VARCHAR(255),
  description   VARCHAR(320),
  partner_type  VARCHAR(100),
  display_order INT DEFAULT 0,
  status        ENUM('active','inactive') DEFAULT 'active',
  created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO partners (name, logo, website, description, partner_type, display_order)
VALUES
('Green Pakistan Coalition', '', 'https://example.org', 'A national coalition driving environmental restoration and climate resilience programs.',        'NGO Partner',         1),
('TechForward Pakistan',     '', 'https://example.org', 'Supporting digital skills development and tech-enabled CSR delivery across Pakistan.',         'Corporate Partner',    2),
('National Youth Council',   '', 'https://example.org', 'Government body co-delivering youth development and civic engagement programs.',               'Government Partner',   3),
('Indus Development Trust',  '', 'https://example.org', 'Rural development NGO working on water, health, and education in Sindh and Balochistan.',      'NGO Partner',         4),
('Atlas Energy Group',       '', 'https://example.org', 'Corporate partner funding LeadSIP and CSLP delivery across Southern Punjab.',                  'Corporate Partner',    5),
('City Foundation Karachi',  '', 'https://example.org', 'Urban welfare foundation partnering on community service and education projects in Karachi.',  'Foundation Partner',   6);

-- --------------------------------------------------------
-- Resources (downloadable reports / toolkits)
-- --------------------------------------------------------
CREATE TABLE resources (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  title       VARCHAR(150) NOT NULL,
  description VARCHAR(320),
  file_path   VARCHAR(255) NOT NULL,
  file_type   VARCHAR(20),
  category    VARCHAR(100),
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- --------------------------------------------------------
-- Get Involved submissions
-- --------------------------------------------------------
CREATE TABLE get_involved_submissions (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  full_name     VARCHAR(150) NOT NULL,
  email         VARCHAR(150) NOT NULL,
  phone         VARCHAR(30),
  interest_area ENUM('volunteer','youth_program','internship','partnership','donation') NOT NULL,
  message       TEXT,
  created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- --------------------------------------------------------
-- Contact messages
-- --------------------------------------------------------
CREATE TABLE contact_messages (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  full_name  VARCHAR(150) NOT NULL,
  email      VARCHAR(150) NOT NULL,
  subject    VARCHAR(200),
  message    TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
