<nav class="sidebar sidebar-offcanvas" id="sidebar">
<ul class="nav">
<li class="nav-item nav-profile">
<a href="#" class="nav-link">
<div class="profile-image">
<img class="img-xs rounded-circle" src="images/faces/face8.jpg" alt="profile image">
<div class="dot-indicator bg-success"></div>
</div>
<div class="text-wrapper">
<p class="profile-name">Dom</p>
<p class="designation">Emperor of mankind
</div>
</a>
</li>
<li class="nav-item nav-category">
<span class="nav-link">Menu</span>
</li>
 
            
<li class="nav-item">
<a class="nav-link" href="dashboard.php">
<span class="menu-title">Dashboard</span>
<i class="icon-pie-chart menu-icon"></i>
</a>
</li>
 
            
<!-- <li class="nav-item">
<a class="nav-link" href="manage_users.php">
<span class="menu-title">Users</span>
<i class="icon-people menu-icon"></i>
</a>
</li> -->

<li class="nav-item">
<a class="nav-link" data-toggle="collapse" href="#auth1" aria-expanded="false" aria-controls="auth">
<span class="menu-title">Users</span>
<i class="icon-user-follow menu-icon"></i>
</a>
    <div class="collapse" id="auth1">
        <ul class="nav flex-column sub-menu">
            <li class="nav-item"> <a class="nav-link" href="add-users.php">
                เพิ่มผู้ใช้งาน</a></li>
            <li class="nav-item"> <a class="nav-link" href="manage_users.php">    
                รายการผู้ใช้งาน</a></li>
        </ul>
    </div>
</li>


<li class="nav-item">
<a class="nav-link" data-toggle="collapse" href="#auth2" aria-expanded="false" aria-controls="auth">
<span class="menu-title">Category</span>
<i class="icon-folder menu-icon"></i>
</a>
    <div class="collapse" id="auth2">
        <ul class="nav flex-column sub-menu">
            <li class="nav-item"> <a class="nav-link" href="add-category.php">
                เพิ่มประเภทสินค้า</a></li>
            <li class="nav-item"> <a class="nav-link" href="manage_category.php">    
                รายการประเภทสินค้า</a></li>
        </ul>
    </div>
</li>

<li class="nav-item">
<a class="nav-link" data-toggle="collapse" href="#auth3" aria-expanded="false" aria-controls="auth">
<span class="menu-title">Product</span>
<i class="icon-folder menu-icon"></i>
</a>
    <div class="collapse" id="auth3">
        <ul class="nav flex-column sub-menu">
            <li class="nav-item"> <a class="nav-link" href="add-product.php">
                เพิ่มสินค้า</a></li>
            <li class="nav-item"> <a class="nav-link" href="manage_product.php">    
                รายการสินค้า</a></li>
        </ul>
    </div>
</li>
 <li class="nav-item">
    <a class="nav-link" href="manage_orders.php">
        <span class="menu-title">Order List</span>
        <i class="icon-basket-loaded menu-icon"></i>
    </a>
</li>
 
            </li>
</ul>
</nav>