<?php
// Establece la conexión a tu base de datos (asumiendo que ya tienes la configuración necesaria)
$servername = "localhost";
$username = "root";
$password = "";
$database = "ventas";

$conn = new mysqli($servername, $username, $password, $database);

// Verifica la conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
// Establece el idioma español para los nombres de los días y los meses
setlocale(LC_ALL, 'es_ES');
//--------------------------------------------------------------------------------------------------------------------//
// Consulta SQL para obtener el total de ventas precio de compra
$sql_totalpc = "SELECT IFNULL(SUM(venta_detalle.venta_detalle_precio_compra*venta_detalle.venta_detalle_cantidad),0) AS total FROM venta_detalle";
$result_totalpc = $conn->query($sql_totalpc);

// Verifica si se encontraron resultados para el día
if ($result_totalpc->num_rows > 0) {
    // Obtiene el resultado de la consulta
    $row_totalpc = $result_totalpc->fetch_assoc();
    $total_cantidadpc = $row_totalpc["total"];
} else {
    // Si no se encontraron resultados, asigna un valor predeterminado de 0
    $total_cantidadpc = 0;
}
// -----------------------------------------------------------------------------------------------------------------//
// Consulta SQL para obtener el total de ventas cantidad mes
$sql_totalcames = "SELECT IFNULL(SUM(venta_detalle.venta_detalle_cantidad),0) AS total FROM venta_detalle INNER JOIN venta WHERE venta_detalle.venta_codigo=venta.venta_codigo AND MONTH(venta_fecha) = MONTH(CURRENT_DATE()) AND YEAR(venta_fecha) = YEAR(CURRENT_DATE())";
$result_totalcames = $conn->query($sql_totalcames);

// Verifica si se encontraron resultados para el día
if ($result_totalcames->num_rows > 0) {
    // Obtiene el resultado de la consulta
    $row_totalcames = $result_totalcames->fetch_assoc();
    $total_cantidadmes = $row_totalcames["total"];
} else {
    // Si no se encontraron resultados, asigna un valor predeterminado de 0
    $total_cantidadmes = 0;
}
//----------------------------------------------------------------------------------------------------------------//
// Consulta SQL para obtener el total de ventas cantidad semana
$sql_totalcasem = "SELECT IFNULL(SUM(venta_detalle.venta_detalle_cantidad),0) AS total FROM venta_detalle INNER JOIN venta WHERE venta_detalle.venta_codigo=venta.venta_codigo AND WEEK(venta_fecha) = WEEK(NOW())";
$result_totalcasem = $conn->query($sql_totalcasem);

// Verifica si se encontraron resultados para el día
if ($result_totalcasem->num_rows > 0) {
    // Obtiene el resultado de la consulta
    $row_totalcasem = $result_totalcasem->fetch_assoc();
    $total_cantidadsem = $row_totalcasem["total"];
} else {
    // Si no se encontraron resultados, asigna un valor predeterminado de 0
    $total_cantidadsem = 0;
}
//------------------------------------------------------------------------------------------------------------//
// Consulta SQL para obtener el total de ventas cantidad dia
$sql_totalcadi = "SELECT IFNULL(SUM(venta_detalle.venta_detalle_cantidad),0) AS total FROM venta_detalle INNER JOIN venta WHERE venta_detalle.venta_codigo=venta.venta_codigo AND DATE(venta_fecha) = CURDATE() ";
$result_totalcadi = $conn->query($sql_totalcadi);

// Verifica si se encontraron resultados para el día
if ($result_totalcadi->num_rows > 0) {
    // Obtiene el resultado de la consulta
    $row_totalcadi = $result_totalcadi->fetch_assoc();
    $total_cantidaddi = $row_totalcadi["total"];
} else {
    // Si no se encontraron resultados, asigna un valor predeterminado de 0
    $total_cantidaddi = 0;
}
//------------------------------------------------------------------------------------------------------------------//

// Consulta SQL para obtener el total de ventas cantidad
$sql_totalca = "SELECT IFNULL(SUM(venta_detalle.venta_detalle_cantidad),0) AS total FROM venta_detalle";
$result_totalca = $conn->query($sql_totalca);

// Verifica si se encontraron resultados para el día
if ($result_totalca->num_rows > 0) {
    // Obtiene el resultado de la consulta
    $row_totalca = $result_totalca->fetch_assoc();
    $total_cantidad = $row_totalca["total"];
} else {
    // Si no se encontraron resultados, asigna un valor predeterminado de 0
    $total_cantidad = 0;
}
//------------------------------------------------------------------------------------------------------------------///
// Consulta SQL para obtener el total de ventas
$sql_total = "SELECT IFNULL(SUM(venta_total),0) AS total FROM venta";
$result_total = $conn->query($sql_total);

// Verifica si se encontraron resultados para el día
if ($result_total->num_rows > 0) {
    // Obtiene el resultado de la consulta
    $row_total = $result_total->fetch_assoc();
    $total_ventas = $row_total["total"];
} else {
    // Si no se encontraron resultados, asigna un valor predeterminado de 0
    $total_ventas = 0;
}
//---------------------------------------------------------------------------------------------------------------------//
// Consulta SQL para obtener el total de ventas del día actual
$sql_dia = "SELECT IFNULL(SUM(venta_total), 0) AS total FROM venta WHERE DATE(venta_fecha) = CURDATE()";
$result_dia = $conn->query($sql_dia);

// Verifica si se encontraron resultados para el día
if ($result_dia->num_rows > 0) {
    // Obtiene el resultado de la consulta
    $row_dia = $result_dia->fetch_assoc();
    $total_ventas_dia = $row_dia["total"];
} else {
    // Si no se encontraron resultados, asigna un valor predeterminado de 0
    $total_ventas_dia = 0;
}
//---------------------------------------------------------------------------------------------------------------------//
// Consulta SQL para obtener el total de ventas del día actual transferencia
$sql_diat= "SELECT IFNULL(SUM(venta_total), 0) AS total FROM venta WHERE DATE(venta_fecha) = CURDATE() AND venta.tipo_pago='TRANSFERENCIA'";
$result_diat = $conn->query($sql_diat);

// Verifica si se encontraron resultados para el día
if ($result_diat->num_rows > 0) {
    // Obtiene el resultado de la consulta
    $row_diat = $result_diat->fetch_assoc();
    $total_ventas_diat = $row_diat["total"];
} else {
    // Si no se encontraron resultados, asigna un valor predeterminado de 0
    $total_ventas_diat = 0;
}
//---------------------------------------------------------------------------------------------------------------------//
// Consulta SQL para obtener el total de ventas del día actual efectivo
$sql_diae = "SELECT IFNULL(SUM(venta_total), 0) AS total FROM venta WHERE DATE(venta_fecha) = CURDATE() AND venta.tipo_pago='EFECTIVO'";
$result_diae = $conn->query($sql_diae);

// Verifica si se encontraron resultados para el día
if ($result_diae->num_rows > 0) {
    // Obtiene el resultado de la consulta
    $row_diae = $result_diae->fetch_assoc();
    $total_ventas_diae = $row_diae["total"];
} else {
    // Si no se encontraron resultados, asigna un valor predeterminado de 0
    $total_ventas_diae = 0;
}
//---------------------------------------------------------------------------------------------------------------------//
//---------------------------------------------------------------------------------------------------------------------//
// Consulta SQL para obtener el total de ventas de compra  del día actual
$sql_diapc = "SELECT IFNULL(SUM(venta_detalle.venta_detalle_precio_compra*venta_detalle.venta_detalle_cantidad), 0) AS total FROM venta INNER JOIN venta_detalle WHERE venta.venta_codigo= venta_detalle.venta_codigo AND DATE(venta_fecha) = CURDATE()";
$result_diapc = $conn->query($sql_diapc);

// Verifica si se encontraron resultados para el día
if ($result_diapc->num_rows > 0) {
    // Obtiene el resultado de la consulta
    $row_diapc = $result_diapc->fetch_assoc();
    $total_ventas_diapc = $row_diapc["total"];
} else {
    // Si no se encontraron resultados, asigna un valor predeterminado de 0
    $total_ventas_diapc = 0;
}
//---------------------------------------------------------------------------------------------------------------------//
// Consulta SQL para obtener el total de ventas de la semana actual
$sql_semana = "SELECT IFNULL(SUM(venta_total), 0) AS total FROM venta WHERE WEEK(venta_fecha) = WEEK(NOW())";
$result_semana = $conn->query($sql_semana);

// Verifica si se encontraron resultados para la semana
if ($result_semana->num_rows > 0) {
    // Obtiene el resultado de la consulta
    $row_semana = $result_semana->fetch_assoc();
    $total_ventas_semana = $row_semana["total"];
} else {
    // Si no se encontraron resultados, asigna un valor predeterminado de 0
    $total_ventas_semana = 0;
}
//-------------------------------------------------------------------------------------------------------------//
// Consulta SQL para obtener el total de ventas precio de compra  de la semana actual
$sql_semanapc = "SELECT IFNULL(SUM(venta_detalle.venta_detalle_precio_compra*venta_detalle.venta_detalle_cantidad), 0) AS total FROM venta INNER JOIN venta_detalle WHERE venta.venta_codigo= venta_detalle.venta_codigo AND  WEEK(venta_fecha) = WEEK(NOW())";
$result_semanapc = $conn->query($sql_semanapc);

// Verifica si se encontraron resultados para la semana
if ($result_semanapc->num_rows > 0) {
    // Obtiene el resultado de la consulta
    $row_semanapc = $result_semanapc->fetch_assoc();
    $total_ventas_semanapc = $row_semanapc["total"];
} else {
    // Si no se encontraron resultados, asigna un valor predeterminado de 0
    $total_ventas_semanapc = 0;
}
//-------------------------------------------------------------------------------------------------------------//
// Consulta SQL para obtener el total de ventas del mes actual
$sql_mes = "SELECT IFNULL(SUM(venta_total), 0) AS total FROM venta WHERE MONTH(venta_fecha) = MONTH(CURRENT_DATE()) AND YEAR(venta_fecha) = YEAR(CURRENT_DATE())";
$result_mes = $conn->query($sql_mes);

// Verifica si se encontraron resultados para el mes
if ($result_mes->num_rows > 0) {
    // Obtiene el resultado de la consulta
    $row_mes = $result_mes->fetch_assoc();
    $total_ventas_mes = $row_mes["total"];
} else {
    // Si no se encontraron resultados, asigna un valor predeterminado de 0
    $total_ventas_mes = 0;
}
//---------------------------------------------------------------------------------------------------------------//
// Consulta SQL para obtener el total de ventas precio de compra del mes actual
$sql_mespc = "SELECT IFNULL(SUM(venta_detalle.venta_detalle_precio_compra*venta_detalle.venta_detalle_cantidad), 0) AS total FROM venta INNER JOIN venta_detalle WHERE venta.venta_codigo= venta_detalle.venta_codigo AND  MONTH(venta_fecha) = MONTH(CURRENT_DATE()) AND YEAR(venta_fecha) = YEAR(CURRENT_DATE())";
$result_mespc = $conn->query($sql_mespc);

// Verifica si se encontraron resultados para el mes
if ($result_mespc->num_rows > 0) {
    // Obtiene el resultado de la consulta
    $row_mespc = $result_mespc->fetch_assoc();
    $total_ventas_mespc = $row_mespc["total"];
} else {
    // Si no se encontraron resultados, asigna un valor predeterminado de 0
    $total_ventas_mespc = 0;
}
//---------------------------------------------------------------------------------------------------------------//
// Consulta SQL para obtener los productos más vendidos
$sql_productos_mas_vendidos = "SELECT SUM(venta_detalle.venta_detalle_cantidad * venta_detalle.venta_detalle_precio_venta) AS total, 
    SUM(venta_detalle.venta_detalle_cantidad) AS unidades, producto.producto_nombre 
    FROM venta_detalle INNER JOIN producto ON producto.producto_id = venta_detalle.producto_id
    GROUP BY venta_detalle.producto_id
    ORDER BY unidades DESC
    LIMIT 10";
$result_productos_mas_vendidos = $conn->query($sql_productos_mas_vendidos);
// Cierra la conexión a la base de datos

// Consulta SQL para obtener los 15 productos con menos stock
$sql_productos_menos_stock = "SELECT producto_nombre, producto_stock_total, producto_precio_compra, producto_precio_venta
                               FROM producto
                               ORDER BY producto_stock_total ASC
                               LIMIT 15";
$result_productos_menos_stock = $conn->query($sql_productos_menos_stock);

// Arreglo asociativo para traducir nombres de días y meses al español
$dias_espanol = array(
    "Monday" => "Lunes",
    "Tuesday" => "Martes",
    "Wednesday" => "Miércoles",
    "Thursday" => "Jueves",
    "Friday" => "Viernes",
    "Saturday" => "Sábado",
    "Sunday" => "Domingo"
);

$meses_espanol = array(
    "January" => "Enero",
    "February" => "Febrero",
    "March" => "Marzo",
    "April" => "Abril",
    "May" => "Mayo",
    "June" => "Junio",
    "July" => "Julio",
    "August" => "Agosto",
    "September" => "Septiembre",
    "October" => "Octubre",
    "November" => "Noviembre",
    "December" => "Diciembre"
);
//-------------------------------------------------------------------------------------------------------------------//
// Consulta SQL para obtener las ventas por días del mes
$sql_ventas_por_dia = "SELECT DATE(venta_fecha) AS fecha,
       SUM(venta_detalle_cantidad) AS cantidad_vendida,
       SUM(venta_detalle_total) AS total_venta
FROM venta_detalle
INNER JOIN venta ON venta.venta_codigo = venta_detalle.venta_codigo
GROUP BY DATE(venta_fecha)";
$result_ventas_por_dia = $conn->query($sql_ventas_por_dia);

// Crear un arreglo para almacenar los datos de la consulta SQL
$datos_ventas_por_dia = array();

// Iterar sobre los resultados y agregarlos al arreglo
if ($result_ventas_por_dia->num_rows > 0) {
    while ($row = $result_ventas_por_dia->fetch_assoc()) {
        // Traduce el nombre del día al español
        $fecha = date("l, d F Y", strtotime($row["fecha"]));
        $fecha = strtr($fecha, $dias_espanol);
        
        $datos_ventas_por_dia[] = array(
            "fecha" => $fecha,
            "cantidad_vendida" => $row["cantidad_vendida"],
            "total_venta" => $row["total_venta"]
        );
    }
}

// Convertir el arreglo a formato JSON
$datos_json_ventas_por_dia = json_encode($datos_ventas_por_dia);

//--------------------------------------------------------------------------------------------------------------//
// Consulta SQL para obtener las ventas por meses del año
$sql_ventas_por_meses_anio = "SELECT DATE_FORMAT(venta_fecha, '%Y-%m') AS fecha,
       SUM(venta_detalle_cantidad) AS cantidad_vendida,
       SUM(venta_detalle_total) AS total_venta
FROM venta_detalle
INNER JOIN venta ON venta.venta_codigo = venta_detalle.venta_codigo
GROUP BY DATE_FORMAT(venta_fecha, '%Y-%m')";
$result_ventas_por_meses_anio = $conn->query($sql_ventas_por_meses_anio);

// Crear un arreglo para almacenar los datos de la consulta SQL
$datos_ventas_por_meses_anio = array();

// Iterar sobre los resultados y agregarlos al arreglo
if ($result_ventas_por_meses_anio->num_rows > 0) {
    while ($row = $result_ventas_por_meses_anio->fetch_assoc()) {
        // Traduce el nombre del mes al español
        $fecha = date("F Y", strtotime($row["fecha"]));
        $fecha = strtr($fecha, $meses_espanol);
        
        $datos_ventas_por_meses_anio[] = array(
            "fecha" => $fecha,
            "cantidad_vendida" => $row["cantidad_vendida"],
            "total_venta" => $row["total_venta"]
        );
    }
}

// Convertir el arreglo a formato JSON
$datos_json_ventas_por_meses_anio = json_encode($datos_ventas_por_meses_anio);

$conn->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="../../../../img/jc.ico" rel="icon">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"
        integrity="sha384-jodk2pY5ZuZ5T/gjRsJS1w0vc7OElFyNNI7eYlFmAtWpWO7waC9zCqcnX+gFfQ8k"
        crossorigin="anonymous">
        <style>
        /* Estilos CSS aquí */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 800px;
            margin: 20px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            text-align: center;
        }
        .data-section {
    margin-bottom: 30px; /* Ajusta el espacio entre las filas */
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    gap: 30px; /* Agrega un espacio entre las cajas */
}
        .data-section .data-box {
            flex: 1;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
            background-color: #f9f9f9;
            margin-bottom: 20px; /* Espacio entre los cuadritos */
            min-width: 200px; /* Ancho mínimo para evitar que se encimen */
            transition: background-color 0.3s; /* Efecto de transición */
            position: relative; /* Posicionamiento relativo para iconos */
        }
        .data-section .data-box:hover {
            background-color: #e0e0e0; /* Cambio de color al pasar el cursor */
    /*color: #FF7F50; /* Cambio de color del texto al pasar el cursor */
        }
        .data-section h3 {
            margin-top: 0;
            margin-bottom: 10px; /* Pequeño espacio debajo del título */
        }
        .data-list {
            list-style-type: none;
            padding: 0;
            margin: 0;
        }
        .data-list li {
            margin-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }

        /* Media query para pantallas de hasta 600px */
        @media (max-width: 600px) {
            .data-section .data-box {
                width: calc(100% - 20px); /* Ocupa todo el ancho, dejando un pequeño espacio entre ellos */
                margin-right: 0;
            }
        }

        /* Media query para pantallas de hasta 800px */
        @media (max-width: 800px) {
            .data-section {
                justify-content: space-around; /* Distribuye los elementos uniformemente, dejando espacio alrededor */
            }
            .data-section .data-box {
                width: calc(33% - 20px); /* Ajusta el ancho para mostrar tres por fila */
                margin-right: 20px; /* Espacio entre los cuadritos */
                margin-bottom: 20px; /* Espacio entre filas */
            }
            .data-section .data-box:last-child {
                margin-right: 0; /* Elimina el margen derecho del último cuadrito */
            }
        }
        .grafico-container {
            width: 100%;
            max-width: 800px; /* Tamaño máximo para evitar que los gráficos se vuelvan demasiado grandes en pantallas grandes */
            height: auto; /* Ajuste automático de altura para permitir que los gráficos se redimensionen correctamente */
            min-height: 350px; /* Altura mínima para evitar que los gráficos se vean demasiado apretados */
        }

        
         /* Estilos adicionales para los iconos */
        /* Estilos adicionales para los iconos */
        .data-box-tabla {
            text-align: center; /* Alinear el contenido al centro */
            flex-direction: column; /* Apilar elementos verticalmente */
            justify-content: center; /* Centrar verticalmente */
            align-items: center; /* Centrar horizontalmente */
        }
        .data-section h3 {
    margin-top: 0;
    margin-bottom: 10px;
    text-align: center; /* Centra el texto horizontalmente */
}
        .data-box {
    flex: 1;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
    background-color: #f9f9f9;
    min-width: 200px;
    transition: background-color 0.3s;
    position: relative;
}
        .data-box-tabla i{
            font-size: 3em; /* Tamaño grande para los iconos */
            margin-bottom: 10px; /* Espacio inferior */
        }
        .data-box i {
    font-size: 3em; /* Tamaño grande para los iconos */
    margin-bottom: 10px; /* Espacio inferior */
    display: flex; /* Centra vertical y horizontalmente */
    justify-content: center; /* Centra horizontalmente */
    align-items: center; /* Centra verticalmente */
}
        /* Estilos CSS para las tablas en pantallas reducidas */
@media (max-width: 600px) {
    .data-section-tabla {
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    
    .data-box-tabla {
        width: 100%;
        margin-bottom: 20px;
    }
}

/* Estilos CSS para las tablas en pantallas grandes */
@media (min-width: 601px) {
    .data-section-tabla {
        display: flex;
        flex-direction: row;
        justify-content: space-around;
    }
    
    .data-box-tabla {
        width: 45%; /* O cualquier otro valor que desees */
    }
}
.data-box:hover h3 ,.data-box-tabla:hover h3  {
    
    transform: translateY(-5px); /* Mover hacia arriba al colocar el cursor */
    transition: transform 0.3s ease; /* Efecto de transición suave */
    color: #FF7F50; /* Cambiar el color del texto al colocar el cursor */
    font-weight: bold; /* Hacer que el texto sea negrita */
}
.data-box i:hover, .data-box-tabla i:hover  {
    transform: translateY(-5px); /* Mover hacia arriba 5px al pasar el cursor */
}


.data-box p {
    transition: transform 0.8s ease; /* Agrega una transición suave */
}

.data-box:hover p {
    transform: scale(1.1); /* Escala ligeramente el párrafo al pasar el cursor */
}
.data-box ,.data-box-tabla{
    transition: transform 0.3s ease; /* Agrega una transición suave */
}

.data-box:hover ,.data-box-tabla:hover {
    transform: scale(1.05); /* Aumenta ligeramente el tamaño de la caja al pasar el cursor */
}
.data-box h3{
    font-weight: bold;
}
h1 {
    text-align: center; /* Centrar el texto */
    font-weight: bold; /* Hacer el texto negrita */
    font-size: 2.5em; /* Aumentar el tamaño del texto */
    font-family: Arial, sans-serif; /* Mejorar el estilo de letra */
}
h2 {
    text-align: center; /* Centrar el texto */
    font-weight: bold; /* Hacer el texto negrita */
    font-size: 1.5em; /* Aumentar el tamaño del texto */
    font-family: Arial, sans-serif; /* Mejorar el estilo de letra */
}
.data-box a {
    color: inherit !important;  /* Hereda el color del texto del elemento padre */
    text-decoration: none !important; /* Elimina el subrayado predeterminado del enlace */
}
    </style>
</head>
<body>

<body>
    <div class="reporte-ventas">
        <h1>Reporte de ventas e Inventarios</h1>
        <div class="data-section">
        <div class="data-box" id="dataBoxT">
            <i class="fas fa-dollar-sign"></i>
            <h3>Total de ventas</h3>
            <p>Total de ganacias: $<?php echo $total_ventas-$total_cantidadpc; ?></p>
            <p>Total venta productos:<?php echo $total_cantidad; ?></p>
            <p>Total compra:<?php echo $total_cantidadpc; ?></p>
            <p>Total venta:$ <?php echo $total_ventas; ?></p>
        </div>


            <div class="data-box" id="dataBoxD">
                <i class="fas fa-chart-pie"></i>
                <h3>Total de ventas por día</h3>
                <p>Total de ganacias: $<?php echo $total_ventas_dia-$total_ventas_diapc; ?></p>
                <p>Total productos vendidos:<?php echo $total_cantidaddi; ?></p>
                <p>Total de compra: $<?php echo $total_ventas_diapc; ?></p>
                <p>Venta Transf.: $<?php echo $total_ventas_diat; ?></p>
                <p>Venta Efectivo: $<?php echo $total_ventas_diae; ?></p>
                <p>Total de venta: $<?php echo $total_ventas_dia; ?></p>
            </div>
            <div class="data-box" id="dataBoxS">
                <i class="fas fa-chart-bar"></i>
                <h3>Total de ventas por semana</h3>
                <p>Total de ganancias: $<?php echo $total_ventas_semana-$total_ventas_semanapc; ?></p>
                <p>Total productos vendidos:<?php echo $total_cantidadsem; ?></p>
                <p>Total de compra: $<?php echo $total_ventas_semanapc; ?></p>
                <p>Total de venta: $<?php echo $total_ventas_semana; ?></p>
            </div>
            <div class="data-box" id="dataBoxM">
                <i class="fas fa-chart-line"></i>
                <h3>Total de ventas por mes</h3>
                <p>Total de Ganancias: $<?php echo $total_ventas_mes-$total_ventas_mespc; ?></p>
                <p>Total productos vendidos:<?php echo $total_cantidadmes; ?></p>
                <p>Total de P.compra: $<?php echo $total_ventas_mespc; ?></p>
                <p>Total de P.venta: $<?php echo $total_ventas_mes; ?></p>
            </div>
        </div>
        <h2>Ventas por día </h2>
        <div class="data-section">
            <!-- Gráfico de ventas por día -->
            <div class="grafico-container">
                <canvas id="graficoVentasPorDia"></canvas>
            </div>
        </div>
        <h2>Ventas por meses </h2><br>
        <div class="data-section">
            <!-- Gráfico de ventas por semana -->
            <div class="grafico-container">
                <canvas id="graficoVentasPorMesesAnio"></canvas>
            </div>
            <!-- Gráfico de ventas por mes -->
        </div>
        <!-- Listas de productos y totales -->
        <div class="data-section-tabla">
            <!-- Tabla de productos más vendidos -->
            <div class="data-box-tabla">
                <i class="fas fa-shopping-cart" id="tablasM" onclick="redirectToPage1()"></i>
                <h3>Productos más vendidos</h3>
                <table id="tablaProductosmas">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Total</th>
                            <th>Unidades</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Iterar sobre los resultados y mostrar cada producto en una fila de la tabla
                        if ($result_productos_mas_vendidos->num_rows > 0) {
                            while ($row = $result_productos_mas_vendidos->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . $row["producto_nombre"] . "</td>";
                                echo "<td>$" . $row["total"] . "</td>";
                                echo "<td>" . $row["unidades"] . "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='3'>No hay productos vendidos.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <!-- Tabla de productos con menos stock -->
            <div class="data-box-tabla">
            <i class="fas fa-box-open" id="tableS" onclick="redirectToPage()"></i>
                <h3>Productos con menos stock</h3>
                <table id="tablaProductos">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Stock</th>
                            <th>Precio de Compra</th>
                            <th>Precio de Venta</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Iterar sobre los resultados y mostrar cada producto en una fila de la tabla
                        if ($result_productos_menos_stock->num_rows > 0) {
                            while ($row = $result_productos_menos_stock->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . $row["producto_nombre"] . "</td>";
                                echo "<td>" . $row["producto_stock_total"] . "</td>";
                                echo "<td>$" . $row["producto_precio_compra"] . "</td>";
                                echo "<td>$" . $row["producto_precio_venta"] . "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4'>No hay productos con menos stock.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script>
        // Obtener los datos de ventas por día desde PHP
        var datosVentasPorDia = <?php echo $datos_json_ventas_por_dia; ?>;

        // Configurar los datos para el gráfico de ventas por día
        var fechasDia = datosVentasPorDia.map(function(item) {
            return item.fecha;
        });

        var cantidadVendidaDia = datosVentasPorDia.map(function(item) {
            return item.cantidad_vendida;
        });

        var totalVentaDia = datosVentasPorDia.map(function(item) {
            return item.total_venta;
        });

        // Crear el contexto del gráfico de ventas por día
        var ctxDia = document.getElementById('graficoVentasPorDia').getContext('2d');

        // Configurar el gráfico de barras para ventas por día
        var graficoVentasPorDia = new Chart(ctxDia, {
            type: 'bar',
            data: {
                labels: fechasDia,
                datasets: [{
                    label: 'Cantidad Vendida',
                    data: cantidadVendidaDia,
                    backgroundColor: 'rgba(255, 99, 132, 0.2)',
                    borderColor: 'rgba(255, 99, 132, 1)',
                    borderWidth: 1
                },
                {
                    label: 'Total de Venta $:',
                    data: totalVentaDia,
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true, // Permitir que el gráfico sea responsive
                maintainAspectRatio: false, // Evitar que el gráfico mantenga un aspect ratio fijo
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: true
                        }
                    }]
                }
            }
        });

        // Obtener los datos de ventas por meses del año desde PHP
        var datosVentasPorMesesAnio = <?php echo $datos_json_ventas_por_meses_anio; ?>;

        // Configurar los datos para el gráfico de ventas por meses del año
        var fechasAnio = datosVentasPorMesesAnio.map(function(item) {
            return item.fecha;
        });

        var cantidadVendidaAnio = datosVentasPorMesesAnio.map(function(item) {
            return item.cantidad_vendida;
        });

        var totalVentaAnio = datosVentasPorMesesAnio.map(function(item) {
            return item.total_venta;
        });

        // Crear el contexto del gráfico de ventas por meses del año
        var ctxAnio = document.getElementById('graficoVentasPorMesesAnio').getContext('2d');

        // Configurar el gráfico de barras para ventas por meses del año
        var graficoVentasPorMesesAnio = new Chart(ctxAnio, {
            type: 'bar',
            data: {
                labels: fechasAnio,
                datasets: [{
                    label: 'Cantidad Vendida',
                    data: cantidadVendidaAnio,
                    backgroundColor: 'rgba(255, 99, 132, 0.2)',
                    borderColor: 'rgba(255, 99, 132, 1)',
                    borderWidth: 1
                },
                {
                    label: 'Total de Venta $:',
                    data: totalVentaAnio,
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true, // Permitir que el gráfico sea responsive
                maintainAspectRatio: false, // Evitar que el gráfico mantenga un aspect ratio fijo
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: true
                        }
                    }]
                }
            }
        });
        document.getElementById("dataBoxT").addEventListener("click", function() {
            // Crea un formulario oculto
            var form = document.createElement("form");
            form.method = "post";
            form.action = "<?php echo APP_URL; ?>reportedocumento";

            // Agrega un campo oculto para enviar el valor
            var input = document.createElement("input");
            input.type = "hidden";
            input.name = "valor";
            input.value = "T";
            form.appendChild(input);

            // Agrega el formulario al cuerpo del documento y envíalo
            document.body.appendChild(form);
            form.submit();
        });
        document.getElementById("dataBoxD").addEventListener("click", function() {
            // Crea un formulario oculto
            var form = document.createElement("form");
            form.method = "post";
            form.action = "<?php echo APP_URL; ?>reportedocumento";

            // Agrega un campo oculto para enviar el valor
            var input = document.createElement("input");
            input.type = "hidden";
            input.name = "valor";
            input.value = "D";
            form.appendChild(input);

            // Agrega el formulario al cuerpo del documento y envíalo
            document.body.appendChild(form);
            form.submit();
        });
        document.getElementById("dataBoxS").addEventListener("click", function() {
            // Crea un formulario oculto
            var form = document.createElement("form");
            form.method = "post";
            form.action = "<?php echo APP_URL; ?>reportedocumento";

            // Agrega un campo oculto para enviar el valor
            var input = document.createElement("input");
            input.type = "hidden";
            input.name = "valor";
            input.value = "S";
            form.appendChild(input);

            // Agrega el formulario al cuerpo del documento y envíalo
            document.body.appendChild(form);
            form.submit();
        });
        document.getElementById("dataBoxM").addEventListener("click", function() {
            // Crea un formulario oculto
            var form = document.createElement("form");
            form.method = "post";
            form.action = "<?php echo APP_URL; ?>reportedocumento";

            // Agrega un campo oculto para enviar el valor
            var input = document.createElement("input");
            input.type = "hidden";
            input.name = "valor";
            input.value = "M";
            form.appendChild(input);

            // Agrega el formulario al cuerpo del documento y envíalo
            document.body.appendChild(form);
            form.submit();
        });
       
    </script>

<script>
    // Función para redireccionar a otra página
    function redirectToPage() {
        // Cambiar "otra_pagina.html" por la URL de la página a la que deseas redirigir
        window.location.href = "<?php echo APP_URL; ?>exportmenstock";
    }

    // También puedes agregar un evento de clic a la tabla si quieres que toda la tabla redireccione
    document.getElementById("tablaProductos").addEventListener("click", function() {
        redirectToPage();
    });
</script>
<script>
    // Función para redireccionar a otra página
    function redirectToPage1() {
        // Cambiar "otra_pagina.html" por la URL de la página a la que deseas redirigir
        window.location.href = "<?php echo APP_URL; ?>exportmasstock";
    }

    
</script>
</body>
</html>
