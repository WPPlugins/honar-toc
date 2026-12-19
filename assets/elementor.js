(function () {
	function norm(s) {
		return String(s || '').replace(/ي/g, 'ی').replace(/ك/g, 'ک')
			.replace(/[\u064B-\u065F\u200B-\u200F\u0640\uFEFF]/g, '')
			.replace(/[\s\u00A0:：.،()«»\-–—]+/g, '').toLowerCase();
	}
	/* هدف لینک: اول شناسه، بعد تیتر هم‌نام، بعد تیتری که با آن شروع می‌شود یا آن را دارد */
	function find(a) {
		var id = (a.getAttribute('href') || '').slice(1);
		try { id = decodeURIComponent(id); } catch (e) {}
		var el = id ? document.getElementById(id) : null;
		if (el) return el;
		var t = a.querySelector('.honar-etoc__t'), want = norm(t ? t.textContent : a.textContent);
		if (!want) return null;
		var all = document.querySelectorAll('h1,h2,h3,h4,h5,h6'), start = null, part = null;
		for (var i = 0; i < all.length; i++) {
			var h = all[i];
			if (h.closest('.honar-etoc') || !h.getClientRects().length) continue;
			var x = norm(h.textContent);
			if (x === want) return h;
			if (want.length < 4) continue;
			if (!start && x.indexOf(want) === 0) start = h;
			if (!part && x.indexOf(want) > 0) part = h;
		}
		return start || part;
	}
	function offset(toc) { return parseInt(toc.getAttribute('data-offset'), 10) || 0; }

	document.addEventListener('click', function (e) {
		var a = e.target.closest ? e.target.closest('.honar-etoc a[href^="#"]') : null;
		if (!a) return;
		var el = find(a);
		if (!el) return;
		e.preventDefault();
		e.stopPropagation();
		var y = el.getBoundingClientRect().top + window.pageYOffset - offset(a.closest('.honar-etoc'));
		window.scrollTo({ top: y, behavior: 'smooth' });
	}, true);

	/* باز و بسته شدن نرم فهرست */
	document.addEventListener('click', function (e) {
		var s = e.target.closest ? e.target.closest('.honar-etoc summary') : null;
		if (!s) return;
		var d = s.parentNode, list = d.querySelector('.honar-etoc__list');
		if (!list || !list.animate || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
		e.preventDefault();
		var opening = !d.open || d.classList.contains('is-closing');
		var from = d.open ? list.getBoundingClientRect().height : 0;
		if (d.honarAnim) d.honarAnim.cancel();
		d.open = true;
		d.classList.toggle('is-closing', !opening);
		list.style.overflow = 'hidden';
		var to = opening ? list.scrollHeight : 0;
		var anim = d.honarAnim = list.animate(
			[{ height: from + 'px', opacity: from ? 1 : 0 }, { height: to + 'px', opacity: opening ? 1 : 0 }],
			{ duration: 350, easing: 'ease', fill: 'forwards' }
		);
		anim.onfinish = function () {
			if (!opening) d.open = false;
			d.classList.remove('is-closing');
			list.style.overflow = '';
			anim.cancel();
			d.honarAnim = null;
		};
	});

	var busy = false;
	function update() {
		busy = false;
		var all = document.querySelectorAll('.honar-etoc[data-spy="1"]');
		for (var i = 0; i < all.length; i++) {
			var links = all[i].querySelectorAll('a[href^="#"]'), act = null, best = -Infinity;
			for (var j = 0; j < links.length; j++) {
				var el = find(links[j]);
				links[j].classList.remove('is-active');
				if (!el) continue;
				var top = el.getBoundingClientRect().top;
				if (top <= offset(all[i]) + 24 && top > best) { best = top; act = links[j]; }
			}
			if (act) act.classList.add('is-active');
		}
	}
	window.addEventListener('scroll', function () {
		if (!busy) { busy = true; window.requestAnimationFrame(update); }
	}, { passive: true });
	window.addEventListener('load', update);
})();
