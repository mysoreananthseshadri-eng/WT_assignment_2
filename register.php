<?php
if($_SERVER['REQUEST_METHOD'] == "POST"){
    $username = htmlspecialchars($_POST['username']);
    $email = htmlspecialchars($_POST['email']);
    $password = htmlspecialchars($_POST['password']);
    $cpassword = htmlspecialchars($_POST['cpassword']);
    $genre = htmlspecialchars($_POST['genre']);
    $bio = htmlspecialchars($_POST['bio']);

    if($password !== $cpassword){
        echo "<script>alert('Passwords do not match!'); window.history.back();</script>";
        exit;
    }

    echo "<!DOCTYPE html>
    <html>
    <head>
        <title>Registration Successful</title>
        <link rel='stylesheet' href='style.css'>
    </head>
    <body>
    <div class='container'>
    <h2>Welcome to GamerVerse, $username!</h2>
    <p><strong>Email:</strong> $email</p>
    <p><strong>Favorite Genre:</strong> $genre</p>
    <p><strong>Tagline:</strong> $bio</p>
    <div class='message'><a href='login.html' style='color:#0ff;'>Click here to login</a></div>
    </div>
    </body>
    </html>";
}
?>
