<?php
require_once "../auth.php";
requireAdmin();
postOnly();
require_once "../Model/Tourist.php";
$id=(int)input($_POST,"id");
$tourist=getTourist($id);
if($tourist &&$tourist["role"]==="tourist"){
    deleteTourist($id);
    $_SESSION["message"]="Tourist deleted.";

}else{
    $_SESSION["message"]="Tourist not found.";

}
go("dashboard.php");
