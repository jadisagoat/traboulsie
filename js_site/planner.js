/* Traboulsi Est. — yoursite/planner: type of project + size = a starting list of equipment (views/option5/planner.php) */
(function () {
	'use strict';
	var box = document.getElementById('planner');
	if (!box) return;
	function $(sel, ctx) { return (ctx || document).querySelector(sel); }
	function $$(sel, ctx) { return Array.prototype.slice.call((ctx || document).querySelectorAll(sel)); }
	function el(tag, cls, text) { var n = document.createElement(tag); if (cls) n.className = cls; if (text !== undefined) n.textContent = text; return n; }

	var words = JSON.parse(box.getAttribute('data-labels'));
	var types = $$('.pl-type', box), sizes = $$('.pl-size', box), states = $$('[data-state]', box);
	var place = $('#plPlace');
	var order = ['s', 'm', 'l'];
	var MAX = 99;
	document.documentElement.classList.add('has-planner');

	// the items of each type of project: q = suggested quantities, n = quantity now, own = changed by the visitor
	var panels = {};
	$$('.pl-panel', box).forEach(function (panel) {
		panels[panel.getAttribute('data-panel')] = {
			el: panel,
			items: $$('.pl-item', panel).map(function (node) {
				return { el: node, id: node.getAttribute('data-id'), name: node.getAttribute('data-name'), src: $('img', node).getAttribute('src'),
					q: node.getAttribute('data-q').split(',').map(Number), n: 0, own: false };
			})
		};
	});
	var now = { type: types[0].getAttribute('data-type'), size: 'm', state: '' };

	// ---------- an address that was sent: ?type=restaurant&size=m&list=12.1-40.2 (product number . quantity) ----------
	var params = new URLSearchParams(location.search);
	if (Object.prototype.hasOwnProperty.call(panels, params.get('type'))) now.type = params.get('type');
	if (order.indexOf(params.get('size')) !== -1) now.size = params.get('size');
	if (params.has('list')) {
		var sent = {};
		params.get('list').split('-').forEach(function (part) {
			var m = /^(\d+)\.(\d{1,2})$/.exec(part);
			if (m) sent[m[1]] = Number(m[2]);
		});
		// a damaged address, or products that are gone: the suggested list instead of an empty one
		if (panels[now.type].items.some(function (item) { return sent[item.id]; })) {
			panels[now.type].items.forEach(function (item) { item.own = true; item.n = sent[item.id] || 0; });
		}
	}

	function suggest() {
		var i = order.indexOf(now.size);
		Object.keys(panels).forEach(function (key) {
			panels[key].items.forEach(function (item) { if (!item.own) item.n = item.q[i] || 0; });
		});
	}
	function chosen() { return panels[now.type].items.filter(function (item) { return item.n > 0; }); }
	function label(list, attr, value) {
		var hit = list.filter(function (b) { return b.getAttribute(attr) === value; })[0];
		return hit ? hit.getAttribute('data-name') : '';
	}
	function link() {
		return words.url + '?type=' + now.type + '&size=' + now.size + '&list=' + chosen().map(function (item) { return item.id + '.' + item.n; }).join('-');
	}
	function facts() {
		var out = [[words.type, label(types, 'data-type', now.type)], [words.size, label(sizes, 'data-size', now.size)]];
		if (now.state) out.push([words.state, now.state]);
		if (place.value.trim()) out.push([words.place, place.value.trim()]);
		return out;
	}
	function message() {
		var lines = [words.hello, ''];
		facts().forEach(function (f) { lines.push(f[0] + ': ' + f[1]); });
		lines.push('', words.equipment + ':');
		chosen().forEach(function (item) { lines.push('- ' + item.name + ' × ' + item.n); });
		lines.push('', words.link + ':', link());
		return lines.join('\n');
	}

	function press(list, attr, value) {
		list.forEach(function (b) {
			var on = b.getAttribute(attr) === value;
			b.classList.toggle('is-active', on);
			b.setAttribute('aria-pressed', on ? 'true' : 'false');
		});
	}

	// ---------- what is on the page ----------
	var scene = $('#plScene'), lines = $('#plLines'), shown = {};
	function draw() {
		press(types, 'data-type', now.type);
		press(sizes, 'data-size', now.size);
		press(states, 'data-state', now.state);
		Object.keys(panels).forEach(function (key) { panels[key].el.classList.toggle('is-on', key === now.type); });
		panels[now.type].items.forEach(function (item) {
			item.el.classList.toggle('is-in-list', item.n > 0);
			$('.pl-pick', item.el).setAttribute('aria-pressed', item.n > 0 ? 'true' : 'false');
			$('output', item.el).textContent = item.n || 1;
		});

		var list = chosen();
		var total = list.reduce(function (sum, item) { return sum + item.n; }, 0);
		$('#plTitle').textContent = label(types, 'data-type', now.type);
		$('#plSub').textContent = facts().slice(1).map(function (f) { return f[1]; }).join(' · ');
		$('#plCount').textContent = total;
		$('#plBar').textContent = total;
		$('#plEmpty').hidden = total > 0;

		// the kitchen fills up: each machine of the list stands on the plan; only the new ones drop in
		var before = shown;
		shown = {};
		scene.textContent = '';
		lines.textContent = '';
		list.forEach(function (item) {
			var key = now.type + item.id;
			shown[key] = 1;
			var spot = el('span', before[key] ? '' : 'is-new');
			var img = el('img');
			img.src = item.src;
			img.alt = '';
			spot.appendChild(img);
			if (item.n > 1) spot.appendChild(el('b', '', '×' + item.n));
			scene.appendChild(spot);

			var li = el('li');
			li.appendChild(el('span', '', item.name));
			li.appendChild(el('b', '', '×' + item.n));
			var off = el('button', '', '×');
			off.type = 'button';
			off.setAttribute('aria-label', words.remove + ': ' + item.name);
			off.addEventListener('click', function () { set(item, 0); });
			li.appendChild(off);
			lines.appendChild(li);
		});
		send();
		// the address of the page is the address of the list: it can be copied or reloaded (kept when a part of the page is opened)
		if (history.replaceState) history.replaceState(null, '', link().replace(/^[^?]*/, location.pathname) + location.hash);
	}

	// the WhatsApp link and, once the visitor asked for it, the contact form
	var filled = null;
	function send() {
		var wa = $('#plWa');
		if (wa) wa.href = 'https://wa.me/' + words.whatsapp + '?text=' + encodeURIComponent(message());
		if (filled !== null) fillForm();
	}
	function fillForm() {
		var subject = $('#subjectField'), text = $('#message');
		if (!text) return;
		// what the visitor wrote in the form is never replaced
		if (text.value.trim() !== '' && text.value !== filled) return;
		filled = message();
		text.value = filled;
		if (subject) subject.value = words.subject + ': ' + label(types, 'data-type', now.type);
	}

	function set(item, n) {
		item.n = Math.max(0, Math.min(MAX, n));
		item.own = true;
		draw();
	}

	types.forEach(function (b) { b.addEventListener('click', function () { now.type = b.getAttribute('data-type'); draw(); }); });
	sizes.forEach(function (b) { b.addEventListener('click', function () { now.size = b.getAttribute('data-size'); suggest(); draw(); }); });
	states.forEach(function (b) {
		b.addEventListener('click', function () { var v = b.getAttribute('data-state'); now.state = now.state === v ? '' : v; draw(); });
	});
	place.addEventListener('input', draw);
	Object.keys(panels).forEach(function (key) {
		panels[key].items.forEach(function (item) {
			$('.pl-pick', item.el).addEventListener('click', function () {
				set(item, item.n ? 0 : Math.max(1, item.q[order.indexOf(now.size)] || 0));
			});
			$$('[data-step]', item.el).forEach(function (b) {
				b.addEventListener('click', function () { set(item, item.n + Number(b.getAttribute('data-step'))); });
			});
		});
	});
	$('#plForm').addEventListener('click', function () { if (filled === null) filled = ''; fillForm(); });

	// phones: the bar with the total leaves when the list itself is on the screen
	if ('IntersectionObserver' in window) {
		new IntersectionObserver(function (entries) {
			$('.pl-bar').classList.toggle('is-off', entries[0].isIntersecting);
		}, { rootMargin: '0px 0px -120px 0px' }).observe($('#plList'));
	}

	// ---------- the printed sheet ----------
	$('#plPrint').addEventListener('click', function () {
		var old = $('.pl-sheet');
		if (old) old.parentNode.removeChild(old);
		var sheet = el('div', 'pl-sheet');
		var head = el('header');
		var logo = el('img');
		logo.alt = words.company;
		head.appendChild(logo);
		head.appendChild(el('p', '', words.contact));
		sheet.appendChild(head);
		sheet.appendChild(el('h1', '', words.sheet));
		facts().forEach(function (f) { var p = el('p'); p.appendChild(el('b', '', f[0] + ': ')); p.appendChild(document.createTextNode(f[1])); sheet.appendChild(p); });
		var table = el('table'), top = el('tr');
		top.appendChild(el('th', '', words.equipment));
		top.appendChild(el('th', '', words.quantity));
		table.appendChild(top);
		chosen().forEach(function (item) { var tr = el('tr'); tr.appendChild(el('td', '', item.name)); tr.appendChild(el('td', '', item.n)); table.appendChild(tr); });
		sheet.appendChild(table);
		sheet.appendChild(el('small', '', words.note));
		document.body.appendChild(sheet);
		// the logo has to be there before the print window opens
		var done = false;
		function go() { if (!done) { done = true; window.print(); } }
		logo.onload = logo.onerror = go;
		logo.src = words.logo;
	});

	suggest();
	draw();
})();
