<?php

include("../../../database.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

	$myalies = $_POST['val'];

    $glo = $conn->query("SELECT * FROM `product` WHERE alias = '".$myalies."' ");

    if($glo->num_rows > 0){
    	echo json_encode(array('lg_valid'=>"false"));

    }else{
       echo json_encode(array('lg_valid'=>"true"));
    }
}



?>