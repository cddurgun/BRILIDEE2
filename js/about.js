/**
 * About Page Animations
 */

document.addEventListener('DOMContentLoaded', function() {
    initializeAboutAnimations();
});

/**
 * Initialize about page animations
 */
function initializeAboutAnimations() {
    // Intersection Observer for scroll animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -100px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('fade-in');

                // Add stagger effect for timeline items
                if (entry.target.classList.contains('timeline-item')) {
                    const items = document.querySelectorAll('.timeline-item');
                    items.forEach((item, index) => {
                        setTimeout(() => {
                            item.classList.add('fade-in');
                        }, index * 100);
                    });
                }
            }
        });
    }, observerOptions);

    // Observe elements
    const animatedElements = document.querySelectorAll(
        '.story-grid, .value-card, .timeline-item, .cta-content'
    );
    animatedElements.forEach(el => observer.observe(el));

    // Counter animation for timeline markers
    animateCounters();
}

/**
 * Animate timeline marker numbers
 */
function animateCounters() {
    const markers = document.querySelectorAll('.timeline-marker');

    markers.forEach((marker, index) => {
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        animateMarker(marker);
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.5 }
        );

        observer.observe(marker);
    });
}

/**
 * Animate individual marker
 */
function animateMarker(marker) {
    marker.style.transform = 'scale(0)';
    marker.style.opacity = '0';

    setTimeout(() => {
        marker.style.transition = 'all 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55)';
        marker.style.transform = 'scale(1)';
        marker.style.opacity = '1';
    }, 100);
}

/**
 * Parallax effect for value icons
 */
document.querySelectorAll('.value-icon').forEach(icon => {
    icon.addEventListener('mousemove', function(e) {
        const rect = this.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;

        const centerX = rect.width / 2;
        const centerY = rect.height / 2;

        const deltaX = (x - centerX) / centerX;
        const deltaY = (y - centerY) / centerY;

        this.style.transform = `translate(${deltaX * 10}px, ${deltaY * 10}px) scale(1.1)`;
    });

    icon.addEventListener('mouseleave', function() {
        this.style.transform = '';
    });
});
