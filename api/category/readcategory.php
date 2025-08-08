<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once "../../library/function.php";
if(
    isset($_GET["start"])
&&is_numeric($_GET["start"])
&&isset($_GET["end"])
&&is_numeric($_GET["end"])&& is_auth())
{
    $start=$_GET["start"];
    $end=$_GET["end"];
    $textsearch=$_GET["textsearch"];
    $selectArray=array();
    array_push($selectArray, '%'.htmlspecialchars(strip_tags($textsearch)).'%');
    if (trim($textsearch)!= "")
    {

    $sql = "select * from category where cat_name like ? order by cat_id desc limit $start ,$end";
    $result= dbExec($sql,$selectArray);
    }
    else
    {
        
         $sql = "select * from category order by cat_id desc limit $start ,$end";
        $result= dbExec($sql,[]);
    }

    $arrJson= array();
    if($result->rowCount()>0)
    {
        while($row=$result->fetch(PDO::FETCH_ASSOC))
        {
            //extract($row);
            $arrJson[]= $row;

        }
    }
    $resJson=array("rseult "=>"success","code"=>"200","message"=>$arrJson );
    echo json_encode($resJson,JSON_UNESCAPED_UNICODE);
}
else
{
    //bad_Request
    $resJson=array("rseult "=>"fail","code"=>"400","message"=>"Error" );
    echo json_encode($resJson,JSON_UNESCAPED_UNICODE);
}
?>