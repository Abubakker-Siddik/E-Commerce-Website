<?php
include('./includes/connect.php');
include('./functions/links.php');
include('./functions/common_functions.php');


//function to remove item
remove_cart_item();


?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart Details</title>

    <!--bootstrap css link-->
    <?php
    bootstrap_css_link();
    ?>

    <!-- font awesome link -->
    <?php font_awesome_link()  ?>

    <!-- css file -->
    <link rel="stylesheet" href="styles.css">

    <style>
        .cart_img {
            width: 80px;
            height: 80px;

        }
    </style>

</head>

<body>
    <!--navigation bar and header-->
    <div class="container-fluid p-0">
        <nav class="py-2 bg-body-tertiary border-bottom">
            <div class="container d-flex flex-wrap">
                <ul class="nav me-auto">

                    <img class="logo" src="./images/ecommerce_logo2.jpg" alt="logo">
                    <li class="nav-item"><a href="index.php" class="nav-link link-body-emphasis px-2 active" aria-current="page">Home</a></li>

                </ul>
                <ul class="nav">
                    <li class="nav-item"><a href="#" class="nav-link link-body-emphasis px-2">Login</a></li>
                    <li class="nav-item"><a href="#" class="nav-link link-body-emphasis px-2">Sign up</a></li>
                </ul>
            </div>
        </nav>
    </div>



    <!-- hero section -->
    <div class="container-fluid px-4 py-3">
        <div class="row p-4 pb-0 pe-lg-0 pt-lg-5 align-items-center rounded-3 border shadow-lg">
            <div class="col-lg-7 p-3 p-lg-5 pt-lg-3">
                <h1 class="display-4 fw-bold lh-1 text-body-emphasis">Your Cart</h1>


            </div>
        </div>
    </div>



    <!-- table -->
    <table class="table table-bordered text-center">

        <?php


        $total_price = 0;
        $ip = getClientIp();

        $select_query1 = "Select * from `cart_details` where ip_address = '$ip'";
        $result_query1 = mysqli_query($con, $select_query1);
         $result_count = mysqli_num_rows($result_query1);
            if ($result_count > 0) {
                echo "<thead>
            <tr>
                <th>Product Title</th>
                <th>Product Image</th>
                <th>Quantity</th>
                <th>Total Price</th>
                <th>Remove</th>
                <th colspan='2'>Operations</th>
            </tr>
        </thead>
        <tbody>";
        while ($user_data_by_ip = mysqli_fetch_assoc($result_query1)) {
            $product_id = $user_data_by_ip['produtct_id'];

            $select_query2 = "Select * from `products` where product_id = $product_id";
            $result_query2 = mysqli_query($con, $select_query2);
           
            
            while ($data_from_product_table = mysqli_fetch_array($result_query2)) {
                $product_price = array($data_from_product_table['product_price']);
                $price_table = $data_from_product_table['product_price'];
                $title_table = $data_from_product_table['product_title'];
                $image_table = $data_from_product_table['product_image'];
                $total_price += array_sum($product_price);
                

        ?>
                <form action="" method="post">
                    <tr>
                        <td><?= $title_table ?></td>
                        <td>
                            <img class='card-img-top cart_img' src='./admin/product_images/<?= $image_table ?>' alt='product_img'>
                        </td>
                        <td>
                            <!-- quantity input -->
                            <input type='number' name='qty' value='<?= $user_data_by_ip['quantity'] ?>' min='1'>
                            <!-- hidden input to send product ID -->
                            <input type='hidden' name='produtct_id' value='<?= $product_id ?>'>
                        </td>
                        <td><?= $price_table ?>/-</td>

                        <td><input type="checkbox" name="removeItem[]" value="<?= $product_id ?>"></td>

                        <td>
                            <input type='submit' value='Update' name='update_cart' class='btn btn-primary btn-outline-dark'>
                            <?php
                            $ip = getClientIp();

                            if (isset($_POST['update_cart'])) {
                                $quantity    = $_POST['qty'];
                                $product_id  = $_POST['produtct_id'];

                                // update only the selected product
                                $update_cart = "update `cart_details` set quantity = $quantity where ip_address = '$ip' and produtct_id = $product_id";

                                $result_query3 = mysqli_query($con, $update_cart);

                                $total_price = $total_price * $quantity;

                                if ($result_query3) {
                                    echo "<script>window.location='cart.php';</script>";
                                    exit();
                                } else {
                                    echo "Error: " . mysqli_error($con);
                                    exit();
                                }
                            }
                            ?>

                            <input type="submit" class="btn btn-danger btn-outline-dark" value="Remove" name="remove_button">
                        </td>
                    </tr>
                </form>




        <?php }}} 
        else{
            echo "<h2 class='text-center text-danger'><strong>cart is empty</strong></h2>";
        }
        
        ?>
        </tbody>
    </table>

    <!-- subtotal -->
    <div>
        <?php
        $total_price1 = 0;
        $select_query4 = "Select * from `cart_details` where ip_address = '$ip'";
        $result_query4 = mysqli_query($con, $select_query4);

        while ($row = mysqli_fetch_assoc($result_query4)) {
            $product_id = $row['produtct_id'];
            $quantity1 = $row['quantity'];
            $select_query5 = "Select * from `products` where product_id = $product_id";
            $result_query5 = mysqli_query($con, $select_query5);

            while ($row = mysqli_fetch_array($result_query5)) {
                $product_price1 = array($row['product_price']);
                $product_total = array_sum($product_price1) * $quantity1;
                $total_price1 += $product_total;
            }
        }

        ?>


        <h4 class="p-2">Sub total: <strong><?php echo $total_price1 ?>/-</strong></h4>
        <a class="px-2" href="index.php"><button class="btn btn-primary btn-outline-dark">Continue Shopping</button></a>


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