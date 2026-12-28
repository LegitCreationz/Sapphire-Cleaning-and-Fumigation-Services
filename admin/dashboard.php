<?php
require_once "../config/database.php"; require_once "../includes/functions.php"; require_admin();
if($_SERVER["REQUEST_METHOD"]==="POST" && isset($_POST["booking_id"],$_POST["status"])){
    $allowed=["pending","confirmed","completed","cancelled"]; $status=$_POST["status"];
    if(in_array($status,$allowed,true)){ $stmt=$pdo->prepare("UPDATE bookings SET status=? WHERE id=?"); $stmt->execute([$status,(int)$_POST["booking_id"]]); }
    header("Location: dashboard.php"); exit;
}
$total=(int)$pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
$pending=(int)$pdo->query("SELECT COUNT(*) FROM bookings WHERE status='pending'")->fetchColumn();
$customers=(int)$pdo->query("SELECT COUNT(*) FROM customers WHERE is_admin=0")->fetchColumn();
$bookings=$pdo->query("SELECT b.*,c.name,c.email,c.phone FROM bookings b JOIN customers c ON b.customer_id=c.id ORDER BY b.created_at DESC")->fetchAll();
$pageTitle="Admin Dashboard | Sapphire"; $adminPage=true; include "../includes/header.php";
?>
<section class="section section-soft"><div class="container"><div class="dashboard"><aside class="dash-nav"><strong>SAPPHIRE ADMIN</strong><a href="dashboard.php">Dashboard & bookings</a><a href="../index.php">View website</a><a href="../logout.php">Log out</a></aside><div class="dash-content"><span class="eyebrow">Management</span><h2>Admin dashboard</h2><p>Review customer requests and update appointment statuses.</p><div class="stats"><div class="stat"><span>Total bookings</span><strong><?=$total?></strong></div><div class="stat"><span>Pending requests</span><strong><?=$pending?></strong></div><div class="stat"><span>Customers</span><strong><?=$customers?></strong></div></div><h3>Booking requests</h3><div class="table-wrap"><table><thead><tr><th>Customer</th><th>Service / property</th><th>Schedule</th><th>Address</th><th>Status</th><th>Update</th></tr></thead><tbody>
<?php foreach($bookings as $b):?><tr><td><?=e($b["name"])?><br><small><?=e($b["phone"])?></small><br><small><?=e($b["email"])?></small></td><td><?=e($b["service"])?><br><small><?=e($b["property_type"])?></small></td><td><?=e($b["preferred_date"])?><br><?=e(substr($b["preferred_time"],0,5))?></td><td><?=e($b["address"])?></td><td><span class="status"><?=e($b["status"])?></span></td><td><form class="inline-form" method="post"><input type="hidden" name="booking_id" value="<?=$b["id"]?>"><select name="status"><?php foreach(["pending","confirmed","completed","cancelled"] as $s):?><option value="<?=$s?>" <?=$b["status"]===$s?"selected":""?>><?=$s?></option><?php endforeach;?></select><button class="button button-small" type="submit">Save</button></form></td></tr><?php endforeach;?>
</tbody></table><?php if(!$bookings):?><div class="empty-state">No bookings have been received yet.</div><?php endif;?></div></div></div></div></section>
<?php include "../includes/footer.php"; ?>
