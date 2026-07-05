<?php
session_start();
include('connect/connection.php');

if (isset($_POST["register"])) {
    $first_name = mysqli_real_escape_string($connect, $_POST["first_name"]);
    $last_name = mysqli_real_escape_string($connect, $_POST["last_name"]);
    $mobile = mysqli_real_escape_string($connect, $_POST["mobile"]);
    $email = mysqli_real_escape_string($connect, $_POST["email"]);
    $password = mysqli_real_escape_string($connect, $_POST["password"]);

    // Check if the email already exists in the database
    $check_query = mysqli_query($connect, "SELECT * FROM users WHERE email = '$email'");
    $rowCount = mysqli_num_rows($check_query);

    if ($rowCount > 0) {
?>
        <script>
            alert("User with this email already exists!");
        </script>
        <?php
    } else {
        // Email does not exist, proceed with registration
        $password_hash = password_hash($password, PASSWORD_BCRYPT);
        $result = mysqli_query($connect, "INSERT INTO users (user_id, first_name,last_name, mobile, email, password,  status) VALUES (NULL,'$first_name','$last_name', '$mobile', '$email', '$password_hash',   1)");

        if ($result) {
        ?>
            <script>
                alert("Registration successful!");
                setTimeout(function() {
                    window.location.href = "http://localhost/admin/client/";
                }, 0);
            </script>
        <?php
        } else {
        ?>
            <script>
                alert("Registration failed. Please try again.");
            </script>
<?php
        }
    }
}


?>


<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Fonts -->
    <link rel="dns-prefetch" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Raleway:300,400,600" rel="stylesheet" type="text/css">

    <link rel="stylesheet" href="style.css">

    <link rel="icon" href="Favicon.png">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css">

    <title>Register Form</title>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-light navbar-laravel">
        <div class="container">
            <a class="navbar-brand" href="#">Register Form</a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="register.php" style="font-weight:bold; color:black; text-decoration:underline">Register</a>
                    </li>
                </ul>

            </div>
        </div>
    </nav>

    <main class="login-form">
        <div class="cotainer">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">Register</div>
                        <div class="card-body">
                            <form action="#" method="POST" name="register">

                                <div class="form-group row">
                                    <label for="first_name" class="col-md-4 col-form-label text-md-right">First Name</label>
                                    <div class="col-md-6">
                                        <input type="text" id="first_name" class="form-control" name="first_name" required>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="last_name" class="col-md-4 col-form-label text-md-right">Last Name</label>
                                    <div class="col-md-6">
                                        <input type="text" id="last_name" class="form-control" name="last_name" required>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="mobile" class="col-md-4 col-form-label text-md-right">Mobile Number</label>
                                    <div class="col-md-6">
                                        <input type="text" id="mobile" class="form-control" name="mobile" required>
                                    </div>
                                </div>


                                <div class="form-group row">
                                    <label for="email_address" class="col-md-4 col-form-label text-md-right">E-Mail Address</label>
                                    <div class="col-md-6">
                                        <input type="text" id="email_address" class="form-control" name="email" required >
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="password" class="col-md-4 col-form-label text-md-right">Password</label>
                                    <div class="col-md-6">
                                        <input type="password" id="password" class="form-control" name="password" required>
                                        <i class="bi bi-eye-slash" id="togglePassword"></i>
                                    </div>
                                </div>

                                <div class="col-md-6 offset-md-4">
                                    <input type="submit" value="Register" name="register">
                                </div>
                        </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        </div>

    </main>
</body>

</html>
<script>
    const toggle = document.getElementById('togglePassword');
    const password = document.getElementById('password');
    const registerForm = document.forms['register']; // Assuming your form has the name 'register'

    toggle.addEventListener('click', function() {
        if (password.type === 'password') {
            password.type = 'text';
        } else {
            password.type = 'password';
        }
        this.classList.toggle('bi-eye');
    });

    function validateInput(event) {
        const input = event.target;
        const inputValue = input.value.trim();
        const isValid = /^[a-zA-Z]*$/.test(inputValue); // Only letters allowed

        if (!isValid) {
            input.classList.add('error');
        } else {
            input.classList.remove('error');
        }
    }

    // Add event listeners to input fields for validation
    document.getElementById('first_name').addEventListener('input', validateInput);
    document.getElementById('last_name').addEventListener('input', validateInput);

    registerForm.addEventListener('submit', function(event) {
        const passwordValue = password.value;
        const passwordRegex = /^.{6,}$/; // number string symbol 

        if (!passwordRegex.test(passwordValue)) {
            alert("Password must be at least 6 digits (numbers only).");
            event.preventDefault(); // Prevent form submission if password is invalid
            return;
        }

        const mobileValue = registerForm.mobile.value.trim();
        const mobileRegex = /^\d{10}$/;

        if (!mobileRegex.test(mobileValue)) {
            alert("Mobile number must be 10 digits.");
            event.preventDefault(); // Prevent form submission if mobile number is invalid
        }
    });
</script>