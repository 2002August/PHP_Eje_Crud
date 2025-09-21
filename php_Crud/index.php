<?php include("conexion.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CRUD Productos</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <h1 class="text-center mb-4">CRUD de Productos</h1>

        <div class="d-flex justify-content-between mb-3">
            <a href="crear.php" class="btn btn-success">Crear Producto</a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Producto</th>
                        <th>Marca</th>
                        <th>Descripción</th>
                        <th>Precio Costo</th>
                        <th>Precio Venta</th>
                        <th>Existencia</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT p.idProducto, p.producto, m.marca, p.Descripcion, p.precio_costo, p.precio_venta, p.existencia 
                            FROM Productos p 
                            INNER JOIN Marcas m ON p.idMarca = m.idMarca";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()){
                            echo "<tr>
                                <td>{$row['idProducto']}</td>
                                <td>{$row['producto']}</td>
                                <td>{$row['marca']}</td>
                                <td>{$row['Descripcion']}</td>
                                <td>Q {$row['precio_costo']}</td>
                                <td>Q {$row['precio_venta']}</td>
                                <td>{$row['existencia']}</td>
                                <td>
                                    <a href='editar.php?id={$row['idProducto']}' class='btn btn-warning btn-sm'> Editar</a>
                                    <a href='eliminar.php?id={$row['idProducto']}' class='btn btn-danger btn-sm' onclick=\"return confirm('¿Seguro que deseas eliminar este producto?');\"> Eliminar</a>
                                </td>
                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='8' class='text-center text-muted'>No hay productos registrados</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
