<?php
session_start();
error_reporting(0);
include("include/dbconnection.php");

if(isset($_GET['delid'])){
  try{
    $rid = intval($_GET['delid']);
    $sql = "delete from tblproduct where ID=:rid";
    $query=$dbh->prepare($sql);
    $query->bindParam(':rid',$rid, PDO::PARAM_STR);
    $query->execute();
    echo "<script>alert('Product have been deleted')</script>";
    echo "<script>window.location.href= 'manage_product.php'</script>";


  
  }catch(PDOException $e)
  {
    exit("Error: ".$e->getMessage());
  }

}

?>

<!DOCTYPE html>
<html>
<head>
   
    <title>Manage Product</title>
    <!-- plugins:css -->
    <link rel="stylesheet" href="vendors/simple-line-icons/css/simple-line-icons.css">
    <link rel="stylesheet" href="vendors/flag-icon-css/css/flag-icon.min.css">
    <link rel="stylesheet" href="vendors/css/vendor.bundle.base.css">
 
      <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="../plugins/fontawesome-free/css/all.min.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="../plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="../plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="../plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
 
 
    <!-- endinject -->
    <!-- Plugin css for this page -->
    <link rel="stylesheet" href="./vendors/daterangepicker/daterangepicker.css">
    <link rel="stylesheet" href="./vendors/chartist/chartist.min.css">
    <!-- End plugin css for this page -->
    <!-- inject:css -->
    <!-- endinject -->
    <!-- Layout styles -->
    <link rel="stylesheet" href="./css/style.css">
    <!-- End layout styles -->
   
  </head>
    <body>

<div class="container-scroller">
<!-- partial:partials/_navbar.html -->
<?php include_once('include/header.php');?>
<!-- partial -->
<div class="container-fluid page-body-wrapper">
<!-- partial:partials/_sidebar.html -->
<?php include_once('include/sidebar.php');?>
<!-- partial -->
<div class="main-panel">
<div class="content-wrapper">
<div class="page-header">
<h3 class="page-title"> Manage Product </h3>
<nav aria-label="breadcrumb">
<ol class="breadcrumb">
<li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
<li class="breadcrumb-item active" aria-current="page"> Manage Product</li>
</ol>
</nav>
</div>
<div class="row">
<div class="col-md-12 grid-margin stretch-card">
<div class="card">
<div class="card-body">
<div class="d-sm-flex align-items-center mb-4">
<h4 class="card-title mb-sm-0">Manage Product</h4>
<!-- <a href="#" class="text-dark ml-auto mb-3 mb-sm-0"> View all Classes</a> -->
</div>
<div class="table-responsive border rounded p-1">
<table id="example1" class="table table-striped table-bordered">
<thead>
<tr>
<th class="font-weight-bold">ID</th>
<th class="font-weight-bold">Category</th>
<th class="font-weight-bold">Pro_Name</th>
<th class="font-weight-bold">Pro_Price</th>
<th class="font-weight-bold">Pro_Cost</th>
<th class="font-weight-bold">Pro_Image</th>
<th class="font-weight-bold">Pro_Total</th>
</tr>
</thead>
<tbody>
    <?php
                $sql = "SELECT tblproduct.*, tblproduct.ID as pid, tblcategory.NameCategory 
                FROM tblproduct 
                JOIN tblcategory ON tblproduct.ID_Category = tblcategory.ID";
                $query=$dbh->prepare($sql);
                $query->execute(); 
                $result = $query->fetchAll(PDO::FETCH_OBJ);
                $cnt=1;
                if($query->rowCount() > 0){
                    foreach($result as $row){
    ?>
<tr>
<td><?php echo htmlentities($cnt);?></td>
<td><?php echo htmlentities($row->NameCategory);?></td>
<td><?php echo htmlentities($row->Pro_Name);?></td>
<td><?php echo htmlentities($row->Pro_Price);?></td>
<td><?php echo htmlentities($row->Pro_Cost);?></td>
<td align="center">
    <img width="50" height="50" style="object-fit: cover;" src="productimg/<?php echo htmlentities($row->Pro_Image);?>" alt="image">
</td>
<td><?php echo htmlentities($row->Pro_Total);?></td>
 
<td>
<a href="edit-product.php?editid=<?php echo htmlentities($row->pid);?>" class="btn btn-primary btn-sm">
    <i class="icon-pencil"></i> Edit
</a>
<a href="manage_product.php?delid=<?php echo $row->ID;?>" onclick="return confirm('Are you sure?');"> <button type="button" class="btn btn-danger">Delete</button>
</td> 
</tr> <?php 
              $cnt = $cnt+1;  }
            }
        ?>
</tbody>
</table>
</div>
 
                  </div>
</div>
</div>
</div>
</div>
<!-- content-wrapper ends -->
<!-- partial:partials/_footer.html -->
<?php include_once('includes/footer.php');?>
<!-- partial -->
</div>
<!-- main-panel ends -->
</div>
<!-- page-body-wrapper ends -->
</div>
<!-- container-scroller -->




 <!-- plugins:js -->
    <script src="vendors/js/vendor.bundle.base.js"></script>
    <!-- endinject -->
    <!-- Plugin js for this page -->
    <script src="./vendors/chart.js/Chart.min.js"></script>
    <script src="./vendors/moment/moment.min.js"></script>
    <script src="./vendors/daterangepicker/daterangepicker.js"></script>
    <script src="./vendors/chartist/chartist.min.js"></script>
    <!-- End plugin js for this page -->
    <!-- inject:js -->
    <script src="js/off-canvas.js"></script>
    <script src="js/misc.js"></script>
    <!-- endinject -->
    <!-- Custom js for this page -->
    <script src="./js/dashboard.js"></script>
    <!-- End custom js for this page -->

        
<!-- jQuery -->
<script src="../plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<!-- <script src="../plugins/bootstrap/js/bootstrap.bundle.min.js"></script> -->
<!-- DataTables  & Plugins -->
<script src="../plugins/datatables/jquery.dataTables.min.js"></script>
<script src="../plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="../plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="../plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="../plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="../plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="../plugins/jszip/jszip.min.js"></script>
<script src="../plugins/pdfmake/pdfmake.min.js"></script>
<script src="../plugins/pdfmake/vfs_fonts.js"></script>
<script src="../plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="../plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="../plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
 
<!-- Page specific script -->
<script>
  $(function () {
    $("#example1").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      //"buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
      "buttons": ["copy", "csv", "print"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,
    });
  });
</script>
    </body>
</html>