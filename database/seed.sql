USE elevate_workforce;

-- =========================
-- ADMIN
-- password: testingtesting
-- =========================
INSERT INTO users (username, email, password, full_name, user_type, email_verified)
VALUES (
    'admin',
    'admin@elevate.com',
    '$2y$10$2MH9ZNzAZLDcRTSxGg4bmuJCyx1MuPkMvQ9qJ5iWf8E8fbYw.Zes.',
    'System Administrator',
    'admin',
    TRUE
);

-- =========================
-- CATEGORIES (EXTENDED)
-- =========================
INSERT INTO categories (name, slug, description, icon) VALUES
('Software Development','software-development','Software engineering roles','fa-code'),
('Data Science','data-science','Data and analytics roles','fa-chart-line'),
('Marketing','marketing','Marketing roles','fa-bullhorn'),
('Sales','sales','Sales & business development','fa-handshake'),
('Design','design','UI/UX & graphic design','fa-paint-brush'),
('Finance','finance','Finance & accounting','fa-dollar-sign'),
('Human Resources','human-resources','HR & recruitment','fa-users'),
('Customer Support','customer-support','Support roles','fa-headset'),
('Cyber Security','cyber-security','Security roles','fa-shield-alt'),
('Cloud Computing','cloud-computing','Cloud & DevOps','fa-cloud'),
('Product Management','product-management','Product roles','fa-box'),
('Quality Assurance','quality-assurance','QA & testing','fa-check-circle'),
('Artificial Intelligence','artificial-intelligence','AI & ML roles','fa-robot'),
('Mobile Development','mobile-development','Mobile app development','fa-mobile-alt');

-- =========================
-- COMPANY USER
-- =========================
INSERT INTO users (username, email, password, full_name, phone, user_type, email_verified)
VALUES (
    'techcorp',
    'company@elevate.com',
    '$2y$10$2MH9ZNzAZLDcRTSxGg4bmuJCyx1MuPkMvQ9qJ5iWf8E8fbYw.Zes.',
    'Tech Corp HR',
    '+1234567890',
    'company',
    TRUE
);

SET @company_user_id = LAST_INSERT_ID();

-- =========================
-- COMPANY
-- =========================
INSERT INTO companies (
    user_id, company_name, company_description, industry,
    company_size, website, city, state, country, verification_status
) VALUES (
    @company_user_id,
    'Tech Corp Solutions',
    'Enterprise software and cloud solutions provider',
    'Technology',
    '500-1000',
    'https://techcorp.com',
    'San Francisco',
    'California',
    'USA',
    'verified'
);

SET @company_id = LAST_INSERT_ID();

-- =========================
-- JOB SEEKER
-- =========================
INSERT INTO users (username, email, password, full_name, phone, user_type, email_verified)
VALUES (
    'john_doe',
    'job@elevate.com',
    '$2y$10$2MH9ZNzAZLDcRTSxGg4bmuJCyx1MuPkMvQ9qJ5iWf8E8fbYw.Zes.',
    'John Doe',
    '+1987654321',
    'jobseeker',
    TRUE
);

-- =========================
-- JOBS (EXTENDED)
-- =========================
INSERT INTO jobs (
    company_id, category_id, title, slug, description, requirements,
    responsibilities, job_type, experience_level,
    salary_min, salary_max,
    location, city, state, country, is_remote,
    benefits, application_deadline
) VALUES
(@company_id,1,'Senior Full Stack Developer','senior-full-stack-developer',
'Build scalable web applications.','React, Node.js, SQL',
'Develop, review code, mentor juniors','full-time','senior',
80000,120000,'Remote','San Francisco','California','USA',TRUE,
'Health insurance, stock options','2025-03-30'),

(@company_id,2,'Data Scientist','data-scientist',
'Analyze data and build models.','Python, ML, Statistics',
'Model building and data analysis','full-time','mid',
70000,100000,'Hybrid','San Francisco','California','USA',FALSE,
'Bonus, learning budget','2025-04-10'),

(@company_id,10,'Cloud Engineer','cloud-engineer',
'Manage AWS cloud infrastructure.','AWS, Terraform, CI/CD',
'Cloud maintenance and optimization','full-time','mid',
90000,130000,'Hybrid','San Francisco','California','USA',FALSE,
'Stock options','2025-04-01'),

(@company_id,9,'Cyber Security Analyst','cyber-security-analyst',
'Monitor and secure systems.','SIEM, security audits',
'Threat detection and response','full-time','mid',
85000,120000,'Onsite','San Francisco','California','USA',FALSE,
'Annual bonus','2025-04-15'),

(@company_id,11,'Product Manager','product-manager',
'Drive product strategy.','Agile, roadmap planning',
'Own product lifecycle','full-time','senior',
100000,150000,'Hybrid','San Francisco','California','USA',FALSE,
'Equity, flexible work','2025-05-01'),

(@company_id,12,'QA Automation Engineer','qa-automation-engineer',
'Automate testing processes.','Selenium, Cypress',
'Test automation & CI','full-time','mid',
70000,100000,'Remote','San Francisco','California','USA',TRUE,
'Remote work','2025-03-25'),

(@company_id,14,'Mobile App Developer','mobile-app-developer',
'Build mobile applications.','Flutter, REST APIs',
'Develop & maintain apps','full-time','entry',
65000,90000,'Remote','San Francisco','California','USA',TRUE,
'Flexible hours','2025-03-28'),

(@company_id,13,'AI Engineer','ai-engineer',
'Develop ML solutions.','Python, TensorFlow',
'Train and deploy ML models','full-time','senior',
110000,160000,'Hybrid','San Francisco','California','USA',FALSE,
'Research budget','2025-05-15');
