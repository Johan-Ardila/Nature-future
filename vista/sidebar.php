<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title> 
    <link href="../vista/assets/The Nature Future.png" rel="icon"> 
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <script src="https://kit.fontawesome.com/205de0e472.js" crossorigin="anonymous"></script> 
    <link rel="stylesheet" href="dashboard/styles-dashboard.css">
</head>
<body>
     <!-- sidebar section --> 
     <aside> 
             <div class="sidebar"> 
              <a href="/proyections/vista/Nature-future.php"><div class="toggle"> 
                <div class="logo"> 
                     <img src="../vista/assets/The Nature Future.png">
                </div> 
               <h2 style="color: light-dark(#0f0f0f #c1d3c1);">Nature-future</h2>
            </div></a>
             <br><br>
                  
             <?php
                if ($_SESSION['tipo'] == 1) { 
                        ?>

                <a href="home.php#"> 
                    <span class="material-symbols-outlined">
                        dashboard
                        </span> 
                        <h3>Inicio</h3> 
                        
                </a>     

                <a href="1.php"> 
                <span class="material-symbols-outlined">
                          patient_list
                          </span>
                        <h3>Persona</h3> 
                        
                </a> 
                <a href="2.php"> 
                    <span class="material-symbols-outlined">
                        receipt_long
                        </span> 
                        <h3>Planta</h3> 
                        
                </a> 
                <a href="3.php"> 
                <span class="material-symbols-outlined">
                        backup_table
                        </span>
                        <h3>Tipos de plantas</h3> 
                        
                </a> 
                <a href="4.php"> 
                <span class="material-symbols-outlined">
                        thunderstorm
                        </span>
                        <h3>clima</h3> 
                </a> 
                <a href="5.php"> 
                    <span class="material-symbols-outlined">
                        inventory
                        </span>
                        <h3>Cuidados</h3> 
                        
                </a> 
                <a href="6.php"> 
                <span class="material-symbols-outlined"> 
                    table_chart 
                </span>
                        <h3>Tipo de identificación</h3> 
                        
                </a>  

                <a href="7.php"> 
                <span class="material-symbols-outlined">
                      fingerprint
                     </span>
                        <h3>Tipo de usuario</h3> 
                  
                </a>  
                <?php 
                } 
                ?>
 
                <a href="8.php"> 
                <span class="material-symbols-outlined">
                        psychiatry
                        </span>
                        <h3>Plantas favoritas</h3> 
                        
                </a>   

                <a href="/proyections/vista/Nature-future.php" >  
                   <span class="material-symbols-outlined">
                        home
                       </span>
                        <h3>Salir</h3> 
                        
                </a>   
                <br><br>
   
                <a href="/proyections/Controlador/Cerrar-sesion.php" >  
                    <span class="material-symbols-outlined">
                        logout
                        </span>
                        <h3>Cerrar sesión</h3> 
                        
                </a>   

                <?php
                if ($_SESSION['tipo'] == 1) { 
                        ?>

                <a href="/proyections/Controlador/Cerrar-sesion-2.php"> 
                    <span class="material-symbols-outlined">
                        add
                        </span>
                        <h3>Nuevo login</h3> 
                        
                </a>    

                  <?php 
                  }
                 ?>
                <br>
               
                        
                </a>
             </div>

        </aside> 
           <!-- fin de la sidebar --> 
</body>
</html>