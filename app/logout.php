<?php
session_start();
// ล้างค่าตัวแปร session ทั้งหมด
session_unset(); 
// ทำลาย session ทิ้ง
session_destroy(); 

// เด้งกลับไปหน้าแรก
echo "<script>window.location.href='index.php';</script>";
?>