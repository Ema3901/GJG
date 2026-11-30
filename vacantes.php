<?php
// Vacantes publicadas en el sitio + candidatos
require 'app.php';
soloAdmin();

$imagenes = ['inspeccion.jpg', 'retrabajo.jpg', 'sorteo.jpg', 'planta.jpg', 'equipo.jpg'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['ocultar'])) {
        $db->prepare('UPDATE vacantes SET activa = 1 - activa WHERE id = ?')->execute([(int)$_POST['id']]);
        aviso('Vacante actualizada.');
    } else {
        $imagen = in_array($_POST['imagen'], $imagenes) ? $_POST['imagen'] : 'inspeccion.jpg';
        $db->prepare('INSERT INTO vacantes (titulo, planta, turno, sueldo, descripcion, imagen) VALUES (?, ?, ?, ?, ?, ?)')
           ->execute([trim($_POST['titulo']), trim($_POST['planta']), trim($_POST['turno']),
                      trim($_POST['sueldo']), trim($_POST['descripcion']), $imagen]);
        aviso('Vacante publicada.');
    }
    ir('vacantes.php');
}

$vacantes = $db->query('SELECT v.*, COUNT(p.id) AS candidatos FROM vacantes v
                        LEFT JOIN postulaciones p ON p.vacante_id = v.id
                        GROUP BY v.id ORDER BY v.activa DESC, v.id DESC')->fetchAll();

encabezado('Vacantes', 'Vacantes');
?>
<section class="seccion">
    <div class="fila">
        <div><p class="titulo">Bolsa de trabajo</p><h2 class="subtitulo">Vacantes</h2></div>
        <a href="index.php#vacantes" class="boton linea chico" target="_blank">Ver sitio público <?= icono('flecha') ?></a>
    </div>
    <div class="rejilla">
        <?php foreach ($vacantes as $v): ?>
            <article class="tarjeta-img" style="<?= $v['activa'] ? '' : 'opacity:.45' ?>">
                <div class="marco"><img src="assets/img/<?= e($v['imagen']) ?>" alt=""></div>
                <h3><?= e($v['titulo']) ?></h3>
                <div class="datos">
                    <span><?= icono('ubicacion') ?> <?= e($v['planta']) ?></span>
                    <span><?= icono('personas') ?> <?= $v['candidatos'] ?> candidatos</span>
                </div>
                <form method="post">
                    <input type="hidden" name="id" value="<?= $v['id'] ?>">
                    <button name="ocultar" class="boton linea chico"><?= $v['activa'] ? 'Ocultar' : 'Publicar' ?></button>
                </form>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="dividido">
    <img src="assets/img/equipo.jpg" alt="">
    <div class="texto">
        <p class="titulo">Nueva</p>
        <h2 class="subtitulo">Publicar vacante</h2>
        <form method="post" class="formulario">
            <label>Puesto <input name="titulo" required></label>
            <div class="columnas">
                <label>Planta <input name="planta"></label>
                <label>Turno <input name="turno"></label>
            </div>
            <div class="columnas">
                <label>Sueldo <input name="sueldo" placeholder="$2,200 semanales"></label>
                <label>Imagen
                    <select name="imagen">
                        <?php foreach ($imagenes as $img): ?><option><?= $img ?></option><?php endforeach; ?>
                    </select>
                </label>
            </div>
            <label>Descripción <textarea name="descripcion" required></textarea></label>
            <button class="boton">Publicar</button>
        </form>
    </div>
</section>
<?php pie(); ?>
