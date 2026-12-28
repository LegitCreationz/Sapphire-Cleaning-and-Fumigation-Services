<?php $pageTitle="Our Services | Sapphire"; include "includes/header.php"; ?>
<section class="page-hero"><div class="container"><span class="eyebrow">What we offer</span><h1>Cleaning & fumigation services</h1><p>Flexible care for homes, offices and commercial properties in Port Harcourt.</p></div></section>
<section class="section"><div class="container"><div class="cards">
<?php
$services = [
["Residential Cleaning","Routine and detailed cleaning for homes, apartments and residential properties.","https://images.unsplash.com/photo-1581578731548-c64695cc6952?auto=format&fit=crop&w=1400&q=85"],
["Commercial & Office Cleaning","Cleaning support for offices, shops and other business environments.","https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=1200&q=85"],
["Deep Cleaning","A more detailed clean for kitchens, bathrooms and hard-to-reach areas.","https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=85"],
["Fumigation & Pest Control","Enquire about pest inspection and appropriate treatment options for your property.","https://images.unsplash.com/photo-1585421514284-efb74c2b69ba?auto=format&fit=crop&w=1200&q=85"],
["Move-in / Move-out Cleaning","Prepare a property for new occupants or leave it tidy after moving out.","https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1600&q=85"],
["Post-construction Cleaning","Cleaning support after renovation or construction work.","https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1200&q=85"]
];
foreach($services as $service): ?>
<article class="card"><img src="<?= e($service[2]) ?>" alt="<?= e($service[0]) ?>"><div class="card-body"><h3><?= e($service[0]) ?></h3><p><?= e($service[1]) ?></p><a class="card-link" href="book-service.php">Request this service →</a></div></article>
<?php endforeach; ?>
</div><p class="spacer-top text-center">Need a service not listed? <a class="card-link" href="https://wa.me/2348108042822" target="_blank" rel="noopener">Talk to us on WhatsApp →</a></p></div></section>
<?php include "includes/footer.php"; ?>
