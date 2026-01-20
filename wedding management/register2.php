<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <meta http-equiv="X-UA-Compatible" content="ie=edge">
   <title>Registration Form</title>
   <link href="https://fonts.googleapis.com/css?family=Karla:400,700&display=swap" rel="stylesheet">
   <link rel="stylesheet" href="https://cdn.materialdesignicons.com/4.8.95/css/materialdesignicons.min.css">
   <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
   <style>
     .container-fluid{
      align:"center";
     }
   </style>
</head>

<body>
   <form align="center">
   <div class="container-fluid" align="center">
      <div class="row no-gutter">
         <!-- The image half -->
         <div class="col-lg-6 d-none d-lg-flex bg-image"></div>

         <!-- The content half -->
         <div class="col-lg-6 col-md-12 bg-light">
            <div class="login d-flex align-items-center py-5">
               <div class="container">
                  <div class="row">
                     <div class="col-lg-10 col-md-10 mx-auto">
                        <h3 class="display-4 text-center">Register Now!</h3>

                        <form action="" method="post">
                           <?php
                           if (isset($error)) {
                              foreach ($error as $error) {
                                 echo '<span class="error-msg">' . $error . '</span>';
                              };
                           };
                           ?>
                           <div class="form-group mb-3">
                              <input id="inputUser" type="text" name="name" placeholder="Enter your name" required autofocus class="form-control rounded-pill border-0 shadow-sm px-4">
                           </div>
                           <div class="form-group mb-3">
                              <input id="inputEmail" type="email" name="email" placeholder="Enter your email" required class="form-control rounded-pill border-0 shadow-sm px-4">
                           </div>
                           <div class="form-group mb-3">
                              <input id="inputPassword" type="password" name="password" placeholder="Enter your password" required class="form-control rounded-pill border-0 shadow-sm px-4">
                           </div>
                           <div class="form-group mb-3">
                              <input id="inputCPassword" type="password" name="cpassword" placeholder="Confirm your password" required class="form-control rounded-pill border-0 shadow-sm px-4">
                           </div>
                           <div class="custom-control custom-checkbox mb-3">
                              <input id="customCheck1" type="checkbox" checked class="custom-control-input">
                              <label for="customCheck1" class="custom-control-label">Remember me</label>
                           </div>
                           <button type="submit" name="submit" value="register now" class="btn btn-primary btn-block text-uppercase mb-2 rounded-pill shadow-sm">Sign Up</button>
                           <p class="text-center">Already have an account? <a href="login.php">Log in</a></p>
                        </form>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
   </form>
   <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
   <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
   <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
</body>

</html>
