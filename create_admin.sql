INSERT INTO users (name, email, password, role, phone, email_verified) 
VALUES ('System Admin', 'admin@jobskolar.com', '$2y$10$Doe4y8ptU0rYvX2IC4V59ecXVSK9Uo1JTdKuYwfsStZRvbtmpnb3S', 'admin', '1234567890', 1) 
ON DUPLICATE KEY UPDATE password='$2y$10$Doe4y8ptU0rYvX2IC4V59ecXVSK9Uo1JTdKuYwfsStZRvbtmpnb3S', role='admin';
