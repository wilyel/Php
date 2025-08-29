<?php

session_start();


if (!isset($_SESSION['usuarios'])) {
    $_SESSION['usuarios'] = [];
}


if (isset($_POST['accion']) && $_POST['accion'] === 'agregar') {
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];

    
    if ($nombre != "" && $correo != "") {
        
        $_SESSION['usuarios'][] = [
            "nombre" => $nombre,
            "correo" => $correo
        ];
    }
}

// si quiero eliminar un usuario
if (isset($_GET['eliminar'])) {
    $posicion = $_GET['eliminar'];
    unset($_SESSION['usuarios'][$posicion]);
    // reorganizo los indices para que no se rompa
    $_SESSION['usuarios'] = array_values($_SESSION['usuarios']);
}

//  editando
if (isset($_POST['accion']) && $_POST['accion'] === 'editar') {
    $id = $_POST['id'];
    $nuevoNombre = $_POST['nombre'];
    $nuevoCorreo = $_POST['correo'];

    if ($nuevoNombre != "" && $nuevoCorreo != "") {
        $_SESSION['usuarios'][$id] = [
            "nombre" => $nuevoNombre,
            "correo" => $nuevoCorreo
        ];
    }
}

//  editar 
$usuarioEditar = null;
if (isset($_GET['editar'])) {
    $id = $_GET['editar'];
    if (isset($_SESSION['usuarios'][$id])) {
        $usuarioEditar = [
            "id" => $id,
            "nombre" => $_SESSION['usuarios'][$id]['nombre'],
            "correo" => $_SESSION['usuarios'][$id]['correo']
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de usuarios</title>
    
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Gestión de usuarios</h2>

    <!-- formulario para agregar o editar -->
    <form method="post">
      
        <input type="hidden" name="accion" value="<?php echo $usuarioEditar ? "editar" : "agregar"; ?>">

        <?php if ($usuarioEditar): ?>
            
            <input type="hidden" name="id" value="<?php echo $usuarioEditar['id']; ?>">
        <?php endif; ?>

        <input type="text" name="nombre" placeholder="Nombre" value="<?php echo $usuarioEditar['nombre'] ?? ''; ?>" required>
        <input type="email" name="correo" placeholder="Correo electrónico" value="<?php echo $usuarioEditar['correo'] ?? ''; ?>" required>
        <button type="submit"><?php echo $usuarioEditar ? "Guardar" : "Agregar Usuario"; ?></button>
    </form>

    <h3 class="subtitulo">Lista de Usuarios</h3>
    <?php if (!empty($_SESSION['usuarios'])): ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Acciones</th>
            </tr>
            <?php foreach ($_SESSION['usuarios'] as $i => $usuario): ?>
                <tr>
                    <td><?php echo $i + 1; ?></td>
                    <td><?php echo $usuario['nombre']; ?></td>
                    <td><?php echo $usuario['correo']; ?></td>
                    <td>
                        <a href="?editar=<?php echo $i; ?>">Editar</a>
                        <a href="?eliminar=<?php echo $i; ?>" onclick="return confirm('¿Eliminar este usuario?')">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p class="no-users">No hay usuarios registrados.</p>
    <?php endif; ?>
</div>

</body>
</html>
