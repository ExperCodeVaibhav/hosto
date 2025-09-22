<?php require_once __DIR__ . '/../config/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Our Process | TECHNEXA</title>
<meta name="description" content="Learn about TECHNEXA's proven process - combining agile development with growth marketing to deliver rapid results without compromising quality.">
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
      <a href="/process.php" class="hover:text-secondary font-semibold text-secondary">Process</a>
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
      <a href="/services.php" class="hover:text-secondary">Services</a>
      <a href="/about.php" class="hover:text-secondary">About</a>
      <a href="/process.php" class="hover:text-secondary font-semibold text-secondary">Process</a>
      <a href="/projects.php" class="hover:text-secondary">Case Studies</a>
      <a href="/blog.php" class="hover:text-secondary">Blog</a>
      <a href="/clients.php" class="hover:text-secondary">Our Clients</a>
      <a href="/contact.php" class="px-4 py-2 bg-secondary text-white rounded-lg hover:bg-accent text-center">Get a Quote</a>
    </div>
  </div>
</header>

<!-- HERO -->
<section class="bg-gradient-to-r from-secondary to-accent text-white py-24 pt-32 text-center">
  <div class="max-w-7xl mx-auto px-6">
    <h1 class="text-5xl font-extrabold">Our Process</h1>
    <p class="mt-4 max-w-3xl mx-auto text-white/90 text-lg">We combine agile development with growth marketing to deliver rapid results without compromising quality</p>
  </div>
</section>

<!-- PROCESS STEPS -->
<section class="max-w-7xl mx-auto px-6 py-20">
  <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">
    <?php
      $steps = [
        [
          "01",
          "Discover",
          "Deep dive into your goals, audience and tech stack.",
          "We start by understanding your business objectives, target audience, current technology stack, and challenges. Through detailed discovery sessions, we create a comprehensive project roadmap.",
          "search-circle"
        ],
        [
          "02", 
          "Design",
          "Craft user-centric experiences and secure architectures.",
          "Our design phase focuses on creating intuitive user experiences backed by robust, scalable architectures. We prioritize security, performance, and maintainability from day one.",
          "pencil-square"
        ],
        [
          "03",
          "Develop", 
          "Iterative build with automated testing & CI/CD.",
          "Development happens in iterative sprints with continuous integration and deployment. Every feature is thoroughly tested, and you get regular updates on progress.",
          "code-bracket"
        ],
        [
          "04",
          "Grow",
          "Deploy, monitor and fuel adoption with marketing.",
          "Post-launch, we monitor performance, gather user feedback, and implement growth strategies. Our marketing team helps drive user adoption and business growth.",
          "arrow-trending-up"
        ]
      ];
      foreach ($steps as $st) {
        $number = $st[0];
        $title = $st[1];
        $subtitle = $st[2]; 
        $description = $st[3];
        $icon = $st[4];
        echo '
        <div class="group relative p-8 rounded-2xl bg-white shadow-lg hover:shadow-2xl hover:-translate-y-1 transition-all">
          <div class="absolute top-4 right-4 text-6xl font-black text-slate-100 group-hover:text-secondary/10 transition-colors">'.$number.'</div>
          <div class="relative z-10">
            <div class="flex items-center justify-center w-16 h-16 rounded-full bg-secondary/10 text-secondary mb-6 group-hover:scale-110 transition-transform">
              <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2">
                <use xlink:href="#'.$icon.'"></use>
              </svg>
            </div>
            <h3 class="font-bold text-2xl text-primary mb-2">'.$title.'</h3>
            <p class="text-secondary font-medium mb-4">'.$subtitle.'</p>
            <p class="text-slate-600 leading-relaxed">'.$description.'</p>
          </div>
        </div>';
      }
    ?>
  </div>

  <!-- inline icons sprite -->
  <svg xmlns="http://www.w3.org/2000/svg" style="display:none">
    <symbol id="search-circle" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7" stroke="currentColor"/><line x1="16.65" y1="16.65" x2="21" y2="21" stroke="currentColor"/></symbol>
    <symbol id="pencil-square" viewBox="0 0 24 24"><path d="M4 16v4h4l10-10-4-4L4 16z" stroke="currentColor"/><path d="M14 6l4 4" stroke="currentColor"/></symbol>
    <symbol id="code-bracket" viewBox="0 0 24 24"><path d="M8 9L3 12l5 3M16 9l5 3-5 3" stroke="currentColor"/></symbol>
    <symbol id="arrow-trending-up" viewBox="0 0 24 24"><path d="M3 17l6-6 4 4 7-7" stroke="currentColor"/></symbol>
  </svg>
</section>

<!-- METHODOLOGY -->
<section class="bg-white py-20">
  <div class="max-w-7xl mx-auto px-6">
    <div class="text-center mb-16">
      <h2 class="text-4xl font-extrabold text-primary">Our Methodology</h2>
      <p class="mt-4 text-slate-600 max-w-2xl mx-auto">Time-tested approaches that ensure project success</p>
    </div>
    
    <div class="grid md:grid-cols-2 gap-12 items-center">
      <div>
        <h3 class="text-2xl font-bold text-primary mb-6">Agile Development</h3>
        <ul class="space-y-4">
          <li class="flex items-start gap-3">
            <div class="w-6 h-6 bg-secondary/10 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
              <svg class="w-4 h-4 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
              </svg>
            </div>
            <div>
              <h4 class="font-semibold text-slate-800">2-Week Sprints</h4>
              <p class="text-slate-600">Regular delivery cycles with continuous feedback and iteration</p>
            </div>
          </li>
          <li class="flex items-start gap-3">
            <div class="w-6 h-6 bg-secondary/10 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
              <svg class="w-4 h-4 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
              </svg>
            </div>
            <div>
              <h4 class="font-semibold text-slate-800">Daily Standups</h4>
              <p class="text-slate-600">Keep everyone aligned and quickly resolve blockers</p>
            </div>
          </li>
          <li class="flex items-start gap-3">
            <div class="w-6 h-6 bg-secondary/10 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
              <svg class="w-4 h-4 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
              </svg>
            </div>
            <div>
              <h4 class="font-semibold text-slate-800">Continuous Integration</h4>
              <p class="text-slate-600">Automated testing and deployment ensure quality and speed</p>
            </div>
          </li>
        </ul>
      </div>
      
      <div>
        <h3 class="text-2xl font-bold text-primary mb-6">Growth Marketing</h3>
        <ul class="space-y-4">
          <li class="flex items-start gap-3">
            <div class="w-6 h-6 bg-accent/10 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
              <svg class="w-4 h-4 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
              </svg>
            </div>
            <div>
              <h4 class="font-semibold text-slate-800">Data-Driven Decisions</h4>
              <p class="text-slate-600">Every marketing move backed by analytics and user insights</p>
            </div>
          </li>
          <li class="flex items-start gap-3">
            <div class="w-6 h-6 bg-accent/10 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
              <svg class="w-4 h-4 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
              </svg>
            </div>
            <div>
              <h4 class="font-semibold text-slate-800">A/B Testing</h4>
              <p class="text-slate-600">Continuous optimization of campaigns and user experiences</p>
            </div>
          </li>
          <li class="flex items-start gap-3">
            <div class="w-6 h-6 bg-accent/10 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
              <svg class="w-4 h-4 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
              </svg>
            </div>
            <div>
              <h4 class="font-semibold text-slate-800">Multi-Channel Strategy</h4>
              <p class="text-slate-600">Coordinated approach across all digital marketing channels</p>
            </div>
          </li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- TIMELINE -->
<section class="bg-slate-100 py-20">
  <div class="max-w-7xl mx-auto px-6">
    <div class="text-center mb-16">
      <h2 class="text-4xl font-extrabold text-primary">Project Timeline</h2>
      <p class="mt-4 text-slate-600 max-w-2xl mx-auto">Typical timeline for a full-scale project</p>
    </div>
    
    <div class="grid md:grid-cols-4 gap-8">
      <div class="text-center">
        <div class="w-16 h-16 bg-primary rounded-full flex items-center justify-center mx-auto mb-4 text-white font-bold text-xl">1</div>
        <h3 class="font-bold text-primary mb-2">Week 1-2</h3>
        <h4 class="font-semibold mb-2">Discovery & Planning</h4>
        <p class="text-slate-600 text-sm">Requirements gathering, technical architecture, and project planning</p>
      </div>
      
      <div class="text-center">
        <div class="w-16 h-16 bg-secondary rounded-full flex items-center justify-center mx-auto mb-4 text-white font-bold text-xl">2</div>
        <h3 class="font-bold text-primary mb-2">Week 3-6</h3>
        <h4 class="font-semibold mb-2">Design & Prototype</h4>
        <p class="text-slate-600 text-sm">UI/UX design, wireframes, prototypes, and architecture setup</p>
      </div>
      
      <div class="text-center">
        <div class="w-16 h-16 bg-accent rounded-full flex items-center justify-center mx-auto mb-4 text-white font-bold text-xl">3</div>
        <h3 class="font-bold text-primary mb-2">Week 7-12</h3>
        <h4 class="font-semibold mb-2">Development & Testing</h4>
        <p class="text-slate-600 text-sm">Core development, iterative testing, and feature implementation</p>
      </div>
      
      <div class="text-center">
        <div class="w-16 h-16 bg-primary rounded-full flex items-center justify-center mx-auto mb-4 text-white font-bold text-xl">4</div>
        <h3 class="font-bold text-primary mb-2">Week 13+</h3>
        <h4 class="font-semibold mb-2">Launch & Growth</h4>
        <p class="text-slate-600 text-sm">Production deployment, monitoring, and growth optimization</p>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="bg-gradient-to-r from-primary to-secondary text-white">
  <div class="max-w-7xl mx-auto px-6 py-16 text-center">
    <h2 class="text-3xl md:text-4xl font-extrabold">Ready to Start Your Project?</h2>
    <p class="mt-3 text-white/80 max-w-2xl mx-auto">Let's discuss your goals and create a custom roadmap for success.</p>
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