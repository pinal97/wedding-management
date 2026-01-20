<?php include 'admin/include/init.php'; ?>
<?php 
$category = Category::find_all();
?>
<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Wedding Planner</title>
    <link href="https://fonts.googleapis.com/css?family=Open+Sans|Roboto" rel="stylesheet">
    <link rel="stylesheet" type="text/css"
          href="https://cdn.materialdesignicons.com/2.1.19/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            margin-top: 6%;
        }

        .navbar-light .navbar-brand {
            color: #1a1a1a;
            font-weight: bold;
            line-height: 22px;
        }

        .navbar {
            font-weight: 700;
            padding: 12px;
            font-style: normal;
            font-size: 14px;
            text-transform: uppercase;
            color: black;
            border-bottom: 1px solid #ddd;
        }

        li.nav-item > a.nav-link {
            color: black !important;
            font-weight: bold !important;
        }

        #review {
            font-size: 16px;
            font-weight: bold;
            margin-right: 5px;
        }

      
        .navbar-expand-lg .navbar-nav .nav-link {
            padding-right: .9rem;
        }

        .navbar-brand {
            margin-left: 20px;
            width: 200px;
        }

      

        img.img-fluid.img-custom {
            width: 344px;
            height:230px;
        }
        .btn.btn-sm.btn-light.active:hover {
            background: white;
        }
        .list-group-item:first-child {
            border-top-left-radius: 0rem;
            border-top-right-radius: 0rem;
        }
        .list-group-item:last-child {
            border-bottom-right-radius: 0;
            border-bottom-left-radius: 0;
        }

        .list-group-item.active{
            border-color: #00125100;
        }
    </style>
</head>
<body>
<?php include 'include/nav.php'; ?>

<div class="container" style="width: 70%;">

    <div class="row mb-3">
        <div class="col-lg-12">
            <h3 class="h5 text-uppercase text-center text-muted">Wedding</h3>
            <h2 class="h2 text-uppercase text-center mb-0">Select Package</h2>
        </div>
    </div>

    <?php foreach ($category as $category_row) : ?>
     <div class="row">
        <div class="col-md-12 p-0" style="margin-bottom: 20px;"> <!-- border:1px solid rgba(0,0,0,.125) -->

            <div class="float-left">
                <img src="admin/<?= $category_row->preview_image_picture(); ?>" style="width: 500px;" alt="">
            </div>
            
            <div class="float-left" style="width: 47%;"> 
                <ul class="list-group">
                    <li class="list-group-item bg-secondary active" style="padding-top: 12px;"><h6 class="h6 text-center"><?= $category_row->wedding_type; ?> Package Wedding - Price: ₹ <?= number_format($category_row->price,3); ?></h6></li>
                    <li class="list-group-item  list-group-item-light "><b>THIS PACKAGE INCLUDES:</b></li>
                    <?php $feature = Features::find_by_feature_all($category_row->id); ?>
                    <?php foreach ($feature as $feature_item) : ?>
                        <li class="list-group-item"><?= $feature_item->title; ?></li>
                    <?php endforeach; ?>
                </ul>
                 <div class="float-right">
                <a href="package_detail.php?id=<?= $category_row->id; ?>" class="btn btn-sm btn-success active" style="border-radius: 3px;margin-top: 9px;">Book Now</a>
                <a href="package_detail.php?id=<?= $category_row->id; ?>" class="btn btn-sm btn-primary active" style="border-radius: 3px;margin-top: 9px;">More Detail</a>
            </div>
            </div>
            </div><!-- end of col-md-8 p-0 pl-3 -->
        </div>
        <?php endforeach; ?>

</div><!-- end of container -->
<footer class="bg-secondary text-white text-center text-md-left py-4" style="color: white;">
        <div class="container" style="color: white;">
            <div class="row" style="color: white;">
                <!-- About Us Section -->
                <div class="col-md-3 mb-4 mb-md-0">
                    <h5 class="text-uppercase">About Us</h5>
                    <p>
                        Wedding Planner is dedicated to creating magical moments and unforgettable experiences. We specialize in crafting beautiful weddings and celebrations.
                    </p>
                </div>

                <!-- Contact Section -->
                <div class="col-md-3 mb-4 mb-md-0">
                    <h5 class="text-uppercase">Contact Us</h5>
                    <ul class="list-unstyled">
                        <li>
                            <i class="fa fa-map-marker" aria-hidden="true"></i>
                       223,Green Elina,Adajan </br>City,Gujrat,India
                        </li>
                        <li>
                            <i class="fa fa-phone" aria-hidden="true"></i>
                            +91 9601546407
                        </li>
                        <li>
                            <i class="fa fa-envelope" aria-hidden="true"></i>
                                      weddingplanner@gmail.com
                        </li>
                    </ul>
                </div>

                <!-- Places Section -->
                <div class="col-md-3 mb-4 mb-md-0">
                    <h5 class="text-uppercase">Places</h5>
                    <p><a href="#" class="text-white">Wedding by resort</a></p>
                    <p><a href="#" class="text-white"></a>elegant wedding</p>
                    <p><a href="#" class="text-white">Royal Wedding</a></p>
                    <p><a href="#" class="text-white">classic Atmosphere</a></p>
                </div>

                <!-- Follow Us Section -->
                <div class="col-md-3 mb-4 mb-md-0">
                    <h5 class="text-uppercase">Follow Us</h5>
                    <ul class="list-unstyled d-flex justify-content-center">
                        <li class="mr-3">
                           <a><i class="fab fa-snapchat w3-hover-opacity"></i></a>
                        </li>
                        <li class="mr-3">
                            <a href="#" class="text-white"><i class="fab fa-twitter" aria-hidden="true"></i></a>
                        </li>
                        <li class="mr-3">
                            <a href="#" class="text-white"><i class="fab fa-instagram" aria-hidden="true"></i></a>
                        </li>
                        <li>
                            <a href="" class="text-white"><i class="fab fa-linkedin" aria-hidden="true"></i></a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom bg-secondary text-center py-3">
            <div class="container">
                <p class="mb-0"> 2025 Wedding Planner. All rights reserved.</p>
                <p class="mb-0">
                    <a href="#" class="text-white">Privacy Policy</a> | 
                    <a href="#" class="text-white">Terms of Service</a>
                </p>
            </div>
        </div>
    </footer>



<!-- Optional JavaScript -->
<!-- jQuery first, then Popper.js, then Bootstrap JS -->
<script src="js/jquery-3.2.1.slim.min.js"></script>
<script src="js/jquery.min.js"></script>
<script src="js/popper.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/js/all.min.js"></script>

</body>
</html>