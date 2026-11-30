USE cybersafe_db;

INSERT INTO learning_modules (title, description)
VALUES
(
    'Phishing Awareness',
    'Learn how to identify fake emails, suspicious links and online scams.'
),
(
    'Password Security',
    'Learn how to create and protect strong passwords.'
),
(
    'Multi-Factor Authentication',
    'Understand MFA and how it protects online accounts.'
),
(
    'Online Safety',
    'Learn safe browsing habits and how to protect personal information.'
);


INSERT INTO lessons (module_id, title, content)
VALUES
(1, 'Introduction to Phishing',
 'Phishing is a cyber attack where attackers use fake messages to trick users.'),

(1, 'Identifying Fake Emails',
 'Check sender addresses, suspicious links, spelling mistakes and unusual requests.'),

(2, 'Creating Strong Passwords',
 'Use long, unique passwords containing a combination of different characters.'),

(2, 'Password Protection',
 'Never share passwords and avoid reusing the same password on multiple websites.'),

(3, 'Introduction to MFA',
 'Multi-Factor Authentication adds another verification step to your login process.'),

(4, 'Safe Internet Browsing',
 'Avoid suspicious websites and always verify website addresses before sharing information.');



INSERT INTO quizzes (module_id, title, total_questions)
VALUES
(1, 'Phishing Awareness Quiz', 3),
(2, 'Password Security Quiz', 3),
(3, 'MFA Knowledge Quiz', 3),
(4, 'Online Safety Quiz', 3);

SELECT * FROM learning_modules;

SELECT * FROM lessons;

SELECT * FROM quizzes;


INSERT INTO questions
(quiz_id, question_text, option_a, option_b, option_c, option_d, correct_answer)
VALUES

-- Phishing Awareness
(1, 'What is phishing?',
 'A type of cyber attack',
 'A programming language',
 'A computer hardware',
 'An operating system',
 'A'),

(1, 'Which is a sign of a phishing email?',
 'Official email address',
 'Suspicious links',
 'Expected message',
 'Known sender',
 'B'),

(1, 'What should you do with a suspicious email?',
 'Click its link',
 'Reply immediately',
 'Report it',
 'Share it',
 'C'),

-- Password Security
(2, 'Which password is strongest?',
 '123456',
 'password',
 'Ahad123',
 'T9#kL2@pQ8!',
 'D'),

(2, 'Should you reuse passwords?',
 'Always',
 'Never',
 'Sometimes',
 'Only for social media',
 'B'),

(2, 'Where should you store passwords?',
 'Public notes',
 'Social media',
 'Secure password manager',
 'Shared documents',
 'C'),

-- MFA
(3, 'What does MFA stand for?',
 'Multi-Factor Authentication',
 'Multiple File Access',
 'Main Function Application',
 'Managed Firewall Access',
 'A'),

(3, 'What is the purpose of MFA?',
 'Increase internet speed',
 'Add an extra security layer',
 'Delete files',
 'Improve graphics',
 'B'),

(3, 'Should you share an MFA code?',
 'Yes',
 'With everyone',
 'Never',
 'On social media',
 'C'),

-- Online Safety
(4, 'What should you check before opening a website?',
 'Website URL',
 'Screen brightness',
 'Computer wallpaper',
 'Keyboard settings',
 'A'),

(4, 'What should you do with unknown links?',
 'Open immediately',
 'Share with friends',
 'Avoid and verify them',
 'Download everything',
 'C'),

(4, 'Why should software be updated?',
 'For security improvements',
 'To delete accounts',
 'To reduce security',
 'To remove passwords',
 'A');
 
 SELECT * FROM questions;
 
SELECT * FROM roles;


INSERT INTO users
(full_name, email, password_hash, role_id)
VALUES
('System Admin', 'admin@cybersafe.com',
 'TEMP_ADMIN_HASH', 1),

('Abdul Ahad', 'ahad@cybersafe.com',
 'TEMP_STUDENT_HASH', 2),

('Hammas Raza', 'hammas@cybersafe.com',
 'TEMP_STUDENT_HASH', 2),

('M Ahmad', 'm.ahmad@cybersafe.com',
 'TEMP_STUDENT_HASH', 2);

SELECT user_id, full_name, email, role_id
FROM users;
SELECT * FROM roles;

INSERT INTO users
(full_name, email, password_hash, role_id)
VALUES
('System Admin', 'admin@cybersafe.com', 'TEMP_ADMIN_HASH', 1),
('Abdul Ahad', 'ahad@cybersafe.com', 'TEMP_STUDENT_HASH', 2),
('Hammas Raza', 'hammas@cybersafe.com', 'TEMP_STUDENT_HASH', 2),
('M Ahmad', 'm.ahmad@cybersafe.com', 'TEMP_STUDENT_HASH', 2);

SELECT user_id, full_name, email, role_id
FROM users;

UPDATE users
SET password_hash = '$2y$12$M8TVfVC1ZWZ/eZVSBVFt/ep4LUjFWG9PsHvhnf232YertfweqErza'
WHERE email = 'admin@cybersafe.com';

UPDATE users
SET password_hash = '$2y$12$2UCWgjXrE7psROrEZcphyuQFAHdbGuiOBaovtAtB0wv4uCZ1mOK9S'
WHERE email IN (
    'ahad@cybersafe.com',
    'hammas@cybersafe.com',
    'm.ahmad@cybersafe.com'
);
SELECT
    user_id,
    full_name,
    email,
    role_id,
    LENGTH(password_hash) AS hash_length
FROM users;

UPDATE users
SET password_hash = '$2y$12$la0ZB/L4c4wfJXQRLolvWeLQi1RrPfoPCtRXfHlFWqgRiJ3/z1x/e'
WHERE email = 'admin@cybersafe.com';

ALTER TABLE users
ADD COLUMN account_status ENUM('Active', 'Inactive')
NOT NULL DEFAULT 'Active';

