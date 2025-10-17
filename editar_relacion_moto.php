<?php
require_once 'conexion.php';

$relaciones = [];  // Inicializamos el array vacío para que la tabla esté vacía al cargar

// Verificamos si se ha enviado el formulario de búsqueda
if (isset($_GET['busqueda'])) {
    $busqueda = '%' . $_GET['busqueda'] . '%';

    $stmt = $pdo->prepare("SELECT pm.id_relacion, pm.id_pieza, p.nombre_pieza AS nombre_pieza, p.cod_pieza, 
                                  pm.ubicacion, m.id_moto, m.marca, m.modelo 
                           FROM piezas_motos pm
                           INNER JOIN piezas p ON pm.id_pieza = p.id_pieza
                           INNER JOIN motos m ON pm.id_moto = m.id_moto
                           WHERE p.nombre_pieza LIKE :busqueda OR p.cod_pieza LIKE :busqueda");

    $stmt->execute(['busqueda' => $busqueda]);
    $relaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Procesar eliminación si se ha enviado un formulario de eliminación
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['eliminar']) && isset($_POST['id_relacion'])) {
    $idRelacion = $_POST['id_relacion'];

    $stmt = $pdo->prepare("DELETE FROM piezas_motos WHERE id_relacion = :id_relacion");
    $stmt->execute(['id_relacion' => $idRelacion]);

    // Recargar la página para reflejar los cambios
    header("Location: editar_relacion_moto.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Relación de Piezas y Motos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            padding: 0;
            background-color: #f4f4f4;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        .container {
            max-width: 800px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        form {
            text-align: center;
            margin-bottom: 20px;
        }
        input[type="text"] {
            padding: 10px;
            width: 70%;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            padding: 10px 15px;
            background: #007BFF;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }
        th {
            background: #007BFF;
            color: white;
        }
        .back-link {
            display: block;
            text-align: center;
            margin: 15px 0;
        }
        .eliminar-btn {
            background-color: #DC3545;
            margin-top: 5px;
        }
        .eliminar-btn:hover {
            background-color: #C82333;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Editar Relación de Piezas y Motos</h2>
        <a class="back-link" href="editar_pieza.php">&#8592; Regresar</a>
        
        <form method="GET" action="">
            <input type="text" name="busqueda" placeholder="Buscar por nombre o código de pieza">
            <button type="submit">Buscar</button>
        </form>
        
        <?php if (!empty($relaciones)) : ?>
            <table>
                <tr>
                    <th>Código Pieza</th>
                    <th>Nombre Pieza</th>
                    <th>Marca Moto</th>
                    <th>Modelo Moto</th>
                    <th>Ubicación</th>
                    <th>Acción</th>
                </tr>
                <?php foreach ($relaciones as $pieza) : ?>
                    <tr>
                        <td><?= htmlspecialchars($pieza['cod_pieza']) ?></td>
                        <td><?= htmlspecialchars($pieza['nombre_pieza']) ?></td>
                        <td><?= htmlspecialchars($pieza['marca']) ?></td>
                        <td><?= htmlspecialchars($pieza['modelo']) ?></td>
                        <td><?= htmlspecialchars($pieza['ubicacion']) ?></td>
                        <td>
                            <form method="POST" action="">
                                <input type="hidden" name="id_relacion" value="<?= $pieza['id_relacion']; ?>">
                                <button type="submit" name="editar">Editar</button>
                                <button type="submit" name="eliminar"  onclick="return confirm('¿Estás seguro de eliminar esta relación?');" >Eliminar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php else : ?>
            <p>No se han encontrado resultados para la búsqueda.</p>
        <?php endif; ?>
    </div>
</body>
</html>
