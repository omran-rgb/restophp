<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once "../../library/function.php";
 $key = "OmarAlnourGraduationProjectInFourthYearByPHPLanguageAsBackendAndFlutterAsFrontEnd";
if(
    isset($_GET["use_pwd"])
&&isset($_GET["use_mobile"])&& is_auth()
)
{
    $use_pwd=($_GET['use_pwd']);
    $use_mobile=htmlspecialchars(strip_tags($_GET["use_mobile"]));
    $selectArray=array();
    array_push($selectArray, $use_mobile);

    $sql = "select * from users where  use_mobile = ?";
    $result= dbExec($sql,$selectArray);

    $arrJson= array();
    
    while($row=$result->fetch(PDO::FETCH_ASSOC))
    {
        //extract($row);
        $arrJson= $row;

    }
   $encrypted_pwd_with_iv= $arrJson['use_pwd'];
    list($encrypted_pwd,$iv)=explode('::',base64_decode($encrypted_pwd_with_iv),2);
    $decrypted_pwd=openssl_decrypt($encrypted_pwd,'aes-256-cbc',$key,0,$iv);
  if($use_pwd==$decrypted_pwd)
  {
    $arrJson['use_pwd']=$decrypted_pwd;
    $resJson=array("rseult "=>"success","code"=>"200","message"=>$arrJson );
    echo json_encode($resJson,JSON_UNESCAPED_UNICODE);
  }
  else
  {
    $resJson=array("rseult "=>"fail","code"=>"400","message"=>"UNMATCHED" );
    echo json_encode($resJson,JSON_UNESCAPED_UNICODE);
  }
}
else
{
    //bad_Request
    $resJson=array("rseult "=>"fail","code"=>"400","message"=>"Error" );
    echo json_encode($resJson,JSON_UNESCAPED_UNICODE);
}
?>