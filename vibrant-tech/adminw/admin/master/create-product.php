<?php


?><?php 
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
$whatsapp_mobile=mysqli_real_escape_string($conn,$_POST['whatsapp_mobile']);

$mrp=mysqli_real_escape_string($conn,$_POST['mrp']);
$packaging=mysqli_real_escape_string($conn,$_POST['packaging']);
$salt=mysqli_real_escape_string($conn,$_POST['salt']);
$instagram=mysqli_real_escape_string($conn,$_POST['instagram']);
$youtube=mysqli_real_escape_string($conn,$_POST['youtube']);
$our_featured=mysqli_real_escape_string($conn,$_POST['our_featured']);
$new_arrival=mysqli_real_escape_string($conn,$_POST['new_arrival']);
$category=mysqli_real_escape_string($conn,$_POST['category']);
$m_hotel=mysqli_real_escape_string($conn,$_POST['m_hotel']);

$type_id=mysqli_real_escape_string($conn,$_POST['type_id']);
$m_title=mysqli_real_escape_string($conn,$_POST['m_title']);
$m_desc=mysqli_real_escape_string($conn,$_POST['m_desc']);
$m_keyword=mysqli_real_escape_string($conn,$_POST['m_keyword']);
$hotel_ids= implode(",",$_POST['hotel_ids']);

$note=mysqli_real_escape_string($conn,$_POST['note']);



$details=mysqli_real_escape_string($conn,$_POST['details']);
$details=str_replace("'s","-s",$details);

$inclusion_details=mysqli_real_escape_string($conn,$_POST['inclusion_details']);
$inclusion_details=str_replace("'s","-s",$inclusion_details);

$exclusion_details=mysqli_real_escape_string($conn,$_POST['exclusion_details']);
$exclusion_details=str_replace("'s","-s",$exclusion_details);

$hoteldesc=mysqli_real_escape_string($conn,$_POST['hoteldesc']);
$hoteldesc=str_replace("'s","-s",$hoteldesc);


$qry_category_type="SELECT * from category where id='$category'";
$result_category_type=$conn->query($qry_category_type);
$row_category_type=$result_category_type->fetch_array();
$category_type=$row_category_type['type_id'];


$vacation_begins=mysqli_real_escape_string($conn,$_POST['vacation_begins']);
$top_selling=mysqli_real_escape_string($conn,$_POST['top_selling']);


//img upload to dir
$idir = "destination/"; 
$idirr = "../../../destination/";  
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
if($qimage==$idir."."){ $qimage=""; }

} }
  
 

//img upload to dir
$final_path_temp = "../../../sub-destination-img/"; 

   //image processing script   
$imagename = $_FILES['img']['name'];
$actual_image_name=$alias_iimmgg;
$valid_formats = array("jpg", "png", "gif", "bmp","jpeg","PNG","JPG","JPEG","GIF","BMP");


  for($i=0;$i<count($_FILES["img"]["name"]);$i++){ 
  include_once 'img-getextension.php';
  $imagename =$_FILES['img']['name'][$i];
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
        if($i==0){ $actual_image_name_final=$actual_image_name; }else{ $actual_image_name_final=$actual_image_name.$i; }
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
  if(empty($filename_only)){ $final_path_store="";  $filename_only_500=""; $filename_only_250="";   }else{ $filename_only_500=$filename_only[0]; $filename_only_250=$filename_only[1];    
  $chunks_array_img = array_chunk($filename_only,2);     
  for($im=1;$im<count($chunks_array_img);$im++){ $new_img_array_store=array();  
  foreach($chunks_array_img[$im] as $new_img_array){  $new_img_array_store[]="'".$new_img_array."'";  }  $insert_qry_array_img[]=implode(",",$new_img_array_store);  }
  }

    //echo print_r($insert_qry_array_img); 




$create_date = date("Y-m-d", strtotime($_POST['create_date']));



$qury1="insert into product(
					id,name,alias,details,img,status,m_title,m_desc,m_keyword,category,m_hotel,whatsapp_mobile,mrp,packaging,salt,our_featured,new_arrival,sub_image,temp_sub_image,party_islands,road_trips,romantic_honeymoon,display_home,type_id,inclusion_details,exclusion_details,hotel_ids,note,category_type,vacation_begins,top_selling,hoteldesc,instagram,youtube,create_date) 
					values
					
					(
					NULL,'$name','$alias','$details','$qimage','$status','$m_title','$m_desc','$m_keyword','$category','$m_hotel','$whatsapp_mobile','$mrp','$packaging','$salt','$our_featured','$new_arrival','$filename_only_500','$filename_only_250','$party_islands','$road_trips','$romantic_honeymoon','$display_home','$type_id','$inclusion_details','$exclusion_details','$hotel_ids','$note','$category_type','$vacation_begins','$top_selling','$hoteldesc','instagram','$youtube','$create_date')";
					
$sq1 = $conn->query($qury1);
$last_idd=mysqli_insert_id($conn);
        if(!$last_idd==""){ 

        //insert product img after then 
        if (!empty($insert_qry_array_img)) { 
        foreach($insert_qry_array_img as $insert_qry_array_img_f) { $insert_qry_array_img_final[] = "(".$last_idd.",".$insert_qry_array_img_f.")"; }
            

        $qury2="insert into gallery_image(photo_gallery_id, img, timg) values ".implode(',',$insert_qry_array_img_final)."";   
        $sq2 = $conn->query($qury2);
        } 

               header("location:../manage-product.php"); 
        } 
$itinery_name=$_POST['itinery_name'];
$itinery_details=$_POST['itinery_details'];
for($i=0;$i<count($itinery_name); $i++)
{
	  $name=str_replace("'s","-s",$itinery_name[$i]);
	  $details=str_replace("'s","-s",$details[$i]);
    if(strlen($name)>0 && $last_idd>0){
      $qury3="INSERT INTO product_itinerary(product_id, name, details) VALUES ('$last_idd','$name','$details')";
      $sq3 = $conn->query($qury3);
    }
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
                  <h3 class="box-title"><i class="fa fa-pencil-square-o"></i>Create Event</h3>
                  <div class="nav-tabs-custom">
                </div>
              <ul class="nav nav-tabs">
              <li class="active"><a href="#tab_1" data-toggle="tab" aria-expanded="true">Event Info</a></li>
              <li class=""><a href="#tab_2" data-toggle="tab" aria-expanded="false">Photo Gallery Upload</a></li>
               <li class=""><a href="#tab_3" data-toggle="tab" aria-expanded="false">Web Promotion SEO</a></li>
            <!--  <li class=""><a href="#tab_4" data-toggle="tab" aria-expanded="false">Itinerary details</a></li>-->
              
            </ul>
                <!-- /.box-header -->
                <!-- form start -->
                <form class="form-horizontal" id="form1" name="form1" method="post" action="" onSubmit="return selIt();" enctype="multipart/form-data" >
                <div class="tab-content">
                <div class="tab-pane active" id="tab_1">
                
                <div class="box-body">
                  <div class="form-group">
                      <label for="usernamee" class="col-sm-2">Select Category :</label>
                      <div class="col-sm-4">

                           <select name="category" class="form-control"  required>
                            <option value="">Select Category </option>
<?php 
$sqlb="SELECT id,name FROM category where status=1";
$resultb = $conn->query($sqlb);
while($rowb = $resultb->fetch_array())
{
  ?>
  <option value="<?=$rowb['id'];?>"> <?=$rowb['name'];?> </option>
  <?php } ?>
      </select>
                      </div>

<label for="usernamee" class="col-sm-2">Date :</label>
 <div class="col-sm-4">
<input type="text" class="form-control datepicker" name="create_date" id="create_date" value="<?=date("d-m-Y");?>" readonly />
</div>

                    </div>


                    
                      
                    <?php /*?><div class="form-group">
                      <label for="usernamee" class="col-sm-2">Select Type :</label>
                      <div class="col-sm-10">

                           <select name="type_id" class="form-control"  required>
                            <option value="">Select Type </option>
<?php 
$sqlb="SELECT id,name FROM package_type where status=1";
$resultb = $conn->query($sqlb);
while($rowb = $resultb->fetch_array())
{
  ?>
  <option value="<?=$rowb['id'];?>"> <?=$rowb['name'];?> </option>
  <?php } ?>
      </select>
                      </div>
                    </div><?php */?>
                      <?php /*?><div class="form-group">
                      <label for="usernamee" class="col-sm-2">Select Hotel :</label>
                      <div class="col-sm-10">

                           <select name="hotel_ids[]" class="form-control select2" multiple="multiple" data-placeholder="Select Hotel"  required>
                            <option value="">Select Hotel </option>
<?php 
$sqlb="SELECT id,name FROM m_hotel where status=1";
$resultb = $conn->query($sqlb);
while($rowb = $resultb->fetch_array())
{
  ?>
  <option value="<?=$rowb['id'];?>"> <?=$rowb['name'];?> </option>
  <?php } ?>
      </select>
                      </div>
                    </div><?php */?> 
                    <div class="form-group">
                      <label for="usernamee" class="col-sm-2"> Name :</label>
                      <div class="col-sm-10">
                        <input type="text" class="form-control" name="name" id="name" placeholder="Enter Name" required />
                        <input name="h1" type="hidden" id="h1" value="1" />
                      </div>
                    </div>
                      
                    <div class="form-group">
                      <label for="passwrod" class="col-sm-2"> Details :</label>
                      <div class="col-sm-10">
                        
                         <textarea class="textarea" placeholder="Place Details" style="width: 100%; height: 250px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;" name="details" id=""></textarea>
                        
                      </div>
                    </div>
                     <!--< div class="form-group">
                      <label for="passwrod" class="col-sm-2">Address <sup>*</sup>:</label>
                      <div class="col-sm-10">
                        <input type="text" class="form-control" name="inclusion_details" id="inclusion_details" placeholder="Enter Address"  />
                        
                        
                      </div>
                    </div>  
                    <div class="clearfix"></div> -->
                    
                    <!-- <div class="form-group">
                      <label for="passwrod" class="col-sm-2"> Phone Number <sup>*</sup>:</label>
                      <div class="col-sm-10">
                        <input type="text" class="form-control" name="exclusion_details" id="exclusion_details" placeholder="Enter Phone Number"  />
                        </div>
                    </div>  
                    
                    <div class="form-group">
                      <label for="passwrod" class="col-sm-2"> Email <sup>*</sup>:</label>
                      <div class="col-sm-10">
                        <input type="text" class="form-control" name="mrp" id="mrp" placeholder="Enter Email"  />
                        </div>
                    </div>  
                    
                    <div class="form-group">
                      <label for="passwrod" class="col-sm-2"> Discount <sup>*</sup>:</label>
                      <div class="col-sm-10">
                        <input type="text" class="form-control" name="packaging" id="packaging" placeholder="Enter Discount"  />
                        </div>
                    </div>  
                    
                    <div class="form-group">
                      <label for="passwrod" class="col-sm-2"> Facebook <sup>*</sup>:</label>
                      <div class="col-sm-10">
                        <input type="text" class="form-control" name="salt" id="salt" placeholder="Enter Facebook"  />
                        </div>
                    </div>  
                    
                    <div class="form-group">
                      <label for="passwrod" class="col-sm-2"> Instagram <sup>*</sup>:</label>
                      <div class="col-sm-10">
                        <input type="text" class="form-control" name="instagram" id="instagram" placeholder="Enter Instagram"  />
                        </div>
                    </div>  
                    
                    <div class="form-group">
                      <label for="passwrod" class="col-sm-2"> Youtube <sup>*</sup>:</label>
                      <div class="col-sm-10">
                        <input type="text" class="form-control" name="youtube" id="youtube" placeholder="Enter Youtube"  />
                        </div>
                    </div>  
                    <div class="clearfix"></div>
                     <div class="form-group">
                      <label for="passwrod" class="col-sm-2">Location Map :</label>
                      <div class="col-sm-10">
                        
                         <textarea  placeholder="Location" style="width: 100%; height: 250px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;" name="note" id="note"></textarea>
                        
                      </div>
                    </div> -->
                    <div class="clearfix"></div>
					<!--<div class="form-group">
                      <label for="passwrod" class="col-sm-2">Hotel Details :</label>
                      <div class="col-sm-10">
                        
                         <textarea  placeholder="Hotel Details" style="width: 100%; height: 250px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;" name="hoteldesc" id="editor1"></textarea>
                        
                      </div>
                    </div>-->
					<div class="clearfix"></div>
                     <!-- <div class="form-group">
                    <label class="col-sm-2">Most Visited:</label>
                      <div class="col-sm-6">
                        <div class="col-sm-3 col-xs-6">
                          <label>
                          <input name="vacation_begins" type="radio" value="1"  />
                          Yes</label>
                        </div>
                        <div class="col-sm-6 col-xs-6">
                          <label>
                          <input name="vacation_begins" type="radio" value="0"  checked="checked"/>
                          No</label>
                        </div>
                      </div>
                    </div> -->
                     <!--<div class="form-group">
                    <label class="col-sm-2">Top Selling:</label>
                      <div class="col-sm-6">
                        <div class="col-sm-3 col-xs-6">
                          <label>
                          <input name="top_selling" type="radio" value="1"  />
                          Yes</label>
                        </div>
                        <div class="col-sm-6 col-xs-6">
                          <label>
                          <input name="top_selling" type="radio" value="0"  checked="checked"/>
                          No</label>
                        </div>
                      </div>
                    </div>-->

                    <div class="form-group">
                      <label class="col-sm-2">Status :</label>
                      <div class="col-sm-6">
                        <div class="col-sm-3 col-xs-6">
                          <label>
                          <input name="status" type="radio" value="1" checked="checked" />
                          Active</label>
                        </div>
                        <div class="col-sm-6 col-xs-6">
                          <label>
                          <input name="status" type="radio" value="0"  />
                          Deactive</label>
                        </div>
                      </div>
                    </div>
                    <div class="col-sm-12" style="color:#FF3333">
                      <?php if(!$msg==""){ echo $msg ;} ?>
                    </div>
                  </div>
                  </div>
                
               <div class="tab-pane" id="tab_2">
               <h5 style="font-size:15px;color:#CC3300;"><span style="color:red"><br> (Size: 800 px X 600 px)</span> </h5>
                  <div class="box-body">
                  <div class="input_img_fields_wrap">
                   <button class="add_field_button btn btn-primary btn-file" style="margin-bottom:20px;"><i class="fa fa-plus" aria-hidden="true"></i> Add More Images</button>
                    
                    <div class="form-group">
                      <label for="email" class="col-sm-2">Photo Gallery Cover Image: </label>
                      <div class="col-sm-10">
                        <input name="img[]"  type="file"  class="file" multiple=true data-preview-file-type="any" required>
                      </div>
                    </div>
                    
                    <div class="form-group">
                      <label for="email" class="col-sm-2">Photo Gallery  Image:</label>
                      <div class="col-sm-10">
                        <input name="img[]"  type="file"  class="file" multiple=true data-preview-file-type="any">
                      </div>
                    </div>
                    
                    </div>
                  
                  </div>
                  
                </div>
                <div class="tab-pane" id="tab_3">
               
                  <div class="box-body">
                 
                    
                    <div class="form-group">
                      <label for="passwrod" class="col-sm-2">Meta Title :</label>
                      <div class="col-sm-10">
                        
                         <textarea class="form-control" placeholder="Meta Title" style="width: 100%; height: 65px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;" name="m_title" id="m_title" ></textarea>
                        
                      </div>
                    </div>
                    
                    <div class="form-group">
                      <label for="passwrod" class="col-sm-2">Meta Description :</label>
                      <div class="col-sm-10">
                        
                         <textarea class="form-control" placeholder="Meta Description" style="width: 100%; height: 65px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;" name="m_desc" id="m_desc" ></textarea>
                        
                      </div>
                    </div>
                    
                    <div class="form-group">
                      <label for="passwrod" class="col-sm-2">Meta Keywords :</label>
                      <div class="col-sm-10">
                        
                         <textarea class="form-control" placeholder="Meta Keywords" style="width: 100%; height: 65px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;" name="m_keyword" id="m_keyword" ></textarea>
                        
                      </div>
                    </div>
                   
                    
                    
                  </div>
                  <!-- /.box-body -->
                  
                  <!-- /.box-footer -->
                
                </div>
                <?php /*?><div class="tab-pane" id="tab_4">
                  <div class="box-body">
                  <div class="input_img_fields_wrap1">
                   <button class="add_field_button1 btn btn-primary btn-file" style="margin-bottom:20px;"><i class="fa fa-plus" aria-hidden="true"></i> Add More Itinerary</button>
                    
                    
                    <div class="form-group">
                      <label for="usernamee" class="col-sm-2">Itinerary Name - 1 <sup>*</sup>:</label>
                      <div class="col-sm-10">
                        <input type="text" class="form-control" name="itinery_name[]" id="name" placeholder="Enter Itinerary " />       
                      </div>
                     </div>
                       <div class="form-group">
                      <label for="usernamee" class="col-sm-2">Itinerary Details - 1<sup>*</sup>:</label>
                      <div class="col-sm-10">
                        <textarea class="form-control" placeholder="Itinerary Details" style="width: 100%; height: 65px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;" name="itinery_details[]"></textarea>  
                      </div>
                     </div>
                    
                    </div>
                  
                  </div>

                  </div><?php */?>
               
                <div class="box-footer">
                    <button type="submit" class="btn btn-info product-save-button"  >Save changes</button>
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
    var max_fields      = 100; //maximum input boxes allowed
    var wrapper         = $(".input_img_fields_wrap"); //Fields wrapper
    var add_button      = $(".add_field_button"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).on("click", function(e) { //on add input button click
        e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increment
            $(wrapper).append('<div class="form-group" style="position:relative;"><a href="#" class="remove_field" style="top:6px; position:absolute; z-index:99; right:133px;width: 23px;height: 23px;text-align: center;border-radius: 50%; color:#fff;background:#3c8dbc;"><i class="fa fa-times" aria-hidden="true"></i> </a><label for="email" class="col-sm-2">Photo Gallery Image:</label><div class="col-sm-10"><input type="file"  class="file" name="img[]"  multiple=true data-preview-file-type="any"></div></div>'); //add input box
      
      $(".file").fileinput();
            $(".file").fileinput({'showUpload':false, 'previewFileType':'any'});
        }
    });    
   
    $(wrapper).on("click",".remove_field", function(e){ //user click on remove text
        e.preventDefault(); $(this).parent('div').remove(); x--;
    })
});
</script>
 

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
	<script src="../plugins/ckeditor/ckeditor.js"></script>
<script src="../plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.min.js"></script>
<!-- Slimscroll -->
<script src="../plugins/slimScroll/jquery.slimscroll.min.js"></script>
<!-- FastClick -->
<script src="../plugins/fastclick/fastclick.js"></script>
<!-- AdminLTE App -->
<script src="../dist/js/app.min.js"></script>

<!-- AdminLTE for demo purposes -->
<script src="../dist/js/demo.js"></script>
<!-- Page script -->
<script>
  $(function () {
    //Initialize Select2 Elements
    $(".select2").select2();

     //bootstrap WYSIHTML5 - text editor
    $(".textarea").wysihtml5();

    //Date picker
    $('.datepicker').datepicker({
      autoclose: true,
    format: "dd-mm-yyyy" 
    });

   
  });
</script>

<script>
$(document).ready(function(){

  $(".deleteDocter").click(function(){
    var key = $(this).data("key");
    if (confirm('Are you sure you want to delete this?')) {
      $.ajax({
        url: 'master/',
        type: "POST",
        data: {key:key},
        success: function (response){
          if(response == "TRUE" && response != ""){
            location.reload();
          }else{
            alert("Please Try Again .!");
          }
        }
      });
    }
  });
});
</script>
</body>
</html>
