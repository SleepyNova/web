<?php
session_start();

// รับค่า ID ที่ส่งมาจากลิงก์ ?id=...
$p_id = $_GET['id'];

if(isset($p_id)) {
    // ลบสินค้าตัวที่เลือกออกจากตะกร้า
    unset($_SESSION['cart'][$p_id]);
}

// เด้งกลับหน้าตะกร้า
echo "<script>window.location.href='cart.php';</script>";
?>