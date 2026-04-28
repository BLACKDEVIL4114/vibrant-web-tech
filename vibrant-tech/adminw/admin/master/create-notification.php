<?php 
include("../../database.php");

if($_POST['h1']==1)
{
 
$title=mysqli_real_escape_string($conn,$_POST['title']);
$message=mysqli_real_escape_string($conn,$_POST['mesage']);
$datee=date('Y-m-d');
$user_type=implode(",",$_POST['user_type']);


$define_mobile_app_cat_and_subcat_img_compress_size=300;
$define_mobile_app_cat_and_subcat_img_compress_size1=300;

$alias=preg_replace('!\s+!', ' ',preg_replace("/[^A-Za-z0-9 \s+]/",' ',trim($title, " ")));
$alias=substr(strip_tags($alias), 0, 40);

$alias_iimmgg=preg_replace('!\s+!', '-',preg_replace("/[^A-Za-z0-9 \s+]/",' ',substr(strip_tags($alias), 0, 30)));

$final_path_temp = "../../../notification-img/";  

//image processing script   
$imagename = $_FILES['qimage']['name'];
$actual_image_name=$alias_iimmgg.'-'.time();
$valid_formats = array("jpg", "png", "gif", "bmp","jpeg","PNG","JPG","JPEG","GIF","BMP");

 
  include_once 'img-getextension.php';
  $imagename =$_FILES['qimage']['name'];
  $size = $_FILES['qimage']['size'];
          
  if(strlen($imagename))
  {
    $ext = strtolower(getExtension($imagename));
    if(in_array($ext,$valid_formats))
    {
            //1024 menas 5mb size upload   (7) - Max MB
      if($size<(1024*1024*(7)))
      {
        //$actual_image_name = $actual_image_name.substr(str_replace(" ", "_", $txt), 5).".".$ext;
        $uploadedfile = $_FILES['qimage']['tmp_name'];
        if(!function_exists('compressImage')) { include 'img-compressimage.php'; }  
        
        list($width,$height)=getimagesize($uploadedfile);   
                       
        $widthArray = array($define_mobile_app_cat_and_subcat_img_compress_size,$define_mobile_app_cat_and_subcat_img_compress_size1);
        foreach($widthArray as $newwidth)
        {
        if($i==0){ $actual_image_name_final=$actual_image_name; }else{ $actual_image_name_final=$actual_image_name.$i; }
      if($newwidth==$define_mobile_app_cat_and_subcat_img_compress_size1){ $final_path=$final_path_temp."thumb/";  }else{ $final_path=$final_path_temp.""; }
        $filename=compressImage($ext,$uploadedfile,$final_path,$actual_image_name_final,$newwidth,$newwidth,$size,$newwidth,$define_mobile_app_cat_and_subcat_img_compress_size1,$define_mobile_app_cat_and_subcat_img_compress_size1);
        $filename_only[]=str_replace("../../../", "", $filename);
        //$final_path_store=str_replace("../../../", "", $final_path);
        
        }                     
      }
      else
      $updated_img_error="file size must be less than 7 MB";          
    }
    else
    $updated_img_error="Only image type jpg/png/jpeg/gif is allowed"; 
  }
  else
  
  $filename_only;

  //echo print_r($filename_only);   
  if(empty($filename_only)){ $final_path_store="";  $filename_only_500=""; $filename_only_250="";   }else{ $filename_only_500=$filename_only[0]; $filename_only_250=$filename_only[1]; }


 

$qury1="INSERT INTO mobile_notification(title,mesage, datee,user_type,img) VALUES ('$title','$message','$datee','$user_type','$filename_only_250')";          
$sq1 = $conn->query($qury1);
$id=mysqli_insert_id($conn);

$img=$web_url.$filename_only_250;

if($sq1)
{ 
      $qry="SELECT id from registration where status=1 and device_type!=0  and device_token!='' and verified_status=1";
      $result_reg=$conn->query($qry);
      $rowcount=mysqli_num_rows($result_reg);
      $page_size=1000;
      $per_page   = $page * $page_size;
      $total_page = ceil($rowcount / $page_size);  

      for($i=0;$i<$total_page;$i++)
      { 
        $start_limit=$i.'000';
        $qry="SELECT device_token,device_type from registration where status=1 and device_type!=0 and device_token!='' and verified_status=1  limit $start_limit,$page_size";
        $result_reg=$conn->query($qry);
        while($row_reg= $result_reg->fetch_array())
        { 
          if($row_reg['device_type']==2)
          {
              $divice_token_iphone[] = $row_reg['device_token'];
           
          }
          else
          {
              $divice_token_android[] = $row_reg['device_token'];
          }


        }
            $flag='custom';

            if(!empty($divice_token_iphone))
            {
                push_notification_iphone($divice_token_iphone,$message,$img,$title,$id,$flag);
            }
            if(!empty($divice_token_android))
            {
                push_notification_android($divice_token_android,$message,$img,$title,$id,$flag);
            }
            
           
      }
 
                
                
        header("location:../notifacation"); 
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
                  <h3 class="box-title"><i class="fa fa-pencil-square-o"></i> CREATE NOTIFICATION</h3>
                </div>
                <!-- /.box-header -->
                <!-- form start -->
                <form class="form-horizontal" id="form1" name="form1" method="post" action="" onSubmit="return selIt();" enctype="multipart/form-data" >
                  <div class="box-body">

                    <div class="form-group">
                      <label for="usernamee" class="col-sm-2">Notification Title :</label>
                      <div class="col-sm-9">
                        <input type="text" class="form-control"  name="title" id="title" placeholder="Notification Title">
                      </div>
                    </div>

                    <div class="form-group">
                      <label for="usernamee" class="col-sm-2">Notification Message :</label>
                      <div class="col-sm-9">
                        <input type="text" class="form-control"  name="mesage" id="mesage" placeholder="Notification Message">
                        <input name="h1" type="hidden" id="h1" value="1" />
                      </div>
                    </div>
                    <div class="form-group">
                      <label for="email" class="col-sm-2">Image :</label>
                      <div class="col-sm-9">
                        <input name="qimage" id="qimage" type="file"  class="file" multiple=true data-preview-file-type="any">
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
