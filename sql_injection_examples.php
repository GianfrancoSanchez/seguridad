<?php
/*
 * ARCHIVO EDUCATIVO - EJEMPLOS DE INYECCIÓN SQL
 * PROPÓSITO: Demostrar vulnerabilidades y cómo prevenirlas
 * CLASE: Seguridad de la Información
 */

// ========================================
// EJEMPLOS DE CÓDIGO VULNERABLE (NO USAR EN PRODUCCIÓN)
// ========================================

function ejemploVulnerable() {
    echo "<h2>⚠️ CÓDIGO VULNERABLE - SOLO PARA ESTUDIO</h2>";
    echo "<p>Estos ejemplos muestran cómo NO se debe programar:</p>";
    
    // Ejemplo 1: Consulta vulnerable
    $user_input = $_POST['username'] ?? '';
    $consulta_vulnerable = "SELECT * FROM users WHERE username = '$user_input'";
    echo "<div style='background: #ffeeee; padding: 10px; border: 1px solid red;'>";
    echo "<strong>Consulta vulnerable:</strong><br>";
    echo "<code>$consulta_vulnerable</code>";
    echo "</div>";
    
    // Ejemplo 2: Ataque de inyección SQL
    echo "<h3>Ejemplo de ataque:</h3>";
    $ataque_sql = "SELECT * FROM users WHERE username = '' OR '1'='1'";
    echo "<div style='background: #ffeeee; padding: 10px; border: 1px solid red;'>";
    echo "<strong>Inyección SQL:</strong><br>";
    echo "<code>$ataque_sql</code><br>";
    echo "<small>Este ataque devolvería todos los usuarios de la base de datos</small>";
    echo "</div>";
    
    // Más ejemplos de ataques
    echo "<h3>Otros ejemplos de inyección:</h3>";
    $ataques = [
        "admin'; DROP TABLE users; --",
        "' UNION SELECT username, password FROM users --",
        "' OR 1=1 --",
        "admin'/*",
        "' OR 'x'='x"
    ];
    
    foreach ($ataques as $ataque) {
        $consulta_atacada = "SELECT * FROM users WHERE username = '$ataque'";
        echo "<div style='background: #fff5f5; padding: 5px; margin: 5px 0; border-left: 3px solid red;'>";
        echo "<code>$consulta_atacada</code>";
        echo "</div>";
    }
}

// ========================================
// CÓDIGO SEGURO (USAR EN PRODUCCIÓN)
// ========================================

function ejemploSeguro($pdo) {
    echo "<h2>✅ CÓDIGO SEGURO - USO RECOMENDADO</h2>";
    echo "<p>Así se debe programar para prevenir inyección SQL:</p>";
    
    $user_input = $_POST['username'] ?? '';
    
    // Prepared Statement - Método seguro
    echo "<div style='background: #eeffee; padding: 10px; border: 1px solid green;'>";
    echo "<strong>Consulta segura con prepared statement:</strong><br>";
    echo "<code>SELECT * FROM users WHERE username = ?</code><br>";
    echo "<small>Los parámetros se envían por separado, imposibilitando la inyección</small>";
    echo "</div>";
    
    // Ejemplo práctico de código seguro
    echo "<h3>Implementación segura:</h3>";
    echo "<pre style='background: #f8f8f8; padding: 10px; border: 1px solid #ddd;'>";
    echo htmlentities('<?php
// Código seguro usando prepared statements
$stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
$stmt->execute([$user_input]);
$user = $stmt->fetch();

// O usando parámetros nombrados
$stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username");
$stmt->execute([":username" => $user_input]);
$user = $stmt->fetch();
?>');
    echo "</pre>";
}

// ========================================
// FUNCIÓN PARA EL ÁREA DE PRUEBAS
// ========================================

function ejecutarPruebaVulnerable($pdo, $input) {
    echo "<div style='background: #ffe6e6; padding: 15px; border: 2px solid red; margin: 10px 0; border-radius: 5px;'>";
    echo "<h4>🔍 Resultado de la Prueba Vulnerable:</h4>";
    
    // Construir consulta vulnerable INTENCIONALMENTE para demostración
    $consulta_vulnerable = "SELECT id, username, email FROM users WHERE username = '$input'";
    echo "<p><strong>Consulta ejecutada:</strong></p>";
    echo "<code style='background: white; padding: 5px; display: block;'>$consulta_vulnerable</code>";
    
    try {
        $stmt = $pdo->query($consulta_vulnerable);
        $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo "<p><strong>Resultados obtenidos:</strong></p>";
        if (count($resultados) > 0) {
            echo "<table style='width: 100%; border-collapse: collapse; background: white;'>";
            echo "<tr style='background: #f8f9fa;'>";
            echo "<th style='border: 1px solid #ddd; padding: 8px;'>ID</th>";
            echo "<th style='border: 1px solid #ddd; padding: 8px;'>Usuario</th>";
            echo "<th style='border: 1px solid #ddd; padding: 8px;'>Email</th>";
            echo "</tr>";
            
            foreach ($resultados as $row) {
                echo "<tr>";
                echo "<td style='border: 1px solid #ddd; padding: 8px;'>" . htmlspecialchars($row['id']) . "</td>";
                echo "<td style='border: 1px solid #ddd; padding: 8px;'>" . htmlspecialchars($row['username']) . "</td>";
                echo "<td style='border: 1px solid #ddd; padding: 8px;'>" . htmlspecialchars($row['email']) . "</td>";
                echo "</tr>";
            }
            echo "</table>";
            
            if (count($resultados) > 1) {
                echo "<p style='color: red; font-weight: bold;'>⚠️ INYECCIÓN EXITOSA: Se obtuvieron " . count($resultados) . " registros cuando debería ser solo 1!</p>";
            }
        } else {
            echo "<p>No se encontraron resultados.</p>";
        }
        
    } catch (PDOException $e) {
        echo "<p style='color: red;'><strong>Error SQL:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
        echo "<p><em>Este error puede indicar que la inyección SQL fue detectada o causó un problema en la base de datos.</em></p>";
    }
    
    echo "</div>";
}

function ejecutarPruebaSegura($pdo, $input) {
    echo "<div style='background: #e6ffe6; padding: 15px; border: 2px solid green; margin: 10px 0; border-radius: 5px;'>";
    echo "<h4>✅ Resultado de la Prueba Segura:</h4>";
    
    echo "<p><strong>Consulta preparada:</strong></p>";
    echo "<code style='background: white; padding: 5px; display: block;'>SELECT id, username, email FROM users WHERE username = ?</code>";
    echo "<p><em>Parámetro enviado por separado: " . htmlspecialchars($input) . "</em></p>";
    
    try {
        $stmt = $pdo->prepare("SELECT id, username, email FROM users WHERE username = ?");
        $stmt->execute([$input]);
        $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo "<p><strong>Resultados obtenidos:</strong></p>";
        if (count($resultados) > 0) {
            echo "<table style='width: 100%; border-collapse: collapse; background: white;'>";
            echo "<tr style='background: #f8f9fa;'>";
            echo "<th style='border: 1px solid #ddd; padding: 8px;'>ID</th>";
            echo "<th style='border: 1px solid #ddd; padding: 8px;'>Usuario</th>";
            echo "<th style='border: 1px solid #ddd; padding: 8px;'>Email</th>";
            echo "</tr>";
            
            foreach ($resultados as $row) {
                echo "<tr>";
                echo "<td style='border: 1px solid #ddd; padding: 8px;'>" . htmlspecialchars($row['id']) . "</td>";
                echo "<td style='border: 1px solid #ddd; padding: 8px;'>" . htmlspecialchars($row['username']) . "</td>";
                echo "<td style='border: 1px solid #ddd; padding: 8px;'>" . htmlspecialchars($row['email']) . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No se encontraron resultados para el usuario especificado.</p>";
        }
        
        echo "<p style='color: green; font-weight: bold;'>✅ CONSULTA SEGURA: La inyección SQL fue completamente bloqueada.</p>";
        
    } catch (PDOException $e) {
        echo "<p style='color: red;'><strong>Error:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
    }
    
    echo "</div>";
}

// ========================================
// DEMOSTRACIONES EDUCATIVAS
// ========================================

session_start();
require_once 'config.php';

// Procesar pruebas si se envió el formulario
$test_input = '';
$mostrar_resultados = false;
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['test_input'])) {
    $test_input = $_POST['test_input'];
    $mostrar_resultados = true;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejemplos de Inyección SQL - Educativo</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .section {
            background: white;
            padding: 20px;
            margin: 20px 0;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        code {
            background: #f8f8f8;
            padding: 2px 5px;
            border-radius: 3px;
            font-family: monospace;
        }
        .test-form {
            background: #fff3cd;
            padding: 15px;
            border: 1px solid #ffeaa7;
            border-radius: 5px;
            margin: 15px 0;
        }
        input[type="text"] {
            width: 70%;
            padding: 8px;
            margin: 5px;
            border: 1px solid #ddd;
            border-radius: 3px;
        }
        button {
            padding: 8px 15px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 3px;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }
        .payload-buttons {
            margin: 10px 0;
        }
        .payload-btn {
            margin: 2px;
            padding: 5px 10px;
            background: #6c757d;
            color: white;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            font-size: 12px;
        }
        .payload-btn:hover {
            background: #545b62;
        }
    </style>
</head>
<body>
    <div class="section">
        <?php ejemploVulnerable(); ?>
    </div>

    <div class="section">
        <?php ejemploSeguro($pdo); ?>
    </div>

    <div class="test-form">
        <h3>🧪 Área de Pruebas - Inyección SQL en Vivo</h3>
        <p><strong>⚠️ Entorno controlado para aprendizaje</strong></p>
        
        <form method="POST">
            <label for="test_input">Entrada de usuario:</label><br>
            <input type="text" id="test_input" name="test_input" value="<?php echo htmlspecialchars($test_input); ?>" placeholder="Ingresa tu payload aquí">
            <button type="submit">Probar Inyección</button>
        </form>
        
        <div class="payload-buttons">
            <p><strong>Payloads comunes de prueba:</strong></p>
            <button class="payload-btn" onclick="document.getElementById('test_input').value='admin'">Usuario normal</button>
            <button class="payload-btn" onclick="document.getElementById('test_input').value='\' OR \'1\'=\'1\''">OR 1=1</button>
            <button class="payload-btn" onclick="document.getElementById('test_input').value='\' OR 1=1 --'">OR 1=1 --</button>
            <button class="payload-btn" onclick="document.getElementById('test_input').value='admin\'; --'">Comentario SQL</button>
            <button class="payload-btn" onclick="document.getElementById('test_input').value='\' UNION SELECT id,username,email FROM users --'">UNION SELECT</button>
        </div>
        
        <?php if ($mostrar_resultados && !empty($test_input)): ?>
            <hr>
            <h4>📊 Comparación de Resultados:</h4>
            
            <?php ejecutarPruebaVulnerable($pdo, $test_input); ?>
            <?php ejecutarPruebaSegura($pdo, $test_input); ?>
            
        <?php endif; ?>
    </div>

    <div style="text-align: center; margin-top: 30px;">
        <a href="index.php" style="padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px;">
            ← Volver al Sistema de Login
        </a>
    </div>
</body>
</html>