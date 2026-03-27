// --------------------------------------------------------------
// TEMPLATE DEFINITIONS (12 enhanced, robust designs)
// --------------------------------------------------------------
const TEMPLATES = [];

function makePlaceholderSVG(color, text, w = 400, h = 300) {
  return `data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='${w}' height='${h}' viewBox='0 0 ${w} ${h}'%3E%3Crect width='100%25' height='100%25' fill='${encodeURIComponent(color)}'/%3E%3Ctext x='50%25' y='50%25' dominant-baseline='middle' text-anchor='middle' font-family='sans-serif' font-size='24' fill='white'%3E${encodeURIComponent(text)}%3C/text%3E%3C/svg%3E`;
}

// ==================== 1. Portfolio Vivid ====================
TEMPLATES.push({
  name: "Portfolio Vivid",
  category: "Professional",
  previewImg: "https://picsum.photos/id/20/400/260",
  files: {
    "index.html": `<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Portfolio | Jordan Chen</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header>
    <nav class="navbar">
      <div class="logo">JC.</div>
      <button class="menu-toggle" id="menuToggle">☰</button>
      <ul class="nav-links" id="navLinks">
        <li><a href="#home">Home</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#work">Work</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <section id="home" class="hero">
      <div class="hero-content">
        <h1>I'm Jordan Chen</h1>
        <p>Creative Developer & UI Designer</p>
        <a href="#work" class="btn-primary">View Work</a>
      </div>
    </section>

    <section id="about" class="about">
      <div class="container">
        <h2>About Me</h2>
        <div class="about-grid">
          <div class="about-text">
            <p>I'm a front-end developer with 5+ years of experience crafting beautiful, responsive websites. I specialize in turning ideas into pixel-perfect, interactive experiences.</p>
            <p>Skills: HTML5, CSS3, JavaScript, React, Figma, Responsive Design.</p>
          </div>
          <div class="about-image">
            <img src="assets/img/avatar.svg" alt="Profile">
          </div>
        </div>
      </div>
    </section>

    <section id="work" class="work">
      <div class="container">
        <h2>Selected Work</h2>
        <div class="work-grid">
          <div class="work-card">
            <img src="assets/img/proj1.svg" alt="Project 1">
            <h3>Eco App</h3>
            <p>Mobile app design for sustainable living.</p>
          </div>
          <div class="work-card">
            <img src="assets/img/proj2.svg" alt="Project 2">
            <h3>Studio Brand</h3>
            <p>Brand identity and website for a creative studio.</p>
          </div>
          <div class="work-card">
            <img src="assets/img/proj3.svg" alt="Project 3">
            <h3>Dashboard UI</h3>
            <p>Analytics dashboard with dark mode.</p>
          </div>
        </div>
      </div>
    </section>

    <section id="contact" class="contact">
      <div class="container">
        <h2>Let's Connect</h2>
        <form id="contactForm">
          <input type="text" placeholder="Your Name" required>
          <input type="email" placeholder="Your Email" required>
          <textarea placeholder="Your Message" rows="5" required></textarea>
          <button type="submit" class="btn-primary">Send Message</button>
          <p id="formMessage" class="form-message"></p>
        </form>
      </div>
    </section>
  </main>

  <footer>
    <p>&copy; 2025 Jordan Chen. All rights reserved.</p>
  </footer>

  <script src="js/main.js"></script>
</body>
</html>`,
    "css/style.css": `/* Reset & Base */
* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: 'Segoe UI', system-ui, sans-serif; line-height: 1.6; color: #1f2937; background: #fff; }
.container { max-width: 1200px; margin: 0 auto; padding: 0 1.5rem; }
h2 { font-size: 2.5rem; margin-bottom: 2rem; text-align: center; color: #111827; }
.btn-primary { display: inline-block; background: #2563eb; color: white; padding: 0.8rem 1.8rem; border-radius: 40px; text-decoration: none; font-weight: 600; transition: 0.3s; border: none; cursor: pointer; }
.btn-primary:hover { background: #1d4ed8; transform: translateY(-2px); }

/* Navbar */
.navbar { display: flex; justify-content: space-between; align-items: center; padding: 1rem 2rem; background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 100; }
.logo { font-size: 1.8rem; font-weight: bold; background: linear-gradient(135deg, #2563eb, #7c3aed); -webkit-background-clip: text; background-clip: text; color: transparent; }
.nav-links { display: flex; list-style: none; gap: 2rem; }
.nav-links a { text-decoration: none; color: #1f2937; font-weight: 500; transition: color 0.2s; }
.nav-links a:hover { color: #2563eb; }
.menu-toggle { display: none; background: none; border: none; font-size: 1.5rem; cursor: pointer; }

/* Hero */
.hero { height: 90vh; background: linear-gradient(135deg, #f0f9ff 0%, #e6f0fa 100%); display: flex; align-items: center; justify-content: center; text-align: center; }
.hero-content h1 { font-size: 3.5rem; margin-bottom: 1rem; color: #111827; }
.hero-content p { font-size: 1.2rem; color: #4b5563; margin-bottom: 2rem; }

/* About */
.about { padding: 5rem 0; background: #f9fafb; }
.about-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; align-items: center; }
.about-text p { margin-bottom: 1rem; color: #4b5563; }
.about-image img { width: 100%; border-radius: 20px; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1); }

/* Work */
.work { padding: 5rem 0; }
.work-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem; }
.work-card { background: white; border-radius: 1rem; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); transition: transform 0.3s; }
.work-card:hover { transform: translateY(-8px); }
.work-card img { width: 100%; height: 200px; object-fit: cover; }
.work-card h3 { padding: 1rem 1rem 0.5rem; font-size: 1.3rem; }
.work-card p { padding: 0 1rem 1rem; color: #6b7280; }

/* Contact */
.contact { padding: 5rem 0; background: #f9fafb; }
form { max-width: 600px; margin: 0 auto; display: flex; flex-direction: column; gap: 1rem; }
input, textarea { padding: 0.8rem; border: 1px solid #d1d5db; border-radius: 8px; font-family: inherit; font-size: 1rem; }
.form-message { text-align: center; margin-top: 1rem; color: #10b981; }
footer { text-align: center; padding: 2rem; background: #111827; color: white; }

/* Responsive */
@media (max-width: 768px) {
  .menu-toggle { display: block; }
  .nav-links { display: none; flex-direction: column; position: absolute; top: 70px; left: 0; width: 100%; background: white; padding: 1rem; box-shadow: 0 4px 6px rgba(0,0,0,0.1); gap: 1rem; text-align: center; }
  .nav-links.show { display: flex; }
  .about-grid { grid-template-columns: 1fr; text-align: center; }
  .hero-content h1 { font-size: 2.5rem; }
  .work-grid { grid-template-columns: 1fr; }
}`,
    "js/main.js": `// Mobile menu toggle
const menuToggle = document.getElementById('menuToggle');
const navLinks = document.getElementById('navLinks');
if (menuToggle) {
  menuToggle.addEventListener('click', () => navLinks.classList.toggle('show'));
}

// Contact form submission
const contactForm = document.getElementById('contactForm');
const formMessage = document.getElementById('formMessage');
if (contactForm) {
  contactForm.addEventListener('submit', (e) => {
    e.preventDefault();
    formMessage.textContent = 'Thanks! I\'ll get back to you soon.';
    contactForm.reset();
    setTimeout(() => formMessage.textContent = '', 3000);
  });
}`,
    "assets/img/avatar.svg": makePlaceholderSVG("#3b82f6", "JC", 300, 300),
    "assets/img/proj1.svg": makePlaceholderSVG("#10b981", "Eco App", 400, 300),
    "assets/img/proj2.svg": makePlaceholderSVG("#f59e0b", "Studio Brand", 400, 300),
    "assets/img/proj3.svg": makePlaceholderSVG("#8b5cf6", "Dashboard", 400, 300)
  }
});

// ==================== 2. Freelancer Hub ====================
TEMPLATES.push({
  name: "Freelancer Hub",
  category: "Professional",
  previewImg: "https://picsum.photos/id/26/400/260",
  files: {
    "index.html": `<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Alex Chen | Freelancer</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header>
    <div class="container header-container">
      <h1 class="logo">Alex Chen</h1>
      <nav>
        <ul>
          <li><a href="#services">Services</a></li>
          <li><a href="#portfolio">Portfolio</a></li>
          <li><a href="#contact">Contact</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <section class="hero">
    <div class="container hero-content">
      <h2>Design + Code</h2>
      <p>I build beautiful, responsive websites and applications that solve real problems.</p>
      <button id="hireBtn" class="btn-primary">Hire Me</button>
    </div>
  </section>

  <section id="services" class="services">
    <div class="container">
      <h2>What I Do</h2>
      <div class="services-grid">
        <div class="service-card">
          <div class="icon">🎨</div>
          <h3>UI/UX Design</h3>
          <p>Wireframes, prototypes, and user‑centered designs.</p>
        </div>
        <div class="service-card">
          <div class="icon">💻</div>
          <h3>Frontend Dev</h3>
          <p>HTML, CSS, JavaScript, React, and responsive layouts.</p>
        </div>
        <div class="service-card">
          <div class="icon">🚀</div>
          <h3>Performance</h3>
          <p>Optimize load times and SEO for better rankings.</p>
        </div>
      </div>
    </div>
  </section>

  <section id="portfolio" class="portfolio">
    <div class="container">
      <h2>Recent Work</h2>
      <div class="portfolio-grid">
        <div class="portfolio-item"><img src="assets/img/work1.svg" alt="Project 1"></div>
        <div class="portfolio-item"><img src="assets/img/work2.svg" alt="Project 2"></div>
        <div class="portfolio-item"><img src="assets/img/work3.svg" alt="Project 3"></div>
      </div>
    </div>
  </section>

  <section id="contact" class="contact">
    <div class="container">
      <h2>Let's Work Together</h2>
      <form id="contactForm">
        <input type="text" placeholder="Name" required>
        <input type="email" placeholder="Email" required>
        <textarea placeholder="Project details" rows="5" required></textarea>
        <button type="submit" class="btn-primary">Send</button>
        <p id="toastMsg" class="toast"></p>
      </form>
    </div>
  </section>

  <footer>
    <p>&copy; 2025 Alex Chen. Freelance developer.</p>
  </footer>
  <script src="js/main.js"></script>
</body>
</html>`,
    "css/style.css": `/* Base */
* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: 'Inter', system-ui, sans-serif; line-height: 1.5; color: #1f2937; background: #fff; }
.container { max-width: 1200px; margin: 0 auto; padding: 0 1.5rem; }
h2 { font-size: 2.2rem; margin-bottom: 2rem; text-align: center; }
.btn-primary { background: #f59e0b; color: white; border: none; padding: 0.8rem 2rem; border-radius: 40px; font-weight: bold; cursor: pointer; transition: 0.2s; font-size: 1rem; }
.btn-primary:hover { background: #d97706; transform: scale(1.02); }

/* Header */
header { background: #111827; color: white; padding: 1rem 0; position: sticky; top: 0; z-index: 10; }
.header-container { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; }
.logo { font-size: 1.8rem; font-weight: bold; }
nav ul { display: flex; list-style: none; gap: 2rem; }
nav a { color: white; text-decoration: none; font-weight: 500; }
nav a:hover { color: #f59e0b; }

/* Hero */
.hero { background: linear-gradient(135deg, #1f2937, #111827); color: white; text-align: center; padding: 6rem 0; }
.hero h2 { font-size: 3rem; margin-bottom: 1rem; color: white; }
.hero p { font-size: 1.2rem; max-width: 600px; margin: 0 auto 2rem; opacity: 0.9; }

/* Services */
.services { padding: 5rem 0; background: #f9fafb; }
.services-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem; text-align: center; }
.service-card { background: white; padding: 2rem; border-radius: 1rem; box-shadow: 0 4px 6px rgba(0,0,0,0.05); transition: transform 0.3s; }
.service-card:hover { transform: translateY(-5px); }
.icon { font-size: 3rem; margin-bottom: 1rem; }

/* Portfolio */
.portfolio { padding: 5rem 0; }
.portfolio-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem; }
.portfolio-item img { width: 100%; border-radius: 1rem; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); transition: transform 0.3s; }
.portfolio-item img:hover { transform: scale(1.02); }

/* Contact */
.contact { background: #f9fafb; padding: 5rem 0; }
form { max-width: 600px; margin: 0 auto; display: flex; flex-direction: column; gap: 1rem; }
input, textarea { padding: 0.8rem; border: 1px solid #e5e7eb; border-radius: 8px; font-family: inherit; }
.toast { position: fixed; bottom: 20px; right: 20px; background: #111827; color: white; padding: 12px 24px; border-radius: 40px; opacity: 0; transition: 0.2s; pointer-events: none; }
.toast.show { opacity: 1; }
footer { text-align: center; padding: 2rem; background: #111827; color: white; }

@media (max-width: 768px) {
  .header-container { flex-direction: column; gap: 1rem; }
  nav ul { gap: 1rem; }
  .hero h2 { font-size: 2rem; }
}`,
    "js/main.js": `// Hire button toast
const hireBtn = document.getElementById('hireBtn');
if (hireBtn) {
  hireBtn.addEventListener('click', () => {
    const toast = document.getElementById('toastMsg');
    toast.textContent = '📧 alex@freelancer.dev | Let\'s chat!';
    toast.classList.add('show');
    setTimeout(() => toast.classList.remove('show'), 3000);
  });
}

// Contact form submission
const contactForm = document.getElementById('contactForm');
if (contactForm) {
  contactForm.addEventListener('submit', (e) => {
    e.preventDefault();
    const toast = document.getElementById('toastMsg');
    toast.textContent = 'Message sent! I\'ll reply within 24h.';
    toast.classList.add('show');
    contactForm.reset();
    setTimeout(() => toast.classList.remove('show'), 3000);
  });
}`,
    "assets/img/work1.svg": makePlaceholderSVG("#3b82f6", "Brand Identity", 400, 300),
    "assets/img/work2.svg": makePlaceholderSVG("#10b981", "E‑commerce Site", 400, 300),
    "assets/img/work3.svg": makePlaceholderSVG("#f59e0b", "Portfolio Redesign", 400, 300)
  }
});

// ==================== 3. Nexus Agency ====================
TEMPLATES.push({
  name: "Nexus Agency",
  category: "Professional",
  previewImg: "https://picsum.photos/id/15/400/260",
  files: {
    "index.html": `<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nexus | Digital Agency</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header>
    <nav>
      <div class="logo">🔷 Nexus</div>
      <ul>
        <li><a href="#services">Services</a></li>
        <li><a href="#work">Work</a></li>
        <li><a href="#team">Team</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </nav>
  </header>

  <section class="hero">
    <div class="hero-content">
      <h1>We Build Brands That Matter</h1>
      <p>Creative digital agency focused on innovation and results.</p>
      <button id="ctaBtn" class="btn-primary">Start Project →</button>
    </div>
  </section>

  <section id="services" class="services">
    <div class="container">
      <h2>Our Services</h2>
      <div class="services-grid">
        <div class="service"><h3>Strategy</h3><p>Market research and brand positioning.</p></div>
        <div class="service"><h3>Design</h3><p>UI/UX, web design, and visual identity.</p></div>
        <div class="service"><h3>Development</h3><p>Custom websites and web apps.</p></div>
      </div>
    </div>
  </section>

  <section id="work" class="work">
    <div class="container">
      <h2>Featured Work</h2>
      <div class="work-grid">
        <div class="work-item"><img src="assets/img/case1.svg" alt="Case 1"><h3>Fintech App</h3></div>
        <div class="work-item"><img src="assets/img/case2.svg" alt="Case 2"><h3>Lifestyle Brand</h3></div>
        <div class="work-item"><img src="assets/img/case3.svg" alt="Case 3"><h3>E‑commerce Platform</h3></div>
      </div>
    </div>
  </section>

  <section id="team" class="team">
    <div class="container">
      <h2>Meet the Team</h2>
      <div class="team-grid">
        <div><img src="assets/img/team1.svg" alt="Emma"><h4>Emma Lee</h4><p>Creative Director</p></div>
        <div><img src="assets/img/team2.svg" alt="James"><h4>James Wong</h4><p>Lead Developer</p></div>
        <div><img src="assets/img/team3.svg" alt="Sofia"><h4>Sofia Ramirez</h4><p>UX Designer</p></div>
      </div>
    </div>
  </section>

  <section id="contact" class="contact">
    <div class="container">
      <h2>Let's Talk</h2>
      <form id="contactForm">
        <input type="text" placeholder="Name" required>
        <input type="email" placeholder="Email" required>
        <textarea placeholder="Your message" rows="5" required></textarea>
        <button type="submit" class="btn-primary">Send</button>
        <p id="formFeedback"></p>
      </form>
    </div>
  </section>

  <footer>
    <p>&copy; 2025 Nexus Agency. All rights reserved.</p>
  </footer>
  <script src="js/main.js"></script>
</body>
</html>`,
    "css/style.css": `* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: 'Poppins', system-ui, sans-serif; line-height: 1.5; color: #1e293b; background: #fef9f0; }
.container { max-width: 1200px; margin: 0 auto; padding: 0 1.5rem; }
h2 { font-size: 2.5rem; margin-bottom: 2rem; text-align: center; }
.btn-primary { background: #000; color: white; border: none; padding: 0.8rem 2rem; border-radius: 40px; font-weight: 600; cursor: pointer; transition: 0.2s; }
.btn-primary:hover { background: #333; }

/* Header */
header { background: #fff9f0; padding: 1rem 2rem; position: sticky; top: 0; z-index: 100; box-shadow: 0 2px 10px rgba(0,0,0,0.02); }
nav { display: flex; justify-content: space-between; align-items: center; max-width: 1200px; margin: 0 auto; }
.logo { font-size: 1.8rem; font-weight: bold; }
nav ul { display: flex; list-style: none; gap: 2rem; }
nav a { text-decoration: none; color: #1e293b; font-weight: 500; }
nav a:hover { color: #e67e22; }

/* Hero */
.hero { background: linear-gradient(135deg, #fef9f0, #fff5e6); height: 80vh; display: flex; align-items: center; justify-content: center; text-align: center; }
.hero h1 { font-size: 3rem; margin-bottom: 1rem; }
.hero p { font-size: 1.2rem; margin-bottom: 2rem; color: #4b5563; }

/* Services */
.services { padding: 5rem 0; background: white; }
.services-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; text-align: center; }
.service { padding: 2rem; background: #fef9f0; border-radius: 1rem; }

/* Work */
.work { padding: 5rem 0; }
.work-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; }
.work-item img { width: 100%; border-radius: 1rem; margin-bottom: 1rem; }
.work-item h3 { font-size: 1.2rem; }

/* Team */
.team { padding: 5rem 0; background: white; }
.team-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem; text-align: center; }
.team-grid img { width: 150px; height: 150px; border-radius: 50%; margin-bottom: 1rem; object-fit: cover; }

/* Contact */
.contact { padding: 5rem 0; background: #fef9f0; }
form { max-width: 600px; margin: 0 auto; display: flex; flex-direction: column; gap: 1rem; }
input, textarea { padding: 0.8rem; border: 1px solid #e2e8f0; border-radius: 8px; font-family: inherit; }
#formFeedback { text-align: center; margin-top: 1rem; color: #10b981; }
footer { text-align: center; padding: 2rem; background: #111; color: white; }

@media (max-width: 768px) {
  nav { flex-direction: column; gap: 1rem; }
  nav ul { gap: 1rem; }
  .hero h1 { font-size: 2rem; }
}`,
    "js/main.js": `document.getElementById('ctaBtn')?.addEventListener('click', () => alert('🚀 Let’s build your brand! Contact us today.'));

const contactForm = document.getElementById('contactForm');
const feedback = document.getElementById('formFeedback');
if (contactForm) {
  contactForm.addEventListener('submit', (e) => {
    e.preventDefault();
    feedback.textContent = 'Thanks! We\'ll reach out soon.';
    contactForm.reset();
    setTimeout(() => feedback.textContent = '', 3000);
  });
}`,
    "assets/img/case1.svg": makePlaceholderSVG("#3b82f6", "Fintech App", 400, 250),
    "assets/img/case2.svg": makePlaceholderSVG("#10b981", "Lifestyle Brand", 400, 250),
    "assets/img/case3.svg": makePlaceholderSVG("#f59e0b", "E‑commerce", 400, 250),
    "assets/img/team1.svg": makePlaceholderSVG("#ff6b6b", "EL", 150, 150),
    "assets/img/team2.svg": makePlaceholderSVG("#4ecdc4", "JW", 150, 150),
    "assets/img/team3.svg": makePlaceholderSVG("#ffe66d", "SR", 150, 150)
  }
});

// ==================== 4. FlowStack SaaS ====================
TEMPLATES.push({
  name: "FlowStack SaaS",
  category: "Professional",
  previewImg: "https://picsum.photos/id/36/400/260",
  files: {
    "index.html": `<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FlowStack | SaaS Platform</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header>
    <div class="logo">FlowStack</div>
    <button id="darkToggle" class="theme-toggle">🌓 Dark mode</button>
  </header>

  <main>
    <section class="hero">
      <h1>Streamline your workflow</h1>
      <p>All‑in‑one productivity suite for modern teams.</p>
      <a href="#" class="btn-primary">Start free trial</a>
    </section>

    <section class="features">
      <h2>Powerful features</h2>
      <div class="features-grid">
        <div class="feature">⚡ Real‑time sync</div>
        <div class="feature">🔒 Enterprise security</div>
        <div class="feature">📊 Advanced analytics</div>
      </div>
    </section>

    <section class="pricing">
      <h2>Simple pricing</h2>
      <div class="pricing-grid">
        <div class="plan"><h3>Starter</h3><p>$19/mo</p><button>Get started</button></div>
        <div class="plan popular"><h3>Pro</h3><p>$49/mo</p><button>Get started</button></div>
        <div class="plan"><h3>Enterprise</h3><p>Custom</p><button>Contact us</button></div>
      </div>
    </section>

    <section class="testimonials">
      <h2>Trusted by 10,000+ teams</h2>
      <div class="testimonial-grid">
        <div>"FlowStack saved us 20 hours a week!" – Sarah, CEO</div>
        <div>"The best tool for remote collaboration." – Mark, Dev Lead</div>
      </div>
    </section>

    <section class="newsletter">
      <h2>Join our newsletter</h2>
      <form id="newsletterForm">
        <input type="email" placeholder="Your email" required>
        <button type="submit">Subscribe</button>
        <p id="newsMsg"></p>
      </form>
    </section>
  </main>

  <footer>
    <p>&copy; 2025 FlowStack. All rights reserved.</p>
  </footer>
  <script src="js/main.js"></script>
</body>
</html>`,
    "css/style.css": `* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: system-ui, sans-serif; background: #fff; color: #111; transition: 0.2s; line-height: 1.5; }
body.dark { background: #121212; color: #eee; }
header { display: flex; justify-content: space-between; align-items: center; padding: 1.5rem 2rem; background: inherit; border-bottom: 1px solid #ddd; }
.dark header { border-bottom-color: #333; }
.logo { font-size: 1.8rem; font-weight: bold; background: linear-gradient(135deg, #2563eb, #7c3aed); -webkit-background-clip: text; background-clip: text; color: transparent; }
.theme-toggle { background: none; border: 1px solid currentColor; padding: 0.4rem 0.8rem; border-radius: 30px; cursor: pointer; }
.hero { text-align: center; padding: 5rem 1rem; background: linear-gradient(135deg, #f0f9ff, #e6f0fa); }
.dark .hero { background: #1e1e2f; }
.btn-primary { display: inline-block; background: #2563eb; color: white; padding: 0.8rem 2rem; border-radius: 40px; text-decoration: none; margin-top: 1rem; }
.features, .pricing, .testimonials, .newsletter { padding: 4rem 1rem; text-align: center; }
.features-grid, .pricing-grid, .testimonial-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; max-width: 1000px; margin: 2rem auto; }
.feature, .plan, .testimonial-grid div { background: #f8fafc; padding: 2rem; border-radius: 1rem; }
.dark .feature, .dark .plan, .dark .testimonial-grid div { background: #1e1e2f; }
.plan.popular { border: 2px solid #2563eb; }
.newsletter form { max-width: 400px; margin: 0 auto; display: flex; gap: 0.5rem; }
.newsletter input { flex: 1; padding: 0.8rem; border-radius: 40px; border: 1px solid #ccc; }
.newsletter button { background: #2563eb; color: white; border: none; padding: 0.8rem 1.5rem; border-radius: 40px; cursor: pointer; }
footer { text-align: center; padding: 2rem; background: #f1f5f9; }
.dark footer { background: #0a0a0a; }
@media (max-width: 768px) {
  .newsletter form { flex-direction: column; }
}`,
    "js/main.js": `// Dark mode toggle
const toggle = document.getElementById('darkToggle');
if (toggle) {
  toggle.addEventListener('click', () => {
    document.body.classList.toggle('dark');
    localStorage.setItem('theme', document.body.classList.contains('dark') ? 'dark' : 'light');
  });
  if (localStorage.getItem('theme') === 'dark') document.body.classList.add('dark');
}

// Newsletter form
const newsletterForm = document.getElementById('newsletterForm');
const newsMsg = document.getElementById('newsMsg');
if (newsletterForm) {
  newsletterForm.addEventListener('submit', (e) => {
    e.preventDefault();
    newsMsg.textContent = 'Thanks for subscribing!';
    newsletterForm.reset();
    setTimeout(() => newsMsg.textContent = '', 3000);
  });
}`
  }
});

// ==================== 5. KickStreet (Sneaker Store) ====================
TEMPLATES.push({
  name: "KickStreet",
  category: "E-commerce",
  previewImg: "https://picsum.photos/id/42/400/260",
  files: {
    "index.html": `<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>KickStreet | Sneakers</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header>
    <h1>👟 SNEAKER LAB</h1>
    <div class="cart-icon" id="cartIcon">🛒 <span id="cartCount">0</span></div>
  </header>

  <main>
    <div class="products-grid">
      <div class="product" data-id="1">
        <img src="assets/img/shoe1.svg" alt="Air Zoom">
        <h3>Air Zoom</h3>
        <p>$120</p>
        <button class="add-to-cart">Add to Cart</button>
      </div>
      <div class="product" data-id="2">
        <img src="assets/img/shoe2.svg" alt="Retro Runner">
        <h3>Retro Runner</h3>
        <p>$99</p>
        <button class="add-to-cart">Add to Cart</button>
      </div>
      <div class="product" data-id="3">
        <img src="assets/img/shoe3.svg" alt="High Top">
        <h3>High Top</h3>
        <p>$145</p>
        <button class="add-to-cart">Add to Cart</button>
      </div>
      <div class="product" data-id="4">
        <img src="assets/img/shoe4.svg" alt="Slip On">
        <h3>Slip On</h3>
        <p>$79</p>
        <button class="add-to-cart">Add to Cart</button>
      </div>
    </div>

    <div id="cartSidebar" class="cart-sidebar">
      <h3>Your Cart</h3>
      <div id="cartItems"></div>
      <div class="cart-total">Total: $<span id="totalPrice">0</span></div>
      <button id="checkoutBtn">Checkout</button>
    </div>
  </main>

  <script src="js/main.js"></script>
</body>
</html>`,
    "css/style.css": `* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: 'Segoe UI', system-ui, sans-serif; background: #f5f5f5; }
header { background: #111; color: white; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
.products-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; padding: 2rem; max-width: 1200px; margin: 0 auto; }
.product { background: white; border-radius: 1rem; padding: 1rem; text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
.product img { width: 100%; max-height: 200px; object-fit: contain; margin-bottom: 1rem; }
.add-to-cart { background: #000; color: white; border: none; padding: 0.5rem 1rem; border-radius: 30px; cursor: pointer; margin-top: 0.5rem; }
.cart-sidebar { position: fixed; right: 0; top: 70px; width: 300px; background: white; box-shadow: -2px 0 10px rgba(0,0,0,0.1); padding: 1rem; border-radius: 8px 0 0 8px; }
.cart-item { display: flex; justify-content: space-between; margin-bottom: 0.5rem; }
.cart-total { font-weight: bold; margin: 1rem 0; }
#checkoutBtn { background: #2563eb; color: white; border: none; padding: 0.5rem; width: 100%; border-radius: 30px; cursor: pointer; }
@media (max-width: 768px) {
  .cart-sidebar { width: 100%; position: relative; top: 0; margin-top: 2rem; border-radius: 0; }
}`,
    "js/main.js": `let cart = [];
const cartCountSpan = document.getElementById('cartCount');
const cartItemsDiv = document.getElementById('cartItems');
const totalPriceSpan = document.getElementById('totalPrice');

function updateCartUI() {
  cartCountSpan.textContent = cart.reduce((sum, item) => sum + item.qty, 0);
  cartItemsDiv.innerHTML = cart.map(item => \`<div class="cart-item">\${item.name} x\${item.qty} - $\${item.price * item.qty}</div>\`).join('');
  const total = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
  totalPriceSpan.textContent = total;
}

document.querySelectorAll('.add-to-cart').forEach(btn => {
  btn.addEventListener('click', () => {
    const productDiv = btn.closest('.product');
    const name = productDiv.querySelector('h3').innerText;
    const price = parseInt(productDiv.querySelector('p').innerText.replace('$', ''));
    const existing = cart.find(item => item.name === name);
    if (existing) existing.qty++;
    else cart.push({ name, price, qty: 1 });
    updateCartUI();
  });
});

document.getElementById('checkoutBtn')?.addEventListener('click', () => {
  alert('Checkout demo: Your order has been placed!');
  cart = [];
  updateCartUI();
});`,
    "assets/img/shoe1.svg": makePlaceholderSVG("#3b82f6", "Air Zoom", 300, 200),
    "assets/img/shoe2.svg": makePlaceholderSVG("#ef4444", "Retro", 300, 200),
    "assets/img/shoe3.svg": makePlaceholderSVG("#10b981", "High Top", 300, 200),
    "assets/img/shoe4.svg": makePlaceholderSVG("#f59e0b", "Slip On", 300, 200)
  }
});

// ==================== 6. GreenCart (Organic Grocery) ====================
TEMPLATES.push({
  name: "GreenCart",
  category: "E-commerce",
  previewImg: "https://picsum.photos/id/29/400/260",
  files: {
    "index.html": `<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GreenCart | Organic Grocery</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header>
    <h1>🌿 GreenCart</h1>
    <div class="cart">🛒 <span id="cartCount">0</span></div>
  </header>

  <div class="filter-buttons">
    <button data-cat="veg">Vegetables</button>
    <button data-cat="fruit">Fruits</button>
    <button data-cat="all">All</button>
  </div>

  <div class="products" id="productsContainer">
    <div class="product veg" data-name="Spinach" data-price="3">
      <img src="assets/img/spinach.svg" alt="Spinach">
      <h3>Spinach</h3>
      <p>$3 / bunch</p>
      <button class="add-btn">Add</button>
    </div>
    <div class="product fruit" data-name="Apple" data-price="2">
      <img src="assets/img/apple.svg" alt="Apple">
      <h3>Apple</h3>
      <p>$2 / lb</p>
      <button class="add-btn">Add</button>
    </div>
    <div class="product veg" data-name="Carrot" data-price="1.5">
      <img src="assets/img/carrot.svg" alt="Carrot">
      <h3>Carrot</h3>
      <p>$1.5 / lb</p>
      <button class="add-btn">Add</button>
    </div>
    <div class="product fruit" data-name="Banana" data-price="1">
      <img src="assets/img/banana.svg" alt="Banana">
      <h3>Banana</h3>
      <p>$1 / bunch</p>
      <button class="add-btn">Add</button>
    </div>
  </div>

  <div class="cart-sidebar">
    <h3>Shopping Cart</h3>
    <div id="cartItems"></div>
    <div>Total: $<span id="totalPrice">0</span></div>
    <button id="checkout">Checkout</button>
  </div>

  <script src="js/main.js"></script>
</body>
</html>`,
    "css/style.css": `* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: system-ui, sans-serif; background: #fefce8; }
header { background: #2d6a4f; color: white; padding: 1rem 2rem; display: flex; justify-content: space-between; }
.filter-buttons { text-align: center; margin: 1rem 0; }
.filter-buttons button { background: #e9f5e9; border: none; padding: 0.5rem 1rem; margin: 0 0.5rem; border-radius: 30px; cursor: pointer; }
.products { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; padding: 2rem; max-width: 1200px; margin: 0 auto; }
.product { background: white; border-radius: 1rem; padding: 1rem; text-align: center; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
.product img { width: 100%; max-height: 150px; object-fit: contain; }
.add-btn { background: #2d6a4f; color: white; border: none; padding: 0.5rem; border-radius: 30px; margin-top: 0.5rem; cursor: pointer; }
.cart-sidebar { position: fixed; right: 0; top: 80px; width: 280px; background: white; box-shadow: -2px 0 10px rgba(0,0,0,0.1); padding: 1rem; border-radius: 8px 0 0 8px; }
#checkout { background: #2d6a4f; color: white; width: 100%; padding: 0.5rem; border: none; border-radius: 30px; margin-top: 1rem; cursor: pointer; }
@media (max-width: 768px) {
  .cart-sidebar { position: static; width: 100%; margin-top: 2rem; border-radius: 0; }
}`,
    "js/main.js": `let cart = [];
const cartCountSpan = document.getElementById('cartCount');
const cartItemsDiv = document.getElementById('cartItems');
const totalSpan = document.getElementById('totalPrice');

function updateCartUI() {
  cartCountSpan.textContent = cart.reduce((s, i) => s + i.qty, 0);
  cartItemsDiv.innerHTML = cart.map(i => \`<div>\${i.name} x\${i.qty} - $\${(i.price * i.qty).toFixed(2)}</div>\`).join('');
  totalSpan.textContent = cart.reduce((s, i) => s + i.price * i.qty, 0).toFixed(2);
}

document.querySelectorAll('.add-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    const product = btn.closest('.product');
    const name = product.dataset.name;
    const price = parseFloat(product.dataset.price);
    const existing = cart.find(i => i.name === name);
    if (existing) existing.qty++;
    else cart.push({ name, price, qty: 1 });
    updateCartUI();
  });
});

document.getElementById('checkout')?.addEventListener('click', () => {
  alert('Order placed! (demo)');
  cart = [];
  updateCartUI();
});

// Category filter
document.querySelectorAll('[data-cat]').forEach(btn => {
  btn.addEventListener('click', (e) => {
    const cat = e.target.dataset.cat;
    document.querySelectorAll('.product').forEach(p => {
      if (cat === 'all') p.style.display = '';
      else if (p.classList.contains(cat)) p.style.display = '';
      else p.style.display = 'none';
    });
  });
});`,
    "assets/img/spinach.svg": makePlaceholderSVG("#4caf50", "Spinach", 200, 150),
    "assets/img/apple.svg": makePlaceholderSVG("#f44336", "Apple", 200, 150),
    "assets/img/carrot.svg": makePlaceholderSVG("#ff9800", "Carrot", 200, 150),
    "assets/img/banana.svg": makePlaceholderSVG("#ffc107", "Banana", 200, 150)
  }
});

// ==================== 7. PixelMarket (Digital Downloads) ====================
TEMPLATES.push({
  name: "PixelMarket",
  category: "E-commerce",
  previewImg: "https://picsum.photos/id/0/400/260",
  files: {
    "index.html": `<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PixelMarket | Digital Assets</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header><h1>📦 PixelMarket</h1><p>Premium digital goods</p></header>
  <main>
    <div class="products">
      <div class="product">
        <img src="assets/img/ui-kit.svg" alt="UI Kit">
        <h3>UI Kit Pro</h3>
        <p>$29</p>
        <button class="download-btn" data-name="UI Kit Pro">Download Now</button>
      </div>
      <div class="product">
        <img src="assets/img/icons.svg" alt="Icon Set">
        <h3>500 Icons</h3>
        <p>$15</p>
        <button class="download-btn" data-name="500 Icons">Download Now</button>
      </div>
      <div class="product">
        <img src="assets/img/template.svg" alt="Template">
        <h3>Business Template</h3>
        <p>$39</p>
        <button class="download-btn" data-name="Business Template">Download Now</button>
      </div>
    </div>
    <div id="message" class="message"></div>
  </main>
  <footer><p>© 2025 PixelMarket</p></footer>
  <script src="js/main.js"></script>
</body>
</html>`,
    "css/style.css": `* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: system-ui, sans-serif; background: #f9fafb; color: #111; text-align: center; }
header { background: #1e293b; color: white; padding: 2rem; }
.products { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem; padding: 3rem; max-width: 1200px; margin: 0 auto; }
.product { background: white; border-radius: 1rem; padding: 1.5rem; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
.product img { width: 100%; max-height: 180px; object-fit: contain; margin-bottom: 1rem; }
.download-btn { background: #2563eb; color: white; border: none; padding: 0.6rem 1.2rem; border-radius: 40px; cursor: pointer; margin-top: 1rem; }
.message { margin: 1rem auto; padding: 1rem; max-width: 400px; background: #e6f7e6; color: #2e7d32; border-radius: 8px; display: none; }
footer { padding: 2rem; background: #e2e8f0; margin-top: 2rem; }`,
    "js/main.js": `document.querySelectorAll('.download-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    const productName = btn.dataset.name;
    const msg = document.getElementById('message');
    msg.textContent = \`✅ \${productName} download started (demo).\`;
    msg.style.display = 'block';
    setTimeout(() => msg.style.display = 'none', 3000);
    // In a real scenario, you'd trigger a file download here
  });
});`,
    "assets/img/ui-kit.svg": makePlaceholderSVG("#3b82f6", "UI Kit", 300, 200),
    "assets/img/icons.svg": makePlaceholderSVG("#10b981", "Icons", 300, 200),
    "assets/img/template.svg": makePlaceholderSVG("#f59e0b", "Template", 300, 200)
  }
});

// ==================== 8. EverAfter Wedding ====================
TEMPLATES.push({
  name: "EverAfter Wedding",
  category: "Lifestyle",
  previewImg: "https://picsum.photos/id/30/400/260",
  files: {
    "index.html": `<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Julia & Mark | Wedding</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <div class="hero">
    <h1>Julia & Mark</h1>
    <div id="countdown" class="countdown"></div>
    <p>December 25, 2025</p>
  </div>

  <section class="info">
    <div class="container">
      <h2>Ceremony & Reception</h2>
      <p>📍 The Grand Hall, 123 Love Lane</p>
      <p>🕔 5:00 PM - 11:00 PM</p>
    </div>
  </section>

  <section class="gallery">
    <h2>Our Story</h2>
    <div class="gallery-grid">
      <img src="assets/img/photo1.svg" alt="Couple">
      <img src="assets/img/photo2.svg" alt="Couple">
      <img src="assets/img/photo3.svg" alt="Couple">
    </div>
  </section>

  <section class="rsvp">
    <h2>RSVP</h2>
    <form id="rsvpForm">
      <input type="text" placeholder="Your Name" required>
      <input type="email" placeholder="Email" required>
      <select required>
        <option value="">Attending?</option>
        <option>Yes, with joy</option>
        <option>Sadly, no</option>
      </select>
      <button type="submit">Send</button>
      <p id="rsvpMsg"></p>
    </form>
  </section>

  <footer>
    <p>We can't wait to celebrate with you!</p>
  </footer>
  <script src="js/main.js"></script>
</body>
</html>`,
    "css/style.css": `* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: 'Georgia', serif; background: #fff5f0; color: #5e2e2e; }
.hero { background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('https://picsum.photos/id/30/1200/600') center/cover; height: 70vh; display: flex; flex-direction: column; justify-content: center; align-items: center; color: white; text-align: center; }
.hero h1 { font-size: 4rem; margin-bottom: 1rem; }
.countdown { font-size: 2rem; background: rgba(0,0,0,0.6); padding: 0.5rem 1rem; border-radius: 50px; margin-top: 1rem; }
.container { max-width: 800px; margin: 0 auto; padding: 2rem; text-align: center; }
.info { background: #fff0e6; padding: 3rem 0; }
.gallery { padding: 3rem 0; text-align: center; }
.gallery-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; max-width: 1000px; margin: 2rem auto; padding: 0 1rem; }
.gallery-grid img { width: 100%; border-radius: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
.rsvp { background: #fff0e6; padding: 3rem; text-align: center; }
form { max-width: 500px; margin: 0 auto; display: flex; flex-direction: column; gap: 1rem; }
input, select, button { padding: 0.8rem; border: 1px solid #e2c7b0; border-radius: 40px; font-family: inherit; }
button { background: #b76e6e; color: white; border: none; cursor: pointer; }
footer { text-align: center; padding: 2rem; background: #5e2e2e; color: white; }
@media (max-width: 768px) {
  .hero h1 { font-size: 2.5rem; }
  .countdown { font-size: 1.2rem; }
}`,
    "js/main.js": `// Countdown timer
function updateCountdown() {
  const wedding = new Date('Dec 25, 2025 15:00:00').getTime();
  const now = new Date().getTime();
  const diff = wedding - now;
  if (diff > 0) {
    const days = Math.floor(diff / (1000 * 60 * 60 * 24));
    const hours = Math.floor((diff % (86400000)) / 3600000);
    document.getElementById('countdown').innerHTML = \`\${days}d \${hours}h to go ❤️\`;
  } else {
    document.getElementById('countdown').innerHTML = "We're married! 🎉";
  }
}
updateCountdown();
setInterval(updateCountdown, 3600000);

// RSVP form
const rsvpForm = document.getElementById('rsvpForm');
const rsvpMsg = document.getElementById('rsvpMsg');
if (rsvpForm) {
  rsvpForm.addEventListener('submit', (e) => {
    e.preventDefault();
    rsvpMsg.textContent = 'Thank you! We look forward to seeing you.';
    rsvpForm.reset();
    setTimeout(() => rsvpMsg.textContent = '', 3000);
  });
}`,
    "assets/img/photo1.svg": makePlaceholderSVG("#d4a5a5", "Couple", 400, 300),
    "assets/img/photo2.svg": makePlaceholderSVG("#b5838a", "Wedding", 400, 300),
    "assets/img/photo3.svg": makePlaceholderSVG("#e6c8a0", "Rings", 400, 300)
  }
});

// ==================== 9. Olive Bistro (Restaurant Menu) ====================
TEMPLATES.push({
  name: "Olive Bistro",
  category: "Lifestyle",
  previewImg: "https://picsum.photos/id/22/400/260",
  files: {
    "index.html": `<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Olive Bistro | Mediterranean Cuisine</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header>
    <h1>Olive Bistro</h1>
    <p>Authentic Mediterranean flavors</p>
  </header>

  <div class="tabs">
    <button class="tab-btn active" data-tab="starters">Starters</button>
    <button class="tab-btn" data-tab="mains">Main Courses</button>
    <button class="tab-btn" data-tab="desserts">Desserts</button>
  </div>

  <div id="starters" class="menu-section active">
    <div class="menu-item"><img src="assets/img/bruschetta.svg"><div><h3>Bruschetta</h3><p>Toasted bread with tomato & basil</p><span>$8</span></div></div>
    <div class="menu-item"><img src="assets/img/hummus.svg"><div><h3>Hummus & Pita</h3><p>Creamy chickpea dip</p><span>$7</span></div></div>
  </div>
  <div id="mains" class="menu-section">
    <div class="menu-item"><img src="assets/img/risotto.svg"><div><h3>Mushroom Risotto</h3><p>Arborio rice, wild mushrooms</p><span>$18</span></div></div>
    <div class="menu-item"><img src="assets/img/lamb.svg"><div><h3>Grilled Lamb Chops</h3><p>With rosemary sauce</p><span>$24</span></div></div>
  </div>
  <div id="desserts" class="menu-section">
    <div class="menu-item"><img src="assets/img/baklava.svg"><div><h3>Baklava</h3><p>Layers of filo, honey, nuts</p><span>$6</span></div></div>
    <div class="menu-item"><img src="assets/img/tiramisu.svg"><div><h3>Tiramisu</h3><p>Classic Italian dessert</p><span>$7</span></div></div>
  </div>

  <section class="reservation">
    <h2>Make a Reservation</h2>
    <form id="reserveForm">
      <input type="text" placeholder="Name" required>
      <input type="email" placeholder="Email" required>
      <input type="date" required>
      <input type="time" required>
      <button type="submit">Book Table</button>
      <p id="resMsg"></p>
    </form>
  </section>

  <footer>
    <p>123 Olive St, City | (555) 123-4567</p>
  </footer>
  <script src="js/main.js"></script>
</body>
</html>`,
    "css/style.css": `* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: system-ui, sans-serif; background: #fffaf5; color: #4a2e2e; }
header { background: #2c5538; color: white; text-align: center; padding: 3rem; }
.tabs { display: flex; justify-content: center; gap: 1rem; margin: 2rem 0; }
.tab-btn { background: #f0e4d0; border: none; padding: 0.5rem 1.5rem; border-radius: 30px; cursor: pointer; font-weight: bold; }
.tab-btn.active { background: #b76e6e; color: white; }
.menu-section { display: none; max-width: 800px; margin: 0 auto; padding: 0 1rem 2rem; }
.menu-section.active { display: block; }
.menu-item { display: flex; gap: 1rem; margin-bottom: 1.5rem; background: white; padding: 1rem; border-radius: 1rem; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
.menu-item img { width: 80px; height: 80px; object-fit: cover; border-radius: 10px; }
.menu-item div { flex: 1; }
.menu-item h3 { margin-bottom: 0.25rem; }
.menu-item span { font-weight: bold; color: #b76e6e; }
.reservation { background: #f3e9de; padding: 3rem; text-align: center; margin-top: 2rem; }
form { max-width: 500px; margin: 0 auto; display: flex; flex-direction: column; gap: 1rem; }
input, button { padding: 0.8rem; border: 1px solid #ddd; border-radius: 40px; font-family: inherit; }
button { background: #b76e6e; color: white; border: none; cursor: pointer; }
footer { text-align: center; padding: 2rem; background: #2c5538; color: white; }
@media (max-width: 640px) {
  .menu-item { flex-direction: column; align-items: center; text-align: center; }
}`,
    "js/main.js": `// Tab switching
document.querySelectorAll('.tab-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    const tabId = btn.dataset.tab;
    document.querySelectorAll('.menu-section').forEach(section => section.classList.remove('active'));
    document.getElementById(tabId).classList.add('active');
  });
});

// Reservation form
const reserveForm = document.getElementById('reserveForm');
const resMsg = document.getElementById('resMsg');
if (reserveForm) {
  reserveForm.addEventListener('submit', (e) => {
    e.preventDefault();
    resMsg.textContent = 'Reservation request sent! We’ll confirm shortly.';
    reserveForm.reset();
    setTimeout(() => resMsg.textContent = '', 3000);
  });
}`,
    "assets/img/bruschetta.svg": makePlaceholderSVG("#d4a373", "Bruschetta", 100, 100),
    "assets/img/hummus.svg": makePlaceholderSVG("#e9c46a", "Hummus", 100, 100),
    "assets/img/risotto.svg": makePlaceholderSVG("#e76f51", "Risotto", 100, 100),
    "assets/img/lamb.svg": makePlaceholderSVG("#f4a261", "Lamb", 100, 100),
    "assets/img/baklava.svg": makePlaceholderSVG("#e9c46a", "Baklava", 100, 100),
    "assets/img/tiramisu.svg": makePlaceholderSVG("#c9ada7", "Tiramisu", 100, 100)
  }
});

// ==================== 10. Nomad Journal ====================
TEMPLATES.push({
  name: "Nomad Journal",
  category: "Lifestyle",
  previewImg: "https://picsum.photos/id/104/400/260",
  files: {
    "index.html": `<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nomad Journal | Travel Blog</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <nav><button id="darkModeBtn">🌙 Dark Mode</button></nav>
  <header>
    <h1>Nomad Journal</h1>
    <p>Stories from the road</p>
  </header>

  <div class="container">
    <main class="blog-grid">
      <article class="post">
        <img src="assets/img/bali.svg" alt="Bali">
        <h2>Bali Diaries: Finding Peace</h2>
        <p>Exploring rice terraces and hidden waterfalls...</p>
        <a href="#">Read more →</a>
      </article>
      <article class="post">
        <img src="assets/img/iceland.svg" alt="Iceland">
        <h2>Chasing Northern Lights</h2>
        <p>An unforgettable winter adventure.</p>
        <a href="#">Read more →</a>
      </article>
      <article class="post">
        <img src="assets/img/morocco.svg" alt="Morocco">
        <h2>Colors of Morocco</h2>
        <p>Markets, deserts, and warm hospitality.</p>
        <a href="#">Read more →</a>
      </article>
    </main>

    <aside class="sidebar">
      <h3>About Me</h3>
      <img src="assets/img/avatar.svg" alt="Avatar">
      <p>Hi, I'm Maya. I've been traveling for 5 years, documenting culture and adventure.</p>
      <h3>Newsletter</h3>
      <form id="newsletterForm">
        <input type="email" placeholder="Your email" required>
        <button type="submit">Subscribe</button>
        <p id="newsMsg"></p>
      </form>
    </aside>
  </div>

  <footer>
    <p>&copy; 2025 Nomad Journal. Wander often.</p>
  </footer>
  <script src="js/main.js"></script>
</body>
</html>`,
    "css/style.css": `* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: system-ui, sans-serif; background: #fffbe6; color: #1f2937; transition: 0.3s; }
body.dark-mode { background: #1f2937; color: #f3f4f6; }
nav { display: flex; justify-content: flex-end; padding: 1rem 2rem; background: inherit; }
.container { max-width: 1200px; margin: 0 auto; padding: 2rem; display: grid; grid-template-columns: 2fr 1fr; gap: 2rem; }
header { text-align: center; padding: 3rem 1rem; background: #fffbeb; }
body.dark-mode header { background: #111827; }
.blog-grid { display: flex; flex-direction: column; gap: 2rem; }
.post { background: white; border-radius: 1rem; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.05); padding: 1rem; }
body.dark-mode .post { background: #2d3748; }
.post img { width: 100%; height: 200px; object-fit: cover; border-radius: 0.5rem; }
.sidebar { background: white; padding: 1.5rem; border-radius: 1rem; }
body.dark-mode .sidebar { background: #2d3748; }
.sidebar img { width: 100px; border-radius: 50%; margin: 1rem 0; }
form { display: flex; gap: 0.5rem; margin-top: 1rem; }
input { flex: 1; padding: 0.5rem; border-radius: 30px; border: 1px solid #ccc; }
button { background: #f59e0b; color: white; border: none; padding: 0.5rem 1rem; border-radius: 30px; cursor: pointer; }
footer { text-align: center; padding: 2rem; background: #fffbeb; margin-top: 2rem; }
body.dark-mode footer { background: #111827; }
@media (max-width: 768px) {
  .container { grid-template-columns: 1fr; }
}`,
    "js/main.js": `// Dark mode with localStorage
const darkBtn = document.getElementById('darkModeBtn');
if (darkBtn) {
  darkBtn.addEventListener('click', () => {
    document.body.classList.toggle('dark-mode');
    localStorage.setItem('darkMode', document.body.classList.contains('dark-mode'));
  });
  if (localStorage.getItem('darkMode') === 'true') document.body.classList.add('dark-mode');
}

// Newsletter form
const form = document.getElementById('newsletterForm');
const msg = document.getElementById('newsMsg');
if (form) {
  form.addEventListener('submit', (e) => {
    e.preventDefault();
    msg.textContent = 'Thanks for subscribing!';
    form.reset();
    setTimeout(() => msg.textContent = '', 3000);
  });
}`,
    "assets/img/bali.svg": makePlaceholderSVG("#6b705c", "Bali", 400, 250),
    "assets/img/iceland.svg": makePlaceholderSVG("#84a98c", "Iceland", 400, 250),
    "assets/img/morocco.svg": makePlaceholderSVG("#e9c46a", "Morocco", 400, 250),
    "assets/img/avatar.svg": makePlaceholderSVG("#e76f51", "Maya", 100, 100)
  }
});

// ==================== 11. Iron Forge (Fitness Coach) ====================
TEMPLATES.push({
  name: "Iron Forge",
  category: "Lifestyle",
  previewImg: "https://picsum.photos/id/90/400/260",
  files: {
    "index.html": `<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Iron Forge | Fitness Coach</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header>
    <h1>🔥 Iron Forge</h1>
    <p>Forge your best self</p>
  </header>

  <section class="hero">
    <h2>30-Day Challenge</h2>
    <p>Join thousands transforming their lives</p>
    <button id="joinBtn" class="btn">Join Now →</button>
    <p id="joinMsg" class="join-msg"></p>
  </section>

  <section class="programs">
    <h2>Our Programs</h2>
    <div class="program-grid">
      <div class="program"><h3>Strength</h3><p>Build muscle & power</p></div>
      <div class="program"><h3>Cardio Burn</h3><p>Boost endurance</p></div>
      <div class="program"><h3>Yoga Flow</h3><p>Flexibility & calm</p></div>
    </div>
  </section>

  <section class="trainers">
    <h2>Meet Your Coaches</h2>
    <div class="trainer-grid">
      <div><img src="assets/img/trainer1.svg"><h4>Alex Reed</h4><p>Strength Coach</p></div>
      <div><img src="assets/img/trainer2.svg"><h4>Jamie Lin</h4><p>Cardio Expert</p></div>
    </div>
  </section>

  <section class="contact">
    <h2>Get in Touch</h2>
    <form id="contactForm">
      <input type="text" placeholder="Name" required>
      <input type="email" placeholder="Email" required>
      <textarea placeholder="Your goals" rows="4" required></textarea>
      <button type="submit">Send</button>
      <p id="formMsg"></p>
    </form>
  </section>

  <footer>
    <p>&copy; 2025 Iron Forge Fitness</p>
  </footer>
  <script src="js/main.js"></script>
</body>
</html>`,
    "css/style.css": `* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: system-ui, sans-serif; background: #111; color: #eee; }
header { background: #e25c00; padding: 2rem; text-align: center; }
.hero { text-align: center; padding: 4rem 1rem; background: #1a1a1a; }
.btn { background: #e25c00; color: white; border: none; padding: 0.8rem 2rem; border-radius: 40px; font-size: 1rem; cursor: pointer; margin-top: 1rem; }
.join-msg { margin-top: 1rem; color: #e25c00; }
.programs, .trainers, .contact { padding: 4rem 1rem; text-align: center; }
.program-grid, .trainer-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; max-width: 1000px; margin: 2rem auto; }
.program, .trainer-grid div { background: #2c2c2c; padding: 2rem; border-radius: 1rem; }
.trainer-grid img { width: 150px; height: 150px; border-radius: 50%; object-fit: cover; margin-bottom: 1rem; }
form { max-width: 500px; margin: 0 auto; display: flex; flex-direction: column; gap: 1rem; }
input, textarea, button { padding: 0.8rem; border-radius: 8px; border: none; font-family: inherit; }
button { background: #e25c00; color: white; cursor: pointer; }
footer { text-align: center; padding: 2rem; background: #0a0a0a; }`,
    "js/main.js": `const joinBtn = document.getElementById('joinBtn');
const joinMsg = document.getElementById('joinMsg');
if (joinBtn) {
  joinBtn.addEventListener('click', () => {
    joinMsg.textContent = '💪 Welcome to the Iron Forge family! Check your email for the challenge.';
    setTimeout(() => joinMsg.textContent = '', 4000);
  });
}

const contactForm = document.getElementById('contactForm');
const formMsg = document.getElementById('formMsg');
if (contactForm) {
  contactForm.addEventListener('submit', (e) => {
    e.preventDefault();
    formMsg.textContent = 'Thanks! A coach will reach out soon.';
    contactForm.reset();
    setTimeout(() => formMsg.textContent = '', 3000);
  });
}`,
    "assets/img/trainer1.svg": makePlaceholderSVG("#e25c00", "AR", 150, 150),
    "assets/img/trainer2.svg": makePlaceholderSVG("#f4a261", "JL", 150, 150)
  }
});

// ==================== 12. EstateView (Real Estate) ====================
TEMPLATES.push({
  name: "EstateView",
  category: "Utility",
  previewImg: "https://picsum.photos/id/106/400/260",
  files: {
    "index.html": `<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EstateView | Real Estate</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header>
    <h1>🏠 EstateView</h1>
    <p>Find your dream home</p>
  </header>

  <div class="filters">
    <div class="filter-group">
      <label>Max Price: $<span id="priceValue">500</span>k</label>
      <input type="range" id="priceSlider" min="100" max="1000" value="500" step="10">
    </div>
    <div class="filter-group">
      <label>Property Type:</label>
      <select id="typeFilter">
        <option value="all">All</option>
        <option value="apartment">Apartment</option>
        <option value="house">House</option>
      </select>
    </div>
  </div>

  <div class="listings" id="listingsContainer">
    <div class="listing" data-type="apartment" data-price="750">
      <img src="assets/img/apartment1.svg" alt="Modern Loft">
      <h3>Modern Loft</h3>
      <p>Downtown | 2 beds, 2 baths</p>
      <p class="price">$750k</p>
    </div>
    <div class="listing" data-type="house" data-price="450">
      <img src="assets/img/house1.svg" alt="Cozy House">
      <h3>Cozy Family Home</h3>
      <p>Suburb | 3 beds, 2 baths</p>
      <p class="price">$450k</p>
    </div>
    <div class="listing" data-type="apartment" data-price="620">
      <img src="assets/img/apartment2.svg" alt="Luxury Penthouse">
      <h3>Luxury Penthouse</h3>
      <p>City center | 3 beds, 3 baths</p>
      <p class="price">$620k</p>
    </div>
    <div class="listing" data-type="house" data-price="890">
      <img src="assets/img/house2.svg" alt="Estate">
      <h3>Country Estate</h3>
      <p>5 acres | 5 beds, 4 baths</p>
      <p class="price">$890k</p>
    </div>
  </div>

  <section class="contact">
    <h2>Request a Tour</h2>
    <form id="tourForm">
      <input type="text" placeholder="Name" required>
      <input type="email" placeholder="Email" required>
      <input type="text" placeholder="Property of interest" required>
      <button type="submit">Send</button>
      <p id="tourMsg"></p>
    </form>
  </section>

  <footer>
    <p>&copy; 2025 EstateView. All rights reserved.</p>
  </footer>
  <script src="js/main.js"></script>
</body>
</html>`,
    "css/style.css": `* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: system-ui, sans-serif; background: #f8fafc; color: #1e293b; }
header { background: #1e293b; color: white; text-align: center; padding: 2rem; }
.filters { max-width: 600px; margin: 2rem auto; padding: 1rem; background: white; border-radius: 1rem; display: flex; gap: 2rem; justify-content: center; flex-wrap: wrap; }
.filter-group { display: flex; flex-direction: column; gap: 0.5rem; }
.listings { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem; max-width: 1200px; margin: 2rem auto; padding: 0 1rem; }
.listing { background: white; border-radius: 1rem; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.05); transition: transform 0.2s; }
.listing:hover { transform: translateY(-5px); }
.listing img { width: 100%; height: 180px; object-fit: cover; }
.listing h3 { margin: 1rem 1rem 0.5rem; }
.listing p { margin: 0 1rem 0.5rem; color: #475569; }
.price { font-weight: bold; color: #2563eb; }
.contact { background: #eef2ff; padding: 3rem; text-align: center; margin-top: 2rem; }
form { max-width: 500px; margin: 0 auto; display: flex; flex-direction: column; gap: 1rem; }
input, button { padding: 0.8rem; border-radius: 40px; border: 1px solid #ccc; font-family: inherit; }
button { background: #2563eb; color: white; border: none; cursor: pointer; }
footer { text-align: center; padding: 2rem; background: #1e293b; color: white; }`,
    "js/main.js": `const priceSlider = document.getElementById('priceSlider');
const priceValue = document.getElementById('priceValue');
const typeFilter = document.getElementById('typeFilter');
const listings = document.querySelectorAll('.listing');

function filterListings() {
  const maxPrice = parseInt(priceSlider.value);
  const selectedType = typeFilter.value;
  listings.forEach(listing => {
    const price = parseInt(listing.dataset.price);
    const type = listing.dataset.type;
    let show = price <= maxPrice;
    if (selectedType !== 'all') show = show && (type === selectedType);
    listing.style.display = show ? '' : 'none';
  });
}

priceSlider.addEventListener('input', () => {
  priceValue.textContent = priceSlider.value;
  filterListings();
});
typeFilter.addEventListener('change', filterListings);

// Contact form
const tourForm = document.getElementById('tourForm');
const tourMsg = document.getElementById('tourMsg');
if (tourForm) {
  tourForm.addEventListener('submit', (e) => {
    e.preventDefault();
    tourMsg.textContent = 'Tour request sent! We’ll contact you shortly.';
    tourForm.reset();
    setTimeout(() => tourMsg.textContent = '', 3000);
  });
}`,
    "assets/img/apartment1.svg": makePlaceholderSVG("#3b82f6", "Loft", 400, 250),
    "assets/img/house1.svg": makePlaceholderSVG("#10b981", "House", 400, 250),
    "assets/img/apartment2.svg": makePlaceholderSVG("#8b5cf6", "Penthouse", 400, 250),
    "assets/img/house2.svg": makePlaceholderSVG("#f59e0b", "Estate", 400, 250)
  }
});

// --------------------------------------------------------------
// PLATFORM LOGIC (same as before, but using updated TEMPLATES)
// --------------------------------------------------------------
let currentFilter = "all";

function renderGrid() {
  const filtered = currentFilter === "all" ? TEMPLATES : TEMPLATES.filter(t => t.category === currentFilter);
  const grid = document.getElementById("templatesGrid");
  grid.innerHTML = filtered.map((t, idx) => `
    <div class="template-card" data-category="${t.category}">
      <img class="preview-img" src="${t.previewImg}" alt="${t.name}" loading="lazy" onerror="this.src='https://picsum.photos/400/260?random=${idx}'">
      <div class="card-content">
        <div class="template-name">${escapeHtml(t.name)}</div>
        <span class="category-tag">${t.category}</span>
        <div class="card-actions">
          <button class="btn btn-preview" data-template-idx="${TEMPLATES.indexOf(t)}">Live Preview</button>
          <button class="btn btn-download" data-template-idx="${TEMPLATES.indexOf(t)}">Download .zip</button>
        </div>
      </div>
    </div>
  `).join('');
  attachCardEvents();
}

function attachCardEvents() {
  document.querySelectorAll('.btn-preview').forEach(btn => {
    btn.addEventListener('click', () => openPreview(parseInt(btn.dataset.templateIdx)));
  });
  document.querySelectorAll('.btn-download').forEach(btn => {
    btn.addEventListener('click', () => downloadTemplateZip(parseInt(btn.dataset.templateIdx)));
  });
}

function escapeHtml(str) {
  return str.replace(/[&<>]/g, function(m) {
    if (m === '&') return '&amp;';
    if (m === '<') return '&lt;';
    if (m === '>') return '&gt;';
    return m;
  });
}

function buildSelfContainedPreviewHTML(template) {
  let mainHtml = template.files["index.html"];
  const cssContent = template.files["css/style.css"] || "";
  const jsContent = template.files["js/main.js"] || "";
  let final = mainHtml.replace('</head>', `<style>${cssContent}</style></head>`);
  final = final.replace('</body>', `<script>${jsContent}<\/script></body>`);
  for (let [path, content] of Object.entries(template.files)) {
    if (path.startsWith("assets/img/") && typeof content === 'string' && content.startsWith('data:image')) {
      const filename = path.split('/').pop();
      final = final.replace(new RegExp(`assets/img/${filename}`, 'g'), content);
    }
  }
  return final;
}

async function openPreview(idx) {
  const tmpl = TEMPLATES[idx];
  const modal = document.getElementById("previewModal");
  const iframe = document.getElementById("previewIframe");
  document.getElementById("modalTitle").innerText = `Preview: ${tmpl.name}`;
  iframe.srcdoc = buildSelfContainedPreviewHTML(tmpl);
  modal.classList.add("active");
}

async function downloadTemplateZip(idx) {
  const tmpl = TEMPLATES[idx];
  const zip = new JSZip();
  const folder = zip.folder(tmpl.name.toLowerCase().replace(/\s/g, '_'));
  for (let [filePath, content] of Object.entries(tmpl.files)) {
    if (typeof content === 'string') {
      folder.file(filePath, content);
    } else if (filePath === "assets/img/" && typeof content === 'object') {
      // skip
    } else {
      folder.file(filePath, content || "");
    }
  }
  if (!tmpl.files["css/style.css"]) folder.file("css/style.css", "/* default */");
  if (!tmpl.files["js/main.js"]) folder.file("js/main.js", "// empty");
  const blob = await zip.generateAsync({ type: "blob" });
  const link = document.createElement('a');
  const url = URL.createObjectURL(blob);
  link.href = url;
  link.download = `${tmpl.name.replace(/\s/g, '_')}_template.zip`;
  document.body.appendChild(link);
  link.click();
  document.body.removeChild(link);
  URL.revokeObjectURL(url);
}

// Event listeners
document.querySelectorAll('.filter-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    currentFilter = btn.dataset.cat;
    renderGrid();
  });
});

document.getElementById('closeModalBtn').addEventListener('click', () => {
  document.getElementById('previewModal').classList.remove('active');
  document.getElementById('previewIframe').srcdoc = '';
});
document.getElementById('previewModal').addEventListener('click', (e) => {
  if (e.target === document.getElementById('previewModal')) {
    document.getElementById('previewModal').classList.remove('active');
  }
});

renderGrid();