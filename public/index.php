<?php
declare(strict_types=1);
session_start();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$flash = $_SESSION['flash'] ?? null;
$old = $_SESSION['old'] ?? [];
unset($_SESSION['flash'], $_SESSION['old']);
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Personal portfolio of Khan — UI/UX Designer and Developer.">
    <meta name="theme-color" content="#050505">
    <title>Khan. — Personal Portfolio</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="#home" aria-label="Khan home">Khan<span>.</span></a>
        <button class="menu-toggle" type="button" aria-label="Buka navigasi" aria-expanded="false" aria-controls="main-nav">
            <span></span><span></span><span></span>
        </button>
        <nav class="main-nav" id="main-nav" aria-label="Navigasi utama">
            <a class="nav-link active" href="#home">Home</a>
            <a class="nav-link" href="#about">About</a>
            <a class="nav-link" href="#portfolio">Portfolio</a>
            <a class="nav-link" href="#contact">Contact</a>
            <a class="nav-cta" href="#contact">Let’s Talk</a>
        </nav>
    </header>

    <main>
        <section class="panel hero-panel" id="home">
            <div class="hero-copy">
                <p class="eyebrow">PERSONAL PORTFOLIO</p>
                <h1 class="hero-title">Hello,<br>I’m <span>Khan</span>!</h1>
                <p class="hero-lead">Glad you stopped by my digital space.</p>
                <p class="hero-description">This is where I share the work, ideas, and projects I build with passion.</p>
                <div class="hero-actions">
                    <a class="button button-outline-green" href="#portfolio">View my portfolio</a>
                    <a class="button button-outline-green" href="#about">About Khan</a>
                </div>
            </div>
            <div class="hero-art" aria-label="Ilustrasi profil Khan" role="img">
                <div class="orbit orbit-one"></div>
                <div class="orbit orbit-two"></div>
                <div class="avatar-card">
                    <div class="avatar-halo"></div>
                    <div class="avatar-initial">K<span>.</span></div>
                    <p>CREATIVE MIND<br><strong>DESIGN & CODE</strong></p>
                </div>
                <div class="signature-bubble">Khan.</div>
                <span class="spark spark-a">✳</span>
                <span class="spark spark-b">+</span>
            </div>
            <a class="scroll-cue" href="#about">SCROLL TO EXPLORE <span>↓</span></a>
        </section>

        <section class="panel content-panel" id="about">
            <div class="section-heading">
                <p class="eyebrow">GET TO KNOW ME</p>
                <h2>ABOUT <span>KHAN.</span></h2>
            </div>
            <div class="about-grid">
                <div class="about-intro">
                    <p class="hello-line">Hello again!</p>
                    <h3>I’m Khan, a <span>UI/UX Designer</span> and <span>Developer</span> based in Indonesia.</h3>
                    <p>I believe every project is an opportunity to learn, iterate, and create positive impact through design and code.</p>
                </div>
                <div class="about-details">
                    <article class="detail-card">
                        <span class="card-index">01 / SKILLS</span>
                        <h3>My Skills</h3>
                        <ul class="tag-list">
                            <li>UI Design & Design System</li>
                            <li>Frontend Development</li>
                            <li>HTML · CSS · JavaScript</li>
                            <li>Flutter</li>
                            <li>Figma · Adobe Illustrator · VS Code</li>
                        </ul>
                    </article>
                    <article class="detail-card">
                        <span class="card-index">02 / PRINCIPLES</span>
                        <h3>My Values</h3>
                        <ul class="value-list">
                            <li>Design should be user-centered.</li>
                            <li>Clean code is as important as beautiful design.</li>
                            <li>Collaboration leads to the best solutions.</li>
                        </ul>
                    </article>
                </div>
            </div>
        </section>

        <section class="panel content-panel" id="portfolio">
            <div class="section-heading">
                <p class="eyebrow">SELECTED WORK & EXPERTISE</p>
                <h2>PORTFOLIO <span>KHAN.</span></h2>
                <p class="section-description">A combination of thoughtful design and purposeful development.</p>
            </div>
            <div class="portfolio-grid">
                <article class="work-card">
                    <div class="work-visual visual-design">
                        <div class="mini-window">
                            <div class="mini-window-top"><i></i><i></i><i></i><span>design-board.fig</span></div>
                            <div class="design-layout"><div class="design-sidebar"></div><div class="design-content"><b></b><b></b><div class="design-blocks"><i></i><i></i><i></i></div></div></div>
                        </div>
                        <span class="visual-label">01 — DESIGN</span>
                    </div>
                    <div class="work-copy">
                        <div class="work-kicker">01 / CREATIVE DIRECTION</div>
                        <h3>UI/UX Design</h3>
                        <p>User-centered designs that are intuitive and delightful. From user research to interactive prototypes, every project is crafted to deliver meaningful experiences.</p>
                        <a class="text-link" href="https://github.com/khansanurulh-blip"
                           target="_blank" rel="noopener noreferrer">
                            LET’S SEE <span>↗</span>
                        </a>
                    </div>
                </article>
                <article class="work-card">
                    <div class="work-visual visual-code">
                        <div class="code-window">
                            <div class="code-top"><i></i><i></i><i></i><span>portfolio.dev</span></div>
                            <div class="code-lines"><b></b><b></b><b></b><b></b><b></b><b></b></div>
                            <div class="code-glow">&lt;/&gt;</div>
                        </div>
                        <span class="visual-label">02 — DEVELOPMENT</span>
                    </div>
                    <div class="work-copy">
                        <div class="work-kicker">02 / DIGITAL BUILD</div>
                        <h3>Development</h3>
                        <p>Clean, efficient, and production-ready code. Turning designs into digital products that are functional, fast, and maintainable.</p>
                        <a class="text-link" href="https://github.com/khansanurulh-blip"
                           target="_blank" rel="noopener noreferrer">
                            LET’S SEE <span>↗</span>
                        </a>
                    </div>
                </article>
            </div>
        </section>

        <section class="panel content-panel contact-panel" id="contact">
            <div class="section-heading">
                <p class="eyebrow">HAVE A PROJECT IN MIND?</p>
                <h2>CONTACT <span>KHAN.</span></h2>
            </div>
            <div class="contact-intro-grid">
                <div>
                    <p class="contact-title">LET’S CREATE<br>SOMETHING <em>extraordinary</em></p>
                </div>
                <div class="contact-side-copy">
                    <p>I’m open to discussing projects, ideas, and collaborations.</p>
                    <a class="button button-light" href="#contact-form">LET’S WORK TOGETHER <span>→</span></a>
                </div>
            </div>

            <?php if (is_array($flash)): ?>
                <div class="notice <?= ($flash['type'] ?? '') === 'success' ? 'notice-success' : 'notice-error' ?>" role="status">
                    <?= e((string)($flash['message'] ?? '')) ?>
                </div>
            <?php endif; ?>

            <div class="contact-grid">
                <div class="contact-details">
                    <div class="contact-detail"><span class="detail-icon">⌖</span><div><small>LOCATION</small><strong>Indonesia</strong></div></div>
                    <div class="contact-detail"><span class="detail-icon">✉</span><div><small>EMAIL</small><strong>khanahk@gmail.com</strong></div></div>
                    <div class="contact-detail"><span class="detail-icon">↗</span><div><small>AVAILABILITY</small><strong>Open for collaboration</strong></div></div>
                </div>
                <form id="contact-form" class="contact-form" method="post" action="/contact.php" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                    <label for="name">Your name</label>
                    <input id="name" name="name" type="text" maxlength="100" placeholder="Enter your name" value="<?= e($old['name'] ?? '') ?>" required>
                    <label for="email">Email address</label>
                    <input id="email" name="email" type="email" maxlength="150" placeholder="hello@gmail.com" value="<?= e($old['email'] ?? '') ?>" required>
                    <label for="message">Your message</label>
                    <textarea id="message" name="message" rows="4" maxlength="3000" placeholder="Tell me about your idea..." required><?= e($old['message'] ?? '') ?></textarea>
                    <button class="button button-green submit-button" type="submit">SEND MESSAGE <span>↗</span></button>
                </form>
            </div>
            <footer class="site-footer"><span>© <?= date('Y') ?> Khan. All rights reserved.</span><a href="#home">BACK TO TOP ↑</a></footer>
        </section>
    </main>
    <script src="/assets/js/main.js" defer></script>
</body>
</html>
