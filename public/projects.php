<?php require_once __DIR__ . '/../config/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Case Studies | TECHNEXA</title>
<meta name="description" content="Explore our portfolio of successful projects across web development, AI/ML, DevOps, cybersecurity, blockchain, and marketing.">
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
      <a href="/projects.php" class="hover:text-secondary font-semibold text-secondary">Case Studies</a>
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
      <a href="/process.php" class="hover:text-secondary">Process</a>
      <a href="/projects.php" class="hover:text-secondary font-semibold text-secondary">Case Studies</a>
      <a href="/blog.php" class="hover:text-secondary">Blog</a>
      <a href="/clients.php" class="hover:text-secondary">Our Clients</a>
      <a href="/contact.php" class="px-4 py-2 bg-secondary text-white rounded-lg hover:bg-accent text-center">Get a Quote</a>
    </div>
  </div>
</header>

<!-- HERO -->
<section class="bg-gradient-to-br from-primary via-slate-900 to-black text-white py-24 pt-32 text-center">
  <div class="max-w-7xl mx-auto px-6">
    <h1 class="text-5xl font-extrabold">Case Studies</h1>
    <p class="mt-4 max-w-2xl mx-auto text-white/80">Explore our portfolio of successful projects and the impact we've created</p>
  </div>
</section>

<!-- PROJECTS -->
<section class="max-w-7xl mx-auto px-6 py-20">
  <?php
  // Get all projects
  try {
    $projects = $pdo->query("SELECT * FROM projects ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
  } catch (Exception $e) {
    $projects = [];
  }
  ?>

  <?php if (empty($projects)): ?>
    <!-- No projects message -->
    <div class="text-center py-16">
      <div class="max-w-md mx-auto">
        <svg class="mx-auto h-24 w-24 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
        </svg>
        <h2 class="mt-6 text-2xl font-extrabold text-slate-800">Coming Soon!</h2>
        <p class="mt-2 text-slate-600">We're working on showcasing our amazing projects. Check back soon to see our latest work and success stories.</p>
      </div>
    </div>
  <?php else: ?>
    <!-- Filter by category -->
    <div class="flex flex-wrap justify-center gap-4 mb-12">
      <button class="px-6 py-2 bg-secondary text-white rounded-full hover:bg-accent active" onclick="filterProjects('all')">All Projects</button>
      <button class="px-6 py-2 bg-slate-200 text-slate-700 rounded-full hover:bg-slate-300" onclick="filterProjects('Web Development')">Web Development</button>
      <button class="px-6 py-2 bg-slate-200 text-slate-700 rounded-full hover:bg-slate-300" onclick="filterProjects('App Development')">App Development</button>
      <button class="px-6 py-2 bg-slate-200 text-slate-700 rounded-full hover:bg-slate-300" onclick="filterProjects('AI/ML')">AI/ML</button>
      <button class="px-6 py-2 bg-slate-200 text-slate-700 rounded-full hover:bg-slate-300" onclick="filterProjects('DevOps')">DevOps</button>
      <button class="px-6 py-2 bg-slate-200 text-slate-700 rounded-full hover:bg-slate-300" onclick="filterProjects('Cybersecurity')">Cybersecurity</button>
      <button class="px-6 py-2 bg-slate-200 text-slate-700 rounded-full hover:bg-slate-300" onclick="filterProjects('Blockchain')">Blockchain</button>
      <button class="px-6 py-2 bg-slate-200 text-slate-700 rounded-full hover:bg-slate-300" onclick="filterProjects('Marketing')">Marketing</button>
    </div>

    <!-- Projects grid -->
    <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3" id="projects-grid">
      <?php foreach ($projects as $project): ?>
        <article class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl hover:-translate-y-1 transition-all project-card" data-category="<?php echo htmlspecialchars($project['category']); ?>">
          <!-- Project image -->
          <div class="h-48 bg-slate-200 overflow-hidden">
            <?php if ($project['image_path']): ?>
              <img src="<?php echo htmlspecialchars($project['image_path']); ?>" 
                   alt="<?php echo htmlspecialchars($project['title']); ?>"
                   class="w-full h-full object-cover"
                   onerror="this.parentElement.innerHTML='<div class=\'w-full h-full bg-gradient-to-br from-secondary/20 to-accent/20 flex items-center justify-center\'><svg class=\'w-12 h-12 text-slate-400\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10\'></path></svg></div>'">
            <?php else: ?>
              <div class="w-full h-full bg-gradient-to-br from-secondary/20 to-accent/20 flex items-center justify-center">
                <svg class="w-12 h-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                </svg>
              </div>
            <?php endif; ?>
          </div>
          
          <!-- Content -->
          <div class="p-6">
            <div class="text-xs text-secondary font-semibold mb-2 uppercase tracking-wide">
              <?php echo htmlspecialchars($project['category']); ?>
            </div>
            <h3 class="font-bold text-xl text-primary mb-3 leading-tight">
              <?php echo htmlspecialchars($project['title']); ?>
            </h3>
            <div class="text-slate-600 text-sm leading-relaxed mb-4">
              <?php 
              echo htmlspecialchars(substr($project['description'], 0, 120)) . (strlen($project['description']) > 120 ? '...' : ''); 
              ?>
            </div>
            <div class="flex items-center justify-between">
              <span class="text-xs text-slate-500">
                <?php echo date('M j, Y', strtotime($project['created_at'])); ?>
              </span>
              <button class="inline-flex items-center text-secondary font-medium hover:text-accent transition-colors" onclick="openProjectModal(<?php echo htmlspecialchars(json_encode($project)); ?>)">
                View Details
                <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
              </button>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<!-- Project Modal -->
<div id="project-modal" class="hidden fixed inset-0 z-50 overflow-y-auto">
  <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
    <div class="fixed inset-0 transition-opacity" onclick="closeProjectModal()">
      <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
    </div>
    <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
      <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
        <div class="sm:flex sm:items-start">
          <div class="w-full">
            <div class="flex justify-between items-start mb-4">
              <h3 class="text-2xl font-bold text-primary" id="modal-title"></h3>
              <button onclick="closeProjectModal()" class="text-slate-400 hover:text-slate-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
              </button>
            </div>
            <div class="mb-4">
              <span class="text-xs text-secondary font-semibold uppercase tracking-wide" id="modal-category"></span>
            </div>
            <div class="mb-4" id="modal-image-container"></div>
            <p class="text-slate-700 leading-relaxed" id="modal-description"></p>
          </div>
        </div>
      </div>
      <div class="bg-slate-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
        <a href="/contact.php" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-secondary text-base font-medium text-white hover:bg-accent sm:ml-3 sm:w-auto sm:text-sm">
          Start Similar Project
        </a>
        <button type="button" onclick="closeProjectModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 sm:mt-0 sm:w-auto sm:text-sm">
          Close
        </button>
      </div>
    </div>
  </div>
</div>

<!-- CTA -->
<section class="bg-gradient-to-r from-primary to-secondary text-white">
  <div class="max-w-7xl mx-auto px-6 py-16 text-center">
    <h2 class="text-3xl md:text-4xl font-extrabold">Ready to Build Something Extraordinary?</h2>
    <p class="mt-3 text-white/80 max-w-2xl mx-auto">Let's create your next success story together.</p>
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
// Mobile menu toggle (robust initialization)
(function(){
  const setup = () => {
    const h=document.getElementById('hamburger'), m=document.getElementById('mobile-menu');
    if (h && m) h.onclick=()=>m.classList.toggle('hidden');
  };
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', setup); else setup();
})();

// Project filtering
function filterProjects(category) {
  const cards = document.querySelectorAll('.project-card');
  const buttons = document.querySelectorAll('button[onclick^="filterProjects"]');
  
  // Update button states
  buttons.forEach(btn => {
    btn.classList.remove('bg-secondary', 'text-white', 'active');
    btn.classList.add('bg-slate-200', 'text-slate-700');
  });
  event.target.classList.remove('bg-slate-200', 'text-slate-700');
  event.target.classList.add('bg-secondary', 'text-white', 'active');
  
  // Filter cards
  cards.forEach(card => {
    if (category === 'all' || card.dataset.category === category) {
      card.style.display = 'block';
    } else {
      card.style.display = 'none';
    }
  });
}

// Project modal
function openProjectModal(project) {
  document.getElementById('modal-title').textContent = project.title;
  document.getElementById('modal-category').textContent = project.category;
  document.getElementById('modal-description').textContent = project.description;
  
  const imageContainer = document.getElementById('modal-image-container');
  if (project.image_path) {
    imageContainer.innerHTML = `<img src="${project.image_path}" alt="${project.title}" class="w-full h-64 object-cover rounded-lg mb-4">`;
  } else {
    imageContainer.innerHTML = '<div class="w-full h-64 bg-gradient-to-br from-secondary/20 to-accent/20 rounded-lg mb-4 flex items-center justify-center"><svg class="w-16 h-16 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg></div>';
  }
  
  document.getElementById('project-modal').classList.remove('hidden');
}

function closeProjectModal() {
  document.getElementById('project-modal').classList.add('hidden');
}
</script>

</body>
</html>