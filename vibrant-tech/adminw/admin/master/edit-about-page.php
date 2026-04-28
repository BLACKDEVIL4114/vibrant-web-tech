<?php
session_start();
// Check, if username session is NOT set then this page will jump to login page

if ($_SESSION['username']=="") 
{
header('Location:../index.php');
}
$user=$_SESSION['user'];

include("../../database.php"); 


//user info and get details
$qry="SELECT typee,name FROM user where username='$user'";   
$result = $conn->query($qry);
$row = $result->fetch_array();
$designation=$row['typee'];
$uname=$row['name'];

$msg='';


if($_POST['h1']==1)
{

  $id=mysqli_real_escape_string($conn,$_POST['id']);
  $content_1=mysqli_real_escape_string($conn,$_POST['content_1']);
  $content1_details=mysqli_real_escape_string($conn,$_POST['content1_details']);
  $content_2=mysqli_real_escape_string($conn,$_POST['content_2']);
  $content2_details=mysqli_real_escape_string($conn,$_POST['content2_details']);
  $content_3=mysqli_real_escape_string($conn,$_POST['content_3']);
  $content3_details=mysqli_real_escape_string($conn,$_POST['content3_details']);
  $content_4=mysqli_real_escape_string($conn,$_POST['content_4']);
  $content4_details=mysqli_real_escape_string($conn,$_POST['content4_details']);

  $qry_update="UPDATE about_page SET content_1='$content_1',content1_details='$content1_details',content_2='$content_2',content2_details='$content2_details',content_3='$content_3',content3_details='$content3_details',content_4='$content_4',content4_details='$content4_details' WHERE id=1";
  $sq1=$conn->query($qry_update);
    if($sq1)
  {
      $msg="Details Update successfully...!!!!";

  }


} 
?>
<!DOCTYPE html>
<html>
<head>
<base href="<?=$relative_path;?>">
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<title>
<?=$softtitle;?>
</title>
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
<!-- jQuery 2.2.3 -->
<script src="../plugins/jQuery/jquery-2.2.3.min.js"></script>
<link href="../plugins/input-image-display/fileinput.css" media="all" rel="stylesheet" type="text/css" />
<script src="../plugins/input-image-display/fileinput.min.js" type="text/javascript"></script>
<!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
<!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->
<style type="text/css">
<!--
.style1 {
	color: #666666
}
.style4 {
	color: #999999;
	font-weight: bold;
	font-size: 14px;
}
.style86 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 12px;
}
.style91 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 12px;
	color: #666666;
}
.style96 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 12px;
	font-weight: bold;
	color: #999999;
}
-->
</style>
</head>
<body class="hold-transition skin-blue sidebar-mini">
<?php 
	 
$qry="select * from about_page WHERE id=1";
$result = $conn->query($qry);
$row = $result->fetch_array();
	

?>
<div class="wrapper">
  <?php include('../include/header.php'); ?>
  <!-- Left side column. contains the logo and sidebar -->
  <?php include('../include/side-menu.php'); ?>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <!-- Main content -->
    <section class="content">
      <!-- Small boxes (Stat box) -->
      <div class="row"> </div>
      <!-- /.row -->
      <!-- Main row -->
      <div class="row">
        <!-- Left col -->
        <section class="col-lg-12 connectedSortable">
          <!-- Custom tabs (Charts with tabs)-->
          <div class="box" style="border-top:none;">
            <!-- /.box-header -->
            <div class="box-content">
              <div class="box box-info col-md-6">
                <div class="box-header with-border">
                  <h3 class="box-title"><i class="fa fa-pencil-square-o"></i> EDIT ABOUT PAGE</h3>
                </div>
                <h5 style="font-size:15px;color:#CC3300;"></h5>
                <!-- /.box-header -->
                <!-- form start -->
                <form class="form-horizontal" id="form1" name="form1" method="post" action="" onSubmit="return selIt();" enctype="multipart/form-data" >
                  
                  <div class="box-body">
                     <div class="col-sm-12" style="color:green;font-weight: bold;margin:15px">
                      <center><?php if(!$msg==""){ echo $msg ;} ?></center>
                    </div>
                    <div class="form-group">
                      <label for="usernamee" class="col-sm-2">Content-1 Title :</label>
                      <div class="col-sm-10">
                        <input type="text" class="form-control" name="content_1" id="name" placeholder="Enter content-1 Title " required value="<?=$row['content_1'];?>" />
                          <input name="h1" type="hidden" id="h1" value="1" />
                      </div>
                    </div>
                    <div class="form-group">
                      <label for="passwrod" class="col-sm-2">Content-1  Details:</label>
                      <div class="col-sm-10">
                        
                         <textarea class="textarea form-control" placeholder="Place Details" style="width: 100%; height: 300px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;" name="content1_details" id="details" ><?=$row['content1_details'];?></textarea>
                        
                      </div>
                    </div>
                     <div class="form-group">
                      <label for="usernamee" class="col-sm-2">Content-2 Title :</label>
                      <div class="col-sm-10">
                        <input type="text" class="form-control" name="content_2" id="name" placeholder="Enter content-1 Title " required value="<?=$row['content_2'];?>" />
                      </div>
                    </div>
                    <div class="form-group">
                      <label for="passwrod" class="col-sm-2">Content-2  Details:</label>
                      <div class="col-sm-10">
                        
                         <textarea class="textarea form-control" placeholder="Place Details" style="width: 100%; height: 300px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;" name="content2_details" id="details" ><?=$row['content2_details'];?></textarea>
                        
                      </div>
                    </div>
                     <div class="form-group">
                      <label for="usernamee" class="col-sm-2">Content-3 Title :</label>
                      <div class="col-sm-10">
                        <input type="text" class="form-control" name="content_3" id="name" placeholder="Enter content-1 Title " required value="<?=$row['content_3'];?>" />

                      </div>
                    </div>
                    <div class="form-group">
                      <label for="passwrod" class="col-sm-2">Content-3  Details:</label>
                      <div class="col-sm-10">
                         <textarea class="textarea form-control" placeholder="Place Details" style="width: 100%; height: 300px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;" name="content3_details" id="details" ><?=$row['content3_details'];?></textarea>
                      </div>
                    </div>
                     <div class="form-group">
                      <label for="usernamee" class="col-sm-2">Content-4 Title :</label>
                      <div class="col-sm-10">
                        <input type="text" class="form-control" name="content_4" id="name" placeholder="Enter content-1 Title " required value="<?=$row['content_4'];?>" />
                      </div>
                    </div>
                    <div class="form-group">
                      <label for="passwrod" class="col-sm-2">Content-4  Details:</label>
                      <div class="col-sm-10">
                        
                         <textarea class="textarea form-control" placeholder="Place Details" style="width: 100%; height: 300px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;" name="content4_details" id="details" ><?=$row['content4_details'];?></textarea>
                        
                      </div>
                    </div>

                  </div>
                  <!-- /.box-body -->
                  <div class="box-footer">
                    <button type="submit" class="btn btn-info ">Save changes</button>
                    <button type="reset" onClick="history.go(-1);" class="btn btn-default pull-right">Cancel</button>
                  </div>
                  <!-- /.box-footer -->
                </form>
              </div>
            </div>
          </div>
        </section>
        </section>
        <!-- right col -->
      </div>
      <!-- /.row (main row) -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  <?php include('../include/footer.php'); ?>
</div>
<!-- ./wrapper -->

<!-- jQuery UI 1.11.4 -->
<script src="../dist/js/jquery-ui.min.js"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
  $.widget.bridge('uibutton', $.ui.button);
</script>
<!-- Bootstrap 3.3.6 -->
<script src="../bootstrap/js/bootstrap.min.js"></script>
<!-- Morris.js charts -->
<script src="../dist/js/raphael-min.js"></script>
<script src="../plugins/morris/morris.min.js"></script>
<!-- Sparkline -->
<script src="../plugins/sparkline/jquery.sparkline.min.js"></script>
<!-- jvectormap -->
<script src="../plugins/jvectormap/jquery-jvectormap-1.2.2.min.js"></script>
<script src="../plugins/jvectormap/jquery-jvectormap-world-mill-en.js"></script>
<!-- jQuery Knob Chart -->
<script src="../plugins/knob/jquery.knob.js"></script>
<!-- daterangepicker -->
<script src="../dist/js/moment.min.js"></script>
<script src="../plugins/daterangepicker/daterangepicker.js"></script>
<!-- datepicker -->
<script src="../plugins/datepicker/bootstrap-datepicker.js"></script>
<!-- Bootstrap WYSIHTML5 -->
<script src="../plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.min.js"></script>
<!-- Slimscroll -->
<script src="../plugins/slimScroll/jquery.slimscroll.min.js"></script>
<!-- FastClick -->
<script src="../plugins/fastclick/fastclick.js"></script>
<!-- AdminLTE App -->
<script src="../dist/js/app.min.js"></script>
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<script src="../dist/js/pages/dashboard.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="../dist/js/demo.js"></script>
</body>
</html>
