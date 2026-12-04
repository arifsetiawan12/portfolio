'use strict';

const content = {
  profile: {
    handle: 'Arif Setiawan',
    subtitle: 'IT Development',
    avatarSrc: 'assets/img/avatar.png',
    avatarAlt: 'Foto profil Arif Setiawan',
    cutoutSrc: 'assets/img/arif-setiawan-graduation.webp',
    cutoutAlt: 'Arif Setiawan mengenakan toga saat wisuda',
    name: 'Arif Setiawan',
    role: '(IT Development)',
  },
  nav: [
    { label: 'Home', href: '/', active: true },
    { label: 'Skills', href: '/skills', active: false },
    { label: 'Projects', href: '/projects', active: false },
    { label: 'Attachments', href: '/work-attachments', active: false },
    { label: 'About', href: '/about', active: false },
  ],
  headerCta: {
    label: 'Hire Me',
    href: 'mailto:arifsetiawanarif3073@gmail.com',
  },
  hero: {
    eyebrow: 'Open to Work · Fresh Graduate',
    titleLine1: 'Halo, Saya',
    titleLine2: 'Arif Setiawan',
    titleLine3: 'IT Development',
    description:
      'Lulusan Sistem Informasi yang membangun aplikasi web dengan PHP, Laravel, dan MySQL. Teliti, analitis, dan cepat belajar.',
    primaryCta: {
      label: 'Lihat Proyek',
      href: '/projects',
    },
    secondaryCta: {
      label: 'Download CV',
      href: 'assets/cv/CV_Arif_Setiawan.pdf',
      download: 'CV_Arif_Setiawan.pdf',
    },
  },
  infoList: [
    {
      line1: 'Kota Bogor',
      icon: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s-6-5.3-6-10a6 6 0 1 1 12 0c0 4.7-6 10-6 10z"/><circle cx="12" cy="11" r="2.2"/></svg>',
    },
    {
      line1: 'S1 Sistem',
      line2: 'Informasi',
      icon: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10 12 5 2 10l10 5 10-5z"/><path d="M6 12v5c3 2 9 2 12 0v-5"/></svg>',
    },
  ],
  bottomStrip: {
    leftLabel: 'CONTACT:',
    pillLabel: 'arifsetiawanarif3073@gmail.com',
    pillHref: 'mailto:arifsetiawanarif3073@gmail.com',
    rightLabel: 'DEVELOPER:',
  },
};

function renderContent(data) {
  const setText = (id, value) => {
    const el = document.getElementById(id);
    if (el) el.textContent = value;
  };

  setText('brand-handle', data.profile.handle);
  setText('brand-subtitle', data.profile.subtitle);
  setText('hero-eyebrow', data.hero.eyebrow);
  setText('hero-title-1', data.hero.titleLine1);
  setText('hero-title-2', data.hero.titleLine2);
  setText('hero-title-3', data.hero.titleLine3);
  setText('hero-desc', data.hero.description);
  setText('nametag-name', data.profile.name);
  setText('nametag-role', data.profile.role);
  setText('bottom-label-left', data.bottomStrip.leftLabel);
  setText('bottom-label-right', data.bottomStrip.rightLabel);

  ['top-avatar', 'nametag-avatar'].forEach((id) => {
    const img = document.getElementById(id);
    if (img) {
      img.src = data.profile.avatarSrc;
      img.alt = data.profile.avatarAlt;
    }
  });

  const cutout = document.getElementById('hero-photo');
  if (cutout) {
    cutout.src = data.profile.cutoutSrc;
    cutout.alt = data.profile.cutoutAlt;
  }

  const headerCta = document.getElementById('header-cta');
  if (headerCta) {
    headerCta.textContent = data.headerCta.label;
    headerCta.href = data.headerCta.href;
  }

  const mobileCta = document.getElementById('mobile-cta');
  if (mobileCta) {
    mobileCta.textContent = data.headerCta.label;
    mobileCta.href = data.headerCta.href;
  }

  const primaryCta = document.getElementById('hero-primary-cta');
  if (primaryCta) {
    primaryCta.textContent = data.hero.primaryCta.label;
    primaryCta.href = data.hero.primaryCta.href;
  }

  const secondaryCta = document.getElementById('hero-secondary-cta');
  if (secondaryCta) {
    secondaryCta.textContent = data.hero.secondaryCta.label;
    secondaryCta.href = data.hero.secondaryCta.href;
    secondaryCta.setAttribute('download', data.hero.secondaryCta.download);
  }

  const bottomPill = document.getElementById('bottom-pill');
  if (bottomPill) {
    bottomPill.textContent = data.bottomStrip.pillLabel;
    bottomPill.href = data.bottomStrip.pillHref;
  }

  const buildNavItems = (targetId) => {
    const list = document.getElementById(targetId);
    if (!list) return;
    list.innerHTML = '';
    data.nav.forEach((item) => {
      const li = document.createElement('li');
      const link = document.createElement('a');
      link.href = item.href;
      link.textContent = item.label;
      link.className = item.active ? 'nav-link is-active' : 'nav-link';
      if (item.active) link.setAttribute('aria-current', 'page');
      li.appendChild(link);
      list.appendChild(li);
    });
  };

  buildNavItems('nav-list');
  buildNavItems('mobile-nav-list');

  const infoList = document.getElementById('hero-info-list');
  if (infoList) {
    infoList.innerHTML = '';
    data.infoList.forEach((item) => {
      const li = document.createElement('li');
      li.className = 'hero-info-item';

      const bullet = document.createElement('span');
      bullet.className = 'info-bullet';
      bullet.setAttribute('aria-hidden', 'true');
      if (item.icon) bullet.innerHTML = item.icon;

      const textWrap = document.createElement('span');
      textWrap.className = 'info-text';

      const line1 = document.createElement('span');
      line1.textContent = item.line1;
      const line2 = document.createElement('span');
      line2.textContent = item.line2;

      textWrap.append(line1, line2);
      li.append(bullet, textWrap);
      infoList.appendChild(li);
    });
  }
}

function initInteractions() {
  const toggleBtn = document.getElementById('nav-toggle');
  const mobileMenu = document.getElementById('mobile-menu');

  const closeMenu = () => {
    if (!toggleBtn || !mobileMenu) return;
    toggleBtn.setAttribute('aria-expanded', 'false');
    mobileMenu.hidden = true;
  };

  if (toggleBtn && mobileMenu) {
    toggleBtn.addEventListener('click', () => {
      const expanded = toggleBtn.getAttribute('aria-expanded') === 'true';
      toggleBtn.setAttribute('aria-expanded', String(!expanded));
      mobileMenu.hidden = expanded;
    });

    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') closeMenu();
    });
  }

  document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener('click', (event) => {
      const href = anchor.getAttribute('href');
      if (!href) return;
      const target = document.querySelector(href);
      if (target) {
        event.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      } else if (href !== '#home') {
        event.preventDefault();
        history.replaceState(null, '', href);
      }
      closeMenu();
    });
  });
}

document.addEventListener('DOMContentLoaded', () => {
  renderContent(content);
  initInteractions();
});
