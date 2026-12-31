<?php
require_once "../auth.php";
requireAdmin();
postOnly();
require_Once "../Model/Tourist.php";
$id=(int)input($_POST,"id");
$name=input($_POST,"name");
$dest=input($_POST,"destination");
if(validName($name)&&in_array($dest,DESTINATIONS,true)){
    updateTourist($id,$name,$dest);
    $_SESSION["message"]="Tourist updated.";

}else{
    $_SESSION["message"]="Updated failed: invalid name or destination.";

}
go("dashboard.php");
