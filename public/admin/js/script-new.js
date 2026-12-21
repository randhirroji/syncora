const menuBtn = document.getElementById('menuBtn');
const overlay = document.getElementById('overlay');
const sidebar = document.querySelector('.sidebar');
const menuLinks = document.querySelectorAll('.menu a');
const MOBILE_BREAKPOINT = 1100;

function isMobile() {
  return window.innerWidth <= MOBILE_BREAKPOINT;
}

function syncAria() {
  const expanded = document.body.classList.contains('menu-open') ||
                   document.body.classList.contains('sidebar-collapsed');
  menuBtn.setAttribute('aria-expanded', expanded);
}

function closeMobileMenu() {
  document.body.classList.remove('menu-open');
  syncAria();
}

function toggleMenu() {
  if (isMobile()) {
    document.body.classList.toggle('menu-open');
  } else {
    document.body.classList.toggle('sidebar-collapsed');
  }
  syncAria();
}

menuBtn.addEventListener('click', toggleMenu);
overlay.addEventListener('click', closeMobileMenu);

menuLinks.forEach(link => link.addEventListener('click', () => {
  if (isMobile()) closeMobileMenu();
}));

document.addEventListener('keydown', e => {
  if (e.key === 'Escape') closeMobileMenu();
});

window.addEventListener('resize', () => {
  if (!isMobile()) {
    closeMobileMenu();
  }
  syncAria();
});

syncAria();

const datePills = document.querySelectorAll('.date-pill[data-dropdown]');

function closeAllDatePills(except) {
  datePills.forEach(p => {
    if (p !== except) p.classList.remove('open');
  });
}

datePills.forEach(pill => {
  const text = pill.querySelector('.date-pill-text');
  const items = pill.querySelectorAll('.date-pill-menu li');

  pill.addEventListener('click', e => {
    e.stopPropagation();
    const willOpen = !pill.classList.contains('open');
    closeAllDatePills(pill);
    pill.classList.toggle('open', willOpen);
    if (willOpen) markActiveItem(pill, text, items);
  });

  items.forEach(item => {
    item.addEventListener('click', e => {
      e.stopPropagation();
      if (text) text.textContent = item.textContent;
      pill.classList.remove('open');
    });
  });
});

const overviewDropdowns = document.querySelectorAll('.overview-dropdown[data-dropdown]');

function closeAllOverviewDropdowns(except) {
  overviewDropdowns.forEach(d => {
    if (d !== except) d.classList.remove('open');
  });
}

overviewDropdowns.forEach(drop => {
  const text = drop.querySelector('.overview-dropdown-text');
  const items = drop.querySelectorAll('.overview-dropdown-menu li');

  drop.addEventListener('click', e => {
    e.stopPropagation();
    const willOpen = !drop.classList.contains('open');
    closeAllOverviewDropdowns(drop);
    drop.classList.toggle('open', willOpen);
    if (willOpen) markActiveItem(drop, text, items);
  });

  items.forEach(item => {
    item.addEventListener('click', e => {
      e.stopPropagation();
      if (text) text.textContent = item.textContent;
      drop.classList.remove('open');
    });
  });
});

function markActiveItem(pill, text, items) {
  if (!text) return;
  const current = text.textContent.trim();
  items.forEach(item => {
    item.classList.toggle('active', item.textContent.trim() === current);
  });
}

document.addEventListener('click', e => {
  if (!e.target.closest('.date-pill[data-dropdown]')) {
    closeAllDatePills();
  }
  if (!e.target.closest('.overview-dropdown[data-dropdown]')) {
    closeAllOverviewDropdowns();
  }
  if (!e.target.closest('.avatar[data-dropdown]')) {
    document.querySelectorAll('.avatar.open').forEach(a => a.classList.remove('open'));
  }
});

document.addEventListener('keydown', e => {
  if (e.key === 'Escape') {
    closeAllDatePills();
    closeAllOverviewDropdowns();
  }
});

const avatarDropdowns = document.querySelectorAll('.avatar[data-dropdown]');

avatarDropdowns.forEach(avatar => {
  avatar.addEventListener('click', e => {
    e.stopPropagation();
    const willOpen = !avatar.classList.contains('open');
    document.querySelectorAll('.avatar.open').forEach(a => a.classList.remove('open'));
    avatar.classList.toggle('open', willOpen);
  });
});

document.addEventListener('keydown', e => {
  if (e.key === 'Escape') {
    document.querySelectorAll('.avatar.open').forEach(a => a.classList.remove('open'));
  }
});

const submenuToggles = document.querySelectorAll('.has-submenu .submenu-toggle');

submenuToggles.forEach(toggle => {
  toggle.addEventListener('click', e => {
    e.preventDefault();
    e.stopPropagation();
    const parent = toggle.closest('.has-submenu');
    const willOpen = !parent.classList.contains('open');

    document.querySelectorAll('.has-submenu.open').forEach(item => {
      if (item !== parent) {
        item.classList.remove('open');
        const t = item.querySelector('.submenu-toggle');
        if (t) t.setAttribute('aria-expanded', 'false');
      }
    });

    parent.classList.toggle('open', willOpen);
    toggle.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
  });
});

/* Collapsed-sidebar popup */
(function setupCollapsedSubmenuPopups() {
  const wrappers = document.querySelectorAll('.has-submenu');
  let active = null;
  let hideTimer = null;

  function show(wrapper) {
    if (!document.body.classList.contains('sidebar-collapsed')) return;
    clearTimeout(hideTimer);
    hideTimer = null;

    if (active && active !== wrapper) {
      active.querySelector('.submenu')?.classList.remove('popup-show');
    }

    const submenu = wrapper.querySelector('.submenu');
    if (!submenu) return;

    const rect = wrapper.getBoundingClientRect();
    submenu.style.top = rect.top + 'px';
    submenu.style.left = (rect.right + 8) + 'px';
    submenu.classList.add('popup-show');
    active = wrapper;
  }

  function scheduleHide() {
    clearTimeout(hideTimer);
    hideTimer = setTimeout(() => {
      if (active) {
        active.querySelector('.submenu')?.classList.remove('popup-show');
        active = null;
      }
      hideTimer = null;
    }, 120);
  }

  function cancelHide() {
    clearTimeout(hideTimer);
    hideTimer = null;
  }

  wrappers.forEach(wrapper => {
    const submenu = wrapper.querySelector('.submenu');
    if (!submenu) return;

    wrapper.addEventListener('mouseenter', () => show(wrapper));
    wrapper.addEventListener('mouseleave', scheduleHide);
    submenu.addEventListener('mouseenter', cancelHide);
    submenu.addEventListener('mouseleave', scheduleHide);
  });

  window.addEventListener('resize', () => {
    if (!active) return;
    const submenu = active.querySelector('.submenu');
    if (!submenu) return;
    const rect = active.getBoundingClientRect();
    submenu.style.top = rect.top + 'px';
    submenu.style.left = (rect.right + 8) + 'px';
  });
})();

const filterDropdowns = document.querySelectorAll('.filter-dropdown[data-dropdown]');

function closeAllFilterDropdowns(except) {
  filterDropdowns.forEach(d => {
    if (d !== except) d.classList.remove('open');
  });
}

filterDropdowns.forEach(drop => {
  const btn = drop.querySelector('.select');
  const text = drop.querySelector('.filter-text');
  const items = drop.querySelectorAll('.filter-menu li');

  btn.addEventListener('click', e => {
    e.stopPropagation();
    const willOpen = !drop.classList.contains('open');
    closeAllFilterDropdowns(drop);
    drop.classList.toggle('open', willOpen);
  });

  items.forEach(item => {
    item.addEventListener('click', e => {
      e.stopPropagation();
      items.forEach(i => i.classList.remove('active'));
      item.classList.add('active');
      if (text) text.textContent = item.textContent;
      drop.classList.remove('open');
    });
  });
});

document.addEventListener('click', e => {
  if (!e.target.closest('.filter-dropdown[data-dropdown]')) {
    closeAllFilterDropdowns();
  }
  if (!e.target.closest('.more-wrap')) {
    document.querySelectorAll('.more-wrap.open').forEach(w => w.classList.remove('open'));
  }
});

document.addEventListener('keydown', e => {
  if (e.key === 'Escape') {
    closeAllFilterDropdowns();
    document.querySelectorAll('.more-wrap.open').forEach(w => w.classList.remove('open'));
  }
});

document.querySelectorAll('.more-btn').forEach(btn => {
  btn.addEventListener('click', e => {
    e.stopPropagation();
    const wrap = btn.closest('.more-wrap');
    const wasOpen = wrap.classList.contains('open');
    document.querySelectorAll('.more-wrap.open').forEach(w => w.classList.remove('open'));
    if (!wasOpen) wrap.classList.add('open');
  });
});
