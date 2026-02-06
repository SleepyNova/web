<?php
// ดึงข้อมูลผู้ดูแลระบบที่กำลังล็อกอินอยู่มาแสดง
$aid = $_SESSION['adid'];
$sql = "SELECT AdminName, Email, UserName FROM tbladmin WHERE ID=:aid";
$query = $dbh->prepare($sql);
$query->bindParam(':aid', $aid, PDO::PARAM_STR);
$query->execute();
$row = $query->fetch(PDO::FETCH_OBJ);

$adminName = $row->AdminName;
$adminEmail = $row->Email;
// ถ้าไม่มีชื่อจริง ให้ใช้ UserName แทน
if(!$adminName) { $adminName = $row->UserName; }
?>

<nav class="navbar default-layout-navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
  <div class="navbar-brand-wrapper d-flex align-items-center">
    <a class="navbar-brand brand-logo" href="dashboard.php">
      <strong style="color: white; font-size: 1.5rem;">AnaheimElectronic</strong>
    </a>
    <a class="navbar-brand brand-logo-mini" href="dashboard.php">
        <strong style="color: white; font-size: 1.5rem;">AE</strong>
    </a>
  </div>
  
  <div class="navbar-menu-wrapper d-flex align-items-center flex-grow-1">
    <h5 class="mb-0 font-weight-medium d-none d-lg-flex">ระบบจัดการร้านค้า</h5>
    
    <ul class="navbar-nav navbar-nav-right ml-auto">
      <li class="nav-item dropdown d-none d-xl-inline-flex user-dropdown">
        <a class="nav-link dropdown-toggle" id="UserDropdown" href="#" data-toggle="dropdown" aria-expanded="false">
          <img class="img-xs rounded-circle ml-2" src="images/faces/face8.jpg" alt="Profile image"> 
          <span class="font-weight-normal"> <?php echo htmlentities($adminName); ?> </span>
        </a>
        
        <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="UserDropdown">
          <div class="dropdown-header text-center">
            <img class="img-md rounded-circle" src="images/faces/face8.jpg" alt="Profile image">
            <p class="mb-1 mt-3 font-weight-semibold"><?php echo htmlentities($adminName); ?></p>
            <p class="font-weight-light text-muted mb-0"><?php echo htmlentities($adminEmail); ?></p>
          </div>
          
          <a class="dropdown-item" href="profile.php">
            <i class="dropdown-item-icon icon-user text-primary"></i> แก้ไขข้อมูลส่วนตัว
          </a>
          <a class="dropdown-item" href="change-password.php">
            <i class="dropdown-item-icon icon-energy text-primary"></i> เปลี่ยนรหัสผ่าน
          </a>
          <a class="dropdown-item" href="logout.php">
            <i class="dropdown-item-icon icon-power text-danger"></i> สละบัลลัง
          </a>
        </div>
      </li>
    </ul>
    
    <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
      <span class="icon-menu"></span>
    </button>
  </div>
</nav>