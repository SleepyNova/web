<?php
session_start();
include("includes/dbconnection.php");

// 1. เช็คการล็อกอิน
if(!isset($_SESSION['id'])){
    echo "<script>window.location.href='login.php';</script>";
    exit();
}

// 2. ระบบบันทึกข้อมูล
if(isset($_POST['update'])){
    $uid = $_SESSION['id'];
    $adminname = $_POST['adminname'];
    $email = $_POST['email'];
    $new_password = $_POST['password'];

    if(!empty($new_password)){
        $pass_hash = md5($new_password);
        $sql = "UPDATE tbladmin SET AdminName=:name, Email=:email, Password=:pass WHERE ID=:uid";
        $query = $dbh->prepare($sql);
        $query->bindParam(':pass', $pass_hash, PDO::PARAM_STR);
    } else {
        $sql = "UPDATE tbladmin SET AdminName=:name, Email=:email WHERE ID=:uid";
        $query = $dbh->prepare($sql);
    }

    $query->bindParam(':name', $adminname, PDO::PARAM_STR);
    $query->bindParam(':email', $email, PDO::PARAM_STR);
    $query->bindParam(':uid', $uid, PDO::PARAM_STR);
    $query->execute();

    echo "<script>alert('PROFILE UPDATED SUCCESSFULLY');</script>";
    echo "<script>window.location.href='profile.php';</script>";
}

// 3. ดึงข้อมูลมาแสดง
$uid = $_SESSION['id'];
$sql = "SELECT * FROM tbladmin WHERE ID=:uid";
$query = $dbh->prepare($sql);
$query->bindParam(':uid', $uid, PDO::PARAM_STR);
$query->execute();
$row = $query->fetch(PDO::FETCH_OBJ);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilot Profile | Anaheim Electronics</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Syncopate:wght@400;700&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-neon: #00f2ff;
            --bg-dark: #050a0f;
            --glass: rgba(255, 255, 255, 0.03);
            --glass-border: rgba(255, 255, 255, 0.1);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-dark);
            /* ใช้ Gradient เดียวกับหน้า Index */
            background-image: radial-gradient(circle at 50% 0%, #102a43 0%, #050a0f 60%);
            color: #e0e0e0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
        }

        .profile-card {
            background: var(--glass);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            padding: 40px;
            width: 100%;
            max-width: 480px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.5);
        }

        .brand-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .brand-header h2 {
            font-family: 'Syncopate', sans-serif;
            font-weight: 700;
            font-size: 1.2rem;
            color: var(--primary-neon);
            letter-spacing: 5px;
            text-transform: uppercase;
            margin: 0;
        }

        .brand-header p {
            font-size: 0.7rem;
            color: #555;
            letter-spacing: 2px;
            margin-top: 10px;
        }

        .form-label {
            font-size: 0.7rem;
            font-weight: 600;
            color: var(--primary-neon);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-left: 5px;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.05) !important;
            border: 1px solid var(--glass-border) !important;
            color: #fff !important;
            padding: 12px 15px;
            border-radius: 12px;
            margin-bottom: 20px;
            transition: 0.3s;
        }

        .form-control:focus {
            border-color: var(--primary-neon) !important;
            box-shadow: 0 0 15px rgba(0, 242, 255, 0.1) !important;
            background: rgba(255, 255, 255, 0.08) !important;
        }

        .form-control[readonly] {
            background: rgba(0, 0, 0, 0.3) !important;
            color: #666 !important;
            cursor: not-allowed;
        }

        .btn-update {
            background: var(--primary-neon);
            color: #000;
            font-family: 'Syncopate', sans-serif;
            font-weight: 700;
            font-size: 0.8rem;
            border: none;
            padding: 15px;
            width: 100%;
            border-radius: 12px;
            letter-spacing: 2px;
            transition: 0.3s;
            margin-top: 10px;
        }

        .btn-update:hover {
            box-shadow: 0 0 25px rgba(0, 242, 255, 0.5);
            transform: translateY(-2px);
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: #666;
            text-decoration: none;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .back-link:hover {
            color: var(--primary-neon);
        }
    </style>
</head>
<body>

<div class="profile-card">
    <div class="brand-header">
        <h2>Pilot Profile</h2>
        <p>ANAHEIM ELECTRONICS / UC-STORE</p>
    </div>

    <form method="post">
        <label class="form-label">Access Identity (Username)</label>
        <input type="text" class="form-control" value="<?php echo htmlentities($row->UserName);?>" readonly>

        <label class="form-label">Full Name</label>
        <input type="text" name="adminname" class="form-control" value="<?php echo htmlentities($row->AdminName);?>" required>

        <label class="form-label">Secure Email</label>
        <input type="email" name="email" class="form-control" value="<?php echo htmlentities($row->Email);?>" required>

        <label class="form-label">New Security Key (Optional)</label>
        <input type="password" name="password" class="form-control" placeholder="Leave blank to keep current">

        <button type="submit" name="update" class="btn btn-update">Update Credentials</button>
        
        <a href="index.php" class="back-link">← Return to Bridge</a>
    </form>
</div>

</body>
</html>