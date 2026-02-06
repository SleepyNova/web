<?php
session_start();

// กำหนดค่าเริ่มต้น
$p_id = null;
$qty = 1;

// ตรวจสอบว่าส่งมาแบบไหน (POST จากฟอร์ม หรือ GET จากลิงก์)
if(isset($_POST['proid'])){
    // กรณีที่ 1: มาจากฟอร์มเลือกจำนวน
    $p_id = $_POST['proid'];
    $qty = intval($_POST['quantity']); // รับจำนวนที่ลูกค้ากรอก
    if($qty <= 0) $qty = 1; // กันพลาด ถ้ากรอก 0 หรือติดลบ ให้เป็น 1
} elseif(isset($_GET['proid'])){
    // กรณีที่ 2: มาจากลิงก์ธรรมดา (ถ้ามี)
    $p_id = $_GET['proid'];
    $qty = 1; 
}

if($p_id){
    // สร้างตะกร้าถ้ายังไม่มี
    if(!isset($_SESSION['cart'])){
        $_SESSION['cart'] = array();
    }
    
    // เพิ่มสินค้าลงตะกร้า
    if(isset($_SESSION['cart'][$p_id])){
        $_SESSION['cart'][$p_id] += $qty; // มีแล้ว ให้บวกเพิ่มตามจำนวนที่ระบุ
    }else{
        $_SESSION['cart'][$p_id] = $qty; // ยังไม่มี ให้เริ่มด้วยจำนวนที่ระบุ
    }
}

// เพิ่มเสร็จแล้ว ไปหน้าตะกร้าสินค้า
echo "<script>window.location.href='cart.php';</script>";
?>