<?php 
  

 
  error_reporting(0);

  session_start();   
   
  
  // if(!isset($_SESSION['id'])) {  
  //   header("location: index.php");
  // } 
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
        <link href="assets/css/style.css" rel="stylesheet" />   
        <script src="https://kit.fontawesome.com/205de0e472.js" crossorigin="anonymous"></script> 
                <link href="https://fonts.googleapis.com/css2?family=Bellota+Text:ital,wght@0,300;0,400;0,700;1,300;1,400;1,700&family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap" rel="stylesheet"> 
                <link rel="preconnect" href="https://fonts.googleapis.com">
    </head>
    <body><br><br> 
    <a href="./Nature-future.php"><button class="boton-elegante"><i class="fa-solid fa-x"></i></button></a>
    <form action="../Controlador/agregar-usuario-2.php" method="post">
  <h2>Crear nuevo usuario</h2>
  <div class="form-row">
    <div class="form-group">
      <label for="identificacion">Identificación:</label>
      <input type="number" id="identificacion" name="identificacion" required>
    </div>
    <div class="form-group">
      <label for="tipo_documento">Tipo documento:</label>
      <select name="tipo_documento" id="tipo_documento" required>
        <option value="">Seleccione una opción</option>
        <option value="1">Cédula de ciudadanía</option>
        <option value="2">Tarjeta de identidad</option>
      </select>
    </div>
  </div>
  <div class="form-row">
    <div class="form-group">
      <label for="nombre">Nombre:</label>
      <input type="text" id="nombre" name="nombre" required>
    </div>
    <div class="form-group">
      <label for="apellido">Apellido:</label>
      <input type="text" id="apellido" name="apellido" required>
    </div>
  </div>
  <div class="form-row">
    <div class="form-group">
      <label for="correo">Correo electrónico:</label>
      <input type="email" id="correo" name="correo" required>
    </div>
    <div class="form-group">
      <label for="numero">Número:</label>
      <input type="text" id="numero" name="numero" required>
    </div>
  </div>
  <div class="form-group">
  <label for="clave">Clave:</label><br>
  <input type="password" name="clave" id="password" required>
  <input type="checkbox" id="show-password" onclick="showPassword()">
  <label for="show-password">Mostrar contraseña</label>
</div><br><br>
  <input type="hidden" name="tipo_usuario" value="2">
  <input type="submit" name="agregar-usuario" value="Crear usuario"> 
  <div class="register-link"> 
                <p>¿ya tienes una cuenta? <a href="Iniciar sesion.php">Iniciar sesión</a></p>
            </div>
</form>

<style> 

body {
  background-image:  linear-gradient(rgba(0, 0, 0, 0.345) , rgba(0, 0, 0, 0.934)), url('assets/img/sign-up-plants.jpg');
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  background-attachment: fixed;
}

   form { 
    font-family:  "Bellota Text", sans-serif;  
    max-height: 600px;
    max-width: 600px;
    margin: 40px auto;
    padding: 20px;
    background-color: rgba(255, 255, 255, 0.5);
    backdrop-filter: blur(5px);
    border: 1px solid white;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    border-radius: 10px; 
  } 

  form .register-link{ 
font-size: 14.5px; 
text-align: center; 
margin-top: 20px;  
margin: 20px 0 15px; 
} 

.register-link{ 
    color: #fff; 
    text-decoration: none; 
    font-weight: 600; 
} 

.register-link p a:hover{ 
    text-decoration: underline;
}
  
  form h2 {
    color: black;
    text-align: center;
  }
  
  .form-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 15px;
  }
  
  .form-group {
    flex: 0 0 48%;
  }
  
  label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
    color: #333;
  }
  
  input[type="text"], input[type="email"], input[type="password"], input[type="number"], select {
    width: 100%;
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;
  }
  
  input[type="submit"] {
    width: 100%;
    padding: 10px;
    border: none;
    border-radius: 4px;
    background-color: #4CAF50;
    color: white;
    cursor: pointer;
    font-size: 16px;
  }
  
  input[type="submit"]:hover {
    background-color: #45a049;
  }
  
  @media (max-width: 600px) {
    .form-row {
      flex-direction: column;
    } 

    form {
      width: 95%;
      padding: 15px;  
      max-height: 850px;
  }  

  .form-group {
      flex: 0 0 100%;
      margin-bottom: 15px;
    }

  input[type="text"], input[type="email"], input[type="password"], input[type="number"], select {
    width: 90%;
  }

}
</style>
<footer>
        <div class="container">
            <div class="footer-info">
                <div class="info-box">
                    <i class="fas fa-map-marker-alt"></i>
                    <h4>ADDRESS</h4>
                    <p>190.032.3.6</p>
                </div>

                <div class="info-box">
                    <i class="fas fa-envelope"></i>
                    <h4>EMAIL</h4>
                    <p>everwarecompany11@gmail.com</p>
                </div>

                <div class="info-box">
                    <i class="fas fa-phone"></i>
                    <h4>TELEFONO</h4>
                    <p>(+57) 3053852768</p>
                </div>
            </div>

            <div class="social-icons">
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-whatsapp"></i></a>
            </div>
</div><br><br> 
<p>&copy; Copyright Nature future</p>
</footer>
<script src="assets/js/scripts.js"></script>
  </body>
</html>
