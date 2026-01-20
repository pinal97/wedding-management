<?php include 'admin/include/init.php'; ?>
<?php

    $error = $name = $phone = $email = $message = '';

    $contact = new contact_Details();
    $accounts = new Accounts();
   
   
    if (isset($_POST['register'])) {
        print_r($_POST);
        $name = clean($_POST['name']);
        $phone  = clean($_POST['phone']);
        $email   = clean($_POST['email']);
        $message  = clean($_POST['message']);
        
        $contact->name = $name;
        $contact->phone = $phone;
        $contact->email = $email;
        $contact->message = $message;
        print_r($contact);
        if ($contact->save()) {
            $contact->id = mysqli_insert_id($db->connection);

        }else {
            $error = 'Fail to send your request!';
        }
                   
       
    } 
    
    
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
    <link rel="stylesheet" href="css/datepicker.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/carousel.css">
    <style>
        body {
            font-family: 'Open Sans', 'Roboto', sans-serif;
            line-height: 1.5em;
            margin-bottom: 2%;
            margin-top: 3%;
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

        .form-control {
            font-size: 12px;
            border-radius: 0;
            margin-top: 0;
        }

        
    </style>
</head>
<body>
<?php include "include/nav.php"; ?>

<div class="container">
    <div class="row">
        <div class="col-lg-12">
            <h3 class="text-center mb-3">CONTACT US</h3>
            <div class="bg-white p-4">
                <div class="contact-information">
                    <h5>LANDMARKET</h5>
                    <div class="row">
                        <div class="col-md-8">
                            <table class="table table-sm" style="font-size: 12px;">
                                <tr>
                                    <td>Wedding Planner</td>
                                    <td><i class="mdi mdi-deskphone mr-3"></i> 888 (888) 888</td>
                                </tr>
                                <tr>
                                    <td>6th Floor, green elina</td>
                                    <td><i class="mdi mdi-phone mr-3"></i> +91 9601546407</td>
                                </tr>
                                <tr>
                                    <td>Street P-4 adajan city 395009</td>
                                    <td><i class="mdi mdi-email mr-3"></i> weddingplanner@mail.com</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center mt-3">
                                <i class="mdi mdi-map-marker" style="font-size: 110px;color: #22ADB5;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-white mt-3 pt-1 pl-4 pb-3">
                <div class="row mt-3">
                    <div class="col-md-12">
                        <form action="" method="post" style="font-size: 12px;">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-row">
                                        <div class="form-group col-md-12 mb-1">
                                          
                                            <label for="contact_name">Name</label>
                                            <input type="text" class="form-control" id="contact_name"  name="name" placeholder="Enter contact name">
                                        </div>
                                        <div class="form-group col-md-12 mb-1">
                                            <label for="contact_phone">Phone</label>
                                            <input type="phone" class="form-control" id="contact_phone" name="phone" placeholder="Enter phone number">
                                        </div>
                                        <div class="form-group col-md-12 mb-1">
                                            <label for="contact_email">email</label>
                                            <input type="email" class="form-control" id="contact_email" name="email" placeholder="Enter phone email">
                                        </div>
                                       
                                        <div class="form-group col-md-12 mb-1">
                                            <label for="contact_message">Message</label>
                                            <textarea type="text" class="form-control"
                                                      style="resize: none;" rows="8" name="message"
                                                      id="contact_message" placeholder="Enter message"></textarea>
                                        </div>

                                    </div>
                                </div>
                                <div class="col-md-6 pr-2">
                                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3719.842577557047!2d72.79574190000001!3d21.19841169999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be04d9970359f45%3A0x993aaa2945bd0e5!2sMetaloop%20Marketing%20%7C%20Digital%20Marketing%20Agency!5e0!3m2!1sen!2sin!4v1741591800842!5m2!1sen!2sin" width="500" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                            </div>
                            </div>
                            <button type="submit" name="register" class="btn btn-primary btn-sm rounded-0" style="font-size: 12px;margin-top: 10px;background: #22adb5;border: 0;"
                             onclick="window.location.href='thank_you.php';">Send Message</button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>


<!-- MODAL LOGIN SECTION-->
<footer class="bg-secondary text-white text-center text-md-left py-4" style="color: white; margin-top:30px;">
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
                           <a href="#" class="text-white"><i class="fab fa-snapchat w3-hover-opacity"></i></a>
                        </li>
                        <li class="mr-3">
                            <a href="#" class="text-white"><i class="fab fa-twitter" aria-hidden="true"></i></a>
                        </li>
                        <li class="mr-3">
                            <a href="#" class="text-white"><i class="fab fa-instagram" aria-hidden="true"></i></a>
                        </li>
                        <li class="mr-3">
                            <a href="#" class="text-white"><i class="fab fa-linkedin" aria-hidden="true"></i></a>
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