document.addEventListener('DOMContentLoaded', () => {
    const navbar = document.getElementById('navbar');
    const navToggle = document.getElementById('navToggle');
    const navLinks = document.getElementById('navLinks');
    const scrollTopBtn = document.getElementById('scrollTop');
    const contactForm = document.getElementById('contactForm');
    const formMessage = document.getElementById('formMessage');

    if (navToggle && navLinks) {
        navToggle.addEventListener('click', () => {
            navToggle.classList.toggle('active');
            navLinks.classList.toggle('active');
        });

        navLinks.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                navToggle.classList.remove('active');
                navLinks.classList.remove('active');
            });
        });
    }

    window.addEventListener('scroll', () => {
        if (navbar) {
            navbar.classList.toggle('scrolled', window.scrollY > 40);
        }

        if (scrollTopBtn) {
            scrollTopBtn.classList.toggle('visible', window.scrollY > 420);
        }
    });

    if (scrollTopBtn) {
        scrollTopBtn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
        anchor.addEventListener('click', (event) => {
            const href = anchor.getAttribute('href');
            if (!href || href === '#') {
                return;
            }

            const target = document.querySelector(href);
            if (!target) {
                return;
            }

            event.preventDefault();
            target.scrollIntoView({ behavior: 'smooth' });
        });
    });

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, { threshold: 0.12 });

    document.querySelectorAll('.section').forEach((section) => {
        section.classList.add('animate-on-scroll');
        observer.observe(section);
    });

    if (contactForm) {
        contactForm.addEventListener('submit', (event) => {
            event.preventDefault();

            const formData = new FormData(contactForm);
            const name = String(formData.get('name') || '').trim();
            const email = String(formData.get('email') || '').trim();
            const subject = String(formData.get('subject') || '').trim();
            const message = String(formData.get('message') || '').trim();

            if (!name || !email || !subject || !message) {
                showFormMessage('Veuillez remplir tous les champs.', 'error');
                return;
            }

            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                showFormMessage('Veuillez entrer une adresse email valide.', 'error');
                return;
            }

            fetch('contact.php', {
                method: 'POST',
                body: formData
            })
                .then((response) => response.json())
                .then((data) => {
                    showFormMessage(data.message, data.success ? 'success' : 'error');

                    if (data.success) {
                        contactForm.reset();
                    }
                })
                .catch(() => {
                    showFormMessage('Une erreur est survenue. Veuillez réessayer.', 'error');
                });
        });
    }
    function showFormMessage(text, type) {
        if (!formMessage) {
            return;
        }

        formMessage.textContent = text;
        formMessage.className = `form-message ${type}`;

        setTimeout(() => {
            formMessage.className = 'form-message';
        }, 5000);
    }
});
