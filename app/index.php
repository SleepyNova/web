<?php 
session_start();
error_reporting(0);
include("includes/dbconnection.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Anaheim Electronic | UC Store</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <link href="https://fonts.googleapis.com/css2?family=Syncopate:wght@400;700&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

  <style>
    :root {
      --primary-neon: #00f2ff;
      --bg-dark: #050a0f;
      --card-bg: rgba(255, 255, 255, 0.03);
      --glass-border: rgba(255, 255, 255, 0.1);
    }

    body {
      font-family: 'Inter', sans-serif;
      background-color: var(--bg-dark);
      background-image: 
        radial-gradient(circle at 50% 0%, #102a43 0%, transparent 50%),
        radial-gradient(circle at 0% 100%, #061626 0%, transparent 40%);
      color: #e0e0e0;
      min-height: 100vh;
    }

    /* Navbar Redesign */
    .navbar {
      background: rgba(5, 10, 15, 0.8) !important;
      backdrop-filter: blur(10px);
      border-bottom: 1px solid var(--glass-border);
      padding: 1rem 0;
    }
    .navbar-brand {
      font-family: 'Syncopate', sans-serif;
      font-weight: 700;
      color: var(--primary-neon) !important;
      text-transform: uppercase;
      letter-spacing: 3px;
    }
    .navbar-nav .nav-link {
      color: #ffffff !important; /* เปลี่ยนเป็นสีขาวบริสุทธิ์ */
      font-weight: 500;
      transition: 0.3s;
      padding: 0.5rem 1rem !important;
    }
    .navbar-nav .nav-link:hover {
      color: var(--primary-neon) !important; /* เรืองแสงสีฟ้าเมื่อเอาเมาส์วาง */
      text-shadow: 0 0 10px rgba(0, 242, 255, 0.6);
    }

    /* Hero Unit */
    .hero-v2 {
      padding: 100px 0 60px;
      text-align: center;
    }
    .hero-v2 h1 {
      font-family: 'Syncopate', sans-serif;
      font-weight: 700;
      font-size: 3.5rem;
      margin-bottom: 15px;
      background: linear-gradient(to right, #fff, var(--primary-neon));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    /* Category Filter Tags */
    .category-scroll {
      display: flex;
      gap: 10px;
      overflow-x: auto;
      padding-bottom: 20px;
      justify-content: center;
    }
    .cat-tag {
      padding: 8px 20px;
      border: 1px solid var(--glass-border);
      border-radius: 50px;
      color: #94a3b8;
      text-decoration: none;
      transition: all 0.3s;
      white-space: nowrap;
      font-size: 0.9rem;
    }
    .cat-tag:hover, .cat-tag.active {
      background: var(--primary-neon);
      color: #000;
      border-color: var(--primary-neon);
      box-shadow: 0 0 15px rgba(0, 242, 255, 0.4);
    }

    /* Modern Product Card */
    .product-wrapper {
      background: var(--card-bg);
      border: 1px solid var(--glass-border);
      border-radius: 20px;
      overflow: hidden;
      transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      position: relative;
    }
    .product-wrapper:hover {
      transform: translateY(-10px);
      border-color: var(--primary-neon);
      box-shadow: 0 20px 40px rgba(0,0,0,0.4);
    }
    .img-container {
      background: rgba(255,255,255,0.02);
      padding: 25px;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 250px;
    }
    .product-info {
      padding: 20px;
    }
    .pro-category {
      font-size: 0.7rem;
      text-transform: uppercase;
      letter-spacing: 2px;
      color: var(--primary-neon);
      margin-bottom: 5px;
    }
    .pro-name {
      font-size: 1.1rem;
      font-weight: 600;
      margin-bottom: 10px;
      height: 50px;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }
    .pro-price {
      font-size: 1.25rem;
      font-weight: 700;
      color: #fff;
    }

    /* Interactive Inputs */
    .qty-input {
      background: rgba(255,255,255,0.05) !important;
      border: 1px solid var(--glass-border) !important;
      color: #fff !important;
      text-align: center;
      width: 70px !important;
    }
    .btn-action {
      flex-grow: 1;
      background: transparent;
      border: 1px solid var(--primary-neon);
      color: var(--primary-neon);
      border-radius: 8px;
      font-weight: 600;
      transition: 0.3s;
    }
    .btn-action:hover {
      background: var(--primary-neon);
      color: #000;
    }

    footer {
      margin-top: 100px;
      padding: 50px 0;
      border-top: 1px solid var(--glass-border);
      font-size: 0.8rem;
      letter-spacing: 1px;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top">
  <div class="container">
    <a class="navbar-brand" href="index.php">Anaheim</a>
    <div class="collapse navbar-collapse" id="mynavbar">
      <ul class="navbar-nav ms-auto">
        <?php if(isset($_SESSION['username']) && $_SESSION['username'] != ""): ?>
          <li class="nav-item"><a class="nav-link" href="profile.php">ID: <?php echo $_SESSION['username'];?></a></li>
          <li class="nav-item"><a class="nav-link" href="cart.php">Inventory (Cart)</a></li>
          <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Signal Out</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
          <li class="nav-item"><a class="nav-link" href="register.php">Join AE</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<div class="hero-v2">
  <div class="container">
    <h1>MOBILE SUIT FORGE</h1>
    <p class="text-secondary">Next-Generation Weapon Systems for the Earth Sphere</p>
  </div>
</div>

<div class="container">
  <div class="category-scroll mb-5">
    <a href="index.php" class="cat-tag <?php echo !isset($_GET['catid']) ? 'active' : ''; ?>">All Systems</a>
    <?php
      $sql = "SELECT * FROM tblcategory";
      $query=$dbh->prepare($sql);
      $query->execute();
      $result = $query->fetchAll(PDO::FETCH_OBJ);
      foreach($result as $row){
        $activeClass = (isset($_GET['catid']) && $_GET['catid'] == $row->ID) ? 'active' : '';
    ?>
      <a href="index.php?catid=<?php echo $row->ID?>" class="cat-tag <?php echo $activeClass; ?>">
        <?php echo $row->NameCategory?>
      </a>
    <?php } ?>
  </div>

  <div class="row g-4">
    <?php
      if(isset($_GET['catid'])){
        $sql="SELECT tblproduct.ID pid, tblcategory.NameCategory namecat, tblproduct.Pro_Name pname, tblproduct.Pro_Price pprice, tblproduct.Pro_Image pimg, tblproduct.Pro_Total ptotal FROM tblproduct INNER JOIN tblcategory ON tblproduct.ID_Category=tblcategory.ID WHERE tblproduct.ID_Category=:catid";
        $query=$dbh->prepare($sql);
        $query->bindParam(':catid',$_GET['catid']);
      }else{
        $sql="SELECT tblproduct.ID pid, tblcategory.NameCategory namecat, tblproduct.Pro_Name pname, tblproduct.Pro_Price pprice, tblproduct.Pro_Image pimg, tblproduct.Pro_Total ptotal FROM tblproduct INNER JOIN tblcategory ON tblproduct.ID_Category=tblcategory.ID";
        $query=$dbh->prepare($sql);
      }
      $query->execute();
      $result=$query->fetchAll(PDO::FETCH_OBJ);
      foreach($result as $row){
    ?>
    <div class="col-12 col-md-6 col-lg-4 col-xl-3">
      <div class="product-wrapper">
        <div class="img-container">
          <img src="admin/productimg/<?php echo $row->pimg;?>" class="img-fluid" style="max-height: 100%; filter: drop-shadow(0 0 10px rgba(0,242,255,0.2));">
        </div>
        <div class="product-info">
          <div class="pro-category"><?php echo $row->namecat;?></div>
          <div class="pro-name"><?php echo $row->pname;?></div>
          
          <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="pro-price">฿<?php echo number_format($row->pprice,0);?></div>
            <div class="small text-secondary">STOCK: <span class="text-white"><?php echo $row->ptotal;?></span></div>
          </div>

          <?php if($row->ptotal>0): ?>
            <form action="add_cart.php" method="post" class="d-flex gap-2">
              <input type="hidden" name="proid" value="<?php echo $row->pid;?>">
              <input type="number" name="quantity" value="1" min="1" max="<?php echo $row->ptotal;?>" class="form-control qty-input">
              <button class="btn btn-action">DEPLOY</button>
            </form>
          <?php else: ?>
            <button class="btn btn-outline-secondary w-100" disabled>OUT OF COMMISSION</button>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <?php } ?>
  </div>
</div>

<footer class="text-center text-secondary">
  <div class="container">
    <div class="mb-2" style="letter-spacing: 5px; color: var(--primary-neon);">ANAHEIM ELECTRONICS</div>
    <p>© 2026 UC 0096 — Technical Support & Advanced Research Division</p>
  </div>
</footer>

</body>
</html>