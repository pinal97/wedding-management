<?php include 'admin/include/init.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>register - Wedding Website</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
     <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
     <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap-datepicker.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="styles.css">
   
     <style>
        .about{
            padding-top: 15px;
        }
        
        body {
            font-family: 'Open Sans', 'Roboto', sans-serif;
            line-height: 1.5em;
            margin-bottom: 2%;
            margin-top: 10%;
            width: 40%;
            background: #f1f1f1;
            margin-right: 10px;
            margin-left: 30%;
            border: 2px;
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
       
</style>

</head>
<body class="text-center">
<?php include "include/nav.php"; ?>

 <?php

       $error =$fullName = $email= $password = $compassword = '';
       $users = new Users_Details();
       $accounts = new Accounts();
   

                if(isset($_POST["submit"])){
                
                     $fullName = $_POST["full_name"];
                     $email = $_POST["email"];
                     $password = $_POST["password"];
                     $compassword = $_POST["comfirm_password"];
                    
                     $passwordHash = password_hash($password, PASSWORD_DEFAULT);

                     $errors = array();

                     if(empty($fullName) OR empty($email) OR empty($password) OR empty($compassword)){
                       array_push($errors,"All field are required");
                    
                     }
                     if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
                       array_push($errors, "Email is not valid");
                     }
                     if (strlen($password)<8) {
                        array_push($errors, "Password must be at least 8 charactes long");
                     }
                     if($password!==$compassword){
                       array_push($errors, "Password does not match.");
                     }

                     if(count($errors)>0){
                      foreach ($errors as $error) {
                        echo"<div class='alert alert alert-danger'>$error</div>";
                      }
                     }
                     
                     
                     $check_email = $accounts->email_exists($email);

                     if ($check_email) {
                         redirect_to("register.php?id=$id");
                         $session->message("
                         <div class=\"alert alert-warning alert-dismissible fade show\" role=\"alert\">
                           <strong><i class='mdi mdi-alert'></i></strong>  Email is already Exists.
                           <button type=\"button\" class=\"close\" data-dismiss=\"alert\" aria-label=\"Close\">
                             <span aria-hidden=\"true\">&times;</span>
                           </button>
                         </div>");
                         die();
                     } else {
                         if ($error == '') {
                             $users->fullName = $fullName;
                             $users->email = $email;
                             $users->password = $password;
                             $users->compassword = $compassword;
             
                             if ($users->save()) {
                                 $users->id = mysqli_insert_id($db->connection);
             
                                 header("Location:login.php");  // Replace 'newpage.php' with your desired page
        exit; 
                                     
                           }
                         }
                     }
                 }

                

                 ?>
   <form class="form-register" action="register.php" method="post" style="width:'50px';">
    <a href="index.php"><img class="mb-4" src="images/logo/WPMSlogo.jpg" width="190" ></a>
    <h3 class="h3 mb-3 font-weight-normal">REGISTER HERE</h3>
    <label for="full_name" class="sr-only">Full Name</label>
    <input type="text" id="name" name="full_name" class="form-control" placeholder="Enter full name" required>
    </br>
    <label for="email" class="sr-only">Email</label>
    <input type="email" id="email" name="email" class="form-control" placeholder="email" required>
    </br>
    <label for="Password" class="sr-only">Password</label>
    <input type="password" id="Password" name="password" class="form-control" placeholder="Password" required>
    </br>
    <label for="comfirm_Password" class="sr-only"> confirm Password</label>
    <input type="password" id="comPassword" name="comfirm_password" class="form-control" placeholder="comfirm Password" required>
    </br>

    <div class="checkbox mb-1">
        <label>
            <input type="checkbox" value="remember-me" name="remember"> Remember me
        </label>
    </div>
    <p>If You already registered then <a href="login.php">login here</a></p></br>
   
    <button class="btn btn-lg btn-success btn-block" type="submit" name="submit">register</button>
    <p class="mt-5 mb-3 text-muted"> </p>
</form>

<script src="js/jquery-3.2.1.slim.min.js"></script>
<script src="js/jquery.min.js"></script>
<script src="js/popper.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/bootstrap-datepicker.min.js"></script>
<script src="js/savy.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/js/all.min.js"></script>

</body>
</html>