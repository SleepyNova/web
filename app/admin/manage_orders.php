<?php
session_start();
error_reporting(0);
include("include/dbconnection.php");

// เช็คล็อกอิน
if (strlen($_SESSION['adid'])==0) {
  header('location:../login.php');
  exit();
}

// ลบออเดอร์
if(isset($_GET['delid'])){
    try{
        $rid = intval($_GET['delid']);
        
        // ลบรายละเอียดก่อน (ใช้ Order_ID แทน ID)
        $sql_detail = "DELETE FROM tblorder_detail WHERE ID_Order=:rid";
        $q_detail=$dbh->prepare($sql_detail);
        $q_detail->bindParam(':rid',$rid, PDO::PARAM_STR);
        $q_detail->execute();

        // แล้วค่อยลบหัวบิล (ใช้ Order_ID แทน ID)
        $sql = "DELETE FROM tblorder WHERE Order_ID=:rid";
        $query=$dbh->prepare($sql);
        $query->bindParam(':rid',$rid, PDO::PARAM_STR);
        $query->execute();

        echo "<script>alert('ลบคำสั่งซื้อเรียบร้อยแล้ว');</script>";
        echo "<script>window.location.href='manage_orders.php'</script>";
    }catch(PDOException $e){
        exit("Error: ".$e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Orders</title>
    <link rel="stylesheet" href="vendors/simple-line-icons/css/simple-line-icons.css">
    <link rel="stylesheet" href="vendors/flag-icon-css/css/flag-icon.min.css">
    <link rel="stylesheet" href="vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="../plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="../plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>

<div class="container-scroller">
    <?php include_once('include/header.php');?>
    
    <div class="container-fluid page-body-wrapper">
        <?php include_once('include/sidebar.php');?>
        
        <div class="main-panel">
            <div class="content-wrapper">
                <div class="page-header">
                    <h3 class="page-title"> จัดการคำสั่งซื้อ (Orders) </h3>
                </div>
                
                <div class="row">
                    <div class="col-md-12 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">รายการสั่งซื้อทั้งหมด</h4>
                                
                                <div class="table-responsive">
                                    <table id="example1" class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>รหัสสั่งซื้อ</th>
                                                <th>ชื่อลูกค้า</th>
                                                <th>วันที่สั่งซื้อ</th>
                                                <th>ยอดรวม</th>
                                                <th>สถานะ</th>
                                                <th>จัดการ</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            // ✅ จุดที่แก้ไข: เปลี่ยน tblorder.ID เป็น tblorder.Order_ID
                                            $sql = "SELECT tblorder.Order_ID as my_bill_id, tblorder.Order_Date, tblorder.Order_Total, tblorder.Order_Status, 
                                                           tbladmin.AdminName, tbladmin.UserName 
                                                    FROM tblorder 
                                                    LEFT JOIN tbladmin ON tblorder.ID_User = tbladmin.ID 
                                                    ORDER BY tblorder.Order_Date DESC";
                                            $query = $dbh->prepare($sql);
                                            $query->execute();
                                            $results = $query->fetchAll(PDO::FETCH_OBJ);
                                            $cnt=1;
                                            
                                            if($query->rowCount() > 0){
                                                foreach($results as $row){
                                            ?>
                                            <tr>
                                                <td><?php echo $cnt;?></td>
                                                <td class="font-weight-bold">#<?php echo $row->my_bill_id;?></td>
                                                <td>
                                                    <?php 
                                                        if($row->AdminName) {
                                                            echo $row->AdminName;
                                                            echo " <small class='text-muted'>(".$row->UserName.")</small>";
                                                        } else {
                                                            echo "<span class='text-muted'>Guest (ไม่ระบุตัวตน)</span>";
                                                        }
                                                    ?>
                                                </td>
                                                <td><?php echo $row->Order_Date;?></td>
                                                <td class="text-success font-weight-bold">฿<?php echo number_format($row->Order_Total, 2);?></td>
                                                <td>
                                                    <?php 
                                                        if($row->Order_Status == 'Pending'){
                                                            echo "<label class='badge badge-warning'>รอตรวจสอบ</label>";
                                                        } else if($row->Order_Status == 'Paid'){
                                                            echo "<label class='badge badge-success'>ชำระเงินแล้ว</label>";
                                                        } else if($row->Order_Status == 'Shipped'){
                                                            echo "<label class='badge badge-info'>จัดส่งแล้ว</label>";
                                                        } else {
                                                            echo "<label class='badge badge-secondary'>$row->Order_Status</label>";
                                                        }
                                                    ?>
                                                </td>
                                                <td>
                                                    <a href="order_details.php?oid=<?php echo $row->my_bill_id;?>" class="btn btn-info btn-sm">
                                                        <i class="icon-eye"></i> ดูรายละเอียด
                                                    </a>
                                                    <a href="manage_orders.php?delid=<?php echo $row->my_bill_id;?>" onclick="return confirm('ยืนยันที่จะลบออเดอร์นี้?');" class="btn btn-danger btn-sm">
                                                        <i class="icon-trash"></i> ลบ
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php $cnt=$cnt+1; }} else { ?>
                                                <tr>
                                                    <td colspan="7" class="text-center py-4">ไม่พบรายการคำสั่งซื้อ</td>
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
            <?php include_once('include/footer.php');?>
        </div>
    </div>
</div>

<script src="vendors/js/vendor.bundle.base.js"></script>
<script src="js/off-canvas.js"></script>
<script src="js/misc.js"></script>
</body>
</html>