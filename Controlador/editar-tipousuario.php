<?php
require_once 'db.php';

$id = $_GET['id'];
$query = "SELECT * FROM tipousuario WHERE idtipousuario = $id";
$resultado = mysqli_query($conexion, $query);
$usuario = mysqli_fetch_assoc($resultado);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title> 
    <link href="/proyections/vista/assets/The Nature Future.png" rel="icon">  
    <link rel="stylesheet" href="/proyections/vista/dashboard/styles-dashboard.css">
</head>
<body class="edit-background">
<form class="form3" name="Nature-future" action="/proyections/controlador/update-tipousuario.php" method="post"> 
    <h1>Editar Tipo usuario</h1>  
    <div class="input-box">  
        <input type="text" name="descripciontipousuario" id="descripciontipousuario" value="<?php echo $usuario['descripciontipousuario'];?>" required>  
    </div> 
    <button type="submit" name="update-tipousuario" value="enviar" class="btn"><h2>Actualizar</h2></button> 
    <input type="hidden" name="id" value="<?php echo $id;?>">
</form>
</body>
</html>