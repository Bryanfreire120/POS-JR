<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Productos Más Vendidos</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <!-- jQuery -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.min.js"></script>

</head>
<body>
    <div class="container mt-5">
        <div id="contenedor">
            <?php
            // Tu código PHP para obtener el encabezado de la empresa aquí
            ?>

            <h2>Reporte de Productos Más Vendidos</h2>
            <?php 
            // Configuración de la conexión a la base de datos
            $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "ventas";

            // Crear conexión
            $conn = new mysqli($servername, $username, $password, $dbname);

            // Verificar conexión
            if ($conn->connect_error) {
            die("Conexión fallida: " . $conn->connect_error);
            }
            echo "<div id='seccion1'>";
            // Obtener información de la empresa
            $sql_empresa = "SELECT empresa_nombre, empresa_telefono, empresa_email, empresa_direccion FROM empresa";
            $result_empresa = $conn->query($sql_empresa);

            if ($result_empresa->num_rows > 0) {
            while($row_empresa = $result_empresa->fetch_assoc()) {
                echo "<h1>" . $row_empresa["empresa_nombre"] . "</h1>";
                echo "<p>Teléfono: " . $row_empresa["empresa_telefono"] . "</p>";
                echo "<p>Email: " . $row_empresa["empresa_email"] . "</p>";
                echo "<p>Dirección: " . $row_empresa["empresa_direccion"] . "</p>";
            }
            } else {
            echo "No se encontraron resultados en la tabla empresa.";
            }
            echo "</div>";
            ?>
            <div id='seccion2'>
                <div class="form-group">
                    <label for="tipo">Selecciona el período:</label><br>
                    <form method="post" id="periodoForm">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="tipo" id="porDia" value="porDia" >
                            <label class="form-check-label" for="porDia">Por Día</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="tipo" id="porSemana" value="porSemana">
                            <label class="form-check-label" for="porSemana">Por Semana</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="tipo" id="porMes" value="porMes">
                            <label class="form-check-label" for="porMes">Por Mes</label>
                        </div>
                    </form>
                </div>
            </div>
                <?php
                $sql_productos_mas_vendidos = "SELECT SUM(venta_detalle.venta_detalle_cantidad * venta_detalle.venta_detalle_precio_venta) AS total, 
                SUM(venta_detalle.venta_detalle_cantidad) AS unidades, producto.producto_nombre, producto.producto_codigo
                FROM venta_detalle INNER JOIN producto ON producto.producto_id = venta_detalle.producto_id
                INNER JOIN venta ON venta_detalle.venta_codigo = venta.venta_codigo
                GROUP BY venta_detalle.producto_id
                ORDER BY unidades DESC
                ";
                    // Verificar si se ha enviado el formulario
                    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['fechaInicio']) && isset($_POST['fechaFin'])) {
                        // Obtener las fechas de inicio y fin
                        $fechaInicio = $_POST['fechaInicio'];
                        $fechaFin = $_POST['fechaFin'];
                    
                        // Mostrar los resultados de la búsqueda utilizando JavaScript
                        echo "<script>";
                        echo "document.write('<p>Resultados de la búsqueda para el período del $fechaInicio al $fechaFin</p>');";
                        echo "</script>";
                        $sql_productos_mas_vendidos="SELECT SUM(venta_detalle.venta_detalle_cantidad * venta_detalle.venta_detalle_precio_venta) AS total, 
                        SUM(venta_detalle.venta_detalle_cantidad) AS unidades, producto.producto_nombre, producto.producto_codigo
                        FROM venta_detalle 
                        INNER JOIN producto ON producto.producto_id = venta_detalle.producto_id
                        INNER JOIN venta ON venta_detalle.venta_codigo = venta.venta_codigo
                        WHERE venta.venta_fecha BETWEEN '$fechaInicio ' AND '$fechaFin'
                        GROUP BY venta_detalle.producto_id
                        ORDER BY venta.venta_fecha DESC, unidades DESC
                        LIMIT 10";

                        // Aquí puedes realizar la consulta SQL con las fechas proporcionadas y mostrar los resultados
                        // Por ejemplo:
                        // $sql = "SELECT * FROM tabla WHERE fecha BETWEEN '$fechaInicio' AND '$fechaFin'";
                        // Ejecutar la consulta y mostrar los resultados
                    } 
                    elseif ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['tipo'])) {
                        // Obtener el valor seleccionado del radio button
                        $periodo = $_POST['tipo'];

                        // Aplicar un switch basado en el valor seleccionado
                        switch ($periodo) {
                            case 'porDia':
                                // Código para la opción "Por Día"
                                $sql_productos_mas_vendidos="SELECT SUM(venta_detalle.venta_detalle_cantidad * venta_detalle.venta_detalle_precio_venta) AS total, 
                                SUM(venta_detalle.venta_detalle_cantidad) AS  unidades, producto.producto_nombre, producto.producto_codigo
                                FROM venta_detalle 
                                INNER JOIN producto ON producto.producto_id = venta_detalle.producto_id
                                INNER JOIN venta ON venta_detalle.venta_codigo = venta.venta_codigo
                                WHERE DATE(venta.venta_fecha) = CURRENT_DATE()
                                GROUP BY venta_detalle.producto_id
                                ORDER BY unidades DESC";
                                break;
                            case 'porSemana':
                                $sql_productos_mas_vendidos="SELECT SUM(venta_detalle.venta_detalle_cantidad * venta_detalle.venta_detalle_precio_venta) AS total, 
                                SUM(venta_detalle.venta_detalle_cantidad) AS  unidades, producto.producto_nombre, producto.producto_codigo
                                FROM venta_detalle 
                                INNER JOIN producto ON producto.producto_id = venta_detalle.producto_id
                                INNER JOIN venta ON venta_detalle.venta_codigo = venta.venta_codigo
                                WHERE YEARWEEK(venta.venta_fecha) = YEARWEEK(CURRENT_DATE())
                                GROUP BY venta_detalle.producto_id
                                ORDER BY unidades DESC";
                                break;
                            case 'porMes':
                                $sql_productos_mas_vendidos="SELECT SUM(venta_detalle.venta_detalle_cantidad * venta_detalle.venta_detalle_precio_venta) AS total, 
                                SUM(venta_detalle.venta_detalle_cantidad) AS  unidades, producto.producto_nombre, producto.producto_codigo
                                FROM venta_detalle 
                                INNER JOIN producto ON producto.producto_id = venta_detalle.producto_id
                                INNER JOIN venta ON venta_detalle.venta_codigo = venta.venta_codigo
                                WHERE YEAR(venta.venta_fecha) = YEAR(CURRENT_DATE())
                                AND MONTH(venta.venta_fecha) = MONTH(CURRENT_DATE())
                                GROUP BY venta_detalle.producto_id
                                ORDER BY unidades DESC";
                                break;
                            default:
                                // Código para un caso por defecto (opcional)
                                
                        }
                    }
                
                ?>
            <div id='seccion3'>
                <form method="post">
                <div class="form-group">
                    <label for="fechaInicio">Fecha de Inicio:</label>
                    <input type="date" class="form-control" id="fechaInicio" name="fechaInicio">
                </div>

                <div class="form-group">
                    <label for="fechaFin">Fecha de Fin:</label>
                    <input type="date" class="form-control" id="fechaFin" name="fechaFin">
                </div>
                
                    <button type="submit" class="btn btn-primary" id="buscar">Buscar</button>
                    <button type="button" class="btn btn-success" id="exportarPDF">Exportar a PDF</button>
                <button type="button" class="btn btn-success" id="exportarExcel">Exportar a Excel</button>
                </form>
                
            </div>
            <?php
            // Procesar la búsqueda solo si se han enviado las fechas de inicio y fin

            ?>

                <div id="reporte" class="mt-3">
                    <?php
                    
                        echo "<div id='seccion4'>";
                        // Obtener productos
                        
                        
                        $result_productos_mas_vendidos = $conn->query($sql_productos_mas_vendidos);

                        // Mostrar tabla de productos
                        echo "<table id='productos-table' class='table'>";
                        echo "<thead>";
                        echo "<tr>";
                        echo "<th>Codigo</th>";
                        echo "<th>Producto</th>";
                        echo "<th>Total</th>";
                        echo "<th>Unidades</th>";
                        echo "</tr>";
                        echo "</thead>";
                        echo "<tbody id='productos-body'>";

                        if ($result_productos_mas_vendidos->num_rows > 0) {
                            while ($row = $result_productos_mas_vendidos->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . $row["producto_codigo"] . "</td>";
                                echo "<td>" . $row["producto_nombre"] . "</td>";
                                echo "<td>$" . $row["total"] . "</td>";
                                echo "<td>" . $row["unidades"] . "</td>";
                                echo "</tr>";
                        }
                        } else {
                        echo "<tr><td colspan='4'>No se encontraron resultados en la tabla producto.</td></tr>";
                        }

                        echo "</tbody>";
                        echo "</table>";
                        echo "</div'>";
                        $conn->close();
                    ?>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
       

            // Al hacer clic en el botón de exportar a PDF
            $('#exportarPDF').click(function(){
                // Aquí debes colocar tu código JavaScript para exportar el reporte a PDF utilizando AJAX
            });

            // Al hacer clic en el botón de exportar a Excel
            $('#exportarExcel').click(function(){
                // Aquí debes colocar tu código JavaScript para exportar el reporte a Excel utilizando AJAX
            });
    
    </script>
    <script>
        $(document).ready(function() {
            // Agregar un evento change a los radio buttons
            $("input[name='tipo']").change(function() {
                // Enviar el formulario al cambiar la selección del radio button
                $("#periodoForm").submit();
            });
        });
    </script>
     <script>
        document.getElementById('exportarExcel').addEventListener('click', function() {
        // Clonar el contenedor y eliminar las secciones 3 y 4
        const contenidoExportar = document.getElementById('contenedor').cloneNode(true);
        

        // Obtener los datos de la tabla en formato CSV
        const csv = tablaToCSV(contenidoExportar.querySelector('#productos-table'));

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
            contenidoExportar.querySelector('#seccion2').remove();
            contenidoExportar.querySelector('#seccion3').remove();
            
            // Ajusta el tamaño de la página del PDF
            opciones.jsPDF.format = [12, 21]; // Tamaño legal

            html2pdf().from(contenidoExportar).set(opciones).save();
        });
</script>
</body>
</html>
