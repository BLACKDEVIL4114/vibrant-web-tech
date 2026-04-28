<?php
session_start();
// Check, if username session is NOT set then this page will jump to login page

if ($_SESSION['username']=="") 
{
header('Location:../index.php');
}
$user=$_SESSION['user'];

include("../database.php"); 




//user info and get details
$qry="SELECT id,typee,name FROM user where username='$user'";   
$result = $conn->query($qry);
$row = $result->fetch_array();
$designation=$row['typee'];
$uname=$row['name'];
$uid=$row['id'];

?>

<!DOCTYPE html> 
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?=$softtitle;?></title>
  <meta name="robots" content="noindex,nofollow">
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.6 -->
  <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="../dist/css/font-awesome/css/font-awesome.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="../dist/css/font-awesome/css/ionicons.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="../dist/css/AdminLTE.min.css">
  <!-- AdminLTE Skins. Choose a skin from the css/skins
       folder instead of downloading all of them to reduce the load. -->
  <link rel="stylesheet" href="../dist/css/skins/_all-skins.min.css">
  <!-- iCheck -->
  <link rel="stylesheet" href="../plugins/iCheck/flat/blue.css">
  <!-- Morris chart -->
  <link rel="stylesheet" href="../plugins/morris/morris.css">
  <!-- jvectormap -->
  <link rel="stylesheet" href="../plugins/jvectormap/jquery-jvectormap-1.2.2.css">
  <!-- Date Picker -->
  <link rel="stylesheet" href="../plugins/datepicker/datepicker3.css">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="../plugins/daterangepicker/daterangepicker.css">
  <!-- bootstrap wysihtml5 - text editor -->
  <link rel="stylesheet" href="../plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="../plugins/datatables/dataTables.bootstrap.css">

  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->
</head>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <?php include('include/header.php'); ?>
    <!-- Left side column. contains the logo and sidebar -->  
  <?php include('include/side-menu.php'); ?>
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1 style="background: #fff;padding: 15px 10px;font-weight: normal;border-bottom: 3px solid #d2d6de;">
        Manage Business
        <a href="master/create-product.php" class="btn btn-primary pull-right" >Create Business</a>
      </h1>      
    </section>

    <!-- Main content -->
    <section class="content">
      <!-- Small boxes (Stat box) -->
      <div class="row">
        
       
      </div>
      <!-- /.row --> 
      <!-- Main row -->
      <div class="row">
        <!-- Left col -->
        <section class="col-lg-12 connectedSortable">
          <!-- Custom tabs (Charts with tabs)-->
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Business Details</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
            
            <div class="table-responsive">
            
              <table id="example1" class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Sr No</th>
                                                 <th>Date</th>
                                                <th>Create User</th>
                                                 <th>Category</th>
                                                <th>Name</th>
                                               
                                               <!-- <th>Image</th>-->
                                                <th>status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
<?php 
$i=0;
        
$qry="SELECT product.id,product.name,product.img,product.status,product.whatsapp_mobile,category.name as category_name,product.mrp,user.name AS create_user,product.create_date FROM product 
left join category on product.category=category.id
left join user on user.id=product.uid where uid='$uid'";    
$result = $conn->query($qry); 
while($row = $result->fetch_array())
{
$i=$i+1;
$catergory=$row['category'];
$status=$row['status'];
if($status==1){ $statuss="<span class=\"label label-success\">Active</span>"; } else { $statuss="<span class=\"label label-warning\">Deactive</span>"; } 
?>                                  
                                            <tr>
                                                <td><?=$i;?></td>
                                                <td><?=date("d-m-Y", strtotime($row['create_date']))?></td>
                                                <td><?=$row['create_user'];?></td>
                                                  <td><?=$row['category_name'];?></td>
                                                <td><?=$row['name'];?></td>
                                              
                                               <?php /*?> <td><?php if(!$row['img']==""){?><img src="../../<?=$row['img'];?>" style="width:60px;"/><?php } ?></td> <?php */?>
                                                <td><?=$statuss;?></td>
                                                <td>
<a button class="btn btn-success btn-sm" href="master/edit-product.php?id=<?=$row['id'];?>"><i class="fa  fa-edit"></i></button></a>
<?php if($define_sub_category_delete_option_activation==1){ ?><a button class="btn btn-danger btn-sm" onClick="window.open('master/delete-product.php?id=<?=$row[0];?>',   'win1','width=950, height=800, menubar=no ,scrollbars=yes,top=50,left=100')"><i class="fa fa-times"></i></button></a><?php } ?></td>
                                            </tr>
                                            <?php } ?>
                                        </tbody>
                                        <tfoot>
                                        </tfoot>
                                    </table>                                   
                                    
                                    
            </div>
            <!-- /.box-body -->
          </div> 
        </section>
        
        <!-- /.Left col -->
        <!-- right col (We are only adding the ID to make the widgets sortable)-->
        <!--<section class="col-lg-4 connectedSortable">

      
               

        </section>-->
        <!-- right col -->
      </div>
      <!-- /.row (main row) -->

    </section>
    <!-- /.content -->
  </div>
    <!-- /.content-wrapper -->
  
  <?php include('include/footer.php'); ?>

</div>
<!-- ./wrapper -->

<script src="../plugins/jQuery/jquery-2.2.3.min.js"></script>
<!-- Bootstrap 3.3.6 -->
<script src="../bootstrap/js/bootstrap.min.js"></script>
<!-- DataTables -->
<script src="../plugins/datatables/jquery.dataTables.min.js"></script>
<script src="../plugins/datatables/dataTables.bootstrap.min.js"></script>
<!-- SlimScroll -->
<script src="../plugins/slimScroll/jquery.slimscroll.min.js"></script>
<!-- FastClick -->
<script src="../plugins/fastclick/fastclick.js"></script>
<!-- AdminLTE App -->
<script src="../dist/js/app.min.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="../dist/js/demo.js"></script>
<script>
  $(function () {
    $("#example1").DataTable();
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": false
    });
  });
</script>
</body>
</html>
