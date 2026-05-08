<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buscar Curso</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    
    <style>
       
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', sans-serif;
            height: 100vh;
            background: url('inde.png') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            color: #333;
        }

       
        .form-container {
            background-color: rgba(255, 255, 255, 0.9);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 900px;
            text-align: center;
        }

        h2 {
            font-size: 2.2rem;
            color: #333;
            font-family: 'Poppins', sans-serif;
            margin-bottom: 30px;
        }

       
        .thank-you-message {
            background-color: #4e6dff;
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            font-size: 1.2rem;
            font-weight: bold;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

      
        table {
            width: 100%;
            margin-top: 30px;
            border-collapse: collapse;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
        }

        th, td {
            padding: 12px;
            text-align: center;
            border: 1px solid #ddd;
            font-size: 1rem;
        }

        th {
            background-color: #4e6dff;
            color: white;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #e1e1e1;
        }

       
        .button {
            background-color: #4e6dff;
            color: white;
            padding: 15px 30px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: bold;
            font-family: 'Poppins', sans-serif;
            margin-top: 30px;
            display: inline-block;
            transition: background-color 0.3s;
        }

        .button:hover {
            background-color: #3a5fd3;
        }

        .button:active {
            background-color: #2e4caa;
        }

        .error-message {
            color: red;
            font-weight: bold;
            margin-bottom: 20px;
        }

    </style>
</head>
<body>

<div class="form-container">
    <h2>Tabla registro de estudiantes </h2>

    <?php
       
        $user = "root";
        $pass = "";
        $host = "localhost";
        $connection = mysqli_connect($host, $user, $pass);

       
        $nombre = $_POST["nombre"];
        $documento = $_POST["documento"];
        $Curso = $_POST["curso"];
        $jornada = $_POST["jornada"];
        $Hora = $_POST["hora"];

        if(!$connection) {
            echo "No se ha podido conectar con el servidor" . mysqli_error($connection);
        }

       
        $datab = "spartan";
        $db = mysqli_select_db($connection, $datab);

        if (!$db) {
            echo "No se ha podido seleccionar la base de datos";
        }

       
        $instruccion_SQL = "INSERT INTO informacion (nombre, documento, curso, jornada, hora)
                            VALUES ('$nombre', '$documento', '$Curso', '$jornada', '$Hora')";
        $resultado = mysqli_query($connection, $instruccion_SQL);

        
        $consulta = "SELECT * FROM informacion ORDER BY id DESC LIMIT 1";
        $result = mysqli_query($connection, $consulta);

        if(!$result) {
            echo "No se ha podido realizar la consulta";
        }

      
        if ($colum = mysqli_fetch_array($result)) {
            $usuarioNombre = $colum['nombre']; 
            echo "<div class='thank-you-message'>";
            echo "¡Gracias, $usuarioNombre! Tu registro ha sido exitoso.";
            echo "</div>";

           
            mysqli_data_seek($result, 0); 

          
            echo "<table>";
            echo "<tr>";
            echo "<th>ID</th>";
            echo "<th>Nombre</th>";
            echo "<th>Documento</th>";
            echo "<th>Curso</th>";
            echo "<th>Jornada</th>";
            echo "<th>Hora</th>";
            echo "</tr>";

           
            if ($colum = mysqli_fetch_array($result)) {
                echo "<tr>";
                echo "<td>" . $colum['id'] . "</td>";
                echo "<td>" . $colum['nombre'] . "</td>";
                echo "<td>" . $colum['documento'] . "</td>";
                echo "<td>" . $colum['curso'] . "</td>";
                echo "<td>" . $colum['jornada'] . "</td>";
                echo "<td>" . $colum['hora'] . "</td>";
                echo "</tr>";
            }

            echo "</table>";
        }


        mysqli_close($connection);
    ?>


    <a href="index.php" class="button">Volver al formulario</a>
</div>

</body>
</html>
