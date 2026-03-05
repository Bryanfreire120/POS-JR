<style>
    .mb-negative {
    margin-bottom: -60px; /* ajusta el valor según sea necesario */
}
</style>
<div class="container is-fluid mb-negative">
    
	<h1 class="title">Ventas JC</h1>
	<h2 class="subtitle"><i class="fas fa-cart-plus fa-fw"></i> &nbsp; Nueva venta</h2>
</div>

<div class="container pb-6 pt-6">
    <?php
        $check_empresa=$insLogin->seleccionarDatos("Normal","empresa LIMIT 1","*",0);

        if($check_empresa->rowCount()==1){
            $check_empresa=$check_empresa->fetch();
    ?>
    <div class="columns">

        <div class="column pb-6">
            <form class="pt-6 pb-6" id="sale-barcode-form" autocomplete="off">
                <div class="columns">
                    <div class="column is-one-quarter">
                        <button type="button" class="button is-link is-light js-modal-trigger" data-target="modal-js-product" ><i class="fas fa-search"></i> &nbsp; Buscar producto</button>
                    </div>
                    <div class="column">
                        <div class="field is-grouped">
                            <p class="control is-expanded">
                                <input class="input" type="text" pattern="[a-zA-Z0-9- ]{1,70}" maxlength="70"  autofocus="autofocus" placeholder="Código de barras" id="sale-barcode-input" >
                            </p>
                            <a class="control">
                                <button type="submit" class="button is-info">
                                    <i class="far fa-check-circle"></i> &nbsp; Agregar producto
                                </button>
                                <i class="fas fa-question-circle ml-1 fa-1x" id="mostrarMensaje"></i>
                            </a>
                        </div>
                        
                        <div id="mensajeEmergente" class="modal">
                        <div class="modal-background"></div>
                        <div class="modal-content">
                            <div class="box">
                                <div class="has-text-centered">
                                    <small>Para agregar productos debe de digitar el código de barras en el campo "Código de producto" y luego presionar &nbsp; <strong class="is-uppercase" ><i class="far fa-check-circle"></i> &nbsp; Agregar producto</strong>. También puede agregar el producto mediante la opción &nbsp; <strong class="is-uppercase"><i class="fas fa-search"></i> &nbsp; Buscar producto</strong>. Además, puede escribir el código de barras y presionar la tecla <strong class="is-uppercase">enter</strong></small>
                                </div>
                            </div>
                        </div>
                        <button class="modal-close is-large" aria-label="close"></button>
                        </div>

                        <script>
                        document.getElementById('mostrarMensaje').addEventListener('click', function() {
                            var modal = document.getElementById('mensajeEmergente');
                            modal.classList.add('is-active');
                        });

                        var closeButton = document.querySelector('.modal-close');
                        closeButton.addEventListener('click', function() {
                            var modal = document.getElementById('mensajeEmergente');
                            modal.classList.remove('is-active');
                        });
                        </script>
                    </div>
                </div>
            </form>
            <?php
                if(isset($_SESSION['alerta_producto_agregado']) && $_SESSION['alerta_producto_agregado']!=""){
                    echo '
                    <div class="notification is-success is-light">
                      '.$_SESSION['alerta_producto_agregado'].'
                    </div>
                    ';
                    unset($_SESSION['alerta_producto_agregado']);
                }

                if(isset($_SESSION['venta_codigo_factura']) && $_SESSION['venta_codigo_factura']!=""){
            ?>
            <div class="notification is-info is-light mb-2 mt-2">
                <h4 class="has-text-centered has-text-weight-bold">Venta realizada</h4>
                <p class="has-text-centered mb-2">La venta se realizó con éxito. ¿Que desea hacer a continuación? </p>
                <br>
                <div class="container">
                    <div class="columns">
                        <div class="column has-text-centered">
                            <button type="button" class="button is-link is-light" onclick="print_ticket('<?php echo APP_URL."app/pdf/ticket.php?code=".$_SESSION['venta_codigo_factura']; ?>')" >
                                <i class="fas fa-receipt fa-2x"></i> &nbsp;
                                Imprimir ticket de venta
                            </buttona>
                        </div>
                        <div class="column has-text-centered">
                            <button type="button" class="button is-link is-light" onclick="print_invoice('<?php echo APP_URL."app/pdf/invoice.php?code=".$_SESSION['venta_codigo_factura']; ?>')" >
                                <i class="fas fa-file-invoice-dollar fa-2x"></i> &nbsp;
                                Imprimir factura de venta
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <?php
                    unset($_SESSION['venta_codigo_factura']);
                }
            ?>
            <div class="table-container">
                <table class="table is-bordered is-striped is-narrow is-hoverable is-fullwidth">
                    <thead>
                        <tr>
                            <th class="has-text-centered">#</th>
                            <th class="has-text-centered">Código de barras</th>
                            <th class="has-text-centered">Producto</th>
                            <th class="has-text-centered">Cant.</th>
                            <th class="has-text-centered">Precio</th>
                            <th class="has-text-centered">Subtotal</th>
                            <th class="has-text-centered">%Desc.</th>
                            <th class="has-text-centered">Remover</th>
                        </tr>
                    </thead>
                    <tbody>
    <?php
    if (isset($_SESSION['datos_producto_venta']) && count($_SESSION['datos_producto_venta']) >= 1) {

        $_SESSION['venta_total'] = 0;
        $cc = 1;
        
        foreach ($_SESSION['datos_producto_venta'] as $productos) {
            ?>
            <tr class="has-text-centered">
                <td><?php echo $cc; ?></td>
                <td><?php echo $productos['producto_codigo']; ?></td>
                <td><?php echo $productos['venta_detalle_descripcion']; ?></td>
                <td>
                    <div class="control">
                        <input class="input sale_input-cant has-text-centered" value="<?php echo $productos['venta_detalle_cantidad']; ?>" id="sale_input_<?php echo $productos['producto_id']; ?>" type="text" style="max-width: 80px;">
                    </div>
                </td>
                <td><?php echo MONEDA_SIMBOLO . number_format($productos['venta_detalle_precio_venta'], MONEDA_DECIMALES, MONEDA_SEPARADOR_DECIMAL, MONEDA_SEPARADOR_MILLAR) . " " . MONEDA_NOMBRE; ?></td>
                <td><?php echo MONEDA_SIMBOLO . number_format($productos['venta_detalle_total'], MONEDA_DECIMALES, MONEDA_SEPARADOR_DECIMAL, MONEDA_SEPARADOR_MILLAR) . " " . MONEDA_NOMBRE; ?></td>
                <td>
                    <select name="desc"class="select_descuento" id="miSelect_<?php echo $cc; ?>" >
                        <option value="0">%0</option>
                        <option value="5">%5</option>
                        <option value="10">%10</option>
                        <option value="15">%15</option>
                    </select>
               
                <td>
                    <form class="FormularioAjax" action="<?php echo APP_URL; ?>app/ajax/ventaAjax.php" method="POST" autocomplete="off">
                        <input type="hidden" name="producto_codigo" value="<?php echo $productos['producto_codigo']; ?>">
                        <input type="hidden" name="modulo_venta" value="remover_producto">
                        <button type="submit" class="button is-danger is-rounded is-small" title="Remover producto">
                            <i class="fas fa-trash-restore fa-fw"></i>
                        </button>
                    </form>
                </td>
            </tr>

            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    var selectElement = document.getElementById("miSelect_<?php echo $cc; ?>");
                    var inputField = document.getElementById("sale_input_<?php echo $productos['producto_id']; ?>");
                    var scrollPosition = window.scrollY || window.pageYOffset; // Obtener posición de desplazamiento actual

                    // Verificar si hay un valor guardado en localStorage y establecer la opción seleccionada
                    var valorSeleccionado = localStorage.getItem("select_valor_<?php echo $productos['producto_id']; ?>");
                    if (valorSeleccionado) {
                        selectElement.value = valorSeleccionado;
                    }

                    // Restablecer la posición de desplazamiento después de la recarga
                    setTimeout(function() {
                        window.scrollTo(0, scrollPosition);
                    }, 0); // Retraso mínimo para asegurarse de que el navegador haya terminado de cargar completamente la página

                    // Agregar evento input al campo de entrada
                    inputField.addEventListener("input", function() {
                        // Obtener el valor seleccionado del select
                        var valorSeleccionado = selectElement.value;

                        // Guardar el valor seleccionado en localStorage
                        localStorage.setItem("select_valor_<?php echo $productos['producto_id']; ?>", valorSeleccionado);

                        // Llamar a la función actualizar_cantidad() cuando se modifica la cantidad
                        actualizar_cantidad('#sale_input_<?php echo  $productos['producto_id']; ?>', '<?php echo $productos['producto_id']; ?>', valorSeleccionado);
                    });

                    // Agregar evento change al select
                    selectElement.addEventListener("change", function() {
                        // Obtener el valor seleccionado del select
                        var valorSeleccionado = selectElement.value;

                        // Guardar el valor seleccionado en localStorage
                        localStorage.setItem("select_valor_<?php echo $productos['producto_id']; ?>", valorSeleccionado);

                        // Llamar a la función actualizar_cantidad() cuando se modifica el select
                        actualizar_cantidad('#sale_input_<?php echo $productos['producto_id']; ?>', '<?php echo $productos['producto_id']; ?>', valorSeleccionado);
                    });
                });
                
            </script>

            <?php
            $cc++;
            $_SESSION['venta_total'] += $productos['venta_detalle_total'];
        }
    }
    
      
    ?>
    <?php
    // Reiniciar $_SESSION['venta_total'] si no hay productos en el carrito
    if (!isset($_SESSION['datos_producto_venta']) || count($_SESSION['datos_producto_venta']) === 0) {
        $_SESSION['venta_total'] = 0;
    }
?>

    <?php if (isset($_SESSION['datos_producto_venta']) && count($_SESSION['datos_producto_venta']) >= 1) { ?>
    <tr class="has-text-centered">
        <td colspan="4"></td>
        <td class="has-text-weight-bold">TOTAL</td>
        <td class="has-text-weight-bold"><?php echo MONEDA_SIMBOLO . number_format($_SESSION['venta_total'], MONEDA_DECIMALES, MONEDA_SEPARADOR_DECIMAL, MONEDA_SEPARADOR_MILLAR) . " " . MONEDA_NOMBRE; ?></td>
        <td colspan="2"></td>
    </tr>
<?php } else { ?>
    <tr class="has-text-centered">
        <td colspan="8">No hay productos agregados</td>
    </tr>
<?php } ?>
</tbody>

                </table>
            </div>
        </div>

        <div class="column is-one-quarter">
            <h2 class="title has-text-centered">Datos de la venta</h2>
            <hr>
           <?php if (!isset($_SESSION['venta_total'])) {
                $_SESSION['venta_total'] = 0; // O el valor predeterminado que desees 
            }
             elseif($_SESSION['venta_total']>0){ ?>
            <form class="FormularioAjax" action="<?php echo APP_URL; ?>app/ajax/ventaAjax.php" method="POST" autocomplete="off" name="formsale" >
                        <input type="hidden" name="modulo_venta" value="registrar_venta">
                    <?php }else { ?>
                    
                    <?php } ?>

                        <div class="control mb-5">
                            <label>Fecha</label>
                            <input class="input" type="date" value="<?php echo date("Y-m-d"); ?>" readonly >
                        </div>

                        <label>Caja de ventas <?php echo CAMPO_OBLIGATORIO; ?></label><br>
                        <div class="select mb-5">
                            <select name="venta_caja">
                                <?php
                                    $datos_cajas=$insLogin->seleccionarDatos("Normal","caja","*",0);

                                    while($campos_caja=$datos_cajas->fetch()){
                                        if($campos_caja['caja_id']==$_SESSION['caja']){
                                            echo '<option value="'.$campos_caja['caja_id'].'" selected="" >Caja No.'.$campos_caja['caja_numero'].' - '.$campos_caja['caja_nombre'].' (Actual)</option>';
                                        }else{
                                            echo '<option value="'.$campos_caja['caja_id'].'">Caja No.'.$campos_caja['caja_numero'].' - '.$campos_caja['caja_nombre'].'</option>';
                                        }
                                    }
                                ?>
                            </select>
                        </div>
                        <br>

                        <label>Cliente</label>
                        <?php
                            if(isset($_SESSION['datos_cliente_venta']) && count($_SESSION['datos_cliente_venta'])>=1 && $_SESSION['datos_cliente_venta']['cliente_id']!=1){
                        ?>
                        <div class="field has-addons mb-5">
                            <div class="control">
                                <input class="input" type="text" readonly id="venta_cliente" value="<?php echo $_SESSION['datos_cliente_venta']['cliente_nombre']." ".$_SESSION['datos_cliente_venta']['cliente_apellido']; ?>" >
                            </div>
                            <div class="control">
                                <a class="button is-danger" title="Remove cliente" id="btn_remove_client" onclick="remover_cliente(<?php echo $_SESSION['datos_cliente_venta']['cliente_id']; ?>)">
                                    <i class="fas fa-user-times fa-fw"></i>
                                </a>
                            </div>
                        </div>
                        <?php 
                            }else{
                                $datos_cliente=$insLogin->seleccionarDatos("Normal","cliente WHERE cliente_id='1'","*",0);
                                if($datos_cliente->rowCount()==1){
                                    $datos_cliente=$datos_cliente->fetch();

                                    $_SESSION['datos_cliente_venta']=[
                                        "cliente_id"=>$datos_cliente['cliente_id'],
                                        "cliente_tipo_documento"=>$datos_cliente['cliente_tipo_documento'],
                                        "cliente_numero_documento"=>$datos_cliente['cliente_numero_documento'],
                                        "cliente_nombre"=>$datos_cliente['cliente_nombre'],
                                        "cliente_apellido"=>$datos_cliente['cliente_apellido']
                                    ];

                                }else{
                                    $_SESSION['datos_cliente_venta']=[
                                        "cliente_id"=>1,
                                        "cliente_tipo_documento"=>"N/A",
                                        "cliente_numero_documento"=>"N/A",
                                        "cliente_nombre"=>"Publico",
                                        "cliente_apellido"=>"General"
                                    ];
                                }
                        ?>
                        <div class="field has-addons mb-5">
                            <div class="control">
                                <input class="input" type="text" readonly id="venta_cliente" value="<?php echo $_SESSION['datos_cliente_venta']['cliente_nombre']." ".$_SESSION['datos_cliente_venta']['cliente_apellido']; ?>" >
                            </div>
                            <div class="control">
                                <a class="button is-info js-modal-trigger" data-target="modal-js-client" title="Agregar cliente" id="btn_add_client" >
                                    <i class="fas fa-user-plus fa-fw"></i>
                                </a>
                            </div>
                        </div>
                        <?php } ?>
                        <!--<div class="control mb-5">
                            <label>IVA (%)</label>
                            <input class="input" type="number" step="0.01" min="0" name="venta_iva" id="venta_iva" value="0">
                        </div>-->
                        <div class="control">
                            <label>Forma de pago</label><br>
                            <input type="radio" name="forma_pago" id="efectivo" value="EFECTIVO" onclick="habilitarTransferencia()" checked> Efectivo<br>
                            <input type="radio" name="forma_pago" id="transferencia" value="TRANSFERENCIA" onclick="habilitarTransferencia()"> Transferencia
                        </div>
                        <div class="control mb-3">
                            <label for="numero_comprobante">Número de comprobante</label>
                            <input class="input" type="text" name="numero_comprobante" id="numero_comprobante" placeholder="Número de comprobante" disabled>
                        </div>
                        <div class="control mb-3">
                            <label for="nom_banco">Banco</label>
                            <input class="input" type="text" name="nom_banco" id="nom_banco" placeholder="Nombre del Banco" oninput="this.value = this.value.toUpperCase();" disabled>
                        </div>
                        <div class="control mb-5">
                            <label>Total pagado por cliente <?php echo CAMPO_OBLIGATORIO; ?></label>
                            <input class="input" type="text" name="venta_abono" id="venta_abono" placeholder="$ 0.00" maxlength="25" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');">
                        </div>
                                
                        <div class="control mb-5">
                            <label>Cambio devuelto a cliente</label>
                            <input class="input" type="text" id="venta_cambio" placeholder="$ 0.00" readonly >
                        </div>

                        <h4 class="subtitle is-size-3 has-text-centered has-text-weight-bold mb-5">
                        <small>TOTAL A PAGAR: <?php echo isset($_SESSION['venta_total']) ? MONEDA_SIMBOLO.number_format($_SESSION['venta_total'], MONEDA_DECIMALES, MONEDA_SEPARADOR_DECIMAL, MONEDA_SEPARADOR_MILLAR)." ".MONEDA_NOMBRE : '0.00'; ?></small>
                        </h4>
                        <?php if($_SESSION['venta_total']>0){ ?>
                        <p class="has-text-centered">
                            <button type="submit" class="button is-info is-rounded"><i class="far fa-save"></i> &nbsp; Guardar venta</button>
                        </p>
                        <?php } ?>
                        <p class="has-text-centered pt-6">
                            <small>Los campos marcados con <?php echo CAMPO_OBLIGATORIO; ?> son obligatorios</small>
                        </p>
                        <input type="hidden" value="<?php echo number_format($_SESSION['venta_total'],MONEDA_DECIMALES,MONEDA_SEPARADOR_DECIMAL,""); ?>" id="venta_total_hidden">
            </form>
        </div>

    </div>
    <?php }else{ ?>
        <article class="message is-warning">
             <div class="message-header">
                <p>¡Ocurrio un error inesperado!</p>
             </div>
            <div class="message-body has-text-centered"><i class="fas fa-exclamation-triangle fa-2x"></i><br>No hemos podio seleccionar algunos datos sobre la empresa, por favor <a href="<?php echo APP_URL; ?>companyNew/" >verifique aquí los datos de la empresa</div>
        </article>
    <?php } 

?>
</div>

<!-- Modal buscar producto -->
<div class="modal" id="modal-js-product">
    <div class="modal-background"></div>
    <div class="modal-card">
        <header class="modal-card-head">
          <p class="modal-card-title is-uppercase"><i class="fas fa-search"></i> &nbsp; Buscar producto</p>
          <button class="delete" aria-label="close"></button>
        </header>
        <section class="modal-card-body">
            <div class="field mt-6 mb-6">
                <label class="label">NOMBRE, MODELO, EMPRESA, P.V.P, STOCK, PERCHA</label>
                <div class="control">
                    <input class="input" type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚñÑ ]{1,30}" name="input_codigo" id="input_codigo" maxlength="30" >
                </div>
            </div>
            <div class="container" id="tabla_productos"></div>
            <p class="has-text-centered">
                <button type="button" class="button is-link is-light" onclick="buscar_codigo()" ><i class="fas fa-search"></i> &nbsp; Buscar</button>
            </p>
        </section>
    </div>
</div>

<!-- Modal buscar cliente -->
<div class="modal" id="modal-js-client">
    <div class="modal-background"></div>
    <div class="modal-card">
        <header class="modal-card-head">
          <p class="modal-card-title is-uppercase"><i class="fas fa-search"></i> &nbsp; Buscar y agregar cliente</p>
          <button class="delete" aria-label="close"></button>
        </header>
        <section class="modal-card-body">
            <div class="field mt-6 mb-6">
                <label class="label">Documento, Nombre, Apellido, Teléfono</label>
                <div class="control">
                    <input class="input" type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚñÑ ]{1,30}" name="input_cliente" id="input_cliente" maxlength="30" >
                </div>
            </div>
            <div class="container" id="tabla_clientes"></div>
            <p class="has-text-centered">
                <button type="button" class="button is-link is-light" onclick="redireccionarClienteNuevo()" ><i class="fas fa-search"></i> &nbsp; Registrar</button>
            </p>
        </section>
    </div>
</div>

<script>
    /*redirigir a regitrar nuevo cliente */
    function redireccionarClienteNuevo() {
    // Redirige a la página ClienteNew
    window.location.href = "../clientNew/";
}


    /* Detectar cuando se envia el formulario para agregar producto */
    let sale_form_barcode = document.querySelector("#sale-barcode-form");
    sale_form_barcode.addEventListener('submit', function(event){
        event.preventDefault();
        setTimeout('agregar_producto()',100);
    });


    /* Detectar cuando escanea un codigo en formulario para agregar producto */
    let sale_input_barcode = document.querySelector("#sale-barcode-input");
    sale_input_barcode.addEventListener('paste',function(){
        setTimeout('agregar_producto()',100);
    });


    /* Agregar producto */
    function agregar_producto(){
        let codigo_producto=document.querySelector('#sale-barcode-input').value;

        codigo_producto=codigo_producto.trim();

        if(codigo_producto!=""){
            let datos = new FormData();
            datos.append("producto_codigo", codigo_producto);
            datos.append("modulo_venta", "agregar_producto");

            fetch('<?php echo APP_URL; ?>app/ajax/ventaAjax.php',{
                method: 'POST',
                body: datos
            })
            .then(respuesta => respuesta.json())
            .then(respuesta =>{
                return alertas_ajax(respuesta);
            });

        }else{
            Swal.fire({
                icon: 'error',
                title: 'Ocurrió un error inesperado',
                text: 'Debes de introducir el código del producto',
                confirmButtonText: 'Aceptar'
            });
        }
    }


    /*----------  Buscar codigo  ----------*/
    function buscar_codigo() {
    // Obtener el valor del campo de entrada
    let input_codigo = document.querySelector('#input_codigo').value;

    // Eliminar espacios en blanco al inicio y al final del valor
    input_codigo = input_codigo.trim();

    // Verificar si el campo de entrada no está vacío
    if (input_codigo !== "") {
        // Crear un objeto FormData para enviar los datos al servidor
        let datos = new FormData();
        // Agregar el valor del campo de entrada al objeto FormData
        datos.append("buscar_codigo", input_codigo);
        // Especificar el módulo de venta para la búsqueda
        datos.append("modulo_venta", "buscar_codigo");

        // Realizar una solicitud fetch al servidor
        fetch('<?php echo APP_URL; ?>app/ajax/ventaAjax.php', {
                method: 'POST',
                body: datos
            })
            // Procesar la respuesta del servidor como texto
            .then(respuesta => respuesta.text())
            // Manipular la respuesta para actualizar la tabla de productos
            .then(respuesta => {
                let tabla_productos = document.querySelector('#tabla_productos');
                tabla_productos.innerHTML = respuesta;
            });

    } else {
        // Si el campo de entrada está vacío, mostrar un mensaje de error
        /*Swal.fire({
            icon: 'error',
            title: 'Ocurrió un error inesperado',
            text: 'Debes de introducir el Nombre, Marca o Modelo del producto',
            confirmButtonText: 'Aceptar'
        });*/
    }
}

// Agregar un evento input al campo de entrada para activar la búsqueda dinámicamente
document.querySelector('#input_codigo').addEventListener('input', buscar_codigo);


    /*----------  Agregar codigo  ----------*/
    function agregar_codigo($codigo){
        document.querySelector('#sale-barcode-input').value=$codigo;
        setTimeout('agregar_producto()',100);
    }


    /* Actualizar cantidad de producto */
    function actualizar_cantidad(id, codigo, desc) {
    // Obtener la cantidad del producto del elemento con el ID proporcionado
    let cantidad = document.querySelector(id).value;

    // Eliminar espacios en blanco alrededor de la cantidad y del código
    cantidad = cantidad.trim();
    codigo.trim();

    // Verificar si la cantidad es mayor que cero
    if (cantidad > 0) {
        // Crear un nuevo objeto FormData para enviar los datos por AJAX
        let datos = new FormData();
        datos.append("producto_codigo", codigo);
        datos.append("producto_cantidad", cantidad);
        datos.append("descuento", desc); // Añadir el descuento al FormData
        datos.append("modulo_venta", "actualizar_producto");

        // Realizar la solicitud AJAX utilizando fetch
        fetch('<?php echo APP_URL; ?>app/ajax/ventaAjax.php', {
                method: 'POST',
                body: datos
            })
            .then(respuesta => respuesta.json())
            .then(respuesta => {
                // Manejar la respuesta JSON, por ejemplo, mostrando una alerta
                return alertas_ajax(respuesta);
            });
    } else {
        // La cantidad es igual o menor a cero, puedes agregar aquí una acción adicional si lo deseas
    }
}



    /*----------  Buscar cliente  ----------*/
    function buscar_cliente() {
    // Obtener el valor del campo de entrada
    let input_cliente = document.querySelector('#input_cliente').value;

    // Eliminar espacios en blanco al inicio y al final del valor
    input_cliente = input_cliente.trim();

    // Verificar si el campo de entrada no está vacío
    if (input_cliente !== "") {
        // Crear un objeto FormData para enviar los datos al servidor
        let datos = new FormData();
        // Agregar el valor del campo de entrada al objeto FormData
        datos.append("buscar_cliente", input_cliente);
        // Especificar el módulo de venta para la búsqueda
        datos.append("modulo_venta", "buscar_cliente");

        // Realizar una solicitud fetch al servidor
        fetch('<?php echo APP_URL; ?>app/ajax/ventaAjax.php', {
                method: 'POST',
                body: datos
            })
            // Procesar la respuesta del servidor como texto
            .then(respuesta => respuesta.text())
            // Manipular la respuesta para actualizar la tabla de clientes
            .then(respuesta => {
                let tabla_clientes = document.querySelector('#tabla_clientes');
                tabla_clientes.innerHTML = respuesta;
            });

    } else {
        // Si el campo de entrada está vacío, mostrar un mensaje de error
        /*Swal.fire({
            icon: 'error',
            title: 'Ocurrió un error inesperado',
            text: 'Debes de introducir el Numero de documento, Nombre, Apellido o Teléfono del cliente',
            confirmButtonText: 'Aceptar'
        });*/
    }
}

// Agregar un evento input al campo de entrada para activar la búsqueda dinámicamente
document.querySelector('#input_cliente').addEventListener('input', buscar_cliente);


    /*----------  Agregar cliente  ----------*/
    function agregar_cliente(id){

        Swal.fire({
            title: '¿Quieres agregar este cliente?',
            text: "Se va a agregar este cliente para realizar una venta",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Si, agregar',
            cancelButtonText: 'No, cancelar'
        }).then((result) => {
            if (result.isConfirmed){

                let datos = new FormData();
                datos.append("cliente_id", id);
                datos.append("modulo_venta", "agregar_cliente");

                fetch('<?php echo APP_URL; ?>app/ajax/ventaAjax.php',{
                    method: 'POST',
                    body: datos
                })
                .then(respuesta => respuesta.json())
                .then(respuesta =>{
                    return alertas_ajax(respuesta);
                });

            }
        });
    }


    /*----------  Remover cliente  ----------*/
    function remover_cliente(id){

        Swal.fire({
            title: '¿Quieres remover este cliente?',
            text: "Se va a quitar el cliente seleccionado de la venta",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Si, remover',
            cancelButtonText: 'No, cancelar'
        }).then((result) => {
            if (result.isConfirmed){

                let datos = new FormData();
                datos.append("cliente_id", id);
                datos.append("modulo_venta", "remover_cliente");

                fetch('<?php echo APP_URL; ?>app/ajax/ventaAjax.php',{
                    method: 'POST',
                    body: datos
                })
                .then(respuesta => respuesta.json())
                .then(respuesta =>{
                    return alertas_ajax(respuesta);
                });

            }
        });
    }

    /*----------  Calcular cambio  ----------*/
    let venta_abono_input = document.querySelector("#venta_abono");
    venta_abono_input.addEventListener('keyup', function(e){
        e.preventDefault();

        let abono=document.querySelector('#venta_abono').value;
        abono=abono.trim();
        abono=parseFloat(abono);

        let total=document.querySelector('#venta_total_hidden').value;
        total=total.trim();
        total=parseFloat(total);

        if(abono>=total){
            cambio=abono-total;
            cambio=parseFloat(cambio).toFixed(<?php echo MONEDA_DECIMALES; ?>);
            document.querySelector('#venta_cambio').value=cambio;
        }else{
            document.querySelector('#venta_cambio').value="0.00";
        }
    });

</script>
<script>
    function habilitarTransferencia() {
    var transferenciaRadioButton = document.getElementById("transferencia");
    var numeroComprobanteInput = document.getElementById("numero_comprobante");
    var nomBancoInput = document.getElementById("nom_banco");

    if (transferenciaRadioButton.checked) {
        numeroComprobanteInput.disabled = false;
        nomBancoInput.disabled = false;
    } else {
        numeroComprobanteInput.disabled = true;
        nomBancoInput.disabled = true;
        numeroComprobanteInput.value = ''; // Limpiar el valor del input cuando se deshabilite
        nomBancoInput.value='';
    }
}

</script>
<?php if($_SESSION['venta_total']>0){ ?>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Agregar evento submit al formulario de venta
            document.forms["formsale"].addEventListener("submit", function(event) {
                // Limpiar el almacenamiento local al enviar el formulario
                localStorage.clear();
            });
        });
    </script>
<?php } ?>

<?php
    include "./app/views/inc/print_invoice_script.php";
?>