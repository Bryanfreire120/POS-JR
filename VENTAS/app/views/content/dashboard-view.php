<div class="container is-fluid">
	<h1 class="title">Dashboard JC</h1>
  	<div class="columns is-flex is-justify-content-center">
    	<figure class="image is-128x128">
    		<?php
    			if(is_file("./app/views/fotos/".$_SESSION['foto'])){
    				echo '<img class="is-rounded" src="'.APP_URL.'app/views/fotos/'.$_SESSION['foto'].'">';
    			}else{
    				echo '<img class="is-rounded" src="'.APP_URL.'app/views/fotos/default.png">';
    			}
    		?>
		</figure>
  	</div>
  	<div class="columns is-flex is-justify-content-center">
  		<h2 class="subtitle">¡Bienvenido <?php echo $_SESSION['nombre']." ".$_SESSION['apellido']; ?>!</h2>
  	</div>
</div>

<?php
	$total_cajas=$insLogin->seleccionarDatos("Normal","caja","caja_id",0);
	$total_usuarios=$insLogin->seleccionarDatos("Normal","usuario WHERE usuario_id!='1' AND usuario_id!='".$_SESSION['id']."'","usuario_id",0);
	$total_clientes=$insLogin->seleccionarDatos("Normal","cliente WHERE cliente_id!='1'","cliente_id",0);
	$total_categorias=$insLogin->seleccionarDatos("Normal","categoria","categoria_id",0);
	$total_productos=$insLogin->seleccionarDatos("Normal","producto","producto_id",0);
	$total_ventas=$insLogin->seleccionarDatos("Normal","venta","venta_id",0);
?>

<style>
        /* Estilos para los elementos del nivel */
        .level-item.has-text-centered {
            flex-basis: 33.3333%; /* Distribuir los elementos equitativamente */
            text-align: center; /* Alinear el texto al centro */
        }

        /* Estilos para los títulos y subtítulos */
        .level-item.has-text-centered .heading, 
        .level-item.has-text-centered .title {
            margin-top: 0.3rem; /* Espaciado entre el ícono y el texto */
        }

        /* Estilo para el texto de la categoría */
        .level-item.has-text-centered .heading {
            font-size: 1.6rem; /* Tamaño de fuente del texto de la categoría */
            margin-top: 0rem;
            font-weight: bold; /* Negrita para el texto de la categoría */
        }

        /* Estilo para el número de elementos */
        .level-item.has-text-centered .title {
            font-size: 1.4rem; /* Tamaño de fuente del número de elementos */
            padding-bottom: 10px; /* Espaciado inferior */
            margin-top: auto; /* Alinear al fondo */
        }

        /* Ajustar el tamaño de los íconos */
        .level-item.has-text-centered i {
            font-size: 3.5rem; /* Tamaño de los íconos */
        }

        /* Estilos para los cuadros de opciones */
/* Estilos para los cuadros de opciones */
.level-item.has-text-centered a {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center; /* Centrar verticalmente */
    height: 250px; /* Aumento del tamaño de la altura */
    width: 250px; /* Aumento del tamaño del ancho */
    margin: 10px;
    text-decoration: none;
    color: var(--accent-color);
    border: 1px solid var(--border-color);
    border-radius: 3px;
    transition: all .2s ease-in-out;
    background-color: #FFF;
    /* Agregar sombra y transición al color de fondo */
    box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
    transition: background-color 0.3s ease;
}

        /* Estilo al pasar el mouse por encima */
        .level-item.has-text-centered a:hover {
            background-color: #f0f0f0; /* Color de fondo al pasar el mouse */
        }
    </style>


<div class="container pb-6 pt-6">
	<div class="columns pb-6">
		<div class="column">
			<nav class="level is-mobile">
				<?php if($_SESSION["id_cargo"]=="1"):?>
			  	<div class="level-item has-text-centered">
				    <a href="<?php echo APP_URL; ?>cashierList/">
					<p class="heading"><i></i> &nbsp; Cajas</p>
				      	<p class="heading"><i class="fas fa-cash-register fa-fw"></i> </p>
				      	<p class="title"><?php echo $total_cajas->rowCount(); ?> Registradas</p>
				    </a>
			  	</div>
			  	<div class="level-item has-text-centered">
			    	<a href="<?php echo APP_URL; ?>userList/">
					<p class="heading"><i></i> &nbsp; Usuarios</p>
			      		<p class="heading"><i class="fas fa-users fa-fw"></i> </p>
			      		<p class="title"><?php echo $total_usuarios->rowCount(); ?> Registrados</p>
			    	</a>
			  	</div>
			  	<div class="level-item has-text-centered">
				    <a href="<?php echo APP_URL; ?>clientList/">
					<p class="heading"><i></i> &nbsp; Clientes</p>
				      	<p class="heading"><i class="fas fa-address-book fa-fw"></i> </p>
				      	<p class="title"><?php echo $total_clientes->rowCount(); ?> Registrados</p>
				    </a>
			  	</div>
			</nav>
		</div>
	</div>

	<div class="columns pt-6">
		<div class="column">
			<nav class="level is-mobile">
				<div class="level-item has-text-centered">
				    <a href="<?php echo APP_URL; ?>categoryList/">
					<p class="heading"><i></i> &nbsp; Categorías</p>
				      <p class="heading"><i class="fas fa-tags fa-fw"></i> </p>
				      <p class="title"><?php echo $total_categorias->rowCount(); ?> Registradas</p>
				    </a>
			  	</div>
			  	<div class="level-item has-text-centered">
				    <a href="<?php echo APP_URL; ?>productList/">
					<p class="heading"><i></i> &nbsp; Productos</p>
				      	<p class="heading"><i class="fas fa-cubes fa-fw"></i>  </p>
				      	<p class="title"><?php echo $total_productos->rowCount(); ?> Registrados</p>
				    </a>
			  	</div>
			  	<div class="level-item has-text-centered">
			    	<a href="<?php echo APP_URL; ?>saleList/">
					<p class="heading"><i></i> &nbsp; Ventas</p>
			      		<p class="heading"><i class="fas fa-shopping-cart fa-fw"></i> </p>
			      		<p class="title"><?php echo $total_ventas->rowCount(); ?> Registradas</p>
			    	</a>
			  	</div>
				 
			</nav>
		</div>
	</div>
	<div class="columns pt-6">
		<div class="column">
	<div class="level-item has-text-centered">
			    	<a href="<?php echo APP_URL; ?>reportes/">
					<p class="heading"><i></i> &nbsp; Reportes</p>
			      		<p class="heading"><i class="far fa-file-pdf fa-fw"></i> </p>
			      		<p class="title"><?php echo $total_ventas->rowCount(); ?> Registradas</p>
			    	</a>
			  	</div>
		<?php endif;?>
		<?php if($_SESSION["id_cargo"]==2):?>
		<div class="columns pt-6">
		<div class="column">
			<nav class="level is-mobile">
			<div class="level-item has-text-centered">
				    <a href="<?php echo APP_URL; ?>clientList/">
					<p class="heading"><i></i> &nbsp; Clientes</p>
				      	<p class="heading"><i class="fas fa-address-book fa-fw"></i> </p>
				      	<p class="title"><?php echo $total_clientes->rowCount(); ?> Registrados</p>
				    </a>
			  	</div>
				 	<div class="level-item has-text-centered">
				    <a href="<?php echo APP_URL; ?>productList/">
					<p class="heading"><i></i> &nbsp; Productos</p>
				      	<p class="heading"><i class="fas fa-cubes fa-fw"></i>  </p>
				      	<p class="title"><?php echo $total_productos->rowCount(); ?> Registrados</p>
				    </a>
			  	</div>
			  	<div class="level-item has-text-centered">
			    	<a href="<?php echo APP_URL; ?>saleList/">
					<p class="heading"><i></i> &nbsp; Ventas</p>
			      		<p class="heading"><i class="fas fa-shopping-cart fa-fw"></i> </p>
			      		<p class="title"><?php echo $total_ventas->rowCount(); ?> Registradas</p>
			    	</a>
			  	</div>
				 
			</nav>
		</div>
	</div>

			<?php endif;?>			
		  </div>
	</div>
</div>
