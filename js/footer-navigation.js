(() => {
	const menu = document.getElementById('footer-menu');
	if (!menu) {
		return;
	}

	const parentItems = Array.from(menu.children).filter((item) =>
		item.classList.contains('menu-item-has-children')
	);

	const getTrigger = (item) => {
		const trigger = item.firstElementChild;
		return trigger && trigger.tagName.toLowerCase() === 'a' ? trigger : null;
	};

	const setExpanded = (item, expanded) => {
		const trigger = getTrigger(item);
		if (!trigger) {
			return;
		}

		item.classList.toggle('submenu-open', expanded);
		trigger.setAttribute('aria-expanded', expanded ? 'true' : 'false');
	};

	const closeAll = (exception = null) => {
		for (const item of parentItems) {
			if (item !== exception) {
				setExpanded(item, false);
			}
		}
	};

	for (const item of parentItems) {
		const trigger = getTrigger(item);
		if (!trigger) {
			continue;
		}

		trigger.setAttribute('aria-haspopup', 'true');
		trigger.setAttribute('aria-expanded', 'false');
		trigger.addEventListener('click', (event) => {
			event.preventDefault();
			const shouldExpand = !item.classList.contains('submenu-open');
			closeAll(item);
			setExpanded(item, shouldExpand);
		});
	}

	document.addEventListener('click', (event) => {
		if (!menu.contains(event.target)) {
			closeAll();
		}
	});

	document.addEventListener('keyup', (event) => {
		if (event.key === 'Escape') {
			closeAll();
		}
	});
})();
