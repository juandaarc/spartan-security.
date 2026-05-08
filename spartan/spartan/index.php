<?php

$error = isset($_GET['error']) ? 'Información incorrecta, por favor verifica tus datos.' : '';
?> 
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Registro Estudiantes</title>
  
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <style>
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', sans-serif;
            height: 180vh; 
            background: url('inde.png') no-repeat center center fixed;
            background-size: cover; 
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: auto; 
            flex-direction: column; 
            padding: 20px; 
        }

       
        .form-container {
            background-color: rgba(255, 255, 255, 0.9); 
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2); 
            width: 100%;
            max-width: 500px; 
            position: relative;
            text-align: center;
            overflow: hidden;
        }

        h2 {
            font-size: 2rem;
            text-align: center;
            margin-bottom: 20px;
            color: #333;
            font-family: 'Poppins', sans-serif;
        }

        label {
            font-size: 1rem;
            color: #444;
            margin-bottom: 10px;
            font-family: 'Poppins', sans-serif;
            display: block;
        }

        .input-group {
            position: relative;
            margin-bottom: 20px;
        }

        
        header {
            width: 100%;
            background-color: rgba(2, 2, 8, 0.7); 
            padding: 10px 20px; 
            box-shadow: 0 4px 10px rgba(15, 15, 26, 0.5); 
            position: absolute;
            top: 0;
            left: 0;
            z-index: 1;
            text-align: center;
        }

        header h1 {
            color: white; 
            font-family: 'Poppins', sans-serif;
            font-size: 2rem; 
            margin: 0; 
        }

      
        nav {
            display: flex;
            justify-content: center; 
            margin-top: 10px;
        }

        nav a {
            color: #fff;
            font-size: 1.2rem; 
            margin: 0 10px; 
            text-decoration: none;
            font-family: 'Poppins', sans-serif;
            padding: 8px 15px;
            border-radius: 3px;
            transition: background-color 0.3s ease;
        }

        nav a:hover {
            background-color: rgba(255, 255, 255, 0.2); 
        }

      
        input[type="text"], input[type="number"], input[type="time"], select, button {
            width: 100%;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 10px;
            border: 1px solid #ddd;
            font-size: 1rem;
            font-family: 'Roboto', sans-serif;
            transition: all 0.3s ease;
        }

        input[type="text"]:focus, input[type="number"]:focus, input[type="time"]:focus, select:focus {
            border-color: #4e6dff; 
            outline: none;
            box-shadow: 0 0 8px rgba(78, 109, 255, 0.3); 
        }

        
        button {
            background-color: #4e6dff;
            color: white;
            border: none;
            cursor: pointer;
            font-weight: bold;
            font-family: 'Poppins', sans-serif;
            border-radius: 10px;
            padding: 15px;
            transition: background-color 0.3s, transform 0.2s ease;
        }

        button:hover {
            background-color: #3a5fd3;
            transform: scale(1.05);
        }

        button:active {
            transform: scale(1);
        }

        
        .secondary-btn {
            background-color: #f8f9fa;
            color: #4e6dff;
            border: 1px solid #4e6dff;
            font-weight: bold;
            padding: 15px;
            border-radius: 10px;
            width: 100%;
            transition: background-color 0.3s, transform 0.2s ease;
        }

        .secondary-btn:hover {
            background-color: #4e6dff;
            color: white;
            transform: scale(1.05);
        }

        .secondary-btn:active {
            transform: scale(1);
        }

        a {
            display: block;
            text-align: center;
            margin-top: 20px;
            text-decoration: none;
            color: #4e6dff;
            font-size: 1rem;
            font-family: 'Poppins', sans-serif;
        }

        a:hover {
            text-decoration: underline;
        }

       
        .image-container {
            margin-top: 30px;
            text-align: center;
        }

        .image-container img {
            max-width: 100%;
            height: auto;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

    </style>
</head>
<body>

    
    <header>
        <h1>Bienvenidos a Spartan Security</h1>
        <nav>
            <a href="informacion.html">Quiénes somos</a>
            <a href="index.php">Registro de Estudiantes</a>
            <a href="login.html">Página de Docentes</a>
            <a href="info emp.html">Nuestros Servicios</a>
        </nav>
    </header>

   
    <div class="form-container">
        <h2>Registro de Estudiantes Spartan Security</h2>
        <form action="registro.php" method="POST" autocomplete="off">
    
            
            <div class="input-group">
                <input type="text" id="nombre" name="nombre" placeholder="Ingresa tu nombre" required>
            </div>

           
            <div class="input-group">
                <input type="number" name="documento" placeholder="Ingrese tu documento" required>
            </div>

             <div class="input-group">
                <input type="number" name="curso" placeholder="Ingrese el número del curso" required maxlength="4" min="0" max="9999">
            </div>
            

            
            <div class="input-group">
                <select name="jornada" required>
                    <option value="">Seleccione la jornada</option>
                    <option value="mañana">mañana</option>
                    <option value="tarde">tarde</option>
                    <option value="unica">única</option>
                </select>
            </div>

            
            <div class="input-group">
                <input type="time" id="hora" name="hora" required>
            </div>

            <button type="submit">Registrar</button>
            <button type="button" class="secondary-btn" onclick="window.location.href='login.html'">Ir a página de docentes</button>
        </form>
    </div>

</body>
</html>
