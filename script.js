$(document).ready(function(){

    // Registration Form Validation
    $("#registerForm").submit(function(e){
        let pwd = $("#password").val();
        let cpwd = $("#cpassword").val();
        if(pwd !== cpwd){
            alert("Passwords do not match!");
            e.preventDefault();
        }
    });

    // Login Form Validation
    $("#loginForm").submit(function(e){
        let username = $("#username").val();
        let password = $("#password").val();
        if(username === "" || password === ""){
            alert("Please fill all fields");
            e.preventDefault();
        }
    });

});
