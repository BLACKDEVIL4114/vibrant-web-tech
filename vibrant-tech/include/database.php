<?php //Login Page
error_reporting(0);
$host="localhost"; // Host name 
$username="root"; // Mysql username 
$password=""; // Mysql password 
$db_name="vibrant"; // Database name 


$conn=mysqli_connect($host,$username,$password,$db_name);

$base_path=dirname($_SERVER['PHP_SELF']);

$relative_path="http://".$_SERVER['SERVER_NAME'].$base_path;


//base path define , if not foleder then not add / 
$base_path=dirname($_SERVER['PHP_SELF']);
if($base_path!="/"){  $base_path=$base_path."/"; }
$scheme_http_or_https_var = $_SERVER['REQUEST_SCHEME'] . '://';
$relative_path=$scheme_http_or_https_var.$_SERVER['SERVER_NAME'].$base_path;

?>