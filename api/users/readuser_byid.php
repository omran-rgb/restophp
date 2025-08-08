<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once "../../library/function.php";
 $key = "OmarAlnourGraduationProjectInFourthYearByPHPLanguageAsBackendAndFlutterAsFrontEnd";
if(
    isset($_GET["use_id"])
&&is_numeric($_GET["use_id"])&& is_auth()
)
{
    $use_id=htmlspecialchars(strip_tags($_GET["use_id"]));
    $selectArray=array();
    array_push($selectArray, $use_id);

    $sql = "select * from users where use_id = ?";
    $result= dbExec($sql,$selectArray);

    $arrJson= array();
    if($result->rowCount()>0)
    {
        while($row=$result->fetch(PDO::FETCH_ASSOC))
        {
            //extract($row);
            $arrJson= $row;

        }
    }
    $iv=openssl_random_pseudo_bytes(openssl_cipher_iv_length('aes-256-cbc'));
    $encrypted_pwd_with_iv= $arrJson['use_pwd'];
    list($encrypted_pwd,$iv)=explode('::',base64_decode($encrypted_pwd_with_iv),2);
    $decrypted_pwd=openssl_decrypt($encrypted_pwd,'aes-256-cbc',$key,0,$iv);
    $arrJson['use_pwd']=$decrypted_pwd;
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