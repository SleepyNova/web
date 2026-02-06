<?php 
session_start();
//$_SESSION['adname'] == "";
//$_SESSION['adid'] == "";
session_unset();
echo '<script type="text/javascript">';
echo 'window.location.href="../index.php";';
echo '</script>';
?>

