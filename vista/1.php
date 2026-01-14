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
    <h1>Personas</h1>
    <div class="table-list"> 
      <form class="search-bar " action="<?php echo $_SERVER['PHP_SELF']; ?>" method="get">
      <input type="search" name="search-term" class="search-input" placeholder="Buscar...">
      <button type="submit" class="search-button">Buscar</button>
      </form>
        <div class="Table-cont" style="max-height: 1130px; overflow-y: auto;">
            <table class="dark-mode" style="width: 100%;">
                <thead>
                    <tr>
                        <th>Cód.</th>
                        <th>Tipo Doc.</th>
                        <th>Tipo usuario</th>
                        <th>Identificación</th>  
                        <th>Nombre</th>
                        <th>Apellidos</th> 
                        <th>Correo</th> 
                        <th>Contraseña</th>
                        <th>Celular</th> 
                        <th>Acciones</th>
                    </tr>
                </thead>   
                <tbody>
    <?php  

      if (isset($_GET['search-term'])) {
      $searchTerm = $_GET['search-term'];
      $query = "SELECT usuario.idusuario, tipodocumento.descripciontipodoc, tipousuario.descripciontipousuario, usuario.identificacion, usuario.name , usuario.apellido , usuario.fechas, usuario.clave, usuario.numero, usuario.correo  
                FROM usuario  
                INNER JOIN tipodocumento ON usuario.idtipodoc = tipodocumento.idtipodoc  
                INNER JOIN tipousuario ON usuario.idtipousuario = tipousuario.idtipousuario
                WHERE usuario.name LIKE '%$searchTerm%' OR usuario.apellido LIKE '%$searchTerm%' OR usuario.identificacion LIKE '%$searchTerm%' OR usuario.correo LIKE '%$searchTerm%' OR tipodocumento.descripciontipodoc LIKE '%$searchTerm%'";
    } else {
      $query = "SELECT usuario.idusuario, tipodocumento.descripciontipodoc, tipousuario.descripciontipousuario, usuario.identificacion, usuario.name , usuario.apellido , usuario.fechas, usuario.clave, usuario.numero, usuario.correo  
                FROM usuario  
                INNER JOIN tipodocumento ON usuario.idtipodoc = tipodocumento.idtipodoc  
                INNER JOIN tipousuario ON usuario.idtipousuario = tipousuario.idtipousuario";
    }

    $resultado = mysqli_query($enlace, $query);
    $num_rows = mysqli_num_rows($resultado);

    if ($resultado->num_rows > 0) {
        while ($row = $resultado->fetch_assoc()) {  
          ?>
          <tr>  
          <td><?php echo $row['idusuario'];?></td>
          <td><?php echo $row['descripciontipodoc'];?></td> 
          <td><?php echo $row['descripciontipousuario'];?></td> 
          <td><?php echo $row['identificacion'];?></td>   
          <td><?php echo $row['name'];?></td> 
          <td><?php echo $row['apellido'];?></td>
          <td><?php echo $row['correo'];?></td> 
          <td><?php echo $row['clave'];?></td> 
          <td><?php echo $row['numero'];?></td>    
              <td>
                <center><div style="width: 50px; heigth: 50px;" class="options-btn"><center><a href="/proyections/controlador/editar-usuario.php?id=<?php echo $row['idusuario'];?>" title="Editar"><i style="color:#319c1b;" class="fa-solid fa-pen-to-square"></i></a></center></div></center><br>
                <center><div style="width: 50px; heigth: 50px;" class="options-btn"><center><a href="/proyections/controlador/borrar-usuario.php?id=<?php echo $row['idusuario'];?>" title="Eliminar"><i style="color: red; " class="fa-solid fa-trash"></i></a></center></div></center>
              </td>
              </tr> 
              <?php
        }
    } else {
        ?>
        <table style="width: 100%; height: 100%; border-collapse: collapse;">
            <tr>
                <td colspan="12" style="text-align: center; vertical-align: middle; height: 100%; width: 100%; padding: 0; border: none;">
                    <img src="assets/img/Error 404.png" alt="No hay datos" style="width: 100%; height: 100%; object-fit: cover; display: block; margin: 0 auto;">
                </td>
            </tr>
        </table>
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
                        <small class="text-muted"><?php echo $correo; $idusuario ?></small>
 
                    </div>
                    <div class="profile-photo">
                        <img src="../vista/assets/img/Dashboard/profile-1.png">
                    </div>
                </div>

            </div>
            <!-- End of Nav -->

            <div class="user-profile">
            <form action="../Controlador/agregar-usuario.php" method="post">
  <h2>Crear nuevo usuario</h2>
  <label>Identificación:</label>
  <input type="number" id="identificacion" name="identificacion" required><br>
  <label>Nombre:</label>
  <input type="text" id="nombre" name="nombre" required><br>
  <label>Apellido:</label>
  <input type="text" id="apellido" name="apellido" required><br>
  <label>Correo electrónico:</label>
  <input type="email" id="correo" name="correo" required><br>
  <label>Número:</label>
  <input type="text" id="numero" name="numero" required><br>
  <label>Clave:</label>
  <input type="password" id="clave" name="clave" required><br>
  <?php
  $tipo_usuario_options = array(
    '1' => 'Administrador',
    '2' => 'Usuario estándar',
  );

  echo '<label for="tipousuario">Tipo usuario:</label>';
  echo '<select name="tipo_usuario">'; 
  echo '<option value="">Seleccione una opción</option>';
  foreach ($tipo_usuario_options as $id => $descripciontipousuario) {
    echo '<option value="' . $id . '">' . $descripciontipousuario . '</option>';
  }
  echo '</select>';
?>

<?php
  $tipo_documento_options = array(
    '1' => 'Cédula de ciudadanía',
    '2' => 'Tarjeta de identidad',
  );

  echo '<label for="tipodocumento">Tipo documento:</label>';
  echo '<select name="tipo_documento">'; 
  echo '<option value="">Seleccione una opción</option>';
  foreach ($tipo_documento_options as $id => $descripciontipodoc) {
    echo '<option value="' . $id . '">' . $descripciontipodoc . '</option>';
  }
  echo '</select>';
?>
<br>
  <input type="submit" name="agregar-usuario" value="Crear usuario">
</form>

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
    height: 38px;
    margin-bottom: 15px;
    padding: 10px;
    border: 1px solid light-dark( #0f0f0f , #c1d3c1 );
    border-radius: 5px;
  }

  input[type="submit"] {
    width: 100%;
    height: 35px;
    margin-bottom: 15px;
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
 
<div class="reminders">
                <div class="header">
                    <h2>Recordatorios</h2>
                    <span class="material-symbols-outlined">
                        notifications_off
                          </span>
                </div>

                <div class="notification">
                    <div class="icon">
                    <span class="material-symbols-outlined">
                            volume_up
                           </span>
                    </div>
                    <div class="content">
                        <div class="info">
                            <h3>Poner al sol</h3>
                            <small class="text_muted">
                                08:00 AM - 12:00 PM
                            </small>
                        </div>
                        <span class="material-symbols-outlined">
                             more_vert
                             </span>
                    </div>
                </div>

                <div class="notification deactive">
                    <div class="icon">
                    <span class="material-symbols-outlined">
                                edit
                                  </span>
                    </div>
                    <div class="content">
                        <div class="info">
                            <h3>Regar planta</h3>
                            <small class="text_muted">
                                08:00 AM - 12:00 PM
                            </small>
                        </div>
                        <span class="material-symbols-outlined">
                              more_vert
                             </span>
                    </div>
                </div>

                <div class="notification add-reminder">
                    <div>
                    <span class="material-symbols-outlined">
                             add
                          </span>
                        <h2>Agregar recordatorio</h2>
                    </div>
                </div>

            </div>

        </div>

    </div>
    <script src="dashboard/orders.js"></script>
    <script src="dashboard/index.js"></script>
</body>
</html>