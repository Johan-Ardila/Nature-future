<?php 
 
    include("db.php");

// Conexión a la base de datos
$servername = "localhost";
$username = "root";
$password = " ";
$dbname = "Nature-future";

$conn = mysqli_connect("localhost","root","","Nature-future");

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Código de validación
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $identificacion = $_POST["identificacion"];
    $nombre = $_POST["nombre"];
    $apellido = $_POST["apellido"];
    $correo = $_POST["correo"];
    $numero = $_POST["numero"];
    $clave = $_POST["clave"];
    $tipo_usuario = $_POST["tipo_usuario"];
    $tipo_documento = $_POST["tipo_documento"];

    // Verificar si los campos están vacíos
    if (empty($identificacion) || empty($nombre) || empty($apellido) || empty($correo) || empty($numero) || empty($clave) || empty($tipo_usuario) || empty($tipo_documento)) {
        $error = "Por favor, complete todos los campos";
    } else {
        // Procesar la solicitud y agregar el nuevo usuario a la base de datos
        $sql = "INSERT INTO `usuario`( `idtipodoc`, `idtipousuario`, `identificacion`, `name`, `apellido`,`clave`, `numero`, `correo`) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
         $stmt = $conn->prepare($sql);
$stmt->bind_param("iiisssss", $tipo_documento, $tipo_usuario, $identificacion, $nombre, $apellido, $clave, $numero, $correo);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    $mensaje = "Usuario agregado con éxito";
    header('Location: /proyections/vista/1.php');
} else {
    $error = "Error al agregar usuario: " . $conn->error;
}
    }
}

// Cerrar conexión
$conn->close();
?>

<!-- Mostrar mensaje de error o éxito -->
<?php if (isset($error)) { ?>
    <p style="color: red;"><?php echo $error; ?></p>
<?php } elseif (isset($mensaje)) { ?>
    <p style="color: green;"><?php echo $mensaje; ?></p>
<?php } ?>
