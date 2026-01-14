<?php
require_once 'db.php';

$id = $_GET['id'];
$query = "SELECT * FROM usuario WHERE idusuario = $id";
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
<form class="form3" name="Nature-future" action="/proyections/controlador/update-usuario.php" method="post"> 
    <h1>Editar Usuario</h1>  
    <div class="input-box">  
        <input type="text" name="name" id="name" value="<?php echo $usuario['name'];?>" required>  
    </div> 
    <div class="input-box">  
        <input type="text" name="apellido" id="apellido" value="<?php echo $usuario['apellido'];?>" required>  
    </div> 
    <div class="input-box">  
        <input type="text" name="identificacion" id="identificacion" value="<?php echo $usuario['identificacion'];?>" required>  
    </div> 
    <div class="input-box">  
    <select name="idtipodoc" id="idtipodoc" class="select-style">
        <?php
        $query_tipodoc = "SELECT * FROM tipodocumento";
        $resultado_tipodoc = mysqli_query($conexion, $query_tipodoc);
        while ($tipodoc = mysqli_fetch_assoc($resultado_tipodoc)) {
            if ($tipodoc['idtipodoc'] == $usuario['idtipodoc']) {
                echo "<option value='" . $tipodoc['idtipodoc'] . "' selected>" . $tipodoc['descripciontipodoc'] . "</option>";
            } else {
                echo "<option value='" . $tipodoc['idtipodoc'] . "'>" . $tipodoc['descripciontipodoc'] . "</option>";
            }
        }
        ?>
    </select>
</div><br>

<div class="input-box">  
    <select name="idtipousuario" id="idtipousuario" class="select-style">
        <?php
        $query_tipousuario = "SELECT * FROM tipousuario";
        $resultado_tipousuario = mysqli_query($conexion, $query_tipousuario);
        while ($tipousuario = mysqli_fetch_assoc($resultado_tipousuario)) {
            if ($tipousuario['idtipousuario'] == $usuario['idtipousuario']) {
                echo "<option value='" . $tipousuario['idtipousuario'] . "' selected>" . $tipousuario['descripciontipousuario'] . "</option>";
            } else {
                echo "<option value='" . $tipousuario['idtipousuario'] . "'>" . $tipousuario['descripciontipousuario'] . "</option>";
            }
        }
        ?>
    </select>
</div><br>
    <div class="input-box">  
        <input type="text" name="clave" id="clave" value="<?php echo $usuario['clave'];?>" required>  
    </div> 
    <div class="input-box">  
        <input type="text" name="numero" id="numero" value="<?php echo $usuario['numero'];?>" required>  
    </div> 
    <div class="input-box">  
        <input type="email" name="correo" id="correo" value="<?php echo $usuario['correo'];?>" required>  
    </div> 
    <button type="submit" name="update-usuario" value="enviar" class="btn"><h2>Actualizar</h2></button> 
    <input type="hidden" name="id" value="<?php echo $id;?>">
</form> 
<style> 
 .select-style {
  width: 100%;
  padding: 10px;
  border: none;
  border-radius: 5px;
  background-color: light-dark(#d3d3d3, #070707);
  font-size: 16px;
  cursor: pointer;
}

.select-style option {
  padding: 10px;
  border: none;
  border-radius: 5px;
  background-color: light-dark(#d3d3d3, #070707);
  font-size: 16px;
  cursor: pointer;
}

.select-style option:hover {
  background-color: light-dark(#ccc, #333);
}
</style>
</body>
</html>