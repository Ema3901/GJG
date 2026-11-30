<?php
require 'app.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sql = $db->prepare('SELECT * FROM usuarios WHERE usuario = ?');
    $sql->execute([$_POST['usuario'] ?? '']);
    $u = $sql->fetch();

    if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['usuario'] = $u['nombre'];
        ir('panel.php');
    }
    $error = 'Usuario o contraseña incorrectos.';
}

encabezado('Acceso');
?>
<section class="login">
    <div class="foto" style="background-image:url('assets/img/oficina.jpg')"></div>
    <div class="caja">
        <p class="titulo">Administración y RH</p>
        <h1 class="subtitulo">Iniciar sesión</h1>
        <?php if ($error): ?><p class="error"><?= $error ?></p><?php endif; ?>
        <form method="post" class="formulario">
            <label>Usuario <input name="usuario" required autofocus></label>
            <label>Contraseña <input name="password" type="password" required></label>
            <button class="boton">Entrar <?= icono('flecha') ?></button>
        </form>
    </div>
</section>
<?php pie(); ?>
