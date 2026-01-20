<?php
// Database connection (replace with your own details)
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "dbwedding";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $rating = $_POST['rating'];
    $feedback = $_POST['feedback'];

    // SQL to insert feedback into database
    $sql = "INSERT INTO feedback (name, email, rating, feedback)
            VALUES ('$name', '$email', '$rating', '$feedback')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>document.getElementById('message').innerHTML = 'Thank you for your feedback!';</script>";
    } else {
        echo "<script>document.getElementById('message').innerHTML = 'Error: " . $sql . "<br>" . $conn->error . "';</script>";
    }
}

$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Wedding feedback</title>
    <link href="https://fonts.googleapis.com/css?family=Open+Sans|Roboto" rel="stylesheet">
    <link rel="stylesheet" type="text/css"
          href="https://cdn.materialdesignicons.com/2.1.19/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/bootstrap-datepicker.css">
   
    <style>
        * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;

}

body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f9;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;

}

.container {
    background-color: #fff;
    padding: 30px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    border-radius: 8px;
    width: 800px;
    text-align: center;
    margin-top:9%;
}

h2, h3 {
    color: #333;
}

label {
    font-size: 16px;
    color: #555;
    margin: 10px 0 5px;
    display: block;
}

input, select, textarea {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #ddd;
    border-radius: 4px;
}

button {
    background-color: #4CAF50;
    color: white;
    padding: 12px 20px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    width: 100%;
}

button:hover {
    background-color: #45a049;
}

#feedback-list {
    margin-top: 20px;
    text-align: left;
    padding: 15px;
    background-color: #f9f9f9;
    border-radius: 8px;
    max-height: 300px;
    overflow-y: scroll;
}

.feedback-item {
    border-bottom: 1px solid #ddd;
    margin-bottom: 10px;
    padding-bottom: 10px;
}

.feedback-item h4 {
    color: #4CAF50;
}

.feedback-item p {
    color: #555;
}

#message {
    margin-top: 20px;
    font-size: 16px;
    color: #4CAF50;
}
.star {
    font-size: 30px;
    cursor: pointer;
    color: #ccc;
    transition: color 0.3s ease;
}

.star:hover, .star.selected {
    color: gold;
}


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
</br></br>
    <div class="container"></br></br>

        <h2> Feedback </h2></br>
        
        <!-- Feedback Form -->
        <form action="feedback.php" method="POST" onsubmit="return validateForm()">
            <label for="name">Your Name:</label>
            <input type="text" id="name" name="name" placeholder="Enter your name" required>

            <label for="email">Your Email:</label>
            <input type="email" id="email" name="email" placeholder="Enter your email" required>

            <label for="rating">Rating (1-5):</label>
            <div class="rating">
                <span class="star" data-value="1">&#9733;</span>
                <span class="star" data-value="2">&#9733;</span>
                <span class="star" data-value="3">&#9733;</span>
                <span class="star" data-value="4">&#9733;</span>
                <span class="star" data-value="5">&#9733;</span>
                <input type="hidden" id="rating" name="rating" value="">
            </div>

           <!-- <select id="rating" name="rating" required>
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">5</option>
            </select>-->

            <label for="feedback">Your Feedback:</label>
            <textarea id="feedback" name="feedback" rows="4" placeholder="Share your feedback..." required></textarea>

            <button type="submit">Submit Feedback</button>
        </form>

        <div id="message"></div>

        <!-- Displaying all feedback -->
           </br>
        <h3>Reviews:</h3>
        <div id="feedback-list">
            <?php include('display_feedback.php'); ?>
        </div>
    </div>
<script>
    const stars = document.querySelectorAll('.star');
const ratingInput = document.getElementById('rating');

// Add event listeners to stars for selecting rating
stars.forEach(star => {
    star.addEventListener('click', () => {
        const ratingValue = star.getAttribute('data-value');
        
        // Set the rating input value
        ratingInput.value = ratingValue;

        // Remove selected class from all stars
        stars.forEach(s => s.classList.remove('selected'));

        // Add selected class to clicked star and all previous stars
        for (let i = 0; i < ratingValue; i++) {
            stars[i].classList.add('selected');
        }
    });
});
function validateForm() {
    let name = document.getElementById('name').value;
    let email = document.getElementById('email').value;
    let feedback = document.getElementById('feedback').value;

    if (name == "" || email == "" || feedback == "") {
        alert("Please fill in all fields.");
        return false;
    }
    return true;
   

// Validate form before submission
function validateForm() {
    const rating = document.getElementById('rating').value;

    if (rating == "") {
        alert("Please select a rating.");
        return false;
    }
    return true;
}
document.querySelector('form').addEventListener('submit', function() {
    this.querySelector('button[type="submit"]').disabled = true;
});

}
</script>
 <script src="script.js"></script>
 <script src="js/jquery-3.2.1.slim.min.js"></script>
<script src="js/jquery.min.js"></script>
<script src="js/popper.min.js"></script>
<script src="js/bootstrap.min.js"></script>

</body>
</html>