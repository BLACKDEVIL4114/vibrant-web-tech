<?php 
include("../../database.php");

//user info and get details
$qry="SELECT typee,name FROM user where username='$user'";   
$result = $conn->query($qry);
$row = $result->fetch_array();
$designation=$row['typee'];
$uname=$row['name'];


?>


<!DOCTYPE html>
<html>
<head>
<base href="<?=$relative_path;?>">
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

  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->
  
</head>
<body>
  	
     <div class="box">
    <div class="box-header well" data-original-title="data-original-title">
      <h2 style="font-size:17px;margin:0;"><i class="fa fa-pencil-square-o"></i> DELETE PHOTO GALLERY IMAGES</h2>
    </div>
    <div class="box-content">
    <form id="form1" name="form1" method="post" action="" onSubmit="return selIt();" enctype="multipart/form-data" >
  <table width="100%" border="1" cellpadding="0" cellspacing="0" bordercolor="#CCCCCC">
    <tr>
      <td><table width="280" border="0" align="center" cellpadding="0" cellspacing="0">
          <tr>
            <td width="280" height="41"><div align="center" class="text-blue">Are You sure , You want to Delete .? </div></td>
          </tr>
          <tr>
            <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
                <tr>
                  <td width="7%"><input name="h101" type="hidden" id="h101" value="1" />
                  </td>
                  <td width="93%"><div class="form-actions">
            <button type="submit" class="btn btn-primary pull-left" style="margin-left:50px;">Delete</button>
            <button type="reset" class="btn" style="margin-left:10px;">Cancel</button>
      </div></td>
                 
                </tr> 
            </table></td>
          </tr>
      </table></td>
    </tr>
  </table>
</form>
</div>
</div>
<?php 
$a=$_POST['h101'];
if($a==1)
{
	 
if($_GET['id']!="")
{
$id =$_GET['id'];


//select product id and get image path
$qry_f="SELECT img,timg FROM photo_gallery_details where id='$id'";    
$result_f = $conn->query($qry_f);
$row_f = $result_f->fetch_array();
$img1=$row_f['img'];  
$timg1=$row_f['timg'];  


//delete image from folder
unlink("../../../$img1"); 
unlink("../../../$timg1"); 

$qury1="Delete From photo_gallery_details where id='$id'";					
$sq1=$conn->query($qury1);

//delete product img
$qry_f="SELECT img,timg FROM gallery_image where photo_gallery_id='$id'";    
$result_f=$conn->query($qry_f);
while($row_f=$result_f->fetch_array()){
$img1=$row_f['img'];  
$timg1=$row_f['timg']; 

//delete image from folder
unlink("../../../$img1"); 
unlink("../../../$timg1"); }

$qury1="Delete From gallery_image where photo_gallery_id='$id'";					
$sq1=$conn->query($qury1);

$qury1="Delete From photo_gallery_details where id='$id'";					
$sq1=$conn->query($qury1);


if ($sq1==true )
{
echo("<script language=\"javascript\">");
echo("window.close()");
echo("</script>");
}
else
{
error_log(mysql_error());
echo("<script language=\"javascript\">");
echo("window.close()");
echo("</script>");
}
}
}
 ?>  
</body>
</html>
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
<script src="../dist/js/numeric_validation.js"></script>