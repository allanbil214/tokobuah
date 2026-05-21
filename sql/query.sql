CREATE DATABASE IF NOT EXISTS tokobuahsegar;
USE tokobuahsegar;

CREATE TABLE produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_buah VARCHAR(100) NOT NULL,
    harga INT NOT NULL,
    deskripsi TEXT NOT NULL,
    gambar VARCHAR(255) DEFAULT NULL
);

INSERT INTO produk (nama_buah, harga, deskripsi, gambar) VALUES
('Apel Fuji', 35000, 'Apel Fuji segar dengan rasa manis dan tekstur renyah, langsung dari kebun.', NULL),
('Jeruk Manis', 25000, 'Jeruk manis kaya vitamin C, cocok untuk dijus atau dimakan langsung.', NULL),
('Pisang Cavendish', 20000, 'Pisang Cavendish matang sempurna, manis dan bergizi tinggi.', NULL),
('Mangga Harum Manis', 40000, 'Mangga harum manis pilihan, daging tebal dan rasa legit.', NULL),
('Anggur Merah', 65000, 'Anggur merah tanpa biji, manis dan segar untuk camilan sehat.', NULL),
('Semangka', 30000, 'Semangka merah segar, kaya air dan menyegarkan di cuaca panas.', NULL);
