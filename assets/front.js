(function () {
	var toc = document.querySelector('[data-honar-toc]');
	if (!toc || toc.getAttribute('data-spy') !== '1') return;

	var links = toc.querySelectorAll('a[href^="#"]');
	var heads = [], map = {};
	for (var i = 0; i < links.length; i++) {
		var id = links[i].getAttribute('href').slice(1);
		try { id = decodeURIComponent(id); } catch (e) {}
		var el = document.getElementById(id);
		if (el) { heads.push(el); map[id] = links[i]; }
	}
	if (!heads.length) return;

	var off = (parseInt(toc.getAttribute('data-offset'), 10) || 0) + 20;
	var cur = null, busy = false;

	function update() {
		busy = false;
		var act = null;
		for (var i = 0; i < heads.length; i++) {
			if (heads[i].getBoundingClientRect().top <= off) act = heads[i]; else break;
		}
		if (act === cur) return;
		cur = act;
		for (var j = 0; j < links.length; j++) links[j].classList.remove('is-active');
		if (act && map[act.id]) map[act.id].classList.add('is-active');
	}

	window.addEventListener('scroll', function () {
		if (!busy) { busy = true; window.requestAnimationFrame(update); }
	}, { passive: true });
	update();
})();
