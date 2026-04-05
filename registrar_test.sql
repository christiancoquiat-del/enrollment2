-- Registrar Complete Test Script (run in phpMyAdmin: localhost/phpmyadmin > enrollmentdb)
-- Verifies user, assignment, login-ready state

-- 1. Insert test registrar
INSERT IGNORE INTO `users` (`fullname`, `password`, `email`, `role`, `year`, `profile_pic`) 
VALUES ('Registrar Test User', '1234567890', 'test.registrar@evsu.edu.ph', 'REGISTRAR', 0, 'default.png');

-- 2. Get test registrar ID
SET @test_registrar_id = LAST_INSERT_ID();

-- 3. Assign N-R range (avoid duplicates)
INSERT IGNORE INTO `registrar_alpha_assignments` (`registrar_user_id`, `start_letter`, `end_letter`) 
VALUES (@test_registrar_id, 'N', 'R');

-- 4. Verify
SELECT 
  u.id AS user_id,
  u.fullname,
  u.email,
  u.role,
  GROUP_CONCAT(CONCAT(r.start_letter, '-', r.end_letter) SEPARATOR ', ') AS alpha_ranges
FROM users u 
LEFT JOIN registrar_alpha_assignments r ON u.id = r.registrar_user_id 
WHERE u.role = 'REGISTRAR'
GROUP BY u.id;

-- 5. Test login data (password '1234567890' hash should match pattern)
SELECT id, fullname, email, role FROM users WHERE role = 'REGISTRAR' AND email IN ('jc', 'test.registrar@evsu.edu.ph');

-- Expected output: 2 registrars with ranges.
-- Login: test.registrar@evsu.edu.ph / 1234567890 → /registrar/dashboard
