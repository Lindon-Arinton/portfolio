<?php
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/data.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($site['name']) ?> | <?= e($site['role']) ?></title>
    <meta name="description" content="Portfolio of <?= e($site['name']) ?>, a <?= e($site['role']) ?>. <?= e($site['tagline']) ?>.">
    <meta name="theme-color" content="#050505">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="preload" as="image" href="<?= e($site['hero_img']) ?>">
    <link rel="stylesheet" href="assets/css/style.css?v=<?= filemtime(__DIR__ . '/assets/css/style.css') ?>">
    <script>
        document.documentElement.classList.add("js");
        // Play the intro video once per browser session (skipped for reduced-motion users).
        try {
            if (!sessionStorage.getItem("introSeen") && !matchMedia("(prefers-reduced-motion: reduce)").matches) {
                document.documentElement.classList.add("intro-on");
            }
        } catch (e) {}
    </script>
</head>
<body>

<!-- Intro video -->
<div id="intro">
    <video id="intro-video" src="assets/video/LA_intro_v3.mp4" muted playsinline preload="none" aria-label="Intro animation"></video>
    <button type="button" id="intro-skip">Skip intro</button>
</div>
<script>
    (function () {
        var root = document.documentElement;
        var intro = document.getElementById("intro");
        if (!root.classList.contains("intro-on")) {
            intro.remove();
            return;
        }

        var video = document.getElementById("intro-video");
        var closed = false;
        function closeIntro() {
            if (closed) return;
            closed = true;
            intro.classList.add("is-closing");
            root.classList.remove("intro-on"); // lets the hero entrance animation start
            setTimeout(function () { intro.remove(); }, 700);
        }

        try { sessionStorage.setItem("introSeen", "1"); } catch (e) {}
        video.addEventListener("ended", closeIntro);
        video.addEventListener("error", closeIntro);
        document.getElementById("intro-skip").addEventListener("click", closeIntro);
        document.addEventListener("keydown", function (e) { if (e.key === "Escape") closeIntro(); });

        var playing = video.play();
        if (playing) playing.catch(closeIntro); // autoplay blocked
        setTimeout(closeIntro, 12000); // safety net if the video stalls
    })();
</script>

<!-- Decorative background layers -->
<div class="bg-fx" aria-hidden="true">
    <span class="blob blob-1"></span>
    <span class="blob blob-2"></span>
    <span class="blob blob-3"></span>
    <span class="bg-grid"></span>
    <span class="cursor-glow"></span>
</div>
<div class="scroll-progress" aria-hidden="true"></div>

<header class="navbar">
    <nav class="nav-inner">
        <a href="#about" class="brand">
            <span class="brand-mark">L</span>
            <span class="brand-name"><?= e($site['name']) ?></span>
        </a>

        <button type="button" class="nav-toggle" aria-label="Open menu" aria-expanded="false" aria-controls="nav-links">
            <?= icon('menu', 'icon icon-menu') ?>
            <?= icon('close', 'icon icon-close') ?>
        </button>

        <ul class="nav-links" id="nav-links">
            <?php foreach ($nav as $id => $label): ?>
                <li><a href="#<?= e($id) ?>" data-nav="<?= e($id) ?>"<?= $id === 'about' ? ' class="active"' : '' ?>><?= e($label) ?></a></li>
            <?php endforeach; ?>
        </ul>
    </nav>
</header>

<main>
    <div id="about">
        <!-- Hero -->
        <section class="hero">
            <canvas class="hero-canvas" aria-hidden="true"></canvas>

            <div class="container hero-grid">
                <div class="hero-content">
                    <span class="badge"><span class="badge-dot"></span><?= e($site['role']) ?></span>
                    <h1>
                        <span class="hero-hello">Hello, I'm</span>
                        <span class="gradient-text"><?= e($site['name']) ?></span>
                    </h1>
                    <p class="hero-role">
                        <span class="prompt" aria-hidden="true">&gt;</span>
                        <span class="sr-only"><?= e(implode(', ', $site['roles'])) ?></span>
                        <span class="typed" aria-hidden="true" data-typed="<?= e(json_encode($site['roles'])) ?>"><?= e($site['roles'][0]) ?></span><span class="caret" aria-hidden="true"></span>
                    </p>
                    <p class="hero-tagline"><?= e($site['tagline']) ?></p>
                    <p class="hero-intro"><?= e($site['intro']) ?></p>
                    <div class="hero-actions">
                        <a href="#projects" class="btn btn-primary magnetic">View My Work <?= icon('arrow', 'icon icon-sm') ?></a>
                        <a href="#contact" class="btn btn-ghost magnetic">Get In Touch</a>
                    </div>
                </div>

                <div class="hero-visual">
                    <div class="portrait">
                        <div class="portrait-frame">
                            <img src="<?= e($site['hero_img']) ?>" alt="<?= e($site['name']) ?> seated on a chair against a concrete wall">
                            <span class="scanline" aria-hidden="true"></span>
                        </div>
                        <span class="hud hud-tl" aria-hidden="true"></span>
                        <span class="hud hud-tr" aria-hidden="true"></span>
                        <span class="hud hud-bl" aria-hidden="true"></span>
                        <span class="hud hud-br" aria-hidden="true"></span>
                        <ul class="chips" aria-label="Tech stack">
                            <?php foreach ($site['stack'] as $i => $tech): ?>
                                <li class="chip chip-<?= $i + 1 ?>"><span class="chip-dot"></span><?= e($tech) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>

            <a href="#skills" class="scroll-indicator" aria-label="Scroll down"><span></span></a>
        </section>

        <!-- Core Skills -->
        <section id="skills" class="section section-alt">
            <div class="container">
                <?= section_heading('Core Skills') ?>
                <div class="grid grid-4">
                    <?php foreach ($skills as $skill): ?>
                        <div class="card reveal">
                            <span class="icon-tile"><?= icon($skill['icon']) ?></span>
                            <h3><?= e($skill['title']) ?></h3>
                            <p><?= e($skill['text']) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Tools -->
        <section class="section">
            <div class="container">
                <?= section_heading('Tools & Software') ?>
                <ul class="pills">
                    <?php foreach ($tools as $tool): ?>
                        <li class="pill reveal"><?= e($tool) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </section>
    </div>

    <!-- Experience -->
    <section id="experience" class="section section-alt">
        <div class="container container-narrow">
            <?= section_heading('Experience', "Where I've worked and what I've built along the way.") ?>
            <ol class="timeline">
                <?php foreach ($experience as $job): ?>
                    <li class="reveal">
                        <p class="eyebrow"><?= e($job['period']) ?></p>
                        <h3><?= e($job['role']) ?> <span>· <?= e($job['company']) ?></span></h3>
                        <p><?= e($job['text']) ?></p>
                    </li>
                <?php endforeach; ?>
            </ol>
        </div>
    </section>

    <!-- Projects -->
    <section id="projects" class="section">
        <div class="container">
            <?= section_heading('Featured Projects', 'A selection of case studies showing my design process end to end.') ?>
            <div class="grid grid-3 grid-center">
                <?php foreach ($projects as $project): ?>
                    <?php $external = (bool) preg_match('~^https?://~i', $project['link']); ?>
                    <div class="reveal">
                        <a href="<?= e($project['link']) ?>" class="card project-card" data-tilt<?= $external ? ' target="_blank" rel="noopener noreferrer"' : '' ?>>
                            <div class="project-thumb tone-<?= e($project['tone']) ?>">
                                <?php if ($project['image']): ?>
                                    <img src="<?= e($project['image']) ?>" alt="<?= e($project['title']) ?> preview" loading="lazy">
                                <?php endif; ?>
                                <span class="project-cta" aria-hidden="true">View project <?= icon('arrow', 'icon icon-sm') ?></span>
                            </div>
                            <div class="project-body">
                                <p class="eyebrow"><?= e($project['category']) ?></p>
                                <h3><?= e($project['title']) ?> <?= icon('arrow', 'icon project-arrow') ?></h3>
                                <p><?= e($project['text']) ?></p>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Process -->
    <section id="process" class="section section-alt">
        <div class="container">
            <?= section_heading('My Design Process', 'A user-centered approach that turns insight into polished, tested solutions.') ?>
            <div class="grid grid-4">
                <?php foreach ($process as $i => $step): ?>
                    <div class="card reveal">
                        <div class="card-top">
                            <span class="icon-tile"><?= icon($step['icon']) ?></span>
                            <span class="step-number"><?= sprintf('%02d', $i + 1) ?></span>
                        </div>
                        <h3><?= e($step['title']) ?></h3>
                        <p><?= e($step['text']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Services -->
    <section id="services" class="section">
        <div class="container">
            <?= section_heading('Services', 'How I can help bring your product to life.') ?>
            <div class="grid grid-4">
                <?php foreach ($services as $service): ?>
                    <div class="card reveal">
                        <span class="icon-tile"><?= icon($service['icon']) ?></span>
                        <h3><?= e($service['title']) ?></h3>
                        <p><?= e($service['text']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Contact -->
    <section id="contact" class="section section-alt">
        <div class="container container-narrow">
            <?= section_heading("Let's Work Together", 'Have a project in mind or just want to say hi? Send me a message.') ?>

            <!-- Sent through Web3Forms, which emails each message to the address behind the access key. -->
            <form class="contact-form reveal" method="post" action="https://api.web3forms.com/submit" data-contact-form>
                <input type="hidden" name="access_key" value="<?= e($site['web3forms_key']) ?>">
                <input type="hidden" name="subject" value="New message from your portfolio">
                <input type="hidden" name="from_name" value="<?= e($site['name']) ?> Portfolio">
                <!-- Spam trap: real visitors never see or tick this. -->
                <div class="hp" aria-hidden="true">
                    <input type="checkbox" name="botcheck" tabindex="-1" autocomplete="off">
                </div>

                <div class="form-row">
                    <div class="field">
                        <label for="name">Name</label>
                        <input id="name" name="name" type="text" autocomplete="name" required maxlength="100">
                    </div>
                    <div class="field">
                        <label for="email">Email</label>
                        <input id="email" name="email" type="email" autocomplete="email" required>
                    </div>
                </div>
                <div class="field">
                    <label for="message">Message</label>
                    <textarea id="message" name="message" rows="5" required minlength="10" maxlength="5000"></textarea>
                </div>
                <p class="form-status" role="status" aria-live="polite" hidden></p>
                <button type="submit" class="btn btn-primary btn-block"><?= icon('mail', 'icon icon-sm') ?> Send Message</button>
            </form>

            <ul class="socials">
                <li><a href="mailto:<?= e($site['email']) ?>"><?= icon('mail', 'icon icon-sm') ?><?= e($site['email']) ?></a></li>
                <?php foreach ($site['socials'] as $label => $url): ?>
                    <li><a href="<?= e($url) ?>" target="_blank" rel="noopener noreferrer"><?= icon(strtolower($label), 'icon icon-sm') ?><?= e($label) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </section>
</main>

<footer class="footer">
    <p>&copy; <?= date('Y') ?> <?= e($site['name']) ?>. All rights reserved.</p>
    <p class="footer-mono">Crafted with passion for great user experiences</p>
</footer>

<script src="assets/js/main.js?v=<?= filemtime(__DIR__ . '/assets/js/main.js') ?>" defer></script>
</body>
</html>
