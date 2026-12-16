<?php
/*
| yoursite/planner and yoursite/ar/planner: "Plan your project". The visitor picks a type of project and a size and gets a
| starting list of real products of the catalogue, changes it, then sends it by WhatsApp or with the contact form, or prints it.
| Included by home.php inside <main>. The groups come from the control panel (Pages & texts > Project planner) and are prepared
| in controllers/home.php (planner); the behaviour is in js_site/planner.js. Without JavaScript every list is simply shown.
*/
$L = $is_ar ? 'ar' : 'en';
$pl_sizes = array('s' => array('Small', 'Under 50 m²'), 'm' => array('Medium', '50 to 150 m²'), 'l' => array('Large', 'Over 150 m²'));
$pl_states = array('New project', 'Renovation', 'Extension');
// what the script writes in the message, the summary and the printed sheet
$pl_words = array(
	'company' => $company,
	'logo' => $base.'images/logo.png',
	'contact' => trim($call_num.'  ·  '.$contact['email'], ' ·'),
	'whatsapp' => $contact['whatsapp'],
	'url' => $page_url,
	'hello' => o5_t('Hello, I prepared this list on your website and I would like a quote:'),
	'subject' => o5_t('Quote request'),
	'type' => o5_t('Type of project'),
	'size' => o5_t('Size'),
	'state' => o5_t('Situation'),
	'place' => o5_t('Location'),
	'equipment' => o5_t('Equipment'),
	'quantity' => o5_t('Quantity'),
	'link' => o5_t('The list on the website'),
	'sheet' => o5_t('Equipment list'),
	'note' => o5_t('This list is a starting point. Our team sets the final sizes and quantities after seeing your space or your plan.'),
	'remove' => o5_t('Remove'),
);
$pl_models = function($n) use ($is_ar){
	if($n < 2) return '';
	if(!$is_ar) return $n.' models';
	return $n == 2 ? 'موديلان' : $n.($n <= 10 ? ' موديلات' : ' موديلاً');
};
?>
<section id="top" class="g-hero is-dark pl-hero">
	<div class="glow glow-a" aria-hidden="true"></div>
	<div class="container">
		<nav class="crumbs" aria-label="<?=o5_te('You are here')?>" data-reveal="up">
			<a href="<?=o5_e($home_url)?>"><?=o5_te('Home')?></a><span aria-hidden="true">/</span><b><?=o5_e($planner_page['name'])?></b>
		</nav>
		<h1 class="g-title" data-reveal="up" style="--d:100ms"><?=o5_e($planner_page['h1'])?></h1>
		<p class="lead" data-reveal="up" style="--d:180ms"><?=o5_e($planner_page['lead'])?></p>
	</div>
</section>

<section class="pl" id="planner" data-labels="<?=o5_e(json_encode($pl_words))?>">
	<div class="container pl-grid">
		<div class="pl-main">

			<div class="pl-step">
				<h2 class="pl-h"><b>1</b><?=o5_te('What are you opening?')?></h2>
				<div class="pl-types" role="group" aria-label="<?=o5_te('Type of project')?>">
					<?php foreach($planner as $slug => $groups){ ?>
					<button type="button" class="pl-type" data-type="<?=o5_e($slug)?>" data-name="<?=o5_e($sectors[$slug][$L]['name'])?>" aria-pressed="false">
						<svg class="ic"><use href="#i-<?=o5_e($sectors[$slug]['icon'])?>"/></svg><span><?=o5_e($sectors[$slug][$L]['name'])?></span>
					</button>
					<?php } ?>
				</div>
			</div>

			<div class="pl-step">
				<h2 class="pl-h"><b>2</b><?=o5_te('How big is it?')?></h2>
				<div class="pl-sizes" role="group" aria-label="<?=o5_te('Size')?>">
					<?php foreach($pl_sizes as $key => $size){ ?>
					<button type="button" class="pl-size is-<?=$key?>" data-size="<?=$key?>" data-name="<?=o5_e(o5_t($size[0]).' ('.o5_t($size[1]).')')?>" aria-pressed="false">
						<i aria-hidden="true"></i><span><strong><?=o5_te($size[0])?></strong><small><?=o5_te($size[1])?></small></span>
					</button>
					<?php } ?>
				</div>
				<div class="pl-more">
					<div class="pl-states" role="group" aria-label="<?=o5_te('Situation')?>">
						<?php foreach($pl_states as $state){ ?><button type="button" class="chip" data-state="<?=o5_te($state)?>" aria-pressed="false"><?=o5_te($state)?></button><?php } ?>
					</div>
					<input type="text" id="plPlace" maxlength="80" placeholder="<?=o5_te('Town or area (optional)')?>" aria-label="<?=o5_te('Location')?>" autocomplete="address-level2">
				</div>
			</div>

			<div class="pl-step">
				<h2 class="pl-h"><b>3</b><?=o5_te('Adjust your list')?></h2>
				<p class="pl-hint"><?=o5_te('We picked the usual equipment for you. Press any item to add or remove it.')?></p>
				<?php foreach($planner as $slug => $groups){ ?>
				<div class="pl-panel" data-panel="<?=o5_e($slug)?>">
					<h3 class="pl-panel-name"><?=o5_e($sectors[$slug][$L]['name'])?></h3>
					<?php foreach($groups as $group){ ?>
					<div class="pl-group">
						<h3><?=o5_e($group[$L])?></h3>
						<div class="pl-items">
							<?php foreach($group['items'] as $item){ ?>
							<div class="pl-item" data-id="<?=(int)$item['id']?>" data-name="<?=o5_e($item['name'])?>" data-q="<?=implode(',', $item['q'])?>">
								<button type="button" class="pl-pick" aria-pressed="false">
									<span class="pl-img"><img src="<?=$base.o5_e($item['src'])?>" alt="" loading="lazy"></span>
									<span class="pl-name"><?=o5_e($item['name'])?></span>
									<i class="pl-tick" aria-hidden="true"><svg class="ic"><use href="#i-check"/></svg></i>
								</button>
								<div class="pl-foot">
									<a href="<?=o5_e($item['url'])?>" target="_blank"><?=o5_e($pl_models($item['models']) !== '' ? $pl_models($item['models']) : o5_t('Details'))?></a>
									<span class="pl-qty">
										<button type="button" data-step="-1" aria-label="<?=o5_te('One less')?>: <?=o5_e($item['name'])?>"><svg class="ic"><use href="#i-minus"/></svg></button>
										<output>1</output>
										<button type="button" data-step="1" aria-label="<?=o5_te('One more')?>: <?=o5_e($item['name'])?>"><svg class="ic"><use href="#i-plus"/></svg></button>
									</span>
								</div>
							</div>
							<?php } ?>
						</div>
					</div>
					<?php } ?>
				</div>
				<?php } ?>
			</div>
		</div>

		<aside class="pl-side" id="plList" aria-label="<?=o5_te('Your project')?>">
			<div class="pl-card">
				<p class="eyebrow"><?=o5_te('Your project')?></p>
				<h2 id="plTitle"></h2>
				<p class="pl-sub" id="plSub"></p>
				<div class="pl-scene" id="plScene" aria-hidden="true"></div>
				<p class="pl-count" aria-live="polite"><strong id="plCount">0</strong> <?=o5_te('items in your list')?></p>
				<ul class="pl-lines" id="plLines"></ul>
				<p class="pl-empty" id="plEmpty" hidden><?=o5_te('Your list is empty. Press an item to add it.')?></p>
				<div class="pl-actions">
					<?php if($contact['whatsapp']){ ?><a class="pl-wa" id="plWa" href="https://wa.me/<?=$contact['whatsapp']?>" target="_blank" rel="noopener"><svg class="ic"><use href="#i-whatsapp"/></svg><?=o5_te('Send it by WhatsApp')?></a><?php } ?>
					<a class="pl-form" id="plForm" href="#contact"><svg class="ic"><use href="#i-mail"/></svg><?=o5_te('Send it with the form')?></a>
					<button type="button" class="pl-print" id="plPrint"><?=o5_te('Print or save as PDF')?></button>
				</div>
				<p class="pl-note"><?=o5_e($pl_words['note'])?></p>
			</div>
		</aside>
	</div>
	<a class="pl-bar" href="#plList"><span><b id="plBar">0</b> <?=o5_te('items in your list')?></span><em><?=o5_te('See my list')?></em></a>
</section>
