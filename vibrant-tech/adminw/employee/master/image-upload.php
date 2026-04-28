    <?php
    function watermark_image($target, $wtrmrk_file, $newcopy, $newcopy1,$ext_type){
    $watermark=imagecreatefrompng($wtrmrk_file);
    imagealphablending($watermark, false);
    imagesavealpha($watermark, true);
	
	if ($ext_type=="jpg")  {  $img=imagecreatefromjpeg($target); }
	if ($ext_type=="jpeg") {  $img=imagecreatefromjpeg($target); }
	if ($ext_type=="png")  {  $img=imagecreatefrompng($target);  }
	if ($ext_type=="gif")  {  $img=imagecreatefromgif($target);  }

		
	//image Thumb width- 200 resizecode
	list($width,$height)=getimagesize($target);
	$newwidth=240;
	$newheight=($height/$width)*$newwidth;

	$tmp=imagecreatetruecolor($newwidth,$newheight);
	if($ext_type=="png"){
    imagealphablending($tmp, false);
    imagesavealpha($tmp, true); }
	imagecopyresampled($tmp, $img, 0, 0, 0, 0,$newwidth, $newheight,  $width, $height);
	
	//image Thumb width- 500 resizecode
	list($width,$height)=getimagesize($target);
	$newwidth_o=562;
	$newheight_o=($height/$width)*$newwidth_o;

	$tmp_o=imagecreatetruecolor($newwidth_o,$newheight_o);
	if($ext_type=="png"){
    imagealphablending($tmp_o, false);
    imagesavealpha($tmp_o, true);  }
	imagecopyresampled($tmp_o, $img, 0, 0, 0, 0,$newwidth_o, $newheight_o,  $width, $height);
	
	
	//Image Thumb 200 Watermark
    $img_w = imagesx($tmp);
    $img_h = imagesy($tmp);
    $wtrmrk_w = imagesx($watermark);
    $wtrmrk_h = imagesy($watermark);
    $dst_x = ($img_w /1.01) - ($wtrmrk_w / 1.01); // For centering the watermark on any image
    $dst_y = ($img_h /1.01) - ($wtrmrk_h / 1.01); // For centering the watermark on any image
    imagecopy($tmp, $watermark, $dst_x, $dst_y, 0, 0, $wtrmrk_w, $wtrmrk_h);
	
	
	//Image 500 Watermark
    $img_w = imagesx($tmp_o);
    $img_h = imagesy($tmp_o);
    $wtrmrk_w = imagesx($watermark);
    $wtrmrk_h = imagesy($watermark);
    $dst_x = ($img_w /1.01) - ($wtrmrk_w / 1.01); // For centering the watermark on any image
    $dst_y = ($img_h /1.01) - ($wtrmrk_h / 1.01); // For centering the watermark on any image
    imagecopy($tmp_o, $watermark, $dst_x, $dst_y, 0, 0, $wtrmrk_w, $wtrmrk_h);
	
	
	if($ext_type=="png"){ imagepng($tmp,$newcopy1);  imagepng($tmp_o,$newcopy); }
	else{
    imagejpeg($tmp,$newcopy1,100);  imagejpeg($tmp_o,$newcopy,100);	}
    imagedestroy($img);
    imagedestroy($watermark);
    }
    ?>
