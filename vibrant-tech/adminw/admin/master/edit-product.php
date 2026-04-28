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

for($k=0;$k<count($_POST['m_hotel']);$k++){
$m_hotel = implode(",",$_POST['m_hotel']); 
$tt_sub=$_POST['m_hotel'][$k];


$qry_b="SELECT name FROM m_hotel where id='$tt_sub'";
 

 
}

$category=mysqli_real_escape_string($conn,$_POST['category']);
$m_hotel=mysqli_real_escape_string($conn,$_POST['m_hotel']);

$name=mysqli_real_escape_string($conn,$_POST['name']);
$alias=preg_replace('!\s+!', ' ',preg_replace("/[^A-Za-z0-9 \s+]/",' ',trim($name, " ")));
$alias=substr(strip_tags($alias), 0, 40);

$alias_iimmgg=preg_replace('!\s+!', '-',preg_replace("/[^A-Za-z0-9 \s+]/",' ',substr(strip_tags($alias), 0, 30)));

$status=mysqli_real_escape_string($conn,$_POST['status']);
$id=mysqli_real_escape_string($conn,$_POST['id']);
$qm1=mysqli_real_escape_string($conn,$_POST['qm1']);
$qm2=mysqli_real_escape_string($conn,$_POST['qm2']);
$tqm2=mysqli_real_escape_string($conn,$_POST['tqm2']);

$m_title=mysqli_real_escape_string($conn,$_POST['m_title']);
$m_desc=mysqli_real_escape_string($conn,$_POST['m_desc']);
$m_keyword=mysqli_real_escape_string($conn,$_POST['m_keyword']);
$whatsapp_mobile=mysqli_real_escape_string($conn,$_POST['whatsapp_mobile']);

$mrp=mysqli_real_escape_string($conn,$_POST['mrp']);
$packaging=mysqli_real_escape_string($conn,$_POST['packaging']);
$salt=mysqli_real_escape_string($conn,$_POST['salt']);
$our_featured=mysqli_real_escape_string($conn,$_POST['our_featured']);
$new_arrival=mysqli_real_escape_string($conn,$_POST['new_arrival']);
$display_home=mysqli_real_escape_string($conn,$_POST['display_home']);
$type_id=mysqli_real_escape_string($conn,$_POST['type_id']);
$hotel_ids= implode(",",$_POST['hotel_ids']);

$instagram=mysqli_real_escape_string($conn,$_POST['instagram']);
$youtube=mysqli_real_escape_string($conn,$_POST['youtube']);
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
if($qimage==$idir."."){ $qimage=$qm1; }else{ unlink("../../../$qm1"); }

} }

if($qimage==""){ $qimage=$qm1; }



//img upload to dir
$final_path_temp = "../../../sub-destination-img/"; 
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
  $qry_img_update= " ,sub_image='$filename_only_500', temp_sub_image='$filename_only_250' ";  
  
  if(!empty($filename_only_500)  ){ unlink("../../../".$qm2); }
  if(!empty($filename_only_250) ){ unlink("../../../".$tqm2); }
  
  }
  if($primary_img_new_uploaded==false){  $chunks_array_img = array_chunk($filename_only,2);   $chunks_array_img_start=0;  }
  // echo print_r($chunks_array_img); 
     
  for($im=$chunks_array_img_start;$im<count($chunks_array_img);$im++){ $new_img_array_store=array();  
  foreach($chunks_array_img[$im] as $new_img_array){  $new_img_array_store[]="'".$new_img_array."'";  }  $insert_qry_array_img[]=implode(",",$new_img_array_store);  }

  }
    //echo print_r($insert_qry_array_img); 


$create_date = date("Y-m-d", strtotime($_POST['create_date']));


$qury1="Update product set name='$name',alias='$alias',details='$details',img='$qimage',status='$status',m_title='$m_title',m_desc='$m_desc',m_keyword='$m_keyword',category='$category',m_hotel='$m_hotel',whatsapp_mobile='$whatsapp_mobile',mrp='$mrp',packaging='$packaging',salt='$salt',our_featured='$our_featured',new_arrival='$new_arrival',party_islands='$party_islands',road_trips='$road_trips',romantic_honeymoon='$romantic_honeymoon',display_home='$display_home',type_id='$type_id',inclusion_details='$inclusion_details',exclusion_details='$exclusion_details',hotel_ids='$hotel_ids',note='$note',category_type='$category_type',vacation_begins='$vacation_begins',top_selling='$top_selling',hoteldesc='$hoteldesc',instagram='$instagram',youtube='$youtube',create_date='$create_date' $qry_img_update  where id='$id'";				
$sq1 = $conn->query($qury1);

if (!empty($insert_qry_array_img)) { 
foreach($insert_qry_array_img as $insert_qry_array_img_f) { $insert_qry_array_img_final[] = "(".$id.",".$insert_qry_array_img_f.")"; }
    

$qury2="insert into gallery_image(photo_gallery_id, img, timg) values ".implode(',',$insert_qry_array_img_final)."";   
$sq2 = $conn->query($qury2);
} 
$itinery_name=$_POST['itinery_name'];
$itinery_details=$_POST['itinery_details'];
$product_itinerary_ids=$_POST['product_itinerary_ids'];
for($i=0;$i<count($itinery_name); $i++)
{
        $name=str_replace("'s","-s",$itinery_name[$i]);
        $details=str_replace("'s","-s",$itinery_details[$i]);
      $update_id=$product_itinerary_ids[$i];
      
      if($update_id>0)
      {
          
            $qury3="UPDATE  product_itinerary SET name='$name',details='$details' WHERE id='$update_id'";
           $sq3 = $conn->query($qury3);
      }
      else
      {         
             if(strlen($name)>0 && $id>0){
       $qury3="INSERT INTO product_itinerary(product_id, name, details) VALUES ('$id','$name','$details')";
             $sq3 = $conn->query($qury3);
       }
      }
     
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
	 
	$qry="select * from product WHERE id=$id";
$result = $conn->query($qry);
$row = $result->fetch_array();
    $name=htmlspecialchars($row['name']);
   
	$qm1=$row['img'];
	$status=$row['status'];
	$m_title=$row['m_title'];
    $m_desc=$row['m_desc'];
    $m_keyword=$row['m_keyword'];
	$t_category=$row['category'];
	$m_hotel=$row_s['m_hotel'];
  $mrp=$row['mrp'];
   $packaging=$row['packaging'];
    $salt=$row['salt'];
	$instagram=$row['instagram'];
	$youtube=$row['youtube'];
    $our_featured=$row['our_featured'];
		$hoteldesc=$row['hoteldesc'];
    $new_arrival=$row['new_arrival'];
    $alias=$row['alias'];
    $qm2=$row['sub_image'];
    $tqm2=$row['temp_sub_image'];

    $display_home=$row['display_home'];
    $type_id=$row['type_id'];
    $hotel_ids=$row['hotel_ids'];
    $vacation_begins=$row['vacation_begins'];
    $top_selling=$row['top_selling'];
	$note=$row['note'];

$details=str_replace("-s","'s",$row['details']);
$hoteldesc=str_replace("-s","'s",$row['hoteldesc']);
$inclusion_details=str_replace("-s","'s",$row['inclusion_details']);
$exclusion_details=str_replace("-s","'s",$row['exclusion_details']);


$create_date = date("d-m-Y", strtotime($row['create_date']));

 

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
                  <h3 class="box-title"><i class="fa fa-pencil-square-o"></i>Edit Event</h3>
                     <div class="nav-tabs-custom">
                </div>
              <ul class="nav nav-tabs">
              <li class="active"><a href="#tab_1" data-toggle="tab" aria-expanded="true">Event Info</a></li>
              <li class=""><a href="#tab_2" data-toggle="tab" aria-expanded="false">Image Upload</a></li>
              <li class=""><a href="#tab_3" data-toggle="tab" aria-expanded="false">Web Promotion SEO</a></li>
               <!--<li class=""><a href="#tab_4" data-toggle="tab" aria-expanded="false">Itinerary Details</a></li>  -->
            </ul>
                </div>
                <h5 style="font-size:15px;color:#CC3300;"></h5>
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
<?php 
$sqlb="SELECT id,name FROM category where status=1";
$resultb=$conn->query($sqlb);
while($rowb = $resultb->fetch_array())
{
  ?>
  <option value="<?=$rowb['id'];?>" <?php $tcat=explode(",", $t_category);  for($tk=0;$tk<count($tcat);$tk++){
 if($rowb['id']==$tcat[$tk]){?> selected="selected" <?php } }?>> <?=$rowb['name'];?> </option>
  <?php } ?>
      </select>
                      </div>

                      <label for="usernamee" class="col-sm-2">Date :</label>
 <div class="col-sm-4">
<input type="text" class="form-control datepicker" name="create_date" id="create_date" value="<?=$create_date;?>" readonly />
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
  <option <?php if($type_id==$rowb['id']){  echo "selected"; } ?> value="<?=$rowb['id'];?>"> <?=$rowb['name'];?> </option>
  <?php } ?>
      </select>
                      </div>
                    </div><?php */?>
                       <?php /*?><div class="form-group">
                      <label for="usernamee" class="col-sm-2">Select Hotel * :</label>
                      <div class="col-sm-10">
                       <select class="form-control select2" name="hotel_ids[]"  multiple="multiple" data-placeholder="Select Hotel"  required>
       
                  <option value="">Select Hotel</option>
                    <?php 
                      $query2 = $conn->query("SELECT id,name FROM m_hotel where status=1");
                      while($row2 = $query2->fetch_array()){
                    ?>
                    <option value="<?=$row2[0]?>"<?php $tcat=explode(",", $hotel_ids);  for($tk=0;$tk<count($tcat);$tk++){
 if($row2[0]==$tcat[$tk]){?> selected="selected" <?php } }?>><?=$row2['name']?></option>

  <?php } ?>
      </select>
                      </div>
                    </div><?php */?> 
                    <div class="form-group">
                      <label for="usernamee" class="col-sm-2"> Name :</label>
                      <div class="col-sm-10">
                        <input type="text" class="form-control" name="name" id="name" placeholder="Enter  Name" required value="<?=$name;?>" />
                          <input name="h1" type="hidden" id="h1" value="1" />
                          <input name="id" type="hidden" id="id" value="<?=$id;?>" />
                          <input name="qm1" type="hidden" id="qm1" value="<?=$qm1;?>" />
                          <input name="qm2" type="hidden" id="qm2" value="<?=$qm2;?>" />
                          <input name="tqm2" type="hidden" id="tqm2" value="<?=$tqm2;?>" /> 
                       
                      </div>
                    </div>
                   
                    
                   <?php /*?> <div class="form-group">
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
<div class="file-preview-frame"><img src="../../<?=$qm1;?>" class="file-preview-image"></div>Current Banner Image</div>
   <div class="clearfix"></div></div>
   <?php } ?><?php */?>
    <div class="form-group">
                      <label for="passwrod" class="col-sm-2"> Details :</label>
                      <div class="col-sm-10">
                        
                         <textarea class="textarea"  placeholder="Place Details" style="width: 100%; height: 250px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;" name="details" id="editor5" ><?=$details;?></textarea>
                        
                      </div>
                    </div>
                    <!-- <div class="form-group">
                      <label for="passwrod" class="col-sm-2">Address <sup>*</sup>:</label>
                      <div class="col-sm-10">
                        <input type="text" class="form-control" value="<?=$inclusion_details;?>" name="inclusion_details" id="inclusion_details" placeholder="Enter Address" required />
                        
                        
                      </div>
                    </div>  
       
                    <div class="clearfix"></div>
                    <div class="form-group">
                      <label for="passwrod" class="col-sm-2"> Phone Number <sup>*</sup>:</label>
                      <div class="col-sm-10">
                        <input type="text" class="form-control" value="<?=$exclusion_details;?>" name="exclusion_details" id="exclusion_details" placeholder="Enter Phone Number" required />
                        </div>
                    </div>  
                    
                    <div class="form-group">
                      <label for="passwrod" class="col-sm-2"> Email <sup>*</sup>:</label>
                      <div class="col-sm-10">
                        <input type="text" class="form-control" value="<?=$mrp;?>" name="mrp" id="mrp" placeholder="Enter Email" required />
                        </div>
                    </div>  
                    
                    <div class="form-group">
                      <label for="passwrod" class="col-sm-2"> Discount <sup>*</sup>:</label>
                      <div class="col-sm-10">
                        <input type="text" class="form-control" value="<?=$packaging;?>" name="packaging" id="packaging" placeholder="Enter Discount" required />
                        </div>
                    </div>  
                    
                    <div class="form-group">
                      <label for="passwrod" class="col-sm-2"> Facebook <sup>*</sup>:</label>
                      <div class="col-sm-10">
                        <input type="text" class="form-control" value="<?=$salt;?>" name="salt" id="salt" placeholder="Enter Facebook" required />
                        </div>
                    </div>  
                    
                    <div class="form-group">
                      <label for="passwrod" class="col-sm-2"> Instagram <sup>*</sup>:</label>
                      <div class="col-sm-10">
                        <input type="text" class="form-control" value="<?=$instagram;?>" name="instagram" id="instagram" placeholder="Enter Instagram" required />
                        </div>
                    </div>  
                    
                    <div class="form-group">
                      <label for="passwrod" class="col-sm-2"> Youtube <sup>*</sup>:</label>
                      <div class="col-sm-10">
                        <input type="text" class="form-control" value="<?=$youtube;?>" name="youtube" id="youtube" placeholder="Enter Youtube" required />
                        </div>
                    </div>  
                       
                    <div class="clearfix"></div>
                    <div class="form-group">
                      <label for="passwrod" class="col-sm-2">Location Map :</label>
                      <div class="col-sm-10">
                        
                         <textarea  placeholder="Location Map" style="width: 100%; height: 250px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;" name="note" id="note"><?=$row['note'];?></textarea>
                        
                      </div>
                    </div> -->
                    <div class="clearfix"></div>
					  <?php /*?><div class="form-group">
                      <label for="passwrod" class="col-sm-2">Hotel Details :</label>
                      <div class="col-sm-10">
                        
                         <textarea  placeholder="Hotel Details" style="width: 100%; height: 250px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;" name="hoteldesc" id="editor1"><?=$row['hoteldesc'];?></textarea>
                        
                      </div>
                    </div><?php */?>
					  <div class="clearfix"></div>
                    <!-- <div class="form-group">
                      <label class="col-sm-2">Most Visited:</label>
                        <div class="col-sm-6">
                          <div class="col-sm-3 col-xs-6">
                            <label>
                            <input name="vacation_begins" type="radio" value="1"  <?php if($vacation_begins==1){  ?>checked="checked"<?php } ?> />
                            Yes</label>
                          </div>
                          <div class="col-sm-6 col-xs-6">
                            <label>
                            <input name="vacation_begins" type="radio" value="0"   <?php if($vacation_begins==0){  ?>checked="checked"<?php } ?> />
                            No</label>
                          </div>
                        </div>
                      </div> -->
                     <?php /*?><div class="form-group">
                    <label class="col-sm-2">Top Selling:</label>
                      <div class="col-sm-6">
                        <div class="col-sm-3 col-xs-6">
                          <label>
                          <input name="top_selling" type="radio" value="1"  <?php if($top_selling==1){  ?>checked="checked"<?php } ?> />
                          Yes</label>
                        </div>
                        <div class="col-sm-6 col-xs-6">
                          <label>
                          <input name="top_selling" type="radio" value="0"  <?php if($top_selling==0){  ?>checked="checked"<?php } ?> />
                          No</label>
                        </div>
                      </div>
                    </div><?php */?>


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
                </div> 
                  <div class="tab-pane" id="tab_2">
                <h5 style="font-size:15px;color:#CC3300;"><span style="color:red"><br> (Size: 800 px X 600 px)</span> </h5>
                  <div class="box-body">
                  <div class="input_img_fields_wrap">
                   <button class="add_field_button btn btn-primary btn-file" style="margin-bottom:20px;"><i class="fa fa-plus" aria-hidden="true"></i> Add More Images</button>
                  
                      
                    <div class="form-group">
                      <label for="email" class="col-sm-2"> Cover Image:</label>
                      <div class="col-sm-10">
                        <input name="img[]"  type="file"  class="file" multiple=true data-preview-file-type="any">
                      </div>
                    </div>
   <?php if(!$tqm2==""){ ?>               
   <div class="file-preview"  style="width:83%;margin-left:17%;">
   <div class="file-preview-status text-center text-success"></div>
   <!--<div class="close fileinput-remove text-right">×</div>-->
   <div class="file-preview-thumbnails">
<div class="file-preview-frame"><img src="../../<?=$tqm2;?>" class="file-preview-image"></div>Cover Image</div>
   <div class="clearfix"></div></div>
   <?php } ?>      
                    
   <?php 
    $qry_ss="select id,timg from gallery_image WHERE photo_gallery_id=$id";
    $result_ss = $conn->query($qry_ss);
    while($row_ss = $result_ss->fetch_array()){ ?>               
   <div class="file-preview"  style="width:83%;margin-left:17%;">
   <div class="file-preview-status text-center text-success"></div>
   <!--<div class="close fileinput-remove text-right">×</div>-->
   <div class="file-preview-thumbnails">
   <div class="file-preview-frame"><img src="../../<?=$row_ss['timg'];?>" class="file-preview-image"></div>
   <a button class="btn btn-danger btn-sm" onClick="window.open('master/delete-photo-gallery-img.php?id=<?=$row_ss['id'];?>',   'win1','width=950, height=800, menubar=no ,scrollbars=yes,top=50,left=100')"><i class="fa fa-times"></i></a>
   </div>
   <div class="clearfix"></div></div>
   <?php } ?>
                    
                  
                  </div>
                  </div>
                  <!-- /.box-body -->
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
                          <?php /*?><div class="tab-pane" id="tab_4">
                  <div class="box-body">
                  <div class="input_img_fields_wrap1">
                   <button class="add_field_button1 btn btn-primary btn-file" style="margin-bottom:20px;"><i class="fa fa-plus" aria-hidden="true"></i> Add More Days</button>
<?php 
$qry_itinerary="select * from product_itinerary WHERE product_id=$id";
$result_itinerary = $conn->query($qry_itinerary);
$rowcount=mysqli_num_rows($result_itinerary);
$i=0;
while($row_itinerary = $result_itinerary->fetch_array()){ $i++;

$name=str_replace("-s","'s",$row_itinerary['name']);
$details=str_replace("-s","'s",$row_itinerary['details']);

 ?>                  

                    
                    <div class="form-group">
                      <label for="usernamee" class="col-sm-2">Itinerary Name -<?=$i;?> <sup>*</sup>:</label>
                      <div class="col-sm-10">
                        <input type="text" class="form-control" name="itinery_name[]" id="name" placeholder="Enter Itinerary Name" value="<?=$name;?>" /> 
                        <input type="hidden" name="product_itinerary_ids[]"  value="<?=$row_itinerary['id']?>">      
                      </div>

                     </div>
                     <div class="form-group">
                      <label for="usernamee" class="col-sm-2">Itinerary Details -<?=$i;?><sup>*</sup>:</label>
                      <div class="col-sm-10">
                        <textarea class="form-control" placeholder="Itinerary Details" style="width: 100%; height: 65px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;" name="itinery_details[]"><?=$details;?></textarea>  
                      </div>
                     </div>
                     <a button class="btn btn-danger btn-sm" onClick="window.open('master/delete-itinerary.php?id=<?=$row_itinerary['id'];?>',   'win1','width=950, height=800, menubar=no ,scrollbars=yes,top=50,left=100')"><i class="fa fa-times"></i></button></a>
                     <hr>
<?php } ?>
                    </div>
                  
                  </div>

                  </div><?php */?>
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
  $(function () {
    // Replace the <textarea id="editor1"> with a CKEditor
    // instance, using default configuration.
    
   
    //bootstrap WYSIHTML5 - text editor
     
  })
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
