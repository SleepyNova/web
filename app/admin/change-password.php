<?php
session_start();
error_reporting(0);
include("include/dbconnection.php");

// 1. ตรวจสอบว่า Login หรือยัง
if (strlen($_SESSION['adid'])==0) {
  header('location:../login.php');
  exit();
} else {
    // 2. โค้ดสำหรับบันทึกรหัสผ่านใหม่
    if(isset($_POST['submit'])){
        $adminid = $_SESSION['adid'];
        $cpassword = md5($_POST['currentpassword']); // รหัสผ่านปัจจุบัน (เข้ารหัส MD5 เพื่อเทียบกับ DB)
        $newpassword = md5($_POST['newpassword']);   // รหัสผ่านใหม่
        $confirmpassword = md5($_POST['confirmpassword']); // ยืนยันรหัสผ่าน

        // ตรวจสอบว่า "รหัสผ่านใหม่" ตรงกับ "ยืนยันรหัสผ่าน" ไหม
        if($newpassword != $confirmpassword){
            echo "<script>alert('รหัสผ่านใหม่และการยืนยันรหัสผ่านไม่ตรงกัน');</script>";
        } else {
            // ตรวจสอบว่า "รหัสผ่านปัจจุบัน" ถูกต้องไหม
            $sql = "SELECT ID FROM tbladmin WHERE ID=:aid AND Password=:cpassword";
            $query = $dbh->prepare($sql);
            $query->bindParam(':aid', $adminid, PDO::PARAM_STR);
            $query->bindParam(':cpassword', $cpassword, PDO::PARAM_STR);
            $query->execute();
            
            if($query->rowCount() > 0){
                // ถ้ารหัสเดิมถูก -> อัปเดตรหัสใหม่
                $con = "UPDATE tbladmin SET Password=:newpassword WHERE ID=:aid";
                $chngpwd1 = $dbh->prepare($con);
                $chngpwd1->bindParam(':aid', $adminid, PDO::PARAM_STR);
                $chngpwd1->bindParam(':newpassword', $newpassword, PDO::PARAM_STR);
                $chngpwd1->execute();
                echo "<script>alert('เปลี่ยนรหัสผ่านเรียบร้อยแล้ว');</script>";
                echo "<script>window.location.href='change-password.php'</script>";
            } else {
                echo "<script>alert('รหัสผ่านปัจจุบันไม่ถูกต้อง โปรดลองใหม่');</script>";
            }
        }
    }
?>

<!DOCTYPE html>
<html>
<head>
    <title>Change Password</title>
    <link rel="stylesheet" href="vendors/simple-line-icons/css/simple-line-icons.css">
    <link rel="stylesheet" href="vendors/flag-icon-css/css/flag-icon.min.css">
    <link rel="stylesheet" href="vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container-scroller">
        <?php include_once('include/header.php');?>
        
        <div class="container-fluid page-body-wrapper">
            <?php include_once('include/sidebar.php');?>
            
            <div class="main-panel">
                <div class="content-wrapper">
                    <div class="page-header">
                        <h3 class="page-title"> Change Password </h3>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Change Password</li>
                            </ol>
                        </nav>
                    </div>

                    <div class="row">
                        <div class="col-12 grid-margin stretch-card">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">เปลี่ยนรหัสผ่านผู้ดูแลระบบ</h4>
                                    
                                    <form class="forms-sample" method="post" name="changepassword" onsubmit="return checkpass();">
                                        
                                        <div class="form-group">
                                            <label for="currentpassword">รหัสผ่านปัจจุบัน (Current Password)</label>
                                            <input type="password" class="form-control" name="currentpassword" id="currentpassword" required>
                                        </div>

                                        <div class="form-group">
                                            <label for="newpassword">รหัสผ่านใหม่ (New Password)</label>
                                            <input type="password" class="form-control" name="newpassword" id="newpassword" required>
                                        </div>

                                        <div class="form-group">
                                            <label for="confirmpassword">ยืนยันรหัสผ่านใหม่ (Confirm Password)</label>
                                            <input type="password" class="form-control" name="confirmpassword" id="confirmpassword" required>
                                        </div>

                                        <button type="submit" class="btn btn-primary mr-2" name="submit">บันทึกการเปลี่ยนแปลง</button>
                                        <button type="reset" class="btn btn-light">ยกเลิก</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php include_once('include/footer.php');?>
            </div>
        </div>
    </div>

    <script src="vendors/js/vendor.bundle.base.js"></script>
    <script src="js/off-canvas.js"></script>
    <script src="js/misc.js"></script>
</body>
</html>
<?php } ?>