<?php
//Compress Image 
function compressImage($ext,$uploadedfile,$path,$actual_image_name,$newwidth,$newheight,$size,$new_generate_img_width,$define_product_img_compress_size,$define_product_thumb_img_compress_size)
{   
    $ext=strtolower($ext);
	if($ext=="jpg" || $ext=="jpeg" )
	{
	$src = imagecreatefromjpeg($uploadedfile);
	}
	else if($ext=="png")
	{
	$src = imagecreatefrompng($uploadedfile);
	}
	else if($ext=="gif")
	{
	$src = imagecreatefromgif($uploadedfile);
	}
	else
	{
	$src = imagecreatefrombmp($uploadedfile);
	}
																	
	list($width,$height)=getimagesize($uploadedfile);
	
	
	
	
	//get quality of image widht*height*3/image size
	$user_upload_quality=round( (101-(($width*$height)*3)/$size) ); 
	//min compress (75-15=) 60% and max 75%
	$user_upload_quality_percentage= round( 75 -(($user_upload_quality*15)/101) );
	
	if($new_generate_img_width==$define_product_img_compress_size){  //min compress (90-15=) 75% and max 90%
	$user_upload_quality_percentage= round( 90 -(($user_upload_quality*15)/101) );  }
	
	if($width >= $height){
	$newheight=($height/$width)*$newwidth;  
	}else{
	$newwidth=($width/$height)*$newheight;  
	}
	
	$tmp=imagecreatetruecolor($newwidth,$newheight);
	

	if($ext=="jpg" || $ext=="jpeg" )
	{
	imagecopyresampled($tmp,$src,0,0,0,0,$newwidth,$newheight,$width,$height);
	
	}
	else if($ext=="png")
	{
	//imagealphablending($tmp, false);
    //imagesavealpha($tmp, true);
    //$trans_layer_overlay = imagecolorallocatealpha($tmp, 255, 255, 255);
    //imagefill($tmp, 0, 0, $trans_layer_overlay);
    //imagecopyresampled($tmp,$src,0,0,0,0,$newwidth,$newheight,$width,$height);
    //$filename = $path.$newwidth.'_'.$actual_image_name;
	//imagepng($tmp,$filename,9);

	
	$white = imagecolorallocate($tmp, 255, 255, 255);
    imagefill($tmp, 0, 0, $white);
	
	imagecopyresampled($tmp,$src,0,0,0,0,$newwidth,$newheight,$width,$height);
	
	}
	else
	{
	$white = imagecolorallocate($tmp, 255, 255, 255);
    imagefill($tmp, 0, 0, $white);
	
	imagecopyresampled($tmp,$src,0,0,0,0,$newwidth,$newheight,$width,$height);
	
	}
    
	if($new_generate_img_width==$define_product_img_compress_size){ $new_generate_img_width="-".time(); }
	if($new_generate_img_width==$define_product_thumb_img_compress_size){ $new_generate_img_width="-".time();  }

	
	$filename = $path.$actual_image_name.''.$new_generate_img_width.".".$ext;
	imagejpeg($tmp,$filename,$user_upload_quality_percentage);

	imagedestroy($tmp);
	return $filename;
}
?>