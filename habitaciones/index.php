<!DOCTYPE html>
<html lang="es">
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
            <a href="index.php" class="logo"><img src="img/habitlima.png" alt="logo"></a>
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
                    <li><a href="amenities.html">Comodidades</a></li>
                    <li><a href="reserva.php">Reserva</a></li>
                    <li><a href="contact.php">Contactenos</a></li>
                    <li><a href="https://rapiprogramacionwebjj.net.pe/d4/login.php">Login</a></li>
                     <li><a href="https://rapiprogramacionwebjj.net.pe/d4/login.php">Usuario</a></li>
                </ul>
            </nav>
        </header>
        <!-- Header Section End -->
        
        <!-- Header Bottom Start -->
      <div id="header-bottom">
    <!-- Search Section Start -->
    <div id="search" class="search-slider">
        <div class="container">
            <h1>Habitaciones con estilo y confort</h1>

            <!-- Formulario de contacto -->

<form action="enviar_formulario.php" method="POST" class="formulario-transparente">
    <div class="form-row">
        <div class="control-group col-md-3">
            <label><i class="fa fa-user"></i> Nombre</label>
            <input type="text" class="form-control" name="nombre" placeholder="Escribe tu nombre" required>
        </div>

        <div class="control-group col-md-3">
            <label><i class="fa fa-phone"></i> Teléfono</label>
            <input type="tel" class="form-control" name="telefono" placeholder="Tu número" required>
        </div>

        <div class="control-group col-md-3">
            <label><i class="fa fa-envelope"></i> Email</label>
            <input type="email" class="form-control" name="correo" placeholder="Tu correo" required>
        </div>

        <div class="control-group col-md-3">
            <label><i class="fa fa-map-marker-alt"></i> Dirección</label>
            <input type="text" class="form-control" name="direccion" placeholder="Tu dirección o distrito" required>
        </div>

        <div class="control-group col-md-6 mt-3">
            <label><i class="fa fa-comment-alt"></i> Mensaje</label>
            <textarea class="form-control" name="mensaje" rows="3" required>
Hola! Quiero que se comuniquen conmigo 
por este inmueble en alquiler que vi en HabitLima.
            </textarea>
        </div>

        <div class="control-group col-md-2 mt-4">
            <button type="submit" class="btn-enviar">Contactar</button>
        </div>

    </div>
    
</form>
<style>
    .formulario-transparente .form-control,
.formulario-transparente textarea {
    background: transparent !important; 
    border: 1px solid #ffffff99;
    color: #fff;
    padding: 10px;
    border-radius: 6px;
    width: 100%;
}

.formulario-transparente label {
    color: #fff;
    font-weight: bold;
    margin-bottom: 5px;
    display: block;
}

.formulario-transparente .fa {
    margin-right: 6px;
    color: #00d4ff; /* color del icono */
}

.formulario-transparente textarea::placeholder,
.formulario-transparente input::placeholder {
    color: #e5e5e5;
}

.btn-enviar {
    background: #00d4ff;
    border: none;
    padding: 12px 20px;
    color: #000;
    border-radius: 6px;
    cursor: pointer;
    font-weight: bold;
    width: 100%;
}

.btn-enviar:hover {
    background: #00a8cc;
}

</style>
        </div>
    </div>
    </div>

            <!-- Search Section End -->
            
            <!-- Slider Section Start -->
            <div id="headerSlider" class="carousel slide" data-ride="carousel">
                <ol class="carousel-indicators">
                    <li data-target="#headerSlider" data-slide-to="0" class="active"></li>
                    <li data-target="#headerSlider" data-slide-to="1"></li>
                    <li data-target="#headerSlider" data-slide-to="2"></li>
                </ol>
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="img/slider/header-slider-6.jpg" alt="Royal Hotel">
                    </div>

                    <div class="carousel-item">
                        <img src="img/slider/header-slider-5.jpg" alt="Royal Hotel">
                    </div>

                    <div class="carousel-item">
                        <img src="img/slider/header-slider-4.jpg" alt="Royal Hotel">
                    </div>
                </div>

                <a class="carousel-control-prev" href="#headerSlider" role="button" data-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="sr-only">Previous</span>
                </a>
                <a class="carousel-control-next" href="#headerSlider" role="button" data-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="sr-only">Next</span>
                </a>
            </div>
            <!-- Slider Section End -->
        </div>
        <!-- Header Bottom End -->
        
        <!-- Search Section Start -->
        <div id="search" class="search-home">
            <div class="container">
                <div class="form-row">
                    <div class="control-group col-md-3">
                        <label>Check-In</label>
                        <div class="form-group">
                            <div class="input-group date" id="date-5" data-target-input="nearest">
                                <input type="text" class="form-control datetimepicker-input" data-target="#date-5"/>
                                <div class="input-group-append" data-target="#date-5" data-toggle="datetimepicker">
                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="control-group col-md-3">
                        <label>Check-Out</label>
                        <div class="form-group">
                            <div class="input-group date" id="date-6" data-target-input="nearest">
                                <input type="text" class="form-control datetimepicker-input" data-target="#date-6"/>
                                <div class="input-group-append" data-target="#date-6" data-toggle="datetimepicker">
                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="control-group col-md-3">
                        <div class="form-row">
                            <div class="control-group col-md-6">
                                <label>Adult</label>
                                <select class="custom-select">
                                    <option selected>0</option>
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>
                                    <option value="4">4</option>
                                    <option value="5">5</option>
                                    <option value="6">6</option>
                                    <option value="7">7</option>
                                    <option value="8">8</option>
                                    <option value="9">9</option>
                                    <option value="10">10</option>
                                </select>
                            </div>
                            <div class="control-group col-md-6 control-group-kid">
                                <label>Kid</label>
                                <select class="custom-select">
                                    <option selected>0</option>
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>
                                    <option value="4">4</option>
                                    <option value="5">5</option>
                                    <option value="6">6</option>
                                    <option value="7">7</option>
                                    <option value="8">8</option>
                                    <option value="9">9</option>
                                    <option value="10">10</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="control-group col-md-3">
                        <button class="btn btn-block">Search</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- Search Section End -->
        
        <!-- Welcome Section Start  git init
git add .
git commit -m "alquiler- gestión de habitaciones"
-->
        <div id="welcome">
            <div class="container">
                <h3>Bienvenido a HabitLima</h3>
                <h4>Habitaciones exclusivos</h4> 
                <p>Reserva tu habitacion y vive la comodidad que mereces con espacios acogedores, modernos y totalmente equipados.</p>
                <a href="#">Reservar ahora</a>
            </div>
        </div>
        <!-- Welcome Section End -->
        
        <!-- Amenities Section Start -->
        <div id="amenities">
            <div class="container">
                <div class="section-header">
                    <h2>Comodidades y servicios</h2>
                    <p>
                    Vive la comodidad al máximo con nuestros servicios pensados para tu confort. Desde espacios climatizados hasta conexión Wi-Fi de alta velocidad, te ofrecemos todo lo que necesitas para disfrutar sin preocupaciones.
                    </p>
                </div>
                <div class="row">
                    <div class="col-md-3 col-sm-6">
                        <div class="item">
                            <i class="icon icon-2"></i>
                            <h3>Acondicionador de aire</h3>
                            <p>Ambiente climatizado para tu comodidad durante todo el día.</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="item">
                            <i class="icon icon-3"></i>
                            <h3>Bañera</h3>
                            <p>Relájate después de un largo día con un baño de agua caliente.</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="item">
                            <i class="icon icon-4"></i>
                            <h3>Ducha</h3>
                            <p>Bañeras amplias con agua caliente, ideales para descansar y liberar el estrés.</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="item">
                            <i class="icon icon-6"></i>
                            <h3>Televisión</h3>
                            <p>Televisor LED con canales por cable y acceso a plataformas de streaming.</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="item">
                            <i class="icon icon-7"></i>
                            <h3>Wi-Fi</h3>
                            <p>Conexión Wi-Fi gratuita y de alta velocidad en todas las áreas.</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="item">
                            <i class="icon icon-8"></i>
                            <h3>Teléfono</h3>
                            <p>Servicio telefónico disponible para llamadas locales y recepción.</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="item">
                            <i class="icon icon-10"></i>
                            <h3>Cocina</h3>
                            <p>Cocina completamente equipada con utensilios, microondas y refrigerador.</p>
                        </div>
                    </div>  
                </div>
            </div>
        </div>
        <!-- Amenities Section Start -->
        
        <!-- Room Section Start -->
        <div id="rooms">
            <div class="container">
                <div class="section-header">
                    <h2>Mini departamentos y cuartos</h2>
                    <p>
                    Encuentra el equilibrio perfecto entre comodidad y practicidad. Nuestros cuartos y mini departamentos te brindan el espacio ideal para descansar, trabajar o disfrutar, con ambientes limpios, bien iluminados y equipados para tu confort.
                    </p>
                </div>
                <div class="row">
                    <div class="col-md-12 room">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="room-img">
                                    <img src="img/room/project-2.jpg">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="room-des">
                                    <h3>Habitacion Individual</h3>
                                    <h1>s/300<span>/ Mensual</span></h1>
                                    <ul class="room-size">
                                        <li><i class="fa fa-arrow-right"></i>14 m² tot. </li>
                                        <li><i class="fa fa-arrow-right"></i>1 dorm. </li>
                                        <li><i class="fa fa-arrow-right"></i>1 baño </li>
                                        <h3><li>Incluye</li></h3>
                                    </ul>
                                    <ul class="room-icon">
                                        <li class="icon-4"></li>
                                        <li class="icon-7"></li>
                                        <li class="icon-8"></li>
                                    </ul>
                                    <div class="room-link">
                                       
                                        <a href="#">Reservar ahora</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-12 room">
                        <div class="row">
                            <div class="col-md-6 d-block d-md-none">
                                <div class="room-img">
                                    <img src="img/room/newsletter.jpg">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="room-des">
                                    <h3>Habitacion Doble</h3>
                                    <h1>s/550<span>/Mensual</span></h1>
                                    <ul class="room-size">
                                        <li><i class="fa fa-arrow-right"></i>65 m² tot. </li>
                                        <li><i class="fa fa-arrow-right"></i>1 dorm. </li>
                                        <li><i class="fa fa-arrow-right"></i>1 baños </li>
                                        <h3><li>Incluye</li></h3>
                                    </ul>
                                    <ul class="room-icon">
                                        <li class="icon-3"></li>
                                        <li class="icon-4"></li>
                                        <li class="icon-6"></li>
                                        <li class="icon-7"></li>
                                        <li class="icon-8"></li>
                                    </ul>
                                    <div class="room-link">
                                        <a href="#">Reservar ahora</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 d-none d-md-block">
                                <div class="room-img">
                                    <img src="img/room/project-6.jpg">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-12 room">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="room-img">
                                    <img src="img/room/room-3.jpg">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="room-des">
                                    <h3>Habitacion Triple</h3>
                                    <h1>s/950<span>/ Mensual</span></h1>
                                    <ul class="room-size">
                                        <li><i class="fa fa-arrow-right"></i>80 m² tot. </li>
                                        <li><i class="fa fa-arrow-right"></i>2 dorm. </li>
                                        <li><i class="fa fa-arrow-right"></i>2 baños</li>
                                        <h3><li>Incluye</li></h3>
                                    </ul>
                                    <ul class="room-icon">
                                        <li class="icon-2"></li>
                                        <li class="icon-3"></li>
                                        <li class="icon-4"></li>
                                        <li class="icon-6"></li>
                                        <li class="icon-7"></li>
                                        <li class="icon-8"></li>
                                    </ul>
                                    <div class="room-link">
                                        <a href="#">Reservar ahora</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-12 room">
                        <div class="row">
                            <div class="col-md-6 d-block d-md-none">
                                <div class="room-img">
                                    <img src="img/room/room-4.jpg">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="room-des">
                                    <h3>Habitacion Cuadruple</h3>
                                    <h1>s/1,100<span>/ Mensual</span></h1>
                                    <ul class="room-size">
                                        <li><i class="fa fa-arrow-right"></i>95 m² tot. </li>
                                         <li><i class="fa fa-arrow-right"></i>2 dorm. </li>
                                         <li><i class="fa fa-arrow-right"></i>2 baños </li>
                                          <h3><li>Incluye</li></h3>
                                    </ul>
                                    <ul class="room-icon">
                                        <li class="icon-2"></li>
                                        <li class="icon-3"></li>
                                        <li class="icon-4"></li>
                                        <li class="icon-5"></li>
                                        <li class="icon-6"></li>
                                        <li class="icon-7"></li>
                                        <li class="icon-8"></li>
                                        <li class="icon-10"></li>
                                    </ul>
                                    <div class="room-link">
                                        <a href="#">Reservar ahora</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 d-none d-md-block">
                                <div class="room-img">
                                    <img src="img/room/room-4.jpg">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-12 room">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="room-img">
                                    <img src="img/room/room-5.jpg">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="room-des">
                                    <h3>Familiar</h3>
                                    <h1>s/1,800<span>/ Mensual</span></h1>
                                    <ul class="room-size">
                                        <li><i class="fa fa-arrow-right"></i>110 m² tot. </li>
                                         <li><i class="fa fa-arrow-right"></i>3 dorm. </li>
                                         <li><i class="fa fa-arrow-right"></i>2 baños </li>
                                         <li><i class="fa fa-arrow-right"></i>1 estac. </li>
                                         <li><i class="fa fa-arrow-right"></i>gymnasio. </li>
                                          <h3><li>Incluye</li></h3>
                                    </ul>
                                    <ul class="room-icon">
                                        <li class="icon-2"></li>
                                        <li class="icon-3"></li>
                                        <li class="icon-4"></li>
                                        <li class="icon-5"></li>
                                        <li class="icon-6"></li>
                                        <li class="icon-7"></li>
                                        <li class="icon-8"></li>
                                        <li class="icon-9"></li>
                                        <li class="icon-10"></li>
                                    </ul>
                                    <div class="room-link">
                                        <a href="#">Reservar ahora</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Room Section End -->
        
        <!-- Modal for Room Section Start -->
        <div id="modal-id" class="modal fade" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12">
                                <div class="port-slider">
                                    <div><img src="img/room-slider/room-1.jpg"></div>
                                    <div><img src="img/room-slider/room-2.jpg"></div>
                                    <div><img src="img/room-slider/room-3.jpg"></div>
                                    <div><img src="img/room-slider/room-4.jpg"></div>
                                    <div><img src="img/room-slider/room-5.jpg"></div>
                                    <div><img src="img/room-slider/room-6.jpg"></div>
                                </div>
                                <div class="port-slider-nav">
                                    <div><img src="img/room-slider/room-1.jpg"></div>
                                    <div><img src="img/room-slider/room-2.jpg"></div>
                                    <div><img src="img/room-slider/room-3.jpg"></div>
                                    <div><img src="img/room-slider/room-4.jpg"></div>
                                    <div><img src="img/room-slider/room-5.jpg"></div>
                                    <div><img src="img/room-slider/room-6.jpg"></div>
                                </div>
                            </div>
                            <div class="col-12">
                                <h2>Lorem ipsum dolor</h2>
                                <p>
                                    Lorem ipsum dolor viverra purus imperdiet rhoncus imperdiet. Suspendisse vulputate condimentum ligula sollicitudin hendrerit. Phasellus luctus, elit et ultrices interdum, neque mi pellentesque massorci. Nam in cursus ex, nec mattis lectus. Curabitur quis elementum nunc. Mauris iaculis, justo eu aliquam sagittis, arcu eros cursus libero, sit amet eleifend dolor odio at lacus. 
                                </p>
                                <div class="modal-link">
                                    <a href="#">Book Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modal for Room Section End -->
        
        <!-- Subscribe Section Start -->
        <!-- Subscribe Section End -->
        
        <!-- Booking Section Start -->
    
        <!-- Booking Section End -->
        
        <!-- Call Section Start -->
        <div id="call-us">
            <div class="container">
                <div class="section-header">
                    <h2>Haz clic abajo para llamarnos</h2>
                    <p>
                        ¿Tienes alguna duda o deseas reservar? Llámanos directamente con un solo clic. Estaremos encantados de ayudarte en todo momento.
                    </p>
                </div>
                <div class="row">
                    <div class="col-12">
    <a href="tel:+51934567890" style="font-size:25px;  text-decoration:none;">
        <i class="fa fa-phone"></i> +51 934 567 890
    </a>
</div>

                </div>
            </div>
        </div>
        <!-- Call Section End -->
        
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
        
        <!-- Booking Javascript File -->
        <script src="js/booking.js"></script>
        <script src="js/jqBootstrapValidation.min.js"></script>
  
        <!-- Main Javascript File -->
        <script src="js/main.js"></script>
    </body>
</html>