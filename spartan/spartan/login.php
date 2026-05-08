<?php
session_start(); 

$host = 'localhost'; 
$user = 'root'; 
$pass = ''; 
$dbname = 'spartan';


$conn = mysqli_connect($host, $user, $pass, $dbname);
if (!$conn) {
    die("Conexión fallida: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    if (isset($_POST['docente']) && isset($_POST['pin'])) {
        $docente = mysqli_real_escape_string($conn, $_POST['docente']);
        $pin = mysqli_real_escape_string($conn, $_POST['pin']);

       
        $query = "SELECT * FROM docente WHERE docente = ? AND pin = ?";
        $stmt = mysqli_prepare($conn, $query);

        if ($stmt === false) {
            die('Error en la preparación de la consulta: ' . mysqli_error($conn));
        }

      
        mysqli_stmt_bind_param($stmt, "ss", $docente, $pin);

        
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        
        if (mysqli_num_rows($result) > 0) {
            $_SESSION['docente'] = $docente; 
            header("Location: tabla.php"); 
            exit(); 
        } else {
           
            header("Location: index.html"); 
            exit();
        }

       
        mysqli_stmt_close($stmt);
    } else {
       
        echo "Datos no recibidos correctamente.";
    }
}


mysqli_close($conn); 
?>
