<?php
include("../../database.php");  
session_start();
// Check, if username session is NOT set then this page will jump to login page

if ($_SESSION['username']=="") 
{
header('Location:../index.php');
}
$user=$_SESSION['user'];

//user info and get details
$qry="SELECT typee,name FROM user where username='$user'";   
$result = $conn->query($qry);
$row = $result->fetch_array();
$designation=$row['typee'];
$uname=$row['name'];



if($_POST['h1']==1)
{

$id=$_POST['id'];
$qm1=$_POST['qm1'];

$tittle=mysqli_real_escape_string($conn,$_POST['tittle']);
$status=mysqli_real_escape_string($conn,$_POST['status']);
$alias=preg_replace('!\s+!', ' ',preg_replace("/[^A-Za-z0-9 \s+]/",' ',trim($tittle, " ")));
$alias=substr(strip_tags($alias), 0, 40);
$alias_iimmgg=preg_replace('!\s+!', '-',preg_replace("/[^A-Za-z0-9 \s+]/",' ',substr(strip_tags($alias), 0, 30)));


  //img upload to dir
$idir = "gallery-img/"; 
$idirr = "../../../gallery-img/";  
$userfile_extn=explode(".",strtolower($_FILES['img']['name']));

//image validation jpeg,png images
if (($userfile_extn[1] != "jpg") && ($userfile_extn[1] != "jpeg") && ($userfile_extn[1] != "png") &&($userfile_extn[1] != "")) 
{
$msg="Image File Extention Invalid , Please Upload Valid Image";    

}else{

//copy to images to folder
if(!$_FILES['img']['tmp_name']==""){
$copy = copy($_FILES['img']['tmp_name'], $idirr."".$alias_iimmgg."-".time().".".$userfile_extn[1]);
$img=$idir."".$alias_iimmgg."-".time().".".$userfile_extn[1];
if($img==$idir."."){ $img=$qm1; }else{ unlink("../../../$qm1"); }

} }

if($img==""){ $img=$qm1; }


$qury1="UPDATE photo_gallery SET tittle='$tittle',img='$img',status='$status' WHERE id='$id'";
$sq1=$conn->query($qury1);


if($sq1){ header("location:../photo-gallery.php"); }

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
  if($_GET['id']!="")
{
   $id =$_GET['id'];
   
  $qry="select * from photo_gallery WHERE id=$id";
  $result = $conn->query($qry);
  $row = $result->fetch_array();

  $status=$row['status'];
  $qm1=$row['img'];
  }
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
                  <h3 class="box-title"><i class="fa fa-pencil-square-o"></i>Edit Photo Gallery</h3>
                </div>
                <!-- /.box-header -->
                <!-- form start -->
                 <form class="form-horizontal" id="form1" name="form1" method="post" action="" onSubmit="return selIt();" enctype="multipart/form-data" >
                  <div class="box-body">
                    <div class="form-group">
                      <label for="name" class="col-sm-2">Tittle :</label>
                      <div class="col-sm-7">
                        <input name="tittle" id="tittle" type="text" class="form-control"  placeholder="Enter Tittle" value="<?php echo $row['tittle']; ?>" required />
                       <input name="h1" type="hidden" id="h1" value="1" />
                       <input name="id" type="hidden" id="id" value="<?php echo $id ; ?>" />
                       <input name="qm1" type="hidden" id="id" value="<?php echo $qm1 ; ?>" />
                      </div>
                    </div>
                    <?php if(!$qm1==""){ ?>               
   <div class="file-preview"  style="width:57%;margin-left:17%;">
   <div class="file-preview-status text-center text-success"></div>
   <!--<div class="close fileinput-remove text-right">×</div>-->
   <div class="file-preview-thumbnails">
<div class="file-preview-frame"><img src="../../<?=$qm1;?>" class="file-preview-image"></div>Current Image</div>
   <div class="clearfix"></div></div>
   <?php } ?> 
                     <div class="form-group">
                      <label for="email" class="col-sm-2"> Change Image:</label>
                      <div class="col-sm-7">
                        <input name="img"  type="file"  class="file" multiple=true data-preview-file-type="any">
                      </div>
                    </div>
              
                    <div class="form-group">
                      <label class="col-sm-2">Status :</label>
                      <div class="col-sm-6">
                        <?php if($status==1) { ?>
                        <div class="col-sm-3 col-xs-6">
                          <label>
                          <input name="status" type="radio" value="1" checked="checked" />
                          Active</label>
                        </div>
                        <div class="col-sm-6 col-xs-6">
                          <label>
                          <input name="status" type="radio" value="0"/>
                          Deactive</label>
                        </div>
                        <?php }  else { ?>
                        <div class="col-sm-3 col-xs-6">
                          <label>
                          <input name="status" type="radio" value="1"  />
                          Active</label>
                        </div>
                        <div class="col-sm-6 col-xs-6">
                          <label>
                          <input name="status" type="radio" value="0" checked="checked" />
                          Deactive</label>
                        </div>
                        <?php } ?>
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
  <?php include('../include/footer.php'); ?>
</div>
<!-- ./wrapper -->
<!-- jQuery 2.2.3 -->
<script src="../plugins/jQuery/jquery-2.2.3.min.js"></script>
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
