// Cursor glow
const cursorGlow = document.getElementById("cursorGlow");
document.addEventListener("mousemove", (e) => {
    cursorGlow.style.left = e.clientX + "px";
    cursorGlow.style.top = e.clientY + "px";
});

// Navbar scroll
const navbar = document.getElementById("navbar");
window.addEventListener("scroll", () => {
    navbar.classList.toggle("scrolled", window.scrollY > 50);
});

// Hamburger menu
const hamburger = document.getElementById("hamburger");
const mobileMenu = document.getElementById("mobileMenu");
hamburger.addEventListener("click", () => {
    mobileMenu.classList.toggle("open");
});

function closeMobile() {
    mobileMenu.classList.remove("open");
}

// Scroll reveal
document
    .querySelectorAll(
        ".section-label, .section-title, .skill-category, .project-card, .timeline-item, .contact-card, .about-grid, .contact-grid",
    )
    .forEach((el) => {
        el.style.opacity = "0";
        el.style.transform = "translateY(30px)";
        el.style.transition = "opacity 0.7s ease, transform 0.7s ease";
    });

const observer = new IntersectionObserver(
    (entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = "1";
                entry.target.style.transform = "translateY(0)";
            }
        });
    },
    { threshold: 0.1 },
);

document
    .querySelectorAll(
        ".section-label, .section-title, .skill-category, .project-card, .timeline-item, .contact-card, .about-grid, .contact-grid",
    )
    .forEach((el) => {
        observer.observe(el);
    });
