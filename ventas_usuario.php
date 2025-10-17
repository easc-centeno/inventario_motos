<?php
require 'conexion.php';

// Obtener piezas disponibles con sus precios
$stmt = $pdo->query("SELECT nombre_pieza, cod_pieza, existencia, precio_venta, precio_compra, tamano as marca FROM piezas WHERE existencia > 0");
$piezas = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
date_default_timezone_set('America/Managua'); // Establece zona horaria correcta
    $ventas = json_decode($_POST['ventas'], true);
    $fecha = date('Y-m-d H:i:s');
    
    try {
        $pdo->beginTransaction();
        
          // Buscar el último número de factura usado
$stmt = $pdo->query("SELECT MAX(numero_factura) AS ultima_factura FROM ventas");
$result = $stmt->fetch(PDO::FETCH_ASSOC);

$ultimaFactura = $result['ultima_factura'];

if ($ultimaFactura) {
    $numero = intval(substr($ultimaFactura, 2)) + 1; // Extraer y sumar
} else {
    $numero = 1; // Primera factura
}

// Formatear como FA00001, FA00002, etc.
$numeroFactura = 'FA' . str_pad($numero, 5, '0', STR_PAD_LEFT);

// Validar que no se repita el número de factura
$sql_check = "SELECT COUNT(*) as total FROM ventas WHERE numero_factura = ?";
$stmt_check = $pdo->prepare($sql_check);
$stmt_check->execute([$numeroFactura]);
$row = $stmt_check->fetch(PDO::FETCH_ASSOC);

if ($row['total'] > 0) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Ya existe una factura con ese número.'
    ]);
    exit;
}


        // Registrar las ventas en la base de datos
        foreach ($ventas as $venta) {
        
        $venta['numero_factura'] = $numeroFactura; // Agregamos el número de factura al array

        
            $stmt = $pdo->prepare("INSERT INTO ventas (fecha, nombre_pieza, cod_pieza, cantidad, descuento, precio_venta, precio_compra, marca, numero_factura) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $fecha,
                $venta['nombre'],
                $venta['codigo'],
                $venta['cantidad'],
                $venta['descuento'],
                $venta['precio_venta'],
                $venta['precio_compra'],
                $venta['marca'],
                $venta['numero_factura']
            ]);
            
            // Guardar el ID
    $idsVentas[] = $pdo->lastInsertId();
            
            // Actualizar existencia en la tabla de piezas
            $stmt = $pdo->prepare("UPDATE piezas SET existencia = existencia - ? WHERE cod_pieza = ?");
            $stmt->execute([$venta['cantidad'], $venta['codigo']]);
        }
        
        $pdo->commit();
        echo "Venta registrada con éxito.";
    } catch (PDOException $e) {
        $pdo->rollBack();
        echo "Error: " . $e->getMessage();
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Venta</title>
    <script>
        function buscarDatos(input, tipo) {
            const xhr = new XMLHttpRequest();
            const valor = input.value;

            xhr.open("GET", `buscar_dato_pedido.php?tipo=${tipo}&valor=${valor}`, true);
            xhr.onreadystatechange = function () {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    const lista = document.getElementById(`sugerencias_${tipo}`);
                    lista.innerHTML = xhr.responseText;
                }
            };
            xhr.send();
        }

        function seleccionarValor(input, valor, tipo) {
            input.value = valor;
            document.getElementById(`sugerencias_${tipo}`).innerHTML = "";

            if (tipo === 'pieza') {
                const [codigo, nombre, existencia, precioVenta, precioCompra, marca] = valor.split('|');
                input.setAttribute('data-codigo', codigo.trim());
                input.setAttribute('data-nombre', nombre.trim());
                input.setAttribute('data-existencia', existencia.trim());
                input.setAttribute('data-precio-venta', precioVenta.trim());
                input.setAttribute('data-precio-compra', precioCompra.trim());
                input.setAttribute('data-marca', marca.trim());
            }
        }
    </script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <a class="back-link" href="buscar.php">&#8592; Regresar</a>
    <h2>Registrar Venta</h2>
    <form id="formVenta">
        <div class="mb-3">
            <label for="pieza" class="form-label">Seleccionar Pieza:</label>
            <input type="text" id="pieza" name="pieza" onkeyup="buscarDatos(this, 'pieza')" autocomplete="off" required>
            <div id="sugerencias_pieza" class="sugerencias"></div>
        </div>
        <div class="mb-3">
            <label for="cantidad" class="form-label">Cantidad:</label>
            <input type="number" id="cantidad" class="form-control" min="1">
        </div>
        <button type="button" class="btn btn-primary" onclick="agregarPieza()">Agregar al Carrito</button>
    </form>

    <h3 class="mt-4">Carrito de Ventas</h3>
    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Código</th>
                <th>Marca</th>
                <th>Cantidad</th>
                <th>Descuento</th>
                <th>Precio Venta</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody id="listaVentas"></tbody>
    </table>

    <button class="btn btn-success" onclick="registrarVenta()">Registrar Venta</button>

    <script>
        let carrito = [];

        function agregarPieza() {
            const piezaInput = document.getElementById('pieza');
            const cantidad = parseInt(document.getElementById('cantidad').value);
            const existencia = parseInt(piezaInput.getAttribute('data-existencia'));

            if (cantidad > 0 && cantidad <= existencia) {
                carrito.push({
                    nombre: piezaInput.getAttribute('data-nombre'),
                    codigo: piezaInput.getAttribute('data-codigo'),
                    marca: piezaInput.getAttribute('data-marca'),
                    cantidad,
                    descuento: 0,
                    precio_venta: parseFloat(piezaInput.getAttribute('data-precio-venta')),
                    precio_compra: parseFloat(piezaInput.getAttribute('data-precio-compra'))
                });
                actualizarCarrito();
                piezaInput.value = '';
                document.getElementById('cantidad').value = '';
            } else {
                alert('Cantidad inválida o excede la existencia disponible');
            }
        }

        function actualizarCarrito() {
            const tabla = document.getElementById('listaVentas');
            tabla.innerHTML = '';
            carrito.forEach((venta, index) => {
                const fila = `<tr>
                    <td>${venta.nombre}</td>
                    <td>${venta.codigo}</td>
                    <td>${venta.marca}</td>
                    <td>${venta.cantidad}</td>
                    <td><input type='number' min='0' step='0.01' value='${venta.descuento}' onchange='actualizarDescuento(${index}, this.value)'></td>
                    <td>${venta.precio_venta}</td>
                    <td><button class='btn btn-danger' onclick='eliminarPieza(${index})'>Eliminar</button></td>
                </tr>`;
                tabla.innerHTML += fila;
            });
        }

        function actualizarDescuento(index, valor) {
            carrito[index].descuento = parseFloat(valor) || 0;
        }

        function eliminarPieza(index) {
            carrito.splice(index, 1);
            actualizarCarrito();
        }

        function registrarVenta() {
            fetch('ventas.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'ventas=' + JSON.stringify(carrito)
            })
            .then(response => response.text())
            .then(data => { alert(data); location.reload(); });
        }
    </script>
</body>
</html>

