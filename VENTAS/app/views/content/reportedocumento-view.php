<?php

// Verificar si el parámetro 'valor' está presente en la solicitud POST
if(isset($_POST['valor'])) {

    // Obtener el valor del parámetro 'valor' de la solicitud POST
    $valor = $_POST['valor'];

    
} else {
    
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.min.js"></script>
    <title>Reporte de Documento</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center; /* Alinea verticalmente los elementos */
            justify-content: space-between; /* Distribuye los elementos horizontalmente */
        }

        h1 {
            color: #333;
        }

        p {
            margin: 0 0 10px;
        }

        .table-container {
    width: 100%; /* Ajustar al ancho completo */
    overflow-x: auto; /* Permitir desplazamiento horizontal */
}

table {
    width: 100%; /* Cambiar el ancho a 100% */
    font-size: 16px; /* Tamaño de fuente relativo */
    border-collapse: collapse;
    margin-bottom: 20px;
}

        table, th, td {
            border: 1px solid #ddd;
        }

        th, td {
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f2f2f2;
        }

        /* Estilos CSS */
        .export-buttons {
            display: flex;
            justify-content: space-around;
            margin-top: 20px;
        }
        .export-button {
            padding: 8px 16px;
            font-size: 14px;
            border: 1px solid #ccc;
            background-color: #f9f9f9;
            cursor: pointer;
            margin-right: 8px; /* Espacio entre botones */
        }
        .export-button img {
            vertical-align: middle;
            margin-right: 5px;
        }
        .form-row {
            display: flex;
            justify-content: space-between;
        }

        .form-group {
            flex: 1;
            margin-right: 10px;
        }

        .form-group:last-child {
            margin-right: 0;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
        }

        .form-group input {
            width: 100%;
            padding: 8px;
            border-radius: 4px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }

        button {
            padding: 10px 20px;
            background-color: #4caf50;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background-color: #45a049;
        }

        /* Estilos para los campos de fecha */
        .form-group.date-input {
            display: inline-block;
            margin-bottom: 10px;
        }

        .form-group.date-input label {
            margin-right: 10px;
        }

        .form-group.date-input input[type="date"] {
            padding: 8px;
            border-radius: 4px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }

        /* Estilos para el botón de búsqueda */
        #searchButton {
            padding: 10px 20px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        #searchButton:hover {
            background-color: #0056b3;
        }
        /* Estilos de color para los botones */
        .pdf {
            background-color: #4a90e2; /* Azul */
            color: #fff;
            border-color: #4a90e2;
        }
        .excel {
            background-color: #4caf50; /* Verde */
            color: #fff;
            border-color: #4caf50;
        }
        .containerlabel {
            text-align: left;
            margin-left: 80%; /* Ajusta el margen izquierdo */
        }
    </style>
</head>
<body>
    <!-- Contenedor para las dos secciones -->
<div id="contenedor">
    <div id="seccion1">
        <?php
                    // Array asociativo para los nombres de los días y los meses en español
            $dias_semana = array("Domingo", "Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado");
            $meses = array(1 => "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre");

            // Obtener la fecha actual
            $fecha_actual = date("Y-m-d");

            // Obtener el número del día, el nombre del día, el mes y el año
            $numero_dia = date("d", strtotime($fecha_actual));
            $nombre_dia = $dias_semana[date("w", strtotime($fecha_actual))];
            $nombre_mes = $meses[date("n", strtotime($fecha_actual))];
            $ano = date("Y", strtotime($fecha_actual));
            ?>
        <div class="containerlabel">
            <label for="fechaActual"><?php echo "$nombre_dia $numero_dia de $nombre_mes de $ano"; ?></label>
        </div>
        <?php
        // Conexión a la base de datos (debes completar la información de conexión)
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "ventas";

        // Crear conexión
        $conn = new mysqli($servername, $username, $password, $dbname);

        // Verificar la conexión
        if ($conn->connect_error) {
            die("Error en la conexión: " . $conn->connect_error);
        }

        // Consulta SQL para obtener los datos de la tabla empresa
        $sql_empresa = "SELECT empresa_nombre, empresa_telefono, empresa_email, empresa_direccion FROM empresa";
        $result_empresa = $conn->query($sql_empresa);

        // Verificar si se encontraron resultados en la tabla empresa
        if ($result_empresa->num_rows > 0) {
            // Imprimir los datos en el encabezado
            while($row_empresa = $result_empresa->fetch_assoc()) {
                echo "<h1>" . $row_empresa["empresa_nombre"] . "</h1>";
                echo "<p>Teléfono: " . $row_empresa["empresa_telefono"] . "</p>";
                echo "<p>Email: " . $row_empresa["empresa_email"] . "</p>";
                echo "<p>Dirección: " . $row_empresa["empresa_direccion"] . "</p>";
                
            }
        } else {
            echo "No se encontraron resultados en la tabla empresa.";
        }

        ?>
    </div>
    <div id="seccion2">
        <form id="valoresForm" method="post">
            <div class="form-row">
                <div class="form-group">
                    <label for="precioCompra">Total de Compra:</label>
                    <input type="text" id="precioCompra" name="precioCompra" value="<?php echo $precioCompra; ?>" readonly>
                </div>
                <div class="form-group">
                    <label for="precioVenta">Total de Venta:</label>
                    <input type="text" id="precioVenta" name="precioVenta" value="<?php echo $precioVenta; ?>" readonly>
                </div>
                <div class="form-group">
                    <label for="gananciaTotal">Ganancia Total:</label>
                    <input type="text" id="gananciaTotal" name="gananciaTotal" value="<?php echo $gananciaTotal; ?>" readonly>
                </div>
            </div>
        </form>
    </div>
        <!-- Agregar los radio buttons -->
        <!-- Contenedor para las dos secciones -->
    <div id="seccion3">
        <form id="reportForm" method="post">
            <input type="radio" id="reporteDia" name="reporte" value="dia" >
            <label for="reporteDia">Reporte por Día</label><br>
            <input type="radio" id="reporteSemana" name="reporte" value="semana">
            <label for="reporteSemana">Reporte por Semana</label><br>
            <input type="radio" id="reporteMes" name="reporte" value="mes">
            <label for="reporteMes">Reporte por Mes</label><br>
        </form>
    </div>
        <!-- Campos de fecha de inicio y fecha fin -->
        <div class="container"  id="seccion4">
            <!-- Campos de fecha -->
            <form id="searchForm" method="post">
                <label for="fechaInicio">Fecha de Inicio:</label>
                <input type="date" id="fechaInicio" name="fechaInicio">
                
                <label for="fechaFin">Fecha Fin:</label>
                <input type="date" id="fechaFin" name="fechaFin">
                
                <!-- Botón de búsqueda -->
                <button type="submit" name="buscar">Buscar</button>
            </form>

            <!-- Botones de exportar -->
           
               
                <button id="exportarPDF">Exportar a PDF</button>
                
                    
               <button id="exportarExcel">Exportar a Excel</button>
            
        </div>
        <div id="seccion5" class="table-container">
            <?php
            // Consulta SQL para obtener los detalles de la venta
                    // Comenzar la consulta SQL base
                    $precioCompra = 0;
                    $precioVenta = 0;
                    $gananciaTotal = 0;
                    $sql_venta = "SELECT 
                    venta_detalle.venta_codigo,
                    venta.venta_fecha,
                    venta.venta_hora,
                    venta.num_tranfe,
                    venta.nom_banco,
                    producto.producto_nombre,
                    usuario.usuario_nombre,
                    usuario.usuario_apellido,
                    venta_detalle.venta_detalle_cantidad,
                    venta_detalle.venta_detalle_precio_compra,
                    venta_detalle.venta_detalle_precio_venta,
                    venta_detalle.venta_detalle_descuento,
                    (venta_detalle.venta_detalle_total) AS total_venta,
                    (venta_detalle.venta_detalle_precio_compra * venta_detalle.venta_detalle_cantidad) AS total_compra,
                    ((venta_detalle.venta_detalle_total) - (venta_detalle.venta_detalle_precio_compra * venta_detalle.venta_detalle_cantidad)) AS ganancias
                    FROM 
                    venta_detalle 
                    INNER JOIN 
                    venta ON venta_detalle.venta_codigo = venta.venta_codigo 
                    INNER JOIN
                    usuario ON venta.usuario_id=usuario.usuario_id
                    INNER JOIN 
                    producto ON venta_detalle.producto_id = producto.producto_id 
                    ";
                    if(isset($valor)&& $valor=="D")
                    {
                        // Agregar la condición para obtener el reporte del día
                        $sql_venta .= "WHERE DATE(venta.venta_fecha) = CURDATE()";
                        $sql_totalca="SELECT 
                                            SUM(venta_detalle.venta_detalle_cantidad) AS articulosvendidos,
                                            SUM(venta_detalle.venta_detalle_precio_compra*venta_detalle.venta_detalle_cantidad)AS pcompra,
                                            SUM(venta_detalle.venta_detalle_precio_venta*venta_detalle.venta_detalle_cantidad)As pventa
                                            FROM 
                                                venta_detalle 
                                            INNER JOIN 
                                                venta ON venta_detalle.venta_codigo = venta.venta_codigo 
                                            INNER JOIN 
                                                producto ON venta_detalle.producto_id = producto.producto_id 
                                            WHERE 
                                            DATE(venta.venta_fecha) = CURDATE()";
                                            
                                            $result_totalca = $conn->query($sql_totalca);

                                            if ($result_totalca->num_rows > 0) {
                                                // Obtener el resultado como un array asociativo
                                                $row_totalca = $result_totalca->fetch_assoc();
                                            
                                                // Obtener el valor de la columna 'articulosvendidos'
                                                $articulosVendidos = $row_totalca['articulosvendidos'];
                                                $compraprecio = $row_totalca['pcompra'];
                                                $ventaprecio = $row_totalca['pventa'];
                                                $ganacia = $ventaprecio-$compraprecio;
                                                                                    
                                            } else {
                                                $articulosVendidos=0;
                                            }
                                                $precioCompra=$compraprecio;
                                                $precioVenta =$ventaprecio;
                                                $gananciaTotal = round($precioVenta - $precioCompra, 2);
                            
                    }
                    elseif(isset($valor)&& $valor=="S")
                    {
                        // Agregar la condición para obtener el reporte de la semana
                        $sql_venta .= "WHERE YEARWEEK(venta.venta_fecha) = YEARWEEK(CURDATE())";
                        $sql_totalsem="SELECT 
                                            SUM(venta_detalle.venta_detalle_cantidad) AS articulosvendidos,
                                            SUM(venta_detalle.venta_detalle_precio_compra*venta_detalle.venta_detalle_cantidad)AS pcompra,
                                            SUM(venta_detalle.venta_detalle_precio_venta*venta_detalle.venta_detalle_cantidad)As pventa
                                            FROM 
                                                venta_detalle 
                                            INNER JOIN 
                                                venta ON venta_detalle.venta_codigo = venta.venta_codigo 
                                            INNER JOIN 
                                                producto ON venta_detalle.producto_id = producto.producto_id 
                                            WHERE 
                                            YEARWEEK(venta.venta_fecha) = YEARWEEK(CURDATE())";
                                            
                                            $result_totalsem = $conn->query($sql_totalsem);

                                            if ($result_totalsem->num_rows > 0) {
                                                // Obtener el resultado como un array asociativo
                                                $row_totalsem = $result_totalsem->fetch_assoc();
                                            
                                                // Obtener el valor de la columna 'articulosvendidos'
                                                $articulosVendidos = $row_totalsem['articulosvendidos'];
                                                $compraprecio = $row_totalsem['pcompra'];
                                                $ventaprecio = $row_totalsem['pventa'];
                                                $ganacia = $ventaprecio-$compraprecio;
                                                                                    
                                            } else {
                                                $articulosVendidos=0;
                                            }
                                            $precioCompra=$compraprecio;
                                            $precioVenta =$ventaprecio;
                                            $gananciaTotal = round($precioVenta - $precioCompra, 2);
                    }
                    elseif(isset($valor)&& $valor=="M")
                    {
                        // Agregar la condición para obtener el reporte del mes
                        $sql_venta .= "WHERE MONTH(venta.venta_fecha) = MONTH(CURDATE()) AND YEAR(venta.venta_fecha) = YEAR(CURDATE())";
                        $sql_totalsem="SELECT 
                                            SUM(venta_detalle.venta_detalle_cantidad) AS articulosvendidos,
                                            SUM(venta_detalle.venta_detalle_precio_compra*venta_detalle.venta_detalle_cantidad)AS pcompra,
                                            SUM(venta_detalle.venta_detalle_precio_venta*venta_detalle.venta_detalle_cantidad)As pventa
                                            FROM 
                                                venta_detalle 
                                            INNER JOIN 
                                                venta ON venta_detalle.venta_codigo = venta.venta_codigo 
                                            INNER JOIN 
                                                producto ON venta_detalle.producto_id = producto.producto_id 
                                            WHERE 
                                            MONTH(venta.venta_fecha) = MONTH(CURDATE()) AND YEAR(venta.venta_fecha) = YEAR(CURDATE())";
                                            
                                            $result_totalsem = $conn->query($sql_totalsem);

                                            if ($result_totalsem->num_rows > 0) {
                                                // Obtener el resultado como un array asociativo
                                                $row_totalsem = $result_totalsem->fetch_assoc();
                                            
                                                // Obtener el valor de la columna 'articulosvendidos'
                                                $articulosVendidos = $row_totalsem['articulosvendidos'];
                                                $compraprecio = $row_totalsem['pcompra'];
                                                $ventaprecio = $row_totalsem['pventa'];
                                                $ganacia = $ventaprecio-$compraprecio;
                                                                                    
                                            } else {
                                                $articulosVendidos=0;
                                            }
                                            $precioCompra=$compraprecio;
                                            $precioVenta =$ventaprecio;
                                            $gananciaTotal = round($precioVenta - $precioCompra, 2);                    
                    }
                    elseif(isset($valor)&& $valor=="T")
                    {
                        $sql_totalsem="SELECT 
                                            SUM(venta_detalle.venta_detalle_cantidad) AS articulosvendidos,
                                            SUM(venta_detalle.venta_detalle_precio_compra*venta_detalle.venta_detalle_cantidad)AS pcompra,
                                            SUM(venta_detalle.venta_detalle_precio_venta*venta_detalle.venta_detalle_cantidad)As pventa
                                            FROM 
                                                venta_detalle 
                                            INNER JOIN 
                                                venta ON venta_detalle.venta_codigo = venta.venta_codigo 
                                            INNER JOIN 
                                                producto ON venta_detalle.producto_id = producto.producto_id 
                                            ";
                                            
                                            $result_totalsem = $conn->query($sql_totalsem);

                                            if ($result_totalsem->num_rows > 0) {
                                                // Obtener el resultado como un array asociativo
                                                $row_totalsem = $result_totalsem->fetch_assoc();
                                            
                                                // Obtener el valor de la columna 'articulosvendidos'
                                                $articulosVendidos = $row_totalsem['articulosvendidos'];
                                                $compraprecio = $row_totalsem['pcompra'];
                                                $ventaprecio = $row_totalsem['pventa'];
                                                $ganacia = $ventaprecio-$compraprecio;
                                                                                    
                                            } else {
                                                $articulosVendidos=0;
                                            }
                                            $precioCompra=$compraprecio;
                                            $precioVenta =$ventaprecio;
                                            $gananciaTotal = round($precioVenta - $precioCompra, 2);
                    }
                    
                    elseif (isset($_POST["reporte"])) {
                        $opcionSeleccionada = $_POST["reporte"];
                                // Modificar la consulta según la opción seleccionada
                                switch ($opcionSeleccionada) {
                                            case "dia":
                                            // Agregar la condición para obtener el reporte del día
                                            $sql_venta .= "WHERE DATE(venta.venta_fecha) = CURDATE()";
                                            $sql_totalca="SELECT 
                                            SUM(venta_detalle.venta_detalle_cantidad) AS articulosvendidos,
                                            SUM(venta_detalle.venta_detalle_precio_compra*venta_detalle.venta_detalle_cantidad)AS pcompra,
                                            SUM(venta_detalle.venta_detalle_precio_venta*venta_detalle.venta_detalle_cantidad)As pventa
                                            FROM 
                                                venta_detalle 
                                            INNER JOIN 
                                                venta ON venta_detalle.venta_codigo = venta.venta_codigo 
                                            INNER JOIN 
                                                producto ON venta_detalle.producto_id = producto.producto_id 
                                            WHERE 
                                            DATE(venta.venta_fecha) = CURDATE()";
                                            
                                            $result_totalca = $conn->query($sql_totalca);

                                            if ($result_totalca->num_rows > 0) {
                                                // Obtener el resultado como un array asociativo
                                                $row_totalca = $result_totalca->fetch_assoc();
                                            
                                                // Obtener el valor de la columna 'articulosvendidos'
                                                $articulosVendidos = $row_totalca['articulosvendidos'];
                                                $compraprecio = $row_totalca['pcompra'];
                                                $ventaprecio = $row_totalca['pventa'];
                                                $ganacia = $ventaprecio-$compraprecio;
                                                                                    
                                            } else {
                                                $articulosVendidos=0;
                                            }
                                                $precioCompra=$compraprecio;
                                                $precioVenta =$ventaprecio;
                                                $gananciaTotal = round($precioVenta - $precioCompra, 2);
                                            break;
                                            case "semana":
                                            // Agregar la condición para obtener el reporte de la semana
                                            $sql_venta .= "WHERE YEARWEEK(venta.venta_fecha) = YEARWEEK(CURDATE())";
                                            $sql_totalsem="SELECT 
                                            SUM(venta_detalle.venta_detalle_cantidad) AS articulosvendidos,
                                            SUM(venta_detalle.venta_detalle_precio_compra*venta_detalle.venta_detalle_cantidad)AS pcompra,
                                            SUM(venta_detalle.venta_detalle_precio_venta*venta_detalle.venta_detalle_cantidad)As pventa
                                            FROM 
                                                venta_detalle 
                                            INNER JOIN 
                                                venta ON venta_detalle.venta_codigo = venta.venta_codigo 
                                            INNER JOIN 
                                                producto ON venta_detalle.producto_id = producto.producto_id 
                                            WHERE 
                                            YEARWEEK(venta.venta_fecha) = YEARWEEK(CURDATE())";
                                            
                                            $result_totalsem = $conn->query($sql_totalsem);

                                            if ($result_totalsem->num_rows > 0) {
                                                // Obtener el resultado como un array asociativo
                                                $row_totalsem = $result_totalsem->fetch_assoc();
                                            
                                                // Obtener el valor de la columna 'articulosvendidos'
                                                $articulosVendidos = $row_totalsem['articulosvendidos'];
                                                $compraprecio = $row_totalsem['pcompra'];
                                                $ventaprecio = $row_totalsem['pventa'];
                                                $ganacia = $ventaprecio-$compraprecio;
                                                                                    
                                            } else {
                                                $articulosVendidos=0;
                                            }
                                            $precioCompra=$compraprecio;
                                            $precioVenta =$ventaprecio;
                                            $gananciaTotal = round($precioVenta - $precioCompra, 2);
                                            break;
                                            case "mes":
                                            // Agregar la condición para obtener el reporte del mes
                                            $sql_venta .= "WHERE MONTH(venta.venta_fecha) = MONTH(CURDATE()) AND YEAR(venta.venta_fecha) = YEAR(CURDATE())";
                                            $sql_totalsem="SELECT 
                                            SUM(venta_detalle.venta_detalle_cantidad) AS articulosvendidos,
                                            SUM(venta_detalle.venta_detalle_precio_compra*venta_detalle.venta_detalle_cantidad)AS pcompra,
                                            SUM(venta_detalle.venta_detalle_precio_venta*venta_detalle.venta_detalle_cantidad)As pventa
                                            FROM 
                                                venta_detalle 
                                            INNER JOIN 
                                                venta ON venta_detalle.venta_codigo = venta.venta_codigo 
                                            INNER JOIN 
                                                producto ON venta_detalle.producto_id = producto.producto_id 
                                            WHERE 
                                            MONTH(venta.venta_fecha) = MONTH(CURDATE()) AND YEAR(venta.venta_fecha) = YEAR(CURDATE())";
                                            
                                            $result_totalsem = $conn->query($sql_totalsem);

                                            if ($result_totalsem->num_rows > 0) {
                                                // Obtener el resultado como un array asociativo
                                                $row_totalsem = $result_totalsem->fetch_assoc();
                                            
                                                // Obtener el valor de la columna 'articulosvendidos'
                                                $articulosVendidos = $row_totalsem['articulosvendidos'];
                                                $compraprecio = $row_totalsem['pcompra'];
                                                $ventaprecio = $row_totalsem['pventa'];
                                                $ganacia = $ventaprecio-$compraprecio;
                                                                                    
                                            } else {
                                                $articulosVendidos=0;
                                            }
                                            $precioCompra=$compraprecio;
                                            $precioVenta =$ventaprecio;
                                            $gananciaTotal = round($precioVenta - $precioCompra, 2);
                                            break;
                                            default:
                                            echo "<p>No se seleccionó ninguna opción de reporte</p>";
                                            // Si no se seleccionó ninguna opción, terminar la ejecución del script
                                            exit();
                                }
                                
                                
                            }
                            
                            elseif(isset($_POST["buscar"])){
                                
                                    // Verificar si las variables de fecha están definidas
                                    if(isset($_POST["fechaInicio"]) && isset($_POST["fechaFin"])) {
                                        // Obtener las fechas del formulario
                                        $fecha_inicio = $_POST["fechaInicio"];
                                        $fecha_fin = $_POST["fechaFin"];
                                
                                        // Agregar la condición a la consulta SQL
                                        $sql_venta .= "WHERE venta.venta_fecha BETWEEN '$fecha_inicio' AND '$fecha_fin'";
                                        $sql_totalca="SELECT 
                                            SUM(venta_detalle.venta_detalle_cantidad) AS articulosvendidos,
                                            SUM(venta_detalle.venta_detalle_precio_compra*venta_detalle.venta_detalle_cantidad)AS pcompra,
                                            SUM(venta_detalle.venta_detalle_precio_venta*venta_detalle.venta_detalle_cantidad)As pventa
                                            FROM 
                                                venta_detalle 
                                            INNER JOIN 
                                                venta ON venta_detalle.venta_codigo = venta.venta_codigo 
                                            INNER JOIN 
                                                producto ON venta_detalle.producto_id = producto.producto_id 
                                            WHERE 
                                            venta.venta_fecha BETWEEN '$fecha_inicio' AND '$fecha_fin'";
                                            
                                            $result_totalca = $conn->query($sql_totalca);

                                            if ($result_totalca->num_rows > 0) {
                                                // Obtener el resultado como un array asociativo
                                                $row_totalca = $result_totalca->fetch_assoc();
                                            
                                                // Obtener el valor de la columna 'articulosvendidos'
                                                $articulosVendidos = $row_totalca['articulosvendidos'];
                                                $compraprecio = $row_totalca['pcompra'];
                                                $ventaprecio = $row_totalca['pventa'];
                                                $ganacia = $ventaprecio-$compraprecio;
                                                                                    
                                            } else {
                                                $articulosVendidos=0;
                                            }
                                        $precioCompra=$compraprecio;
                                        $precioVenta =$ventaprecio;
                                        $gananciaTotal = round($precioVenta - $precioCompra, 2);
                                    }
                                    else
                                    {
                                        echo "esta vacio";
                                    }
                                
                            }
                            $sql_venta .= " ORDER BY venta.venta_fecha DESC, venta.venta_hora DESC";
                            
                                
            $result_venta = $conn->query($sql_venta);

            // Verificar si se encontraron resultados en la tabla venta_detalle
            if ($result_venta->num_rows > 0) {
                // Imprimir la tabla de detalles de venta
                echo "<table id='tablaDetallesVenta' border='1'>";

                echo "<tr><th>Código de Venta</th>
                <th>Fecha de Venta</th>
                <th>Hora de venta</th>
                <th>Vendedor</th>
                <th>Nombre del Producto</th>
                <th>Cantidad</th>
                <th>Precio de Compra por Unidad.</th>
                <th>Precio de Venta por Unidad.</th>
                <th>Desc.</th>
                <th>Num. Transf.</th>
                <th>Banco.</th>
                <th>Total Venta</th>
                <th>Total Compra</th>
                <th>Ganancias</th>
                </tr>";
                while($row_venta = $result_venta->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row_venta["venta_codigo"] . "</td>";
                    echo "<td>" . $row_venta["venta_fecha"] . "</td>";
                    echo "<td>" . $row_venta["venta_hora"] . "</td>";
                    echo "<td>" . $row_venta["usuario_nombre"] . " " . $row_venta["usuario_apellido"] . "</td>";
                    echo "<td>" . $row_venta["producto_nombre"] . "</td>";
                    echo "<td>" . $row_venta["venta_detalle_cantidad"] . "</td>";
                    echo "<td>" . "$".$row_venta["venta_detalle_precio_compra"] . "</td>";
                    echo "<td>" . "$".$row_venta["venta_detalle_precio_venta"] . "</td>";
                    echo "<td>" ."%".$row_venta["venta_detalle_descuento"]."</td>";
                    echo "<td>" .$row_venta["num_tranfe"]."</td>";
                    echo "<td>" .$row_venta["nom_banco"]."</td>";
                    echo "<td>" . "$".$row_venta["total_venta"] . "</td>";
                    echo "<td>" . "$".$row_venta["total_compra"] . "</td>";
                    echo "<td>" . "$".$row_venta["ganancias"] . "</td>";
                    echo "</tr>";
                }
                echo "</table>";
            } else {
                $precioCompra = 0;
                $precioVenta = 0;
                $gananciaTotal = 0;
                echo "No se encontraron resultados para mostrar.";
            }

            // Cerrar conexión
            $conn->close();
            ?>
        </div>
        <!-- Contenedor para las dos secciones -->
</div>

<script>
   document.getElementById('exportarExcel').addEventListener('click', function() {
    // Clonar el contenedor y eliminar las secciones 3 y 4
    const contenidoExportar = document.getElementById('contenedor').cloneNode(true);
    contenidoExportar.querySelector('#seccion3').remove();
    contenidoExportar.querySelector('#seccion4').remove();

    // Obtener los datos de la tabla en formato CSV
    const csv = tablaToCSV(contenidoExportar.querySelector('#tablaDetallesVenta'));

    // Crear un enlace para descargar el archivo CSV
    const enlace = document.createElement('a');
    enlace.setAttribute('href', 'data:text/csv;charset=utf-8,' + encodeURIComponent(csv));
    enlace.setAttribute('download', 'datos.csv');
    enlace.style.display = 'none';
    document.body.appendChild(enlace);

    // Simular clic en el enlace para iniciar la descarga
    enlace.click();

    // Eliminar el enlace después de la descarga
    document.body.removeChild(enlace);
});


    // Función para convertir una tabla a formato CSV
    function tablaToCSV(tabla) {
        let csv = [];
        const filas = tabla.querySelectorAll('tr');

        filas.forEach(function(fila) {
            const datosFila = [];
            const celdas = fila.querySelectorAll('td, th'); // Incluye tanto td como th
           // const celdas = fila.querySelectorAll('td');

            celdas.forEach(function(celda) {
                datosFila.push(celda.textContent.trim());
            });

            csv.push(datosFila.join(','));
        });

        return csv.join('\n');
    }
</script>

<script>
    // Función para exportar ambas secciones a PDF
        document.getElementById('exportarPDF').addEventListener('click', function() {
            const opciones = {
                margin: 1,
                filename: 'reporte.pdf',
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2 },
                jsPDF: { unit: 'in', format: 'letter', orientation: 'portrait' }
            };

            // Excluye la sección 1 del contenedor
            const contenidoExportar = document.getElementById('contenedor').cloneNode(true);
            contenidoExportar.querySelector('#seccion3').remove();
            contenidoExportar.querySelector('#seccion4').remove();
            // Ajusta el tamaño de la página del PDF
            opciones.jsPDF.format = [21, 29.7]; // Tamaño legal

            html2pdf().from(contenidoExportar).set(opciones).save();
        });
</script>

<script>
    // Obtener referencia al formulario
    const reportForm = document.getElementById('reportForm');

    // Escuchar el cambio en los radio buttons
    reportForm.addEventListener('change', function() {
        // Enviar el formulario cuando se seleccione una opción
        this.submit();
    });
</script>
<script>
    // Asigna los valores de PHP a variables de JavaScript
    var precioCompra = <?php echo json_encode($precioCompra); ?>;
    var precioVenta = <?php echo json_encode($precioVenta); ?>;
    var gananciaTotal = <?php echo json_encode($gananciaTotal); ?>;

    // Muestra los valores en los campos del formulario
    document.getElementById("precioCompra").value = precioCompra;
    document.getElementById("precioVenta").value = precioVenta;
    document.getElementById("gananciaTotal").value = gananciaTotal;
</script>

</body>
</html>
