
document.addEventListener("DOMContentLoaded", () => {

    const canvas = document.getElementById("particlesCanvas");

    if (!canvas) return;

    const ctx = canvas.getContext("2d");

    if (!ctx) return;

    const reduceMotion = window.matchMedia(
        "(prefers-reduced-motion: reduce)"
    );

    let particles = [];
    let width = 0;
    let height = 0;
    let animationId = null;

    const mouse = {
        x: -1000,
        y: -1000
    };

    // ================= SETTINGS =================
    const settings = {
        count: 80,
        speed: 0.45,
        minSize: 1,
        maxSize: 3,
        connectionDistance: 130,
        mouseDistance: 150,
        colors: [
            "#41BA7E", // Green
            "#EF4444"  // Red
        ]
    };

    // ================= RESIZE =================
    function resizeCanvas() {

        const dpr = Math.min(window.devicePixelRatio || 1, 2);

        width = window.innerWidth;
        height = window.innerHeight;

        canvas.width = Math.round(width * dpr);
        canvas.height = Math.round(height * dpr);

        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

        createParticles();
    }

    // ================= PARTICLE CLASS =================
    class Particle {

        constructor() {
            this.x = Math.random() * width;
            this.y = Math.random() * height;

            this.size =
                Math.random() * (settings.maxSize - settings.minSize)
                + settings.minSize;

            this.speedX =
                (Math.random() - 0.5) * settings.speed;

            this.speedY =
                (Math.random() - 0.5) * settings.speed;

            this.color = settings.colors[
                Math.floor(Math.random() * settings.colors.length)
            ];
        }

        update() {

            this.x += this.speedX;
            this.y += this.speedY;

            // Screen boundary
            if (this.x < 0 || this.x > width) {
                this.speedX *= -1;
            }

            if (this.y < 0 || this.y > height) {
                this.speedY *= -1;
            }

            // Mouse interaction
            const dx = this.x - mouse.x;
            const dy = this.y - mouse.y;

            const distance = Math.hypot(dx, dy);

            if (
                distance < settings.mouseDistance &&
                distance > 0
            ) {

                const force =
                    (settings.mouseDistance - distance) /
                    settings.mouseDistance;

                this.x += (dx / distance) * force * 2;
                this.y += (dy / distance) * force * 2;
            }
        }

        draw() {

            ctx.beginPath();

            ctx.arc(
                this.x,
                this.y,
                this.size,
                0,
                Math.PI * 2
            );

            ctx.fillStyle = this.color;

            ctx.shadowBlur = 12;
            ctx.shadowColor = this.color;

            ctx.fill();

            ctx.shadowBlur = 0;
        }
    }

    // ================= CREATE PARTICLES =================
    function createParticles() {

        particles = [];

        const responsiveCount =
            width < 640 ? 35 :
            width < 1024 ? 55 :
            settings.count;

        for (let i = 0; i < responsiveCount; i++) {
            particles.push(new Particle());
        }
    }

    // ================= CONNECT PARTICLES =================
    function connectParticles() {

        for (let i = 0; i < particles.length; i++) {

            for (let j = i + 1; j < particles.length; j++) {

                const dx = particles[i].x - particles[j].x;
                const dy = particles[i].y - particles[j].y;

                const distance = Math.hypot(dx, dy);

                if (distance < settings.connectionDistance) {

                    const opacity =
                        (1 - distance / settings.connectionDistance) * 0.22;

                    ctx.beginPath();

                    ctx.strokeStyle =
                        `rgba(65,186,126,${opacity})`;

                    ctx.lineWidth = 0.6;

                    ctx.moveTo(
                        particles[i].x,
                        particles[i].y
                    );

                    ctx.lineTo(
                        particles[j].x,
                        particles[j].y
                    );

                    ctx.stroke();
                }
            }
        }
    }

    // ================= ANIMATION LOOP =================
    function animate() {

        ctx.clearRect(0, 0, width, height);

        connectParticles();

        particles.forEach(particle => {
            particle.update();
            particle.draw();
        });

        animationId = requestAnimationFrame(animate);
    }

    // ================= MOUSE EVENTS =================
    window.addEventListener("pointermove", event => {
        mouse.x = event.clientX;
        mouse.y = event.clientY;
    }, { passive: true });

    window.addEventListener("pointerleave", () => {
        mouse.x = -1000;
        mouse.y = -1000;
    });

    // ================= INITIALIZE =================
    resizeCanvas();

    if (!reduceMotion.matches) {
        animate();
    } else {
        particles.forEach(particle => particle.draw());
    }

    window.addEventListener("resize", () => {

        if (animationId) {
            cancelAnimationFrame(animationId);
            animationId = null;
        }

        resizeCanvas();

        if (!reduceMotion.matches) {
            animate();
        } else {
            particles.forEach(particle => particle.draw());
        }

    });

    // Pause animation when tab is hidden
    document.addEventListener("visibilitychange", () => {

        if (document.hidden) {
            cancelAnimationFrame(animationId);
            animationId = null;
        } else if (!reduceMotion.matches && animationId === null) {
            animate();
        }

    });

});
