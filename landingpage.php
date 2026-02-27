<?php
session_start();

// Jika user sudah login, jangan kasih lihat landing page, langsung lempar ke Home (index.php)
if (isset($_SESSION['status']) && $_SESSION['status'] == "login") {
    header("location:index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Karya Arsip. | Digital Archive</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
/* --- RESET & GLOBAL --- */
* { margin: 0; padding: 0; box-sizing: border-box; }

body {
    background-color: #ffffff; /* Warm vintage beige */
    color: #1a1a1a;
    font-family: 'Poppins', sans-serif;
    overflow-x: hidden;
    line-height: 1.5;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 40px;
}

/* --- ANIMATIONS --- */
.reveal-box { overflow: hidden; height: auto; }
.reveal-text { 
    display: inline-block; 
    transform: translateY(110%); 
    animation: revealUp 1s cubic-bezier(0.77, 0, 0.175, 1) forwards; 
}
@keyframes revealUp { to { transform: translateY(0); } }

.fade-in-up { opacity: 0; transform: translateY(30px); transition: 0.8s ease-out; }
.fade-in-up.visible { opacity: 1; transform: translateY(0); }
.fade-in { opacity: 0; transition: 1.2s ease-in; }
.fade-in.visible { opacity: 1; }

@keyframes floating {
    0%, 100% { transform: translateY(0) rotate(0deg); }
    50% { transform: translateY(-20px) rotate(3deg); }
}

/* --- HEADER & DIVIDER --- */
header { padding-top: 20px; }
.header-content { display: flex; justify-content: space-between; align-items: center; padding-bottom: 20px; }
.logo { font-weight: 700; font-size: 1.6rem; letter-spacing: -1px; }
.btn-black { 
    background: #000; color: #fff; padding: 10px 24px; border-radius: 50px; 
    text-decoration: none; font-size: 0.9rem; font-weight: 500; transition: 0.3s;
}
.btn-black:hover { transform: scale(1.05); }

.divider { border: 0; border-top: 1px solid #d1cfc8; margin-bottom: 20px; }

/* --- HERO SECTION --- */
.hero-wrapper { 
    display: flex; 
    align-items: center; 
    gap: 40px; 
    padding: 40px 0;
}

.hero-text { flex: 1.5; }
.hero-title { font-size: 7.5rem; font-weight: 700; line-height: 0.9; margin-bottom: 30px; letter-spacing: -4px; }
.hero-subtitle { font-size: 1.2rem; margin-bottom: 35px; max-width: 480px; color: #333; }
.btn-green { 
    background: #5a4d28; color: #fff; padding: 14px 35px; border-radius: 50px; 
    text-decoration: none; display: inline-block; transition: 0.3s;
}
.btn-green:hover { background: #5a4d28; box-shadow: 0 10px 20px rgba(90, 77, 40, 0.2); }

/* Right Side Animation */
.hero-visual { flex: 1; position: relative; height: 400px; display: flex; justify-content: center; align-items: center; }
.floating-tag {
    position: absolute; padding: 12px 24px; border-radius: 50px; background: rgba(255,255,255,0.5);
    border: 1px solid #d1cfc8; font-size: 0.9rem; font-weight: 500; color: #444;
    animation: floating 5s ease-in-out infinite;
}
.t1 { top: 10%; right: 20%; animation-delay: 0s; }
.t2 { top: 45%; left: 10%; animation-delay: 1s; background: #5a4d28; color: #fff; }
.t3 { bottom: 20%; right: 15%; animation-delay: 2s; }
.t4 { bottom: 10%; left: 30%; animation-delay: 0.5s; font-style: italic; }

/* --- ABOUT & ACCORDION --- */
.about { margin-bottom: 80px; }
.about-title { font-weight: 700; font-size: 1.2rem; margin-bottom: 15px; }
.about-text { max-width: 800px; font-size: 1.1rem; color: #222; }

.accordion-section { margin-bottom: 100px; }
.accordion-item { border-top: 1px solid #d1cfc8; }
.accordion-item:last-child { border-bottom: 1px solid #d1cfc8; }
.accordion-header { display: flex; justify-content: space-between; padding: 25px 0; cursor: pointer; font-size: 1.2rem; font-weight: 500; }
.accordion-header i { transition: 0.5s; font-size: 0.8rem; }

.accordion-content { max-height: 0; overflow: hidden; transition: 0.6s cubic-bezier(0.4, 0, 0.2, 1); }
.accordion-content ul { list-style: none; padding-bottom: 25px; }
.accordion-content li { 
    padding: 8px 0; font-size: 1.05rem; color: #555; opacity: 0; transform: translateX(-15px);
    transition: 0.4s; transition-delay: calc(var(--i) * 0.1s);
}
.accordion-item.active .accordion-content { max-height: 1500px; } /* Support FAQ content height */
.accordion-item.active .accordion-content li { opacity: 1; transform: translateX(0); }
.accordion-item.active i { transform: rotate(180deg); }

/* --- FOOTER --- */
footer { text-align: center; padding-bottom: 60px; }
.social-icons { margin-bottom: 30px; }
.social-icons a { color: #000; font-size: 1.3rem; margin: 0 15px; text-decoration: none; opacity: 0.8; transition: 0.3s; }
.social-icons a:hover { opacity: 0.4; }
.footer-links a { font-size: 0.9rem; color: #1a1a1a; text-decoration: none; margin: 0 10px; }
.copyright { font-size: 0.8rem; color: #777; margin-top: 15px; }

@media (max-width: 1024px) {
    .hero-title { font-size: 5.5rem; }
}

@media (max-width: 768px) {
    .container { padding: 0 25px; }
    .hero-wrapper { flex-direction: column; text-align: center; justify-content: center; min-height: auto; padding: 40px 0; }
    .hero-title { font-size: 4rem; letter-spacing: -2px; }
    .hero-subtitle { margin: 0 auto 30px; }
    .hero-visual { width: 100%; height: 300px; margin-top: 20px; }
    .t1 { top: 0; right: 10%; }
    .t2 { left: 0; top: 30%; }
}
</style>

</head>
<body>

<header class="container">
<div class="header-content fade-in">
<h1 class="logo">Karya Arsip.</h1>
<a href="login.php" class="btn-black">Get started</a>
</div>
<hr class="divider">
</header>

<section class="hero container">
<div class="hero-wrapper">
<div class="hero-text">
<h2 class="hero-title">
<div class="reveal-box"><span class="reveal-text">Human</span></div>
<div class="reveal-box"><span class="reveal-text" style="animation-delay: 0.15s;">stories</span></div>
<div class="reveal-box"><span class="reveal-text" style="animation-delay: 0.3s;">& ideas</span></div>
</h2>
<p class="hero-subtitle fade-in-up">A place to read, write, create, and discover meaningful works.</p>
<a href="login.php" class="btn-green fade-in-up">Start reading</a>
</div>

<div class="hero-visual">
<div class="floating-tag t1">Literature</div>
<div class="floating-tag t2">Digital Art</div>
<div class="floating-tag t3">Critical Thinking</div>
<div class="floating-tag t4">Culture</div>
</div>
</div>
</section>

<section class="about container fade-in-up">
<h3 class="about-title">Karya Arsip.</h3>
<p class="about-text">
Karya Arsip is a digital archive that promotes literacy and creative expression across literature, art, and design. It offers an organized platform for publishing, discovering, and preserving works that inspire critical thinking and cultural appreciation.
</p>
</section>

<section class="accordion-section container fade-in-up">
<div class="accordion-item">
<div class="accordion-header" onclick="toggleAccordion(this)">
<span>Explore</span><i class="fas fa-chevron-down"></i>
</div>
<div class="accordion-content">
<ul>
<li style="--i:1">Sastra</li>
<li style="--i:2">Seni</li>
<li style="--i:3">Design</li>
<li style="--i:4">Search</li>
</ul>
</div>
</div>

<div class="accordion-item">
<div class="accordion-header" onclick="toggleAccordion(this)">
<span>Create</span><i class="fas fa-chevron-down"></i>
</div>
<div class="accordion-content">
<ul>
<li style="--i:1">Upload Karya</li>
<li style="--i:2">Guidelines</li>
</ul>
</div>
</div>

<div class="accordion-item">
<div class="accordion-header" onclick="toggleAccordion(this)">
<span>About</span><i class="fas fa-chevron-down"></i>
</div>
<div class="accordion-content">
<ul>
<li style="--i:1">Tentang Kami</li>
<li style="--i:2">Donate</li>
</ul>
</div>
</div>

<div class="accordion-item">
<div class="accordion-header" onclick="toggleAccordion(this)">
<span>Help</span><i class="fas fa-chevron-down"></i>
</div>
<div class="accordion-content">
    
    <?php include 'faq.php'; ?>

</div>
</div>
</section>

<footer class="container fade-in">
<div class="social-icons">
<a href="#"><i class="fab fa-facebook-f"></i></a>
<a href="#"><i class="fab fa-youtube"></i></a>
<a href="#"><i class="fab fa-instagram"></i></a>
<a href="#"><i class="fab fa-tiktok"></i></a>
<a href="#"><i class="fab fa-pinterest-p"></i></a>
<a href="#"><i class="fab fa-x-twitter"></i></a>
<a href="#"><i class="fab fa-linkedin-in"></i></a>
</div>
<div class="footer-links">
<a href="#">Terms of Use</a>
<a href="#">Privacy Policy</a>
</div>
<p class="copyright">© 2006–2026 KaryaArsip.com, Inc</p>
</footer>

<script>
function toggleAccordion(element) {
const item = element.parentElement;
document.querySelectorAll('.accordion-item').forEach(el => {
if (el !== item) el.classList.remove('active');
});
item.classList.toggle('active');
}

const observer = new IntersectionObserver((entries) => {
entries.forEach(entry => {
if (entry.isIntersecting) entry.target.classList.add('visible');
});
}, { threshold: 0.1 });

document.querySelectorAll('.fade-in-up, .fade-in').forEach(el => observer.observe(el));
</script>

</body>
</html>