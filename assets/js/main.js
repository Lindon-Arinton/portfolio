const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
const finePointer = window.matchMedia("(hover: hover) and (pointer: fine)").matches;

// ---------- Mobile menu ----------
const header = document.querySelector(".navbar");
const toggle = document.querySelector(".nav-toggle");

toggle.addEventListener("click", () => {
    const open = header.classList.toggle("nav-open");
    toggle.setAttribute("aria-expanded", open);
    toggle.setAttribute("aria-label", open ? "Close menu" : "Open menu");
});

document.querySelectorAll(".nav-links a").forEach((link) =>
    link.addEventListener("click", () => {
        header.classList.remove("nav-open");
        toggle.setAttribute("aria-expanded", "false");
    })
);

// ---------- Scroll progress bar + compact navbar ----------
const progress = document.querySelector(".scroll-progress");
let scrollTicking = false;

function onScroll() {
    const max = document.documentElement.scrollHeight - window.innerHeight;
    progress.style.transform = `scaleX(${max > 0 ? window.scrollY / max : 0})`;
    header.classList.toggle("scrolled", window.scrollY > 24);
    scrollTicking = false;
}

window.addEventListener(
    "scroll",
    () => {
        if (!scrollTicking) {
            scrollTicking = true;
            requestAnimationFrame(onScroll);
        }
    },
    { passive: true }
);
onScroll();

// ---------- Active nav link ----------
// Highlight the link for whichever section crosses the upper-middle of the viewport.
const navLinks = document.querySelectorAll("[data-nav]");
const spy = new IntersectionObserver(
    (entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            navLinks.forEach((link) =>
                link.classList.toggle("active", link.dataset.nav === entry.target.id)
            );
        });
    },
    { rootMargin: "-40% 0px -55% 0px" }
);
navLinks.forEach((link) => {
    const section = document.getElementById(link.dataset.nav);
    if (section) spy.observe(section);
});

// ---------- Heading "decode" effect ----------
const GLYPHS = "!<>-_\\/[]{}=+*^?#01";

function scramble(el) {
    const text = el.textContent;
    const frames = 28;
    let frame = 0;
    el.setAttribute("aria-label", text);

    (function tick() {
        const done = frame / frames;
        el.textContent = [...text]
            .map((ch, i) => (ch === " " || i / text.length < done ? ch : GLYPHS[(Math.random() * GLYPHS.length) | 0]))
            .join("");
        if (frame++ < frames) requestAnimationFrame(tick);
        else el.textContent = text;
    })();
}

// ---------- Scroll reveal ----------
const reveal = new IntersectionObserver(
    (entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add("visible");
            if (!reduceMotion && entry.target.classList.contains("section-heading")) {
                scramble(entry.target.querySelector("h2"));
            }
            reveal.unobserve(entry.target);
        });
    },
    { threshold: 0.15 }
);

document.querySelectorAll(".reveal").forEach((el) => {
    // Stagger items that share a row/grid so they appear one after another.
    const siblings = [...el.parentElement.children].filter((c) => c.classList.contains("reveal"));
    const index = siblings.indexOf(el);
    if (index > 0) {
        el.style.transitionDelay = `${Math.min(index, 5) * 0.1}s`;
        // Drop the delay once revealed so hover effects stay instant.
        el.addEventListener("transitionend", () => (el.style.transitionDelay = ""), { once: true });
    }
    reveal.observe(el);
});

// ---------- Typing effect for roles ----------
const typed = document.querySelector("[data-typed]");
if (typed && !reduceMotion) {
    const words = JSON.parse(typed.dataset.typed);
    if (words.length > 1) {
        let w = 0;
        let i = words[0].length;
        let deleting = true;

        const step = () => {
            const word = words[w];
            i += deleting ? -1 : 1;
            typed.textContent = word.slice(0, i);

            let delay = deleting ? 45 : 95;
            if (!deleting && i === word.length) {
                deleting = true;
                delay = 1900;
            } else if (deleting && i === 0) {
                deleting = false;
                w = (w + 1) % words.length;
                delay = 350;
            }
            setTimeout(step, delay);
        };
        setTimeout(step, 2600);
    }
}

// ---------- Pointer effects (desktop only) ----------
if (finePointer) {
    const glow = document.querySelector(".cursor-glow");
    let mx = 0;
    let my = 0;
    let glowFrame = 0;

    document.addEventListener(
        "pointermove",
        (e) => {
            // Card spotlight + glowing border position
            const card = e.target.closest && e.target.closest(".card");
            if (card) {
                const r = card.getBoundingClientRect();
                card.style.setProperty("--mx", `${e.clientX - r.left}px`);
                card.style.setProperty("--my", `${e.clientY - r.top}px`);
            }

            if (reduceMotion) return;
            mx = e.clientX;
            my = e.clientY;
            if (!glowFrame) {
                glowFrame = requestAnimationFrame(() => {
                    glow.style.transform = `translate(${mx}px, ${my}px)`;
                    glowFrame = 0;
                });
            }
        },
        { passive: true }
    );

    if (!reduceMotion) {
        // 3D tilt on project cards
        document.querySelectorAll("[data-tilt]").forEach((card) => {
            card.addEventListener("pointermove", (e) => {
                const r = card.getBoundingClientRect();
                const x = (e.clientX - r.left) / r.width - 0.5;
                const y = (e.clientY - r.top) / r.height - 0.5;
                card.style.transform = `perspective(900px) rotateX(${(-y * 8).toFixed(2)}deg) rotateY(${(x * 10).toFixed(2)}deg) translateY(-6px)`;
            });
            card.addEventListener("pointerleave", () => (card.style.transform = ""));
        });

        // Buttons that lean toward the cursor
        document.querySelectorAll(".magnetic").forEach((el) => {
            el.addEventListener("pointermove", (e) => {
                const r = el.getBoundingClientRect();
                const x = e.clientX - r.left - r.width / 2;
                const y = e.clientY - r.top - r.height / 2;
                el.style.transform = `translate(${x * 0.25}px, ${y * 0.35}px)`;
            });
            el.addEventListener("pointerleave", () => (el.style.transform = ""));
        });
    }
}

// ---------- Hero particle network ----------
const canvas = document.querySelector(".hero-canvas");
if (canvas) {
    const ctx = canvas.getContext("2d");
    const hero = canvas.parentElement;
    const LINK = 130;
    const MOUSE_LINK = 190;
    const mouse = { x: -9999, y: -9999 };
    let width = 0;
    let height = 0;
    let points = [];
    let running = false;
    let visible = false;

    function resize() {
        const dpr = Math.min(window.devicePixelRatio || 1, 2);
        width = canvas.clientWidth;
        height = canvas.clientHeight;
        canvas.width = width * dpr;
        canvas.height = height * dpr;
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

        const count = Math.min(90, Math.round((width * height) / 15000));
        points = Array.from({ length: count }, () => ({
            x: Math.random() * width,
            y: Math.random() * height,
            vx: (Math.random() - 0.5) * 0.35,
            vy: (Math.random() - 0.5) * 0.35,
            r: Math.random() * 1.4 + 0.6,
        }));
        if (reduceMotion) draw();
    }

    function draw() {
        ctx.clearRect(0, 0, width, height);

        for (const p of points) {
            if (!reduceMotion) {
                p.x += p.vx;
                p.y += p.vy;
                if (p.x < 0 || p.x > width) p.vx *= -1;
                if (p.y < 0 || p.y > height) p.vy *= -1;
            }
        }

        ctx.lineWidth = 1;
        for (let i = 0; i < points.length; i++) {
            const a = points[i];
            for (let j = i + 1; j < points.length; j++) {
                const b = points[j];
                const dx = a.x - b.x;
                const dy = a.y - b.y;
                const d2 = dx * dx + dy * dy;
                if (d2 < LINK * LINK) {
                    ctx.strokeStyle = `rgba(255, 255, 255, ${(1 - Math.sqrt(d2) / LINK) * 0.35})`;
                    ctx.beginPath();
                    ctx.moveTo(a.x, a.y);
                    ctx.lineTo(b.x, b.y);
                    ctx.stroke();
                }
            }

            const mdx = a.x - mouse.x;
            const mdy = a.y - mouse.y;
            const md2 = mdx * mdx + mdy * mdy;
            if (md2 < MOUSE_LINK * MOUSE_LINK) {
                ctx.strokeStyle = `rgba(255, 255, 255, ${(1 - Math.sqrt(md2) / MOUSE_LINK) * 0.6})`;
                ctx.beginPath();
                ctx.moveTo(a.x, a.y);
                ctx.lineTo(mouse.x, mouse.y);
                ctx.stroke();
            }
        }

        ctx.fillStyle = "rgba(230, 230, 230, 0.75)";
        for (const p of points) {
            ctx.beginPath();
            ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
            ctx.fill();
        }
    }

    function loop() {
        if (!running) return;
        draw();
        requestAnimationFrame(loop);
    }

    // Only animate while the hero is on screen and the tab is visible.
    function setRunning() {
        const shouldRun = visible && !document.hidden && !reduceMotion;
        if (shouldRun && !running) {
            running = true;
            requestAnimationFrame(loop);
        } else if (!shouldRun) {
            running = false;
        }
    }

    new IntersectionObserver(([entry]) => {
        visible = entry.isIntersecting;
        setRunning();
    }).observe(canvas);
    document.addEventListener("visibilitychange", setRunning);

    let resizeTimer;
    window.addEventListener("resize", () => {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(resize, 150);
    });

    if (finePointer) {
        hero.addEventListener("pointermove", (e) => {
            const r = canvas.getBoundingClientRect();
            mouse.x = e.clientX - r.left;
            mouse.y = e.clientY - r.top;
        });
        hero.addEventListener("pointerleave", () => {
            mouse.x = -9999;
            mouse.y = -9999;
        });
    }

    resize();
}

// ---------- Contact form (Web3Forms) ----------
const contactForm = document.querySelector("[data-contact-form]");
if (contactForm) {
    const status = contactForm.querySelector(".form-status");
    const button = contactForm.querySelector("button[type=submit]");

    const showStatus = (type, text) => {
        status.className = `form-status alert alert-${type}`;
        status.textContent = text;
        status.hidden = false;
    };

    // The browser's built-in checks (required, email format, length) run before this fires.
    contactForm.addEventListener("submit", async (e) => {
        e.preventDefault();
        if (!contactForm.elements.access_key.value) {
            showStatus("error", "The contact form isn't set up yet. Please email me directly.");
            return;
        }

        button.disabled = true;
        status.hidden = true;
        try {
            const res = await fetch(contactForm.action, {
                method: "POST",
                headers: { Accept: "application/json" },
                body: new FormData(contactForm),
            });
            const data = await res.json();
            if (!res.ok || !data.success) throw new Error(data.message || res.statusText);

            contactForm.reset();
            showStatus("success", "Thanks! Your message has been sent. I'll get back to you soon.");
        } catch {
            showStatus("error", "Your message couldn't be sent. Please try again or email me directly.");
        } finally {
            button.disabled = false;
        }
    });
}
