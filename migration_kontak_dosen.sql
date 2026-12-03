CREATE TABLE IF NOT EXISTS `kontak_dosen` (
  `nidn` varchar(50) NOT NULL,
  `nama_lengkap` varchar(255) NOT NULL,
  `nomor_wa` varchar(20) NOT NULL,
  PRIMARY KEY (`nidn`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `kontak_dosen` (`nidn`, `nama_lengkap`, `nomor_wa`) VALUES
('00-1202-8906', 'Ir. R. Achmad Chairdino Leuveano, S.T., M.SC., Ph.D.', '6285741614277'),
('05-0805-6701', 'Prof. Ir. Nur Indrianti, M.T., D.Eng., IPU, ASEAN Eng.', '6282265556345'),
('00-0408-9202', 'Berty Dwi Rahmawati, S.T., M.Sc.', '6282266407954')
ON DUPLICATE KEY UPDATE
  `nama_lengkap` = VALUES(`nama_lengkap`),
  `nomor_wa` = VALUES(`nomor_wa`);
