<?php
require 'config.php';
checkLogin();

$mensaje = "";

// Crear nuevo usuario u operador
if (isset($_POST['crear_usuario'])) {
    $user = $_POST['new_user'];
    $pass = password_hash($_POST['new_pass'], PASSWORD_DEFAULT);
    $color = $_POST['new_color'];
    
    try {
        $stmt = $db->prepare("INSERT INTO admins (usuario, clave, color) VALUES (?, ?, ?)");
        $stmt->execute([$user, $pass, $color]);
        $mensaje = "Usuario creado con éxito";
    } catch (Exception $e) {
        $mensaje = "Error: El usuario ya existe";
    }
}

// Cambiar contraseña propia
if (isset($_POST['change_pass'])) {
    $new_pass = password_hash($_POST['my_new_pass'], PASSWORD_DEFAULT);
    $stmt = $db->prepare("UPDATE admins SET clave = ? WHERE id = ?");
    $stmt->execute([$new_pass, $_SESSION['admin_id']]);
    $mensaje = "Contraseña actualizada";
}

$usuarios = $db->query("SELECT * FROM admins")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión - Vanta</title>
    <style>
        body { background: #080808; color: white; font-family: sans-serif; padding: 40px; }
        .box { background: #121212; border: 1px solid #222; padding: 25px; border-radius: 12px; margin-bottom: 20px; max-width: 500px; }
        input, select { width: 100%; padding: 10px; margin: 10px 0; background: #000; border: 1px solid #333; color: white; box-sizing: border-box; }
        button { background: #9c150b; border: none; color: white; padding: 12px; width: 100%; cursor: pointer; font-weight: bold; }
        .user-list { border-collapse: collapse; width: 100%; margin-top: 10px; }
        .user-list td, .user-list th { border: 1px solid #222; padding: 10px; text-align: left; }
        .color-circle { width: 15px; height: 15px; border-radius: 50%; display: inline-block; }
        a { color: #888; text-decoration: none; display: inline-block; margin-bottom: 20px; }
    </style>
</head>
<body>
    <a href="tablita.php">← Volver al Panel</a>
    <?php if($mensaje): ?> <p style="color: #00ff88;"><?php echo $mensaje; ?></p> <?php endif; ?>

    <div style="display: flex; gap: 20px; flex-wrap: wrap;">
        <div class="box">
            <h3>Mi Perfil (<?php echo $_SESSION['admin_user']; ?>)</h3>
            <form method="POST">
                <input type="password" name="my_new_pass" placeholder="Nueva Contraseña" required>
                <button type="submit" name="change_pass">ACTUALIZAR MI CLAVE</button>
            </form>
        </div>

        <?php if($_SESSION['admin_user'] == 'admin'): ?>
        <div class="box">
            <h3>Crear Nuevo Operador</h3>
            <form method="POST">
                <input type="text" name="new_user" placeholder="Usuario" required>
                <input type="password" name="new_pass" placeholder="Contraseña" required>
                <input type="color" name="new_color" value="#007bff" style="height: 50px;">
                <button type="submit" name="crear_usuario">REGISTRAR OPERADOR</button>
            </form>
        </div>
        <?php endif; ?>
    </div>

    <div class="box" style="max-width: 1000px;">
        <h3>Lista de Administradores / Operadores</h3>
        <table class="user-list">
            <thead>
                <tr><th>ID</th><th>Usuario</th><th>Color de Marcado</th></tr>
            </thead>
            <tbody>
                <?php foreach($usuarios as $u): ?>
                <tr>
                    <td><?php echo $u['id']; ?></td>
                    <td><?php echo $u['usuario']; ?></td>
                    <td><span class="color-circle" style="background:<?php echo $u['color']; ?>"></span> <?php echo $u['color']; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>