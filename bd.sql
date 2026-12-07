CREATE DATABASE IF NOT EXISTS revista_colegio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE revista_colegio;

CREATE TABLE IF NOT EXISTS articulos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(150) NOT NULL,
    categoria VARCHAR(50) NOT NULL,
    autor VARCHAR(100) NOT NULL,
    resumen VARCHAR(255) NOT NULL,
    contenido TEXT NOT NULL,
    imagen_url VARCHAR(255) NOT NULL,
    likes INT DEFAULT 0,
    fecha_publicacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Datos iniciales para que la revista no arranque vacía
INSERT INTO articulos (titulo, categoria, autor, resumen, contenido, imagen_url, likes) VALUES
('Feria de Ciencias y Robótica 2026', 'Tecnología', 'Camila Torres - 11°', 'Los estudiantes de media técnica presentaron prototipos con sensores y automatización.', 'Durante toda la jornada del viernes, el patio central se llenó de proyectos innovadores. Destacaron los sistemas de riego automatizado y los robots seguidores de línea programados por los grupos de décimo y undécimo grado.', 'https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=800&q=80', 14),
('Torneo Interclases: Final de Microfútbol', 'Deportes', 'Mateo Gómez - 10°', 'Un partido cardiaco que se definió en los últimos minutos desde el punto penal.', 'Con la tribuna completamente llena, el equipo de 11B se coronó campeón tras empatar 3-3 en el tiempo reglamentario. El arquero fue la figura del encuentro al atajar dos cobros decisivos.', 'https://images.unsplash.com/photo-1579952363873-27f3bade9f55?auto=format&fit=crop&w=800&q=80', 22),
('Club de Lectura y Escritura Creativa', 'Cultura', 'Prof. Elena Ríos', 'Abiertas las inscripciones para participar en la antología de cuentos cortos de este año.', 'Todos los miércoles en la biblioteca escolar nos reunimos para compartir relatos, analizar novelas gráficas y preparar nuestra próxima edición impresa y digital.', 'https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?auto=format&fit=crop&w=800&q=80', 9);
