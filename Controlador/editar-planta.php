<?php
require_once 'db.php'; 

$id = $_GET['id'];
$query = "SELECT * FROM planta WHERE idplantas = $id";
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
<form class="form3" name="Nature-future" action="/proyections/controlador/update-planta.php" method="post"> 
    <h1>Editar Planta</h1>  
    <div class="input-box">  
        <input type="text" name="nombre" id="nombre" value="<?php echo $usuario['nombre'];?>" required>  
    </div> 
    <div class="input-box">  
        <input type="text" name="nombrecientifico" id="nombrecientifico" value="<?php echo $usuario['nombrecientifico'];?>" required>  
    </div> 
    <div class="input-box">  
        <textarea class="textarea-style" name="descripcion" id="descripcion"><?php echo $usuario['descripcion'];?></textarea>  
    </div> 
    <div class="input-box">  
        <input type="text" name="foto" id="foto" value="<?php echo $usuario['foto'];?>" required>  
    </div> 
    <div class="input-box">  
        <textarea  class="textarea-style" name="metodosiembra" id="metodosiembra"><?php echo $usuario['metodosiembra'];?></textarea>  
    </div><br> 
    <div class="input-box">  
    <select name="idtipoplanta" id="idtipoplanta" class="select-style">
        <?php
        $query_tipoplanta = "SELECT * FROM tiposplanta";
        $resultado_tipoplanta = mysqli_query($conexion, $query_tipoplanta);
        while ($tipoplanta = mysqli_fetch_assoc($resultado_tipoplanta)) {
            if ($tipoplanta['idtipoplanta'] == $usuario['idtipoplanta']) {
                echo "<option value='" . $tipoplanta['idtipoplanta'] . "' selected>" . $tipoplanta['descripciontipoplanta'] . "</option>";
            } else {
                echo "<option value='" . $tipoplanta['idtipoplanta'] . "'>" . $tipoplanta['descripciontipoplanta'] . "</option>";
            }
        }
        ?>
    </select>
</div><br>

<div class="input-box">  
    <select name="idtipoclima" id="idtipoclima" class="select-style">
        <?php
        $query_tipoclima = "SELECT * FROM tipoclima";
        $resultado_tipoclima = mysqli_query($conexion, $query_tipoclima);
        while ($tipoclima = mysqli_fetch_assoc($resultado_tipoclima)) {
            if ($tipoclima['idtipoclima'] == $usuario['idtipoclima']) {
                echo "<option value='" . $tipoclima['idtipoclima'] . "' selected>" . $tipoclima['descripciontipoclima'] . "</option>";
            } else {
                echo "<option value='" . $tipoclima['idtipoclima'] . "'>" . $tipoclima['descripciontipoclima'] . "</option>";
            }
        }
        ?>
    </select>
    </div><br>
    <button type="submit" name="update-planta" value="enviar" class="btn"><h2>Actualizar</h2></button> 
    <input type="hidden" name="idplantas" value="<?php echo $id;?>">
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

.textarea-style {
  width: 100%;
  padding: 10px;
  border: none;
  border-radius: 5px;
  background-color: light-dark(#d3d3d3, #070707);
  font-size: 16px;
  resize: vertical;
  box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

.textarea-style:focus {
  outline: none;
  box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
}

@media (max-width: 768px) {
  .textarea-style {
    font-size: 14px;
  }
}

@media (max-width: 480px) {
  .textarea-style {
    font-size: 12px;
  }
}
</style>
</body>
</html>