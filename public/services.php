<?php require_once __DIR__ . '/../config/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Services | TECHNEXA</title>
<meta name="description" content="All TECHNEXA services in detail: web & app development, AI/ML solutions, DevOps, cybersecurity audits, blockchain development, social media & performance marketing.">
<script src="https://cdn.tailwindcss.com"></script>
<script>
tailwind.config = {
  theme: {
    extend: {
      colors: {
        primary:'#1e2a4a',secondary:'#17a2b8',accent:'#20c997'
      }
    }
  }
}
</script>
</head>
<body class="bg-slate-50 text-slate-900 antialiased">

<!-- HEADER -->
<header class="fixed top-0 w-full bg-white/100 backdrop-blur z-50 shadow-sm">
  <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
    <a href="/" class="flex items-center gap-3">
      <img src="logo.png" alt="TECHNEXA" class="h-20 w-30 bg-transparent">
      <span class="font-extrabold text-xl">TECHNEXA</span>
    </a>
    <nav id="nav-links" class="hidden md:flex gap-6 text-sm">
      <a href="/services.php" class="hover:text-secondary font-semibold text-secondary">Services</a>
      <a href="/about.php" class="hover:text-secondary">About</a>
      <a href="/process.php" class="hover:text-secondary">Process</a>
      <a href="/projects.php" class="hover:text-secondary">Case Studies</a>
      <a href="/blog.php" class="hover:text-secondary">Blog</a>
      <a href="/clients.php" class="hover:text-secondary">Our Clients</a>
      <a href="/contact.php" class="ml-3 px-4 py-2 bg-secondary text-white rounded-lg hover:bg-accent ">Get a Quote</a>
    </nav>
    <button id="hamburger" class="md:hidden flex flex-col gap-1.5">
      <span class="w-6 h-0.5 bg-slate-800"></span>
      <span class="w-6 h-0.5 bg-slate-800"></span>
      <span class="w-6 h-0.5 bg-slate-800"></span>
    </button>
  </div>
  <div id="mobile-menu" class="hidden md:hidden bg-white shadow-lg">
    <div class="px-6 py-4 flex flex-col gap-4 text-sm">
      <a href="/services.php" class="hover:text-secondary font-semibold text-secondary">Services</a>
      <a href="/about.php" class="hover:text-secondary">About</a>
      <a href="/process.php" class="hover:text-secondary">Process</a>
      <a href="/projects.php" class="hover:text-secondary">Case Studies</a>
      <a href="/blog.php" class="hover:text-secondary">Blog</a>
      <a href="/clients.php" class="hover:text-secondary">Our Clients</a>
      <a href="/contact.php" class="px-4 py-2 bg-secondary text-white rounded-lg hover:bg-accent text-center">Get a Quote</a>
    </div>
  </div>
</header>

<!-- HERO -->
<section class="bg-gradient-to-br from-primary via-slate-900 to-black text-white py-24 pt-32 text-center">
  <div class="max-w-7xl mx-auto px-6">
    <h1 class="text-5xl font-extrabold">Our Services</h1>
    <p class="mt-4 max-w-2xl mx-auto text-white/80">End-to-end technology and marketing solutions for ambitious brands</p>
  </div>
</section>

<!-- SERVICES -->
<section class="max-w-7xl mx-auto px-6 py-20">
  <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
    <?php
    $services = [
      ["Web Development","High-performance, SEO-first websites built on modern stacks with pixel-perfect design.","globe-alt"],
      ["App Development","Cross-platform apps with analytics and rapid release cycles.","device-phone-mobile"],
      ["Social Media Marketing","Content strategy, creative production & community management.","share"],
      ["Performance Marketing","Search, display & paid social optimized for ROAS.","chart-bar"],
      ["Cybersecurity","Hardening, VAPT, WAF & incident response to safeguard assets.","shield-check"],
      ["Blockchain","Smart contracts, dApps, token utilities with audits.","hexagon"],
      ["DevOps & Cloud","CI/CD, Docker/K8s, autoscaling, monitoring & SRE.","cloud"],
      ["AI/ML Solutions","Chatbots, predictive models, RAG pipelines & MLOps.","sparkles"]
    ];
    foreach ($services as $s) {
      $icon = $s[2];
      echo '
      <div class="group relative overflow-hidden rounded-2xl bg-white/80 backdrop-blur border shadow-lg hover:shadow-2xl transition-all hover:-translate-y-1">
        <div class="absolute inset-0 bg-gradient-to-r from-secondary/0 to-accent/0 group-hover:from-secondary/10 group-hover:to-accent/10 transition"></div>
        <div class="p-6 relative z-10">
          <div class="flex items-center justify-center w-12 h-12 rounded-full bg-secondary/10 text-secondary mb-4 group-hover:scale-110 transition-transform">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2">
              <use xlink:href="#'.$icon.'"></use>
            </svg>
          </div>
          <h3 class="font-bold text-lg text-primary">'.$s[0].'</h3>
          <p class="mt-2 text-slate-600">'.$s[1].'</p>
          <span class="mt-3 inline-block text-secondary font-medium opacity-0 group-hover:opacity-100 transition-opacity">Learn more →</span>
        </div>
      </div>';
    }
    ?>
  </div>

  <!-- inline SVG sprite for icons -->
  <svg xmlns="http://www.w3.org/2000/svg" style="display:none">
    <symbol id="globe-alt" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke="currentColor"/><path d="M2 12h20M12 2c3 4 3 16 0 20" stroke="currentColor"/></symbol>
    <symbol id="device-phone-mobile" viewBox="0 0 24 24"><rect x="7" y="2" width="10" height="20" rx="2" stroke="currentColor"/><circle cx="12" cy="18" r="1" fill="currentColor"/></symbol>
    <symbol id="share" viewBox="0 0 24 24"><circle cx="5" cy="12" r="2" fill="currentColor"/><circle cx="19" cy="5" r="2" fill="currentColor"/><circle cx="19" cy="19" r="2" fill="currentColor"/><path d="M7 12l10-7m0 14L7 12" stroke="currentColor"/></symbol>
    <symbol id="chart-bar" viewBox="0 0 24 24"><path d="M3 3v18h18" stroke="currentColor"/><rect x="7" y="10" width="3" height="7" fill="currentColor"/><rect x="12" y="6" width="3" height="11" fill="currentColor"/><rect x="17" y="13" width="3" height="4" fill="currentColor"/></symbol>
    <symbol id="shield-check" viewBox="0 0 24 24"><path d="M12 2l8 4v6c0 5-3 9-8 10-5-1-8-5-8-10V6l8-4z" stroke="currentColor"/><path d="M9 12l2 2 4-4" stroke="currentColor"/></symbol>
    <symbol id="hexagon" viewBox="0 0 24 24"><path d="M4 7l8-5 8 5v10l-8 5-8-5V7z" stroke="currentColor"/></symbol>
    <symbol id="cloud" viewBox="0 0 24 24"><path d="M5 17a4 4 0 010-8 5.5 5.5 0 0110.9-1.5A4 4 0 1119 17H5z" stroke="currentColor"/></symbol>
    <symbol id="sparkles" viewBox="0 0 24 24"><path d="M12 3l1.5 4.5L18 9l-4.5 1.5L12 15l-1.5-4.5L6 9l4.5-1.5L12 3z" stroke="currentColor"/></symbol>
  </svg>
</section>

<!-- CTA -->
<section class="bg-gradient-to-r from-primary to-secondary text-white">
  <div class="max-w-7xl mx-auto px-6 py-16 text-center">
    <h2 class="text-3xl md:text-4xl font-extrabold">Ready to Build Something Extraordinary?</h2>
    <p class="mt-3 text-white/80 max-w-2xl mx-auto">Tell us about your goals. We'll propose a practical roadmap and a transparent budget.</p>
    <a href="/contact.php" class="mt-6 inline-block px-8 py-3 rounded-xl bg-white text-secondary hover:text-accent">Start a Project</a>
  </div>
</section>

<!-- FOOTER -->
<footer class="bg-white border-t">
  <div class="max-w-7xl mx-auto px-6 py-10 grid md:grid-cols-4 gap-8">
    <div>
      <img src="logo.png" alt="TECHNEXA logo" class="h-10">
      <p class="mt-3 text-sm text-slate-600">TECHNEXA is a technology & growth partner for startups and enterprises worldwide.</p>
    </div>
    <div>
      <h4 class="font-semibold mb-3">Services</h4>
      <ul class="space-y-2 text-sm text-slate-600">
        <li>Web & App Development</li><li>AI/ML</li><li>DevOps & Cloud</li><li>Cybersecurity</li><li>Blockchain</li><li>Social & Performance</li>
      </ul>
    </div>
    <div>
      <h4 class="font-semibold mb-3">Company</h4>
      <ul class="space-y-2 text-sm text-slate-600">
        <li><a href="/projects.php">Projects</a></li>
        <li><a href="/clients.php">Clients</a></li>
        <li><a href="/blog.php">Blog</a></li>
        <li><a href="/contact.php">Contact</a></li>
      </ul>
    </div>
    <div>
      <h4 class="font-semibold mb-3">Contact</h4>
      <p class="text-sm text-slate-600">hello@technexa.example<br>+91-00000-00000</p>
    </div>
  </div>
  <div class="text-center text-xs text-slate-500 py-4 border-t">© <?php echo date('Y'); ?> TECHNEXA. All rights reserved.</div>
</footer>

<script>
// mobile menu toggle (robust initialization)
(function(){
  const setup = () => {
    const h=document.getElementById('hamburger'), m=document.getElementById('mobile-menu');
    if (h && m) h.onclick=()=>m.classList.toggle('hidden');
  };
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', setup); else setup();
})();
</script>

</body>
</html>
