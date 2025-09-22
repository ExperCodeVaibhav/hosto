<?php require_once __DIR__ . '/../config/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Our Clients | TECHNEXA</title>
<meta name="description" content="Meet the amazing clients we've had the privilege to work with. Read their testimonials and success stories.">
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
      <a href="/services.php" class="hover:text-secondary">Services</a>
      <a href="/about.php" class="hover:text-secondary">About</a>
      <a href="/process.php" class="hover:text-secondary">Process</a>
      <a href="/projects.php" class="hover:text-secondary">Case Studies</a>
      <a href="/blog.php" class="hover:text-secondary">Blog</a>
      <a href="/clients.php" class="hover:text-secondary font-semibold text-secondary">Our Clients</a>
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
      <a href="/services.php" class="hover:text-secondary">Services</a>
      <a href="/about.php" class="hover:text-secondary">About</a>
      <a href="/process.php" class="hover:text-secondary">Process</a>
      <a href="/projects.php" class="hover:text-secondary">Case Studies</a>
      <a href="/blog.php" class="hover:text-secondary">Blog</a>
      <a href="/clients.php" class="hover:text-secondary font-semibold text-secondary">Our Clients</a>
      <a href="/contact.php" class="px-4 py-2 bg-secondary text-white rounded-lg hover:bg-accent text-center">Get a Quote</a>
    </div>
  </div>
</header>

<!-- HERO -->
<section class="bg-gradient-to-br from-primary via-slate-900 to-black text-white py-24 pt-32 text-center">
  <div class="max-w-7xl mx-auto px-6">
    <h1 class="text-5xl font-extrabold">Our Clients</h1>
    <p class="mt-4 max-w-2xl mx-auto text-white/80">Amazing companies we've had the privilege to work with</p>
  </div>
</section>

<!-- CLIENTS -->
<section class="max-w-7xl mx-auto px-6 py-20">
  <?php
  // Get all clients
  try {
    $clients = $pdo->query("SELECT * FROM clients ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
  } catch (Exception $e) {
    $clients = [];
  }
  ?>

  <?php if (empty($clients)): ?>
    <!-- No clients message -->
    <div class="text-center py-16">
      <div class="max-w-md mx-auto">
        <svg class="mx-auto h-24 w-24 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
        </svg>
        <h2 class="mt-6 text-2xl font-extrabold text-slate-800">Building Amazing Relationships</h2>
        <p class="mt-2 text-slate-600">We're constantly working with incredible companies and startups. Check back soon to see our client portfolio.</p>
      </div>
    </div>
  <?php else: ?>
    <!-- Client testimonials -->
    <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
      <?php foreach ($clients as $client): ?>
        <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl hover:-translate-y-1 transition-all">
          <!-- Client logo/avatar -->
          <div class="flex items-center mb-6">
            <div class="flex-shrink-0 mr-4">
              <?php if ($client['logo_path']): ?>
                <img src="<?php echo htmlspecialchars($client['logo_path']); ?>" 
                     alt="<?php echo htmlspecialchars($client['name']); ?> logo"
                     class="w-16 h-16 rounded-lg object-contain bg-slate-50"
                     onerror="this.parentElement.innerHTML='<div class=\'w-16 h-16 bg-gradient-to-br from-secondary/20 to-accent/20 rounded-lg flex items-center justify-center\'><svg class=\'w-8 h-8 text-slate-400\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4\'></path></svg></div>'">
              <?php else: ?>
                <div class="w-16 h-16 bg-gradient-to-br from-secondary/20 to-accent/20 rounded-lg flex items-center justify-center">
                  <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                  </svg>
                </div>
              <?php endif; ?>
            </div>
            <div>
              <h3 class="font-bold text-xl text-primary">
                <?php echo htmlspecialchars($client['name']); ?>
              </h3>
              <span class="text-sm text-slate-500">
                Client since <?php echo date('M Y', strtotime($client['created_at'])); ?>
              </span>
            </div>
          </div>
          
          <!-- Testimonial -->
          <?php if ($client['testimonial']): ?>
            <div class="relative">
              <svg class="absolute -top-2 -left-2 w-8 h-8 text-secondary/20" fill="currentColor" viewBox="0 0 24 24">
                <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h4v10h-10z"/>
              </svg>
              <p class="text-slate-700 leading-relaxed italic pl-6">
                "<?php echo htmlspecialchars($client['testimonial']); ?>"
              </p>
            </div>
          <?php else: ?>
            <div class="flex items-center justify-center py-8 text-slate-400">
              <svg class="w-12 h-12 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
              </svg>
              <span class="text-slate-500 italic">Trusted partner</span>
            </div>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<!-- Static testimonials from homepage if no database testimonials -->
<?php if (empty($clients)): ?>
<section class="bg-slate-100 py-16">
  <div class="max-w-7xl mx-auto px-6 text-center">
    <h2 class="text-4xl font-extrabold text-primary mb-4">What Our Clients Say</h2>
    <p class="text-slate-600 mb-10 max-w-2xl mx-auto">Here's what some of our clients have shared about working with TECHNEXA</p>
    <div class="grid md:grid-cols-3 gap-6 text-left">
      <div class="p-6 bg-white rounded-xl shadow">
        <div class="mb-4">
          <svg class="w-8 h-8 text-secondary/30" fill="currentColor" viewBox="0 0 24 24">
            <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h4v10h-10z"/>
          </svg>
        </div>
        <p class="text-slate-700 mb-4">"TECHNEXA transformed our outdated portal into a high-performing platform. Traffic doubled within three months."</p>
        <div class="flex items-center">
          <div class="w-10 h-10 bg-gradient-to-br from-secondary/20 to-accent/20 rounded-full flex items-center justify-center mr-3">
            <span class="text-sm font-semibold text-slate-600">FS</span>
          </div>
          <div>
            <span class="font-bold text-slate-800">CTO</span>
            <p class="text-sm text-slate-500">Fintech Startup</p>
          </div>
        </div>
      </div>
      <div class="p-6 bg-white rounded-xl shadow">
        <div class="mb-4">
          <svg class="w-8 h-8 text-secondary/30" fill="currentColor" viewBox="0 0 24 24">
            <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h4v10h-10z"/>
          </svg>
        </div>
        <p class="text-slate-700 mb-4">"Their security audit saved us from a major vulnerability. Professional, fast and thorough."</p>
        <div class="flex items-center">
          <div class="w-10 h-10 bg-gradient-to-br from-secondary/20 to-accent/20 rounded-full flex items-center justify-center mr-3">
            <span class="text-sm font-semibold text-slate-600">RC</span>
          </div>
          <div>
            <span class="font-bold text-slate-800">Head of IT</span>
            <p class="text-sm text-slate-500">Retail Chain</p>
          </div>
        </div>
      </div>
      <div class="p-6 bg-white rounded-xl shadow">
        <div class="mb-4">
          <svg class="w-8 h-8 text-secondary/30" fill="currentColor" viewBox="0 0 24 24">
            <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h4v10h-10z"/>
          </svg>
        </div>
        <p class="text-slate-700 mb-4">"We love their data-driven marketing approach. Our ROAS improved 4x compared to our previous agency."</p>
        <div class="flex items-center">
          <div class="w-10 h-10 bg-gradient-to-br from-secondary/20 to-accent/20 rounded-full flex items-center justify-center mr-3">
            <span class="text-sm font-semibold text-slate-600">EB</span>
          </div>
          <div>
            <span class="font-bold text-slate-800">Marketing Director</span>
            <p class="text-sm text-slate-500">eCommerce Brand</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- CTA -->
<section class="bg-gradient-to-r from-primary to-secondary text-white">
  <div class="max-w-7xl mx-auto px-6 py-16 text-center">
    <h2 class="text-3xl md:text-4xl font-extrabold">Ready to Join Our Success Stories?</h2>
    <p class="mt-3 text-white/80 max-w-2xl mx-auto">Let's discuss how we can help your business grow and succeed like our other amazing clients.</p>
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