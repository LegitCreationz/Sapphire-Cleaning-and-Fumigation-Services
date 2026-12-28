</main>
<?php $footerScriptPath = str_replace("\\", "/", $_SERVER["SCRIPT_NAME"] ?? ""); $footerBase = (strpos($footerScriptPath, "/customer/") !== false || strpos($footerScriptPath, "/admin/") !== false) ? "../" : ""; ?>
<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <a class="brand brand-light" href="<?= $footerBase ?>index.php">
                 <img src="<?= $basePath ?>assets/images/sapphire-logo-icon.svg"
                 alt="Sapphire Cleaning and Fumigation Services"
                 height="85">
            </a>
            <p>Thoughtful cleaning. Trusted protection. Better spaces.</p>
        </div>
        <div><h4>Explore</h4><a href="<?= $footerBase ?>services.php">Our services</a><a href="<?= $footerBase ?>gallery.php">Our work</a><a href="<?= $footerBase ?>about.php">About us</a></div>
        <div><h4>Get in touch</h4><a href="tel:+2348108042822">+234 810 804 2822</a><a href="https://wa.me/2348108042822" target="_blank" rel="noopener">WhatsApp us</a><span>Port Harcourt, Rivers State</span></div>
    </div>
    <div class="container footer-bottom">© <?= date("Y") ?> Sapphire Cleaning & Fumigation Services. All rights reserved.</div>
</footer>
<a class="whatsapp-float" href="https://wa.me/2348108042822?text=Hello%20Sapphire%20Cleaning%20and%20Fumigation%20Services%2C%20I%20would%20like%20to%20make%20an%20enquiry." target="_blank" rel="noopener" aria-label="Chat with us on WhatsApp">☏ <span>WhatsApp</span></a>
</body>
</html>
