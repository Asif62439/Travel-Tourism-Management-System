<?php
require_once "../auth.php"; 
postOnly();
require_once "../Model/Tourist.php";
$username=input($_POST,"username");
$password=input($_POST,"password");
$account=findByUsername($username);
if(!$account||!password_verify($password,$account["password_hash"])){
$_SESSION["LoginError"]="Wrong username or password.";
    $_SESSION["LoginUsername"]=$username;
    header("Location:../View/login.php");
    exit;
}
    
session_regenerate_id(true);
$_SESSION=[];
$_SESSION["id"]=$account["id"];
$_SESSION["role"]=$account["role"];
if(isset($_POST["RememberUsername"])){
  setcookie("RememberedUsername",$account["username"],time()+86400*7,dirname(dirname($_SERVER["SCRIPT_NAME"])) . "/","",false,true);
}else{
    setcookie("RememberedUsername","",time()-3600,dirname(dirname($_SERVER["SCRIPT_NAME"])) . "/","",false,true);
}
    header("Location:../index.php");
    exit;
