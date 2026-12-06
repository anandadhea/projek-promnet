import './login.js';


document.addEventListener('DOMContentLoaded', function () {
    document.body.classList.add('page-loaded');

    const summaryCards = document.querySelectorAll('.summary-card');

    summaryCards.forEach(function (card, index) {
        card.style.transitionDelay = `${index * 150}ms`;
    });

    const animatedElements = document.querySelectorAll(
        '.welcome-card, .summary-card, .activity-section'
    );

    const observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('show-element');
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.1
    });

    animatedElements.forEach(function (element) {
        element.classList.add('reveal-element');
        observer.observe(element);
    });
});
