<?php 
include("../../database.php");
$company_id=$_SESSION['company_id'];

$usernamee=$_POST['usernamee'];
if(!$usernamee=="") {
$qry="SELECT username FROM user";    
$result = $conn->query($qry);
while($row = $result->fetch_array())
{
if($row['username']==$usernamee) { $chk=1;  }
}

if($_POST['h1']==1 && $chk!=1)
{

$typee_id=mysqli_real_escape_string($conn,$_POST['typee_id']);
$typee=$define_user_designation_type_array[$typee_id];
$username=mysqli_real_escape_string($conn,$_POST['usernamee']);
$password=mysqli_real_escape_string($conn,$_POST['passwrod']);
$name=mysqli_real_escape_string($conn,$_POST['name']);
$mobile=mysqli_real_escape_string($conn,$_POST['mobile']);
$address=mysqli_real_escape_string($conn,$_POST['address']);
$email=mysqli_real_escape_string($conn,$_POST['email']);
$status=mysqli_real_escape_string($conn,$_POST['status']);
$commission=mysqli_real_escape_string($conn,$_POST['commission']);

$birthdate=$_POST['birthdate'];
   $dmyformat=explode("/", $birthdate); $birthdate=$dmyformat[2]."-". $dmyformat[1]."-".$dmyformat[0];
$adate=$_POST['adate'];   $dmyformat=explode("/", $adate); $adate=$dmyformat[2]."-". $dmyformat[1]."-".$dmyformat[0];
$jdate=$_POST['jdate'];   $dmyformat=explode("/", $jdate); $jdate=$dmyformat[2]."-". $dmyformat[1]."-".$dmyformat[0];

$designation=$_POST['designation'];
$department=$_POST['department'];

$typee='employee';
$typee_id=2;
$qury1="insert into user(
					id,typee,typee_id,username,password,name,mobile,address,email,status
					
					) 
					values
					(
					NULL,'$typee','$typee_id','$username','$password','$name','$mobile','$address','$email','$status')";
$sq1 = $conn->query($qury1);
$last_idd=mysqli_insert_id($conn);
if(!$last_idd==""){ header("location:../employee-user.php"); }

} }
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
                  <h3 class="box-title"><i class="fa fa-pencil-square-o"></i> CREATE  EMPLOYEE USER</h3>
                </div>
                <!-- /.box-header -->
                <!-- form start -->
                <form class="form-horizontal" id="form1" name="form1" method="post" action="" onSubmit="return selIt();" enctype="multipart/form-data" >
                  <div class="box-body">
     
                    
                    <div class="form-group">
                      <label for="usernamee" class="col-sm-2">Username :</label>
                      <div class="col-sm-10">
                        <input type="text" class="form-control" name="usernamee" id="usernamee" placeholder="Enter Username" required />
                        <input name="h1" type="hidden" id="h1" value="1" />
                      </div>
                    </div>
                    <div class="form-group">
                      <label for="passwrod" class="col-sm-2">Password</label>
                      <div class="col-sm-10">
                        <input name="passwrod" type="text" class="form-control" placeholder="Enter Password" id="passwrod" required  />
                       
                      </div>
                    </div>
                    <div class="form-group">
                      <label for="name" class="col-sm-2">Name :</label>
                      <div class="col-sm-10">
                        <input name="name" id="name" type="text" class="form-control"  placeholder="Enter Name" required />
                      </div>
                    </div>
                    <div class="form-group">
                      <label for="mobile" class="col-sm-2">Mobile :</label>
                      <div class="col-sm-10">
                        <input name="mobile" type="text"  class="form-control" id="mobile" onKeyPress="return isNumberKey(event)"  placeholder="Enter Mobile" required/>
                      </div>
                    </div>
                    <div class="form-group">
                      <label for="address" class="col-sm-2">Address :</label>
                      <div class="col-sm-10">
                        <input name="address" type="text"  class="form-control" id="address"  placeholder="Enter address"  />
                      </div>
                    </div>
                    <div class="form-group">
                      <label for="email" class="col-sm-2">Email :</label>
                      <div class="col-sm-10">
                        <input name="email" type="text" class="form-control" id="email"  placeholder="Enter Email Id"/>
                      </div>
                    </div>
                    <!--  <div class="form-group">
                      <label for="email" class="col-sm-2">Commission :</label>
                      <div class="col-sm-10">
                        <input name="commission" type="number" class="form-control" id="commission"  placeholder="Enter Per Quantity Commission"/>
                      </div>
                    </div> -->
                    <div class="form-group">
                      <label class="col-sm-2">Status :</label>
                      <div class="col-sm-6">
                        <div class="col-sm-3 col-xs-6">
                          <label>
                          <input name="status" type="radio" value="1" checked="checked"/>
                          Active</label>
                        </div>
                        <div class="col-sm-6 col-xs-6">
                          <label>
                          <input name="status" type="radio" value="0"   />
                          Deactive</label>
                        </div>
                      </div>
                    </div>
                    <div class="col-sm-12" style="color:#FF3333">
                      <?php if($chk==1){ echo "User is Already registered, Please Renter username";} ?>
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
