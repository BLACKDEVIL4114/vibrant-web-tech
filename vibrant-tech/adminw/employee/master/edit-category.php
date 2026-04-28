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



if($_POST['h1']==1)
{
 

$name=mysqli_real_escape_string($conn,$_POST['name']);
$alias=preg_replace('!\s+!', ' ',preg_replace("/[^A-Za-z0-9 \s+]/",' ',trim($name, " ")));
$alias=substr(strip_tags($alias), 0, 40);

$alias_iimmgg=preg_replace('!\s+!', '-',preg_replace("/[^A-Za-z0-9 \s+]/",' ',substr(strip_tags($alias), 0, 30)));
$details=mysqli_real_escape_string($conn,$_POST['details']);

$status=mysqli_real_escape_string($conn,$_POST['status']);
$id=mysqli_real_escape_string($conn,$_POST['id']);
$qm1=mysqli_real_escape_string($conn,$_POST['qm1']);
$m_title=mysqli_real_escape_string($conn,$_POST['m_title']);
$m_desc=mysqli_real_escape_string($conn,$_POST['m_desc']);
$m_keyword=mysqli_real_escape_string($conn,$_POST['m_keyword']);
$whatsapp_mobile=mysqli_real_escape_string($conn,$_POST['whatsapp_mobile']);
$type_id=mysqli_real_escape_string($conn,$_POST['type_id']);

//img upload to dir
$idir = "category-images/"; 
$idirr = "../../../category-images/";  
$userfile_extn=explode(".",strtolower($_FILES['qimage']['name']));

//image validation jpeg,png images
if (($userfile_extn[1] != "jpg") && ($userfile_extn[1] != "jpeg") && ($userfile_extn[1] != "png") &&($userfile_extn[1] != "")) 
{
$msg="Image File Extention Invalid , Please Upload Valid Image";		

}else{

//copy to images to folder
if(!$_FILES['qimage']['tmp_name']==""){
$copy = copy($_FILES['qimage']['tmp_name'], $idirr."".$alias_iimmgg."-".time().".".$userfile_extn[1]);
$qimage=$idir."".$alias_iimmgg."-".time().".".$userfile_extn[1];
if($qimage==$idir."."){ $qimage=$qm1; }else{ unlink("../../../$qm1"); }

} }

if($qimage==""){ $qimage=$qm1; }


			
$qury1="Update category set name='$name',alias='$alias',details='$details',img='$qimage',status='$status',m_title='$m_title',m_desc='$m_desc',m_keyword='$m_keyword',whatsapp_mobile='$whatsapp_mobile',type_id='$type_id'  where id='$id'";				
$sq1 = $conn->query($qury1);


if(mysqli_affected_rows($conn)>=1){  header("location:../manage-category.php"); }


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
	if($_GET['id']!="")
{
	 $id =$_GET['id'];
	 
	$qry="select * from category WHERE id=$id";
$result = $conn->query($qry);
$row = $result->fetch_array();
    $name=htmlspecialchars($row[1]);
	$details=$row[3];
	$qm1=$row[4];
	$status=$row[5];
	$m_title=$row['m_title'];
    $m_desc=$row['m_desc'];
    $m_keyword=$row['m_keyword'];
    $type_id=$row['type_id'];
	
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
                  <h3 class="box-title"><i class="fa fa-pencil-square-o"></i> EDIT Category</h3>
                </div>
                <h5 style="font-size:15px;color:#CC3300;"></h5>
                <!-- /.box-header -->
                <!-- form start -->
                <form class="form-horizontal" id="form1" name="form1" method="post" action="" onSubmit="return selIt();" enctype="multipart/form-data" >
                  <div class="box-body">
                      <?php /*?><div class="form-group">
                      <label for="usernamee" class="col-sm-2">Select Type :</label>
                      <div class="col-sm-10">

                           <select name="type_id" class="form-control"  required>
                            <option value="">Select Type </option>
<?php 
$sqlb="SELECT id,name FROM category_type where status=1";
$resultb = $conn->query($sqlb);
while($rowb = $resultb->fetch_array())
{
  ?>
  <option <?php if($type_id==$rowb['id']){  echo "selected"; } ?> value="<?=$rowb['id'];?>"> <?=$rowb['name'];?> </option>
  <?php } ?>
      </select>
                      </div>
                    </div><?php */?>
                    <div class="form-group">
                      <label for="usernamee" class="col-sm-2">Category Name :</label>
                      <div class="col-sm-10">
                        <input type="text" class="form-control" name="name" id="name" placeholder="Enter Category Name" required value="<?=$name;?>" />
                          <input name="h1" type="hidden" id="h1" value="1" />
                          <input name="id" type="hidden" id="id" value="<?=$id;?>" />
                          <input name="qm1" type="hidden" id="qm1" value="<?=$qm1;?>" />
                      </div>
                    </div>
                    <div class="form-group">
                      <label for="passwrod" class="col-sm-2">Category Details :</label>
                      <div class="col-sm-10">
                        
                         <textarea class="textarea form-control" placeholder="Place Details" style="width: 100%; height: 300px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;" name="details" id="details" ><?=$details;?></textarea>
                        
                      </div>
                    </div>
                    
                     <div class="form-group">
                      <label for="email" class="col-sm-2">Banner Image :<span style="color:red"><br>(Size: 1600 px X 310 px)</span></label>
                      <div class="col-sm-10">
                        <input name="qimage" id="qimage" type="file"  class="file" multiple=true data-preview-file-type="any">
                      </div>
                    </div>
    <?php if(!$qm1==""){ ?>               
   <div class="file-preview"  style="width:83%;margin-left:17%;">
   <div class="file-preview-status text-center text-success"></div>
   <!--<div class="close fileinput-remove text-right">×</div>-->
   <div class="file-preview-thumbnails">
<div class="file-preview-frame"><img src="../../<?=$qm1;?>" class="file-preview-image"></div>Current Image</div>
   <div class="clearfix"></div></div>
   <?php } ?> 
                    <div class="form-group">
                      <label for="passwrod" class="col-sm-2">Meta Title :</label>
                      <div class="col-sm-10">
                        
                         <textarea class="form-control" placeholder="Meta Title" style="width: 100%; height: 65px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;" name="m_title" id="m_title" ><?=$m_title;?></textarea>
                        
                      </div>
                    </div>
                    
                    <div class="form-group">
                      <label for="passwrod" class="col-sm-2">Meta Description :</label>
                      <div class="col-sm-10">
                        
                         <textarea class="form-control" placeholder="Meta Description" style="width: 100%; height: 65px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;" name="m_desc" id="m_desc" ><?=$m_desc;?></textarea>
                        
                      </div>
                    </div>
                    
                    <div class="form-group">
                      <label for="passwrod" class="col-sm-2">Meta Keywords :</label>
                      <div class="col-sm-10">
                        
                         <textarea class="form-control" placeholder="Meta Keywords" style="width: 100%; height: 65px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;" name="m_keyword" id="m_keyword" ><?=$m_keyword;?></textarea>
                        
                      </div>
                    </div>
                    
                     <?php if($define_category_whatsapp_mobile_activation==1){ ?>
                    <div class="form-group">
                      <label for="passwrod" class="col-sm-2">WhatsApp Mobile :</label>
                      <div class="col-sm-10">
                        
                         <input type="text" class="form-control" name="whatsapp_mobile" id="whatsapp_mobile" placeholder="Enter WhatsApp Mobile" value="<?=$row['whatsapp_mobile'];?>" />
                        
                      </div>
                    </div>
                    <?php } ?>
                    
                    <div class="form-group">
                      <label class="col-sm-2">Status :</label>
                      <div class="col-sm-6">
                        <div class="col-sm-3 col-xs-6">
                          <label>
                          <input name="status" type="radio" value="1" <?php if($status==1){  ?>checked="checked"<?php } ?>/>
                          Active</label>
                        </div>
                        <div class="col-sm-6 col-xs-6">
                          <label>
                          <input name="status" type="radio" value="0"  <?php if($status==0){  ?>checked="checked"<?php } ?> />
                          Deactive</label>
                        </div>
                      </div>
                    </div>
                    <div class="col-sm-12" style="color:#FF3333">
                      <?php if(!$msg==""){ echo $msg ;} ?>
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
