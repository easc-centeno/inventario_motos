<?php
session_start();

$correct_password = 'salinas';

// Verificar si el usuario ya ha iniciado sesión
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    $is_logged_in = true;
} else {
    $is_logged_in = false;
}

// Procesar el formulario de inicio de sesión
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['password'] === $correct_password) {
        $_SESSION['logged_in'] = true;
        $is_logged_in = true;
    } else {
        $error_message = "Contraseña incorrecta. Inténtelo nuevamente.";
    }
}

// Cerrar sesión
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moto Mega Repuestos</title>
    <style>
        /* Estilos generales */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #e6e6fa;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        h1 {
            color: #0056b3;
            margin-bottom: 20px;
            font-size: 28px;
        }

        /* Contenedor principal */
        .container {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 90%;
            max-width: 1000px;
        }

        /* Estilos para las pestañas */
        .tabs {
            display: flex;
            cursor: pointer;
            background-color: #007bff;
            color: white;
            border-radius: 5px 5px 0 0;
            overflow: hidden;
            margin-bottom: 20px;
        }

        .tab {
            flex: 1;
            padding: 10px;
            text-align: center;
            background-color: #007bff;
            transition: background-color 0.3s;
        }

        .tab:hover {
            background-color: #0056b3;
        }

        .tab.active {
            background-color: #0056b3;
        }

        /* Estilos para el contenido de las pestañas */
        .tab-content {
            display: none; /* Ocultar antes de iniciar sesión */
            padding: 20px;
            background-color: white;
            border-radius: 0 0 5px 5px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .tab-content.active {
            display: block;
        }

        /* Estilos para el formulario y botones */
        input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 15px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background-color: #0056b3;
        }

        .error-message {
            color: #e74c3c;
            margin-top: 10px;
        }

        .logout-link {
            display: inline-block;
            margin-top: 20px;
            color: #d9534f;
            text-decoration: none;
            font-size: 14px;
        }

        .logout-link:hover {
            text-decoration: underline;
        }

        .search-button {
            background-color: #28a745;
            color: white;
            padding: 10px 20px;
            margin-top: 20px;
            border-radius: 5px;
            cursor: pointer;
        }

        .search-button:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>

    <h1>Moto Mega Repuestos git</h1>

    <div class="container">
        <?php if (!$is_logged_in): ?>
            <!-- Formulario de inicio de sesión -->
            <form method="POST" action="index.php">
                <label for="password">Contraseña:</label>
                <input type="password" name="password" id="password" required placeholder="Ingrese la contraseña">
                <button type="submit">Iniciar sesión</button>
            </form>
            <?php if (isset($error_message)): ?>
                <p class="error-message"><?= $error_message ?></p>
            <?php endif; ?>
            <!-- Botón de búsqueda sin login -->
            <button class="search-button" onclick="window.location.href='buscar.php'">Buscar Piezas</button> 
            
        <?php else: ?>
            <!-- Opciones disponibles después del login -->
            <p>¡Bienvenido al sistema Eddy!</p>
            <!-- Enlace para cerrar sesión -->
             <a class="logout-link" href="index.php?logout=true">Cerrar sesión</a>
            
            <!-- Pestañas -->
            <div class="tabs">
                <div class="tab active" onclick="showTab(0)">Buscar Piezas</div>
                <div class="tab" onclick="showTab(1)">Editar Pieza</div>
                <div class="tab" onclick="showTab(2)">Editar Moto</div>
                <div class="tab" onclick="showTab(3)">Otros</div>
            </div>

            <!-- Contenido de las pestañas -->
            <div class="tab-content active" id="tab-0">
                <iframe src="buscar_administrador.php" width="100%" height="400px"></iframe>
            </div>
            <div class="tab-content" id="tab-1">
                <iframe src="editar_pieza.php" width="100%" height="400px"></iframe>
            </div>
            <div class="tab-content" id="tab-2">
                <iframe src="editar_moto.php" width="100%" height="400px"></iframe>
            </div>
            <div class="tab-content" id="tab-3">
                <iframe src="otros.php" width="100%" height="400px"></iframe>
            </div>
        <?php endif; ?>
    </div>

    <script>
        function showTab(tabIndex) {
            const tabs = document.querySelectorAll('.tab');
            const contents = document.querySelectorAll('.tab-content');
            
            tabs.forEach((tab, index) => {
                if (index === tabIndex) {
                    tab.classList.add('active');
                    contents[index].classList.add('active');
                } else {
                    tab.classList.remove('active');
                    contents[index].classList.remove('active');
                }
            });
        }
    </script>

</body>
</html>


