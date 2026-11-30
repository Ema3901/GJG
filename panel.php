<?php
// Panel principal del administrador
require 'app.php';
soloAdmin();

$empleados = $db->query('SELECT COUNT(*) FROM empleados WHERE activo = 1')->fetchColumn();
$vacantes  = $db->query('SELECT COUNT(*) FROM vacantes WHERE activa = 1')->fetchColumn();
$candidatos = $db->query('SELECT COUNT(*) FROM postulaciones')->fetchColumn();
$ultimo    = $db->query('SELECT p.*, SUM(n.neto) AS total FROM periodos p
                         LEFT JOIN prenomina n ON n.periodo_id = p.id
                         GROUP BY p.id ORDER BY p.inicio DESC LIMIT 1')->fetch();
$postulaciones = $db->query('SELECT p.*, v.titulo FROM postulaciones p JOIN vacantes v ON v.id = p.vacante_id
                             ORDER BY p.fecha DESC LIMIT 8')->fetchAll();

encabezado('Panel', 'Inicio');
?>
<section class="hero chico" style="background-image:url('assets/img/nomina.jpg')">
    <div class="hero-texto">
        <h1>Hola,<br><?= e($_SESSION['usuario']) ?></h1>
        <a href="prenomina.php" class="boton blanco">Ir a prenómina <?= icono('flecha') ?></a>
    </div>
</section>

<section class="seccion">
    <div class="indicadores">
        <div class="indicador"><?= icono('personas') ?><strong><?= $empleados ?></strong><span>Empleados activos</span></div>
        <div class="indicador"><?= icono('dinero') ?><strong><?= $ultimo ? dinero($ultimo['total']) : '—' ?></strong><span>Última semana</span></div>
        <div class="indicador"><?= icono('reloj') ?><strong><?= $ultimo && $ultimo['tiempo_ms'] !== null ? number_format($ultimo['tiempo_ms'], 2) . ' ms' : '—' ?></strong><span>Tiempo de cálculo (Wasm)</span></div>
        <div class="indicador"><?= icono('maletin') ?><strong><?= $vacantes ?> / <?= $candidatos ?></strong><span>Vacantes / candidatos</span></div>
    </div>
</section>

<section class="seccion gris">
    <p class="titulo">Reclutamiento</p>
    <h2 class="subtitulo">Últimas postulaciones</h2>
    <div class="tabla">
        <table>
            <tr><th>Fecha</th><th>Nombre</th><th>Teléfono</th><th>Vacante</th><th>Experiencia</th></tr>
            <?php foreach ($postulaciones as $p): ?>
                <tr>
                    <td><?= fecha($p['fecha']) ?></td>
                    <td><?= e($p['nombre']) ?></td>
                    <td><a href="tel:<?= e($p['telefono']) ?>"><?= e($p['telefono']) ?></a></td>
                    <td><?= e($p['titulo']) ?></td>
                    <td class="gris"><?= e($p['mensaje']) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$postulaciones): ?><tr><td colspan="5" class="gris">Sin postulaciones todavía.</td></tr><?php endif; ?>
        </table>
    </div>
</section>
<?php pie(); ?>
