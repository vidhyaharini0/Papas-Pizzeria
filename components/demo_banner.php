<?php
// Shown only when the environment variable DEMO_MODE=1 (for the public demo site).
require_once __DIR__ . '/cfg.php';
if(cfg('DEMO_MODE') === '1'){
?>
<div class="demo-banner">
   <strong>Demo site.</strong> Test payments only, no real orders. Pay with the test card
   <strong>4242 4242 4242 4242</strong>, any future date and any 3 digits. Please use made-up details only.
</div>
<?php } ?>
