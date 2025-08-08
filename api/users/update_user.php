<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

$key = "OmarAlnourGraduationProjectInFourthYearByPHPLanguageAsBackendAndFlutterAsFrontEnd";

include_once "../../library/function.php";
if( isset($_POST["use_id"] ) 
    &&isset($_POST["use_name"])
&&isset($_POST["use_pwd"])
&&isset($_POST["use_mobile"])&& is_auth())
{

    $use_name=$_POST["use_name"];
    $use_pwd=$_POST["use_pwd"];
    $use_mobile=$_POST["use_mobile"];
    $use_active=isset($_POST["use_active"])? $_POST["use_active"] : "0";
    $use_note=isset($_POST["use_note"])?$_POST["use_note"]:"";
    $use_id=intval($_POST["use_id"]);

    $iv=openssl_random_pseudo_bytes(openssl_cipher_iv_length('aes-256-cbc'));
    $encrypted_pwd=openssl_encrypt($use_pwd,'aes-256-cbc',$key,0,$iv);
    $encrypted_pwd_with_iv=base64_encode($encrypted_pwd.'::'.$iv);

    $updateArray=array();
    array_push($updateArray, htmlspecialchars(strip_tags($use_name)));
    array_push($updateArray, $encrypted_pwd_with_iv);
    array_push($updateArray, htmlspecialchars(strip_tags($use_mobile)));
    array_push($updateArray, htmlspecialchars(strip_tags($use_active)));
    array_push($updateArray, htmlspecialchars(strip_tags($use_note)));
    array_push($updateArray, htmlspecialchars(strip_tags($use_id)));

    $sql = "update users set use_name=?,use_pwd=?,use_mobile=?,use_active=?,use_note=?,use_lastdate=now()
           where use_id=?";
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