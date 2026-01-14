<?php

session_start();


session_destroy();


header('Location: /proyections/vista/Iniciar sesion.php');
exit;
?>