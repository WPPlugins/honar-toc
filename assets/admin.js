document.addEventListener('DOMContentLoaded', function () {
	var tabs = document.querySelectorAll('.honar-tab');
	var panes = document.querySelectorAll('.honar-pane');
	var save = document.querySelector('.honar-save');
	var ids = ['general', 'design', 'widget', 'advanced', 'guide'];

	function show(id) {
		if (ids.indexOf(id) < 0) id = 'general';
		tabs.forEach(function (t) { t.classList.toggle('nav-tab-active', t.getAttribute('data-tab') === id); });
		panes.forEach(function (p) { p.style.display = p.id === 'honar-pane-' + id ? '' : 'none'; });
		if (save) save.style.display = id === 'guide' ? 'none' : '';
		try { localStorage.setItem('honarTocTab', id); } catch (e) {}
	}

	tabs.forEach(function (t) {
		t.addEventListener('click', function (e) { e.preventDefault(); show(t.getAttribute('data-tab')); });
	});

	var start = (location.hash || '').slice(1);
	if (!start) { try { start = localStorage.getItem('honarTocTab') || ''; } catch (e) {} }
	show(start);

	function copy(txt) {
		if (navigator.clipboard && window.isSecureContext) return navigator.clipboard.writeText(txt);
		return new Promise(function (res) {
			var ta = document.createElement('textarea');
			ta.value = txt; document.body.appendChild(ta); ta.select();
			try { document.execCommand('copy'); } catch (e) {}
			document.body.removeChild(ta); res();
		});
	}

	document.addEventListener('click', function (e) {
		var b = e.target.closest ? e.target.closest('.honar-copy') : null;
		if (!b) return;
		var old = b.textContent;
		copy(b.getAttribute('data-copy')).then(function () {
			b.textContent = window.honarTocAdmin.copied;
			setTimeout(function () { b.textContent = old; }, 1500);
		});
	});
});
