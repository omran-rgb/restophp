<?php
include_once "database.php";

const token="addASDSfSdfgdfgsfgdf4578578dfsf84sd8f48zdfz8d8d4f84fgh";

function dbExec($sql , $param_array)
{
    $database=new database();
    $database->getConnection();
    $myCon=$database->conn;
    $stmt=$myCon->prepare($sql);
    $stmt->execute($param_array);
    return $stmt;
}
function is_auth()
{
    if(isset($_GET['token']) && $_GET['token']==token)
    {
        return true;
    }
    else
    return false;
}
?>