<?php
$servidor= "localhost";
$usuario= "root";
$clave="";
$BaseDeDatos="Spartan";

$enlace= mysqli_connect ($servidor,$usuario,$clave,$BaseDeDatos);

?>

<!DOCTYPE html>
<html>
   <head>
    <neta charset="utf-8">
        <title>formulario</title>
</head>
<body>

 <form action="#" name="Spartan" method= "post">
 <input type= "text" name= "nombre" placeholder="nombre">
    <input type= "text" name= "contraseña" placeholder="contraseña">
    <input type= "text" name= "curso" placeholder="curso">
    
    <input type= "text" name= "jornada" placeholder="jornada">
    <input type= "text" name= "hora" placeholder="hora">

    <input type= "submit" name= "registro">
    <input type= "reset" >

</form>
</body>


<center> <h3>  REGISTRO ESTUDIANTES  </h3> </center>
 

<php?

if (isset($_POST ['registro'])){
    $nombre= $_POST ['nombre'];
    $contraseña= $_POST ['contraseña'];
    $curso= $_POST ['curso'];
    $jornada= $_POST ['jornada'];
    $hora= $_POST ['hora'];
22
    $insertarDatos= "INSERT INTO datos VALVES('$nombre','$contraseña','$curso','$jornada','$hora','')"

    $ejecutarInsertar= mysql_query($enlace,$insertarDatos,);

   


<?php



?>