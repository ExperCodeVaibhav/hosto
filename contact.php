<?php
require_once __DIR__ . '/config/db.php';

$status = null; // 'ok' | 'fail'
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Honeypot (blocks bots)
  $hp = trim($_POST['company'] ?? '');
  $name    = trim($_POST['name'] ?? '');
  $email   = trim($_POST['email'] ?? '');
  $phone   = trim($_POST['phone'] ?? '');
  $service = trim($_POST['service'] ?? '');
  $message = trim($_POST['message'] ?? '');

  if ($hp !== '') {
    $status = 'fail';
    $err = 'Spam detected.';
  } elseif (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL) || !$message) {
    $status = 'fail';
    $err = 'Please provide a valid name, email and message.';
  } else {
    // 1) Save to DB (best-effort)
    try {
      $stmt = $pdo->prepare("INSERT INTO messages (name,email,phone,service,message) VALUES (?,?,?,?,?)");
      $stmt->execute([$name,$email,$phone,$service,$message]);
    } catch (Throwable $e) {
      // Optional: log this if you want
    }

    // 2) Send Email
    $to       = 'technexa@technexasolutions.in';
    $from     = 'no-reply@technexasolutions.in'; // change if needed to a real mailbox on your domain
    $subject  = "New enquiry from $name — TECHNEXA Contact Form";
    $body     = "New enquiry from TECHNEXA website\n\n"
              . "Name: $name\n"
              . "Email: $email\n"
              . "Phone: $phone\n"
              . "Service: $service\n\n"
              . "Message:\n$message\n\n"
              . "IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'unknown') . "\n"
              . "Time: " . date('Y-m-d H:i:s');

    $headers  = "From: TECHNEXA <{$from}>\r\n";
    $headers .= "Reply-To: {$name} <{$email}>\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    if (@mail($to, $subject, $body, $headers)) {
      $status = 'ok';
      // Clear posted values after success
      $name = $email = $phone = $service = $message = '';
    } else {
      $status = 'fail';
      $err = 'We couldn’t send your message. Please email us at technexa@technexasolutions.in.';
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Contact Us | TECHNEXA</title>
<meta name="description" content="Get in touch with TECHNEXA for web, app, AI/ML, DevOps, cybersecurity and marketing services.">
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
<style>
.fade-in-up{opacity:0;transform:translateY(20px);transition:opacity .8s ease,transform .8s ease;}
.fade-in-up.show{opacity:1;transform:none;}
</style>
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
<section class="relative overflow-hidden text-white pt-28 pb-32">
  <video class="absolute inset-0 w-full h-full object-cover" autoplay muted loop playsinline>
    <source src="hero.mp4" type="video/mp4">
  </video>
  <div class="absolute inset-0 bg-gradient-to-br from-primary/90 via-slate-900/80 to-black/80"></div>

  <div class="relative max-w-7xl mx-auto px-6 text-center">
    <h1 class="text-5xl md:text-6xl font-extrabold leading-tight fade-in-up">
      Contact Us
    </h1>
    <p class="mt-6 text-lg md:text-xl text-slate-200 fade-in-up">
      Have a project in mind? Fill out the form below and we’ll get back to you within 24 hours.
    </p>
  </div>
</section>

<!-- CONTACT FORM + INFO -->
<section class="max-w-7xl mx-auto px-6 py-20">
  <div class="grid md:grid-cols-2 gap-12">
    <!-- left: form -->
    <div class="p-8 bg-white/80 backdrop-blur rounded-2xl shadow-lg">
      <h2 class="text-3xl font-extrabold text-primary mb-6">Send us a message</h2>

      <?php if ($status === 'ok'): ?>
        <div class="mb-6 rounded-xl border border-teal-200 bg-teal-50 px-4 py-3 text-teal-800">
          Thank you! Your message has been sent. We’ll reply shortly.
        </div>
      <?php elseif ($status === 'fail'): ?>
        <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-rose-800">
          <?php echo htmlspecialchars($err); ?>
        </div>
      <?php endif; ?>

      <form action="contact.php" method="post" class="space-y-5">
        <!-- honeypot -->
        <input type="text" name="company" class="hidden" tabindex="-1" autocomplete="off">

        <div>
          <label for="name" class="block text-sm font-medium text-slate-700">Name</label>
          <input type="text" name="name" id="name" required
                 value="<?php echo htmlspecialchars($name ?? ''); ?>"
                 class="mt-1 block w-full rounded-lg border-0 bg-slate-100 focus:ring-2 focus:ring-secondary">
        </div>

        <div>
          <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
          <input type="email" name="email" id="email" required
                 value="<?php echo htmlspecialchars($email ?? ''); ?>"
                 class="mt-1 block w-full rounded-lg border-0 bg-slate-100 focus:ring-2 focus:ring-secondary">
        </div>

        <div>
          <label for="phone" class="block text-sm font-medium text-slate-700">Phone</label>
          <input type="text" name="phone" id="phone"
                 value="<?php echo htmlspecialchars($phone ?? ''); ?>"
                 class="mt-1 block w-full rounded-lg border-0 bg-slate-100 focus:ring-2 focus:ring-secondary">
        </div>

        <div>
          <label for="service" class="block text-sm font-medium text-slate-700">Service Interested In</label>
          <select name="service" id="service"
                  class="mt-1 block w-full rounded-lg border-0 bg-slate-100 focus:ring-2 focus:ring-secondary">
            <?php
              $opts = ["Web Development","App Development","AI/ML Solutions","DevOps & Cloud","Cybersecurity","Blockchain","Social & Performance Marketing"];
              $cur  = $service ?? '';
              foreach ($opts as $o) {
                $sel = ($cur === $o) ? 'selected' : '';
                echo "<option $sel>".htmlspecialchars($o)."</option>";
              }
            ?>
          </select>
        </div>

        <div>
          <label for="message" class="block text-sm font-medium text-slate-700">Message</label>
          <textarea name="message" id="message" rows="5" required
                    class="mt-1 block w-full rounded-lg border-0 bg-slate-100 focus:ring-2 focus:ring-secondary"><?php echo htmlspecialchars($message ?? ''); ?></textarea>
        </div>

        <button type="submit" class="w-full px-6 py-3 bg-secondary text-white rounded-xl hover:bg-accent">
          Send Message
        </button>
      </form>
    </div>

    <!-- right: contact info -->
    <div class="space-y-6">
      <h2 class="text-3xl font-extrabold text-primary">Get in touch</h2>
      <p class="text-slate-700">Whether you need a quote, a demo or just have a question, our team is happy to talk.</p>
      <div class="p-6 bg-white/80 backdrop-blur rounded-2xl shadow">
        <h3 class="font-bold text-primary mb-2">Contact Details</h3>
        <p class="text-slate-700">technexa@technexasolutions.in<br>+91-81070-25579</p>
        <p class="mt-3 text-slate-700">TECHNEXA Solutions<br>123 Business Street<br>Mumbai, India</p>
      </div>
      <div class="p-6 bg-white/80 backdrop-blur rounded-2xl shadow">
        <h3 class="font-bold text-primary mb-2">Business Hours</h3>
        <p class="text-slate-700">Mon–Fri: 9:00 – 18:00 IST<br>Sat: 10:00 – 14:00 IST</p>
      </div>
    </div>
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
// animate fade-in
const observer=new IntersectionObserver((entries)=>{
  entries.forEach(e=>{if(e.isIntersecting)e.target.classList.add('show');});
});
document.querySelectorAll('.fade-in-up').forEach(el=>observer.observe(el));

// mobile menu toggle
const hamburger=document.getElementById('hamburger');
const mobileMenu=document.getElementById('mobile-menu');
if (hamburger && mobileMenu) {
  hamburger.addEventListener('click',()=>{mobileMenu.classList.toggle('hidden');});
}
</script>
</body>
</html>
