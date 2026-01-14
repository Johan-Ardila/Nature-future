<?php 
 
  error_reporting(0);

  session_start();   
   
  // Variables de sesión
$nombre = $_SESSION['name'];

// Conexión con la base de datos
$enlace = mysqli_connect("localhost", "root", "", "Nature-future");
if (!$enlace) {
    die("Connection failed: " . mysqli_connect_error());
}

$query = "SELECT  apellido, correo FROM usuario WHERE name = ?";
$stmt = $enlace->prepare($query);
$stmt->bind_param("s", $nombre);
$stmt->execute();
$resultado = $stmt->get_result();
$row = $resultado->fetch_assoc();
 
$correo = $row['correo']; 
$apellido = $row['apellido'];
$fullName = "$nombre $apellido";
  
  $tipo = $_SESSION['tipo'];
  $nombre = $_SESSION['name'];
  $_SESSION['idtipousuario'] = $_SESSION['tipo'];  
   
   include("db.php");
  
  $servidor  = "localhost";
  $usuario = "root";
  $clave = "";
  $basededatos = "Nature-future";
  
  $enlace = mysqli_connect($servidor, $usuario, $clave, $basededatos);

  ?> 

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Nature Future</title>
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
        <link href="assets/css/styles.css" rel="stylesheet" /> 
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" /> 
                <link rel="preconnect" href="https://fonts.googleapis.com">
    </head>
    <body id="page-top">
   
        <nav class="navbar navbar-expand-lg navbar-light fixed-top" id="mainNav">
            <div class="container px-4 px-lg-5"> 
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
                <a class="tilt-neon-italic " class="navbar-brand"  href="/proyections/vista/Nature-future.php"><img src="assets\The Nature Future.png" alt="" height="85px" width="100px"> </a> 
                <button class="navbar-toggler navbar-toggler-right" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
                <i class="fa-solid fa-bars"></i>
                </button>   
                <div class="collapse navbar-collapse" id="navbarResponsive">
                    <ul class="navbar-nav ms-auto">
                        <li class="bellota-text-regular" class="nav-item"><a class="nav-link" href="#about">¿Quiénes somos?</a></li>   
                        <li class="bellota-text-regular"class="nav-item"><a class="nav-link" href="#plantas">Plantas</a></li> 
                        <li class="bellota-text-regular"class="nav-item"><a class="nav-link" href="#Services">Servicios</a></li> 
                        <li class="bellota-text-regular"class="nav-item"><a class="nav-link" href="#contact">Contáctanos</a></li>    
                        <li class="bellota-text-regular"class="nav-item"><a class="nav-link" href="#consejos">Consejos</a></li>    

                        <?php 
                        
if(empty($_SESSION['name']) && empty ($_SESSION['apellido']) && empty ($_SESSION['correo']) ){  
  echo "<li class='bellota-text-regular'class='nav-item'><a class='nav-link' href='/proyections/vista/Iniciar sesion.php'>Iniciar sesión</a></li>";
} else {  
    ?> 
    <label class="popup">
  <input type="checkbox" />
  <div tabindex="0" class="burger"> 
  <i style="color:#fff;" class="fa-regular fa-user"></i>
  </div>
  <nav class="popup-window"> 
    <center><h4><b><?php echo $fullName; ?></b></h4></center>
    <center><p><?php echo $correo; ?></p></center>
    <ul>
      <li> 
      <?php   
      // Verificar si el usuario es administrador
      if ($_SESSION['idtipousuario'] == 1) {
        // Mostrar la opción de ir al dashboard
        echo '<button>
                <svg width="14" height="14">
                  <i style="color: #102511;margin-left:-32px;" class="fa-solid fa-layer-group"></i>
                </svg>   
                     <a href="home.php" style="color: black;">Dashboard</a>
              </button>';
      } else {
      } 
      ?>
        </button>
      </li>
      <li>  
            <?php 
               if ($_SESSION['idtipousuario'] == 2) { ?>
              <button>
                <svg width="14" height="14"> 
                  <i style="color: #102511;margin-left:-32px;" class="fa-solid fa-user"></i>
                </svg>   
                     <a href="8.php" style="color: black;">Perfil</a>
              </button> 
              <?php }?>
        <button>
        <svg width="14" height="14">
          <i style="color: #102511;margin-left:-32px;" class="fa-solid fa-right-to-bracket"></i>
          </svg>
          <a href="/proyections/controlador/Cerrar-sesion.php">Cerrar sesión</a>
        </button>
      </li>
    </ul>
  </nav>
</label> 
 <?php 
 } 
 ?>

                    </ul>
                </div>
            </div>
        </nav> 
        
        <header style="background-image: linear-gradient(to bottom, rgba(0, 0, 0, 0.3) 0%, rgba(0, 0, 0, 0.7) 75%, #000 100%), url('./assets/img/Masthead.png') !important;" class="masthead">
            <div class="container px-4 px-lg-5 d-flex h-100 align-items-center justify-content-center">
                <div class="d-flex justify-content-center">
                    <div class="text-center">
                        <h1 class="tilt-neon-italic ">Nature Future</h1>
                       <center><h2 class="bellota-text-light-italic">Bienvenido a nuestro proyecto.</h2></center> 
                    </div>
                </div>
            </div>
        </header>  
        
        <div id="carousel" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active" data-bs-interval="3000">
              <img src="assets/img/carrusel/2.png" class="d-block w-100 img-fluid" alt="slide1" >
            </div>
            
            <div class="carousel-item" data-bs-interval="3000">
             <a href="Iniciar sesion.php"> <img src="assets/img/carrusel/3.png" class="d-block w-100 img-fluid " alt="slide2" style="max-width: 2000px;"></a>
            </div>
      
      
            <div class="carousel-item" data-bs-interval="3000">
              <img src="assets/img/carrusel/4.png" class="d-block w-100 img-fluid" alt="slide3" ">
            </div>
      
            <div class="carousel-item" data-bs-interval="3000">
              <img src="assets/img/carrusel/5.png" class="d-block w-100 img-fluid" alt="slide4" ">
            </div> 

            <div class="carousel-item" data-bs-interval="3000">
              <img src="assets/img/carrusel/1.png" class="d-block w-100 img-fluid" alt="slide3" ">
            </div>
      
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#carousel"  data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#carousel"  data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
          </button>
        </div>  

        <a class="goupbutton" href="#"><span class="material-symbols-outlined"><p>arrow_upward</p></span></a> 
        
        <section style="background-image: url('assets/img/bg.png');" class="plants about-section text-center" id="about">
            <div class="container px-4 px-lg-5">
                <div class="row gx-0 mb-5 mb-lg-0 justify-content-center">
                    <div class="col-lg-6"></div>
                    <div class="col-lg-6">
                        <div class="bg-black text-center h-100 project">
                            <div class="d-flex h-100">
                                <div class="project-text w-100 my-auto text-center text-lg-left">
                                    <h1  class="tilt-neon-regular">¿Quiénes somos?</h1>
                                    <h3  class="bellota-text-light-italic">Nature Future es una plataforma web innovadora diseñada por amantes de la naturaleza para fomentar la conexión con el mundo vegetal. Con su enfoque en la educación, la comunidad y el cuidado de las plantas, Nature Future ofrece una experiencia integral para todos los entusiastas de la jardinería, desde principiantes hasta expertos.</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> 
                <br>
        </section>  
        <div style="background-image: linear-gradient(rgba(0, 0, 0, 0.377), rgba(0, 0, 0, 0.952)), url('./assets/img/Dashboard/gg-5.jpg') !important;" class="recent-orders" id="consejos">
   <center><h2>Consejos</h2></center>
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
  </table><br><br>
</div>

<div style="background-image: url('./assets/img/Lista-plantas.png') !important; height:550px" id="plantas" class="row gx-0 align-items-center">
    <div class="col-xl-4 col-lg-5 order-lg-1">
        <div class="featured-text text-center text-lg-start text-padding">
            <h1 class="tilt-neon-regular ">Lista de algunas de nuestras plantas</h1>
            <p class="tilt-neon-regular ">Aquí verás una lista sobre algunas plantas interesantes y sus características</p><br><br> 
            <form class="search-bar" action="<?php echo $_SERVER['PHP_SELF']; ?>#plant-list" method="get">
            <input type="search" name="search-term" class="search-input" placeholder="Buscar...">
            <button type="submit" class="search-button">Buscar</button>
            </form>  
            <?php 
             if (!empty($_GET['search-term'])) {
             ?> 
             <div class="hover-button">
                 <a href='/proyections/vista/Nature-future.php#plantas'><i class="fa-solid fa-x" style="font-size: 25px;"></i></a> 
              </div>
             <?php
             }
            ?>
        </div>
    </div>
</div>
<section class="grid-container" class="plants" id="plant-list" style="max-height: 689px; overflow-y: auto;overflow-x: hidden;">  
        <br> 
        <div class="grid-container">
        <?php 

           if (isset($_GET['search-term'])) {
           $searchTerm = mysqli_real_escape_string($enlace, $_GET['search-term']);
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
                           <div class="card" class="grid-item1">  
          <br>
            <svg viewBox="0 0 70 70"><img class="card-imgs" class="img-fluid" src="assets/img/plantas/<?php echo $row['foto'];?>" alt="..."  widtd="200";
                height="200"; /></svg>
            <div style="max-height: 650px; overflow-y: auto;" class="card__content"> 
              <p class="tilt-neon-italic " class="card__title"><?php echo $row['nombre'];?> (<?php echo $row['nombrecientifico'];?>)[<?php echo $row['descripciontipoclima'];?>]{<?php echo $row['descripciontipoplanta'];?>}
              </p><p class="bellota-text-regular" class="card__description mb-4"><?php echo $row['descripcion'];?></p><br>
              <p class="bellota-text-regular"><?php echo $row['metodosiembra'];?></p> 
              <!-- Formulario con el boton de agregar planta a favoritos  -->
              <?php
              $query_favoritos = "SELECT * FROM plantasfav WHERE idplanta = '$row[idplantas]' AND idusuario = '".$_SESSION['idusuario']."'";
              $resultado_favoritos = mysqli_query($enlace, $query_favoritos);
              $num_rows_favoritos = mysqli_num_rows($resultado_favoritos);
              ?> 
              <form action="/proyections/controlador/agregar-favoritos.php" method="post">
                  <input type="hidden" name="idplanta" value="<?php echo $row['idplantas']; ?>">
                  <input type="hidden" name="username" value="<?php echo $_SESSION['name']; ?>">
                  <input type="hidden" name="dashboard" value="true">
                  <button class="btn btn-dark" type="submit">Agregar a favoritos</button>
                </form>
            </div> 
          </div>
             <?php
                        }
                    } else {
                        ?>
                               <center><img src="assets/img/Error 404-2.png" alt="No hay datos" width="900px" height="500px" style="border-radius: 20px;"></center>
                        <?php
                    }
                ?> 
        </div>
      
</section>

        <br><br><section  class="projects-section bg-light" id="Services"> 
          <center><h2 class="tilt-neon-normal">Servicios</h2></center><br>
            <div class="container px-4 px-lg-5">
                <div class="row gx-0 mb-5 mb-lg-0 justify-content-center">
                    <div class="col-lg-6"><img style="border-radius: 20px;" width="100%" height="400px" src="assets/img/demo-image-01.jpg" alt="..." /></div>
                    <div class="col-lg-6">
                        <div class="bg-black text-center h-100 project">
                            <div class="d-flex h-100">
                                <div class="project-text w-100 my-auto text-center text-lg-left">
                                    <h3 class="tilt-neon-normal">Base de datos exhaustiva de plantas: </h3>
                                    <h5 class="bellota-text-normal-italic">Nature Future cuenta con una extensa base de datos que abarca una amplia variedad de especies de plantas, desde flores ornamentales hasta cultivos agrícolas. Cada entrada en la base de datos está cuidadosamente elaborada y contiene información detallada sobre la planta en cuestión, incluyendo su nombre científico, características físicas, hábitat natural y requerimientos de cuidado.</h5><br>  
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row gx-0 justify-content-center">
                    <div class="col-lg-6"><img style="border-radius: 20px;" width="100%" height="400px" src="assets/img/demo-image-02.jpg" alt="..." /></div>
                    <div class="col-lg-6 order-lg-first">
                        <div class="bg-black text-center h-100 project">
                            <div class="d-flex h-100">
                                <div class="project-text w-100 my-auto text-center text-lg-right">
                                  <h3 class="tilt-neon-normal">Riesgos asociados:</h3> 
                                  <h5 class="bellota-text-normal-italic">La aplicación no solo proporciona datos sobre las características y beneficios de las plantas, sino que también informa sobre los posibles riesgos asociados con su cultivo o uso. Esto incluye información sobre plantas venenosas, alérgenos comunes y posibles impactos ambientales</h5>.<br>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> <br> 
            <br>
                <div class="container px-4 px-lg-5">
                    <div class="row gx-0 mb-5 mb-lg-0 justify-content-center">
                        <div class="col-lg-6"><img style="border-radius: 20px;" width="100%" height="400px" src="assets/img/plantas-noruegas_2560x1600_xtrafondos.com.jpg" alt="..." /></div>
                        <div class="col-lg-6">
                            <div class="bg-black text-center h-100 project">
                                <div class="d-flex h-100">
                                    <div class="project-text w-100 my-auto text-center text-lg-left">
                                      <h3 class="tilt-neon-normal">Información sobre cuidado y mantenimiento:</h3> 
                                      <h5 class="bellota-text-normal-italic">Para aquellos interesados en cultivar plantas en su jardín o en entornos agrícolas, Nature Future ofrece valiosos consejos sobre el cuidado y mantenimiento adecuados. Esto incluye información sobre el riego, la exposición a la luz solar, la poda y la prevención de plagas y enfermedades</h5><br>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>   
                </div> 
              </div> 

              <section style="background-image: url('assets/img/Objetivo-img.png');" class="plants about-section text-center" id="about">
            <div class="container px-4 px-lg-5">
                <div class="row gx-0 mb-5 mb-lg-0 justify-content-center">
                    <div class="col-lg-6"></div>
                    <div class="col-lg-6">
                        <div class="bg-black text-center h-100 project">
                            <div class="d-flex h-100">
                                <div class="project-text w-100 my-auto text-center text-lg-left"><br><br>
                                    <h1  class="tilt-neon-regular">Objetivos</h1>
                                    <h4  class="bellota-text-light-italic">
                                    El objetivo principal de Nature Future es proporcionar una guía completa y detallada sobre las plantas, que incluya no solo sus características y propiedades, sino también su forma de cuidado y mantenimiento.<br><br>
                                    Entre los objetivos específicos de Nature Future se encuentran:<br><br>
                                   • Presentar las características morfológicas y botánicas de las plantas, como su tipo de hoja, flor, fruto, raíz, etc.<br><br> 
                                   • Describir las condiciones ambientales ideales para el crecimiento y desarrollo de cada planta, como la temperatura, humedad, luz, etc.<br><br>  
                                   • Crear un recurso educativo y accesible para aquellos interesados en el mundo de las plantas, desde principiantes hasta expertos.<br><br> 
                                    </h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> 
                <br>
        </section>  

        <section style="background-image: linear-gradient(rgba(0, 0, 0, 0.377), rgba(0, 0, 0, 0.952)), url('./assets/img/gg-4.jpeg') !important;" class="team-section">
        <center><h1  class="tilt-neon-regular">Equipo</h1></center><br><br>
        <center><h2 class="bellota-text-light-italic">Te presentamos a nuestro equipo de desarrollo de software, encargados de esta bella página web.</h2></center><br><br>
        <div class="team-container">
            <div class="team-row">
                <div class="team-card">
                    <div class="team-card-body">
                    <h3 class="bellota-text-light-italic">Johan Ardila</h3>
                        <img class="team-member-image" src="assets/img/team/johan.jpeg" alt="Johan Ardila">
                        <h4 class="bellota-text-light-italic">Desarrollador de Frontend y Backend</h4>
                        <p class="bellota-text-light-italic">Johan, miembro clave de Nature Future, ha desarrollado nuestra página web.<br> Backend: sistema CRUD robusto y conexiones con la base de datos.<br> Frontend: diseño moderno y estético, mejorando la experiencia del usuario.<br></p>
                    </div>
                </div>
                <div class="team-card">
                    <div class="team-card-body">
                    <h4 class="bellota-text-light-italic">Andres Hidalgo</h4>
                        <img class="team-member-image" src="assets/img/team/Yalgo.jpeg" alt="Andres Hidalgo">
                        <h4 class="bellota-text-light-italic">Coordinador de Documentación</h4>
                        <p class="bellota-text-light-italic">Hidalgo, pilar en la administración y papeleo de documentos.<br> Fundamental en documentación y desarrollo de áreas clave.<br> Aporta ideas innovadoras, impulsando el crecimiento del proyecto.<br></p>
                    </div>
                </div>
                <div class="team-card">
                    <div class="team-card-body">
                    <h3 class="bellota-text-light-italic">Brandon Pino</h3>
                        <img class="team-member-image" src="assets/img/team/bandoom.jpeg" alt="Brandon Pino">
                        <h4 class="bellota-text-light-italic">Ingeniero de Mantenimiento</h4>
                        <p class="bellota-text-light-italic">Brandon, nuestro Ingeniero de Mantenimiento de sistemas.<br> Se encarga del mantenimiento y funcionamiento de nuestra base de datos e inicio de sesión.<br> Garantiza la estabilidad y eficiencia de nuestros sistemas.<br></p>
                    </div>
                </div>
            </div>
        </div> 

        <style>
        .team-section {
            padding: 40px 0;  
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
        .team-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .team-row {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
        }
        .team-card {
            background-color: rgba(255, 255, 255, 0.068);
            backdrop-filter: blur(5px);
            border: 1px solid white;
            border-radius: 10px;
            padding: 20px;
            width: calc(33.333% - 20px);
            min-width: 250px;
            box-sizing: border-box; 
            transition: transform 0.3s ease-in-out;
        } 

        .team-card:hover {
            transform: scale(1.05);  
            box-shadow: 0 8px 16px rgba(76, 88, 76, 0.2); 
            }

        .team-card-body {
            text-align: center;
        }
        .team-member-image {
            width: 100%;
            max-width: 200px;
            border-radius: 5%;
            margin-bottom: 15px;
        }
        .team-member-role {
            color: #ff00ff;
            margin-bottom: 10px;
        } 

        @media (max-width: 768px) {
            .team-card {
                width: calc(50% - 20px);
            }
        }

        @media (max-width: 480px) {
            .team-card {
                width: 90%;
            }
        } 

 .search-bar {
    display: flex;
    justify-content: center;
    margin: 30px 0;
  }
  
  .search-bar  {
    display: flex;
    background: none;
    width: 100%;
    max-width: 717px; 
    border: none; 
    box-shadow: none;
  }
  
  .search-input {
    flex-grow: 1;
    padding: 12px 20px;
    border: 2px solid #ddd;
    border-radius: 25px 0 0 25px;
    font-size: 16px;
    outline: none;
    transition: border-color 0.3s ease;
  }
  
  .search-input:focus {
    border-color: #4CAF50;
  }
  
  .search-button {
    background-color: #4CAF50;
    color: white;
    padding: 12px 25px;
    border: none;
    border-radius: 0 25px 25px 0;
    cursor: pointer;
    font-size: 16px;
    transition: background-color 0.3s ease;
  }
  
  .search-button:hover {
    background-color: #45a049;
  } 


  /* scrollbar de la seccion de plantas */ 

#plant-list::-webkit-scrollbar {
  width: 7px; 
  height: 10px; 
  background-color: #f0f0f0; 
}

#plant-list::-webkit-scrollbar-thumb {
  background-color: #1e3e2a; 
  border-radius: 30px; 
}

#plant-list::-webkit-scrollbar-track {
  background-color: #7a9352; 
}
#plant-list::-webkit-scrollbar {
  width: 7px; 
  height: 10px; 
  background-color: #f0f0f0; 
} 
 
.hover-button {
  width: 50px;
  height: 50px;
  background-color: #ef0000;
  border-radius: 20%;
  text-align: center;
  color: white;
  font-size: 25px;
  transition: all .4s;
  display: flex;
  justify-content: center;
  align-items: center;
}

.hover-button:hover {
  background-color: #ff7a00; 
}

    </style>

    </section> 
      
        <section style="background-image: linear-gradient(rgba(0, 0, 0, 0.377), rgba(0, 0, 0)), url('./assets/img/bg-form.jpg') !important;" class="signup-section" id="signup">
        <div id="contact" class="contact">
      <div class="container" data-aos="fade-up">
        <div class="section-title">
         <center><h1 class="tilt-neon-regular ">Contactanos</h1></center> 
       <b><h3 class="bellota-text-light-italic ">Si tienes alguna duda o alguna sujerencia que podamos tomar contactanos estaremos contentos de saber tu opinion</h3></b> 
        </div>
        <div class="row">

          <div class="col-lg-5 d-flex align-items-stretch">
            <div class="info">
              <div class="address">
                <i class="bi bi-geo-alt"><span class="material-symbols-outlined">home</span></i>
                <h4 class="bellota-text-light-italic " >Location:</h4>
                <p class="bellota-text-light-italic " >Barrio Perez No 5-07</p>
              </div>


              <iframe class="maps" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d247.8408867743597!2d-75.5621859154863!3d6.335163004872135!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8e442fa610936157%3A0xd8d8814a495f6751!2sPerez%2C%20Bello%2C%20Antioquia!5e0!3m2!1ses-419!2sco!4v1692740696177!5m2!1ses-419!2sco" width="382" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>

          </div>

          <div class="col-lg-7 mt-5 mt-lg-0 d-flex align-items-stretch">
          <form class="php-email-form" action="https://formspree.io/f/xoqgpydy" method="POST">
            
              <div class="row">
                <div class="form-group col-md-6">
                  <label class="bellota-text-light-italic "  for="name">Your Name</label>
                  <input  type="text" name="name" class="form-control" id="name" required>
                </div>
                <div class="form-group col-md-6">
                  <label class="bellota-text-light-italic " for="name">Your Email</label>
                  <input type="email" class="form-control" name="email" id="email" required>
                </div>
              </div>
              <div class="form-group">
                <label  class="bellota-text-light-italic " for="name">Subject</label>
                <input type="text" class="form-control" name="subject" id="subject" required>
              </div>
              <div class="form-group">
                <label class="bellota-text-light-italic " for="name">Message</label>
                <textarea class="form-control" name="message" rows="10" required></textarea>
              </div>
              <div class="bellota-text-regular" class="text-center"><button type="submit">Send Message</button></div>
            </form>
          </div>
        </div>
      </div>
          </div>
        </section>
        <footer>
        <div class="container">
            <div class="footer-info">
                <div class="info-box">
                    <i class="fas fa-map-marker-alt"></i>
                    <h4 class="bellota-text-light-italic">Direccion</h4>
                    <p class="bellota-text-light-italic">190.032.3.6</p>
                </div>

                <div class="info-box">
                    <i class="fas fa-envelope"></i>
                    <h4 class="bellota-text-light-italic">Email</h4>
                    <p class="bellota-text-light-italic">everwarecompany11@gmail.com</p>
                </div>

                <div class="info-box">
                    <i class="fas fa-phone"></i>
                    <h4 class="bellota-text-light-italic">Telefono</h4>
                    <p class="bellota-text-light-italic">(+57) 3053852768</p>
                </div>
            </div>

            <div class="social-icons">
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-whatsapp"></i></a>
            </div>
</div><br><br> 
<p class="bellota-text-light-italic">&copy; Copyright Nature future</p>
</footer>

      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
      <script src="assets/js/scripts.js"></script>
      <script src="https://cdn.startbootstrap.com/sb-forms-latest.js"></script>
  </body>
</html>