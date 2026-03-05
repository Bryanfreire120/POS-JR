<style>
    .custom-input {
        border-radius: 4px;
        border: 1px solid #ccc;
        padding: 10px;
        width: 70%; /* Reducí el ancho del input para dejar espacio al botón */
        transition: border-color 0.3s;
    }

    .custom-input:focus {
        border-color: #3273dc;
        outline: none;
    }

    .custom-button {
        background-color: #3273dc;
        color: #fff;
        border: none;
        border-radius: 4px;
        padding: 10px 20px;
        cursor: pointer;
        transition: background-color 0.3s;
    }

    .custom-button:hover {
        background-color: #276bb0;
    }

    .control {
        display: flex;
        align-items: center;
    }
</style>
<?php      $busqueda = ""; ?>

<div class="container is-fluid mb-6">
<h1 class="title">Ventas</h1>
	<h2 class="subtitle"><i class="fas fa-clipboard-list fa-fw"></i> &nbsp; Lista de Ventas</h2>
	    <div class="field">
            
            <form method="post">
                <div class="control">
                    <input class="custom-input" type="text" name="busqueda" id="busqueda" placeholder="Ingrese el codigo de la venta">
                    <button class="custom-button" type="submit">BUSCAR</button>
                </div>
            </form>
        </div>
</div>

<div class="container pb-0 pt-0">

	<div class="form-rest mb-6 mt-6"></div>
    <?php
    use app\controllers\saleController;

	$insVenta = new saleController();
    
    if (!isset($_POST['busqueda'])) {
		echo $insVenta->listarVentaControlador($url[1],10,$url[0],"",0);
        include "./app/views/inc/print_invoice_script.php";
    }
    // Procesar el formulario
    elseif ($_SERVER["REQUEST_METHOD"] == "POST" ) {
        // Obtener el valor del campo de entrada
        $busqueda = $_POST['busqueda'];
        if(!isset($busqueda))
        {
            echo $insVenta->listarVentaControlador($url[1],10,$url[0],"",0);
            include "./app/views/inc/print_invoice_script.php";
        }
        else
        {
            echo $insVenta->listarVentaControlador($url[1],10,$url[0],"$busqueda",0);
            include "./app/views/inc/print_invoice_script.php";
        }
		include "./app/views/inc/print_invoice_script.php";
        // Hacer lo que desees con el valor obtenido, por ejemplo, imprimirlo
        
        //echo $insProducto->listarProductoControlador($url[1],10,$url[0],"",0);
            
    }
?>



    

</div>


