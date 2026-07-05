<?php require_once "controllerUserData.php"; ?>
<?php 
$email = $_SESSION['email'] ?? '';
$password = $_SESSION['password'] ?? '';
if($email !== '' && $password !== ''){
    $email_esc = mysqli_real_escape_string($con, $email);
    $sql = "SELECT * FROM users WHERE email = '$email_esc'";
    $run_Sql = mysqli_query($con, $sql);
    if($run_Sql && mysqli_num_rows($run_Sql) > 0){
        $fetch_info = mysqli_fetch_assoc($run_Sql);
        $status = (int) $fetch_info['status'];
        $code = (int) $fetch_info['code'];
        if($status === 1){
            if($code !== 0){
                header('Location: reset-code.php');
                exit();
            }
        }else{
            header('Location: user-otp.php');
            exit();
        }
    } else {
        header('Location: login-user.php');
        exit();
    }
}else{
    header('Location: login-user.php');
    exit();
}
$welcome_name = auth_user_display_name($fetch_info);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($welcome_name); ?> | Home</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
    @import url('https://fonts.googleapis.com/css?family=Poppins:400,500,600,700&display=swap');
    nav{
        padding-left: 100px!important;
        padding-right: 100px!important;
        background: #6665ee;
        font-family: 'Poppins', sans-serif;
    } 
    nav a.navbar-brand{
        color: #fff;
        font-size: 30px!important;
        font-weight: 500;
    }
    button a{
        color: #6665ee;
        font-weight: 500;
    }
    button a:hover{
        text-decoration: none;
    }
    h1{
        position: absolute;
        top: 50%;
        left: 50%;
        width: 100%;
        text-align: center;
        transform: translate(-50%, -50%);
        font-size: 50px;
        font-weight: 600;
    }
    </style>
</head>
<body>
    <nav class="navbar">
    <a class="navbar-brand" href="#">Brand name</a>
    <button type="button" class="btn btn-light"><a href="logout-user.php">Logout</a></button>
    </nav>
    <h1>Welcome <?php echo htmlspecialchars($welcome_name); ?></h1>
    
</body>
</html>
