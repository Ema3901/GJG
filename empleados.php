<?php
// Alta, edición y baja de empleados
require 'app.php';
soloAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);

    if (isset($_POST['baja'])) {
        $db->prepare('UPDATE empleados SET activo = 1 - activo WHERE id = ?')->execute([$id]);
        aviso('Estado del empleado actualizado.');
    } else {
        $datos = [trim($_POST['numero']), trim($_POST['nombre']), trim($_POST['puesto']),
                  trim($_POST['planta']), (float)$_POST['salario']];
        try {
            if ($id) {
                $datos[] = $id;
                $db->prepare('UPDATE empleados SET numero=?, nombre=?, puesto=?, planta=?, salario=? WHERE id=?')->execute($datos);
                aviso('Empleado actualizado.');
            } else {
                $db->prepare('INSERT INTO empleados (numero, nombre, puesto, planta, salario) VALUES (?, ?, ?, ?, ?)')->execute($datos);
                aviso('Empleado registrado.');
            }
        } catch (PDOException $e) {
            aviso('Ya existe un empleado con ese número.');
        }
    }
    ir('empleados.php');
}

// Empleado a editar (o vacío para uno nuevo)
$editar = ['id' => 0, 'numero' => '', 'nombre' => '', 'puesto' => 'Operador', 'planta' => '', 'salario' => ''];
if (isset($_GET['editar'])) {
    $sql = $db->prepare('SELECT * FROM empleados WHERE id = ?');
    $sql->execute([(int)$_GET['editar']]);
    $editar = $sql->fetch() ?: $editar;
}

$empleados = $db->query('SELECT * FROM empleados ORDER BY activo DESC, numero')->fetchAll();

encabezado('Empleados', 'Empleados');
?>
<section class="seccion">
    <p class="titulo">Personal operativo</p>
    <h2 class="subtitulo">Empleados</h2>

    <div class="tabla">
        <table>
            <tr><th>No.</th><th>Nombre</th><th>Puesto</th><th>Planta</th><th class="num">Salario diario</th><th>Estado</th><th></th></tr>
            <?php foreach ($empleados as $em): ?>
                <tr class="<?= $em['activo'] ? '' : 'gris' ?>">
                    <td><?= e($em['numero']) ?></td>
                    <td><?= e($em['nombre']) ?></td>
                    <td><?= e($em['puesto']) ?></td>
                    <td><?= e($em['planta']) ?></td>
                    <td class="num"><?= dinero($em['salario']) ?></td>
                    <td><span class="etiqueta <?= $em['activo'] ? 'negra' : '' ?>"><?= $em['activo'] ? 'Activo' : 'Baja' ?></span></td>
                    <td class="acciones">
                        <a href="?editar=<?= $em['id'] ?>#formulario" class="boton linea chico">Editar</a>
                        <form method="post">
                            <input type="hidden" name="id" value="<?= $em['id'] ?>">
                            <button name="baja" class="boton linea chico"><?= $em['activo'] ? 'Dar de baja' : 'Reactivar' ?></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</section>

<section class="dividido" id="formulario">
    <img src="assets/img/planta.jpg" alt="">
    <div class="texto">
        <p class="titulo"><?= $editar['id'] ? 'Editar' : 'Nuevo' ?></p>
        <h2 class="subtitulo"><?= $editar['id'] ? e($editar['nombre']) : 'Registrar empleado' ?></h2>
        <form method="post" class="formulario">
            <input type="hidden" name="id" value="<?= $editar['id'] ?>">
            <div class="columnas">
                <label>No. empleado <input name="numero" required value="<?= e($editar['numero']) ?>"></label>
                <label>Salario diario <input name="salario" type="number" step="0.01" min="1" required value="<?= e($editar['salario']) ?>"></label>
            </div>
            <label>Nombre completo <input name="nombre" required value="<?= e($editar['nombre']) ?>"></label>
            <div class="columnas">
                <label>Puesto <input name="puesto" required value="<?= e($editar['puesto']) ?>"></label>
                <label>Planta <input name="planta" value="<?= e($editar['planta']) ?>"></label>
            </div>
            <div class="acciones">
                <button class="boton">Guardar</button>
                <?php if ($editar['id']): ?><a href="empleados.php" class="boton linea">Cancelar</a><?php endif; ?>
            </div>
        </form>
    </div>
</section>
<?php pie(); ?>
