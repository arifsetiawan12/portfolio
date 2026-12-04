import { useEffect } from 'react';
import { initPortfolioInteractions } from './portfolio-3d.js';

const email = 'arifsetiawanarif3073@gmail.com';
const whatsapp = 'https://wa.me/6282384996112';
const avatar = '/assets/img/avatar.png';
const cv = '/assets/cv/CV_Arif_Setiawan.pdf';
const cvFilename = 'CV_Arif_Setiawan_IT_Development.pdf';

const skills = [
  { slug: 'php', name: 'PHP', cat: 'backend', logo: '/assets/img/skills/php.png', desc: 'Pengembangan aplikasi web server-side, OOP, autentikasi, pemrosesan form, dan integrasi database.' },
  { slug: 'java', name: 'Java', cat: 'backend', logo: '/assets/img/skills/java.png', desc: 'Pemrograman berorientasi objek (OOP), struktur data, logika backend, serta pengembangan aplikasi.' },
  { slug: 'react', name: 'React / React Native', cat: 'frontend', logo: '/assets/img/skills/react.png', desc: 'Membangun antarmuka komponen interaktif untuk aplikasi web dan mobile modern berbasis JavaScript.' },
  { slug: 'laravel', name: 'Laravel', cat: 'backend', logo: '/assets/img/skills/laravel.png', desc: 'Arsitektur MVC, Eloquent ORM, Blade templating, Migration, Middleware, dan sistem web terstruktur.' },
  { slug: 'docker', name: 'Docker', cat: 'tools', logo: '/assets/img/skills/docker.png', desc: 'Containerization environment pengembangan dan deployment aplikasi agar konsisten di berbagai mesin.' },
  { slug: 'mysql', name: 'MySQL', cat: 'backend', logo: '/assets/img/skills/mysql.jpg', desc: 'Perancangan skema database relasional, normalisasi tabel, query kompleks, dan integritas data.' },
  { slug: 'github', name: 'GitHub', cat: 'tools', logo: '/assets/img/skills/github.png', desc: 'Version control dengan Git, pengelolaan repository, branching workflow, dan kolaborasi tim.' },
  { slug: 'rest-api', name: 'REST API & JSON', cat: 'tools', logo: '/assets/img/skills/rest-api.jpg', desc: 'Perancangan endpoint RESTful, pertukaran data JSON, autentikasi token, dan integrasi client-server.' },
  { slug: 'tailwind', name: 'Tailwind CSS', cat: 'frontend', logo: '/assets/img/skills/tailwind.jpg', desc: 'Pembuatan UI modern dan responsif secara cepat dengan utility-first CSS yang konsisten.' },
];

const projects = [
  {
    num: '01', title: 'Arsip Digital Kejaksaan Negeri Kota Sawahlunto', cat: 'web', catLabel: 'Sistem Informasi · Web',
    image: '/assets/img/projects/arsip-kejari.jpg',
    summary: 'Sistem informasi kearsipan digital untuk mengelola, menelusuri, dan mengamankan dokumen perkara serta administrasi secara cepat dan terstruktur.',
    tags: ['PHP', 'Laravel', 'MySQL', 'Kearsipan'],
    points: ['Pencarian cepat berdasarkan nomor perkara atau nama dokumen.', 'Klasifikasi kategori arsip (Pidum, Pidsus, Intelijen, Umum).', 'Statistik total arsip, arsip bulanan, dan panel dokumen terbaru.'],
  },
  {
    num: '02', title: 'Corndog Website', cat: 'web', catLabel: 'Website Kuliner · Web',
    image: '/assets/img/projects/corndog-web.jpg',
    summary: 'Website pemesanan dan katalog produk CornDogKu yang menampilkan menu Original, Mozzarella, dan Jumbo Spicy lengkap dengan alur pesan langsung.',
    tags: ['HTML5', 'CSS3', 'JavaScript', 'Web UI'],
    points: ['Halaman landing ceria dengan hierarki menu dan harga yang jelas.', 'Katalog varian produk unggulan (Original, Mozzarella, Jumbo Spicy).', 'Tombol aksi pemesanan cepat dan navigasi lokasi/promo.'],
  },
  {
    num: '03', title: 'Aplikasi Mobile Pemesanan Tiket Wahana', cat: 'mobile', catLabel: 'Mobile App UI',
    image: '/assets/img/projects/tiket-wahana-mobile.jpg',
    summary: 'Aplikasi mobile untuk pencarian wahana, promo tiket terusan, pemilihan kategori (Air, Ekstrem, Keluarga), dan pemesanan tiket masuk.',
    tags: ['Mobile UI', 'Ticketing', 'E-Ticket', 'UX Flow'],
    points: ['Pencarian wahana & filter kategori Air, Ekstrem, dan Keluarga.', 'Kartu promo tiket terusan semua wahana dengan harga transparan.', 'Daftar wahana populer beserta rating pengunjung dan tarif tiket.'],
  },
  {
    num: '04', title: 'Aplikasi Mobile Pemesanan Tiket Konser', cat: 'mobile', catLabel: 'Mobile App UI',
    image: '/assets/img/projects/tiket-konser-mobile.jpg',
    summary: 'Aplikasi mobile pemesanan tiket festival musik & konser dengan tampilan tiket digital interaktif, status kuota terjual, dan jadwal konser terdekat.',
    tags: ['Mobile UI', 'Event Ticket', 'Dark Mode', 'UX'],
    points: ['Kartu tiket festival 3D modern dengan indikator persentase terjual.', 'Daftar konser terdekat lintas kota (Sawahlunto, Padang, Bukittinggi).', 'Navigasi bawah untuk Beranda, Tiket, Favorit, dan Profil pengguna.'],
  },
  {
    num: '05', title: 'Rental Mobil Website', cat: 'web', catLabel: 'Website Booking · Web',
    image: '/assets/img/projects/rental-mobil-web.jpg',
    summary: 'Platform web RentalGo untuk penyewaan mobil dengan form pencarian tanggal ambil/kembali, lokasi jemput, dan daftar armada beserta tarif harian.',
    tags: ['PHP', 'Laravel', 'MySQL', 'Booking'],
    points: ['Form pencarian cepat berdasarkan lokasi jemput, tanggal, dan tipe mobil.', 'Etalase armada (Daihatsu Xenia, Honda Brio) lengkap dengan spesifikasi.', 'Opsi sewa dengan atau tanpa sopir dengan harga harian transparan.'],
  },
];

function Arrow() {
  return <svg className="stage-arrow" viewBox="0 0 80 14" fill="none" aria-hidden="true"><rect x="0" y="5.5" width="70" height="3" fill="currentColor" /><polygon points="69,1 80,7 69,13" fill="currentColor" /></svg>;
}

function Heading({ eyebrow, first, second, children }) {
  return (
    <div>
      <p className="stage-eyebrow">{eyebrow}</p>
      <h1 className="stage-title">
        <span className="stage-title-line stage-title-line--arrow"><span>{first}</span><Arrow /></span>
        {second && <span className="stage-title-line">{second}</span>}
      </h1>
      {children && <p className="stage-desc">{children}</p>}
    </div>
  );
}

function Header({ home = false }) {
  const links = [
    ['Home', '/'], ['Skills', '/skills'], ['Projects', '/projects'],
    ['Certificates', '/certificates'], ['Attachments', '/work-attachments'], ['About', '/about'],
  ];
  const path = window.location.pathname.replace(/\/$/, '') || '/';
  return (
    <>
      <header className={`top-strip${home ? '' : ' top-strip--subpage'}`}>
        <a href="/" className="brand-identity" aria-label="Beranda Arif Setiawan">
          <img className="brand-avatar" src={avatar} alt="Foto profil Arif Setiawan" width="39" height="39" />
          <div className="brand-meta"><span className="brand-handle">Arif Setiawan</span><span className="brand-subtitle">IT Development</span></div>
        </a>
        <nav className="main-nav" aria-label="Navigasi utama">
          <ul className="nav-list">
            {links.map(([label, href]) => <li key={href}><a href={href} className={`nav-link${path === href || (href === '/projects' && path === '/portfolio') ? ' is-active' : ''}`}>{label}</a></li>)}
          </ul>
        </nav>
        <div className="top-actions">
          <a href={`mailto:${email}`} className="btn-outline" id="header-cta">Hire Me</a>
          <button type="button" className="nav-toggle" id="nav-toggle" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="mobile-menu">
            <span className="nav-toggle-bar"></span><span className="nav-toggle-bar"></span><span className="nav-toggle-bar"></span>
          </button>
        </div>
      </header>
      <div className="mobile-menu" id="mobile-menu" hidden>
        <ul className="mobile-nav-list">
          {links.map(([label, href]) => <li key={href}><a href={href} className={`nav-link${path === href ? ' is-active' : ''}`}>{label}</a></li>)}
        </ul>
        <a href={`mailto:${email}`} className="btn-outline mobile-cta">Hire Me</a>
      </div>
    </>
  );
}

function Footer({ home = false }) {
  return (
    <footer className={`bottom-strip${home ? '' : ' bottom-strip--subpage'}`}>
      {home ? (
        <>
          <span className="bottom-label bottom-label--left">CONTACT:</span>
          <a id="bottom-pill" href={`mailto:${email}`} className="pill-outline">{email}</a>
          <a href={whatsapp} target="_blank" rel="noopener noreferrer" className="pill-outline pill-outline--whatsapp">WhatsApp: 0823 8499 6112</a>
          <span className="bottom-label bottom-label--right">DEVELOPER:</span>
        </>
      ) : (
        <>
          <span className="bottom-label">CONTACT:</span>
          <a href={`mailto:${email}`} className="pill-outline">{email}</a>
          <a href={whatsapp} target="_blank" rel="noopener noreferrer" className="pill-outline">WhatsApp: 0823 8499 6112</a>
          <div className="bottom-socials">
            <span className="bottom-label">DEVELOPER:</span>
            <a href="https://github.com/arifsetiawan12" target="_blank" rel="noopener noreferrer" className="bottom-social-link">GitHub</a>
            <a href="https://linkedin.com/in/setiawan-arif-577215423" target="_blank" rel="noopener noreferrer" className="bottom-social-link">LinkedIn</a>
          </div>
        </>
      )}
    </footer>
  );
}

function Shell({ children, home = false }) {
  return (
    <main className={`hero-page${home ? '' : ' hero-page--subpage'}`}>
      <div className="page-silk" aria-hidden="true"></div>
      <span className="deco-ring deco-ring--top-left" aria-hidden="true"></span>
      <span className="deco-ring deco-ring--right" aria-hidden="true"></span>
      <span className="deco-ring deco-ring--bottom" aria-hidden="true"></span>
      <section className={`outer-frame${home ? '' : ' outer-frame--subpage'}`} aria-label="Portfolio Arif Setiawan">
        <div className={`inner-panel${home ? '' : ' inner-panel--subpage'}`}>
          <Header home={home} />
          {home ? children : <div className="light-card light-card--subpage"><div className="light-card-bg" aria-hidden="true"></div><div className="subpage-content">{children}</div></div>}
          <Footer home={home} />
        </div>
      </section>
    </main>
  );
}

function Home() {
  return (
    <Shell home>
      <div className="light-card">
        <div className="light-card-bg" aria-hidden="true"></div>
        <div className="hero-text-col">
          <p className="hero-eyebrow">Open to Work · Fresh Graduate</p>
          <h1 className="hero-title">
            <span className="hero-title-line hero-title-line--arrow"><span>Halo, Saya</span><svg className="hero-arrow" viewBox="0 0 80 14" fill="none" aria-hidden="true"><rect x="0" y="5.5" width="70" height="3" fill="currentColor" /><polygon points="69,1 80,7 69,13" fill="currentColor" /></svg></span>
            <span className="hero-title-line">Arif Setiawan</span>
            <span className="hero-title-line">IT Development</span>
          </h1>
          <p className="hero-desc">Lulusan Sistem Informasi yang membangun aplikasi web dengan PHP, Laravel, dan MySQL. Teliti, analitis, dan cepat belajar.</p>
          <div className="hero-actions"><a href="/projects" className="btn-primary">Lihat Proyek</a><a href={cv} className="link-secondary" download={cvFilename}>Download CV</a></div>
        </div>
        <ul className="hero-info-list" aria-label="Ringkasan profil">
          <li className="hero-info-item"><span className="info-bullet" aria-hidden="true"></span><span className="info-text"><span>Kota Bogor</span></span></li>
          <li className="hero-info-item"><span className="info-bullet" aria-hidden="true"></span><span className="info-text"><span>S1 Sistem</span><span>Informasi</span></span></li>
        </ul>
        <div className="hero-ring" aria-hidden="true"></div>
        <div className="hero-photo-wrap"><img className="hero-photo" src="/assets/img/arif-setiawan-graduation.webp" alt="Arif Setiawan mengenakan toga saat wisuda" width="330" height="484" /></div>
        <div className="hero-glass-split" aria-hidden="true"></div>
        <div className="name-tag"><img className="name-tag-avatar" src={avatar} alt="Avatar Arif Setiawan" width="40" height="40" /><div className="name-tag-text"><span className="name-tag-name">Arif Setiawan</span><span className="name-tag-role">(IT Development)</span></div></div>
      </div>
    </Shell>
  );
}

function About() {
  return (
    <Shell>
      <div className="stage-grid">
        <div>
          <Heading eyebrow="Profile · S1 Sistem Informasi" first="Tentang" second="Arif Setiawan">
            Saya lulusan <strong>S1 Sistem Informasi Universitas Jayanusa</strong> di <strong>Kota Padang</strong>, berasal dari <strong>Sawahlunto, Sumatera Barat</strong>, dan saat ini berdomisili di <strong>Kota Bogor</strong>. Saya berfokus membangun aplikasi web menggunakan <strong>PHP, Laravel, dan MySQL</strong>, serta memiliki pengalaman magang selama <strong>3 bulan di bidang IT dan administrasi</strong>.
          </Heading>
          <div className="hero-actions" style={{ marginTop: 22, display: 'flex', alignItems: 'center', gap: 24, flexWrap: 'wrap' }}>
            <a href={cv} className="btn-primary" download={cvFilename}>Download CV</a>
            <a href={`mailto:${email}`} className="link-secondary">Hubungi via Email →</a>
          </div>
        </div>
        <div className="about-id-stage">
          <canvas id="about-3d-canvas" className="about-3d-backdrop" aria-hidden="true"></canvas>
          <article className="id-card-3d" data-flip-card data-tilt-3d data-tilt-max="12">
            <div className="id-face"><div className="tilt-glare" aria-hidden="true"></div><div className="id-avatar-ring depth-35"><img src={avatar} alt="Foto Arif Setiawan" width="84" height="84" /></div><h2 className="id-name depth-20">Arif Setiawan</h2><p className="id-role depth-10">IT Development</p><span className="id-badge depth-20">Kota Bogor</span><button type="button" className="flip-btn flip-btn--light depth-35" data-flip-trigger>Balik Kartu Kontak ↻</button></div>
            <div className="id-face id-face--back"><div><span className="id-badge">Open to Work</span><h2 className="id-name" style={{ marginTop: 10 }}>Terhubung Dengan Saya</h2></div><div className="id-contact-list"><a href={`mailto:${email}`} className="id-contact-link">✉ {email}</a><a href={whatsapp} target="_blank" rel="noopener noreferrer" className="id-contact-link">WhatsApp: 0823 8499 6112</a><a href="https://github.com/arifsetiawan12" target="_blank" rel="noopener noreferrer" className="id-contact-link">⌘ github.com/arifsetiawan12</a><a href="https://linkedin.com/in/setiawan-arif-577215423" target="_blank" rel="noopener noreferrer" className="id-contact-link">in linkedin.com/in/setiawan-arif-577215423</a></div><button type="button" className="flip-btn flip-btn--light" data-flip-trigger>Lihat Profil ↺</button></div>
          </article>
        </div>
      </div>
      <div className="about-pillars scene-3d">
        {[['S1', 'Sistem Informasi'], ['3 Bulan', 'Pengalaman Magang IT'], ['PHP / Laravel', 'Stack Pengembangan Utama'], ['Open', 'Siap Kerja & Kolaborasi']].map(([value, label]) => <div className="pillar-card-3d" data-tilt-3d data-tilt-max="10" key={label}><div className="tilt-glare" aria-hidden="true"></div><span className="pillar-value depth-20">{value}</span><span className="pillar-label depth-10">{label}</span></div>)}
      </div>
      <div className="timeline-grid-3d scene-3d">
        <article className="timeline-card-3d" data-tilt-3d data-tilt-max="8"><div className="tilt-glare" aria-hidden="true"></div><span className="timeline-badge depth-20">PENDIDIKAN</span><h2 className="timeline-title depth-35">S1 Sistem Informasi</h2><p className="timeline-meta depth-10">Universitas Jayanusa · Kota Padang</p><p className="timeline-desc depth-10">Menempuh pendidikan Sarjana Sistem Informasi dengan bekal pengembangan aplikasi web dan pengelolaan basis data.</p></article>
        <article className="timeline-card-3d" data-tilt-3d data-tilt-max="8"><div className="tilt-glare" aria-hidden="true"></div><span className="timeline-badge depth-20">PENGALAMAN</span><h2 className="timeline-title depth-35">Staf Magang – IT &amp; Administrasi</h2><p className="timeline-meta depth-10">UPTD Taman Budaya Sumatera Barat · 3 Bulan</p><p className="timeline-desc depth-10">Mendukung sistem web dan pengelolaan data administrasi, melakukan penyiapan serta pemecahan masalah PC, membantu dukungan digital untuk kegiatan, dan berkoordinasi dengan tim.</p></article>
      </div>
    </Shell>
  );
}

function Skills() {
  return (
    <Shell>
      <div className="stage-grid">
        <div>
          <Heading eyebrow="Tech Stack · 9 Keahlian Utama" first="Keahlian" second="Utama & Tools">Teknologi yang saya gunakan dalam membangun aplikasi web, mobile, dan API. Putar bola 3D di sebelah kanan dan klik node teknologi untuk menyorot kartunya.</Heading>
          <div className="filter-bar" data-filter-group=".skill-card-3d" role="group" aria-label="Filter kategori keahlian">
            <button type="button" className="filter-pill is-active" data-filter="all">Semua (9)</button><button type="button" className="filter-pill" data-filter="backend">Backend &amp; DB</button><button type="button" className="filter-pill" data-filter="frontend">Frontend &amp; UI</button><button type="button" className="filter-pill" data-filter="tools">Tools &amp; API</button>
          </div>
        </div>
        <div className="orb-stage" aria-label="Visualisasi 3D interaktif tech stack"><div className="orb-ring-deco" aria-hidden="true"></div><canvas id="skills-3d-canvas" className="canvas-3d"></canvas><span className="orb-caption">Drag untuk putar 3D · Klik node</span></div>
      </div>
      <div className="cards-grid-3d scene-3d">
        {skills.map((skill) => <article className="skill-card-3d" data-tilt-3d data-tilt-max="10" data-skill={skill.slug} data-category={skill.cat} key={skill.slug}><div className="tilt-glare" aria-hidden="true"></div><div className="skill-card-top depth-20"><span className="skill-cube-badge"><img src={skill.logo} alt={`Logo ${skill.name}`} className="skill-logo-img" width="46" height="46" loading="lazy" /></span></div><h2 className="skill-card-title depth-35">{skill.name}</h2><p className="skill-card-desc depth-10">{skill.desc}</p></article>)}
      </div>
    </Shell>
  );
}

function Projects() {
  return (
    <Shell>
      <div className="stage-grid">
        <div>
          <Heading eyebrow="Portfolio Karya · 5 Proyek Nyata" first="Proyek" second="Yang Pernah Dibuat">Menampilkan 5 aplikasi web dan mobile yang pernah saya bangun. Klik tombol <strong>Perbesar</strong> pada gambar untuk melihat tampilan penuh, atau klik kartu untuk membalik detailnya secara 3D.</Heading>
          <div className="filter-bar" data-filter-group=".project-flip-wrap" role="group" aria-label="Filter kategori proyek"><button type="button" className="filter-pill is-active" data-filter="all">Semua (5)</button><button type="button" className="filter-pill" data-filter="web">Website (3)</button><button type="button" className="filter-pill" data-filter="mobile">Aplikasi Mobile (2)</button></div>
        </div>
        <div className="iso-stage scene-3d" aria-hidden="true"><div className="iso-device" data-tilt-3d data-tilt-max="14" data-tilt-base-rx="12" data-tilt-base-ry="-14"><div className="tilt-glare"></div><div className="iso-float-ring"></div><div className="iso-topbar"><span className="iso-dot"></span><span className="iso-dot"></span><span className="iso-dot"></span></div><div className="iso-screen-card"><img src={projects[0].image} alt="" className="iso-screen-img" /></div><div className="iso-float-chip">5 Real Projects · Web &amp; Mobile</div></div></div>
      </div>
      <div className="cards-grid-3d">
        {projects.map((project) => <div className="project-flip-wrap" data-category={project.cat} key={project.num}>
          <article className="project-card-3d" data-flip-card data-tilt-3d data-tilt-max="7">
            <div className="project-face project-face--front"><div className="tilt-glare" aria-hidden="true"></div><div className={`project-preview-3d${project.cat === 'mobile' ? ' project-preview-3d--mobile' : ''} depth-20`}><span className="project-cat-badge">{project.num} · {project.catLabel}</span>{project.cat === 'mobile' ? <div className="project-phone-frame"><img src={project.image} alt={`Screenshot ${project.title}`} className="project-preview-img" loading="lazy" /></div> : <img src={project.image} alt={`Screenshot ${project.title}`} className="project-preview-img" loading="lazy" />}<button type="button" className="project-zoom-btn" data-zoom-src={project.image} data-zoom-title={project.title}>Perbesar ⤢</button></div><h2 className="project-title depth-35">{project.title}</h2><p className="project-summary depth-10">{project.summary}</p><div className="project-tags depth-20">{project.tags.map((tag) => <span className="project-tag" key={tag}>{tag}</span>)}</div><div className="project-footer-row depth-20"><span style={{ fontSize: 11.5, fontWeight: 600, color: '#4a4a4a' }}>Klik kartu</span><button type="button" className="flip-btn" data-flip-trigger>Detail 3D ↻</button></div></div>
            <div className="project-face project-face--back"><span className="project-cat-badge" style={{ position: 'static', alignSelf: 'flex-start' }}>{project.num} · Fitur Utama</span><h2 className="project-title" style={{ color: '#fff' }}>{project.title}</h2><ul className="project-back-list">{project.points.map((point) => <li key={point}>{point}</li>)}</ul><div className="project-back-actions"><button type="button" className="flip-btn" data-zoom-src={project.image} data-zoom-title={project.title}>Lihat Gambar ⤢</button><button type="button" className="flip-btn flip-btn--light" data-flip-trigger>Kembali ↺</button></div></div>
          </article>
        </div>)}
      </div>
      <div className="project-lightbox" id="project-lightbox" role="dialog" aria-modal="true" aria-labelledby="lightbox-title" hidden><div className="project-lightbox-dialog"><div className="project-lightbox-header"><h2 className="project-lightbox-title" id="lightbox-title">Preview Proyek</h2><button type="button" className="project-lightbox-close" id="lightbox-close">Tutup ✕</button></div><img alt="" className="project-lightbox-img" id="lightbox-img" /></div></div>
    </Shell>
  );
}

function Certificates() {
  const items = [
    { image: '/assets/certificates/oracle-java-fundamentals.jpeg', alt: 'Oracle Certified Foundations Associate Java', title: 'Java Fundamentals', desc: 'Penghargaan penyelesaian kursus Oracle Academy untuk ARIF SETIAWAN.', date: '21 Juli 2023', pdf: '/assets/certificates/Oracle-Java-Fundamentals.pdf' },
    { image: '/assets/certificates/oracle-java-programming.jpeg', alt: 'Logo Oracle Academy untuk sertifikat Java Programming', title: 'Java Programming', desc: 'Award of Course Completion Oracle Academy untuk penyelesaian seluruh coursework.', date: '1 Februari 2024', pdf: '/assets/certificates/Oracle-Java-Programming.pdf' },
  ];
  return <Shell><div className="stage-grid"><Heading eyebrow="Certification · Professional Achievements" first="Certificates" second="Sertifikasi & Pencapaian">Koleksi sertifikat, pelatihan, dan pencapaian profesional yang mendukung kompetensi saya.</Heading><div className="iso-stage scene-3d" aria-hidden="true"><div className="iso-device" data-tilt-3d data-tilt-max="14" data-tilt-base-rx="12" data-tilt-base-ry="-14"><div className="tilt-glare"></div><div className="iso-float-ring"></div><div className="iso-topbar"><span className="iso-dot"></span><span className="iso-dot"></span><span className="iso-dot"></span></div><div className="iso-screen-card" style={{ display: 'grid', placeItems: 'center', minHeight: 220 }}><img src="/assets/certificates/certificate-badge.jpeg" alt="" width="180" height="180" style={{ width: 'min(100%, 180px)', height: 'auto', objectFit: 'contain' }} /></div></div></div></div><div className="cards-grid-3d scene-3d">{items.map((item) => <article className="skill-card-3d" data-tilt-3d data-tilt-max="10" key={item.title}><div className="tilt-glare" aria-hidden="true"></div><div className="skill-card-top depth-20"><span className="skill-cube-badge"><img src={item.image} alt={item.alt} className="skill-logo-img" width="46" height="46" /></span><span className="skill-level-pill">Oracle Academy</span></div><h2 className="skill-card-title depth-35">{item.title}</h2><p className="skill-card-desc depth-10">{item.desc}</p><p className="project-summary" style={{ marginTop: 14 }}>Diterbitkan {item.date}</p><a href={item.pdf} target="_blank" rel="noopener noreferrer" className="filter-pill" style={{ display: 'inline-flex', marginTop: 10, textDecoration: 'none' }}>Lihat Sertifikat ↗</a></article>)}</div></Shell>;
}

function Attachments() {
  const gallery = [
    ['/assets/experience/internship-at-taman-budaya.jpeg', 'Arif Setiawan di area UPTD Taman Budaya Sumatera Barat', 'UPTD Taman Budaya', 'Dokumentasi di lingkungan tempat magang.'],
    ['/assets/experience/internship-with-team.jpeg', 'Arif Setiawan bersama staf UPTD Taman Budaya Sumatera Barat', 'Bersama Tim', 'Dokumentasi bersama staf UPTD Taman Budaya Sumatera Barat.'],
    ['/assets/experience/internship-office-operations.jpeg', 'Arif Setiawan membantu kegiatan operasional kantor', 'Dukungan Operasional', 'Dokumentasi kegiatan dan dukungan operasional kantor.'],
  ];
  return <Shell><div className="stage-grid"><div><Heading eyebrow="Career Documents · Internship" first="Attachments">Ringkasan pengalaman magang dan CV sebagai dokumen pendukung untuk keperluan kerja.</Heading><a href={cv} className="btn-primary" download={cvFilename}>Download CV</a></div><div className="iso-stage scene-3d" aria-hidden="true"><div className="iso-device" data-tilt-3d data-tilt-max="12"><div className="tilt-glare"></div><div className="iso-float-ring"></div><div className="iso-topbar"><span className="iso-dot"></span><span className="iso-dot"></span><span className="iso-dot"></span></div><div className="iso-screen-card" style={{ display: 'grid', placeItems: 'center', minHeight: 220 }}><span className="pillar-value">IT &amp; Administrasi</span></div></div></div></div><div className="cards-grid-3d scene-3d"><article className="skill-card-3d" data-tilt-3d data-tilt-max="10"><div className="tilt-glare" aria-hidden="true"></div><div className="skill-card-top depth-20"><span className="skill-level-pill">3 Bulan</span><span className="skill-level-pill">Pengalaman Magang</span></div><h2 className="skill-card-title depth-35">Staf Magang – IT &amp; Administrasi</h2><p className="skill-card-desc depth-10">UPTD Taman Budaya Sumatera Barat</p><p className="project-summary" style={{ marginTop: 14 }}>Merancang dan mengembangkan sistem berbasis web, mengelola data administrasi, menyiapkan serta melakukan troubleshooting dasar PC, dan membantu dukungan digital untuk kegiatan instansi.</p></article><article className="skill-card-3d" data-tilt-3d data-tilt-max="10"><div className="tilt-glare" aria-hidden="true"></div><div className="skill-card-top depth-20"><span className="skill-level-pill">Dokumen Pendukung</span></div><h2 className="skill-card-title depth-35">Curriculum Vitae</h2><p className="skill-card-desc depth-10">CV berisi profil, pendidikan, keahlian, pengalaman magang, serta sertifikasi.</p><a href={cv} target="_blank" rel="noopener noreferrer" className="filter-pill" style={{ display: 'inline-flex', marginTop: 14, textDecoration: 'none' }}>Buka CV ↗</a></article></div><section aria-labelledby="internship-gallery-title" style={{ marginTop: 42 }}><p className="stage-eyebrow">Internship Gallery</p><h2 id="internship-gallery-title" className="stage-title" style={{ fontSize: 'clamp(28px, 4vw, 42px)' }}>Dokumentasi Magang</h2><div className="cards-grid-3d scene-3d">{gallery.map(([image, alt, title, desc]) => <article className="skill-card-3d" data-tilt-3d data-tilt-max="8" key={title}><div className="tilt-glare" aria-hidden="true"></div><img src={image} alt={alt} loading="lazy" style={{ display: 'block', width: '100%', aspectRatio: '3/4', objectFit: 'cover', borderRadius: 14 }} /><h3 className="skill-card-title depth-35" style={{ marginTop: 18 }}>{title}</h3><p className="skill-card-desc depth-10">{desc}</p></article>)}</div></section></Shell>;
}

function Contact() {
  return <Shell><div className="stage-grid"><Heading eyebrow="Contact" first="Mari bekerja sama" second="Hubungi Saya">Terbuka untuk kesempatan kerja dan kolaborasi.</Heading><div className="contact-grid"><div className="glass contact-list"><div><span>Arif Setiawan</span></div><div><a href={whatsapp} target="_blank" rel="noopener noreferrer">WhatsApp: 0823 8499 6112</a></div><div><a href={`mailto:${email}`}>{email}</a></div><div><span>Kota Bogor</span></div></div></div></div></Shell>;
}

function SimplePage({ type }) {
  const content = {
    services: { title: 'Apa yang saya kerjakan', subtitle: 'Layanan yang dapat saya bantu.', cards: [['Desain UI', 'Tampilan antarmuka yang bersih dan mudah dipakai.'], ['Pengembangan Web', 'Website responsif dan dinamis.'], ['Web Responsif', 'Nyaman dibuka di HP maupun desktop.'], ['Database & API', 'Struktur data rapi dan terintegrasi.']] },
    education: { title: 'Pendidikan', subtitle: 'Riwayat pendidikan saya.', cards: [['S1 Sistem Informasi', 'Universitas Jayanusa · Kota Padang']] },
    experience: { title: 'Pengalaman', subtitle: 'Perjalanan karier saya.', cards: [['Staf Magang – IT & Administrasi', 'UPTD Taman Budaya Sumatera Barat · 3 Bulan']] },
  }[type];
  return <Shell><div><p className="stage-eyebrow">{content.subtitle}</p><h1 className="stage-title">{content.title}</h1></div><div className="cards-grid-3d">{content.cards.map(([title, desc]) => <article className="skill-card-3d" key={title}><h2 className="skill-card-title">{title}</h2><p className="skill-card-desc">{desc}</p></article>)}</div></Shell>;
}

function NotFound() {
  return <Shell><div><p className="stage-eyebrow">404</p><h1 className="stage-title">Halaman tidak ditemukan</h1><a className="btn-primary" href="/">Kembali ke Beranda</a></div></Shell>;
}

export default function App() {
  useEffect(() => {
    initPortfolioInteractions();
  }, []);

  const path = window.location.pathname.replace(/\/+$/, '') || '/';
  if (path === '/') return <Home />;
  if (path === '/about') return <About />;
  if (path === '/skills') return <Skills />;
  if (path === '/projects' || path === '/portfolio') return <Projects />;
  if (path === '/certificates') return <Certificates />;
  if (path === '/work-attachments') return <Attachments />;
  if (path === '/contact') return <Contact />;
  if (path === '/services' || path === '/education' || path === '/experience') return <SimplePage type={path.slice(1)} />;
  return <NotFound />;
}
