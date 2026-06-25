<?php
require 'config.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_input = $_POST['user'] ?? '';
    $pass_input = $_POST['pass'] ?? '';

    if (!empty($user_input) && !empty($pass_input)) {
        $stmt = $db->prepare("SELECT * FROM admins WHERE usuario = ?");
        $stmt->execute([$user_input]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            if (password_verify($pass_input, $user['clave'])) {
                // Éxito: Iniciar sesión
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['admin_user'] = $user['usuario'];
                $_SESSION['admin_color'] = $user['color'];
                header("Location: tablita.php");
                exit();
            } else {
                $error = "Contraseña incorrecta";
            }
        } else {
            $error = "Usuario no encontrado";
        }
    } else {
        $error = "Por favor, rellene todos los campos";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tablita | Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --bg: #080808; --card: #121212; --accent: #9c150b; --border: #222; }
        body { 
            background: var(--bg); 
            color: white; 
            font-family: 'Inter', sans-serif; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            margin: 0; 
        }
        .login-box { 
            background: var(--card); 
            padding: 40px; 
            border-radius: 20px; 
            border: 1px solid var(--border); 
            width: 100%; 
            max-width: 320px; 
            text-align: center; 
            box-shadow: 0 10px 40px rgba(0,0,0,0.8);
        }
        .logo-icon { 
            font-size: 40px; 
            color: var(--accent); 
            margin-bottom: 20px; 
        }
        h2 { margin-bottom: 30px; letter-spacing: 2px; font-weight: 300; }
        
        input { 
            width: 100%; 
            padding: 12px; 
            margin: 10px 0; 
            background: #000; 
            border: 1px solid #333; 
            color: white; 
            border-radius: 8px; 
            box-sizing: border-box;
            outline: none;
            transition: 0.3s;
        }
        input:focus { border-color: var(--accent); }
        
        button { 
            width: 100%; 
            padding: 12px; 
            background: var(--accent); 
            border: none; 
            color: white; 
            cursor: pointer; 
            font-weight: bold; 
            border-radius: 8px; 
            margin-top: 20px;
            transition: 0.3s;
        }
        button:hover { background: #ff0000; }

        .error-msg { 
            background: rgba(156, 21, 11, 0.15); 
            color: #ff5555; 
            padding: 10px; 
            border-radius: 6px; 
            font-size: 13px; 
            margin-bottom: 20px;
            border: 1px solid rgba(156, 21, 11, 0.3);
            animation: shake 0.4s ease-in-out;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
    </style>
</head>
<body>

    <div class="login-box">
        <div class="logo-icon"><i class="fa-solid fa-shield-halved"></i></div>
        <h2>Tablita <span style="color:var(--accent)">AUTH</span></h2>

        <?php if($error): ?>
            <div class="error-msg">
                <i class="fa-solid fa-triangle-exclamation"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <input type="text" name="user" placeholder="Usuario" required autocomplete="off">
            <input type="password" name="pass" placeholder="Contraseña" required>
            <button type="submit">ACCEDER AL PANEL</button>
        </form>
    </div>

</body>
</html>