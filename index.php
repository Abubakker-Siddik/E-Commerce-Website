<?php
include('./includes/connect.php');
include('./functions/links.php');
include('./functions/common_functions.php');


//add to cart function
cart();


?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-store</title>

    <!--bootstrap css link-->
    <?php
    bootstrap_css_link();
    ?>

    <!-- font awesome link -->
    <?php font_awesome_link()  ?>

    <!-- css file -->
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <!--navigation bar and header-->
    <div class="container-fluid p-0">
        <nav class="py-2 bg-body-tertiary border-bottom">
            <div class="container d-flex flex-wrap">
                <ul class="nav me-auto">

                    <img class="logo" src="./images/ecommerce_logo2.jpg" alt="logo">
                    <li class="nav-item"><a href="index.php" class="nav-link link-body-emphasis px-2 active" aria-current="page">Home</a></li>
                    <li class="nav-item"><a href="view-all-products.php" class="nav-link link-body-emphasis px-2">Products</a></li>
                    <li class="nav-item"><a href="cart.php" class="nav-link link-body-emphasis px-2"><i class="fa-solid fa-cart-shopping"></i><sup><?php cart_number(); ?></sup></a></li>
                    <li class="nav-item"><a href="#" class="nav-link link-body-emphasis px-2">Total Price:<?php total_price(); ?>/-</a></li>
                </ul>
                <ul class="nav">
                    <li class="nav-item"><a href="#" class="nav-link link-body-emphasis px-2">Login</a></li>
                    <li class="nav-item"><a href="#" class="nav-link link-body-emphasis px-2">Sign up</a></li>
                </ul>
            </div>
        </nav>

        <header class="py-3 mb-4 border-bottom">
            <div class="container d-flex flex-wrap justify-content-center">
                <form class="col-12 col-lg-auto mb-3 mb-lg-0 d-flex" role="search" action="index.php" method="get">
                    <input type="search" class="form-control mx-2" placeholder="Search..." aria-label="Search" name="search_area">

                    <input type="submit" class="btn btn-primary btn-outline-dark" value="search" name="search_product">
                </form>
            </div>
        </header>
    </div>




    <!-- hero section -->
    <div class="container-fluid px-4">
        <div class="row p-4 pb-0 pe-lg-0 pt-lg-5 align-items-center rounded-3 border shadow-lg">
            <div class="col-lg-7 p-3 p-lg-5 pt-lg-3">
                <h1 class="display-4 fw-bold lh-1 text-body-emphasis">Welcome To E-store.</h1>
                <p class="lead">Discover top deals on fashion, electronics, and more — delivered right to your door.</p>
            </div>
        </div>
    </div>



    <!-- products and sidebar-->
    <div class="row mb-5">
        <div class="col-md-12">
            <!-- products-->

            <div class="row my-5 px-3">

                <!--fetching products from the database-->
                <?php

                if (isset($_GET['search_product'])) {
                    search_product();
                }
                if (!isset($_GET['search_product'])) {
                    getProducts();

                    // $ip = getClientIp();
                    // echo "User Real IP Address - ".$ip;
                }

                ?>

            </div>
        </div>
    </div>



    <!--footer section-->
    <footer>
        <div class="container">
            <footer class="py-3 my-4 mb-0">
                <p class="text-center text-body-secondary">© 2025 E-store, Inc</p>
            </footer>
        </div>
    </footer>



    <!-- Bootstrap link -->
    <?php bootstrap_js_link()  ?>
</body>

</html>