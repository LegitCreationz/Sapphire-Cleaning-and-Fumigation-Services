<?php $pageTitle="Our Work | Sapphire"; include "includes/header.php"; ?>
<section class="page-hero"><div class="container"><span class="eyebrow">Our projects</span><h1>A closer look at cleaner spaces.</h1><p>Explore our project gallery and the transformations we work towards.</p></div></section>
<section class="section"><div class="container"><div class="notice">Gallery note: the photos below are illustrative placeholders. Replace them with Sapphire's real project photos. For genuine before-and-after comparisons, upload matching photos of the same area.</div>
<div class="gallery-grid">
<?php
$photos=[
["https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1600&q=85","Living room refresh"],
["https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=85","Kitchen cleaning"],
["https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=1200&q=85","Office cleaning"],
["https://images.unsplash.com/photo-1620626011761-996317b8d101?auto=format&fit=crop&w=1200&q=85","Bathroom refresh"],
["https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1200&q=85","Interior cleaning"],
["https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?auto=format&fit=crop&w=1200&q=85","Property preparation"]
];
foreach($photos as $photo): ?><div class="gallery-item"><img src="<?= e($photo[0]) ?>" alt="<?= e($photo[1]) ?>"><div class="gallery-label"><?= e($photo[1]) ?></div></div><?php endforeach; ?>
</div><h2 class="spacer-top">Before & after projects</h2><p>Use the two image slots for real before-and-after photographs from completed jobs.</p>
<div class="cards"><article class="card"><div class="before-after"><div class="gallery-item"><img src="https://images.unsplash.com/photo-1556911220-e15b29be8c8f?auto=format&fit=crop&w=1200&q=85" alt="Illustrative before image"><span>Before</span></div><div class="gallery-item"><img src="https://images.unsplash.com/photo-1600585152915-d208bec867a1?auto=format&fit=crop&w=1200&q=85" alt="Illustrative after image"><span>After</span></div></div><div class="gallery-label">Example layout — replace with a genuine matching project</div></article></div>
</div></section>
<?php include "includes/footer.php"; ?>
