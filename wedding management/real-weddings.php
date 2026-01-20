<?php include 'admin/include/init.php'; ?>

<?php 
    $blogEvent = EventWedding::getEventBlogs();
 ?>
<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Inspiration Couples</title>
    <link href="https://fonts.googleapis.com/css?family=Open+Sans|Roboto" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="https://cdn.materialdesignicons.com/2.1.19/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/datepicker.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            background: #fff;
            margin-top:6%;
        }

       /* img.card-img-top {
            width: 100%;
            height: 350px;
            -webkit-border-radius:0;
            -moz-border-radius:0;
            border-radius:0;
        }

        .card-body {
            background: #EDEDED;
            padding: 1rem;
        }

        .font-custom {
            font-size: 16px;
        }

        .color_gray {
            color: #555;
        }*/
       /* .color_light {
            color: #999;
            font-weight: 600;
        }
        h6.font-custom {
            color: #555;
        }
        a.btn-stamp:hover {
            text-decoration: none;
        }
        img.image-stock {
            width: 86px;margin-left: 6px;margin-bottom: 6px;
        }
        .card-style {
            background: none;border:0;
        }*/
    </style>
</head>
<body>
<?php
include "include/nav.php";
?>
<div class="container">
    <div class="row">
        <div class="col-lg-12">
            <h4 class="h2 text-center mb-0">THE LATEST INSPIRATION</h4>
            <p class="text-muted text-center">Discover the best ideas, tips and articles to inspire your wedding.</p>
        </div>
           <div class="card-columns">
            <?php foreach($blogEvent as $blog_item) : ?>
               <div class="card">
                <img class="card-img-top" src="admin/<?= $blog_item->preview_image_picture(); ?>" alt="Card image cap">
                <div class="card-body">
                    <a href="wedding_details.php?id=<?= $blog_item->id; ?>" class="btn-stamp">
                        <h6 class="card-title mt-0 mb-0 text-center font-weight-bold font-custom text-uppercase"><?= $blog_item->title; ?></h6>
                        <p class="card-text mt-0 mb-0 text-center color_gray"><?= $blog_item->wedding_type; ?> Wedding</p>
                        <p class="card-text mt-0 mb-0 text-center color_light text-capitalize"><i class="mdi mdi-map-marker"></i>
                            <?= $blog_item->location; ?></p>
                    </a>
                </div>
            </div> 
            <?php endforeach; ?>
            <!-- <a href="real-weddings.php" class="btn btn-lg btn-block btn-explore">EXPLORE MORE INSPIRATION</a> -->
        </div>

       
    </div>
</div>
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