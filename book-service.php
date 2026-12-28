<?php
require_once "config/database.php"; require_once "includes/functions.php";
require_customer(); $pageTitle="Book a Service | Sapphire"; $message="";
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $service=trim($_POST["service"]??""); $property=trim($_POST["property_type"]??""); $address=trim($_POST["address"]??""); $date=$_POST["preferred_date"]??""; $time=$_POST["preferred_time"]??""; $notes=trim($_POST["notes"]??"");
    if($service && $property && $address && $date && $time && $date>=date("Y-m-d")){
        $stmt=$pdo->prepare("INSERT INTO bookings (customer_id,service,property_type,address,preferred_date,preferred_time,notes) VALUES (?,?,?,?,?,?,?)");
        $stmt->execute([$_SESSION["customer_id"],$service,$property,$address,$date,$time,$notes]);
        $message="Your booking request has been received. The Sapphire team will contact you to confirm the appointment.";
    } else {$message="Please complete all required fields and choose a date that is not in the past.";}
}
include "includes/header.php";
?>
<section
 class="section section-soft">
    <div
     class="container">
     <div class="form-wrap">
        <span class="eyebrow">
            Appointment request
        </span>
        <h2>
            Book a cleaning or fumigation service
        </h2>
        <p>
            Complete the form. Your request will be sent to the Sapphire team for confirmation.
        </p>
        <?php if($message):?>
            <div class="notice">
                <?=e($message)?>
            </div>
            <?php endif;?>
<form method="post">
    <div class="form-grid">
        <div class="field">
            <label>
                Service
            </label>
            <select name="service" required>
                <option value="">
                    Choose a service
                </option>
                <option>
                    Residential cleaning
                </option>
                <option>
                    Commercial / office cleaning
                </option>
                <option>
                    Deep cleaning
                </option>
                <option>
                    Fumigation / pest control
                </option>
                <option>
                    Move-in / move-out cleaning
                </option>
                <option>
                    Post-construction cleaning
                </option>
            </select>
        </div>
        <div class="field">
            <label>
                Property type
            </label>
            <select name="property_type" required>
                <option value="">Choose property type</option><option>House</option><option>Apartment</option><option>Office</option><option>Shop / commercial property</option><option>Other</option></select></div></div><div class="field"><label>Property address in/around Port Harcourt</label><input name="address" required></div><div class="form-grid"><div class="field"><label>Preferred date</label><input type="date" name="preferred_date" min="<?=date("Y-m-d")?>" required></div><div class="field"><label>Preferred time</label><input type="time" name="preferred_time" required></div></div><div class="field"><label>Additional details</label><textarea name="notes" placeholder="Tell us about the property or work required."></textarea></div><button class="button" type="submit">Submit booking request</button></form></div></div></section>
<?php include "includes/footer.php"; ?>
