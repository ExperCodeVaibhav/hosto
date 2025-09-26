<?php
require_once __DIR__ . '/config/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo $post ? htmlspecialchars($post['title']).' | TECHNEXA Blog' : 'Blog Post | TECHNEXA'; ?></title>
<meta name="description" content="<?php echo $post ? substr(strip_tags($post['content']),0,160) : 'Read the latest insights from TECHNEXA.'; ?>">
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

<!-- HEADER (same as blog.php) -->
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
  <div class="max-w-4xl mx-auto px-6">
    <?php if ($post): ?>
      <h1 class="text-5xl font-extrabold"><?php echo htmlspecialchars($post['title']); ?></h1>
      <p class="mt-4 text-white/80 text-sm"><?php echo date('F j, Y', strtotime($post['created_at'])); ?></p>
    <?php else: ?>
      <h1 class="text-5xl font-extrabold">Blog Post Not Found</h1>
    <?php endif; ?>
  </div>
</section>

<!-- BLOG CONTENT -->
<section class="max-w-4xl mx-auto px-6 py-16">
  <?php if ($post): ?>
    <?php if (!empty($post['image_path'])): ?>
      <img src="<?php echo htmlspecialchars($post['image_path']); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" class="rounded-2xl shadow mb-8 w-full object-cover">
    <?php endif; ?>
    <div class="prose max-w-none">
      <?php echo nl2br($post['content']); ?>
    </div>
    <div class="mt-10">
      <a href="blog.php" class="inline-block text-secondary hover:underline">← Back to Blog</a>
    </div>
  <?php else: ?>
    <p class="text-slate-600">We couldn’t find the blog post you’re looking for.</p>
    <div class="mt-6">
      <a href="blog.php" class="inline-block text-secondary hover:underline">← Back to Blog</a>
    </div>
  <?php endif; ?>
</section>

<!-- FOOTER (same as blog.php) -->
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
const setup=()=>{const h=document.getElementById('hamburger'),m=document.getElementById('mobile-menu');if(h&&m)h.onclick=()=>m.classList.toggle('hidden');};
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',setup);else setup();
</script>
</body>
</html>
