<?php
// agregar.php
require_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Obtener los datos del formulario
    $nombre_pieza = $_POST['nombre_pieza'] ?? '';
    $cod_pieza = $_POST['cod_pieza'] ?? '';
    $descripcion = $_POST['descripcion'] ?? '';
    $tamano = $_POST['tamano'] ?? null;
    $tamano_dentro = $_POST['tamano_dentro'] ?? null;
    $tamano_fuera = $_POST['tamano_fuera'] ?? null;
    $material = $_POST['material'] ?? null;
    $color = $_POST['color'] ?? null;
    $precio_venta = $_POST['precio_venta'] ?? null;
    $precio_compra = $_POST['precio_compra'] ?? null;
    $existencia = $_POST['existencia'] ?? null;
    $ubicacion_inventario = $_POST['ubicacion_inventario'] ?? null;

    // Validar campos obligatorios
    if (empty($nombre_pieza) || empty($cod_pieza) || empty($descripcion)) {
        $error = "Por favor, completa los campos obligatorios: Nombre de pieza, Código de pieza y Descripción.";
    } elseif (!is_numeric($existencia) || $existencia < 0) {
        // Validar que la existencia sea un número positivo
        $error = "Por favor, ingresa un valor válido para la existencia (número positivo).";
    } else {
        // Asignar 0 a los precios si están vacíos
        if (empty($precio_venta)) {
            $precio_venta = 0;
        }
        if (empty($precio_compra)) {
            $precio_compra = 0;
        }

        try {
            // Insertar datos en la base de datos
            $sql = "INSERT INTO piezas (
                        nombre_pieza, cod_pieza, descripcion, tamano, tamano_dentro, tamano_fuera, 
                        material, color, precio_venta, precio_compra, existencia, ubicacion_inventario
                    ) VALUES (
                        :nombre_pieza, :cod_pieza, :descripcion, :tamano, :tamano_dentro, :tamano_fuera,
                        :material, :color, :precio_venta, :precio_compra, :existencia, :ubicacion_inventario
                    )";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nombre_pieza' => $nombre_pieza,
                ':cod_pieza' => $cod_pieza,
                ':descripcion' => $descripcion,
                ':tamano' => $tamano,
                ':tamano_dentro' => $tamano_dentro,
                ':tamano_fuera' => $tamano_fuera,
                ':material' => $material,
                ':color' => $color,
                ':precio_venta' => $precio_venta,
                ':precio_compra' => $precio_compra,
                ':existencia' => (int)$existencia, // Asegurarse de que la existencia sea un entero
                ':ubicacion_inventario' => $ubicacion_inventario
            ]);

            $mensaje = "Pieza agregada correctamente.";
        } catch (PDOException $e) {
            $error = "Error al agregar la pieza: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Piezas al Inventario</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f4;
            color: #333;
            margin: 0;
            padding: 0;
        }
        h1 {
            text-align: center;
            color: #4CAF50;
            margin-top: 20px;
        }
        .container {
            width: 80%;
            margin: 0 auto;
            padding: 20px;
            background-color: #fff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }
        form {
            display: flex;
            flex-direction: column;
        }
        label {
            margin-bottom: 8px;
            font-weight: bold;
        }
        input, textarea, button {
            margin-bottom: 15px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }
        textarea {
            resize: vertical;
            min-height: 100px;
        }
        button {
            background-color: #4CAF50;
            color: white;
            cursor: pointer;
            font-weight: bold;
        }
        button:hover {
            background-color: #45a049;
        }
        .message {
            text-align: center;
            font-size: 18px;
            margin: 10px 0;
        }
        .message.success {
            color: green;
        }
        .message.error {
            color: red;
        }
        .back-link {
            text-align: center;
            font-size: 16px;
            margin-top: 20px;
        }
        .back-link a {
            text-decoration: none;
            color: #4CAF50;
            font-weight: bold;
        }
        .back-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Agregar Piezas al Inventario</h1>

    <?php if (isset($mensaje)): ?>
        <p class="message success"><?php echo $mensaje; ?></p>
    <?php endif; ?>

    <?php if (isset($error)): ?>
        <p class="message error"><?php echo $error; ?></p>
    <?php endif; ?>

    <form action="agregar.php" method="POST">
    
        <label for="nombre_pieza">Nombre de la Pieza *</label>
        <input type="text" name="nombre_pieza" id="nombre_pieza" required>

        <label for="cod_pieza">Código de la Pieza *</label>
        <input type="text" name="cod_pieza" id="cod_pieza" required>

        <label for="descripcion">Descripción *</label>
        <textarea name="descripcion" id="descripcion" required></textarea>

        <label for="tamano">Marca</label>
        <input type="text" name="tamano" id="tamano">

        <label for="tamano_dentro">Tamaño Dentro</label>
        <input type="text" name="tamano_dentro" id="tamano_dentro">

        <label for="tamano_fuera">Tamaño Fuera</label>
        <input type="text" name="tamano_fuera" id="tamano_fuera">

        <label for="material">Material</label>
        <input type="text" name="material" id="material">

        <label for="color">Color</label>
        <input type="text" name="color" id="color">

        <label for="precio_venta">Precio de Venta</label>
        <input type="number" step="0.01" name="precio_venta" id="precio_venta">

        <label for="precio_compra">Precio de Compra</label>
        <input type="number" step="0.01" name="precio_compra" id="precio_compra">

        <label for="existencia">Existencia</label>
        <input type="number" name="existencia" id="existencia" required>

        <label for="ubicacion_inventario">Ubicación en Inventario</label>
        <input type="text" name="ubicacion_inventario" id="ubicacion_inventario">

        <button type="submit">Agregar Pieza</button>
    </form>

    <div class="back-link">
        <a href="editar_pieza.php">Regresar</a>
    </div>
</div>

</body>
</html>
