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

  <div class="container mt-5">
    <?php if (isset($mensaje)): ?>
        <div class="alert alert-<?php echo $tipo_mensaje; ?> alert-dismissible fade show" role="alert">
            <?php echo $mensaje; ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

      <div class="container"> 
          
      <?php include 'sidebar.php'; ?>
             
          <!-- Main Content -->
          <main>
           <!-- New Users Section -->
  <div class="new-users">
      <h1>Plantas favoritas</h1>
      <div class="table-list">
    <div class="Table-cont" style="max-height: 650px; overflow-y: auto;">
        <table class="dark-mode" style="width: 100%;">
        <thead>
        <tr>
            <th>ID Planta Fav</th> 
            <th>Tipo planta</th>
            <th>Planta</th>
            <th>Nombre Científico</th>
            <th>Descripción</th> 
            <th>Tipo Clima</th>
            <th>Foto</th>
            <th>Método de siembra</th>
            <!-- <th>Usuario</th> -->
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>
    <?php
  // Obtener el ID del usuario actualmente conectado
  $username = $_SESSION['name'];
  $stmt = $enlace->prepare("SELECT idusuario FROM usuario WHERE name = ?");
  $stmt->bind_param("s", $username);
  $stmt->execute();
  $stmt->store_result();
  $stmt->bind_result($idusuario);
  $stmt->fetch();

  // Modificar la consulta SQL para incluir la condición del ID del usuario
  $query = "SELECT pf.idplantasfav, p.nombre, p.nombrecientifico, p.descripcion, p.foto, p.metodosiembra , tp.descripciontipoclima, tppl.descripciontipoplanta, u.name, u.apellido, u.correo
             FROM plantasfav pf
             INNER JOIN planta p ON pf.idplanta = p.idplantas
             INNER JOIN tipoclima tp ON p.idtipoclima = tp.idtipoclima
             INNER JOIN tiposplanta tppl ON p.idtipoplanta = tppl.idtipoplanta
             INNER JOIN usuario u ON pf.idusuario = u.idusuario
             WHERE pf.idusuario = ?"; // Agregar la condición del ID del usuario
  $stmt = $enlace->prepare($query);
  $stmt->bind_param("i", $idusuario);
  $stmt->execute();
  $resultado = $stmt->get_result();
  $num_rows = $resultado->num_rows;

  if ($num_rows > 0) {
    while ($row = $resultado->fetch_assoc()) {
      // Mostrar las plantas favoritas del usuario
      ?>
      <tr>
        <td><?php echo $row['idplantasfav']; ?></td> 
        <td><?php echo $row['descripciontipoplanta']; ?></td>
        <td><?php echo $row['nombre']; ?></td>
        <td><?php echo $row['nombrecientifico']; ?></td>
        <td><?php echo wordwrap($row['descripcion'], 30, "<br />\n"); ?></td> 
        <td><?php echo $row['descripciontipoclima'];?></td>
        <td><img src="assets/img/plantas/<?php echo $row['foto'];?>" style="width: 150px; height: 150px;"></td> 
        <td><?php echo wordwrap($row['metodosiembra'], 250, "<br />\n"); ?></td>
        <!-- <td><?php echo $row['name'] . ' ' . $row['apellido']; ?></td> -->
        <td> 
        <center><div style="width: 50px; heigth: 50px;" class="options-btn"><center><a href="/proyections/Controlador/borrar-favorito.php?id=<?php echo $row['idplantasfav'];?>" title="Eliminar"><i style="color: red; " class="fa-solid fa-trash"></i></a></center></div></center>
        </td>
      </tr>
      <?php
    }
  } else {
    ?>
    <tr>
        <td colspan="12" style="text-align: center; vertical-align: middle; height: 100%; width: 100%; padding: 0; border: none;">
        <a  href="/proyections/vista/Nature-future.php#plantas"><img src="assets/img/No-plantas.png" alt="No hay datos" style="width: 100%; height: 100%; object-fit: cover;"></a>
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
                          <small class="text-muted"><?php echo $correo; $idusuario ?></small>
 
                      </div>
                      <div class="profile-photo">
                          <img src="../vista/assets/img/Dashboard/profile-1.png">
                      </div>
                  </div>
  
              </div>
              <!-- End of Nav -->
              <?php
                if ($_SESSION['tipo'] == 1) { 
                        ?>
              <div class="user-profile">
              <div class="wrapper">
    <form class="form2" name="Agregar_plantasfav" action="/proyections/controlador/agregar-favoritos.php" method="post">
    <h2>Agregar planta favorita</h2>
    <div class="input-box">
      <label for="idplanta">ID de la planta:</label>
      <input type="number" id="idplanta" name="idplanta" placeholder="ID de la planta" required>
    </div>
    <input type="hidden" name="username" value="<?php echo $_SESSION['name']; ?>">
    <button class="submit" type="submit" name="save_task" value="enviar" class="btn">Agregar</button> 
              <input type="hidden" name="dashboard" value="true">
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
    height: 38px;
    margin-bottom: 15px;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
  }

  input[type="submit"] , .submit {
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

  <?php 
       }
     ?>
   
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
      <script src="dashboard/index.js"></script>
  </body>
  </html>