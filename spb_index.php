<?php
include ("includes/datosconfig.php");
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
die("Connection failed: " . $conn->connect_error);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">

<?php $ssql = "Select * from contacto WHERE id = 1"; 
$result = $conn->query($ssql);
  if ($result->num_rows > 0) {
      // output data of each row
      while($row = $result->fetch_assoc()) { $titulo_sitio = $row["titulo"]; $telefono = $row["telefono"]; $telefono2 = $row["telefono2"]; $email = $row["email"]; $email_envio = $row["email_envio"]; $direccion = $row["direccion"]; $nom_direccion = $row["nom_direccion"]; $direccion2 = $row["direccion2"]; $nom_direccion2 = $row["nom_direccion2"]; $logo = $row["logo"]; $logoresp = $row["logoresp"]; $imagen = $row["imagen"]; $slogan = $row["slogan"]; $resumen = $row["resumen"]; $t_intro = $row["t_intro"]; $intro = $row["intro"]; $horario = $row["horario"]; $horario2 = $row["horario2"]; $icono = $row["icono"]; $url = $row["url"]; $tx_lineas = $row["tx_lineas"]; $popup = $row["popup"]; $imagen_popup = $row["imagen_popup"]; $vinculo_popup = $row["vinculo_popup"]; $blank_popup = $row["blank_popup"]; $ciudad = $row["ciudad"]; ?>
<title><?php echo $titulo_sitio; ?> - <?php echo $row["slogan"]; ?></title>
<meta name="description" content="<?php echo $row["resumen"]; ?>"/>
<?php }} else {
      echo "";
  } ?>

<!-- Fav Icon -->
<link rel="icon" href="<?php echo $icono ?>" type="image/x-icon">
<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css?family=Arimo:400,400i,700,700i&display=swap" rel="stylesheet">

<!-- Stylesheets -->
<link href="assets/css/font-awesome-all.css" rel="stylesheet">
<link href="assets/css/flaticon.css" rel="stylesheet">
<link href="assets/css/owl.css" rel="stylesheet">
<link href="assets/css/bootstrap.css" rel="stylesheet">
<link href="assets/css/jquery.fancybox.min.css" rel="stylesheet">
<link href="assets/css/animate.css" rel="stylesheet">
<link href="assets/css/nice-select.css" rel="stylesheet">
<link href="assets/css/color.css" rel="stylesheet">
<link href="assets/css/rtl.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<link href="assets/css/responsive.css" rel="stylesheet">

</head>


<!-- page wrapper -->
<body class="boxed_wrapper ltr">

    <!-- Preloader -->
    <div class="loader-wrap">
        <div class="preloader style-two"><div class="preloader-close">Cerrar precarga</div></div>
        <div class="layer layer-one"><span class="overlay"></span></div>
        <div class="layer layer-two"><span class="overlay"></span></div>        
        <div class="layer layer-three"><span class="overlay"></span></div>        
    </div>
	
	<?php if ($popup == 1) { ?>
	<div class="modal">
	<div class="ventana">
		<a href="<?php echo $vinculo_popup ?>" target="<?php if($blank_popup == 1) { echo "_blank"; } else { echo ""; } ?>"><img src="<?php echo $imagen_popup ?>" alt="" /></a>
		<span class="cerrar">x</span>
	</div>
</div>
	<?php } else { echo ""; } ?> 


    <!-- search-popup -->
    <div id="search-popup" class="search-popup">
        <div class="close-search"><span>Cerrar</span></div>
        <div class="popup-inner">
            <div class="overlay-layer"></div>
            <div class="search-form">
                <form method="post" action="index.html">
                    <div class="form-group">
                        <fieldset>
                            <input type="search" class="form-control" name="search-input" value="" placeholder="Buscar aquí" required >
                            <input type="submit" value="BUSCAR" class="theme-btn style-four">
                        </fieldset>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- search-popup end -->


    <!-- main header -->
    <header class="main-header style-two">
        <div class="header-top">
            <div class="auto-container">
                <div class="top-inner clearfix">
                    <div class="top-right pull-right">
                        <ul class="social-links clearfix">
                            <li>Encuéntrenos en</li>
							<?php $ssqlred = "Select * from redes WHERE publicar = 1 ORDER BY prioridad";
											$resultred = $conn->query( $ssqlred );
											while ( $rowred = $resultred->fetch_assoc() ) { $vinculored = $rowred["vinculo"]; $nombrered = $rowred["red"]; ?>
                            <li><a href="<?php echo $vinculored; ?>"><i class="fab fa-<?php echo $nombrered; ?>"></i></a></li>
							<?php } ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="header-upper">
            <div class="auto-container">
                <div class="upper-inner clearfix">
                    <div class="logo-box pull-left">
                        <figure class="logo"><a href="https://<?php echo $url ?>"><img src="<?php echo $logo ?>" alt="<?php echo $titulo_sitio ?>"></a></figure>
                    </div>
                    <div class="info-box pull-right">
                        <ul class="info-list clearfix">
                            <li>
                                <i class="fas fa-phone-volume"></i>
                                <p>Teléfono<br /><a href="tel:<?php echo $telefono ?>"><?php echo $telefono ?></a></p>
                            </li>
                            <li>
                                <i class="fas fa-map-marker-alt"></i>
                                <p><?php echo $direccion ?><br /><?php echo $ciudad ?></p>
                            </li>
                            <li>
                                <i class="far fa-envelope"></i>
								<p>Email <br /><?php echo $email ?></p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="header-lower">
            <div class="outer-box">
                <div class="auto-container">
                    <div class="menu-area clearfix">
                        <!--Mobile Navigation Toggler-->
                        <div class="mobile-nav-toggler">
                            <i class="icon-bar"></i>
                            <i class="icon-bar"></i>
                            <i class="icon-bar"></i>
                        </div>
                        <nav class="main-menu navbar-expand-md navbar-light">
                            <div class="collapse navbar-collapse show clearfix" id="navbarSupportedContent">
                                <?php include("menu.php"); ?>
                            </div>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

        <!--sticky Header-->
        <div class="sticky-header">
            <div class="auto-container">
                <div class="outer-box clearfix">
                    <div class="logo-box pull-left">
                        <figure class="logo"><a href="<?php echo $url ?>"><img src="<?php echo $logoresp ?>" alt="<?php echo $titulo_sitio ?>"></a></figure>
                    </div>
                    <div class="menu-area pull-right">
                        <nav class="main-menu clearfix">
                            <!--Keep This Empty / Menu will come through Javascript-->
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- main-header end -->

    <!-- Mobile Menu  -->
    <div class="mobile-menu">
        <div class="menu-backdrop"></div>
        <div class="close-btn"><i class="fas fa-times"></i></div>
        
        <nav class="menu-box">
            <div class="nav-logo"><a href="<?php echo $url ?>"><img src="<?php echo $logoresp ?>" alt="<?php echo $titulo_sitio ?>" title=""></a></div>
            <div class="menu-outer"><!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header--></div>
            <div class="contact-info">
                <h4>Información de contacto</h4>
                <ul>
                    <li><?php echo $direccion ?>, <?php echo $ciudad ?></li>
                    <li><a href="tel:<?php echo $telefono ?>"><?php echo $telefono ?></a></li>
                    <li><a href="mailto:<?php echo $email ?>"><?php echo $email ?></a></li>
                </ul>
            </div>
            <div class="social-links">
                <ul class="clearfix">
					<?php $ssqlredres = "Select * from redes WHERE publicar = 1 ORDER BY prioridad";
											$resultredres = $conn->query( $ssqlredres );
											while ( $rowredres = $resultredres->fetch_assoc() ) { $vinculoredres = $rowredres["vinculo"]; $nombreredres = $rowredres["red"]; ?>
                    <li><a href="<?php echo $vinculoredres ?>"><span class="fab fa-<?php echo $nombreredres ?>"></span></a></li>
					<?php } ?>
                </ul>
            </div>
        </nav>
    </div><!-- End Mobile Menu -->


    <!-- banner-section -->
    <section class="banner-section style-two">
        <div class="banner-carousel owl-theme owl-carousel owl-dots-none">
			<?php $ssqlslide = "Select * from slider WHERE publicar = 1 ORDER BY 'prioridad'";
			//Ejecuto la consulta 
			$resultslide = $conn->query( $ssqlslide );
			while ( $rowslide = $resultslide->fetch_assoc() ) { ?>
            <div class="slide-item">
                <div class="image-layer" style="background-image:url(<? echo $rowslide["imagen"]; ?>)"></div>
                <div class="auto-container">
                    <div class="content-box">
                        <h1><?php echo $rowslide["titulo"]; ?></h1>
                        <p><?php echo $rowslide["subtitulo"]; ?></p>
                    </div>  
                </div>
            </div>
			<?php } ?>
        </div>
    </section>
    <!-- banner-section end -->


    <!-- about-style-two -->
    <section class="about-style-two">
        <div class="pattern-layer" style="background-image: url(assets/images/shape/shape-4.png);"></div>
        <div class="auto-container">
            <div class="row clearfix">
                <div class="col-lg-7 col-md-12 col-sm-12 content-column">
                    <div id="content_block_three">
                        <div class="content-box">
                            <div class="sec-title style-two">
                                <h5>Nosotros</h5>
                                <h2><? echo $t_intro; ?></h2>
                            </div>
                            <div class="text">
                                <p><? echo $intro; ?></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 col-md-12 col-sm-12 image-column">
                    <div id="image_block_two">
                        <div class="image-box">
                            <figure class="image"><img src="<?php echo $imagen; ?>" alt="<?php echo $titulo_sitio; ?>"></figure>
                            <div class="content-box">
                                <i class="fas fa-headphones-alt"></i>
                                <h5>Llámenos <a href="tel:<?php echo $telefono; ?>"><?php echo $telefono; ?></a></h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- about-style-two end -->


    <!-- service-style-two -->
    <section class="service-style-two bg-color-2">
        <div class="pattern-layer" style="background-image: url(assets/images/shape/shape-5.png);"></div>
        <div class="auto-container">
            <div class="sec-title light centred">
                <h5>PRODUCTOS Y SERVICIOS</h5>
                <h2><?php echo $titulo_sitio ?></h2>
                <p style="color: #FFFFFF;"><?php echo $slogan ?></p>
            </div>
            <div class="row clearfix">
				<?php $ssqlsec = "Select * from secciones WHERE en_menu = 1 AND seccion != 'nosotros' AND publicar = 1 ORDER BY 'prioridad'";
			//Ejecuto la consulta 
			$resultsec = $conn->query( $ssqlsec );
			while ( $rowsec = $resultsec->fetch_assoc() ) { ?>
                <div class="col-lg-3 col-md-6 col-sm-12 single-column">
                    <div class="single-item">
                        <figure class="icon-box"><img src="<?php echo $rowsec['imagen'] ?>" alt="<?php echo $rowsec['seccion'] ?>"></figure>
                        <h3 style="color: #FFFFFF;"><?php echo $rowsec['nombre'] ?></h3>
                    </div>
                </div>
				<?php } ?>
            </div>
        </div>
    </section>
    <!-- service-style-two end -->
	
    <!-- news-section -->
    <section class="news-section style-two">
        <div class="auto-container">
            <div class="sec-title centred">
                <h5></h5>
                <h2>Novedades</h2>
            </div>
            <div class="row clearfix">
				<?php $ssqlnov = "Select * from articulos WHERE seccion = 'novedades' AND publicar = 1 ORDER BY prioridad";
			//Ejecuto la consulta 
			$resultnov = $conn->query( $ssqlnov );
			while ( $rownov = $resultnov->fetch_assoc() ) { $vinculonov = $rownov['vinculo']; $blanknov = $rownov['blank']; ?>
                <div class="col-lg-4 col-md-6 col-sm-12 news-block">
                    <div class="news-block-one wow fadeInUp animated animated" data-wow-delay="00ms" data-wow-duration="1500ms">
                        <div class="inner-box">
                            <figure class="image-box"><a href="novedad.php?id=<?php echo $rownov['id'] ?>&slug=<?php echo $rownov['slug'] ?>"><img src="<?php echo $rownov['imagen'] ?>" alt="<?php echo $rownov['titulo'] ?>"></a></figure>
                            <div class="lower-content">
                                <h3><a href="novedad.php?id=<?php echo $rownov['id'] ?>&slug=<?php echo $rownov['slug'] ?>"><?php echo $rownov['titulo'] ?></a></h3>
                                <p><?php echo $rownov['resumen'] ?></p>
                                <div class="link"><a href="novedad.php?id=<?php echo $rownov['id'] ?>&slug=<?php echo $rownov['slug'] ?>"><i class="fas fa-arrow-right"></i><span>Leer más</span></a></div>
                            </div>
                        </div>
                    </div>
                </div>
				<?php } ?>
            </div>
        </div>
    </section>
    <!-- news-section end -->


    <!-- clients-section -->
    <section class="clients-section">
        <div class="auto-container">
            <div class="clients-carousel owl-carousel owl-theme owl-dots-none owl-nav-none">
				<?php $ssqlrep = "Select * from representados WHERE publicar = 1 ORDER BY prioridad";
			//Ejecuto la consulta 
			$resultrep = $conn->query( $ssqlrep );
			while ( $rowrep = $resultrep->fetch_assoc() ) { ?>
                <figure class="client-logo"><a href="<?php echo $rowrep['web'] ?>" target="_blank"><img src="<?php echo $rowrep['logo'] ?>" alt="<?php echo $rowrep['nombre'] ?>"></a></figure>
				<?php } ?>
            </div>
        </div>
    </section>
    <!-- clients-section end -->


    <!-- main-footer -->
    <footer class="main-footer alternet-3">
        <!--
        <div class="footer-upper">
            <div class="auto-container">
                <div class="upper-inner clearfix">
                    <div class="text pull-left">
                        <h2>Pagos en línea</h2>
                        <p>Biotech</p>
                    </div>
                    <div class="btn-box pull-right">
                        <a href="https://opimed.com/credibanco/" target="_blank">Credibanco</a>
                    </div>
					<div class="btn-box pull-right">
                        <a href="https://www.psepagos.co/PSEHostingUI/ShowTicketOffice.aspx?ID=6509" target="_blank">PSE</a>
                    </div>
                </div>
            </div>
        </div>-->
		<div class="footer-top">
            <div class="auto-container">
                <div class="widget-section">
                    <div class="row clearfix">
                        <div class="col-lg-6 col-md-6 col-sm-12 footer-column">
                            <div class="footer-widget logo-widget">
                                <figure class="footer-logo"><a href="index.html"><img src="assets/images/mobile-logo.png" alt=""></a></figure>
                                <div class="text">
                                    <p><?php echo $slogan ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-12 footer-column">
                            <div class="footer-widget logo-widget">
                                <div class="widget-content">
                                    <ul class="info-list clearfix">
                                    <li><i class="fas fa-map-marker-alt"></i><?php echo $direccion ?>, <?php echo $ciudad ?></li>
                                    <li><i class="fas fa-envelope"></i>Email <a href="mailto:<?php echo $email ?>"><?php echo $email ?></a></li>
                                    <li><i class="fas fa-headphones"></i>Teléfonos: <a href="tel:<?php echo $telefono ?>"><?php echo $telefono ?> - <?php echo $telefono2 ?></a></li>
                                </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
    </footer>
    <!-- main-footer end -->



    <!--Scroll to top-->
    <button class="scroll-top style-two scroll-to-target" data-target="html">
        <span class="fa fa-arrow-up"></span>
    </button>

<!-- jequery plugins -->
<script src="assets/js/jquery.js"></script>
<script src="assets/js/popper.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/owl.js"></script>
<script src="assets/js/wow.js"></script>
<script src="assets/js/validation.js"></script>
<script src="assets/js/jquery.fancybox.js"></script>
<script src="assets/js/appear.js"></script>
<script src="assets/js/jquery.countTo.js"></script>
<script src="assets/js/scrollbar.js"></script>
<script src="assets/js/nav-tool.js"></script>
<script src="assets/js/TweenMax.min.js"></script>
<script src="assets/js/circle-progress.js"></script>
<script src="assets/js/jquery.nice-select.min.js"></script>

<!-- main-js -->
<script src="assets/js/script.js"></script>

</body><!-- End of .page_wrapper -->
</html>
