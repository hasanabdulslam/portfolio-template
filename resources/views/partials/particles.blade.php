{{-- شبكة جزيئات متحركة تتفاعل مع حركة الفأرة (canvas) --}}
<canvas id="particles" class="fixed inset-0 -z-10 pointer-events-none"></canvas>
<script>
(function () {
    const canvas = document.getElementById('particles');
    const ctx = canvas.getContext('2d');
    let particles = [];
    let mouse = { x: null, y: null };

    function resize() {
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;
    }
    resize();
    window.addEventListener('resize', resize);
    window.addEventListener('mousemove', (e) => { mouse.x = e.x; mouse.y = e.y; });

    // إنشاء النقاط
    const COUNT = Math.min(70, Math.floor(window.innerWidth / 22));
    for (let i = 0; i < COUNT; i++) {
        particles.push({
            x: Math.random() * canvas.width,
            y: Math.random() * canvas.height,
            vx: (Math.random() - 0.5) * 0.4,
            vy: (Math.random() - 0.5) * 0.4,
        });
    }

    // هل الموقع في الوضع الداكن؟ نختار لون النقاط بناءً عليه
    function dotColor(alpha) {
        const dark = document.documentElement.classList.contains('dark');
        return dark ? `rgba(34,211,238,${alpha})` : `rgba(8,145,178,${alpha})`;
    }

    function draw() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);

        for (let p of particles) {
            // تحريك النقطة
            p.x += p.vx; p.y += p.vy;
            // ارتداد عند الحواف
            if (p.x < 0 || p.x > canvas.width) p.vx *= -1;
            if (p.y < 0 || p.y > canvas.height) p.vy *= -1;

            // رسم النقطة
            ctx.beginPath();
            ctx.arc(p.x, p.y, 2, 0, Math.PI * 2);
            ctx.fillStyle = dotColor(0.6);
            ctx.fill();
        }

        // رسم خطوط بين النقاط القريبة + مع الفأرة
        for (let i = 0; i < particles.length; i++) {
            for (let j = i + 1; j < particles.length; j++) {
                const dx = particles[i].x - particles[j].x;
                const dy = particles[i].y - particles[j].y;
                const dist = Math.sqrt(dx * dx + dy * dy);
                if (dist < 120) {
                    ctx.beginPath();
                    ctx.moveTo(particles[i].x, particles[i].y);
                    ctx.lineTo(particles[j].x, particles[j].y);
                    ctx.strokeStyle = dotColor(0.12 * (1 - dist / 120));
                    ctx.lineWidth = 1;
                    ctx.stroke();
                }
            }
            // خط نحو الفأرة
            if (mouse.x) {
                const dx = particles[i].x - mouse.x;
                const dy = particles[i].y - mouse.y;
                const dist = Math.sqrt(dx * dx + dy * dy);
                if (dist < 160) {
                    ctx.beginPath();
                    ctx.moveTo(particles[i].x, particles[i].y);
                    ctx.lineTo(mouse.x, mouse.y);
                    ctx.strokeStyle = dotColor(0.18 * (1 - dist / 160));
                    ctx.lineWidth = 1;
                    ctx.stroke();
                }
            }
        }
        requestAnimationFrame(draw);
    }
    draw();
})();
</script>