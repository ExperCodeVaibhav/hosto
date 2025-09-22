<?php require_once __DIR__ . '/../config/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Blog | TECHNEXA</title>
<meta name="description" content="Latest insights and updates from TECHNEXA team on technology, development, marketing, and industry trends.">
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
      <a href="/blog.php" class="hover:text-secondary font-semibold text-secondary">Blog</a>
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
      <a href="/process.php" class="hover:text-secondary">Process</a>
      <a href="/projects.php" class="hover:text-secondary">Case Studies</a>
      <a href="/blog.php" class="hover:text-secondary font-semibold text-secondary">Blog</a>
      <a href="/clients.php" class="hover:text-secondary">Our Clients</a>
      <a href="/contact.php" class="px-4 py-2 bg-secondary text-white rounded-lg hover:bg-accent text-center">Get a Quote</a>
    </div>
  </div>
</header>

<!-- HERO -->
<section class="bg-gradient-to-br from-primary via-slate-900 to-black text-white py-24 pt-32 text-center">
  <div class="max-w-7xl mx-auto px-6">
    <h1 class="text-5xl font-extrabold">Our Blog</h1>
    <p class="mt-4 max-w-2xl mx-auto text-white/80">Latest insights on technology, development, marketing, and industry trends</p>
  </div>
</section>

<!-- BLOG POSTS -->
<section class="max-w-7xl mx-auto px-6 py-20">
  <?php
  // Get all blog posts
  try {
    $posts = $pdo->query("SELECT * FROM blog_posts ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
  } catch (Exception $e) {
    $posts = [];
  }
  ?>

  <?php if (empty($posts)): ?>
    <!-- No posts message -->
    <div class="text-center py-16">
      <div class="max-w-md mx-auto">
        <svg class="mx-auto h-24 w-24 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
        </svg>
        <h2 class="mt-6 text-2xl font-extrabold text-slate-800">Coming Soon!</h2>
        <p class="mt-2 text-slate-600">We're working on some amazing content for you. Check back soon for our latest insights and updates.</p>
      </div>
    </div>
  <?php else: ?>
    <!-- Blog posts grid -->
    <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
      <?php foreach ($posts as $post): ?>
        <article class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl hover:-translate-y-1 transition-all">
          <!-- Featured image -->
          <div class="h-48 bg-slate-200 overflow-hidden">
            <?php if ($post['image_path']): ?>
              <img src="<?php echo htmlspecialchars($post['image_path']); ?>" 
                   alt="<?php echo htmlspecialchars($post['title']); ?>"
                   class="w-full h-full object-cover"
                   onerror="this.parentElement.innerHTML='<div class=\'w-full h-full bg-gradient-to-br from-secondary/20 to-accent/20 flex items-center justify-center\'><svg class=\'w-12 h-12 text-slate-400\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z\'></path></svg></div>'">
            <?php else: ?>
              <div class="w-full h-full bg-gradient-to-br from-secondary/20 to-accent/20 flex items-center justify-center">
                <svg class="w-12 h-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                </svg>
              </div>
            <?php endif; ?>
          </div>
          
          <!-- Content -->
          <div class="p-6">
            <div class="text-xs text-secondary font-semibold mb-2">
              <?php echo date('M j, Y', strtotime($post['created_at'])); ?>
            </div>
            <h3 class="font-bold text-xl text-primary mb-3 leading-tight">
              <?php echo htmlspecialchars($post['title']); ?>
            </h3>
            <div class="text-slate-600 text-sm leading-relaxed mb-4">
              <?php 
              $content = strip_tags($post['content']);
              echo htmlspecialchars(substr($content, 0, 150)) . (strlen($content) > 150 ? '...' : ''); 
              ?>
            </div>
            <a href="/blog-post.php?slug=<?php echo urlencode($post['slug']); ?>" 
               class="inline-flex items-center text-secondary font-medium hover:text-accent transition-colors">
              Read More
              <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
              </svg>
            </a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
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