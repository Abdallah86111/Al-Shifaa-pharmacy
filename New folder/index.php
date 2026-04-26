<?php

session_start();

$errors = [
    'login' => $_SESSION['login_error'] ?? '',
    'register' => $_SESSION['register_error'] ?? ''
];

$activeForm = $_SESSION['active_form'] ?? 'login';

session_unset();

function showError($error) {
    return !empty($error) ? "<p class='error-message animation'>$error</p>" : '';
}

function isActiveForm($formName, $activeForm) {
    return $formName === $activeForm ? 'active' : '';
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Register form</title>

    <!--Boxicons CDN-->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <!--Custom CSS-->
    <link rel="stylesheet" href="style.css">

</head>
<body>
    
    <div class="wrapper <?= $activeForm === 'register' ? 'active' : '' ?>">

        <span class="rotate-bg"></span>
        <span class="rotate-bg2"></span>
        

        <div class="form-box login <?= isActiveForm('login', $activeForm); ?>">

            <h2 class="title animation" style="--i:0; --j:21">Login</h2>
              <?= showError($errors['login']); ?>
            <form action="login_register.php" method="post">

                <div class="input-box animation" style="--i:1; --j:22">
                    <input type="email" required name="email">
                    <label for="">Email</label>
                    <i class='bx bxs-user'></i>
                </div>

                <div class="input-box animation" style="--i:2; --j:23">
                    <input type="password" required name="password">
                    <label for="">Password</label>
                    <i class='bx bxs-lock-alt' ></i>
                </div>

                <button type="submit" class="btn animation" style="--i:3; --j:24" name="login">Login</button>

                <div class="linkTxt animation" style="--i:5; --j:25">
                    <p>Don't have an account? <a href="#" class="register-link">Register</a></p>
                </div>
                
            </form>
        </div>

        <div class="info-text login">
            <h2 class="animation" style="--i:0; --j:20">Welcome Back!</h2>
        </div>







        <div class="form-box register <?= isActiveForm('register', $activeForm); ?>">

            <h2 class="title animation" style="--i:17; --j:0">Register</h2>
              <?= showError($errors['register']); ?>
            <form action="login_register.php" method="post">

                <div class="input-box animation" style="--i:18; --j:1">
                    <input type="text" required name="name">
                    <label for="">Username</label>
                    <i class='bx bxs-user'></i>
                </div>

                <div class="input-box animation" style="--i:19; --j:2">
                    <input type="email" required name="email">
                    <label for="">Email</label>
                    <i class='bx bxs-envelope' ></i>
                </div>

                <div class="input-box animation" style="--i:20; --j:3">
                    <input type="password" required name="password">
                    <label for="">Password</label>
                    <i class='bx bxs-lock-alt' ></i>
                </div>
                <div class="input-box animation" style="--i:21; --j:4">
                    <select name="role" >
                        <option value="" >Select role</option>
                         <option value="user">User</option>

                    </select>
                </div>

                <button type="submit" class="btn animation" style="--i:21;--j:4" name="register">Register</button>

                <div class="linkTxt animation" style="--i:22; --j:5">
                    <p>Already have an account? <a href="#" class="login-link">Login</a></p>
                </div>
                
            </form>
        </div>


        <div class="info-text register">
            <h2 class="animation" style="--i:17; --j:0;">Welcome Back!</h2>

        </div>

    </div>






<script>
  document.addEventListener('DOMContentLoaded', () => {
    const dialogs = document.querySelectorAll('dialog.error-message');
    dialogs.forEach(d => d.show());
  });
</script>

    <!--Script.js-->
    <script src="app.js"></script>
</body>
</html>