<?php
// Google Analytics 4: the measurement ID (G-XXXXXXXXXX) is set in the back office, Home page > Google
$_hp = isset($home_page) ? $home_page : $this->fct->get_home_page();
$_ga = isset($_hp['ga4_id']) ? preg_replace('/[^A-Z0-9-]/', '', strtoupper(trim($_hp['ga4_id']))) : '';
// one Google tag per page: when the Tag Manager tag (views/_google_tag.php) is on, Analytics is set up inside it
$_gtm_on = !isset($_hp['gtm_id']) || strtolower(trim($_hp['gtm_id'])) != 'off';
if ($_ga != '' && !$_gtm_on) { ?>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?= $_ga ?>"></script>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','<?= $_ga ?>');</script>
<?php }
