<?php

include("conexion.php")

 if(isset($_POST['register'])){
    if(isset($_POST['name']) <= 1 && 
    if(strlen ($_POST['password'])<= 1 &&
    if(strlen ($_POST['tel'])<= 1 &&
    if(strlen ($_POST['name'])<= 1 &&
    if(strlen ($_POST['time'])<= 1 &&
    if(strlen ($_POST['id'])<= 1 &&


        

    
        $nombre = trim($_POST['name']);
        $contraseña = trim($_POST['password']);
        $curso = trim($_POST['tel']);
        $jornada = trim($_POST['name']);
        $hora = trim("time");
        $insertarDatos= "INSERT INTO datos (name,password,tel,name,time,submit)VALVES('$nombre','$contraseña','$curso','$jornada','$hora','$registro')"

    $ejecutarInsertar= mysql_query($enlace,$insertarDatos,);
    if ($ejecutarInsertar) {
    
            ?>
                <h3 class="ok"> Tu registro se a completado</h3>
            <?php
        } else {

            ?>
            <h3 class="bad"> Ocurrio un error </h3>
            <?php
        

     } else {
        ?>
     
     <h3 class="bad"> llena todos los campos </h3>
        <?php
     }
    
}



?>