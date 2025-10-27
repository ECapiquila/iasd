INSERT INTO users (id, name, email, password, birthday, created_at, updated_at) VALUES
(1, 'Administrador Geral', 'admin@iasd.ao', '$2y$10$g0c2eWb7x0Z0r1OeP4n98uU8y5n1tS1Vd8h7YvG6g7yF9u8l0mO4W', '1980-01-01', NOW(), NOW()),
(2, 'Líder de Distrito 1', 'lider1@iasd.ao', '$2y$10$g0c2eWb7x0Z0r1OeP4n98uU8y5n1tS1Vd8h7YvG6g7yF9u8l0mO4W', '1985-05-12', NOW(), NOW()),
(3, 'Líder de Distrito 2', 'lider2@iasd.ao', '$2y$10$g0c2eWb7x0Z0r1OeP4n98uU8y5n1tS1Vd8h7YvG6g7yF9u8l0mO4W', '1986-03-22', NOW(), NOW()),
(4, 'Membro 1', 'membro1@iasd.ao', '$2y$10$g0c2eWb7x0Z0r1OeP4n98uU8y5n1tS1Vd8h7YvG6g7yF9u8l0mO4W', '1990-02-10', NOW(), NOW()),
(5, 'Membro 2', 'membro2@iasd.ao', '$2y$10$g0c2eWb7x0Z0r1OeP4n98uU8y5n1tS1Vd8h7YvG6g7yF9u8l0mO4W', '1991-04-18', NOW(), NOW()),
(6, 'Membro 3', 'membro3@iasd.ao', '$2y$10$g0c2eWb7x0Z0r1OeP4n98uU8y5n1tS1Vd8h7YvG6g7yF9u8l0mO4W', '1992-06-25', NOW(), NOW()),
(7, 'Membro 4', 'membro4@iasd.ao', '$2y$10$g0c2eWb7x0Z0r1OeP4n98uU8y5n1tS1Vd8h7YvG6g7yF9u8l0mO4W', '1993-07-30', NOW(), NOW()),
(8, 'Membro 5', 'membro5@iasd.ao', '$2y$10$g0c2eWb7x0Z0r1OeP4n98uU8y5n1tS1Vd8h7YvG6g7yF9u8l0mO4W', '1994-09-14', NOW(), NOW()),
(9, 'Membro 6', 'membro6@iasd.ao', '$2y$10$g0c2eWb7x0Z0r1OeP4n98uU8y5n1tS1Vd8h7YvG6g7yF9u8l0mO4W', '1995-11-03', NOW(), NOW()),
(10, 'Membro 7', 'membro7@iasd.ao', '$2y$10$g0c2eWb7x0Z0r1OeP4n98uU8y5n1tS1Vd8h7YvG6g7yF9u8l0mO4W', '1996-12-01', NOW(), NOW()),
(11, 'Membro 8', 'membro8@iasd.ao', '$2y$10$g0c2eWb7x0Z0r1OeP4n98uU8y5n1tS1Vd8h7YvG6g7yF9u8l0mO4W', '1997-08-08', NOW(), NOW()),
(12, 'Visitante 1', 'visitante1@iasd.ao', '$2y$10$g0c2eWb7x0Z0r1OeP4n98uU8y5n1tS1Vd8h7YvG6g7yF9u8l0mO4W', '1998-10-10', NOW(), NOW()),
(13, 'Visitante 2', 'visitante2@iasd.ao', '$2y$10$g0c2eWb7x0Z0r1OeP4n98uU8y5n1tS1Vd8h7YvG6g7yF9u8l0mO4W', '1999-01-15', NOW(), NOW());

INSERT INTO role_user (user_id, role) VALUES
(1, 'admin'),
(2, 'lider'),
(3, 'lider'),
(4, 'membro'),
(5, 'membro'),
(6, 'membro'),
(7, 'membro'),
(8, 'membro'),
(9, 'membro'),
(10, 'membro'),
(11, 'membro'),
(12, 'visitante'),
(13, 'visitante')
ON DUPLICATE KEY UPDATE role = VALUES(role);

INSERT INTO profiles (user_id, avatar, cover, bio, ecclesiastical_status, is_sabbath_school_member, mural_visibility, region, district, church_id, created_at, updated_at)
SELECT id, NULL, NULL, 'Perfil inicial', 'membro', 0, 'publico', 'Luanda', 'Distrito Central', NULL, NOW(), NOW() FROM users
ON DUPLICATE KEY UPDATE updated_at = NOW();

INSERT INTO church_districts (id, name) VALUES
(1, 'Distrito Central'),
(2, 'Distrito Norte'),
(3, 'Distrito Sul')
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO churches (id, district_id, name, address) VALUES
(1, 1, 'Igreja Central de Luanda', 'Rua Principal 100'),
(2, 1, 'Igreja do Kinaxixi', 'Av. Kinaxixi 50'),
(3, 2, 'Igreja do Uíge', 'Rua Missionária 12'),
(4, 2, 'Igreja de Malanje', 'Bairro Esperança 5'),
(5, 3, 'Igreja do Lubango', 'Rua da Paz 33'),
(6, 3, 'Igreja de Namibe', 'Marginal 200')
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO groups (id, name, type, description, owner_id, created_at) VALUES
(1, 'Classe de Estudo Bíblico', 'estudo_biblico', 'Estudo semanal das lições.', 2, NOW()),
(2, 'Clubes dos Desbravadores', 'clube', 'Actividades juvenis.', 3, NOW()),
(3, 'Embaixadores do Rei', 'clube', 'Discipulado juvenil.', 2, NOW())
ON DUPLICATE KEY UPDATE description = VALUES(description);

INSERT INTO posts (id, user_id, body, visibility, created_at) VALUES
(1, 2, 'Bem-vindos à nossa rede social!', 'publico', NOW()),
(2, 3, 'Partilhe o amor de Cristo hoje.', 'publico', NOW()),
(3, 4, 'Mensagem inspiradora da manhã.', 'publico', NOW()),
(4, 5, 'Participe na Escola Sabatina.', 'publico', NOW()),
(5, 6, 'Visita missionária este fim-de-semana.', 'publico', NOW()),
(6, 7, 'Convite para culto de jovens.', 'publico', NOW()),
(7, 8, 'Campanha de saúde na comunidade.', 'publico', NOW()),
(8, 9, 'Estudo bíblico online.', 'publico', NOW()),
(9, 10, 'Novidades da ASA.', 'publico', NOW()),
(10, 11, 'Participe na vigília.', 'publico', NOW()),
(11, 2, 'Projecto de doação de sangue.', 'publico', NOW()),
(12, 3, 'Reunião dos líderes de distrito.', 'publico', NOW()),
(13, 4, 'Fotos do último retiro espiritual.', 'publico', NOW()),
(14, 5, 'Testemunho de fé.', 'publico', NOW()),
(15, 6, 'Agradecimento às famílias.', 'publico', NOW()),
(16, 7, 'Agenda semanal.', 'publico', NOW()),
(17, 8, 'Anúncio especial.', 'publico', NOW()),
(18, 9, 'Promoção de curso bíblico.', 'publico', NOW()),
(19, 10, 'Reflexão diária.', 'publico', NOW()),
(20, 11, 'Convite para oração.', 'publico', NOW())
ON DUPLICATE KEY UPDATE body = VALUES(body);

INSERT INTO stories (id, user_id, media_path, has_audio, expires_at, created_at) VALUES
(1, 4, 'story1.jpg', 0, DATE_ADD(NOW(), INTERVAL 12 HOUR), NOW()),
(2, 5, 'story2.jpg', 1, DATE_ADD(NOW(), INTERVAL 14 HOUR), NOW()),
(3, 6, 'story3.jpg', 0, DATE_ADD(NOW(), INTERVAL 16 HOUR), NOW()),
(4, 7, 'story4.jpg', 1, DATE_ADD(NOW(), INTERVAL 18 HOUR), NOW()),
(5, 8, 'story5.jpg', 0, DATE_ADD(NOW(), INTERVAL 20 HOUR), NOW()),
(6, 9, 'story6.jpg', 0, DATE_ADD(NOW(), INTERVAL 22 HOUR), NOW()),
(7, 10, 'story7.jpg', 1, DATE_ADD(NOW(), INTERVAL 24 HOUR), NOW()),
(8, 11, 'story8.jpg', 0, DATE_ADD(NOW(), INTERVAL 26 HOUR), NOW()),
(9, 12, 'story9.jpg', 0, DATE_ADD(NOW(), INTERVAL 28 HOUR), NOW()),
(10, 13, 'story10.jpg', 1, DATE_ADD(NOW(), INTERVAL 30 HOUR), NOW())
ON DUPLICATE KEY UPDATE media_path = VALUES(media_path);

INSERT INTO reels (id, user_id, video_path, title, views, clicks, created_at) VALUES
(1, 2, 'reel1.mp4', 'Reflexão rápida', 150, 30, DATE_SUB(NOW(), INTERVAL 3 DAY)),
(2, 3, 'reel2.mp4', 'Mensagem missionária', 200, 50, DATE_SUB(NOW(), INTERVAL 2 DAY)),
(3, 4, 'reel3.mp4', 'Louvor jovem', 300, 75, DATE_SUB(NOW(), INTERVAL 1 DAY)),
(4, 5, 'reel4.mp4', 'Dica de saúde', 250, 60, DATE_SUB(NOW(), INTERVAL 8 DAY)),
(5, 6, 'reel5.mp4', 'Momentos ASA', 180, 40, DATE_SUB(NOW(), INTERVAL 9 DAY)),
(6, 7, 'reel6.mp4', 'Escola Sabatina', 220, 55, DATE_SUB(NOW(), INTERVAL 10 DAY)),
(7, 8, 'reel7.mp4', 'Testemunho', 260, 65, DATE_SUB(NOW(), INTERVAL 11 DAY)),
(8, 9, 'reel8.mp4', 'Convite especial', 210, 52, DATE_SUB(NOW(), INTERVAL 12 DAY))
ON DUPLICATE KEY UPDATE title = VALUES(title);

INSERT INTO donations (id, user_id, amount, message, created_at) VALUES
(1, 4, 15000, 'Oferta especial', DATE_SUB(NOW(), INTERVAL 5 DAY)),
(2, 5, 20000, 'Missões locais', DATE_SUB(NOW(), INTERVAL 4 DAY)),
(3, 6, 18000, 'Fundo ASA', DATE_SUB(NOW(), INTERVAL 3 DAY)),
(4, 7, 22000, 'Construção de igreja', DATE_SUB(NOW(), INTERVAL 2 DAY)),
(5, 8, 17000, 'Apoio social', DATE_SUB(NOW(), INTERVAL 1 DAY))
ON DUPLICATE KEY UPDATE amount = VALUES(amount);

INSERT INTO donation_receipts (id, donation_id, file_path, created_at) VALUES
(1, 1, 'recibo1.pdf', NOW()),
(2, 2, 'recibo2.pdf', NOW()),
(3, 3, 'recibo3.pdf', NOW()),
(4, 4, 'recibo4.pdf', NOW()),
(5, 5, 'recibo5.pdf', NOW())
ON DUPLICATE KEY UPDATE file_path = VALUES(file_path);

INSERT INTO wallet_accounts (id, user_id, balance, created_at, updated_at) VALUES
(1, 4, 5000, NOW(), NOW()),
(2, 5, 8000, NOW(), NOW()),
(3, 6, 3000, NOW(), NOW()),
(4, 7, 4500, NOW(), NOW()),
(5, 8, 6000, NOW(), NOW()),
(6, 1, 10000, NOW(), NOW())
ON DUPLICATE KEY UPDATE balance = VALUES(balance);

INSERT INTO wallet_transactions (id, wallet_id, type, amount, meta, created_at) VALUES
(1, 1, 'credit', 5000, JSON_OBJECT('origem','seed'), NOW()),
(2, 2, 'credit', 8000, JSON_OBJECT('origem','seed'), NOW()),
(3, 3, 'credit', 3000, JSON_OBJECT('origem','seed'), NOW()),
(4, 4, 'credit', 4500, JSON_OBJECT('origem','seed'), NOW()),
(5, 5, 'credit', 6000, JSON_OBJECT('origem','seed'), NOW())
ON DUPLICATE KEY UPDATE amount = VALUES(amount);

INSERT INTO payout_requests (id, user_id, amount, bank_data, status, created_at) VALUES
(1, 4, 2000, JSON_OBJECT('iban','AO06004400020002222333'), 'pendente', NOW()),
(2, 5, 3000, JSON_OBJECT('iban','AO06004400020002222334'), 'pendente', NOW())
ON DUPLICATE KEY UPDATE status = VALUES(status);

INSERT INTO courses (id, title, description, cover_path, created_by, created_at) VALUES
(1, 'Curso Escola Sabatina - Intermediário', 'Formação para professores da Escola Sabatina.', 'curso1.jpg', 2, NOW()),
(2, 'Curso Discipulado Adventista', 'Ferramentas práticas para discipulado.', 'curso2.jpg', 3, NOW())
ON DUPLICATE KEY UPDATE description = VALUES(description);

INSERT INTO course_enrollments (id, course_id, user_id, created_at) VALUES
(1, 1, 4, NOW()),
(2, 1, 5, NOW()),
(3, 1, 6, NOW()),
(4, 2, 7, NOW()),
(5, 2, 8, NOW()),
(6, 1, 9, NOW()),
(7, 1, 10, NOW()),
(8, 2, 11, NOW()),
(9, 2, 12, NOW()),
(10, 2, 13, NOW())
ON DUPLICATE KEY UPDATE created_at = VALUES(created_at);

INSERT INTO permissions (id, `key`, description) VALUES
(1, 'moderation.manage', 'Gerir moderação'),
(2, 'wallet.manage', 'Gerir carteira de utilizadores'),
(3, 'donations.manage', 'Gerir doações')
ON DUPLICATE KEY UPDATE description = VALUES(description);

INSERT INTO ads (id, user_id, media_path, url, starts_at, ends_at) VALUES
(1, NULL, 'banner1.png', 'https://iasd.ao/doacoes', NOW(), DATE_ADD(NOW(), INTERVAL 30 DAY)),
(2, NULL, 'banner2.png', 'https://iasd.ao/cursos', NOW(), DATE_ADD(NOW(), INTERVAL 30 DAY))
ON DUPLICATE KEY UPDATE url = VALUES(url);

INSERT INTO audit_logs (user_id, action, entity, entity_id, meta, created_at) VALUES
(1, 'install', 'system', 0, JSON_OBJECT('versao','1.0'), NOW());
