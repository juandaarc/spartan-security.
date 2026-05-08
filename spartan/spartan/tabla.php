<?php
session_start();


if (!isset($_SESSION['docente'])) {
    header("Location: login.html");
    exit();
}

$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'spartan';

$conn = mysqli_connect($host, $user, $pass, $dbname);
if (!$conn) {
    die("Conexión fallida: " . mysqli_connect_error());
}

$curso = '';  
$jornada = '';  


function deleteAllRecords($conn) {
    $query = "DELETE FROM informacion"; 
    if (mysqli_query($conn, $query)) {
        return true;
    } else {
        return false;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabla Registro</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
      
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Roboto', sans-serif;
            height: 130vh; 
            background: url('segu.png') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: auto;
            flex-direction: column;
            padding: 20px;
        }
        .container {
            width: 100%;
            max-width: 1200px;
            padding: 40px;
            background-color: #fff;
            border-radius: 15px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        h2 {
            font-size: 2.5rem;
            text-align: center;
            color: #333;
            margin-bottom: 30px;
            font-family: 'Poppins', sans-serif;
        }
        .form-container {
            margin-bottom: 30px;
            text-align: center;
        }
        input[type="text"], select {
            width: 40%;
            padding: 12px;
            margin-top: 20px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 1rem;
        }
        button {
            width: 100%;
            padding: 12px;
            margin-top: 15px;
            border-radius: 8px;
            background-color: #4e6dff;
            color: white;
            font-weight: bold;
            border: none;
            cursor: pointer;
            font-size: 1rem;
            transition: background-color 0.3s;
        }
        button:hover {
            background-color: #3a5fd3;
        }
        table {
            width: 100%;
            margin-top: 30px;
            border-collapse: collapse;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }
        th, td {
            padding: 12px;
            text-align: center;
            font-size: 1rem;
            border: 1px solid #ddd;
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
            background-color: #f1f1f1;
        }
        .action-btn {
            display: inline-block;
            padding: 12px 25px;
            background-color: #4e6dff;
            color: white;
            border-radius: 5px;
            font-weight: bold;
            text-decoration: none;
            text-align: center;
            transition: background-color 0.3s;
            font-size: 1rem;
            width: 100%;
            box-sizing: border-box;
        }
        .action-btn:hover {
            background-color: #3a5fd3;
        }
        .logout-btn {
            background-color: #f44336;
            padding: 12px 25px;
            width: 100%;
            box-sizing: border-box;
            transition: background-color 0.3s;
            border-radius: 8px;
            font-size: 1.1rem;
            text-align: center;
        }
        .logout-btn:hover {
            background-color: #e53935;
        }
        .buttons-container {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            width: 100%;
            margin-top: 30px;
        }
        .bottom-buttons {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            width: 100%;
            margin-top: 20px;
        }
        .clear-btn {
            background-color: #f44336;
            padding: 12px 25px;
            width: 100%;
            box-sizing: border-box;
        }
        .clear-btn:hover {
            background-color: #e53935;
        }
        .message {
            color: green;
            font-weight: bold;
            margin-top: 20px;
        }

        
        @media print {
            body {
                padding: 0;
                background: white;
            }
            table {
                width: 100%;
                border: 1px solid #ddd;
                box-shadow: none;
            }
            th, td {
                padding: 8px;
                text-align: center;
                font-size: 1rem;
            }
            th {
                background-color: #4e6dff;
                color: white;
                font-weight: bold;
            }
            .message {
                display: none;
            }
        }
    </style>
</head>
<body>

    <div class="container">

       
        <form method="POST" action="" class="form-container">
            <h2>Buscar Información de Cursos</h2>
            <input type="text" name="curso" placeholder="Ingrese el nombre del curso" required>
            <select name="jornada" required>
                <option value="">Seleccione la jornada</option>
                <option value="mañana">mañana</option>
                <option value="tarde">tarde</option>
                <option value="unica">única</option>
            </select>
            <button type="submit">Buscar</button>
        </form>

        <?php
        if (isset($_POST["curso"]) && isset($_POST["jornada"])) {
            $curso = mysqli_real_escape_string($conn, $_POST["curso"]);
            $jornada = mysqli_real_escape_string($conn, $_POST["jornada"]);

            if ($jornada != "") {
                $consulta = "SELECT * FROM informacion WHERE curso='$curso' AND jornada='$jornada'";
            } else {
                $consulta = "SELECT * FROM informacion WHERE curso='$curso'";
            }

            $result = mysqli_query($conn, $consulta);

            if (!$result) {
                echo "No se ha podido realizar la consulta: " . mysqli_error($conn);
            } else {
                if (mysqli_num_rows($result) > 0) {
                    echo "<h3>Lista de Estudiantes Ingresados: $curso - Jornada: $jornada</h3>";
                    echo "<p>A continuación, se presentan los estudiantes que ingresaron del curso $curso para la jornada $jornada. Esta tabla contiene la información de los estudiantes, incluyendo su nombre, documento, jornada y la hora de llegada.</p>";
                    echo "<table id='table-to-print'>";
                    echo "<tr><th>ID</th><th>Nombre</th><th>Documento</th><th>Curso</th><th>Jornada</th><th>Hora</th></tr>";
                    while ($colum = mysqli_fetch_array($result)) {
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
                } else {
                    echo "<p>No se encontró ningún grupo asignado con esos datos.</p>";
                }
            }
        }
        ?>

        <div class="buttons-container">
            <button type="button" class="action-btn" onclick="downloadPDF()">Descargar PDF</button>
            <button type="button" class="action-btn" onclick="printPage()">Imprimir</button>
        </div>
        <div class="buttons-container">
            
            <form action="login.html" method="POST">
                <button type="submit" class="logout-btn">Cerrar sesión</button>
            </form>

           
            <form method="get" action="">
                <button type="submit" class="clear-btn" name="delete" value="true">Borrar todos los registros</button>
            </form>
        </div>

        <div class="message">
            <?php
            if (isset($_GET['msg'])) {
                echo $_GET['msg'];
            }
            ?>
        </div>
    </div>

    <script>
       
        function downloadPDF() {
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF();

            const marginTop = 20;
            const marginLeft = 15;
            const marginRight = 15;
            const pageWidth = doc.internal.pageSize.width;


            doc.setFont("helvetica", "bold");
            doc.setFontSize(16);
            doc.text('Colegio Manuel del Socorro Rodriguez I.E.D', marginLeft, marginTop);
            doc.setFontSize(12);
            doc.text('Lista de Estudiantes Ingresados', marginLeft, marginTop + 10); 
            doc.text('Curso: ' + "<?php echo $curso; ?>" + ' - Jornada: ' + "<?php echo $jornada; ?>", marginLeft, marginTop + 20); 
            doc.text('Fecha de reporte: ' + new Date().toLocaleDateString(), marginLeft, marginTop + 30); 
            doc.setLineWidth(0.5);
            doc.line(marginLeft, marginTop + 35, pageWidth - marginRight, marginTop + 35);

            const startY = marginTop + 40;

            
            var table = document.getElementById("table-to-print");

            doc.autoTable({
                html: table,
                startY: startY, 
                margin: { left: marginLeft, right: marginRight }, 
                styles: {
                    fontSize: 10,
                    cellPadding: 5,
                    halign: 'center', 
                    valign: 'middle', 
                    font: "helvetica", 
                    lineColor: [44, 62, 80], 
                    lineWidth: 0.1
                },
                headStyles: {
                    fillColor: [52, 152, 219],
                    textColor: [255, 255, 255],
                    fontSize: 12,
                    font: "helvetica", 
                    halign: 'center'
                },
                bodyStyles: {
                    fillColor: [255, 255, 255],
                    textColor: [0, 0, 0], 
                },
                theme: 'grid', 
            });

           
            const pageCount = doc.internal.getNumberOfPages();
            doc.setFontSize(10);
            doc.text('Este documento fue generado automáticamente por el sistema Spartan', marginLeft, doc.internal.pageSize.height - 10);
            doc.text('Página ' + pageCount, pageWidth - marginRight - 20, doc.internal.pageSize.height - 10);

            doc.save('lista-estudiantes.pdf');
        }

        function deleteAllRecords($conn) 
    $query = "DELETE FROM informacion"; 
    if (mysqli_query($conn, $query)) {
        return true;
    } else {
        return false;
    }
   




        function printPage() {
            const table = document.getElementById("table-to-print");
            
           
            const printWindow = window.open('', '', 'height=800,width=1000');
            printWindow.document.write('<html><head><title>Lista de Estudiantes</title>');
            printWindow.document.write('<style>');

           
            printWindow.document.write(`
                table {
                    width: 100%;
                    border-collapse: collapse;
                    background-color: #fff;
                    border-radius: 8px;
                    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
                }
                th, td {
                    padding: 12px;
                    text-align: center;
                    font-size: 1rem;
                    border: 1px solid #ddd;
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
                    background-color: #f1f1f1;
                }
                body {
                    font-family: Arial, sans-serif;
                    margin: 20px;
                    font-size: 12px;
                }
            `);

            printWindow.document.write('</style></head><body>');
            printWindow.document.write('<h2>Colegio Manuel del Socorro Rodriguez I.E.D</h2>');
            printWindow.document.write('<h4>Lista de Estudiantes Ingresados</h4>');
            printWindow.document.write('<h4>Curso: ' + "<?php echo $curso; ?>" + ' - Jornada: ' + "<?php echo $jornada; ?>" + '</h4>');
            printWindow.document.write('<h5>Fecha de reporte: ' + new Date().toLocaleDateString() + '</h5>');
            printWindow.document.write(table.outerHTML); 
            printWindow.document.write('</body></html>');
            
            printWindow.document.close(); 
            printWindow.print();
        }
    </script>
  
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.22/jspdf.plugin.autotable.min.js"></script>


</body>
</html>
