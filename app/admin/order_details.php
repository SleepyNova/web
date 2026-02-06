<?php
// เช็ค session start
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
error_reporting(0);
include("include/dbconnection.php");

// เช็คล็อกอิน
if (strlen($_SESSION['adid'])==0) {
  header('location:../login.php');
  exit();
}

// รับค่า oid
$oid = isset($_GET['oid']) ? intval($_GET['oid']) : 0;

if ($oid == 0) {
    echo "<script>alert('ไม่พบรหัสคำสั่งซื้อ'); window.location.href='manage_orders.php';</script>";
    exit();
}

// -------------------------------------------------------------
// ✅ จุดที่แก้ไข: ระบบจัดการสต็อกเมื่อเปลี่ยนสถานะ
// -------------------------------------------------------------
if(isset($_POST['update_status'])){
    $new_status = $_POST['status'];
    
    // 1. ดึงสถานะ "ปัจจุบัน" (ก่อนเปลี่ยน) ออกมาก่อน เพื่อเทียบดู
    $sql_check = "SELECT Order_Status FROM tblorder WHERE Order_ID=:oid";
    $q_check = $dbh->prepare($sql_check);
    $q_check->bindParam(':oid', $oid, PDO::PARAM_STR);
    $q_check->execute();
    $current_status = $q_check->fetchColumn();

    // 2. ดึงรายการสินค้าทั้งหมดในออเดอร์นี้ เตรียมไว้คืน/ตัดสต็อก
    $sql_items = "SELECT ID_Product, Quantity FROM tblorder_detail WHERE ID_Order=:oid";
    $q_items = $dbh->prepare($sql_items);
    $q_items->bindParam(':oid', $oid, PDO::PARAM_STR);
    $q_items->execute();
    $order_items = $q_items->fetchAll(PDO::FETCH_OBJ);

    // กรณี A: ถ้าเปลี่ยน "ไปเป็น" ยกเลิก (และของเดิมไม่ใช่ยกเลิก) -> ให้ "คืนของ"
    if($new_status == 'Cancelled' && $current_status != 'Cancelled'){
        foreach($order_items as $item){
            $sql_restock = "UPDATE tblproduct SET Pro_Total = Pro_Total + :qty WHERE ID=:pid";
            $q_restock = $dbh->prepare($sql_restock);
            $q_restock->bindParam(':qty', $item->Quantity, PDO::PARAM_INT);
            $q_restock->bindParam(':pid', $item->ID_Product, PDO::PARAM_STR);
            $q_restock->execute();
        }
    }
    // กรณี B: ถ้าเปลี่ยน "จาก" ยกเลิก "กลับไปเป็น" สถานะอื่น (เช่น กดผิด แล้วแก้คืน) -> ให้ "ตัดของ" ออกอีกรอบ
    else if($current_status == 'Cancelled' && $new_status != 'Cancelled'){
        foreach($order_items as $item){
            $sql_deduct = "UPDATE tblproduct SET Pro_Total = Pro_Total - :qty WHERE ID=:pid";
            $q_deduct = $dbh->prepare($sql_deduct);
            $q_deduct->bindParam(':qty', $item->Quantity, PDO::PARAM_INT);
            $q_deduct->bindParam(':pid', $item->ID_Product, PDO::PARAM_STR);
            $q_deduct->execute();
        }
    }

    // 3. บันทึกสถานะใหม่ลง Database
    $sql_up = "UPDATE tblorder SET Order_Status=:status WHERE Order_ID=:oid";
    $query_up = $dbh->prepare($sql_up);
    $query_up->bindParam(':status', $new_status, PDO::PARAM_STR);
    $query_up->bindParam(':oid', $oid, PDO::PARAM_STR);
    $query_up->execute();

    echo "<script>alert('อัปเดตสถานะและปรับปรุงสต็อกเรียบร้อยแล้ว');</script>";
    echo "<script>window.location.href='order_details.php?oid=$oid'</script>";
}
// -------------------------------------------------------------


// ดึงข้อมูลหัวบิลเพื่อแสดงผล
$sql = "SELECT tblorder.*, tbladmin.AdminName, tbladmin.Email 
        FROM tblorder 
        LEFT JOIN tbladmin ON tblorder.ID_User = tbladmin.ID 
        WHERE tblorder.Order_ID=:oid";
$query = $dbh->prepare($sql);
$query->bindParam(':oid', $oid, PDO::PARAM_STR);
$query->execute();
$order_info = $query->fetch(PDO::FETCH_OBJ);

if(!$order_info){
    echo "<h3>ไม่พบข้อมูลออเดอร์หมายเลข #$oid ในฐานข้อมูล</h3>";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Details #<?php echo $oid;?></title>
    <link rel="stylesheet" href="vendors/simple-line-icons/css/simple-line-icons.css">
    <link rel="stylesheet" href="vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>

<div class="container-scroller">
    <?php include_once('include/header.php');?>
    
    <div class="container-fluid page-body-wrapper">
        <?php include_once('include/sidebar.php');?>
        
        <div class="main-panel">
            <div class="content-wrapper">
                
                <div class="row mb-3">
                    <div class="col-12">
                        <a href="manage_orders.php" class="btn btn-outline-dark btn-sm">< ย้อนกลับไปหน้ารวม</a>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                
                                <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
                                    <div>
                                        <h3 class="font-weight-bold">คำสั่งซื้อ #<?php echo $order_info->Order_ID; ?></h3>
                                        <p class="mb-0 text-muted">วันที่สั่งซื้อ: <?php echo $order_info->Order_Date; ?></p>
                                    </div>
                                    <div class="text-right">
                                        <h4 class="text-primary font-weight-bold">สถานะ: <?php echo $order_info->Order_Status; ?></h4>
                                    </div>
                                </div>

                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <h5 class="font-weight-bold">ข้อมูลลูกค้า</h5>
                                        <p>
                                            <b>ชื่อ:</b> <?php echo $order_info->AdminName ? $order_info->AdminName : "ไม่ระบุ (Guest)"; ?><br>
                                            <b>อีเมล:</b> <?php echo $order_info->Email ? $order_info->Email : "-"; ?><br>
                                        </p>
                                    </div>
                                    <div class="col-md-6">
                                        <h5 class="font-weight-bold">จัดการสถานะ</h5>
                                        <form method="post" class="form-inline">
                                            <select name="status" class="form-control mr-2">
                                                <option value="Pending" <?php if($order_info->Order_Status=='Pending') echo 'selected';?>>รอตรวจสอบ</option>
                                                <option value="Paid" <?php if($order_info->Order_Status=='Paid') echo 'selected';?>>ชำระเงินแล้ว</option>
                                                <option value="Shipped" <?php if($order_info->Order_Status=='Shipped') echo 'selected';?>>จัดส่งแล้ว</option>
                                                <option value="Cancelled" <?php if($order_info->Order_Status=='Cancelled') echo 'selected';?>>ยกเลิก</option>
                                            </select>
                                            <button type="submit" name="update_status" class="btn btn-success btn-sm">อัปเดต</button>
                                        </form>
                                        <small class="text-muted mt-2 d-block">* หากเลือก "ยกเลิก" สินค้าจะถูกคืนกลับเข้าสต็อกอัตโนมัติ</small>
                                    </div>
                                </div>

                                <h5 class="font-weight-bold mt-4">รายการสินค้า</h5>
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead class="bg-light">
                                            <tr>
                                                <th>#</th>
                                                <th>รูปสินค้า</th>
                                                <th>ชื่อสินค้า</th>
                                                <th>ราคาต่อชิ้น</th>
                                                <th>จำนวน</th>
                                                <th>รวม</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $sql_items = "SELECT tblorder_detail.*, tblproduct.Pro_Name, tblproduct.Pro_Image 
                                                          FROM tblorder_detail 
                                                          JOIN tblproduct ON tblorder_detail.ID_Product = tblproduct.ID 
                                                          WHERE ID_Order=:oid";
                                            $q_items = $dbh->prepare($sql_items);
                                            $q_items->bindParam(':oid', $oid, PDO::PARAM_STR);
                                            $q_items->execute();
                                            $items = $q_items->fetchAll(PDO::FETCH_OBJ);
                                            
                                            $cnt=1;
                                            $grand_total = 0;
                                            
                                            if(count($items) > 0){
                                                foreach($items as $item){
                                                    $subtotal = $item->Unit_Price * $item->Quantity;
                                                    $grand_total += $subtotal;
                                            ?>
                                            <tr>
                                                <td><?php echo $cnt;?></td>
                                                <td><img src="productimg/<?php echo $item->Pro_Image;?>" width="50" style="border-radius:0;"></td>
                                                <td><?php echo $item->Pro_Name;?></td>
                                                <td><?php echo number_format($item->Unit_Price, 2);?></td>
                                                <td>x <?php echo $item->Quantity;?></td>
                                                <td class="text-right"><?php echo number_format($subtotal, 2);?></td>
                                            </tr>
                                            <?php $cnt++; } 
                                            } else {
                                                echo "<tr><td colspan='6' class='text-center py-3'>ไม่พบรายการสินค้า</td></tr>";
                                            }
                                            ?>
                                            
                                            <tr>
                                                <td colspan="5" class="text-right font-weight-bold">ยอดรวมทั้งสิ้น</td>
                                                <td class="text-right font-weight-bold text-success">฿<?php echo number_format($grand_total, 2);?></td>
                                            </tr>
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