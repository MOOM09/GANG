(() => {
    const marks = document.querySelectorAll('.gang-mark');
    if (!marks.length || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    marks.forEach((mark) => {
        const balls = Array.from(mark.querySelectorAll('[data-sport-ball]'));
        if (balls.length < 2) return;

        let activeIndex = balls.findIndex((ball) => ball.classList.contains('is-active'));
        if (activeIndex < 0) activeIndex = 0;

        window.setInterval(() => {
            balls[activeIndex].classList.remove('is-active');
            activeIndex = (activeIndex + 1) % balls.length;
            balls[activeIndex].classList.add('is-active');
        }, 2000);
    });
})();
