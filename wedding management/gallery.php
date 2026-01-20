<?php 
    include 'admin/include/init.php'; 

    $gallery = Gallery::find_all(); 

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
    <link rel="stylesheet" href="lightbox/css/lightbox.css">
    <style>
        body {
            font-family: 'Open Sans', 'Roboto', sans-serif;
            line-height: 1.5em;
            margin-bottom: 2%;
            margin-top: 2%;
            width: 100%;
            overflow-x: hidden;
            background: #f1f1f1;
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

        .form-inline > a.mr-2, .btn.btn-sm.my-2.my-sm-0 {
            color: black;
            font-size: 14px;
            font-weight: 700;
            margin-left: 10px;
        }

        .form-inline > a.mr-2:hover, .btn.btn-sm.my-2.my-sm-0:hover {
            color: #17b4bc;
            text-decoration: none;
        }

        a.btn.btn-sm.my-2.my-sm-0.mr-2.loginbtn {
            background: #dc3545;
            font-size: 14px;
            color: white;
            padding: 5px;
            border: 2px solid transparent;
            width: 85px;
        }

        a.btn.btn-sm.my-2.my-sm-0.mr-2.loginbtn:hover {
            background: white;
            border: 2px solid #dc3545;
            color: #dc3545;
        }

        .navbar-expand-lg .navbar-nav .nav-link {
            padding-right: .9rem;
        }

        .navbar-brand {
            margin-left: 20px;
            width: 200px;
        }
        .card {
            -webkit-border-radius:0;
            -moz-border-radius:0;
            border-radius:0;
        }
        .card img {
            -webkit-border-radius:0;
            -moz-border-radius:0;
            border-radius:0;
        }

    </style>
</head>
<body>
<?php include 'include/nav.php'; ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <h4 class="text-center mb-0 mt-5">Wedding Photos</h4>
            <p class="text-center mt-0 text-muted">Photos That Capture Your Moment</p>

            <div class="card-columns">
                <?php foreach($gallery as $galleries) : ?>
                <div class="card" style="position: relative;">
                    <a href="admin/<?= $galleries->picture_path(); ?>" data-lightbox="gallery-group-4">
                        <img class="card-img-top" src="admin/<?= $galleries->picture_path(); ?>" alt="Card image cap">
                    </a>
                    <div class="card-body" style="position: absolute;bottom: 0;left:0; width: 100%;background: rgba(0,0,0, 0.5);color:white;padding: 10px 10px 0 10px;">
                        <p class="card-title text-capitalize" style="font-size:12px;"><?= empty($galleries->title) ? 'No Title' : $galleries->title; ?></p>
                    </div>
                </div><!-- end of body -->
                <?php endforeach; ?>
            </div><!-- end of card columns -->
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
<script src="lightbox/js/lightbox-2.6.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/js/all.min.js"></script>

</body>
</html>