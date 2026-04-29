<?php
$nombre = "";
$correo = "";
$rol = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["nombre"];
    $correo = $_POST["correo"];
    $rol = $_POST["rol"];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil de Usuario</title>
    <link rel="stylesheet" href="profile.css">
</head>
<body>

<div class="container">
    <div class="profile-card">

        <h1>Registro de Perfil</h1>

        <form method="POST">
            <input type="text" name="nombre" placeholder="Ingrese su nombre" required>
            <input type="email" name="correo" placeholder="Ingrese su correo" required>

            <select name="rol" required>
                <option value="">Seleccione un rol</option>
                <option value="Estudiante">Estudiante</option>
                <option value="Docente">Docente</option>
                <option value="Administrador">Administrador</option>
            </select>

            <button type="submit">Guardar Perfil</button>
        </form>

        <?php if (!empty($nombre)) { ?>
            <div class="result">
                <h2>Perfil Registrado</h2>
                <p><strong>Nombre:</strong> <?php echo $nombre; ?></p>
                <p><strong>Correo:</strong> <?php echo $correo; ?></p>
                <p><strong>Rol:</strong> <?php echo $rol; ?></p>
            </div>
        <?php } ?>

    </div>
</div>

</body>
</html>