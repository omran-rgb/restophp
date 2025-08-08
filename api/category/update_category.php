<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");


include_once "../../library/function.php";
include_once "../../library/create_image.php";
if( isset($_POST["cat_id"] ) 
    &&isset($_POST["cat_name"])
&&isset($_POST["cat_name_en"])
&& is_auth())
{
    $images = uploadImage("file" , "../../images/category/" , 200 , 600);
		$cat_image = $images["image"];
		$cat_thumb = $images["thumbnail"];

    $cat_name=$_POST["cat_name"];
    $cat_name_en=$_POST["cat_name_en"];
    $cat_id=intval($_POST["cat_id"]);

    $updateArray=array();
    array_push($updateArray, htmlspecialchars(strip_tags($cat_name)));
    array_push($updateArray, htmlspecialchars(strip_tags($cat_name_en)));
    if ($cat_image!=""&&$cat_thumb){
    array_push($updateArray, htmlspecialchars(strip_tags($cat_thumb)));
    array_push($updateArray, htmlspecialchars(strip_tags($cat_image)));
}
    array_push($updateArray, htmlspecialchars(strip_tags($cat_id)));
    if ($cat_image!=""){
    $sql = "update category set cat_name=?,cat_name_en=?,
    cat_thumb = ? , cat_image = ? ,
    cat_regdate=now()
           where cat_id=?";
        }
           else {
            $sql = "update category set cat_name=?,cat_name_en=?,
    cat_regdate=now()
           where cat_id=?";
           }
    $result= dbExec($sql, $updateArray);
    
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