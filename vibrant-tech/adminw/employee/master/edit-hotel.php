<?php 
include("../../database.php");

if($_POST['h1']==1)
{

  $id=mysqli_real_escape_string($conn,$_POST['id']);
  $name=mysqli_real_escape_string($conn,$_POST['name']);
  $city=mysqli_real_escape_string($conn,$_POST['city']);
  $star_id=mysqli_real_escape_string($conn,$_POST['star_id']);
  $status=mysqli_real_escape_string($conn,$_POST['status']);
  
  $address=mysqli_real_escape_string($conn,$_POST['address']);
  $hotel_facility=mysqli_real_escape_string($conn,$_POST['hotel_facility']);
  $room_tariff_plan=mysqli_real_escape_string($conn,$_POST['room_tariff_plan']);
  $hotel_deal_price=mysqli_real_escape_string($conn,$_POST['hotel_deal_price']);
  $terms_conditions=mysqli_real_escape_string($conn,$_POST['terms_conditions']);
  
  $m_title=mysqli_real_escape_string($conn,$_POST['m_title']);
$m_desc=mysqli_real_escape_string($conn,$_POST['m_desc']);
$m_keyword=mysqli_real_escape_string($conn,$_POST['m_keyword']);
$star_rating=mysqli_real_escape_string($conn,$_POST['star_rating']);
  $hotel_details=mysqli_real_escape_string($conn,$_POST['hotel_details']);
  $hotel_tariff_plan=mysqli_real_escape_string($conn,$_POST['hotel_tariff_plan']);
  
  $qm1=$_POST['qm1'];  
  $tqm1=$_POST['tqm1'];
  $alias=preg_replace('!\s+!', ' ',preg_replace("/[^A-Za-z0-9 \s+]/",' ',trim($_POST['name'], " ")));
$alias=substr(strip_tags($alias), 0, 100);

$alias_iimmgg=preg_replace('!\s+!', '-',preg_replace("/[^A-Za-z0-9 \s+]/",' ',substr(strip_tags($alias), 0, 30))); 

  $final_path_temp = "../../../hotel-img/"; 
 


   //image processing script   
$imagename = $_FILES['img']['name'];
$actual_image_name=$alias_iimmgg;
$valid_formats = array("jpg", "png", "gif", "bmp","jpeg","PNG","JPG","JPEG","GIF","BMP");
$primary_img_new_uploaded=false;


  for($i=0;$i<count($_FILES["img"]["name"]);$i++){ 
  include_once 'img-getextension.php';
  $imagename =$_FILES['img']['name'][$i];
  if($i==0 && strlen($imagename)){ $primary_img_new_uploaded=true;  }
  $size = $_FILES['img']['size'][$i];
          
  if(strlen($imagename))
  {
    $ext = strtolower(getExtension($imagename));
    if(in_array($ext,$valid_formats))
    {
            //1024 menas 5mb size upload   (7) - Max MB
      if($size<(1024*1024*(7)))
      {
        //$actual_image_name = $actual_image_name.substr(str_replace(" ", "_", $txt), 5).".".$ext;
        $uploadedfile = $_FILES['img']['tmp_name'][$i];
        if(!function_exists('compressImage')) { include 'img-compressimage.php'; }  
        
        list($width,$height)=getimagesize($uploadedfile);   
                       
        $widthArray = array($define_product_img_compress_size,$define_product_thumb_img_compress_size);
        foreach($widthArray as $newwidth)
        {
        if($i==0){ $actual_image_name_final=$actual_image_name; }else{ $actual_image_name_final=$actual_image_name.($i+$total_secondary_image_count); }
        if($newwidth==$define_product_thumb_img_compress_size){ $final_path=$final_path_temp."thumb/";  }else{ $final_path=$final_path_temp.""; }
        $filename=compressImage($ext,$uploadedfile,$final_path,$actual_image_name_final,$newwidth,$newwidth,$size,$newwidth,$define_product_img_compress_size,$define_product_thumb_img_compress_size);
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

  }   
  //echo print_r($filename_only);   
  if(empty($filename_only)){ $final_path_store="";  $filename_only_500=""; $filename_only_250="";  $qry_img_update=""; }else{ $filename_only_500=$filename_only[0]; $filename_only_250=$filename_only[1];    
  
  if($primary_img_new_uploaded==true){ $chunks_array_img = array_chunk($filename_only,2);    $chunks_array_img_start=1;
  $qry_img_update= " ,img1='$filename_only_500', timg1='$filename_only_250' ";  
  
  if(!empty($filename_only_500)  ){ unlink("../../../".$qm1); }
  if(!empty($filename_only_250) ){ unlink("../../../".$tqm1); }
  
  }
  if($primary_img_new_uploaded==false){  $chunks_array_img = array_chunk($filename_only,2);   $chunks_array_img_start=0;  }
  // echo print_r($chunks_array_img); 
     
  for($im=$chunks_array_img_start;$im<count($chunks_array_img);$im++){ $new_img_array_store=array();  
  foreach($chunks_array_img[$im] as $new_img_array){  $new_img_array_store[]="'".$new_img_array."'";  }  $insert_qry_array_img[]=implode(",",$new_img_array_store);  }
  }

  $qury1="UPDATE m_hotel SET name='$name',alias='$alias',city='$city',star_id='$star_id',status='$status',hotel_details='$hotel_details',hotel_tariff_plan='$hotel_tariff_plan',address='$address',hotel_facility='$hotel_facility',room_tariff_plan='$room_tariff_plan',hotel_deal_price='$hotel_deal_price',terms_conditions='$terms_conditions',address='$address',hotel_facility='$hotel_facility',room_tariff_plan='$room_tariff_plan',hotel_deal_price='$hotel_deal_price',terms_conditions='$terms_conditions',m_title='$m_title',m_desc='$m_desc',m_keyword='$m_keyword',star_rating='$star_rating' $qry_img_update WHERE id='$id'";
  $sq1 = $conn->query($qury1);

if (!empty($insert_qry_array_img)) { 
foreach($insert_qry_array_img as $insert_qry_array_img_f) { $insert_qry_array_img_final[] = "(".$id.",".$insert_qry_array_img_f.")"; }
    

$qury2="insert into hotel_img(
          hotel_id,img,timg) 
          values
          ".implode(',',$insert_qry_array_img_final)."";
          
$sq2 = $conn->query($qury2);
} 

  echo "<script>
             window.history.go(-2);
     </script>"; 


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
 <!-- daterange picker -->
  <link rel="stylesheet" href="../plugins/daterangepicker/daterangepicker.css">
  <!-- bootstrap datepicker -->
  <link rel="stylesheet" href="../plugins/datepicker/datepicker3.css">
  <!-- iCheck for checkboxes and radio inputs -->
  <link rel="stylesheet" href="../plugins/iCheck/all.css">
  <!-- Bootstrap Color Picker -->
  <link rel="stylesheet" href="../plugins/colorpicker/bootstrap-colorpicker.min.css">
  <!-- Bootstrap time Picker -->
  <link rel="stylesheet" href="../plugins/timepicker/bootstrap-timepicker.min.css">
  <!-- Select2 -->
  <link rel="stylesheet" href="../plugins/select2/select2.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="../dist/css/AdminLTE.min.css">
  <!-- AdminLTE Skins. Choose a skin from the css/skins
       folder instead of downloading all of them to reduce the load. -->
  <link rel="stylesheet" href="../dist/css/skins/_all-skins.min.css">
<!-- bootstrap wysihtml5 - text editor -->
  <link rel="stylesheet" href="../plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css">
<!-- jQuery 2.2.3 -->

<script src="../plugins/jQuery/jquery-2.2.3.min.js"></script>

<link href="../plugins/input-image-display/fileinput.css" media="all" rel="stylesheet" type="text/css" />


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
.select2-container--default .select2-search--inline .select2-search__field { width:100% !important;}
.select2-container--default.select2-container--open { width:100% !important;}
.select2-container { width:100% !important;}
sup{  color:#CC3300; font-size:14px; top: -4px; }
-->
</style>
</head>
<body class="hold-transition skin-blue sidebar-mini"><?php 
  if($_GET['id']!="")
{
   $id =$_GET['id'];
   
  $qry_s="select * from m_hotel WHERE id=$id";

  $result_s = $conn->query($qry_s);

  $row_s = $result_s->fetch_array();

  $name=htmlspecialchars($row_s['name']);
  $qm1=$row_s['img1'];  
  $tqm1=$row_s['timg1'];  
  $star_id=$row_s['star_id'];
    $m_title=$row_s['m_title'];
    $m_desc=$row_s['m_desc'];
    $m_keyword=$row_s['m_keyword'];
$star_rating=$row_s['star_rating'];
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
                  <h3 class="box-title"><i class="fa fa-pencil-square-o"></i> EDIT HOTEL </h3>
                  <div class="nav-tabs-custom">
                </div>
              <ul class="nav nav-tabs">
              <li class="active"><a href="#tab_1" data-toggle="tab" aria-expanded="true">Hotel Info</a></li>
              <li class=""><a href="#tab_2" data-toggle="tab" aria-expanded="false">Image Upload</a></li>
              <li class=""><a href="#tab_3" data-toggle="tab" aria-expanded="false">Web Promotion SEO</a></li>
            </ul>
                <!-- /.box-header -->
                <!-- form start -->
                <form class="form-horizontal" id="form1" name="form1" method="post" action="" onSubmit="return selIt();" enctype="multipart/form-data" >
                <div class="tab-content">
                <div class="tab-pane active" id="tab_1">
              
                  
                     <div class="box-body">
                  <div class="form-group">
                      <label for="usernamee" class="col-sm-2">Hotel Name <sup>*</sup>:</label>
                      <div class="col-sm-10">
                        <input type="text" class="form-control" name="name" id="name" placeholder="Enter Name" value="<?=$name?>" required />
                        <input name="h1"  type="hidden" id="h1" value="1" />
                        <input name="id"  type="hidden" id="id" value="<?=$id?>" /> <input name="qm1" type="hidden" id="qm1" value="<?=$qm1;?>" /><input name="tqm1" type="hidden" id="tqm1" value="<?=$tqm1;?>" />           
                      </div>
                     </div>
                  <div class="clearfix"></div>
                    <div class="form-group">
                      <label for="usernamee" class="col-sm-2">City Name<sup>*</sup>:</label>
                      <div class="col-sm-10">
                        <input type="text" class="form-control" name="city" id="city" placeholder="Enter City" required  value="<?=$row_s['city'];?>"/>         
                      </div>
                     </div>
                    <div class="clearfix"></div>
                    
                    <div class="form-group">
                      <label for="usernamee" class="col-sm-2">Address<sup>*</sup>:</label>
                      <div class="col-sm-10">
                        <input type="text" class="form-control" name="address" id="address" placeholder="Enter Address" required  value="<?=$row_s['address'];?>"/>         
                      </div>
                     </div>
                    <div class="clearfix"></div>
                    
                    <div class="form-group required">
								 <label for="address" class="col-sm-2">Rating Details</label>
                                 <div class="col-sm-10">
								<select name="star_rating" id="star_rating" class="state_target form-control" >
              <?php
			  $qrys_st="SELECT name FROM m_star_rating where status=1 ";    
              $results_st=$conn->query($qrys_st);
              while($rows_st = $results_st->fetch_array()){
			   ?>
                <option value="<?=$rows_st['name'];?>" <?php if($rows_st['name']==$rows['star_rating']){ ?> selected<?php } ?> ><?=$rows_st['name'];?></option>
              <?php } ?>   
              </select>	
                                </div>
							  </div>  
                     <div class="clearfix"></div>
                   <div class="form-group">
                      <label for="passwrod" class="col-sm-2">Hotel Details :</label>
                      <div class="col-sm-10">
                        
                         <textarea class="textarea form-control" placeholder="Hotel Details" style="width: 100%; height: 300px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;" name="hotel_details" id="hotel_details"><?=$row_s['hotel_details'];?></textarea>
                        
                      </div>
                    </div>
                    <div class="clearfix"></div>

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
                    <div class="clearfix"></div>  
                    
                    <div class="col-sm-12" style="color:#FF3333">
                      <?php if(!$msg==""){ echo $msg ;} ?>
                    </div>
                  </div>                
                
                </div>
                
                               <div class="tab-pane" id="tab_2">
                <h5 style="font-size:15px;color:#CC3300;"><?=$define_product_img_width_height_recommendation;?> </h5>
                  <div class="box-body">
                  <div class="input_img_fields_wrap">
                   <button class="add_field_button btn btn-primary btn-file" style="margin-bottom:20px;"><i class="fa fa-plus" aria-hidden="true"></i> Add More Images</button>
                  
                    
                    <div class="form-group">
                      <label for="email" class="col-sm-2">Hotel Cover Image:</label>
                      <div class="col-sm-10">
                        <input name="img[]"  type="file"  class="file" multiple=true data-preview-file-type="any">
                      </div>
                    </div>
   <?php if(!$tqm1==""){ ?>               
   <div class="file-preview"  style="width:83%;margin-left:17%;">
   <div class="file-preview-status text-center text-success"></div>
   <!--<div class="close fileinput-remove text-right">×</div>-->
   <div class="file-preview-thumbnails">
<div class="file-preview-frame"><img src="../../<?=$tqm1;?>" class="file-preview-image"></div>Hotel Cover Image</div>
   <div class="clearfix"></div></div>
   <?php } ?>
                    
                    
   <?php 
    $qry_ss="select id,timg from hotel_img WHERE hotel_id=$id";
    $result_ss = $conn->query($qry_ss);
    while($row_ss = $result_ss->fetch_array()){ ?>               
   <div class="file-preview"  style="width:83%;margin-left:17%;">
   <div class="file-preview-status text-center text-success"></div>
   <!--<div class="close fileinput-remove text-right">×</div>-->
   <div class="file-preview-thumbnails">
   <div class="file-preview-frame"><img src="../../<?=$row_ss['timg'];?>" class="file-preview-image"></div>
   <a button class="btn btn-danger btn-sm" onClick="window.open('master/delete-hotel-img.php?id=<?=$row_ss['id'];?>',   'win1','width=950, height=800, menubar=no ,scrollbars=yes,top=50,left=100')"><i class="fa fa-times"></i></button></a>
   </div>
   <div class="clearfix"></div></div>
   <?php } ?>
                    
                   
                  
                  </div>
                  </div>

                  <!-- /.box-body -->
                  
                  <!-- /.box-footer -->
               
                </div>
                <div class="tab-pane" id="tab_3">
               
                  <div class="box-body">
                 
                    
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
                    
                    
                  </div>
                
                </div>
                <div class="box-footer">
                    <button type="submit" class="btn btn-info product-save-button" <?php if($define_skucode_activation==1 && $define_skucode_activation_duplicate_allow==2){ ?>disabled<?php } ?>>Save changes</button>
                    <button type="reset" onClick="history.go(-1);" class="btn btn-default pull-right">Cancel</button>
                  </div>
        </div>
                
                </form>
              </div>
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
<script>
  //add remove script
  $(document).ready(function() {
    var max_fields      = 6; //maximum input boxes allowed
    var wrapper         = $(".input_img_fields_wrap"); //Fields wrapper
    var add_button      = $(".add_field_button"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).on("click", function(e) { //on add input button click
        e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increment
            $(wrapper).append('<div class="form-group" style="position:relative;"><a href="#" class="remove_field" style="top:6px; position:absolute; z-index:99; right:133px;width: 23px;height: 23px;text-align: center;border-radius: 50%; color:#fff;background:#3c8dbc;"><i class="fa fa-times" aria-hidden="true"></i> </a><label for="email" class="col-sm-2">Hotel Image:</label><div class="col-sm-10"><input type="file"  class="file" name="img[]"  multiple=true data-preview-file-type="any"></div></div>'); //add input box
      
      $(".file").fileinput();
            $(".file").fileinput({'showUpload':false, 'previewFileType':'any'});
        }
    });    
   
    $(wrapper).on("click",".remove_field", function(e){ //user click on remove text
        e.preventDefault(); $(this).parent('div').remove(); x--;
    })
});
</script>

<script src="../plugins/input-image-display/fileinput.min.js" type="text/javascript"></script>
<!-- jQuery UI 1.11.4 -->
<script src="../dist/js/jquery-ui.min.js"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
  $.widget.bridge('uibutton', $.ui.button);
</script>
<!-- Bootstrap 3.3.6 -->
<script src="../bootstrap/js/bootstrap.min.js"></script>
<!-- Select2 -->
<script src="../plugins/select2/select2.full.min.js"></script>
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

<!-- AdminLTE for demo purposes -->
<script src="../dist/js/demo.js"></script>
<script src="../dist/js/pages/dashboard.js"></script>
<!-- Page script -->
</body>
</html>
