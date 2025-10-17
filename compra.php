<?php
require 'conexion.php';

// Obtener piezas disponibles con sus precios
$stmt = $pdo->query("SELECT nombre_pieza, cod_pieza, existencia, precio_venta, precio_compra FROM piezas WHERE existencia > 0");
$piezas = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $compras = json_decode($_POST['compras'], true);
    $fecha = date('Y-m-d H:i:s');
    
    try {
        $pdo->beginTransaction();
        
        
        
        // Generar token único para la compra (similar a número de factura)
        $stmt = $pdo->query("SELECT MAX(token_compra) AS ultimo_token FROM compras");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        $ultimoToken = $result['ultimo_token'];
        if ($ultimoToken && preg_match('/^TC(\d{6})$/', $ultimoToken, $matches)) {
            $numero = intval($matches[1]) + 1;
        } else {
            $numero = 1;
        }

        $tokenCompra = 'TC' . str_pad($numero, 6, '0', STR_PAD_LEFT);

        // Validar que no se repita el token (por si acaso)
        $stmt_check = $pdo->prepare("SELECT COUNT(*) as total FROM compras WHERE token_compra = ?");
        $stmt_check->execute([$tokenCompra]);
        $row = $stmt_check->fetch(PDO::FETCH_ASSOC);

        if ($row['total'] > 0) {
            echo "Ya existe una compra con ese token.";
            exit;
        }

        
        // Insertar cada compra en la tabla compras
        foreach ($compras as $compra) {
            // Insertar la compra en la tabla de compras
            $stmt = $pdo->prepare("INSERT INTO compras (fecha_compra, nombre_pieza, codigo_pieza, cantidad, precio_compra, precio_venta, token_compra) 
                                   VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $fecha,
                $compra['nombre'],
                $compra['codigo'],
                $compra['cantidad'],
                $compra['precio_compra'],
                $compra['precio_venta'],
                $tokenCompra
            ]);

            // Actualizar existencia en la tabla de piezas (sumar cantidad)
            $stmt = $pdo->prepare("UPDATE piezas SET existencia = existencia + ? WHERE cod_pieza = ?");
            $stmt->execute([$compra['cantidad'], $compra['codigo']]);

            // Actualizar los precios de compra y venta en la tabla de piezas
            $stmt = $pdo->prepare("UPDATE piezas SET precio_compra = ?, precio_venta = ? WHERE cod_pieza = ?");
            $stmt->execute([$compra['precio_compra'], $compra['precio_venta'], $compra['codigo']]);
        }
        
        $pdo->commit();
        echo "Compra registrada con éxito y precios actualizados.";
    } catch (PDOException $e) {
        $pdo->rollBack();
        echo "Error al registrar la compra: " . $e->getMessage();
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Compra</title>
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
                const [codigo, nombre, existencia, precioVenta, precioCompra] = valor.split('|');
                input.setAttribute('data-codigo', codigo.trim());
                input.setAttribute('data-nombre', nombre.trim());
                input.setAttribute('data-existencia', existencia.trim());
                input.setAttribute('data-precio-venta', precioVenta.trim());
                input.setAttribute('data-precio-compra', precioCompra.trim());
            }
        }

        let carrito = [];

        function agregarPieza() {
            const piezaInput = document.getElementById('pieza');
            const cantidad = parseInt(document.getElementById('cantidad').value);
            const existencia = parseInt(piezaInput.getAttribute('data-existencia'));

            if (cantidad > 0) {
                carrito.push({
                    nombre: piezaInput.getAttribute('data-nombre'),
                    codigo: piezaInput.getAttribute('data-codigo'),
                    cantidad,
                    precio_venta: parseFloat(piezaInput.getAttribute('data-precio-venta')),
                    precio_compra: parseFloat(piezaInput.getAttribute('data-precio-compra'))
                });
                actualizarCarrito();
                piezaInput.value = '';
                document.getElementById('cantidad').value = '';
            } else {
                alert('Cantidad inválida');
            }
        }

        function actualizarCarrito() {
            const tabla = document.getElementById('listaCompras');
            tabla.innerHTML = '';
            carrito.forEach((compra, index) => {
                const fila = `<tr>
                    <td>${compra.nombre}</td>
                    <td>${compra.codigo}</td>
                    <td>${compra.cantidad}</td>
                    <td><input type="number" value="${compra.precio_compra}" oninput="actualizarPrecio(${index}, 'compra', this.value)" /></td>
                    <td><input type="number" value="${compra.precio_venta}" oninput="actualizarPrecio(${index}, 'venta', this.value)" /></td>
                    <td><button class='btn btn-danger' onclick='eliminarPieza(${index})'>Eliminar</button></td>
                </tr>`;
                tabla.innerHTML += fila;
            });
        }

        function actualizarPrecio(index, tipo, valor) {
            if (tipo === 'compra') {
                carrito[index].precio_compra = parseFloat(valor);
            } else if (tipo === 'venta') {
                carrito[index].precio_venta = parseFloat(valor);
            }
        }

        function eliminarPieza(index) {
            carrito.splice(index, 1);
            actualizarCarrito();
        }

        function registrarCompra() {
            fetch('compra.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'compras=' + JSON.stringify(carrito)
            })
            .then(response => response.text())
            .then(data => { alert(data); location.reload(); });
        }
    </script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <a class="back-link" href="otros.php">&#8592; Regresar</a>
    <h2>Registrar Compra</h2>
    <form id="formCompra">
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

    <h3 class="mt-4">Carrito de Compras</h3>
    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Código</th>
                <th>Cantidad</th>
                <th>Precio Compra</th>
                <th>Precio Venta</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody id="listaCompras"></tbody>
    </table>

    <button class="btn btn-success" onclick="registrarCompra()">Registrar Compra</button>

</body>
</html>
