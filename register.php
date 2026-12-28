<?php
require_once "config/database.php"; require_once "includes/functions.php";
$pageTitle="Create Account | Sapphire"; $message="";
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $name=trim($_POST["name"]??""); $email=trim($_POST["email"]??""); $phone=trim($_POST["phone"]??""); $password=$_POST["password"]??"";
    if($name==="" || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($password)<8){
        $message="Enter your name, a valid email and a password of at least 8 characters.";
    } else {
        try{
            $stmt=$pdo->prepare("INSERT INTO customers (name,email,phone,password_hash) VALUES (?,?,?,?)");
            $stmt->execute([$name,$email,$phone,password_hash($password,PASSWORD_DEFAULT)]);
            $_SESSION["customer_id"]=(int)$pdo->lastInsertId(); $_SESSION["customer_name"]=$name;
            header("Location: customer/dashboard.php"); exit;
        }catch(PDOException $ex){$message="That email may already be registered. Please log in or use another email.";}
    }
}
include "includes/header.php";
?>
<section class="section section-soft"><div class="container"><div class="form-wrap"><span class="eyebrow">Customer account</span><h2>Create your account</h2><p>Register to request services and track your bookings.</p><?php if($message):?><div class="notice error"><?=e($message)?></div><?php endif;?>
<form method="post"><div class="field"><label>Full name</label><input name="name" required></div><div class="form-grid"><div class="field"><label>Email address</label><input type="email" name="email" required></div><div class="field"><label>Phone number</label><input name="phone" required></div></div><div class="field"><label>Password (at least 8 characters)</label><input type="password" name="password" minlength="8" required></div><button class="button" type="submit">Create account</button></form><p class="spacer-top">Already registered? <a class="card-link" href="login.php">Log in</a></p></div></div></section>
<?php include "includes/footer.php"; ?>
