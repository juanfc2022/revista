<?php
require_once 'conexion.php';

// Consultamos todos los artículos disponibles
$sql = "SELECT * FROM articulos ORDER BY fecha_publicacion DESC";
$resultado = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>El Mural Digital | Revista Escolar</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

    <!-- Encabezado tipo periódico moderno -->
    <header class="cabecera">
        <div class="contenedor">
            <span class="edicion">Edición Digital • Año Escolar 2026</span>
            <h1>El Mural Escolar</h1>
            <p>Noticias, ciencia, deportes y cultura escrita por nuestra comunidad educativa</p>
            <button id="btnAbrirPublicar" class="btn-principal">+ Publicar Artículo</button>
        </div>
    </header>

    <!-- Barra de filtros interactivos -->
    <nav class="barra-filtros">
        <div class="contenedor filtros-flex">
            <div class="categorias">
                <button class="filtro activo" data-categoria="Todas">Todas</button>
                <button class="filtro" data-categoria="Tecnología">Tecnología</button>
                <button class="filtro" data-categoria="Deportes">Deportes</button>
                <button class="filtro" data-categoria="Cultura">Cultura</button>
                <button class="filtro" data-categoria="Opinión">Opinión</button>
            </div>
            <input type="text" id="buscador" placeholder="Buscar por título o autor...">
        </div>
    </nav>

    <!-- Aviso rápido si se publicó algo nuevo -->
    <?php if (isset($_GET['mensaje']) && $_GET['mensaje'] === 'publicado'): ?>
        <div class="alerta-exito" id="alerta">
            ¡Tu artículo ya está publicado en la revista!
        </div>
    <?php endif; ?>

    <!-- Cuadrícula principal de noticias -->
    <main class="contenedor">
        <section class="grid-articulos" id="contenedorArticulos">
            <?php if ($resultado && $resultado->num_rows > 0): ?>
                <?php while($art = $resultado->fetch_assoc()): ?>
                    <article class="tarjeta" data-categoria="<?php echo htmlspecialchars($art['categoria']); ?>">
                        <div class="tarjeta-img">
                            <span class="etiqueta"><?php echo htmlspecialchars($art['categoria']); ?></span>
                            <img src="<?php echo htmlspecialchars($art['imagen_url']); ?>" alt="Imagen del artículo">
                        </div>
                        <div class="tarjeta-cuerpo">
                            <small class="meta">Por <?php echo htmlspecialchars($art['autor']); ?> • <?php echo date("d/m/Y", strtotime($art['fecha_publicacion'])); ?></small>
                            <h2><?php echo htmlspecialchars($art['titulo']); ?></h2>
                            <p><?php echo htmlspecialchars($art['resumen']); ?></p>
                            
                            <div class="tarjeta-pie">
                                <button class="btn-leer" 
                                    data-titulo="<?php echo htmlspecialchars($art['titulo']); ?>"
                                    data-autor="<?php echo htmlspecialchars($art['autor']); ?>"
                                    data-categoria="<?php echo htmlspecialchars($art['categoria']); ?>"
                                    data-contenido="<?php echo htmlspecialchars($art['contenido']); ?>"
                                    data-imagen="<?php echo htmlspecialchars($art['imagen_url']); ?>">
                                    Leer nota completa
                                </button>
                                
                                <button class="btn-like" data-id="<?php echo $art['id']; ?>">
                                    ❤️ <span><?php echo $art['likes']; ?></span>
                                </button>
                            </div>
                        </div>
                    </article>
                <?php endwhile; ?>
            <?php else: ?>
                <p>Aún no hay artículos publicados. ¡Sé el primero en escribir!</p>
            <?php endif; ?>
        </section>
    </main>

    <!-- Modal para leer la noticia completa -->
    <div id="modalLectura" class="modal">
        <div class="modal-contenido lectura">
            <span class="cerrar" id="cerrarLectura">&times;</span>
            <span id="lecturaCategoria" class="etiqueta-modal"></span>
            <h2 id="lecturaTitulo"></h2>
            <p class="meta" id="lecturaAutor"></p>
            <img id="lecturaImagen" src="" alt="Portada">
            <div id="lecturaTexto" class="texto-completo"></div>
        </div>
    </div>

    <!-- Modal para escribir y guardar un nuevo artículo -->
    <div id="modalPublicar" class="modal">
        <div class="modal-contenido">
            <span class="cerrar" id="cerrarPublicar">&times;</span>
            <h2>Redactar nuevo artículo</h2>
            <form action="guardar_articulo.php" method="POST" class="formulario">
                <label>Título de la noticia</label>
                <input type="text" name="titulo" required placeholder="Ej: Ganamos las olimpiadas de matemáticas">

                <div class="fila-doble">
                    <div>
                        <label>Sección</label>
                        <select name="categoria" required>
                            <option value="Tecnología">Tecnología</option>
                            <option value="Deportes">Deportes</option>
                            <option value="Cultura">Cultura</option>
                            <option value="Opinión">Opinión</option>
                        </select>
                    </div>
                    <div>
                        <label>Autor y Grado</label>
                        <input type="text" name="autor" required placeholder="Ej: Laura Vélez - 11°">
                    </div>
                </div>

                <label>Resumen corto (aparece en la portada)</label>
                <input type="text" name="resumen" maxlength="200" required placeholder="Una o dos frases llamativas...">

                <label>URL de imagen (opcional)</label>
                <input type="url" name="imagen_url" placeholder="https://...">

                <label>Contenido completo</label>
                <textarea name="contenido" rows="5" required placeholder="Escribe aquí todo el desarrollo de la noticia..."></textarea>

                <button type="submit" class="btn-principal w-100">Publicar en la Revista</button>
            </form>
        </div>
    </div>

    <footer class="pie">
        <p>Desarrollado con PHP, MySQL, HTML5, CSS3 y JavaScript puro • Proyecto Portafolio</p>
    </footer>

    <script src="js/app.js"></script>
</body>
</html>
