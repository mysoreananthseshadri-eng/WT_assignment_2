<?php
if($_SERVER['REQUEST_METHOD'] == "POST"){
    $username = htmlspecialchars($_POST['username']);
    $password = htmlspecialchars($_POST['password']);

    // Demo: In real apps, use database. Here just demo login
    echo "<!DOCTYPE html>
    <html>
    <head>
        <title>Login Success</title>
        <link rel='stylesheet' href='style.css'>
    </head>
    <body>
    <div class='container'>
    <h2>Welcome back, $username!</h2>
    <p>You have successfully logged in to GamerVerse.</p>
    <div class='message'><a href='register.html' style='color:#0ff;'>Logout</a></div>
    </div>
    </body>
    </html>";
}
?>
