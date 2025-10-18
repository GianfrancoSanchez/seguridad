<?php
session_start();

// Verificar si el usuario está logueado
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistema de Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .header {
            background-color: #007bff;
            color: white;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .content {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .btn {
            padding: 8px 15px;
            background-color: #dc3545;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            border: none;
            cursor: pointer;
        }
        .btn:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Bienvenido, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
        <a href="logout.php" class="btn">Cerrar Sesión</a>
    </div>
    
    <div class="content">
        <h2>Panel de Control</h2>
        <p>Has iniciado sesión correctamente en el sistema.</p>
        <p>Fecha y hora actual: <?php echo date('d/m/Y H:i:s'); ?></p>
        
        <h3>Información de la sesión:</h3>
        <ul>
            <li><strong>ID de usuario:</strong> <?php echo $_SESSION['user_id']; ?></li>
            <li><strong>Nombre de usuario:</strong> <?php echo htmlspecialchars($_SESSION['username']); ?></li>
        </ul>
    </div>
</body>
</html>