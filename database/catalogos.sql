-- ==========================================
-- CATÁLOGOS DEL SISTEMA PAW RESORT
-- ==========================================

-- =====================
-- Tipos de habitación
-- =====================
INSERT INTO tipo_habitacion (nombre, capacidad_diaria) VALUES
('Normal', 5),
('Premium', 5),
('Deluxe Suite', 5);

-- =====================
-- Servicios del hotel
-- =====================
INSERT INTO servicio (nombre) VALUES
('SPA'),
('Estética'),
('Paseo');

-- =====================
-- Horarios disponibles
-- =====================
INSERT INTO horario (hora_inicio, hora_fin) VALUES
('12:00', '13:00'),
('13:00', '14:00'),
('14:00', '15:00'),
('15:00', '16:00'),
('16:00', '17:00'),
('17:00', '18:00'),
('18:00', '19:00'),
('19:00', '20:00');

-- =====================
-- Tamaños de razas
-- =====================
INSERT INTO tamano (categoria) VALUES
('Toy'),
('Pequeño'),
('Mediano'),
('Grande'),
('Gigante');

-- =====================
-- Nota:
-- Los catálogos de razas y grupos
-- provienen del estándar FCI
-- =====================
