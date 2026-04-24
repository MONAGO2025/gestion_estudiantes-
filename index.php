<?php
$data = json_decode(file_get_contents("data.json"), true);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Estudiantes</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="container">
    <h1>Gestión de Estudiantes</h1>

    <form action="agregar.php" method="POST" class="form">
        <input type="text" name="nombre" placeholder="Nombre" required>
        <input type="text" name="carrera" placeholder="Carrera" required>
        <button type="submit">Agregar</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Carrera</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>

        <?php if (!empty($data)): ?>
            <?php foreach ($data as $i => $est): ?>
                <tr>
                    <td><?= $i ?></td>
                    <td><?= htmlspecialchars($est['nombre']) ?></td>
                    <td><?= htmlspecialchars($est['carrera']) ?></td>
                    <td>
                        <a href="eliminar.php?id=<?= $i ?>" class="btn-delete">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>

        </tbody>
    </table>
</div>

</body>
</html>