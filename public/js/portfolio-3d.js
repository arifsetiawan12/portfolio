'use strict';

document.addEventListener('DOMContentLoaded', () => {
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  initMobileMenu();
  if (!prefersReducedMotion) {
    initTilt3D();
  }
  initFlipCards();
  initFilters();
  initProjectLightbox();
  initSkills3DSphere(prefersReducedMotion);
  initAbout3DTorus(prefersReducedMotion);
});

function initMobileMenu() {
  const toggleBtn = document.getElementById('nav-toggle');
  const mobileMenu = document.getElementById('mobile-menu');
  if (!toggleBtn || !mobileMenu) return;

  const closeMenu = () => {
    toggleBtn.setAttribute('aria-expanded', 'false');
    mobileMenu.hidden = true;
  };

  toggleBtn.addEventListener('click', () => {
    const expanded = toggleBtn.getAttribute('aria-expanded') === 'true';
    toggleBtn.setAttribute('aria-expanded', String(!expanded));
    mobileMenu.hidden = expanded;
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') closeMenu();
  });
}

/**
 * Interactive CSS 3D perspective tilt + cursor specular glare
 */
function initTilt3D() {
  const cards = document.querySelectorAll('[data-tilt-3d]');
  cards.forEach((card) => {
    const maxTilt = Number(card.getAttribute('data-tilt-max') || 10);
    const baseRx = Number(card.getAttribute('data-tilt-base-rx') || 0);
    const baseRy = Number(card.getAttribute('data-tilt-base-ry') || 0);

    card.addEventListener('pointermove', (event) => {
      if (card.classList.contains('is-flipped')) return;
      const rect = card.getBoundingClientRect();
      const px = (event.clientX - rect.left) / rect.width;
      const py = (event.clientY - rect.top) / rect.height;
      const rx = baseRx + (0.5 - py) * (maxTilt * 2);
      const ry = baseRy + (px - 0.5) * (maxTilt * 2);

      card.style.setProperty('--gx', `${(px * 100).toFixed(1)}%`);
      card.style.setProperty('--gy', `${(py * 100).toFixed(1)}%`);
      card.style.transform = `rotateX(${rx.toFixed(2)}deg) rotateY(${ry.toFixed(2)}deg) translateY(-4px)`;
    });

    card.addEventListener('pointerleave', () => {
      if (card.classList.contains('is-flipped')) return;
      if (baseRx !== 0 || baseRy !== 0) {
        card.style.transform = `rotateX(${baseRx}deg) rotateY(${baseRy}deg)`;
      } else {
        card.style.transform = '';
      }
    });
  });
}

/**
 * 3D Flip cards for Projects & About Identity Card
 */
function initFlipCards() {
  document.querySelectorAll('[data-flip-card]').forEach((card) => {
    const toggleFlip = () => {
      card.style.transform = '';
      card.classList.toggle('is-flipped');
    };

    card.addEventListener('click', (event) => {
      if (event.target.closest('a, [data-zoom-src]')) return;
      toggleFlip();
    });

    card.querySelectorAll('[data-flip-trigger]').forEach((btn) => {
      btn.addEventListener('click', (event) => {
        event.stopPropagation();
        toggleFlip();
      });
    });
  });
}

/**
 * Full-size screenshot preview modal for Projects
 */
function initProjectLightbox() {
  const modal = document.getElementById('project-lightbox');
  const modalImg = document.getElementById('lightbox-img');
  const modalTitle = document.getElementById('lightbox-title');
  const closeBtn = document.getElementById('lightbox-close');
  if (!modal || !modalImg || !modalTitle) return;

  const closeModal = () => {
    modal.hidden = true;
    modalImg.src = '';
  };

  document.querySelectorAll('[data-zoom-src]').forEach((trigger) => {
    trigger.addEventListener('click', (event) => {
      event.stopPropagation();
      modalImg.src = trigger.getAttribute('data-zoom-src') || '';
      modalImg.alt = trigger.getAttribute('data-zoom-title') || 'Preview Proyek';
      modalTitle.textContent = trigger.getAttribute('data-zoom-title') || 'Preview Proyek';
      modal.hidden = false;
    });
  });

  if (closeBtn) closeBtn.addEventListener('click', closeModal);
  modal.addEventListener('click', (event) => {
    if (event.target === modal) closeModal();
  });
  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && !modal.hidden) closeModal();
  });
}

/**
 * Category filter pills for Skills and Projects pages
 */
function initFilters() {
  const filterGroups = document.querySelectorAll('[data-filter-group]');
  filterGroups.forEach((group) => {
    const targetSelector = group.getAttribute('data-filter-group');
    const items = document.querySelectorAll(targetSelector);
    const buttons = group.querySelectorAll('[data-filter]');

    buttons.forEach((btn) => {
      btn.addEventListener('click', () => {
        const value = btn.getAttribute('data-filter');
        buttons.forEach((b) => b.classList.remove('is-active'));
        btn.classList.add('is-active');

        items.forEach((item) => {
          const cat = item.getAttribute('data-category') || '';
          const match = value === 'all' || cat.split(' ').includes(value);
          item.classList.toggle('is-hidden', !match);
        });
      });
    });
  });
}

/**
 * Real-time 3D Polyhedron + Orbiting Tech Nodes on Skills page
 */
function initSkills3DSphere(reducedMotion) {
  const canvas = document.getElementById('skills-3d-canvas');
  if (!canvas) return;

  const ctx = canvas.getContext('2d');
  const labels = [
    { name: 'PHP', slug: 'php' },
    { name: 'Java', slug: 'java' },
    { name: 'React', slug: 'react' },
    { name: 'Laravel', slug: 'laravel' },
    { name: 'Docker', slug: 'docker' },
    { name: 'MySQL', slug: 'mysql' },
    { name: 'GitHub', slug: 'github' },
    { name: 'REST API & JSON', slug: 'rest-api' },
    { name: 'Tailwind CSS', slug: 'tailwind' },
  ];

  // Distribute nodes evenly using Fibonacci sphere
  const nodes = labels.map((item, i) => {
    const phi = Math.acos(1 - (2 * (i + 0.5)) / labels.length);
    const theta = Math.PI * (1 + Math.sqrt(5)) * i;
    const r = 108;
    return {
      ...item,
      x: r * Math.sin(phi) * Math.cos(theta),
      y: r * Math.sin(phi) * Math.sin(theta),
      z: r * Math.cos(phi),
    };
  });

  // Inner icosahedron wireframe vertices
  const t = (1 + Math.sqrt(5)) / 2;
  const icoScale = 44;
  const rawVerts = [
    [-1, t, 0], [1, t, 0], [-1, -t, 0], [1, -t, 0],
    [0, -1, t], [0, 1, t], [0, -1, -t], [0, 1, -t],
    [t, 0, -1], [t, 0, 1], [-t, 0, -1], [-t, 0, 1],
  ].map(([x, y, z]) => {
    const len = Math.hypot(x, y, z);
    return { x: (x / len) * icoScale, y: (y / len) * icoScale, z: (z / len) * icoScale };
  });

  const icoEdges = [
    [0, 11], [0, 5], [0, 1], [0, 7], [0, 10],
    [1, 5], [5, 11], [11, 10], [10, 7], [7, 1],
    [3, 9], [3, 4], [3, 2], [3, 6], [3, 8],
    [4, 9], [2, 4], [6, 2], [8, 6], [9, 8],
    [1, 9], [5, 4], [11, 2], [10, 6], [7, 8],
    [9, 5], [4, 11], [2, 10], [6, 7], [8, 1],
  ];

  let rotX = 0.28;
  let rotY = 0.4;
  let velX = 0.003;
  let velY = 0.0065;
  let dragging = false;
  let lastX = 0;
  let lastY = 0;
  let hoveredSlug = null;
  let projectedNodes = [];

  const resize = () => {
    const dpr = Math.min(window.devicePixelRatio || 1, 2);
    const rect = canvas.getBoundingClientRect();
    canvas.width = Math.max(1, Math.round(rect.width * dpr));
    canvas.height = Math.max(1, Math.round(rect.height * dpr));
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
  };

  resize();
  window.addEventListener('resize', resize);

  canvas.addEventListener('pointerdown', (e) => {
    dragging = true;
    lastX = e.clientX;
    lastY = e.clientY;
    canvas.setPointerCapture(e.pointerId);
  });

  canvas.addEventListener('pointermove', (e) => {
    const rect = canvas.getBoundingClientRect();
    const mx = e.clientX - rect.left;
    const my = e.clientY - rect.top;

    if (dragging) {
      const dx = e.clientX - lastX;
      const dy = e.clientY - lastY;
      rotY += dx * 0.009;
      rotX += dy * 0.009;
      velY = dx * 0.0025;
      velX = dy * 0.0025;
      lastX = e.clientX;
      lastY = e.clientY;
      return;
    }

    let found = null;
    for (let i = projectedNodes.length - 1; i >= 0; i -= 1) {
      const n = projectedNodes[i];
      if (Math.hypot(mx - n.px, my - n.py) < 28) {
        found = n.slug;
        break;
      }
    }
    hoveredSlug = found;
    canvas.style.cursor = found ? 'pointer' : 'grab';
  });

  const endDrag = () => {
    dragging = false;
  };
  canvas.addEventListener('pointerup', endDrag);
  canvas.addEventListener('pointercancel', endDrag);

  canvas.addEventListener('click', () => {
    if (!hoveredSlug) return;
    document.querySelectorAll('.skill-card-3d').forEach((card) => {
      card.classList.toggle('is-highlighted', card.getAttribute('data-skill') === hoveredSlug);
    });
    const targetCard = document.querySelector(`.skill-card-3d[data-skill="${hoveredSlug}"]`);
    if (targetCard) {
      targetCard.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }
  });

  const project = (p, w, h) => {
    const cosY = Math.cos(rotY);
    const sinY = Math.sin(rotY);
    const cosX = Math.cos(rotX);
    const sinX = Math.sin(rotX);

    const x1 = p.x * cosY - p.z * sinY;
    const z1 = p.x * sinY + p.z * cosY;
    const y2 = p.y * cosX - z1 * sinX;
    const z2 = p.y * sinX + z1 * cosX;

    const fov = 340;
    const scale = fov / (fov + z2 + 120);
    return {
      px: w / 2 + x1 * scale,
      py: h / 2 + y2 * scale,
      z: z2,
      scale,
    };
  };

  const render = () => {
    const rect = canvas.getBoundingClientRect();
    const w = rect.width;
    const h = rect.height;
    ctx.clearRect(0, 0, w, h);

    if (!dragging && !reducedMotion) {
      rotX += velX;
      rotY += velY;
      velX *= 0.992;
      velY = velY * 0.992 + (0.0055 - velY) * 0.01;
    }

    // Draw inner icosahedron wireframe
    const projVerts = rawVerts.map((v) => project(v, w, h));
    ctx.lineWidth = 1.2;
    icoEdges.forEach(([a, b]) => {
      const va = projVerts[a];
      const vb = projVerts[b];
      const depthAlpha = Math.max(0.12, Math.min(0.45, ((va.z + vb.z) / 2 + 50) / 140));
      ctx.strokeStyle = `rgba(232, 232, 232, ${depthAlpha.toFixed(2)})`;
      ctx.beginPath();
      ctx.moveTo(va.px, va.py);
      ctx.lineTo(vb.px, vb.py);
      ctx.stroke();
    });

    // Project and depth-sort tech nodes
    projectedNodes = nodes
      .map((n) => ({ ...n, ...project(n, w, h) }))
      .sort((a, b) => a.z - b.z);

    // Constellation lines to center
    projectedNodes.forEach((n) => {
      const alpha = Math.max(0.06, Math.min(0.24, (n.z + 110) / 220));
      ctx.strokeStyle = `rgba(184, 184, 184, ${alpha.toFixed(2)})`;
      ctx.lineWidth = 1;
      ctx.beginPath();
      ctx.moveTo(w / 2, h / 2);
      ctx.lineTo(n.px, n.py);
      ctx.stroke();
    });

    // Draw pills back-to-front
    projectedNodes.forEach((n) => {
      const depthNorm = Math.max(0.32, Math.min(1, (n.z + 125) / 230));
      const isHovered = n.slug === hoveredSlug;
      const fontSize = Math.round(11.5 * n.scale + 1);
      ctx.font = `600 ${fontSize}px Montserrat, sans-serif`;
      const textWidth = ctx.measureText(n.name).width;
      const pillW = textWidth + 18 * n.scale;
      const pillH = 24 * n.scale;
      const rx = n.px - pillW / 2;
      const ry = n.py - pillH / 2;

      ctx.save();
      ctx.globalAlpha = isHovered ? 1 : depthNorm;
      ctx.fillStyle = isHovered ? '#ffffff' : (n.z > 20 ? '#e8e8e8' : '#262626');
      ctx.strokeStyle = isHovered ? '#ffffff' : 'rgba(255,255,255,0.28)';
      ctx.lineWidth = 1;

      roundRect(ctx, rx, ry, pillW, pillH, 8 * n.scale);
      ctx.fill();
      ctx.stroke();

      ctx.fillStyle = isHovered || n.z > 20 ? '#090909' : '#ffffff';
      ctx.textAlign = 'center';
      ctx.textBaseline = 'middle';
      ctx.fillText(n.name, n.px, n.py + 0.5);
      ctx.restore();
    });

    if (!reducedMotion) {
      requestAnimationFrame(render);
    }
  };

  render();
}

/**
 * Subtle rotating 3D gyroscope rings behind the About Identity Card
 */
function initAbout3DTorus(reducedMotion) {
  const canvas = document.getElementById('about-3d-canvas');
  if (!canvas) return;
  const ctx = canvas.getContext('2d');

  const resize = () => {
    const dpr = Math.min(window.devicePixelRatio || 1, 2);
    const rect = canvas.getBoundingClientRect();
    canvas.width = Math.max(1, Math.round(rect.width * dpr));
    canvas.height = Math.max(1, Math.round(rect.height * dpr));
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
  };
  resize();
  window.addEventListener('resize', resize);

  let angle = 0;

  const drawRing3D = (w, h, radius, tiltX, tiltY, stroke, lw) => {
    const steps = 64;
    ctx.strokeStyle = stroke;
    ctx.lineWidth = lw;
    ctx.beginPath();
    for (let i = 0; i <= steps; i += 1) {
      const a = (i / steps) * Math.PI * 2;
      const x = Math.cos(a) * radius;
      const y = Math.sin(a) * radius;
      const z = 0;

      const x1 = x * Math.cos(tiltY) - z * Math.sin(tiltY);
      const z1 = x * Math.sin(tiltY) + z * Math.cos(tiltY);
      const y2 = y * Math.cos(tiltX) - z1 * Math.sin(tiltX);
      const z2 = y * Math.sin(tiltX) + z1 * Math.cos(tiltX);

      const scale = 360 / (360 + z2);
      const px = w / 2 + x1 * scale;
      const py = h / 2 + y2 * scale;
      if (i === 0) ctx.moveTo(px, py);
      else ctx.lineTo(px, py);
    }
    ctx.stroke();
  };

  const render = () => {
    const rect = canvas.getBoundingClientRect();
    const w = rect.width;
    const h = rect.height;
    ctx.clearRect(0, 0, w, h);

    if (!reducedMotion) {
      angle += 0.008;
    }

    drawRing3D(w, h, 148, 0.9 + Math.sin(angle) * 0.25, angle * 0.8, 'rgba(9, 9, 9, 0.16)', 16);
    drawRing3D(w, h, 128, -0.7 + Math.cos(angle * 0.8) * 0.2, -angle * 0.6, 'rgba(184, 184, 184, 0.55)', 6);

    if (!reducedMotion) {
      requestAnimationFrame(render);
    }
  };

  render();
}

function roundRect(ctx, x, y, w, h, r) {
  const radius = Math.min(r, w / 2, h / 2);
  ctx.beginPath();
  ctx.moveTo(x + radius, y);
  ctx.arcTo(x + w, y, x + w, y + h, radius);
  ctx.arcTo(x + w, y + h, x, y + h, radius);
  ctx.arcTo(x, y + h, x, y, radius);
  ctx.arcTo(x, y, x + w, y, radius);
  ctx.closePath();
}
