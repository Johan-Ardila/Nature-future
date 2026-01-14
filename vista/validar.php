<?php
include('db.php');

session_start();

$usuario = $_POST['usuario'];
$password = $_POST['clave'];

// Prepare query with parameterized values
$stmt = mysqli_prepare($conexion, "SELECT correo, clave, idtipousuario, name FROM usuario WHERE correo = ? AND clave = ?");
mysqli_stmt_bind_param($stmt, "ss", $usuario, $password);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);

$filas = mysqli_num_rows($resultado);

if ($filas) {
    $row = mysqli_fetch_assoc($resultado);
    $_SESSION['name'] = $row['name'];
    $_SESSION['username'] = $row['correo'];
    $_SESSION['tipo'] = $row['idtipousuario'];

    // Validate user type
    if ($_SESSION['tipo'] == 1) {
        // Administrator
        header("Location: Home.php");
        exit();
    } elseif ($_SESSION['tipo'] == 2) {
        // User
        header('Location: ../Vista/Nature-future.php');
        exit();
    } else {
        // Unknown user type
        header('Location: ../Vista/index.php?mensaje=$msj');
        exit();
    }
} else {
    include("Iniciar sesion.php");
    ?>
    <script>
        alert("EL CORREO O LA CONTRASEÑA NO SON CORRECTOS");
    </script>
    <?php
}

mysqli_close($conexion);
?>