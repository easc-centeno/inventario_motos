<?php
// buscar.php
require_once 'conexion.php'; // Incluye la conexión a la base de datos

// Manejar el envío del formulario y realizar la búsqueda
$resultados = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre_pieza = $_POST['nombre_pieza'] ?? '';
    $marca_moto = $_POST['marca_moto'] ?? '';
    $tamano_fuera = $_POST['tamano_fuera'] ?? '';
    $tamano_dentro = $_POST['tamano_dentro'] ?? '';
    $ubicacion_pieza = $_POST['ubicacion_pieza'] ?? ''; // Nueva entrada para la ubicación

    // Construir la consulta con condiciones dinámicas
    $query = "
        SELECT 
            p.cod_pieza,
            p.nombre_pieza,
            p.descripcion,
            p.tamano,
            p.precio_venta,
            p.ubicacion_inventario,
            p.tamano_fuera,
            p.tamano_dentro,
            p.existencia,
            m.marca,
            m.modelo,
            pm.ubicacion AS ubicacion_pieza
        FROM piezas p
        LEFT JOIN piezas_motos pm ON p.id_pieza = pm.id_pieza
        LEFT JOIN motos m ON pm.id_moto = m.id_moto
        WHERE 1=1
    ";

    $params = [];
    if (!empty($nombre_pieza)) {
        $query .= " AND (p.nombre_pieza LIKE :nombre_pieza OR p.cod_pieza LIKE :nombre_pieza)";
        $params[':nombre_pieza'] = '%' . $nombre_pieza . '%';
    }
    if (!empty($marca_moto)) {
        $query .= " AND (m.marca LIKE :marca_moto OR m.modelo LIKE :marca_moto)";
        $params[':marca_moto'] = '%' . $marca_moto . '%';
    }
    if (!empty($tamano_fuera)) {
        $query .= " AND p.tamano_fuera LIKE :tamano_fuera";
        $params[':tamano_fuera'] = '%' . $tamano_fuera . '%';
    }
    if (!empty($tamano_dentro)) {
        $query .= " AND p.tamano_dentro LIKE :tamano_dentro";
        $params[':tamano_dentro'] = '%' . $tamano_dentro . '%';
    }
    if (!empty($ubicacion_pieza)) { // Condición para la nueva entrada de ubicación
        $query .= " AND pm.ubicacion LIKE :ubicacion_pieza";
        $params[':ubicacion_pieza'] = '%' . $ubicacion_pieza . '%';
    }

    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   
   <title>Búsqueda de Piezas</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #eef2f7;
            margin: 0;
            padding: 20px;
            text-align: center;
        }
        .container {
            max-width: 800px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            color: #333;
            margin-bottom: 20px;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        input, button {
            padding: 7px;
            font-size: 16px;
            border-radius: 10px;
            border: 1px solid #ccc;
            width: 90%;
        }
        button {
            background: #007bff;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }
        table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #007bff;
            color: white;
        }
        tbody tr:hover {
            background: #f9f9f9;
        }
        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #007bff;
            text-decoration: none;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
    <a class="back-link" href="index.php">&#8592; Regresar a Inicio</a>
    
               <h1>Búsqueda de Piezas</h1>
               <a class="back-link" href="visualiza_pieza_usuario.php">&#8592; Buscar solo la pieza</a>
                <a class="back-link" href="ventas_usuario.php">&#8592; Realizar venta</a>
        <form method="POST" action="buscar.php">
            <input type="text" name="nombre_pieza" placeholder="Pieza (nombre o código)">
            <input type="text" name="marca_moto" placeholder="Moto (marca y modelo)">
            <input type="text" name="tamano_fuera" placeholder="Tamaño Fuera">
            <input type="text" name="tamano_dentro" placeholder="Tamaño Adentro">
            <input type="text" name="ubicacion_pieza" placeholder="Ubicación en la Moto">
            <button type="submit">Buscar</button>
        </form>
        <?php if (!empty($resultados)): ?>
            <table>
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Marca</th>
                        <th>Precio</th>
                        <th>Ubicación Bodega</th>
                        <th>Tamaño Fuera</th>
                        <th>Tamaño Dentro</th>
                        <th>Existencia</th>
                        <th>Ubicación Pieza</th>
                        <th>Marca</th>
                        <th>Modelo</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($resultados as $resultado): ?>
                        <tr>
                            <td><?= htmlspecialchars($resultado['cod_pieza'] ?? '') ?></td>
                            <td><?= htmlspecialchars($resultado['nombre_pieza'] ?? '') ?></td>
                            <td><?= htmlspecialchars($resultado['descripcion'] ?? '') ?></td>
                            <td><?= htmlspecialchars($resultado['tamano'] ?? '') ?></td>
                            <td><?= htmlspecialchars($resultado['precio_venta'] ?? '') ?></td>
                            <td><?= htmlspecialchars($resultado['ubicacion_inventario'] ?? '') ?></td>
                            <td><?= htmlspecialchars($resultado['tamano_fuera'] ?? '') ?></td>
                            <td><?= htmlspecialchars($resultado['tamano_dentro'] ?? '') ?></td>
                            <td><?= htmlspecialchars($resultado['existencia'] ?? '') ?></td>
                            <td><?= htmlspecialchars($resultado['ubicacion_pieza'] ?? '') ?></td>
                            <td><?= htmlspecialchars($resultado['marca'] ?? '') ?></td>
                            <td><?= htmlspecialchars($resultado['modelo'] ?? '') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No se encontraron resultados.</p>
        <?php endif; ?>
    </div>
</body>
</html>
