<?php
require_once "config/database.php"; require_once "includes/functions.php";
$pageTitle="Login | Sapphire"; $message="";
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $email=trim($_POST["email"]??""); $password=$_POST["password"]??"";
    $stmt=$pdo->prepare("SELECT * FROM customers WHERE email=? LIMIT 1"); $stmt->execute([$email]); $customer=$stmt->fetch();
    if($customer && password_verify($password,$customer["password_hash"])){
        session_regenerate_id(true); $_SESSION["customer_id"]=(int)$customer["id"]; $_SESSION["customer_name"]=$customer["name"]; $_SESSION["is_admin"]=(bool)$customer["is_admin"];
        header("Location: ".($_SESSION["is_admin"]?"admin/dashboard.php":"customer/dashboard.php")); exit;
    } else {$message="Email or password was not recognised.";}
}
include "includes/header.php";
?>
<section class="section section-soft"><div class="container"><div class="form-wrap"><span class="eyebrow">Welcome back</span><h2>Log in to your account</h2><?php if($message):?><div class="notice error"><?=e($message)?></div><?php endif;?>
<form method="post"><div class="field"><label>Email address</label><input type="email" name="email" required></div><div class="field"><label>Password</label><input type="password" name="password" required></div><button class="button" type="submit">Log in</button></form><p class="spacer-top">New to Sapphire? <a class="card-link" href="register.php">Create an account</a></p><p><a class="card-link" href="admin/login.php">Administrator login</a></p></div></div></section>
<?php include "includes/footer.php"; ?>
