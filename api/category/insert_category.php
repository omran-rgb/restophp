<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once "../../library/function.php";
include_once "../../library/database.php";
include_once "../../library/create_image.php";
if(
    isset($_POST["cat_name"])
&&isset($_POST["cat_name_en"])
&& is_auth())
{
$cat_name=$_POST["cat_name"];
    $cat_name_en=$_POST["cat_name_en"];
   
		$images = uploadImage("file" , "../../images/category/" , 200 , 600);
		$cat_image = $images["image"];
		$cat_thumb = $images["thumbnail"];
   
  
    $insertArray=array();
    array_push($insertArray, htmlspecialchars(strip_tags($cat_name))); 
    array_push($insertArray, htmlspecialchars(strip_tags($cat_name_en)));
    array_push($insertArray, htmlspecialchars(strip_tags($cat_thumb)));
    array_push($insertArray, htmlspecialchars(strip_tags($cat_image)));
   

    $sql = "insert into category
        (cat_name , cat_name_en , cat_thumb , cat_image)
            values ( ? , ? , ? , ? )";
    $result= dbExec($sql, $insertArray);
    echo "<pre>";
   print_r($insertArray);
   echo $sql;
    $resJson=array("rseult "=>"success","code"=>"200","message"=>"done" );
    echo json_encode($resJson,JSON_UNESCAPED_UNICODE);
}
else
{
    //bad_Request
    $resJson=array("rseult "=>"fail","code"=>"400","message"=>"Error" );
    echo json_encode($resJson,JSON_UNESCAPED_UNICODE);
}
?>