<?php
require_once "../config/database.php"; require_once "../includes/functions.php";
$pageTitle="Admin Login | Sapphire"; $adminPage=true; $message="";
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $email=trim($_POST["email"]??""); $password=$_POST["password"]??"";
    $stmt=$pdo->prepare("SELECT * FROM customers WHERE email=? AND is_admin=1 LIMIT 1"); $stmt->execute([$email]); $admin=$stmt->fetch();
    if($admin && password_verify($password,$admin["password_hash"])){
        session_regenerate_id(true); $_SESSION["customer_id"]=(int)$admin["id"]; $_SESSION["customer_name"]=$admin["name"]; $_SESSION["is_admin"]=true;
        header("Location: dashboard.php"); exit;
    } else {$message="Administrator login details are incorrect.";}
}
include "../includes/header.php";
?>
<section class="section section-soft"><div class="container"><div class="form-wrap"><span class="eyebrow">Restricted access</span><h2>Administrator login</h2><?php if($message):?><div class="notice error"><?=e($message)?></div><?php endif;?><form method="post"><div class="field"><label>Admin email</label><input type="email" name="email" required></div><div class="field"><label>Password</label><input type="password" name="password" required></div><button class="button" type="submit">Log in</button></form></div></div></section>
<?php include "../includes/footer.php"; ?>
