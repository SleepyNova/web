<?php 
session_start();
error_reporting(0);
include("includes/dbconnection.php");
 
if(isset($_POST['login'])){ 
    $username = $_POST['username'];
    $password = md5($_POST['password']);
 
    $sql = "SELECT ID,UserName,Password,Status FROM tbladmin WHERE UserName=:adname AND Password =:adpass";
    $query=$dbh->prepare($sql);
    $query->bindParam(':adname',$username, PDO::PARAM_STR);
    $query->bindParam(':adpass',$password, PDO::PARAM_STR);
    $query->execute();
 
    $result = $query->fetch(PDO::FETCH_OBJ);
    if($query->rowCount() > 0){
        $_SESSION['id'] = $result->ID;
        $_SESSION['username'] = $result->UserName;
        $_SESSION['adid'] = $result->ID;
        $_SESSION['status'] = $result -> Status;

        if($_SESSION['status'] == 1){
            echo "<script type='text/javascript'> document.location = 'index.php';  </script>";
        }else{
            echo "<script type='text/javascript'> document.location = 'admin/dashboard.php';  </script>";
        }
    }else{
        echo "<script>alert('ACCESS DENIED: INVALID CREDENTIALS');</script>";
    }
}
?>
 
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Pilot Authorization | Anaheim Electronics</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Syncopate:wght@400;700&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root { --primary-neon: #00f2ff; --bg-dark: #050a0f; }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-dark) radial-gradient(circle at center, #102a43 0%, #050a0f 100%);
            height: 100vh; display: flex; align-items: center; justify-content: center; color: #fff; margin: 0;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.03); backdrop-filter: blur(20px);
            padding: 40px; border-radius: 20px; border: 1px solid rgba(0, 242, 255, 0.2);
            box-shadow: 0 0 50px rgba(0, 0, 0, 0.5); width: 100%; max-width: 400px;
        }
        .brand-title {
            font-family: 'Syncopate', sans-serif; font-weight: 700; font-size: 1.2rem;
            text-align: center; margin-bottom: 30px; color: var(--primary-neon);
            letter-spacing: 5px; text-transform: uppercase;
        }
        .form-control {
            background: rgba(255, 255, 255, 0.05) !important; border: 1px solid rgba(255, 255, 255, 0.1) !important;
            color: #fff !important; padding: 12px; border-radius: 10px;
        }
        .form-control:focus { border-color: var(--primary-neon) !important; box-shadow: 0 0 10px rgba(0, 242, 255, 0.2) !important; }
        label { color: var(--primary-neon); font-size: 0.7rem; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 5px; display: block; }
        .btn-login {
            background: var(--primary-neon); color: #000; border: none; font-family: 'Syncopate', sans-serif;
            border-radius: 10px; padding: 14px; font-weight: 700; width: 100%; margin-top: 10px;
            transition: 0.3s; text-transform: uppercase; letter-spacing: 2px;
        }
        .btn-login:hover { box-shadow: 0 0 25px rgba(0, 242, 255, 0.6); transform: translateY(-2px); }
        .back-link { text-align: center; margin-top: 25px; font-size: 0.8rem; color: #666; }
        .back-link a { color: var(--primary-neon); text-decoration: none; }
    </style>
</head>
<body>
<div class="login-card">
    <div class="brand-title">Authorization</div>
    <form action="login.php" method="post">
        <div class="mb-3">
            <label>Pilot ID (Username)</label>
            <input type="text" class="form-control" name="username" required placeholder="Enter ID...">
        </div>
        <div class="mb-4">
            <label>Security Code</label>
            <input type="password" class="form-control" name="password" required placeholder="Enter Code...">
        </div>
        <button type="submit" class="btn btn-login" name="login">Log In</button>
        <div class="back-link">
            New Pilot? <a href="register.php">Request Access</a><br>
            <a href="index.php" class="d-inline-block mt-3 text-secondary">← Back to Store</a>
        </div>
    </form>
</div>
</body>
</html>