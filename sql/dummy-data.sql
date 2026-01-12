
-- Seed Clothes
INSERT INTO clothes (name, category_id, description, size, price_per_day, stock, image_path, status) VALUES
-- Wedding (Category 1)
('Kebaya Pengantin Modern Putih', 1, 'Kebaya pengantin warna putih dengan payet mewah, cocok untuk akad nikah.', 'M', 350000, 1, NULL, 'available'),
('Beskap Pengantin Jawa Hitam', 1, 'Beskap bludru hitam lengkap dengan bawahan batik.', 'L', 300000, 1, NULL, 'available'),
('Gaun Pengantin Brokat Gold', 1, 'Gaun pengantin elegan warna emas dengan detail brokat premium.', 'S', 450000, 1, NULL, 'available'),
('Basahan Solo Putri', 1, 'Busana pengantin adat Jawa Basahan, lengkap dengan jarik.', 'M', 500000, 1, NULL, 'available'),
('Suntiang Minang Set', 1, 'Set baju adat pengantin Minang warna merah maroon dengan suntiang.', 'L', 600000, 1, NULL, 'available'),

-- Costume / Adat (Category 2)
('Baju Adat Bali Pria', 2, 'Kemeja safari putih, udeng, dan kamen.', 'L', 150000, 5, NULL, 'available'),
('Baju Adat Bali Wanita', 2, 'Kebaya Bali, selendang, dan kamen.', 'M', 150000, 5, NULL, 'available'),
('Baju Bodo Sulawesi', 2, 'Baju Bodo warna cerah bahan organza.', 'Free Size', 120000, 3, NULL, 'available'),
('Ulos Batak Set', 2, 'Setelan kain Ulos lengkap dengan selendang.', 'Free Size', 100000, 4, NULL, 'available'),
('Kostum Pejuang Kemerdekaan', 2, 'Seragam veteran warna krem lengkap dengan topi.', 'L', 80000, 10, NULL, 'available'),
('Kostum Hanbok Korea', 2, 'Hanbok tradisional Korea warna pastel.', 'M', 175000, 2, NULL, 'available'),

-- Formal (Category 3)
('Jas Hitam Slim Fit', 3, 'Jas formal hitam potongan slim fit, cocok untuk wisuda atau pesta.', 'M', 100000, 5, NULL, 'available'),
('Jas Hitam Slim Fit', 3, 'Jas formal hitam potongan slim fit, cocok untuk wisuda atau pesta.', 'L', 100000, 5, NULL, 'available'),
('Jas Navy Blue', 3, 'Jas warna biru dongker elegan.', 'XL', 110000, 3, NULL, 'available'),
('Batik Tulis Kemeja Pria', 3, 'Kemeja batik tulis motif parang, bahan katun primisima.', 'L', 75000, 8, NULL, 'available'),
('Batik Tulis Kemeja Pria', 3, 'Kemeja batik tulis motif mega mendung.', 'XL', 75000, 8, NULL, 'available'),
('Dress Batik Modern', 3, 'Dress batik potongan modern untuk kondangan.', 'M', 85000, 6, NULL, 'available'),
('Blazer Wanita Kantor', 3, 'Blazer formal wanita warna abu-abu.', 'M', 60000, 4, NULL, 'available');
