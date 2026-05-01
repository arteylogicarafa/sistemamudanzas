<?php
// includes/header.php
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">

    <title><?php echo isset($page_title) ? $page_title : 'Mudanzas Saura'; ?></title>
    <link rel="icon" type="image/png" href="../img/faviconsaura.png">

        <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-KNZVP6RP');</script>
    <!-- End Google Tag Manager -->
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    
    <style>
        /* Reset básico */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: #f5f5f5;
        }
        
        /* Header Styles */
        #header {
            background: white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .site-header .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .top-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .logo img {
            max-height: 70px;
        }
        
        .info ul {
            display: flex;
            list-style: none;
            gap: 30px;
        }
        
        .info ul li {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .info ul li i {
            font-size: 24px;
            color: #e92828;
        }
        
        .info ul li p {
            line-height: 1.4;
        }
        
        .info ul li .heading {
            display: block;
            font-weight: 600;
            font-size: 14px;
            color: #333;
        }
        
        .info ul li span:not(.heading) {
            display: block;
            font-size: 13px;
            color: #666;
        }
        
        /* Navigation */
        .navigation {
            padding: 15px 0;
        }
        
        .main-menu {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .menu {
            display: flex;
            list-style: none;
            gap: 30px;
        }
        
        .menu li a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            font-size: 15px;
            transition: all 0.3s;
            padding: 8px 0;
        }
        
        .menu li a:hover {
            color: #e92828;
        }
        
        .right-section {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .quote-link a {
            background: linear-gradient(135deg, #e92828 0%, #c21b1bff 100%);
            color: white;
            padding: 10px 25px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s;
        }
        
        .quote-link a:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(233, 30, 99, 0.4);
        }
        
        .search i {
            font-size: 20px;
            color: #666;
            cursor: pointer;
        }
        
        /* Mobile Menu Button */
        .slide-buttons {
            display: none;
        }
        
        @media (max-width: 768px) {
            .info ul {
                display: none;
            }
            
            .navigation .menu {
                display: none;
            }
            
            .right-section {
                display: none;
            }
            
            .slide-buttons {
                display: block;
            }
            
            .slide-button {
                background: none;
                border: none;
                font-size: 28px;
                cursor: pointer;
                color: #333;
            }
            
            .top-header {
                justify-content: space-between;
            }
        }
        
        /* Mobile Menu */
        .c-menu {
            position: fixed;
            top: 0;
            right: -300px;
            width: 300px;
            height: 100%;
            background: white;
            box-shadow: -2px 0 10px rgba(0,0,0,0.2);
            transition: right 0.3s;
            z-index: 2000;
            overflow-y: auto;
            padding: 20px;
        }
        
        .c-menu.is-active {
            right: 0;
        }
        
        .c-menu__close {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            float: right;
        }
        
        .slide-menu-items {
            list-style: none;
            margin-top: 50px;
        }
        
        .slide-menu-items li {
            border-bottom: 1px solid #f0f0f0;
        }
        
        .slide-menu-items li a {
            display: block;
            padding: 15px 0;
            text-decoration: none;
            color: #333;
            font-weight: 500;
        }
        
        .slide-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            display: none;
            z-index: 1999;
        }
        
        .slide-overlay.is-active {
            display: block;
        }
    </style>
    <!-- INICIO BURBUJA WHATSAPP -->
<style>
  .whatsapp-bubble {
    position: fixed;
    bottom: 20px;
    right: 20px;
    width: 60px;
    height: 60px;
    background-color: #25D366;
    border-radius: 50%;
    box-shadow: 0 4px 12px rgba(0,0,0,0.25);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    z-index: 9999;
  }

  .whatsapp-bubble img {
    width: 35px;      /* imagen estable */
    height: 35px;
  }
</style>

<div class="whatsapp-bubble" id="whatsappBubble">
  <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" alt="WhatsApp">
</div>

<script>
  document.getElementById('whatsappBubble').addEventListener('click', function () {
      window.open("https://wa.me/34642073788", "_blank");
  });
</script>
<!-- FIN BURBUJA WHATSAPP -->

</head>
<body>
    <!-- HEADER -->
    <header id="header" class="clearfix">
        <div class="site-header">
            <div class="container">
                <div class="top-header clearfix">
                    <div class="logo">
                        <a href="https://www.portesymudanzassaura.com/">
                            <img src="img/logo.png" alt="Mudanzas Saura" width="70"/>
                        </a>
                    </div>

                    <div class="info">
                        <ul>
                            <li>
                                <i class="fa fa-clock-o"></i>
                                <p>
                                    <span class="heading">Horario</span>
                                    <span>Lun - Sab: 09.00 - 17.00</span>
                                </p>
                            </li>
                            <li>
                                <i class="fa fa-phone"></i>
                                <p>
                                    <span class="heading">Llámanos</span>
                                    <span>642 073 788</span>
                                </p>
                            </li>
                            <li class="last">
                                <i class="fa fa-envelope"></i>
                                <p>
                                    <span class="heading">Email</span>
                                    <span>info@portesymudanzassaura.com</span>
                                </p>
                            </li>
                        </ul>
                    </div>

                    <div class="slide-buttons">
                        <button id="slide-buttons" class="slide-button">☰</button>
                    </div>
                </div>

                <div class="navigation">
                    <div class="main-menu">


                        <div class="right-section">
                            <div class="search">
                                <i class="fa fa-search"></i>
                            </div>
                            <div class="quote-link">
                                <a href="paso1_mudanza.php">Nueva Cotización</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Menu Mobile -->
        <nav id="c-menu--slide-right" class="c-menu c-menu--slide-right">
            <button class="c-menu__close">✕</button>


            <div class="info" style="margin-top: 30px;">
                <ul style="display: block;">
                    <li style="margin-bottom: 15px; display: flex; align-items: center; gap: 10px;">
                        <i class="fa fa-clock-o"></i>
                        <p>
                            <span class="heading">Horario</span>
                            <span>Lun - Sab: 09.00 - 17.00</span>
                        </p>
                    </li>
                    <li style="margin-bottom: 15px; display: flex; align-items: center; gap: 10px;">
                        <i class="fa fa-phone"></i>
                        <p>
                            <span class="heading">Llámanos</span>
                            <span>642 073 788</span>
                        </p>
                    </li>
                    <li class="last" style="display: flex; align-items: center; gap: 10px;">
                        <i class="fa fa-envelope"></i>
                        <p>
                            <span class="heading">Email</span>
                            <span>info@portesymudanzassaura.com</span>
                        </p>
                    </li>
                </ul>
            </div>
        </nav>

        <div id="slide-overlay" class="slide-overlay"></div>
    </header>
    
    <script>
        // Toggle mobile menu
        document.getElementById('slide-buttons')?.addEventListener('click', function() {
            document.getElementById('c-menu--slide-right').classList.add('is-active');
            document.getElementById('slide-overlay').classList.add('is-active');
        });
        
        document.querySelector('.c-menu__close')?.addEventListener('click', function() {
            document.getElementById('c-menu--slide-right').classList.remove('is-active');
            document.getElementById('slide-overlay').classList.remove('is-active');
        });
        
        document.getElementById('slide-overlay')?.addEventListener('click', function() {
            document.getElementById('c-menu--slide-right').classList.remove('is-active');
            this.classList.remove('is-active');
        });
    </script>