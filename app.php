<?php
// ==========================================================================
//  app.php - Configuración, conexión, funciones y plantilla (todo en uno)
// ==========================================================================

// ---- Configuración (valores por defecto de XAMPP) ----
const DB_HOST = 'localhost';
const DB_NAME = 'gjg_prenomina';
const DB_USER = 'root';
const DB_PASS = '';

session_start();

// ---- Conexión a MySQL ----
try {
    $db = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    exit('No se pudo conectar a MySQL. Inicie MySQL en XAMPP e importe database/gjg_prenomina.sql');
}

// ---- Funciones ----

/** Escapa texto para mostrarlo en HTML. */
function e($texto)
{
    return htmlspecialchars((string)$texto, ENT_QUOTES, 'UTF-8');
}

function dinero($n)
{
    return '$' . number_format((float)$n, 2);
}

function fecha($f)
{
    return date('d/m/Y', strtotime($f));
}

function ir($pagina)
{
    header("Location: $pagina");
    exit;
}

/** Guarda un mensaje para mostrarlo en la siguiente página. */
function aviso($texto)
{
    $_SESSION['aviso'] = $texto;
}

function soloAdmin()
{
    if (empty($_SESSION['usuario'])) ir('login.php');
}

/** Iconos SVG de línea, estilo minimalista. */
function icono($nombre)
{
    $trazos = [
        'usuario'   => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/>',
        'buscar'    => '<circle cx="11" cy="11" r="7"/><path d="M21 21l-5-5"/>',
        'maletin'   => '<rect x="3" y="7" width="18" height="13" rx="1"/><path d="M8 7V4h8v3M3 13h18"/>',
        'calendario'=> '<rect x="3" y="5" width="18" height="16" rx="1"/><path d="M3 10h18M8 3v4M16 3v4"/>',
        'personas'  => '<circle cx="9" cy="8" r="3.5"/><path d="M2 20c0-3.5 3-5.5 7-5.5s7 2 7 5.5"/><path d="M16 4.5a3.5 3.5 0 010 7M18 14.5c2.5.5 4 2.5 4 5.5"/>',
        'documento' => '<path d="M6 2h9l5 5v15H6z"/><path d="M14 2v6h6M9 13h8M9 17h8"/>',
        'salir'     => '<path d="M15 4h4v16h-4M10 8l-4 4 4 4M6 12h11"/>',
        'descargar' => '<path d="M12 3v12M7 10l5 5 5-5M4 21h16"/>',
        'calcular'  => '<rect x="5" y="2" width="14" height="20" rx="1"/><path d="M8 6h8v4H8zM8 14h.01M12 14h.01M16 14h.01M8 18h.01M12 18h.01M16 18h.01"/>',
        'inicio'    => '<path d="M3 11l9-8 9 8M5 9v12h14V9"/>',
        'mas'       => '<path d="M12 5v14M5 12h14"/>',
        'flecha'    => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'reloj'     => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'ubicacion' => '<path d="M12 21s-7-6.5-7-12a7 7 0 0114 0c0 5.5-7 12-7 12z"/><circle cx="12" cy="9" r="2.5"/>',
        'dinero'    => '<rect x="2" y="6" width="20" height="12" rx="1"/><circle cx="12" cy="12" r="3"/>',
        'imprimir'  => '<path d="M6 9V3h12v6M6 18H3v-8h18v8h-3M6 14h12v7H6z"/>',
        'candado'   => '<rect x="5" y="11" width="14" height="10" rx="1"/><path d="M8 11V7a4 4 0 018 0v4"/>',
    ];
    return '<svg class="icono" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" '
         . 'stroke-linecap="round" stroke-linejoin="round">' . ($trazos[$nombre] ?? '') . '</svg>';
}

/** Encabezado común. $seccion marca el menú activo. */
function encabezado($titulo, $seccion = '')
{
    $admin = !empty($_SESSION['usuario']);
    $menu = $admin
        ? ['panel.php' => 'Inicio', 'prenomina.php' => 'Prenómina', 'empleados.php' => 'Empleados', 'vacantes.php' => 'Vacantes']
        : ['index.php' => 'Inicio', 'index.php#vacantes' => 'Vacantes', 'index.php#servicios' => 'Servicios'];
    ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo) ?> | GJG Soluciones Empresariales</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<div class="barra-aviso">
    <span><?= $admin ? 'Sistema de Prenómina &middot; Departamento de Administración y RH' : 'Pago semanal puntual &middot; Bonos de puntualidad y asistencia' ?></span>
    <?php if ($admin): ?>
        <a href="salir.php" class="aviso-boton oscuro"><?= icono('salir') ?> Salir</a>
    <?php else: ?>
        <a href="index.php#vacantes" class="aviso-boton"><?= icono('maletin') ?> Bolsa de trabajo</a>
        <a href="login.php" class="aviso-boton oscuro"><?= icono('candado') ?> Acceso personal</a>
    <?php endif; ?>
</div>
<header class="cabecera">
    <a href="<?= $admin ? 'panel.php' : 'index.php' ?>" class="logo">G J G<small>soluciones</small></a>
    <nav>
        <?php foreach ($menu as $url => $texto): ?>
            <a href="<?= $url ?>" class="<?= $seccion === $texto ? 'activo' : '' ?>"><?= $texto ?></a>
        <?php endforeach; ?>
    </nav>
    <div class="iconos">
        <?php if ($admin): ?>
            <a href="prenomina.php" title="Prenómina"><?= icono('calcular') ?></a>
            <a href="empleados.php" title="Empleados"><?= icono('personas') ?></a>
            <span class="usuario" title="<?= e($_SESSION['usuario']) ?>"><?= icono('usuario') ?></span>
        <?php else: ?>
            <a href="index.php#vacantes" title="Buscar vacantes"><?= icono('buscar') ?></a>
            <a href="login.php" title="Acceso"><?= icono('usuario') ?></a>
        <?php endif; ?>
    </div>
</header>
<?php if (!empty($_SESSION['aviso'])): ?>
    <div class="mensaje"><?= e($_SESSION['aviso']) ?></div>
    <?php unset($_SESSION['aviso']); ?>
<?php endif;
}

function pie()
{
    ?>
<footer class="pie">
    <div class="logo">G J G<small>soluciones</small></div>
    <p>Retrabajo &middot; Inspección &middot; Sorteos de calidad &middot; Cd. Reynosa, Tamaulipas</p>
    <p class="gris">&copy; <?= date('Y') ?> GJG Soluciones Empresariales</p>
</footer>
</body>
</html>
<?php
}
