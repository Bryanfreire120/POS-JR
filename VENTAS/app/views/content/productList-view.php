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
/* Estilos para el modal */
.modal {
    display: none; /* Ocultar el modal por defecto */
    position: fixed;
    z-index: 1;
    padding-top: 50px;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgb(0,0,0);
    background-color: rgba(0,0,0,0.9);
}

/* Estilos para la imagen en el modal */
.modal-content {
    margin: auto;
    display: block;
    width: 80%;
    max-width: 700px;
    max-height: 80%;
}

/* Estilos para el botón de cerrar */
.close {
    position: absolute;
    top: 15px;
    right: 35px;
    color: #f1f1f1;
    font-size: 40px;
    font-weight: bold;
    transition: 0.3s;
}

.close:hover,
.close:focus {
    color: #bbb;
    text-decoration: none;
    cursor: pointer;
}

</style>
<?php      $busqueda = ""; ?>
<div class="container is-fluid mb-6">
	<h1 class="title">Productos</h1>
	<h2 class="subtitle"><i class="fas fa-clipboard-list fa-fw"></i> &nbsp; Lista de productos </h2>
        <div class="field">
            <label class="label">Buscar Producto</label>
            <form method="post">
                <div class="control">
                    <input class="custom-input" type="text" name="busqueda" id="busqueda" placeholder="Ingrese el nombre o código del producto">
                    <button class="custom-button" type="submit">BUSCAR</button>
                </div>
            </form>
        </div>
</div>

<div class="container pb-0 pt-0">

	<div class="form-rest mb-6 mt-6"></div>
    <?php
    use app\controllers\productController;

    $insProducto = new productController();
    
    if (!isset($_POST['busqueda'])) {
        echo $insProducto->listarProductoControlador($url[1],10,$url[0],"",0);
    }
    // Procesar el formulario
    elseif ($_SERVER["REQUEST_METHOD"] == "POST" ) {
        // Obtener el valor del campo de entrada
        $busqueda = $_POST['busqueda'];
        if(!isset($busqueda))
        {
            echo $insProducto->listarProductoControlador($url[1],10,$url[0],"",0);
        }
        else
        {
            echo $insProducto->listarProductoControlador($url[1],10,$url[0],"$busqueda",0);
        }

        // Hacer lo que desees con el valor obtenido, por ejemplo, imprimirlo
        
        //echo $insProducto->listarProductoControlador($url[1],10,$url[0],"",0);
            
    }
?>
</div>
<!-- Contenedor del modal -->
<div id="modal-container" class="modal">
    <span class="close">&times;</span>
    <img class="modal-content" id="modal-img">
</div>

<script>
    // Obtener todos los contenedores de imagen
    var imageContainers = document.querySelectorAll('[id^="image-container_"]');
    var modal = document.getElementById('modal-container');

    // Agregar un evento clic a cada contenedor de imagen
    imageContainers.forEach(function(container) {
        container.onclick = function() {
            // Obtener la imagen dentro del contenedor
            var imgSrc = this.querySelector('img').src;
            // Actualizar la imagen en el modal
            document.getElementById('modal-img').src = imgSrc;
            // Mostrar el modal
            modal.style.display = "block";
        }
    });

    // Cuando se hace clic en el botón de cerrar, ocultar el modal
    document.getElementsByClassName("close")[0].onclick = function() {
        modal.style.display = "none";
    }
</script>




