<?php
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$routeParts = array_values(array_filter(explode('/', strtolower(trim($requestPath, '/'))), 'strlen'));
$currentPage = '';

foreach ($routeParts as $routePart) {
    $routeName = pathinfo($routePart, PATHINFO_FILENAME);
    if (in_array($routeName, ['home', 'menu', 'about', 'book', 'profile', 'cart'], true)) {
        $currentPage = $routeName;
        break;
    }
}

if ($currentPage === '' && (empty($routeParts) || pathinfo($routeParts[0], PATHINFO_FILENAME) === 'index')) {
    $currentPage = 'home';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Basic -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- Mobile Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Site Metas -->
    <meta name="keywords" content="">
    <meta name="description" content="">
    <meta name="author" content="">

    <!-- Favicon -->
    <link rel="shortcut icon" href="<?= BURL ?>assets/feane/images/favicon.png" type="image/png">

    <title>Feane</title>

    <!-- Bootstrap Core CSS -->
    <link rel="stylesheet" href="<?= BURL ?>assets/feane/css/bootstrap.css">

    <!-- Owl Carousel -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">

    <!-- Nice Select -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/css/nice-select.min.css"
        integrity="sha512-CruCP+TD3yXzlvvijET8wV5WxxEh5H8P4cmz0RFbKK6FlZ2sYl3AEsKlLPHbniXKSrDdFewhbmBK5skbdsASbQ=="
        crossorigin="anonymous">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?= BURL ?>assets/feane/css/font-awesome.min.css">

    <!-- Custom Styles -->
    <link rel="stylesheet" href="<?= BURL ?>assets/feane/css/style.css">

    <!-- Responsive Style -->
    <link rel="stylesheet" href="<?= BURL ?>assets/feane/css/responsive.css">

    <!-- Animations -->
    <link rel="stylesheet" href="<?= BURL ?>assets/feane/css/animations.css">

</head>

<body class="<?= $currentPage !== 'home' ? 'sub_page' : '' ?>">


    <div class="hero_area">

        <!-- header section strats -->
        <header class="header_section">
            <div class="container">
                <nav class="navbar navbar-expand-lg custom_nav-container ">
                    <a class="navbar-brand" href="<?php url('Home') ?>">
                        <span>
                            Feane
                        </span>
                    </a>

                    <button class="navbar-toggler" type="button" data-toggle="collapse"
                        data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                        aria-expanded="false" aria-label="Toggle navigation">
                        <span class=""> </span>
                    </button>

                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav  mx-auto ">
                            <li class="nav-item <?= $currentPage === 'home' ? 'active' : '' ?>">
                                <a class="nav-link" href="<?php url('Home') ?>" <?= $currentPage === 'home' ? 'aria-current="page"' : '' ?>>Home</a>
                            </li>
                            <li class="nav-item <?= $currentPage === 'menu' ? 'active' : '' ?>">
                                <a class="nav-link" href="<?php url('Menu') ?>" <?= $currentPage === 'menu' ? 'aria-current="page"' : '' ?>>Menu</a>
                            </li>
                            <li class="nav-item <?= $currentPage === 'about' ? 'active' : '' ?>">
                                <a class="nav-link" href="<?php url('About') ?>" <?= $currentPage === 'about' ? 'aria-current="page"' : '' ?>>About</a>
                            </li>
                            <li class="nav-item <?= $currentPage === 'book' ? 'active' : '' ?>">
                                <a class="nav-link" href="<?php url('Book') ?>" <?= $currentPage === 'book' ? 'aria-current="page"' : '' ?>>Book Table</a>
                            </li>
                        </ul>
                        <div class="user_option">
                            <a href="<?php url('Profile') ?>" class="user_link">
                                <i class="fa fa-user" aria-hidden="true"></i>
                            </a>
                            <a class="cart_link" href="<?php url('Cart') ?>">
                                <svg version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg"
                                    xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                    viewBox="0 0 456.029 456.029" style="enable-background:new 0 0 456.029 456.029;"
                                    xml:space="preserve">
                                    <g>
                                        <g>
                                            <path d="M345.6,338.862c-29.184,0-53.248,23.552-53.248,53.248c0,29.184,23.552,53.248,53.248,53.248
                   c29.184,0,53.248-23.552,53.248-53.248C398.336,362.926,374.784,338.862,345.6,338.862z" />
                                        </g>
                                    </g>
                                    <g>
                                        <g>
                                            <path d="M439.296,84.91c-1.024,0-2.56-0.512-4.096-0.512H112.64l-5.12-34.304C104.448,27.566,84.992,10.67,61.952,10.67H20.48
                   C9.216,10.67,0,19.886,0,31.15c0,11.264,9.216,20.48,20.48,20.48h41.472c2.56,0,4.608,2.048,5.12,4.608l31.744,216.064
                   c4.096,27.136,27.648,47.616,55.296,47.616h212.992c26.624,0,49.664-18.944,55.296-45.056l33.28-166.4
                   C457.728,97.71,450.56,86.958,439.296,84.91z" />
                                        </g>
                                    </g>
                                    <g>
                                        <g>
                                            <path d="M215.04,389.55c-1.024-28.16-24.576-50.688-52.736-50.688c-29.696,1.536-52.224,26.112-51.2,55.296
                   c1.024,28.16,24.064,50.688,52.224,50.688h1.024C193.536,443.31,216.576,418.734,215.04,389.55z" />
                                        </g>
                                    </g>
                                    <g>
                                    </g>
                                    <g>
                                    </g>
                                    <g>
                                    </g>
                                    <g>
                                    </g>
                                    <g>
                                    </g>
                                    <g>
                                    </g>
                                    <g>
                                    </g>
                                    <g>
                                    </g>
                                    <g>
                                    </g>
                                    <g>
                                    </g>
                                    <g>
                                    </g>
                                    <g>
                                    </g>
                                    <g>
                                    </g>
                                    <g>
                                    </g>
                                    <g>
                                    </g>
                                </svg>
                            </a>

                            <a href="#heroSearchForm" class="btn  my-2 my-sm-0 nav_search-btn"><i class="fa fa-search"
                                    aria-hidden="true"></i></a>



                            <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true): ?>

                                <a href="<?php url('Auth/Logout') ?>" class="order_online">
                                    Log out
                                </a>

                            <?php else: ?>

                                <a href="<?php url('Login') ?>" class="order_online">
                                    Sign in
                                </a>

                            <?php endif; ?>
                        </div>
                    </div>
                </nav>
            </div>
        </header>