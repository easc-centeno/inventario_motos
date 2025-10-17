<?php
require_once 'conexion.php';

$motos = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['buscar'])) {
    $busqueda = trim($_POST['busqueda']);

    if (!empty($busqueda)) {
        try {
            $query = "SELECT * FROM motos WHERE marca LIKE :busqueda OR modelo LIKE :busqueda";
            $stmt = $pdo->prepare($query);
            $stmt->bindValue(':busqueda', "%$busqueda%");
            $stmt->execute();
            $motos = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (empty($motos)) {
                $mensaje = "No se encontraron motos que coincidan con '$busqueda'.";
            }
        } catch (PDOException $e) {
            die('Error en la consulta: ' . $e->getMessage());
        }
    } else {
        $mensaje = "Por favor, ingresa una marca o modelo para buscar.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <a href="agregarmoto.php">Agregar moto</a>
    <title>Editar o Eliminar Moto</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
            text-align: center;
        }
        .container {
            max-width: 600px;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        button {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 10px 15px;
            cursor: pointer;
            margin-top: 10px;
            border-radius: 5px;
        }
        button:hover {
            background-color: #218838;
        }
        .danger {
            background-color: #dc3545;
        }
        .danger:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Editar o Eliminar Moto</h1>
        
        <form method="POST">
            <label for="busqueda">Buscar por Marca o Modelo:</label>
            <input type="text" name="busqueda" id="busqueda" placeholder="Ingrese marca o modelo" required>
            <button type="submit" name="buscar">Buscar</button>
        </form>

        <?php if (isset($mensaje)): ?>
            <p style="color: red; font-weight: bold;"> <?= htmlspecialchars($mensaje); ?> </p>
        <?php endif; ?>

        <?php if (!empty($motos)): ?>
            <h2>Resultados de la Búsqueda:</h2>
            <form method="POST" action="editar_detalle_moto.php">
                <table>
                    <thead>
                        <tr>
                            <th>Seleccionar</th>
                            <th>ID</th>
                            <th>Marca</th>
                            <th>Modelo</th>
                            <th>Año</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($motos as $moto): ?>
                            <tr>
                                <td><input type="radio" name="id_moto" value="<?= $moto['id_moto']; ?>" required></td>
                                <td><?= htmlspecialchars($moto['id_moto']); ?></td>
                                <td><?= htmlspecialchars($moto['marca']); ?></td>
                                <td><?= htmlspecialchars($moto['modelo']); ?></td>
                                <td><?= htmlspecialchars($moto['ano']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <button type="submit" name="editar">Editar</button>
            </form>

            <form method="POST" action="eliminar_moto.php" onsubmit="return confirm('¿Estás seguro de que deseas eliminar esta moto? Esta acción no se puede deshacer.');">
                <input type="hidden" name="id_moto" id="id_moto_eliminar">
                <button type="submit" name="eliminar" class="danger">Eliminar</button>
            </form>
        <?php endif; ?>
    </div>
    <script>
        document.querySelectorAll('input[name="id_moto"]').forEach(radio => {
            radio.addEventListener('change', function() {
                document.getElementById('id_moto_eliminar').value = this.value;
            });
        });
    </script>
</body>
</html>

