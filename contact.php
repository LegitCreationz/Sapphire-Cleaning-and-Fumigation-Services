<?php $pageTitle="Contact Us | Sapphire"; include "includes/header.php"; ?>
<section class="page-hero"><div class="container"><span class="eyebrow">Let's talk</span><h1>How can we help?</h1><p>Contact Sapphire Cleaning & Fumigation Services in Port Harcourt.</p></div></section>
<section class="section"><div class="container split"><div><span class="eyebrow">Contact details</span><h2>We'd be happy to hear from you.</h2><p>Tell us about your cleaning or fumigation needs. We'll be glad to discuss the next step.</p><ul class="check-list"><li><strong>Phone:</strong> +234 810 804 2822</li><li><strong>Location:</strong> Port Harcourt, Rivers State, Nigeria</li><li><strong>WhatsApp:</strong> Available for enquiries</li></ul><a class="button" href="https://wa.me/2348108042822?text=Hello%20Sapphire%2C%20I%20would%20like%20to%20make%20an%20enquiry." target="_blank" rel="noopener">Chat on WhatsApp</a></div>
<div class="form-wrap"><h3>Send an enquiry</h3><form action="https://wa.me/2348108042822" method="get" target="_blank" onsubmit="return prepareWhatsAppEnquiry(this)"><div class="field"><label>Your name</label><input name="name" required></div><div class="field"><label>What do you need?</label><select name="service"><option>Residential cleaning</option><option>Commercial cleaning</option><option>Deep cleaning</option><option>Fumigation / pest control</option><option>Other enquiry</option></select></div><div class="field"><label>Message</label><textarea name="message" required></textarea></div><button class="button" type="submit">Continue to WhatsApp</button></form></div></div></section>
<script>
function prepareWhatsAppEnquiry(form) {
    const data = new FormData(form);
    const message = `Hello Sapphire Cleaning & Fumigation Services.%0AName: ${encodeURIComponent(data.get("name"))}%0AService: ${encodeURIComponent(data.get("service"))}%0AMessage: ${encodeURIComponent(data.get("message"))}`;
    window.open("https://wa.me/2348108042822?text=" + message, "_blank");
    return false;
}
</script>
<?php include "includes/footer.php"; ?>
