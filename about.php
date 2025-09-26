<?php require_once __DIR__ . '/config/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>About Us | TECHNEXA</title>
<meta name="description" content="Learn about TECHNEXA - a multidisciplinary team of engineers, marketers and designers dedicated to delivering technology that drives growth.">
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

<!-- HEADER with hamburger -->
<header class="fixed top-0 w-full bg-white/100 backdrop-blur z-50 shadow-sm">
  <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
    <a href="/" class="flex items-center gap-3">
      <img src="logo.png" alt="TECHNEXA" class="h-20 w-30 bg-transparent">
      <span class="font-extrabold text-xl">TECHNEXA</span>
    </a>
    <nav id="nav-links" class="hidden md:flex gap-6 text-sm">
      <a href="services.php" class="hover:text-secondary">Services</a>
      <a href="about.php" class="hover:text-secondary">About</a>
      <a href="process.php" class="hover:text-secondary">Process</a>
      <a href="projects.php" class="hover:text-secondary">Case Studies</a>
      <a href="blog.php" class="hover:text-secondary">Blog</a>
      <a href="clients.php" class="hover:text-secondary">Our Clients</a>
      <a href="contact.php" class="ml-3 px-4 py-2 bg-secondary text-white rounded-lg hover:bg-accent ">Get a Quote</a>
    </nav>
    <button id="hamburger" class="md:hidden flex flex-col gap-1.5">
      <span class="w-6 h-0.5 bg-slate-800"></span>
      <span class="w-6 h-0.5 bg-slate-800"></span>
      <span class="w-6 h-0.5 bg-slate-800"></span>
    </button>
  </div>
  <div id="mobile-menu" class="hidden md:hidden bg-white shadow-lg">
    <div class="px-6 py-4 flex flex-col gap-4 text-sm">
      <a href="services.php" class="hover:text-secondary">Services</a>
      <a href="about.php" class="hover:text-secondary">About</a>
      <a href="process.php" class="hover:text-secondary">Process</a>
      <a href="projects.php" class="hover:text-secondary">Case Studies</a>
      <a href="blog.php" class="hover:text-secondary">Blog</a>
      <a href="clients.php" class="hover:text-secondary">Our Clients</a>
      <a href="contact.php" class="px-4 py-2 bg-secondary text-white rounded-lg hover:bg-accent text-center">Get a Quote</a>
    </div>
  </div>
</header>
<!-- HERO -->
<section class="bg-gradient-to-br from-primary via-slate-900 to-black text-white py-24 pt-32 text-center">
  <div class="max-w-7xl mx-auto px-6">
    <h1 class="text-5xl font-extrabold">About <span class="text-secondary">TECHNEXA</span></h1>
    <p class="mt-4 max-w-2xl mx-auto text-white/80">We are a multidisciplinary team dedicated to delivering technology that drives growth</p>
  </div>
</section>

<!-- ABOUT CONTENT -->
<section class="max-w-7xl mx-auto px-6 py-20 grid lg:grid-cols-2 gap-12 items-center">
  <!-- left: text -->
  <div>
    <h2 class="text-4xl md:text-5xl font-extrabold text-primary mb-6">Our Story</h2>
    <div class="space-y-4 text-slate-700 text-lg leading-relaxed">
      <p>We are a multidisciplinary team of engineers, marketers and designers dedicated to delivering technology that drives growth. From startup MVPs to enterprise transformation, our philosophy stays the same: build fast, secure and scalable products, then help them reach the right audience.</p>
      <p>Founded with the vision of bridging the gap between cutting-edge technology and business growth, TECHNEXA has evolved into a trusted partner for companies looking to accelerate their digital transformation journey.</p>
      <p>Our team combines deep technical expertise with strategic thinking, ensuring that every solution we build not only meets today's needs but scales for tomorrow's opportunities.</p>
    </div>
  </div>
  <!-- right: image -->
  <div class="relative">
    <img src="team.png" alt="TECHNEXA Team" class="rounded-2xl shadow-xl object-cover w-full h-96">
    <div class="absolute -inset-4 bg-secondary/10 rounded-3xl blur-3xl -z-10"></div>
  </div>
</section>

<!-- LEADERSHIP -->
<section class="bg-slate-100 py-20">
  <div class="max-w-7xl mx-auto px-6">
    <div class="text-center mb-12">
      <h2 class="text-4xl font-extrabold text-primary">Our Leadership</h2>
      <p class="mt-4 text-slate-600 max-w-2xl mx-auto">Meet the people driving TECHNEXA’s vision and growth.</p>
    </div>
    <div class="grid sm:grid-cols-2 gap-12">
      
      <!-- Founder & CEO -->
      <div class="bg-white rounded-2xl shadow-lg p-8 text-center hover:shadow-2xl transition">
        <img src="founder.png" alt="Founder & CEO" class="w-32 h-32 rounded-full mx-auto object-cover mb-4">
        <h3 class="text-xl font-bold text-primary">Vaibhav Srivastav</h3>
        <p class="text-secondary font-semibold">Founder & CEO</p>
        <p class="mt-3 text-slate-600 text-sm leading-relaxed">
          A technology-first entrepreneur who has steered TECHNEXA from a small dev shop into a full-service digital agency. Under his leadership the team has successfully delivered over 50 high-impact web, app and AI projects across diverse industries.
        </p>
      </div>
      
      <!-- Co-Founder -->
      <div class="bg-white rounded-2xl shadow-lg p-8 text-center hover:shadow-2xl transition">
        <img src="cofounder.jpg" alt="Co-Founder & COO" class="w-32 h-32 rounded-full mx-auto object-cover mb-4">
        <h3 class="text-xl font-bold text-primary">Kunal Chauhan</h3>
        <p class="text-secondary font-semibold">Co-Founder & CTO</p>
        <p class="mt-3 text-slate-600 text-sm leading-relaxed">
          A hands-on builder with a passion for scalable, secure systems. He leads operations and delivery at TECHNEXA, ensuring every website, app and cloud deployment meets world-class standards and keeps clients’ growth on track.
        </p>
      </div>

    </div>
  </div>
</section>


<!-- WHY CHOOSE US -->
<section class="bg-white py-20">
  <div class="max-w-7xl mx-auto px-6">
    <div class="text-center mb-16">
      <h2 class="text-4xl font-extrabold text-primary">Why Choose TECHNEXA?</h2>
      <p class="mt-4 text-slate-600 max-w-2xl mx-auto">We bring together the best of technology, strategy, and creativity to deliver exceptional results</p>
    </div>
    
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
      <div class="text-center">
        <div class="w-16 h-16 bg-secondary/10 rounded-full flex items-center justify-center mx-auto mb-4">
          <svg class="w-8 h-8 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
          </svg>
        </div>
        <h3 class="text-xl font-bold text-primary mb-2">50+ Successful Launches</h3>
        <p class="text-slate-600">Digital launches across industries with proven results</p>
      </div>
      
      <div class="text-center">
        <div class="w-16 h-16 bg-secondary/10 rounded-full flex items-center justify-center mx-auto mb-4">
          <svg class="w-8 h-8 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5-6a9 9 0 110 18 9 9 0 010-18z"></path>
          </svg>
        </div>
        <h3 class="text-xl font-bold text-primary mb-2">ISO-Level Security</h3>
        <p class="text-slate-600">Security and compliance practices you can trust</p>
      </div>
      
      <div class="text-center">
        <div class="w-16 h-16 bg-secondary/10 rounded-full flex items-center justify-center mx-auto mb-4">
          <svg class="w-8 h-8 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
          </svg>
        </div>
        <h3 class="text-xl font-bold text-primary mb-2">24×7 Support</h3>
        <p class="text-slate-600">Dedicated support for mission-critical systems</p>
      </div>
      
      <div class="text-center">
        <div class="w-16 h-16 bg-secondary/10 rounded-full flex items-center justify-center mx-auto mb-4">
          <svg class="w-8 h-8 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
          </svg>
        </div>
        <h3 class="text-xl font-bold text-primary mb-2">Certified Experts</h3>
        <p class="text-slate-600">AWS, Azure, GCP, Meta Ads and Google Ads certified</p>
      </div>
      
      <div class="text-center">
        <div class="w-16 h-16 bg-secondary/10 rounded-full flex items-center justify-center mx-auto mb-4">
          <svg class="w-8 h-8 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zM21 5a2 2 0 00-2-2h-4a2 2 0 00-2 2v12a4 4 0 004 4h2z"></path>
          </svg>
        </div>
        <h3 class="text-xl font-bold text-primary mb-2">In-House Design</h3>
        <p class="text-slate-600">UX/UI designers & brand storytellers</p>
      </div>
      
      <div class="text-center">
        <div class="w-16 h-16 bg-secondary/10 rounded-full flex items-center justify-center mx-auto mb-4">
          <svg class="w-8 h-8 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
          </svg>
        </div>
        <h3 class="text-xl font-bold text-primary mb-2">Data-Driven Marketing</h3>
        <p class="text-slate-600">Transparent reporting and proven results</p>
      </div>
    </div>
  </div>
</section>

<!-- VALUES -->
<section class="bg-slate-100 py-20">
  <div class="max-w-7xl mx-auto px-6 text-center">
    <h2 class="text-4xl font-extrabold text-primary mb-4">Our Values</h2>
    <p class="text-slate-600 mb-12 max-w-2xl mx-auto">The principles that guide everything we do</p>
    
    <div class="grid md:grid-cols-3 gap-8 text-left">
      <div class="p-8 bg-white rounded-xl shadow-lg">
        <div class="w-12 h-12 bg-secondary/10 rounded-full flex items-center justify-center mb-6">
          <svg class="w-6 h-6 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
          </svg>
        </div>
        <h3 class="text-2xl font-bold text-primary mb-4">Speed & Quality</h3>
        <p class="text-slate-600">We believe in building fast without compromising on quality. Our agile approach ensures rapid delivery while maintaining the highest standards.</p>
      </div>
      
      <div class="p-8 bg-white rounded-xl shadow-lg">
        <div class="w-12 h-12 bg-secondary/10 rounded-full flex items-center justify-center mb-6">
          <svg class="w-6 h-6 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
          </svg>
        </div>
        <h3 class="text-2xl font-bold text-primary mb-4">Security First</h3>
        <p class="text-slate-600">Security isn't an afterthought—it's built into every layer. We follow industry best practices to protect your data and users.</p>
      </div>
      
      <div class="p-8 bg-white rounded-xl shadow-lg">
        <div class="w-12 h-12 bg-secondary/10 rounded-full flex items-center justify-center mb-6">
          <svg class="w-6 h-6 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
          </svg>
        </div>
        <h3 class="text-2xl font-bold text-primary mb-4">Client Partnership</h3>
        <p class="text-slate-600">We work as an extension of your team. Your success is our success, and we're committed to long-term partnerships.</p>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="bg-gradient-to-r from-primary to-secondary text-white">
  <div class="max-w-7xl mx-auto px-6 py-16 text-center">
    <h2 class="text-3xl md:text-4xl font-extrabold">Ready to Build Something Extraordinary?</h2>
    <p class="mt-3 text-white/80 max-w-2xl mx-auto">Let's discuss how our expertise can help accelerate your business goals.</p>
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
        <li><a href="projects.php">Projects</a></li>
        <li><a href="clients.php">Clients</a></li>
        <li><a href="contact.php">Contact</a></li>
      </ul>
    </div>
    <div>
      <h4 class="font-semibold mb-3">Contact</h4>
      <p class="text-sm text-slate-600">technexa@technexasolutions.in<br>+91-81070-25579</p>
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