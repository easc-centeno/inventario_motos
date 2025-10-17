<?php
require_once 'conexion.php';

$piezas = []; // Inicializamos la variable para evitar errores si no hay búsqueda

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['buscar'])) {
    $busqueda = trim($_POST['busqueda']); // Limpiamos espacios innecesarios

    if (!empty($busqueda)) {
        try {
            $query = "SELECT * FROM piezas WHERE nombre_pieza LIKE :busqueda OR cod_pieza LIKE :busqueda";
            $stmt = $pdo->prepare($query);
            $stmt->bindValue(':busqueda', "%$busqueda%");
            $stmt->execute();
            $piezas = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (empty($piezas)) {
                $mensaje = "No se encontraron piezas que coincidan con '$busqueda'.";
            }
        } catch (PDOException $e) {
            die('Error en la consulta: ' . $e->getMessage());
        }
    } else {
        $mensaje = "Por favor, ingresa un nombre o código para buscar.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>

	<a href="agregar.php">Nueva pieza</a>
	<a href="visualizar_pieza.php ">Visualizar pieza</a> 
	<a href="editar_relacion_moto.php">Editar Ubicacion de la pieza</a>
	<a href="agregarubicacion.php">Agregar Ubicaciones de la pieza</a>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar o Eliminar Pieza</title>
    <link rel="stylesheet" href="styles.css"> <!-- Estilos externos -->
    <style>
    
    a {
        margin-right: 20px; /* Ajusta el valor según lo que necesites */
    }
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            text-align: center;
        }
        .container {
            width: 60%;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: center;
        }
        th {
            background-color: #007BFF;
            color: white;
        }
        button {
            background-color: #28a745;
            color: white;
            padding: 10px;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }
        button:hover {
            background-color: #218838;
        }
        .delete-btn {
            background-color: #dc3545;
        }
        .delete-btn:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>
    <div class="container">
        
        
        <form method="POST">	
            <label for="busqueda">Buscar la pieza a editar o eliminar:</label>
            <input type="text" name="busqueda" id="busqueda" placeholder="Ingrese nombre o código">
            <button type="submit" name="buscar">Buscar</button>
        </form>

        <?php if (isset($mensaje)): ?>
            <p style="color: red; font-weight: bold;"> <?= htmlspecialchars($mensaje); ?> </p>
        <?php endif; ?>

        <?php if (!empty($piezas)): ?>
            <h2>Resultados de la Búsqueda:</h2>
            <form method="POST" action="editar_detalle_pieza.php">
                <table>
                    <thead>
                        <tr>
                            <th>Seleccionar</th>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Código</th>
                            <th>Descripción</th>
                            <th>Marca</th>
                            <th>Tamaño Fuera</th>
                            <th>Tamaño Dentro</th>
                            <th>Material</th>
                            <th>Color</th>
                            <th>Precio Venta</th>
                            <th>Precio Compra</th>
                            <th>Existencia</th>
                            <th>Ubicación</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($piezas as $pieza): ?>
                            <tr>
                                <td><input type="radio" name="id_pieza" value="<?= $pieza['id_pieza']; ?>" required></td>
                                <td><?= $pieza['id_pieza']; ?></td>
                                <td><?= $pieza['nombre_pieza']; ?></td>
                                <td><?= $pieza['cod_pieza']; ?></td>
                                <td><?= $pieza['descripcion']; ?></td>
                                <td><?= $pieza['tamano']; ?></td>
                                <td><?= $pieza['tamano_fuera']; ?></td>
                                <td><?= $pieza['tamano_dentro']; ?></td>
                                <td><?= $pieza['material']; ?></td>
                                <td><?= $pieza['color']; ?></td>
                                <td><?= $pieza['precio_venta']; ?></td>
                                <td><?= $pieza['precio_compra']; ?></td>
                                <td><?= $pieza['existencia']; ?></td>
                                <td><?= $pieza['ubicacion_inventario']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <button type="submit" name="editar">Editar</button>
            </form>

            <form method="POST" action="eliminar_pieza.php" onsubmit="return confirm('¿Estás seguro de que deseas eliminar esta pieza? Esta acción no se puede deshacer.');">
                <input type="hidden" name="id_pieza" id="id_pieza_eliminar">
                <button type="submit" name="eliminar" class="delete-btn">Eliminar</button>
            </form>
        <?php elseif (isset($piezas)): ?>
            <p>No se encontraron piezas.</p>
        <?php endif; ?>
    </div>
    
    <script>
        document.querySelectorAll('input[name="id_pieza"]').forEach(radio => {
            radio.addEventListener('change', function() {
                document.getElementById('id_pieza_eliminar').value = this.value;
            });
        });
    </script>
</body>
</html>

