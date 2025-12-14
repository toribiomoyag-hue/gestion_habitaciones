
<div id="sidebar-collapse" class="col-sm-3 col-lg-2 sidebar">
    <div class="profile-sidebar">
        <div class="profile-userpic">
            <img src="img/user.png" class="img-responsive" alt="">
        </div>
        <div class="profile-usertitle">
            <div class="profile-usertitle-name"><?php echo $user['name'];?></div>
            <div class="profile-usertitle-status"><span class="indicator label-success"></span>Manager</div>
        </div>
        <div class="clear"></div>
    </div>
    <div class="divider"></div>
    <ul class="nav menu">
    <?php 
        if (isset($_GET['dashboard'])){ ?>
            <li class="active">
                <a href="index.php?dashboard"><em class="fa fa-dashboard">&nbsp;</em>
                Panel 
                </a>
            </li>
        <?php } else{?>
            <li>
                <a href="index.php?dashboard"><em class="fa fa-dashboard">&nbsp;</em>
                    Panel
                </a>
            </li>
        <?php }
        if (isset($_GET['reservation'])){ ?>
            <li class="active">
            <a href="index.php?reservation"><em class="fa fa-calendar">&nbsp;</em>
                    Reserva
                </a>
            </li>
        <?php } else{?>
            <li>
            <a href="index.php?reservation"><em class="fa fa-calendar">&nbsp;</em>
                    Reserva
                </a>
            </li>
        <?php }
         if (isset($_GET[''])){ ?>
            <li class="active">
            <a href="https://rapiprogramacionwebjj.net.pe/gk/lista_reservas.php"><em class="fa fa-calendar">&nbsp;</em>
                    Gestión de Reservas
                </a>
            </li>
        <?php } else{?>
            <li>
            <a href="https://rapiprogramacionwebjj.net.pe/gk/lista_reservas.php"><em class="fa fa-calendar">&nbsp;</em>
                   Gestión de Reservas
                </a>
            </li>
        <?php }
        if (isset($_GET['room_mang'])){ ?>
            <li class="active">
                <a href="index.php?room_mang"><em class="fa fa-bed">&nbsp;</em>
                    Administrar salas
                </a>
            </li>
        <?php } else{?>
            <li>
            <a href="index.php?room_mang"><em class="fa fa-bed">&nbsp;</em>
                   Administrar salas
                </a>
            </li>
        <?php }
        if (isset($_GET['staff_mang'])){ ?>
            <li class="active">
                <a href="index.php?staff_mang"><em class="fa fa-users">&nbsp;</em>
                    Seccion de personal
                </a>
            </li>
        <?php } else{?>
            <li>
                <a href="index.php?staff_mang"><em class="fa fa-users">&nbsp;</em>
                     Seccion de personal
                </a>
            </li>
        <?php }
        if (isset($_GET['complain'])){ ?>
            <li class="active">
                <a href="index.php?complain"><em class="fa fa-comments">&nbsp;</em>
                    Gestionar quejas 
                </a>
            </li>
        <?php } else{?>
            <li>
                <a href="index.php?complain"><em class="fa fa-comments">&nbsp;</em>
                     Gestionar quejas 
                </a>
            </li>
        <?php }
        ?>

        <?php
        if (isset($_GET['statistics'])){ ?>
            <li class="active">
                <a href="https://rapiprogramacionwebjj.net.pe/gk/mostrar_consultas.php"><em class="fa fa-pie-chart">&nbsp;</em>
                    Consultas
                </a>
            </li>
        <?php } else{?>
        <li>
            <a href="https://rapiprogramacionwebjj.net.pe/gk/mostrar_consultas.php"><em class="fa fa-pie-chart">&nbsp;</em>
                Consultas
            </a>
        </li>
<?php }?>

        
    </ul>
</div><!--/.sidebar-->