<?php include_once 'admin/include/init.php';?>
<?php

$error = $name = $email = $password = '';
$login = new login_Details();
$accounts = new Accounts();
//$user = Accounts::get_user_by_email($email);  // Error: Static call


         if(isset($_POST["login"])){
         
              $name = $_POST["name"];
              $email = $_POST["email"];
              $password = $_POST["password"];
              
              $conn=new mysqli("localhost","root","","dbwedding");
             
             

             
              if ($user && password_verify($password, $user['password'])) {
                $_SESSION['id'] = $user['id'];
                $_SESSION['name'] = $user['fullname'];
                header("Location: index.php"); 
                exit;
            } else {
                echo "<div class='alert alert-danger'>Invalid name or password!</div>";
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
                    $login->name = $name;
                    $login->email = $email;
                    $login->password = $password;
                   
                    if ($login->save()) {
                        $login->id = mysqli_insert_id($db->connection);
    
                        header("Location: index.php");  // Replace 'newpage.php' with your desired page
exit; 
                     
                    }
                }         
            }
        } 
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Login Your Account</title>

    <!-- Bootstrap core CSS -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom styles for this template -->
    <link href="css/signin.css" rel="stylesheet">
<style>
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
<?php include 'include/nav.php'; ?>
<form class="form-signin" action="login.php" method="post">
    <a href="index.php"><img class="mb-4" src="images/logo/WPMSlogo.jpg" width="190" ></a>
    <h3 class="h3 mb-3 font-weight-normal">Login Your Account</h3>
    <?php
        if ($session->message()) {
            echo $session->message();
        }
    ?>
     <label for="name" class="sr-only">Name:</label>
    <input type="text" id="inputname" name="name" class="form-control" placeholder="registered name" required>
    </br>
    <label for="Email" class="sr-only">Email address</label>
    <input type="text" id="inputEmail" name="email" class="form-control" placeholder="Email address" required autofocus>

    <label for="inputPassword" class="sr-only">Password</label>
    <input type="password" id="inputPassword" name="password" class="form-control" placeholder="Password" required>

    <div class="checkbox mb-1">
        <label>
            <input type="checkbox" value="remember-me" name="remember"> Remember me
        </label>
    </div>
    <p>If You are not reegistered then <a href="register.php">Register here</a></p></br>
    <button class="btn btn-lg btn-success btn-block" type="submit" name="login">Login</button>
    <p class="mt-5 mb-3 text-muted"> </p>
</form>
<script>
    $('.your-checkbox').prop('indeterminate', true);
</script>  
<script src="js/jquery-3.2.1.slim.min.js"></script>
<script src="js/jquery.min.js"></script>
<script src="js/popper.min.js"></script>
<script src="js/bootstrap.min.js"></script>
</body>
</html>
