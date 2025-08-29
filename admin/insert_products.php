<?php
    include("../includes/connect.php");

    if(isset($_POST['insert_products'])){
        $product_title = $_POST['product_title'];
        $product_description = $_POST['product_description'];
        $product_price = $_POST['product_price'];
        $product_status = 'true';
        $product_keyword = $_POST['product_keyword'];

        //accessing images
        $product_image = $_FILES['product_image']['name'];

        //accessing image temp name
        $temp_product_image = $_FILES['product_image']['tmp_name'];

        //checking empty fields
        if($product_title == '' or $product_description == '' or $product_price == '' or $product_image == '' or $temp_product_image == '' or $product_keyword == ''){
            echo "<script>alert('Please fill all the available fields')</script>";
            exit();
        }else{
             move_uploaded_file($temp_product_image,"./product_images/$product_image");

             //insert query
             $insert_product = "insert into `products` (product_title, product_description, product_image, product_price, date, status, product_keyword) values ('$product_title', ' $product_description', '$product_image', '$product_price', NOW(), '$product_status', '$product_keyword')";

             //executing the above query
             $result_query = mysqli_query($con, $insert_product);

             //checking the condition
             if($result_query){
                echo "<script>alert('successfully inserted the products')</script>";
             }
        }
    }
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <!-- font awesome link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body class="bg-light">
    <div class="container mt-3">
        <h1 class="text-center">Insert Products</h1>

        <!--form-->
        <form action="" method="post" enctype="multipart/form-data" class="col-md-6 m-auto">
            <div class="mb-3">
                <label for="product_title" class="form-label">Product Title</label>
                <input type="text" class="form-control" name="product_title" id="product_title" placeholder="Enter product title" autocomplete="off" required>
            </div>
            <div class="mb-3">
                <label for="product_description" class="form-label">Product Description</label>
                <input type="text" class="form-control" name="product_description" id="product_description" placeholder="Enter product description" autocomplete="off" required>
            </div>
            <div class="mb-3">
                <label for="product_keyword" class="form-label">Product Keywords</label>
                <input type="text" class="form-control" name="product_keyword" id="product_keyword" placeholder="Enter product keywords" autocomplete="off" required>
            </div>
            <div class="mb-3">
                <label for="product_image" class="form-label">Product Image</label>
                <input class="form-control" name="product_image"  type="file" id="product_image" required>
            </div>
            <div class="mb-3">
                <label for="product_price" class="form-label">Product Price</label>
                <input type="number" class="form-control" name="product_price" id="product_price" placeholder="Enter product price" autocomplete="off" required>
            </div>
            <div class=" mt-3 col-12">
                <input type="submit" name="insert_products" value="Insert Products" class="btn btn-primary">
            </div>
        </form>

    </div>







    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>

</html>