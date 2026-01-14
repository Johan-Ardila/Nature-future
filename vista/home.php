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
            <h1>Análisis</h1>
            <!-- Analyses -->
            <div class="analyse">
                <div class="sales">
                    <div class="status">
                        <div class="info">
                            <h3>Cantidad de Miembros</h3>
                            <h1>22</h1>
                        </div>
                        <div class="progresss">
                            <svg>
                                <circle cx="38" cy="38" r="36"></circle>
                            </svg>
                            <div class="percentage">
                                <p>+81%</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="visits">
                    <div class="status">
                        <div class="info">
                            <h3>Cantidad de Plantas</h3>
                            <h1>44</h1>
                        </div>
                        <div class="progresss">
                            <svg>
                                <circle cx="38" cy="38" r="36"></circle>
                            </svg> 
                            <div class="percentage">
                                <p>+44%</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="searches">
                    <div class="status">
                        <div class="info">
                            <h3>Plantas Favoritas</h3>
                            <h1>0</h1>
                        </div>
                        <div class="progresss">
                            <svg>
                                <circle cx="38" cy="38" r="36"></circle>
                            </svg>
                            <div class="percentage">
                                <p>+21%</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End of Analyses -->

            <!-- New Users Section -->
            <div class="new-users">
                <h2>Nuevos miembros</h2>
                <div class="user-list">
                    <div class="user">
                        <img src="../vista/assets/img/Dashboard/profile-2.jpeg">
                        <h2>Bra</h2>
                    </div>
                    <div class="user">
                        <img src="../vista/assets/img/Dashboard/profile-3.jpg">
                        <h2>Jax</h2>
                    </div>
                    <div class="user">
                        <img src="../vista/assets/img/Dashboard/profile-4.jpeg">
                        <h2>H-37</h2>
                    </div>
                    <div class="user">
                       <a href="/proyections/Controlador/Cerrar-sesion-2.php"><img src="../vista/assets/img/Dashboard/plus.png"></a> 
                        <h2>Mas?</h2>
                        <p>Agregar usuario</p>
                    </div>
                </div>
            </div>
            <!-- End of New Users Section -->

            <!-- Recent Orders Table -->
            <div class="recent-orders">
                <h2>consejos</h2>
                <table class="consejos">
                  <tbody> 
                <?php
                    $query = "SELECT * FROM cuidados";
                    $resultado = mysqli_query($enlace, $query);
                    $num_rows = mysqli_num_rows($resultado);

                    if ($num_rows > 0) {
                        while ($row = $resultado->fetch_assoc()) {
                            ?>
                            <tr>
                            <td><?php echo $row['descripcion'];?></td>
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
                </table><br><br>
            </div>
            <!-- End of Recent Orders -->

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
                <div class="logo">
                    <img src="../vista/assets/The Nature Future.png">
                    <h2>Nature-future</h2>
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
    <script src="dashboard/orders.js"></script>
    <script src="dashboard/index.js"></script>
</body>
</html>