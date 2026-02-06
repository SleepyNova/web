<?php
session_start();
include("includes/dbconnection.php");

if (empty($_SESSION['id']) || empty($_SESSION['cart'])) {
    echo "<script>window.location.href='index.php';</script>";
    exit();
}

try {
    $dbh->beginTransaction();
    $user_id = $_SESSION['id']; 
    $address = $_POST['address']; // รับค่าที่อยู่จากฟอร์มใน cart.php
    $total_all = 0;

    // 1. คำนวณราคารวมโดยใช้ชื่อคอลัมน์ที่ถูกต้อง: Pro_Price
    foreach($_SESSION['cart'] as $p_id => $qty) {
        $sql_p = "SELECT Pro_Price FROM tblproduct WHERE ID = :pid";
        $q_p = $dbh->prepare($sql_p);
        $q_p->bindParam(':pid', $p_id);
        $q_p->execute();
        $res_p = $q_p->fetch(PDO::FETCH_OBJ);
        if($res_p) {
            $total_all += ($res_p->Pro_Price * $qty);
        }
    }

    // 2. บันทึกข้อมูลลง tblorder
    $sql_ord = "INSERT INTO tblorder (ID_User, Order_Total, Order_Status) VALUES (:uid, :total, 'Pending')";
    $q_ord = $dbh->prepare($sql_ord);
    $q_ord->bindParam(':uid', $user_id);
    $q_ord->bindParam(':total', $total_all);
    $q_ord->execute();
    $order_id = $dbh->lastInsertId();

    // 3. บันทึกรายละเอียดและตัดสต็อกโดยใช้ชื่อคอลัมน์: Pro_Total
    foreach($_SESSION['cart'] as $p_id => $qty) {
        $sql_pr = "SELECT Pro_Price FROM tblproduct WHERE ID = :pid";
        $q_pr = $dbh->prepare($sql_pr);
        $q_pr->bindParam(':pid', $p_id);
        $q_pr->execute();
        $row_pr = $q_pr->fetch(PDO::FETCH_OBJ);

        // บันทึกรายละเอียดลง tblorder_detail
        $sql_det = "INSERT INTO tblorder_detail (ID_Order, ID_Product, Quantity, Unit_Price) VALUES (:oid, :pid, :qty, :price)";
        $q_det = $dbh->prepare($sql_det);
        $q_det->bindParam(':oid', $order_id);
        $q_det->bindParam(':pid', $p_id);
        $q_det->bindParam(':qty', $qty);
        $q_det->bindParam(':price', $row_pr->Pro_Price);
        $q_det->execute();

        // ตัดสต็อกสินค้าในคอลัมน์ Pro_Total
        $sql_update = "UPDATE tblproduct SET Pro_Total = Pro_Total - :qty WHERE ID = :pid";
        $q_update = $dbh->prepare($sql_update);
        $q_update->bindParam(':qty', $qty, PDO::PARAM_INT);
        $q_update->bindParam(':pid', $p_id, PDO::PARAM_INT);
        $q_update->execute();
    }

    $dbh->commit();
    unset($_SESSION['cart']); // ล้างตระกร้าหลังสั่งซื้อสำเร็จ
    echo "<script>alert('บันทึกการสั่งซื้อและตัดสต็อกเรียบร้อยแล้ว');</script>";
    echo "<script>window.location.href='index.php';</script>";

} catch (Exception $e) {
    $dbh->rollBack();
    echo "<script>alert('เกิดข้อผิดพลาด: " . $e->getMessage() . "');</script>";
    echo "<script>window.location.href='cart.php';</script>";
}
?>