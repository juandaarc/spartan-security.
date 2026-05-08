<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>consulta db</title>
          <style type="text/css">
     body {
    background-color:#2991ad;
    margin: 0;
    padding: 0;
     }
     table {
       border: solid 2px #7e7c7c;
       border-collapse: collapse;
                    
     }
    
     th, h1 {
       background-color: #edf797;
     }

     td,
     th {
       border: solid 1px #7e7c7c;

       padding: 2px;
       text-align: center;
     }


   </style> 
</head>
<body>

<h2>Buscar curso</h2>
<form method="POST">
    <div class="input-container">
                   <input type="text" name="docente" placeholder="docente" id="user" required >
                 
               </div>
               <div class="input-container">
                   <input type="text" name="curso" placeholder="curso" id="user" required >
                 
               </div>
               <div class="input-container">
               <input type= "submit" register= "registro">
               </div>
   
</form>

<?php
$user = "root";
$pass = "";
$host = "localhost";
$connection = mysqli_connect($host, $user, $pass);

if (!$connection) {
    echo "No se ha podido conectar con el servidor: " . mysqli_error($connection);
    exit;
}

$datab = "spartan";
$db = mysqli_select_db($connection, $datab);

if (!$db) {
    echo "No se ha podido encontrar la Tabla";
    exit;
}

if (isset($_POST["documento"])) {
    $documento = mysqli_real_escape_string($connection, $_POST["curso"]); // Sanitizar entrada
    $consulta = "SELECT * FROM informacion WHERE curso='$curso'";
    
    $result = mysqli_query($connection, $consulta);
    if (!$result) {
        echo "No se ha podido realizar la consulta: " . mysqli_error($connection);
    } else {
        if mysqli_num_rows($result) {
            $colum = mysqli_fetch_array($result);
            echo "<div class='resultado'>";
            echo "<h3>Grupo Asignado:</h3>";
            echo "<p><strong>ID:</strong> " . $colum['id'] . "</p>";
            echo "<p><strong>Nombre:</strong> " . $colum['nombre'] . "</p>";
            echo "<p><strong>Documento:</strong> " . $colum['documento'] . "</p>";
            echo "<p><strong>Curso:</strong> " . $colum['curso'] . "</p>";
            echo "<p><strong>Jornada:</strong> " . $colum['jornada'] . "</p>";
            echo "<p><strong>Hora:</strong> " . $colum['hora'] . "</p>";
            echo "</div>";
        } else {
            echo "<p>No se encontro ningun grupo asignado para el documento ingresado.</p>";
        }
    }
}

mysqli_close($connection);
echo '<a href="index.html"> Volver Atras</a>';
?>
</body>
</html>
