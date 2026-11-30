<?php
// Prenómina semanal: captura de incidencias + cálculo con WebAssembly
require 'app.php';
soloAdmin();

$id = (int)($_GET['id'] ?? 0);

// ---------- Exportar a Excel (CSV) ----------
if (isset($_GET['csv'])) {
    $sql = $db->prepare('SELECT e.numero, e.nombre, e.puesto, e.salario, n.dias, n.faltas, n.retardos, n.horas_extra,
                                n.dias_pagados, n.extras, n.bonos, n.percepciones, n.deducciones, n.neto
                         FROM prenomina n JOIN empleados e ON e.id = n.empleado_id
                         WHERE n.periodo_id = ? ORDER BY e.numero');
    $sql->execute([$id]);
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="prenomina_' . $id . '.csv"');
    $csv = fopen('php://output', 'w');
    fwrite($csv, "\xEF\xBB\xBF"); // para que Excel respete los acentos
    fputcsv($csv, ['No.', 'Nombre', 'Puesto', 'Salario', 'Días', 'Faltas', 'Retardos', 'Horas extra',
                   'Días pagados', 'Extras', 'Bonos', 'Percepciones', 'Deducciones', 'Neto']);
    foreach ($sql as $fila) fputcsv($csv, $fila);
    exit;
}

// ---------- Acciones ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'];

    if ($accion === 'nuevo') {
        $inicio = $_POST['inicio'];
        $fin = date('Y-m-d', strtotime("$inicio +6 days"));
        try {
            $db->prepare('INSERT INTO periodos (inicio, fin) VALUES (?, ?)')->execute([$inicio, $fin]);
            $id = $db->lastInsertId();
            // Se agregan todos los empleados activos con semana completa
            $db->prepare('INSERT INTO prenomina (periodo_id, empleado_id) SELECT ?, id FROM empleados WHERE activo = 1')->execute([$id]);
            aviso('Semana creada. Captura las incidencias.');
        } catch (PDOException $e) {
            aviso('Esa semana ya existe.');
        }
    }

    if ($accion === 'guardar') {
        $sql = $db->prepare('UPDATE prenomina SET dias=?, faltas=?, retardos=?, horas_extra=?, domingos=?, festivos=?,
                             deducciones=?, dias_pagados=?, extras=?, bonos=?, percepciones=?, neto=? WHERE id=?');
        foreach ($_POST['fila'] as $filaId => $f) {
            $sql->execute([$f['dias'], $f['faltas'], $f['retardos'], $f['horas_extra'], $f['domingos'], $f['festivos'],
                           $f['deducciones'], $f['dias_pagados'], $f['extras'], $f['bonos'], $f['percepciones'], $f['neto'], $filaId]);
        }
        $db->prepare('UPDATE periodos SET tiempo_ms = ? WHERE id = ?')->execute([(float)$_POST['tiempo_ms'], $id]);
        aviso('Prenómina calculada y guardada.');
    }

    if ($accion === 'cerrar') {
        $db->prepare('UPDATE periodos SET cerrado = 1 - cerrado WHERE id = ?')->execute([$id]);
        aviso('Estado de la semana actualizado.');
    }
    ir("prenomina.php?id=$id");
}

// ---------- Datos ----------
$periodos = $db->query('SELECT p.*, SUM(n.neto) AS total, COUNT(n.id) AS personas
                        FROM periodos p LEFT JOIN prenomina n ON n.periodo_id = p.id
                        GROUP BY p.id ORDER BY p.inicio DESC')->fetchAll();
if (!$id && $periodos) $id = $periodos[0]['id'];

$periodo = null;
$filas = [];
foreach ($periodos as $p) if ($p['id'] == $id) $periodo = $p;
if ($periodo) {
    $sql = $db->prepare('SELECT n.*, e.numero, e.nombre, e.salario FROM prenomina n
                         JOIN empleados e ON e.id = n.empleado_id WHERE n.periodo_id = ? ORDER BY e.numero');
    $sql->execute([$id]);
    $filas = $sql->fetchAll();
}
$siguiente = $periodos ? date('Y-m-d', strtotime($periodos[0]['fin'] . ' +1 day')) : date('Y-m-d', strtotime('monday this week'));
$bloqueado = $periodo && $periodo['cerrado'];

encabezado('Prenómina', 'Prenómina');
?>
<section class="hero chico" style="background-image:url('assets/img/nomina.jpg')">
    <div class="hero-texto">
        <h1>Prenómina<br>semanal</h1>
        <p><?= $periodo ? 'Semana del ' . fecha($periodo['inicio']) . ' al ' . fecha($periodo['fin']) : 'Crea la primera semana' ?></p>
    </div>
</section>

<section class="seccion">
    <div class="fila no-imprimir">
        <div>
            <p class="titulo">Semanas</p>
            <div class="acciones">
                <?php foreach ($periodos as $p): ?>
                    <a href="?id=<?= $p['id'] ?>" class="boton chico <?= $p['id'] == $id ? '' : 'linea' ?>">
                        <?= date('d M', strtotime($p['inicio'])) ?><?= $p['cerrado'] ? ' ·' : '' ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
        <form method="post" class="acciones">
            <input type="hidden" name="accion" value="nuevo">
            <input type="date" name="inicio" value="<?= $siguiente ?>" style="width:auto">
            <button class="boton chico"><?= icono('mas') ?> Nueva semana</button>
        </form>
    </div>

    <?php if ($periodo): ?>
    <form method="post" action="?id=<?= $id ?>" id="captura">
        <input type="hidden" name="accion" value="guardar">
        <input type="hidden" name="tiempo_ms" id="tiempo_ms">

        <div class="tabla">
            <table>
                <tr>
                    <th>Empleado</th><th class="num">Salario</th>
                    <th class="num">Días</th><th class="num">Faltas</th><th class="num">Retardos</th>
                    <th class="num">Hrs extra</th><th class="num">Domingos</th><th class="num">Festivos</th>
                    <th class="num">Deducción</th>
                    <th class="num">Extras</th><th class="num">Bonos</th><th class="num">Neto</th>
                </tr>
                <?php foreach ($filas as $f): ?>
                    <tr data-salario="<?= $f['salario'] ?>">
                        <td><?= e($f['nombre']) ?><br><small class="gris"><?= e($f['numero']) ?></small></td>
                        <td class="num"><?= dinero($f['salario']) ?></td>
                        <?php foreach (['dias', 'faltas', 'retardos', 'horas_extra', 'domingos', 'festivos', 'deducciones'] as $c): ?>
                            <td class="num"><input type="number" min="0" step="any" name="fila[<?= $f['id'] ?>][<?= $c ?>]"
                                                   data-campo="<?= $c ?>" value="<?= (float)$f[$c] ?>" <?= $bloqueado ? 'readonly' : '' ?>></td>
                        <?php endforeach; ?>
                        <?php foreach (['dias_pagados', 'extras', 'bonos', 'percepciones', 'neto'] as $c): ?>
                            <input type="hidden" name="fila[<?= $f['id'] ?>][<?= $c ?>]" data-resultado="<?= $c ?>">
                        <?php endforeach; ?>
                        <td class="num" data-ver="extras">—</td>
                        <td class="num" data-ver="bonos">—</td>
                        <td class="num" data-ver="neto"><strong>—</strong></td>
                    </tr>
                <?php endforeach; ?>
                <tfoot>
                    <tr><td colspan="11">Total a pagar (<?= count($filas) ?> empleados)</td><td class="num" id="total">—</td></tr>
                </tfoot>
            </table>
        </div>

        <br>
        <div class="fila">
            <p class="gris" id="estado"><?= icono('calcular') ?> Cargando módulo WebAssembly...</p>
            <div class="acciones no-imprimir">
                <?php if (!$bloqueado): ?>
                    <button class="boton" id="guardar" disabled><?= icono('calcular') ?> Calcular y guardar</button>
                <?php endif; ?>
                <a href="?id=<?= $id ?>&csv=1" class="boton linea"><?= icono('descargar') ?> Excel</a>
                <button type="button" class="boton linea" onclick="print()"><?= icono('imprimir') ?> Imprimir</button>
            </div>
        </div>
    </form>
    <form method="post" action="?id=<?= $id ?>" class="no-imprimir" style="text-align:right">
        <input type="hidden" name="accion" value="cerrar">
        <button class="boton linea chico"><?= icono('candado') ?> <?= $bloqueado ? 'Reabrir semana' : 'Cerrar semana' ?></button>
    </form>
    <?php endif; ?>
</section>

<script src="prenomina.js"></script>
<?php pie(); ?>
