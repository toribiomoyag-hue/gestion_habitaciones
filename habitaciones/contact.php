<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <title>HABITLIMA | Alquiler de habitaciones</title>
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        <meta content="" name="keywords">
        <meta content="" name="description">

        <!-- Favicons -->
        <link href="img/apple-favicon.png" rel="icon">
        <link href="img/apple-favicon.png" rel="apple-touch-icon">

        <!-- Google Fonts -->
        <link href="https://fonts.googleapis.com/css?family=Roboto+Slab:400,700|Raleway:100,200,300,400,500,600,700,800,900" rel="stylesheet">

        <!-- Vendor CSS File -->
        <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
        <link href="vendor/font-awesome/css/font-awesome.min.css" rel="stylesheet">
        <link href="vendor/slick/slick.css" rel="stylesheet">
        <link href="vendor/slick/slick-theme.css" rel="stylesheet">
        <link href="vendor/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

        <!-- Main Stylesheet File -->
        <link href="css/hover-style.css" rel="stylesheet">
        <link href="css/style.css" rel="stylesheet">
    </head>

    <body>
        <!-- Header Section Start -->
        <header id="header">
            <a href="contact.html" class="logo"><img src="img/habitlima.png" alt="logo"></a>
    <div class="phone">
    <a href="https://wa.me/51934567890" target="_blank" style="color:#00bb2d;">
        <i class="fa fa-whatsapp"></i> +51 934 567 890
    </a>
</div>
            <div class="mobile-menu-btn"><i class="fa fa-bars"></i></div>
            <nav class="main-menu top-menu">
                <ul>
                    <li class="active"><a href="index.php">Hogar</a></li>
                    <li><a href="about.html">Sobre Nosotros</a></li>
                    <li><a href="room.html">Apartamentos</a></li>
                    <li><a href="amenities.html">Comudidades</a></li>
                    <li><a href="booking.html">Reserva</a></li>
                    <li><a href="contact.php">Contactenos</a></li>
                </ul>
            </nav>
        </header>
        <!-- Header Section End -->
        
        <!-- Contact Section Start -->
        <div id="contact">
            <div class="container">
                <div class="section-header">
                    <h2>Estamos aquí para ayudarte.</h2>
                    <p>
                    ¿Tienes preguntas o deseas más información sobre nuestras alquileres? Escríbenos o llámanos y con gusto te atenderemos. ¡Tu comodidad es nuestra prioridad!
                    </p>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="row contact-info">
                            <div class="col-md-4">
                                <div class="info-item">
                                    <i class="fa fa-map-marker"></i>
                                    <h3>Direccion</h3>
                                    <p>Av los proceres, Los olivos</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="info-item">
                                    <i class="fa fa-envelope"></i>
                                    <h3>Correo</h3>
                                    <p><a href="mailto:info@example.com">habitlima@alquiler.com</a></p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="info-item">
                                    <i class="fa fa-phone"></i>
                                    <h3>Telefono</h3>
                                    <p><a href="tel:+1 234 567 8900">+51 983 276 900</a></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="contact-form">
                            <div id="success"></div>
                            <form action="enviar_formulario.php" method="POST">
                <div class="form-row">
                    <div class="control-group col-md-3">
                        <label>Nombre</label>
                        <input type="text" class="form-control" name="nombre" placeholder="Tu nombre" required>
                    </div>

                    <div class="control-group col-md-3">
                        <label>Teléfono</label>
                        <input type="tel" class="form-control" name="telefono" placeholder="Tu número" required>
                    </div>

                    <div class="control-group col-md-3">
                        <label>Email</label>
                        <input type="email" class="form-control" name="correo" placeholder="Tu correo" required>
                    </div>

                    <div class="control-group col-md-3">
                        <label>Dirección</label>
                        <input type="text" class="form-control" name="direccion" placeholder="Tu dirección o distrito" required>
                    </div>

                    <div class="control-group col-md-3 mt-3">
                        <label>Mensaje</label>
                        <textarea class="form-control" name="mensaje" rows="5" required>
Hola! Quiero que se comuniquen conmigo por este inmueble en alquiler que vi en HabitLima.
                        </textarea>
                    </div>
                    <div class="control-group col-md-2 mt-3">
                        <button type="submit" class="btn btn-primary btn-block">Contactar</button>
                    </div>
                </div>
            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Contact Section End -->
        
        <!-- Footer Section Start -->
        <div id="footer">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="social">
                            <a href=""><li class="fa fa-instagram"></li></a>
                            <a href=""><li class="fa fa-twitter"></li></a>
                            <a href=""><li class="fa fa-facebook-f"></li></a>
                        </div>
                    </div>
                    <div class="col-11">
                        <p> 2025  &#169; <a href="https://htmlcodex.com">HabitLima</a> Tu hogar siempre seguro</p>
						<p>Desarrollado con ❤️ <a href="https://htmlcodex.com">por el equipo RapiprogramaciónWeb </a></p>

                    </div>
                    <div class="col-1">
                    <a href="index.html" class="logo"><img src="img/habitlima.png" alt="logo" height="50px" width="60px"></a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer Section End -->
        
        <a href="#" class="back-to-top"><i class="fa fa-chevron-up"></i></a>

        <!-- Vendor JavaScript File -->
        <script src="vendor/jquery/jquery.min.js"></script>
        <script src="vendor/jquery/jquery-migrate.min.js"></script>
        <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="vendor/easing/easing.min.js"></script>
        <script src="vendor/stickyjs/sticky.js"></script>
        <script src="vendor/superfish/hoverIntent.js"></script>
        <script src="vendor/superfish/superfish.min.js"></script>
        <script src="vendor/wow/wow.min.js"></script>
        <script src="vendor/slick/slick.min.js"></script>
        <script src="vendor/tempusdominus/js/moment.min.js"></script>
        <script src="vendor/tempusdominus/js/moment-timezone.min.js"></script>
        <script src="vendor/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>
        
        <!-- Contact Javascript File -->
        <script src="js/jqBootstrapValidation.min.js"></script>
        <script src="js/contact.js"></script>
        
        <!-- Main Javascript File -->
        <script src="js/main.js"></script>
    </body>
</html>
