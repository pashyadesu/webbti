USE `db_tiupnyk`;

ALTER TABLE `akun_mahasiswa`
  ADD COLUMN `email` varchar(254) DEFAULT NULL AFTER `nim`,
  ADD UNIQUE KEY `email` (`email`);

CREATE TABLE IF NOT EXISTS `verifikasi_akun_mahasiswa` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nim` varchar(20) NOT NULL,
  `email` varchar(254) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `token_hash` char(64) NOT NULL,
  `expires_at` datetime NOT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `token_hash` (`token_hash`),
  KEY `nim_email` (`nim`, `email`),
  KEY `expires_at` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
