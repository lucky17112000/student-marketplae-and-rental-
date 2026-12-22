-- /demo (local testing only)
-- Run only once after Moderator_Query.sql.
-- These two example accounts cannot log in. They have no valid password hash.
USE `campus-marketplace`;

INSERT IGNORE INTO users
    (name, username, email, password, phone, filename, role, status)
VALUES
    ('Demo Student', 'mod_demo_student', 'mod-demo-student@example.test',
     '!', '01700000001', '', 'member', 'active'),
    ('Demo Vendor', 'mod_demo_vendor', 'mod-demo-vendor@example.test',
     '!', '01700000002', '', 'vendor', 'active');

INSERT INTO products (vendor_id, product_name, description, price, category, product_image)
SELECT user_id, 'Used Calculator', 'Scientific calculator for campus use.',
       500.00, 'electronics', ''
FROM users
WHERE email = 'mod-demo-vendor@example.test'
AND NOT EXISTS (
    SELECT 1 FROM products WHERE product_name = 'Used Calculator'
    AND vendor_id = users.user_id
);

INSERT INTO reports (subject, description, reporter_id, reported_user_id, status)
SELECT 'Listing description issue', 'Please check the calculator listing description.',
       s.user_id, v.user_id, 'pending'
FROM users s
JOIN users v ON v.email = 'mod-demo-vendor@example.test'
WHERE s.email = 'mod-demo-student@example.test'
AND NOT EXISTS (
    SELECT 1 FROM reports WHERE subject = 'Listing description issue'
    AND reporter_id = s.user_id
);
