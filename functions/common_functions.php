<?php
include('./includes/connect.php');

//get product function
function getProducts()
{
    global $con;
    $select_products = "Select * from `products` order by rand() limit 6";
    $result_query = mysqli_query($con, $select_products);

    while ($row = mysqli_fetch_assoc($result_query)) {
        $product_id = $row['product_id'];
        $product_title = $row['product_title'];
        $product_description = $row['product_description'];
        $product_image = $row['product_image'];
        $product_price = $row['product_price'];

        echo "<div class='col-md-4 mb-2'>
                        <div class='card'>
                            <img src='./admin/product_images/$product_image' class='card-img-top pt-2' alt='$product_title'>
                            <div class='card-body'>
                                <h5 class='card-title'>$product_title</h5>
                                <p class='card-text'>$product_description</p>
                                 <p class='card-text'>Price: $product_price/-</p>
                                <a href='index.php?add_to_cart=$product_id' class='btn btn-primary btn-outline-dark'>Add to cart</a>
                            </div>
                        </div>
                    </div>";
    }
}

//searchig products
function search_product()
{
    global $con;
    if (isset($_GET['search_product'])) {
        $search_data = $_GET['search_area'];
        $search_query = "Select * from `products` where product_keyword like '%$search_data%' order by rand()";
        $result_query = mysqli_query($con, $search_query);

        //if there is no product to display after searching
        $num_of_rows = mysqli_num_rows($result_query);
        if ($num_of_rows == 0) {
            echo '<h1 class= "text-center text-danger">Item Unavailable at the moment :(<h1>';
        }

        while ($row = mysqli_fetch_assoc($result_query)) {
            $product_id = $row['product_id'];
            $product_title = $row['product_title'];
            $product_description = $row['product_description'];
            $product_image = $row['product_image'];
            $product_price = $row['product_price'];

            echo "<div class='col-md-4 mb-2'>
                        <div class='card'>
                            <img src='./admin/product_images/$product_image' class='card-img-top pt-2' alt='$product_title'>
                            <div class='card-body'>
                                <h5 class='card-title'>$product_title</h5>
                                <p class='card-text'>$product_description</p>
                                <p class='card-text'>Price: $product_price/-</p>
                                 <a href='index.php?add_to_cart=$product_id' class='btn btn-primary btn-outline-dark'>Add to cart</a>
                                 <a href='index.php' class='btn btn-secondary'>Back to Home</a>
                            </div>
                        </div>
                    </div>";
        }
    }
}


//function to view all products
function allProducts()
{
    global $con;
    $select_products = "Select * from `products` order by rand()";
    $result_query = mysqli_query($con, $select_products);

    while ($row = mysqli_fetch_assoc($result_query)) {
        $product_id = $row['product_id'];
        $product_title = $row['product_title'];
        $product_description = $row['product_description'];
        $product_image = $row['product_image'];
        $product_price = $row['product_price'];

        echo "<div class='col-md-4 mb-2'>
                        <div class='card'>
                            <img src='./admin/product_images/$product_image' class='card-img-top pt-2' alt='$product_title'>
                            <div class='card-body'>
                                <h5 class='card-title'>$product_title</h5>
                                <p class='card-text'>$product_description</p>
                                 <p class='card-text'>Price: $product_price/-</p>
                                <a href='index.php?add_to_cart=$product_id' class='btn btn-primary btn-outline-dark'>Add to cart</a>
                            </div>
                        </div>
                    </div>";
    }
}

//ip address function.
function getClientIp()
{
    $ip_address = '';

    // Check for IP address from proxy or load balancer
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        // Shared internet (e.g., NAT)
        $ip_address = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        // Proxy or load balancer
        $ip_address = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        // Direct IP address
        $ip_address = $_SERVER['REMOTE_ADDR'];
    }

    //Sanitize and validate the IP address
    $ip_address = filter_var($ip_address, FILTER_VALIDATE_IP) ? $ip_address : 'Unknown';

    return $ip_address;
}

//function to calculate total price of items in cart for each user seperately
function total_price()
{
    global $con;
    $ip = getClientIp();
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

    echo $total_price1;
}

//cart function  
function cart()
{
    if (isset($_GET['add_to_cart'])) {



        global $con;
        $ip = getClientIp();
        $get_product_id = $_GET['add_to_cart'];
        $select_query = "Select * from `cart_details` where ip_address = '$ip' and produtct_id = $get_product_id ";
        $result_query = mysqli_query($con, $select_query);

        $num_of_rows = mysqli_num_rows($result_query);
        if ($num_of_rows > 0) {
            echo "<script>alert('This Item is already present in the cart')</script>";
            echo "<script>window.open('index.php','_self')</script>";
        } else {
            $insert_query = "insert into `cart_details` (produtct_id, ip_address, quantity) values ($get_product_id, '$ip', 0)";

            $result_query = mysqli_query($con, $insert_query);
            echo "<script>alert('Item added to cart')</script>";
            echo "<script>window.open('index.php','_self')</script>";
        }
    }
}


//function to get cart item number of each user seperately
function cart_number()
{

    global $con;
    $ip = getClientIp();

    $select_query = "Select * from `cart_details` where ip_address = '$ip'";
    $result_query = mysqli_query($con, $select_query);

    $cart_items = mysqli_num_rows($result_query);

    echo $cart_items;
}


//function to remove item
function remove_cart_item()
{
    global $con;
    if (isset($_POST['remove_button'])) {
        foreach ($_POST['removeItem'] as $remove_id) {
            echo $remove_id;
            $delete_query = "Delete from `cart_details` where produtct_id=$remove_id";
            $run = mysqli_query($con, $delete_query);
            if ($run) {
                echo "<script>window.open('cart.php','_self')</script>";
            }
        }
    }
}
