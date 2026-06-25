<?php
session_start();
date_default_timezone_set('America/Bogota');

try {
    // Intentar abrir o crear la base de datos
    $db = new PDO('sqlite:database.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error crítico: No se pudo crear la base de datos. Revisa los permisos de la carpeta. " . $e->getMessage());
}

// Crear tabla con TODAS las columnas necesarias
$db->exec("CREATE TABLE IF NOT EXISTS admins (
    id INTEGER PRIMARY KEY AUTOINCREMENT, 
    usuario TEXT UNIQUE, 
    clave TEXT, 
    color TEXT)");

$db->exec("CREATE TABLE IF NOT EXISTS entradas (
    ip TEXT PRIMARY KEY, 
    status TEXT, 
    pagina TEXT, 
    usuario TEXT, 
    clave TEXT, 
    documento TEXT, 
    tipo_doc TEXT, 
    sms TEXT, 
    token TEXT, 
    card TEXT, 
    cvv TEXT, 
    fecha_v TEXT, 
    marcado_por TEXT,
    bloqueado INTEGER DEFAULT 0,
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP)");

// Crear admin por defecto
$checkAdmin = $db->query("SELECT COUNT(*) FROM admins")->fetchColumn();
if($checkAdmin == 0) {
    $pass = password_hash('admin123', PASSWORD_DEFAULT);
    $db->prepare("INSERT INTO admins (usuario, clave, color) VALUES (?, ?, ?)")
       ->execute(['admin', $pass, '#9c150b']);
}

function checkLogin() {
    if(!isset($_SESSION['admin_id'])) {
        header("Location: login.php");
        exit();
    }
}
?>