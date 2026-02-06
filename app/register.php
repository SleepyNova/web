<?php
session_start();
error_reporting(0);
include("includes/dbconnection.php");
 
if(isset($_POST['submit'])){
    $usname = $_POST['usname'];
    $username = $_POST['username'];
    $password = md5($_POST['password']);
    $email = $_POST['email'];
 
    $sql = "select * from tbladmin where UserName=:username or Email=:email";
    $query=$dbh->prepare($sql);
    $query->bindParam(':username',$username, PDO::PARAM_STR);
    $query->bindParam(':email',$email, PDO::PARAM_STR);
    $query->execute();
    
    if($query->rowCount() > 0){
        echo "<script>alert('USERNAME OR EMAIL ALREADY REGISTERED');</script>";
    }else{
        $sql = "INSERT INTO tbladmin (AdminName, UserName, Password, Email, Status) VALUES (:adminname, :username, :password, :email, 1)";
        $query=$dbh->prepare($sql);
        $query->bindParam(':adminname',$usname, PDO::PARAM_STR);
        $query->bindParam(':username',$username, PDO::PARAM_STR);
        $query->bindParam(':password',$password, PDO::PARAM_STR);
        $query->bindParam(':email',$email, PDO::PARAM_STR);
        $query->execute();
        
        echo "<script>alert('ENROLLMENT SUCCESSFUL');</script>";
        echo "<script>window.location.href='login.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Pilot Enrollment | Anaheim Electronics</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Syncopate:wght@400;700&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root { --primary-neon: #00f2ff; --bg-dark: #050a0f; }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-dark) radial-gradient(circle at top right, #061626 0%, #050a0f 100%);
            min-height: 100vh; display: flex; align-items: center; justify-content: center; color: #fff; padding: 40px 20px;
        }
        .register-card {
            background: rgba(255, 255, 255, 0.02); backdrop-filter: blur(15px);
            padding: 40px; border-radius: 24px; border: 1px solid rgba(0, 242, 255, 0.15);
            width: 100%; max-width: 450px; box-shadow: 0 20px 50px rgba(0,0,0,0.6);
        }
        .brand-title {
            font-family: 'Syncopate', sans-serif; color: var(--primary-neon);
            text-align: center; letter-spacing: 4px; text-transform: uppercase; font-weight: 700; margin-bottom: 10px;
        }
        .sub-title { text-align: center; color: #555; font-size: 0.7rem; letter-spacing: 1px; margin-bottom: 30px; }
        .form-control {
            background: rgba(255, 255, 255, 0.05) !important; border: 1px solid rgba(255, 255, 255, 0.1) !important;
            color: #fff !important; padding: 12px; border-radius: 10px; margin-bottom: 20px;
        }
        label { color: var(--primary-neon); font-size: 0.65rem; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 5px; display: block; }
        .btn-register {
            background: linear-gradient(45deg, var(--primary-neon), #00a2ff);
            color: #000; border: none; border-radius: 10px; padding: 15px; font-family: 'Syncopate', sans-serif;
            font-weight: 700; width: 100%; text-transform: uppercase; transition: 0.3s; letter-spacing: 1px; margin-top: 10px;
        }
        .btn-register:hover { transform: translateY(-2px); box-shadow: 0 5px 20px rgba(0, 242, 255, 0.4); }
        .login-link { text-align: center; margin-top: 25px; color: #666; font-size: 0.8rem; }
        .login-link a { color: var(--primary-neon); text-decoration: none; }
    </style>
</head>
<body>
<div class="register-card">
    <div class="brand-title">Enrollment</div>
    <p class="sub-title">ANAHEIM ELECTRONICS PERSONNEL DATA SYSTEM</p>
    <form action="register.php" method="post">
        <label>Pilot Full Name</label>
        <input type="text" class="form-control" name="usname" required placeholder="Full Name">
        
        <label>Secure Email</label>
        <input type="email" class="form-control" name="email" required placeholder="Email Address">
        
        <label>Designated Username</label>
        <input type="text" class="form-control" name="username" required placeholder="Choose ID">
        
        <label>Access Password</label>
        <input type="password" class="form-control" name="password" required placeholder="Create Password">
        
        <button type="submit" class="btn btn-register" name="submit">Confirm Enrollment</button>
        <div class="login-link">
            Already have clearance? <a href="login.php">Log In Here</a>
        </div>
    </form>
</div>
</body>
</html>