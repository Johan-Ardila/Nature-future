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
      <h1>Tipos de plantas</h1>
      <div class="table-list"> 
      <form class="search-bar " action="<?php echo $_SERVER['PHP_SELF']; ?>" method="get">
          <input type="search" name="search-term" class="search-input" placeholder="Buscar...">
          <button type="submit" class="search-button">Buscar</button>
       </form>
          <div class="Table-cont" style="max-height: 650px; overflow-y: auto;">
              <table class="dark-mode " style="width: 100%;">
                  <thead>
                      <tr>
                          <th>ID Tipo Planta</th>
                          <th>Descripción</th>
                          <th>Acciones</th>
                      </tr>
                  </thead>   
   
                  <tbody> 
                <?php 
                     
                     if (isset($_GET['search-term'])) {
                        $searchTerm = $_GET['search-term'];
                        $query = "SELECT `idtipoplanta`, `descripciontipoplanta` FROM `tiposplanta`WHERE `descripciontipoplanta` LIKE '%$searchTerm%'";
                      } else {
                        $query = "SELECT * FROM tiposplanta";
                      }
                  
                      $resultado = mysqli_query($enlace, $query);
                      $num_rows = mysqli_num_rows($resultado);

                    if ($num_rows > 0) {
                        while ($row = $resultado->fetch_assoc()) {
                            ?>
                            <tr>
                            <td><?php echo $row['idtipoplanta'];?></td>
                            <td><?php echo $row['descripciontipoplanta'];?></td>
                                <td>
                                <center><div style="width: 50px; heigth: 50px;" class="options-btn"><center><a href="/proyections/controlador/editar-tipoplanta.php?id=<?php echo $row['idtipoplanta'];?>" title="Editar"><i style="color:#319c1b;" class="fa-solid fa-pen-to-square"></i></a></center></div></center><br> 
                                <center><div style="width: 50px; heigth: 50px;" class="options-btn"><center><a href="/proyections/controlador/borrar-tipoplanta.php?id=<?php echo $row['idtipoplanta'];?>" title="Eliminar"><i style="color: red; " class="fa-solid fa-trash"></i></a></center></div></center> 
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
    ?>
    <tr>
        <td colspan="12" style="text-align: center; vertical-align: middle; height: 100%; width: 100%; padding: 0; border: none;">
            <img src="assets/img/Error 404.png" alt="No hay datos" style="width: 100%; height: 100%; object-fit: cover;">
        </td>
    </tr>
    <?php
}
?>
    </tbody>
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
              <div>
  <form action="../Controlador/agregar-tipoplanta.php" method="post" enctype="multipart/form-data">
    <h2>Agregar Tipo de planta</h2>
    <br><br>
    <label for="descripcion">Descripción:</label>
    <input type="text" id="descripcion" name="descripcion" required>
    <br><br>
    <input type="submit" name="agregar-tipo" value="Agregar tipo">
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
    border: 1px solid #ccc;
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
 
      <script src="dashboard/index.js"></script>
  </body>
  </html>