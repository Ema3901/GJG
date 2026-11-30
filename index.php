<?php
// Página pública: presentación de la empresa y vacantes
require 'app.php';

// Postulación a una vacante
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre   = trim($_POST['nombre'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    if ($nombre !== '' && $telefono !== '') {
        $sql = $db->prepare('INSERT INTO postulaciones (vacante_id, nombre, telefono, mensaje) VALUES (?, ?, ?, ?)');
        $sql->execute([(int)$_POST['vacante_id'], $nombre, $telefono, trim($_POST['mensaje'] ?? '')]);
        aviso('Gracias, ' . $nombre . '. Recibimos tu solicitud y te llamaremos pronto.');
    }
    ir('index.php#vacantes');
}

$vacantes = $db->query('SELECT * FROM vacantes WHERE activa = 1 ORDER BY id DESC')->fetchAll();
$elegida  = (int)($_GET['postular'] ?? 0);

encabezado('Bolsa de trabajo', 'Inicio');
?>

<section class="hero" style="background-image:url('assets/img/hero.jpg')">
    <div class="hero-texto">
        <h1>Trabaja<br>con nosotros</h1>
        <p>Personal operativo para la industria maquiladora</p>
        <a href="#vacantes" class="boton blanco">Ver vacantes <?= icono('flecha') ?></a>
    </div>
</section>

<section class="seccion" id="vacantes">
    <p class="titulo">Bolsa de trabajo</p>
    <h2 class="subtitulo">Vacantes disponibles</h2>

    <div class="rejilla">
        <?php foreach ($vacantes as $v): ?>
            <article class="tarjeta-img">
                <div class="marco"><img src="assets/img/<?= e($v['imagen']) ?>" alt="<?= e($v['titulo']) ?>"></div>
                <h3><?= e($v['titulo']) ?></h3>
                <div class="datos">
                    <span><?= icono('ubicacion') ?> <?= e($v['planta']) ?></span>
                    <span><?= icono('reloj') ?> <?= e($v['turno']) ?></span>
                    <span><?= icono('dinero') ?> <?= e($v['sueldo']) ?></span>
                </div>
                <p class="gris"><?= e($v['descripcion']) ?></p>
                <br>
                <?php if ($elegida === (int)$v['id']): ?>
                    <form method="post" class="formulario">
                        <input type="hidden" name="vacante_id" value="<?= $v['id'] ?>">
                        <label>Nombre completo <input name="nombre" required></label>
                        <label>Teléfono <input name="telefono" type="tel" required></label>
                        <label>Experiencia (opcional) <textarea name="mensaje"></textarea></label>
                        <button class="boton">Enviar solicitud</button>
                    </form>
                <?php else: ?>
                    <a href="?postular=<?= $v['id'] ?>#vacantes" class="boton linea chico">Postularme <?= icono('flecha') ?></a>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
        <?php if (!$vacantes): ?><p class="gris">Por ahora no hay vacantes. Vuelve pronto.</p><?php endif; ?>
    </div>
</section>

<section class="dividido" id="servicios">
    <img src="assets/img/equipo.jpg" alt="Equipo de trabajo">
    <div class="texto">
        <p class="titulo">Nosotros</p>
        <h2 class="subtitulo">Retrabajo, inspección y sorteos de calidad</h2>
        <p>GJG Soluciones Empresariales apoya a las plantas industriales de la región con personal
            capacitado para filtrar material, inspeccionar piezas y retrabajar componentes.</p>
        <a href="#vacantes" class="boton">Únete al equipo</a>
    </div>
</section>

<section class="seccion gris">
    <p class="titulo">Servicios</p>
    <h2 class="subtitulo">Lo que hacemos</h2>
    <div class="rejilla">
        <div class="tarjeta-img"><div class="marco"><img src="assets/img/inspeccion.jpg" alt=""></div><h3>Inspección</h3><p class="gris">Revisión visual y dimensional de piezas.</p></div>
        <div class="tarjeta-img"><div class="marco"><img src="assets/img/sorteo.jpg" alt=""></div><h3>Sorteo</h3><p class="gris">Filtrado de material en la planta del cliente.</p></div>
        <div class="tarjeta-img"><div class="marco"><img src="assets/img/retrabajo.jpg" alt=""></div><h3>Retrabajo</h3><p class="gris">Corrección de componentes con imperfecciones.</p></div>
    </div>
</section>

<?php pie(); ?>
