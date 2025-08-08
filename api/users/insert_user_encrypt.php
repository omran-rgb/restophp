<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once "../../library/function.php";
 $key = "OmarAlnourGraduationProjectInFourthYearByPHPLanguageAsBackendAndFlutterAsFrontEnd";
 try{

    $use_name="omar";
    $use_pwd="123456789";
    $use_mobile="0932658999";
    $use_active=isset($_POST["use_active"])? $_POST["use_active"] : "0";
    $use_note=isset($_POST["use_note"])?$_POST["use_note"]:"";

    $iv=openssl_random_pseudo_bytes(openssl_cipher_iv_length('aes-256-cbc'));
    $encrypted_pwd=openssl_encrypt($use_pwd,'aes-256-cbc',$key,0,$iv);
    $encrypted_pwd_with_iv=base64_encode($encrypted_pwd.'::'.$iv);

    $insertArray=array();
    array_push($insertArray, htmlspecialchars(strip_tags($use_name)));
    array_push($insertArray, $encrypted_pwd_with_iv);
    array_push($insertArray, htmlspecialchars(strip_tags($use_mobile)));
    array_push($insertArray, htmlspecialchars(strip_tags($use_active)));
    array_push($insertArray, htmlspecialchars(strip_tags($use_note)));

    $sql = "insert into users (use_name , use_pwd , use_mobile , use_active , use_note , use_datetime , use_lastdate ) 
            values (? , ? , ? , ? , ? , now() , now()) ";
    $result= dbExec($sql, $insertArray);
    
    $resJson=array("rseult "=>"success","code"=>"200","message"=>"done" );
    echo json_encode($resJson,JSON_UNESCAPED_UNICODE);
 }
 catch(PDOException $ex)
{
    //bad_Request
    $resJson=array("rseult "=>"fail","code"=>"400","message"=>"Error" );
    echo json_encode($resJson,JSON_UNESCAPED_UNICODE).$ex->getMessage();}

?>