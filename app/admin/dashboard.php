
<?php
session_start();
error_reporting(0);
include("include/dbconnection.php");

// 1. ดึงข้อมูลจำนวนสินค้า
$sql_pro = "SELECT COUNT(ID) as total_pro FROM tblproduct";
$q_pro = $dbh->prepare($sql_pro);
$q_pro->execute();
$total_products = $q_pro->fetch(PDO::FETCH_OBJ)->total_pro;

// 2. ดึงข้อมูลจำนวนหมวดหมู่
$sql_cat = "SELECT COUNT(ID) as total_cat FROM tblcategory";
$q_cat = $dbh->prepare($sql_cat);
$q_cat->execute();
$total_categories = $q_cat->fetch(PDO::FETCH_OBJ)->total_cat;

// 3. ดึงข้อมูลจำนวนผู้ใช้งาน
$sql_user = "SELECT COUNT(ID) as total_users FROM tbladmin";
$q_user = $dbh->prepare($sql_user);
$q_user->execute();
$total_users = $q_user->fetch(PDO::FETCH_OBJ)->total_users;

// 4. ดึงข้อมูลจำนวนออเดอร์ (ถ้ามีตาราง tblorder แล้ว)
$total_orders = 0;
try {
    $sql_ord = "SELECT COUNT(ID) as total_ord FROM tblorder";
    $q_ord = $dbh->prepare($sql_ord);
    $q_ord->execute();
    $total_orders = $q_ord->fetch(PDO::FETCH_OBJ)->total_ord;
} catch (Exception $e) {
    // ถ้ายังไม่ได้สร้างตาราง order ให้ข้ามไปก่อน
}

// 5. เตรียมข้อมูลกราฟ (สินค้าแยกตามหมวดหมู่)
$labels = [];
$data = [];
$sql_chart = "SELECT tblcategory.NameCategory, COUNT(tblproduct.ID) as pcount 
              FROM tblproduct 
              RIGHT JOIN tblcategory ON tblproduct.ID_Category = tblcategory.ID 
              GROUP BY tblcategory.NameCategory";
$q_chart = $dbh->prepare($sql_chart);
$q_chart->execute();
while($row = $q_chart->fetch(PDO::FETCH_OBJ)){
    $labels[] = $row->NameCategory;
    $data[] = $row->pcount;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="vendors/simple-line-icons/css/simple-line-icons.css">
    <link rel="stylesheet" href="vendors/flag-icon-css/css/flag-icon.min.css">
    <link rel="stylesheet" href="vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="vendors/chartist/chartist.min.css">
    <link rel="stylesheet" href="css/style.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    
<div class="container-scroller">
    <?php include_once("include/header.php");?>
    
    <div class="container-fluid page-body-wrapper">
        <?php include_once("include/sidebar.php");?>
        
        <div class="main-panel">
            <div class="content-wrapper">
                
                <div class="row">
                    <div class="col-md-12 grid-margin">
                        <div class="d-sm-flex align-items-baseline">
                            <h4 class="mb-0 font-weight-bold">Dashboard Overview</h4>
                            <small class="text-muted ml-2 mb-0">ยินดีต้อนรับเข้าสู่ระบบจัดการร้านค้า</small>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3 grid-margin stretch-card">
                        <div class="card card-body bg-primary text-white text-center" style="border-radius: 15px;">
                            <h3 class="font-weight-bold"><?php echo $total_products; ?></h3>
                            <p class="mb-0">สินค้าทั้งหมด (Items)</p>
                            <i class="icon-handbag" style="font-size: 30px; opacity: 0.5; margin-top: 10px;"></i>
                        </div>
                    </div>

                    <div class="col-md-3 grid-margin stretch-card">
                        <div class="card card-body bg-success text-white text-center" style="border-radius: 15px;">
                            <h3 class="font-weight-bold"><?php echo $total_categories; ?></h3>
                            <p class="mb-0">หมวดหมู่สินค้า</p>
                            <i class="icon-layers" style="font-size: 30px; opacity: 0.5; margin-top: 10px;"></i>
                        </div>
                    </div>

                    <div class="col-md-3 grid-margin stretch-card">
                        <div class="card card-body bg-warning text-white text-center" style="border-radius: 15px;">
                            <h3 class="font-weight-bold"><?php echo $total_users; ?></h3>
                            <p class="mb-0">ผู้ดูแลระบบ (Admins)</p>
                            <i class="icon-people" style="font-size: 30px; opacity: 0.5; margin-top: 10px;"></i>
                        </div>
                    </div>

                    <div class="col-md-3 grid-margin stretch-card">
                        <div class="card card-body bg-danger text-white text-center" style="border-radius: 15px;">
                            <h3 class="font-weight-bold"><?php echo $total_orders; ?></h3>
                            <p class="mb-0">คำสั่งซื้อทั้งหมด</p>
                            <i class="icon-basket-loaded" style="font-size: 30px; opacity: 0.5; margin-top: 10px;"></i>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-7 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">สัดส่วนสินค้าตามหมวดหมู่</h4>
                                <canvas id="productChart" style="height:230px"></canvas>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-5 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">สินค้ามาใหม่ (Latest Products)</h4>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>รูป</th>
                                                <th>ชื่อสินค้า</th>
                                                <th>ราคา</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $sql_recent = "SELECT * FROM tblproduct ORDER BY ID DESC LIMIT 4";
                                            $q_recent = $dbh->prepare($sql_recent);
                                            $q_recent->execute();
                                            while($r_pro = $q_recent->fetch(PDO::FETCH_OBJ)){
                                            ?>
                                            <tr>
                                                <td><img src="productimg/<?php echo $r_pro->Pro_Image;?>" style="width: 36px; height: 36px; border-radius: 50%; object-fit: cover;"></td>
                                                <td><?php echo $r_pro->Pro_Name;?></td>
                                                <td class="text-success font-weight-bold"><?php echo number_format($r_pro->Pro_Price);?> ฿</td>
                                            </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <?php include_once("include/footer.php");?>
        </div>
    </div>
</div>

<script src="vendors/js/vendor.bundle.base.js"></script>
<script src="js/off-canvas.js"></script>
<script src="js/misc.js"></script>

<script>
    var ctx = document.getElementById('productChart').getContext('2d');
    var myChart = new Chart(ctx, {
        type: 'doughnut', // หรือเปลี่ยนเป็น 'bar', 'pie'
        data: {
            labels: <?php echo json_encode($labels); ?>,
            datasets: [{
                label: 'จำนวนสินค้า',
                data: <?php echo json_encode($data); ?>,
                backgroundColor: [
                    'rgba(255, 99, 132, 0.7)',
                    'rgba(54, 162, 235, 0.7)',
                    'rgba(255, 206, 86, 0.7)',
                    'rgba(75, 192, 192, 0.7)',
                    'rgba(153, 102, 255, 0.7)',
                    'rgba(255, 159, 64, 0.7)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            legend: { position: 'bottom' }
        }
    });
</script>

</body>
</html>