<?php
session_start();
include("db.php");
 
if (!isset($_SESSION['name'])) {
  header("location:Nature-future.php");
  exit;
}
// Variables de sesión
$nombre = $_SESSION['name'];

// Conexión con la base de datos
$enlace = mysqli_connect("localhost", "root", "", "Nature-future");
if (!$enlace) {
    die("Connection failed: " . mysqli_connect_error());
}

// Función para recuperar  correo, apellido y fullName
$query = "SELECT  apellido, correo FROM usuario WHERE name = ?";
$stmt = $enlace->prepare($query);
$stmt->bind_param("s", $nombre);
$stmt->execute();
$resultado = $stmt->get_result();
$row = $resultado->fetch_assoc();
 
$correo = $row['correo']; 
$apellido = $row['apellido'];
$fullName = "$nombre $apellido";



?> 
    
   <!DOCTYPE html>
  <html lang="en">
  <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Nature-future</title> 
      <link href="../vista/assets/The Nature Future.png" rel="icon"> 
      <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
      <script src="https://kit.fontawesome.com/205de0e472.js" crossorigin="anonymous"></script>
      <link rel="stylesheet" href="dashboard/styles-dashboard.css">
  </head>
  <body class="dark-mode-variables">
      <div class="container"> 
         
      <?php include 'sidebar.php'; ?>
             
          <!-- Main Content -->
          <main>
           <!-- New Users Section -->
  <div class="new-users">
      <h1>Plantas</h1> 
      <div class="table-list">  
  <form class="search-bar " action="<?php echo $_SERVER['PHP_SELF']; ?>" method="get">
    <input type="search" name="search-term" class="search-input" placeholder="Buscar...">
    <button type="submit" class="search-button">Buscar</button>
  </form>
          <div class="Table-cont" style="max-height: 770px; overflow-y: auto;">
<table class="dark-mode" style="width: 100%;">
  <thead>
    <tr>
      <th>Cód. Planta</th>
      <th>Tipo planta</th>
      <th>Nombre</th>
      <th>Nombre Científico</th>
      <th>Descripción</th>
      <th>Tipo de clima</th>
      <th>Foto</th>
      <th>Método de siembra</th>
      <th>Acciónes</th>
    </tr>
  </thead>
  <tbody>
    <?php
    if (isset($_GET['search-term'])) {
      $searchTerm = $_GET['search-term'];
      $query = "SELECT planta.idplantas, tiposplanta.descripciontipoplanta, planta.nombre, planta.nombrecientifico, planta.descripcion, tipoclima.descripciontipoclima, planta.foto, planta.metodosiembra 
                FROM planta 
                INNER JOIN tiposplanta ON planta.idtipoplanta = tiposplanta.idtipoplanta 
                INNER JOIN tipoclima ON planta.idtipoclima = tipoclima.idtipoclima 
                WHERE planta.nombre LIKE '%$searchTerm%' OR planta.nombrecientifico LIKE '%$searchTerm%' OR planta.descripcion LIKE '%$searchTerm%' OR tiposplanta.descripciontipoplanta LIKE '%$searchTerm%' OR tipoclima.descripciontipoclima LIKE '%$searchTerm%'";
    } else {
      $query = "SELECT planta.idplantas, tiposplanta.descripciontipoplanta, planta.nombre, planta.nombrecientifico, planta.descripcion, tipoclima.descripciontipoclima, planta.foto, planta.metodosiembra 
                FROM planta 
                INNER JOIN tiposplanta ON planta.idtipoplanta = tiposplanta.idtipoplanta 
                INNER JOIN tipoclima ON planta.idtipoclima = tipoclima.idtipoclima";
    }

    $resultado = mysqli_query($enlace, $query);
    $num_rows = mysqli_num_rows($resultado);

    if ($num_rows > 0) {
      while ($row = $resultado->fetch_assoc()) {
        ?>
        <tr>
          <td><?php echo $row['idplantas']; ?></td>
          <td><?php echo $row['descripciontipoplanta']; ?></td>
          <td><?php echo $row['nombre']; ?></td>
          <td><?php echo $row['nombrecientifico']; ?></td>
          <td><?php echo wordwrap($row['descripcion'], 30, "<br />\n"); ?></td>
          <td><?php echo $row['descripciontipoclima']; ?></td>
          <td><img src="assets/img/plantas/<?php echo $row['foto']; ?>" style="width: 150px; height: 150px;"></td>
          <td><?php echo wordwrap($row['metodosiembra'], 250, "<br />\n"); ?></td>
          <td>
            <center><div style="width: 50px; heigth: 50px;" class="options-btn"><center><a href="/proyections/controlador/editar-planta.php?id=<?php echo $row['idplantas']; ?>" title="Editar"><i style="color:#319c1b;" class="fa-solid fa-pen-to-square"></i></a></center></div></center><br>
            <center><div style="width: 50px; heigth: 50px;" class="options-btn"><center><a href="/proyections/controlador/borrar-planta.php?id=<?php echo $row['idplantas']; ?>" title="Eliminar"><i style="color: red; " class="fa-solid fa-trash"></i></a></center></div></center>
          </td>
        </tr>
        <?php
      }
    } else {
      ?>
      <tr>
        <td colspan="12" style="text-align: center; vertical-align: middle; height: 100%; width: 100%; padding: 0; border: none;">
          <img src="assets/img/Error 404.png" alt ="No hay datos" style="width: 100%; height: 100%; object-fit: cover;">
        </td>
      </tr>
      <?php
    }
    ?>
  </tbody>
</table>  
          </div>
      </div> 
  </div> 
          </main>
          <!-- End of Main Content -->
  
          <!-- Right Section -->
          <div class="right-section">
              <div class="nav">
                  <button id="menu-btn">
                  <span class="material-symbols-outlined">
                      menu
                  </span>
                  </button>
  
                  <div class="profile">
                      <div class="info">
                      <h1><?php echo $fullName; ?></h1>
                          <small class="text-muted"><?php echo $correo?></small>
 
                      </div>
                      <div class="profile-photo">
                          <img src="../vista/assets/img/Dashboard/profile-1.png">
                      </div>
                  </div>
  
              </div>
              <!-- End of Nav -->
  
              <div class="user-profile">
  <form action="../Controlador/agregar-planta.php" method="post" enctype="multipart/form-data">
    <h2>Agregar planta</h2>
    <label for="nombre">Nombre:</label>
    <input type="text" id="nombre" name="nombre" required>
    <br><br>
    <label for="nombrecientifico">Nombre científico:</label>
    <input type="text" id="nombrecientifico" name="nombrecientifico" required>
    <br><br>
    <label for="descripcion">Descripción:</label>
    <input type="text" id="descripcion" name="descripcion" required>
    <br><br>
    <?php
$tipo_planta_options = array(
    '1' => 'Arbusto',
    '2' => 'Árbol',
    '3' => 'Enredadera',
    '4' => 'Flor',
    '5' => 'Cactus',
    '6' => 'Hierbas',
    '7' => 'Plantas sin flores',
    '8' => 'Palmeras',
    '9' => 'Xerófitas',
    '10' => 'Hidrófitas',
    '11' => 'Halófilas',
    '12' => 'Anuales',
    '13' => 'Bienales',
    '14' => 'Perennes',
    '15' => 'Suculentas',
    '16' => 'Helechos',
    '17' => 'Higuerones',
    '18' => 'Hoja',
    '19' => 'Fruta',
    '20' => 'Raíz', 
    '21' => 'Árbol frutal', 
    '22' => 'planta tropical',
    '23' => 'Tuberculo', 
    '24' => 'Hongo', 
    '26' => 'Árbol caducifolio', 
    '27' => 'Árbol caducifolio',  
    '28' => 'Árbol caducifolio',  
    '29' => 'Árbol caducifolio',  

); 
  echo '<label for="metodosiembra">Tipo planta:</label>';
  echo '<select name="tipo_planta">'; 
  echo '<option value="">Seleccione una opción</option>';
      foreach ($tipo_planta_options as $id => $descripcion) { 
      echo '<option value="' . $id . '">' . $descripcion . '</option>';
      }
      echo '</select>';
    ?>
    </select>
    <br><br>
    <?php

$tipo_clima_options = array(
    '1' => 'Calido',
    '2' => 'Templado',
    '3' => 'Frio',
    '4' => 'Humedo',
    '5' => 'Secos',
    '6' => 'Tropical', 
    '8' => 'Desértico',
    '9' => 'Subtropical', 
    '10' => 'Cactus gigante'
);

 echo '<label for="metodosiembra">Tipo clima:</label>';
 echo '<select name="tipo_clima">'; 
 echo '<option value="">Seleccione una opción</option>';
foreach ($tipo_clima_options as $id => $descripcion) {
    echo '<option value="' . $id . '">' . $descripcion . '</option>';
}
echo '</select>';
?>
    <br><br>
    <label for="metodosiembra">Métodos de siembra:</label>
    <input type="text" id="metodosiembra" name="metodosiembra" required>
    <br><br>
    <label for="foto">Foto:</label>
    <input type="text" id="foto" name="foto" required>
    <br><br>
    <input type="submit" name="agregar-planta" value="Agregar planta">
  </form>
</div>

<style>
form {
    max-width: 300px;
    margin: 40px auto;
    padding: 20px;
    background-color: light-dark(#c1d3c1 , #0f0f0f);
    border: 1px solid light-dark(#c1d3c1 , #0f0f0f);
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    border-radius: 1%;
  } 

form h2{ 
    color:light-dark( #0f0f0f , #c1d3c1 );
  }

  label {
    display: block;
    margin-bottom: 10px;
    font-weight: bold;
    color: light-dark( #0f0f0f , #c1d3c1 );
  }

  input[type="text"], input[type="email"], input[type="password"], select {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 5px; 
    height: 38px;
  }

  select {
    height: auto; 
  }

  input[type="submit"] {
    width: 100%;
    height: 38px;
    margin-bottom: 20px;
    padding: 10px;
    border: none;
    border-radius: 5px;
    background-color: #4CAF50;
    color: #fff;
    cursor: pointer;
  }

  input[type="submit"]:hover {
    background-color: #3e8e41;
  }
</style>
  </div>
      </div>
 
      <script src="dashboard/index.js"></script>
  </body>
  </html>