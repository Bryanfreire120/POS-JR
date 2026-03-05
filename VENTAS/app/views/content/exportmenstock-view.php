<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reporte de Productos</title>
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.min.js"></script>
    <style>
         #reporte {
      text-align: center; /* Centra el texto */
      font-size: 36px; /* Aumenta el tamaño del texto */
    }
    </style>
</head>
<body>
  <div id=contenedor>
    <div class="container mt-4">
        <div class="row">
        <div class="col">
            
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
                echo "<h1 id='reporte'>Reporte de stock</h1>";
                echo "<h1>" . $row_empresa["empresa_nombre"] . "</h1>";
                echo "<p>Teléfono: " . $row_empresa["empresa_telefono"] . "</p>";
                echo "<p>Email: " . $row_empresa["empresa_email"] . "</p>";
                echo "<p>Dirección: " . $row_empresa["empresa_direccion"] . "</p>";
            }
            } else {
            echo "No se encontraron resultados en la tabla empresa.";
            }
            echo "</div>";
            echo "<div id='seccion2'>";
            // Obtener productos
            $sql_productos_menos_stock = "SELECT *
                                        FROM producto
                                        INNER JOIN categoria ON categoria.categoria_id=producto.categoria_id
                                        ORDER BY producto_stock_total ASC";
            $result_productos_menos_stock = $conn->query($sql_productos_menos_stock);

            // Mostrar tabla de productos
            echo "<table id='productos-table' class='table'>";
            echo "<thead>";
            echo "<tr>";
            echo "<th style='text-align: center;'>Codigo</th>";
            echo "<th style='text-align: center;'>Nombre</th>";
            echo "<th style='text-align: center;'>Stock</th>";
            echo "<th style='text-align: center;'>Precio de Compra</th>";
            echo "<th style='text-align: center;'>Precio de Venta</th>";
            echo "<th style='text-align: center;'>Marca</th>";
            echo "<th style='text-align: center;'>Modelo</th>";
            echo "<th style='text-align: center;'>Ubicacion/Percha</th>";

            echo "</tr>";
            echo "</thead>";
            echo "<tbody id='productos-body'>";

            if ($result_productos_menos_stock->num_rows > 0) {
            while($row = $result_productos_menos_stock->fetch_assoc()) {
                echo "<tr>";
                echo "<td style='text-align: center;'>" . $row["producto_codigo"] . "</td>";
                echo "<td style='text-align: center;'>" . $row["producto_nombre"] . "</td>";
                echo "<td style='text-align: right;'>" . $row["producto_stock_total"] . "</td>";
                echo "<td style='text-align: right;'>" . $row["producto_precio_compra"] . "</td>";
                echo "<td style='text-align: right;'>" . $row["producto_precio_venta"] . "</td>";
                echo "<td style='text-align: center;'>". $row["producto_marca"] . "</td>";
                echo "<td style='text-align: center;'>" . $row["producto_modelo"] . "</td>";
                echo "<td style='text-align: center;'>" . $row["categoria_ubicacion"] . "</td>";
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
            <!-- Botones de exportar -->
            <div id="seccion3">
            <div class="mb-2">
            <button id="exportarPDF" class="btn btn-primary">Exportar a PDF</button>
            <button id="exportarExcel" class="btn btn-success">Exportar a Excel</button>
            </div>
            </div>
        </div>
        </div>
    </div>
  </div>

  <!-- Bootstrap JS and dependencies -->
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <!--<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.1/umd/popper.min.js"></script>-->
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

  <!-- Script personalizado -->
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
            contenidoExportar.querySelector('#seccion3').remove();
            
            // Ajusta el tamaño de la página del PDF
            opciones.jsPDF.format = [12, 21]; // Tamaño legal

            html2pdf().from(contenidoExportar).set(opciones).save();
        });
</script>
</body>
</html>
