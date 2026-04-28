<?php //Login Page
error_reporting(0);
$host="localhost"; // Host name 
$username="root"; // Mysql username 
$password=" "; // Mysql password 
$db_name="vibrant"; // Database name 
 


$conn=mysqli_connect($host,$username,$password,$db_name);

$base_path=dirname($_SERVER['PHP_SELF']);

$relative_path="https://".$_SERVER['SERVER_NAME'].$base_path;

$companyinfo='Vibrant Technology';
$softtitle='Vibrant Technology';
$pcaddress='Vibrant Technology';

$define_product_img_compress_size=1024;                         //product img size compression (width and height auto le se je maximum hoy te ek j le )
$define_product_thumb_img_compress_size=400;                    //product thumb img size compression (width and height auto le se je maximum hoy te ek j le )



$qry_userget="SELECT id,typee,typee_id,username FROM user where username='$user'";    
$result_userget = $conn->query($qry_userget);
$row_userget = $result_userget->fetch_array();
$designation=$row_userget['typee'];
$typee_id=$row_userget['typee_id'];
$uname=$row_userget['username'];
$uid=$row_userget['id'];
$id=$row_userget['id'];

//check user permission for user right and path
$tbase_path=dirname($_SERVER['PHP_SELF']);   if($tbase_path!="/"){  $tbase_path=$tbase_path."/"; }
// Create the Function to get the string
function GetStringBetween ($string, $start, $finish) { $string = " ".$string;  $position = strpos($string, $start);  if ($position == 0) return "";  $position += strlen($start);  $length = strpos($string, $finish, $position) - $position;  return substr($string, $position, $length); }

//check user right rught by default otherwise redirect
if(GetStringBetween($tbase_path, "adminw/", "/")==$designation){  }else{  header('Location:/');  }


?>


