<?php
session_start();
error_reporting(0);
include("include/dbconnection.php");

if(isset($_POST['submit'])){
    try{
    $ID_Category  = $_POST['ID_Category'];
    $Pro_Name = $_POST['Pro_Name'];
    $Pro_Price = $_POST['Pro_Price'];
    $Pro_Cost = $_POST['Pro_Cost'];
    $Pro_Total = $_POST['Pro_Total'];

    $Pro_Image = $_FILES['Pro_Image']["name"];
    $extension = substr($Pro_Image,strlen($Pro_Image)-4,strlen($Pro_Image));
    $allowed_extension = array(".jpg",".jpeg",".png",".gif");

    if(!in_array($extension,$allowed_extension) && $Pro_Image!=""){
        echo "<script>alert('Invalid Format')</script>";
    }else{
       echo $new_Image = md5($Pro_Image).time().$extension;
        move_uploaded_file($_FILES['Pro_Image']["tmp_name"],"productimg/".$new_Image);

    }


//  die("in here");

    // print_r($_POST);
    // die();

    $sql = "INSERT INTO tblproduct (ID_Category, Pro_Name, Pro_Price, Pro_Cost, Pro_Image, Pro_Total)
VALUES (:idcat, :proname, :proprice, :procost, :proimage, :prototal);";
    $query=$dbh->prepare($sql);
    $query->bindParam(':idcat',$ID_Category, PDO::PARAM_STR);
    $query->bindParam(':proname',$Pro_Name, PDO::PARAM_STR);
    $query->bindParam(':proprice',$Pro_Price, PDO::PARAM_STR);
    $query->bindParam(':procost',$Pro_Cost, PDO::PARAM_STR);
    $query->bindParam(':proimage',$new_Image, PDO::PARAM_STR);
    $query->bindParam(':prototal',$Pro_Total, PDO::PARAM_STR);
    $query->execute();
        $LastInsertId =$dbh->lastInsertID();
        if($LastInsertId>0){
            echo "<script>alert('Product have been added.')</script>";
            echo "<script>window.location.href= 'manage_product.php'</script>";
        }else{
            echo "<script>alert('Something went wrong, please try again.')</script>";
        }




  
  }catch(PDOException $e)
  {
    exit("Error: ".$e->getMessage());
  }
}

?>

<!DOCTYPE html>
<html>
<head>
   
    <title>Add Product</title>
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
<h3 class="page-title"> Add Product </h3>
<nav aria-label="breadcrumb">
<ol class="breadcrumb">
<li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
<li class="breadcrumb-item active" aria-current="page"> Add Product</li>
</ol>
</nav>
</div>
<div class="row">
<div class="col-md-12 grid-margin stretch-card">
<div class="card">
<div class="card-body">
<div class="d-sm-flex align-items-center mb-4">
<h4 class="card-title mb-sm-0">Add Product</h4>
<!-- <a href="#" class="text-dark ml-auto mb-3 mb-sm-0"> View all Classes</a> -->
</div>
<div>
<form method="post" action="add-product.php" enctype="multipart/form-data">
  <select class="form-control" id="ID_category" name="ID_Category" required>
    <option>Select Category</option>
    <?php
            $sql = "SELECT ID,NameCategory FROM tblcategory";
            $query=$dbh->prepare($sql);
            $query->execute(); 
            $result = $query->fetchAll(PDO::FETCH_OBJ);
            if($query->rowCount() > 0){
                foreach($result as $row){ ?>
                        <option value="<?php echo htmlentities($row->ID)?>"><?php echo htmlentities($row->NameCategory)?></option>

            <?php    }
            }
    ?>
    <!-- <option>1</option>
    <option>2</option>
    <option>3</option> -->
</select>
        </div>

  <div class="form-group">
    <label for="Pro_Name">Pro_Name:</label>
    <input type="Pro_Name" class="form-control" id="Pro_Name" name="Pro_Name">
  </div>

   <div class="form-group">
    <label for="Pro_Price">Pro_Price:</label>
    <input type="Pro_Price" class="form-control" id="Pro_Price" name="Pro_Price">
  </div>

  <div class="form-group">
    <label for="Pro_Cost">Pro_Cost:</label>
    <input type="Pro_Cost" class="form-control" id="Pro_Cost" name="Pro_Cost">
  </div>

  <div class="form-group">
    <label for="Pro_Image">Pro_Image:</label>
    <input type="file" class="form-control" id="Pro_Image" name="Pro_Image">
  </div>

  <div class="form-group">
    <label for="Pro_Total">Pro_Total:</label>
    <input type="Pro_Total" class="form-control" id="Pro_Total" name="Pro_Total">
  </div>

  <button type="submit" class="btn btn-primary" name="submit">Add Product</button>
</form>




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