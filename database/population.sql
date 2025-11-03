SET search_path TO lbaw2515;

INSERT INTO media (is_video, relative_path)
VALUES
(false, 'uploads/profile1.jpg'),
(false, 'uploads/profile2.jpg'),
(true, 'uploads/campaign1.mp4'),
(false, 'uploads/campaign2.jpg'),
(false, 'uploads/update1.jpg');

INSERT INTO users (name, username, email, hashed_password, profile_picture, is_admin)
VALUES
('Alice Santos', 'alice', 'alice@example.com', '$argon2i$v=19$m=65536,t=4,p=1$YUJUb0luZmRuUWZZWU5LSg$YaVnFVt0j5i4gHBGsiuyX//eN9q3XnOwsKJdYwyr4wE', 1, TRUE),
('Bruno Costa', 'bruno', 'bruno@example.com', '$argon2i$v=19$m=65536,t=4,p=1$Wk9uV1Fxc3Y4L0QuaTAyZg$Vp7useg5THxBQUJGOxtXmxylKMJlcdNQ0CKRvS2dVgs', 2, FALSE),
('Carla Ribeiro', 'carla', 'carla@example.com', '$argon2i$v=19$m=65536,t=4,p=1$NnB4R0ZSbHlTOHVaLjVpRg$lCv3kyn6/cf0aujErpwwspig+dUnxw8J2ahYXByLNwo', NULL, FALSE),
('David Lima', 'david', 'david@example.com', '$argon2i$v=19$m=65536,t=4,p=1$TTA1MENWdFRPenROVndxTg$QDPNZdEdpAmJM7I5c3/IIgDlUBCFoUlgFKhdupCGn5U', NULL, FALSE),
('Eva Torres', 'eva', 'eva@example.com', '$argon2i$v=19$m=65536,t=4,p=1$bFdHd1k5YmoyNWVzTFNCVQ$3/XtM5yEFmuuSdTunFkL5MEDQb6OhTUklDIVJB2CAf8', NULL, FALSE);

INSERT INTO categories (name)
VALUES
('Educação'),
('Tecnologia'),
('Ambiente');

INSERT INTO campaigns (creator_id, category_id, title, description, goal_amount, deadline)
VALUES
(1, 1, 'Apoia a Educação Infantil', 'Campanha para comprar materiais escolares para crianças carenciadas.', 5000, '2025-12-31'),
(2, 2, 'Smart Sensor para Casas', 'Criação de um sensor inteligente para automação residencial.', 10000, '2025-11-30'),
(3, 3, 'Plantar 1000 Árvores', 'Reflorestação de zonas afetadas por incêndios.', 8000, '2025-12-15'),
(4, 2, 'Robô Educacional', 'Desenvolver um robô que ensina programação a crianças.', 12000, '2026-01-31'),
(5, 3, 'Limpeza de Praias', 'Projeto de voluntariado para recolha de lixo nas praias.', 3000, '2025-12-01');

INSERT INTO campaign_managers (campaign_id, user_id, is_creator)
VALUES
(1, 1, TRUE),
(2, 2, TRUE),
(3, 3, TRUE),
(4, 4, TRUE),
(5, 5, TRUE),
(1, 2, FALSE),
(3, 4, FALSE),
(5, 1, FALSE);

INSERT INTO campaign_media (campaign_id, media_id, display_order)
VALUES
(1, 3, 1),
(2, 4, 1),
(3, 5, 1);

INSERT INTO contributions (campaign_id, user_id, amount, is_anonymous)
VALUES
(1, 5, 20.00, FALSE),
(1, 3, 10.00, TRUE),
(2, 4, 50.00, FALSE),
(3, 2, 100.00, FALSE),
(4, 1, 25.00, FALSE);

INSERT INTO refunds (refund_amount, user_id, contribution_id)
VALUES
(15.00, 2, 4),
(25.00, 3, 5);

INSERT INTO comments (campaign_id, user_id, content, created_at, updated_at)
VALUES
(1, 2, 'Excelente iniciativa!', '2025-10-01 12:00:00', NULL),
(3, 5, 'Mal posso esperar para ajudar nesta causa.', '2025-10-03 12:04:08', '2025-10-04 17:06:07'),
(2, 4, 'Muito interessante o projeto!','2025-10-08 09:00:00', NULL);

INSERT INTO follows (user_id, campaign_id)
VALUES
(2, 1),
(3, 3);

INSERT INTO favorites (user_id, campaign_id)
VALUES
(1, 2),
(5, 1);

INSERT INTO reports (reporter_id, reported_campaign_id, reported_comment_id, reason)
VALUES
(3, 2, NULL, 'Conteúdo enganoso');
