<?php
session_start(["cookie_httponly" => true, "cookie_samesite" => "Lax"]);
const DESTINATIONS = ["Bandarban","Sajek","Kuakata","Sylhet","Khulna","Nafakhum Waterfall","Thanchi","Sundarban","Mahasthangar","Mainamati"];
const TYPES = ["Adventure","Family","Honeymoon","Solo","Luxury"];
const GENDERS = ["Male","Female","Other"];
const HOTEL_TYPES = ["Budget","Standard","Premium"];
const TRANSPORT_TYPES = ["Bus","Train","Flight"];
const RELATIONS = ["Parents","Brother/Sister","Spouse"];
function e($v) {
     return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); 
     }
function input($src, $key) {
     $v = $src[$key] ?? "";
      return is_string($v) ? trim($v) : ""; 
      }
function csrf() { 
    return $_SESSION["csrf"] ??= bin2hex(random_bytes(32)); 
    }
function postOnly() {
    if ($_SERVER["REQUEST_METHOD"] !== "POST" || !hash_equals(csrf(), input($_POST, "csrf"))) {
        http_response_code(403); exit("Invalid request.");
    }
}
function go($page) { 
    header("Location: ../View/$page");
     exit; 
     }
function requireLogin() { 
    if (!isset($_SESSION["id"]))
         go("login.php"); }
function isAdmin() {
     return ($_SESSION["role"] ?? "") === "admin";
      }
function requireAdmin() {
     requireLogin();
      if (!isAdmin()) {
         http_response_code(403); 
         exit("Access denied.");
          }
           }
function validName($v) {
     return preg_match("/^[\\p{L}\\p{M} .'-]{2,100}$/u", $v) === 1;
      }
