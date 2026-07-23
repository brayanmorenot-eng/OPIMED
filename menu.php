<ul class="navigation clearfix">
  <li class="current"><a href="https://<?php echo $url ?>">Inicio</a></li>
  <?php $ssqlmenu = "Select * from secciones WHERE en_menu = 1 AND publicar = 1 ORDER BY prioridad";
		$resultmenu = $conn->query( $ssqlmenu );
		while ( $rowmenu = $resultmenu->fetch_assoc() ) { ?>
  <li><a href="contenido.php?seccion=<?php echo $rowmenu['slug'] ?>"><?php echo $rowmenu['nombre'] ?></a></li>
	<?php } ?>
  <li><a href="contacto.php">Contacto</a></li>
</ul>