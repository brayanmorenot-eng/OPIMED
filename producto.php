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
      while($row = $result->fetch_assoc()) { $titulo_sitio = $row["titulo"]; $telefono = $row["telefono"]; $telefono2 = $row["telefono2"]; $email = $row["email"]; $email_envio = $row["email_envio"]; $direccion = $row["direccion"]; $nom_direccion = $row["nom_direccion"]; $direccion2 = $row["direccion2"]; $nom_direccion2 = $row["nom_direccion2"]; $logo = $row["logo"]; $logoresp = $row["logoresp"]; $imagen = $row["imagen"]; $slogan = $row["slogan"]; $resumen = $row["resumen"]; $t_intro = $row["t_intro"]; $intro = $row["intro"]; $horario = $row["horario"]; $horario2 = $row["horario2"]; $icono = $row["icono"]; $url = $row["url"]; $tx_lineas = $row["tx_lineas"]; $popup = $row["popup"]; $imagen_popup = $row["imagen_popup"]; $vinculo_popup = $row["vinculo_popup"]; $blank_popup = $row["blank_popup"]; $ciudad = $row["ciudad"]; $banner = $row["banner"]; ?>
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
                        <!--
                        <div class="menu-right-content clearfix">
                            <div class="search-btn">
                                <button type="button" class="search-toggler"><i class="flaticon-search-1"></i></button>
                            </div>
                            <div class="btn-box">
                                <a href="https://<?php echo $url; ?>/intranet" class="theme-btn style-two">Intranet</a>
                            </div>
                        </div>
                        -->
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

	<!--Page Title-->
    <section class="page-title centred" style="background-image: url(<?php echo $banner; ?>);">
        <div class="auto-container">
            <div class="content-box clearfix">
				<?php $ssqltit = "Select nombre,categoria,id,publicar from productos WHERE id = '".$_GET['id']."' AND publicar = 1"; 
$resulttit = $conn->query($ssqltit);
      // output data of each row
      while($rowtit = $resulttit->fetch_assoc()) { ?>
                <h1><?php echo $rowtit['nombre'] ?></h1>
                <ul class="bread-crumb clearfix">
                    <li><a href="<?php echo $url ?>">Inicio</a></li>
					<li><a href="productos.php?categoria=<?php echo $rowtit['categoria'] ?>"><?php $titulo_cat = $rowtit['categoria']; $slug_cat = ucfirst($titulo_cat); $slug_cat = str_replace("-", " ", $slug_cat); echo $slug_cat; ?></a></li>
                    <li><?php echo $rowtit['nombre'] ?></li>
					<?php } ?>
                </ul>
            </div>
        </div>
    </section>
    <!--End Page Title-->
	
	<!-- sidebar-page-container -->
    <section class="sidebar-page-container">
        <div class="auto-container">
            <div class="row clearfix">
				
                <div class="col-lg-9 col-md-12 col-sm-12 content-side">
                    <?php $ssqlprod = "Select * from productos WHERE id = '".$_GET['id']."' AND publicar = 1"; 
$resultprod = $conn->query($ssqlprod);
      // output data of each row
      while($rowprod = $resultprod->fetch_assoc()) { ?>
					<div class="blog-details-content">
                        <figure class="image-box">
                            <img src="<?php echo $rowprod['imagen'] ?>" alt="<?php echo $rowprod['nombre'] ?>">
                            <span class="category"><?php echo $rowprod['representado'] ?></span>
                        </figure>
                        <div class="inner-box">
                            <ul class="post-info clearfix">
                                <li><?php echo $rowprod['categoria'] ?></li>
								<li>/</li>
                                <li><?php echo $rowprod['nombre'] ?></li>
                            </ul>
                            <div class="text">
                                <h2><?php echo $rowprod['nombre'] ?></h2>
                                <p><?php echo $rowprod['contenido'] ?></p>
                                
                            </div>
                        </div>
                    </div>
					<?php } ?>
                </div>
				
                <div class="col-lg-3 col-md-12 col-sm-12 sidebar-side">
                    <div class="sidebar">
                        <div class="sidebar-widget sidebar-post">
                            <div class="widget-title">
                                <h3>Otros productos de <?php echo $slug_cat ?></h3>
                            </div>
                            <div class="widget-content">
								<?php $ssqloc = "Select * from productos WHERE categoria = '".$titulo_cat."' AND publicar = 1"; 
$resultoc = $conn->query($ssqloc);
      // output data of each row
      while($rowoc = $resultoc->fetch_assoc()) { ?>
                                <div class="post">
                                    <figure class="post-thumb"><a href="producto.php?id=<?php echo $rowoc['id'] ?>"><img src="<?php echo $rowoc['imagen'] ?>" alt=""></a></figure>
                                    <h6><a href="producto.php?id=<?php echo $rowoc['id'] ?>"><?php echo $rowoc['nombre'] ?></a></h6>
                                </div>
								<?php } ?>
                            </div>
                        </div>
						<div class="sidebar-widget sidebar-categories">
                            <div class="widget-title">
                                <h3>Categorias</h3>
                            </div>
                            <div class="widget-content">
                                <ul class="categories-list clearfix">
									<?php $ssqlcat = "Select seccion,titulo,publicar,galeria,prioridad from articulos WHERE galeria = 1 AND publicar = 1"; 
$resultcat = $conn->query($ssqlcat);
      // output data of each row
      while($rowcat = $resultcat->fetch_assoc()) { ?>
                                    <li><a href="contenido.php?seccion=<?php echo $rowcat['seccion'] ?>"><?php echo $rowcat['titulo'] ?></a></li>
									<?php } ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- sidebar-page-container end -->

    <!-- main-footer -->
    <footer class="main-footer alternet-2">
        <!--<div class="footer-upper">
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
        <div class="footer-bottom">
            <div class="auto-container">
                <div class="copyright"><p>&copy; 2023 <a href="index.html">Leonardo Lizarazo Lozada</a></p></div>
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
