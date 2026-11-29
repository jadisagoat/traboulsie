<?php
// Google tag of the Tag Manager container, printed immediately after <head> on every page of the site.
// The ID comes from the back office (Home page > Google > Google tag ID); empty = the container below, "off" = no tag.
$_hp = isset($home_page) ? $home_page : $this->fct->get_home_page();
$_gtm = isset($_hp['gtm_id']) ? strtoupper(trim($_hp['gtm_id'])) : '';
if ($_gtm == '') $_gtm = 'GTM-KD269ZV2';
$_gtm = preg_match('/^GTM-[A-Z0-9]+$/', $_gtm) ? $_gtm : '';
if ($_gtm != '') { ?>
<script async src="https://www.googletagmanager.com/gtm.js?id=<?= $_gtm ?>"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
</script>
<?php }
