document.addEventListener("DOMContentLoaded", () => {
    const savedTheme = localStorage.getItem("sys_theme");
    if (savedTheme === "light") {
        document.body.classList.add("light-mode");
    }
    updateToggleButton();

    const canvas = document.getElementById("space-canvas");
    if (!canvas) return;
    const ctx = canvas.getContext("2d");

    let width = (canvas.width = window.innerWidth);
    let height = (canvas.height = window.innerHeight);
    let mouse = { x: width / 2, y: height / 2 };

    window.addEventListener("resize", () => {
        width = canvas.width = window.innerWidth;
        height = canvas.height = window.innerHeight;
    });

    window.addEventListener("mousemove", e => {
        mouse.x = e.clientX;
        mouse.y = e.clientY;
    });

    const stars = Array.from({ length: 190 }, () => ({
        x: (Math.random() - 0.5) * width * 2,
        y: (Math.random() - 0.5) * height * 2,
        z: Math.random() * width,
        size: Math.random() * 1.6 + 0.4
    }));

    const nodes = Array.from({ length: 42 }, () => ({
        x: Math.random() * width,
        y: Math.random() * height,
        vx: (Math.random() - 0.5) * 0.45,
        vy: (Math.random() - 0.5) * 0.45
    }));

    class ShootingStar {
        constructor() {
            this.reset();
        }
        reset() {
            this.x = Math.random() * width * 1.35;
            this.y = -70 - Math.random() * 350;
            this.len = Math.random() * 150 + 80;
            this.speed = Math.random() * 8.5 + 5.5;
            this.angle = Math.PI / 4;
            this.opacity = Math.random() * 0.75 + 0.25;
        }
        update() {
            this.x -= this.speed * Math.cos(this.angle);
            this.y += this.speed * Math.sin(this.angle);
            if (this.x < -200 || this.y > height + 200) {
                this.reset();
            }
        }
        draw(isLight) {
            const tx = this.x + this.len * Math.cos(this.angle);
            const ty = this.y - this.len * Math.sin(this.angle);
            const grad = ctx.createLinearGradient(this.x, this.y, tx, ty);

            if (isLight) {
                grad.addColorStop(0, `rgba(124, 58, 237, ${this.opacity * 0.8})`);
                grad.addColorStop(0.4, `rgba(192, 38, 211, ${this.opacity * 0.4})`);
                grad.addColorStop(1, "rgba(124, 58, 237, 0)");
            } else {
                grad.addColorStop(0, "#ffffff");
                grad.addColorStop(0.2, `rgba(167, 139, 250, ${this.opacity})`);
                grad.addColorStop(0.55, `rgba(232, 121, 249, ${this.opacity * 0.45})`);
                grad.addColorStop(1, "rgba(139, 92, 246, 0)");
            }

            ctx.beginPath();
            ctx.strokeStyle = grad;
            ctx.lineWidth = 1.8;
            ctx.lineCap = "round";
            ctx.moveTo(this.x, this.y);
            ctx.lineTo(tx, ty);
            ctx.stroke();

            ctx.beginPath();
            ctx.fillStyle = isLight ? "#7c3aed" : "#ffffff";
            ctx.shadowBlur = 12;
            ctx.shadowColor = isLight ? "#7c3aed" : "#a78bfa";
            ctx.arc(this.x, this.y, 1.8, 0, Math.PI * 2);
            ctx.fill();
            ctx.shadowBlur = 0;
        }
    }

    const meteors = Array.from({ length: 8 }, () => new ShootingStar());
    let waveTime = 0;

    function drawAurora(isLight) {
        waveTime += 0.008;
        for (let b = 0; b < 2; b++) {
            ctx.beginPath();
            const baseY = height * (0.28 + b * 0.25);
            ctx.moveTo(0, baseY);
            for (let x = 0; x <= width; x += 40) {
                const y = baseY + Math.sin(x * 0.003 + waveTime + b * 2) * 65 + Math.cos(x * 0.006 - waveTime) * 30;
                ctx.lineTo(x, y);
            }
            ctx.lineTo(width, height);
            ctx.lineTo(0, height);
            ctx.closePath();

            const aGrad = ctx.createLinearGradient(0, baseY - 80, 0, height);
            if (isLight) {
                aGrad.addColorStop(0, b === 0 ? "rgba(139, 92, 246, 0.07)" : "rgba(192, 38, 211, 0.05)");
                aGrad.addColorStop(1, "transparent");
            } else {
                aGrad.addColorStop(0, b === 0 ? "rgba(139, 92, 246, 0.12)" : "rgba(217, 70, 239, 0.08)");
                aGrad.addColorStop(1, "transparent");
            }
            ctx.fillStyle = aGrad;
            ctx.fill();
        }
    }

    function animate() {
        const isLight = document.body.classList.contains("light-mode");
        ctx.clearRect(0, 0, width, height);

        const g1 = ctx.createRadialGradient(width * 0.18, height * 0.2, 20, width * 0.18, height * 0.2, width * 0.6);
        g1.addColorStop(0, isLight ? "rgba(139, 92, 246, 0.14)" : "rgba(124, 58, 237, 0.2)");
        g1.addColorStop(1, "transparent");
        ctx.fillStyle = g1;
        ctx.fillRect(0, 0, width, height);

        const g2 = ctx.createRadialGradient(width * 0.85, height * 0.82, 20, width * 0.85, height * 0.82, width * 0.55);
        g2.addColorStop(0, isLight ? "rgba(217, 70, 239, 0.09)" : "rgba(192, 38, 211, 0.14)");
        g2.addColorStop(1, "transparent");
        ctx.fillStyle = g2;
        ctx.fillRect(0, 0, width, height);

        drawAurora(isLight);

        const cx = width / 2;
        const cy = height / 2;
        stars.forEach(s => {
            s.z -= 1.1;
            if (s.z <= 1) {
                s.z = width;
                s.x = (Math.random() - 0.5) * width * 2;
                s.y = (Math.random() - 0.5) * height * 2;
            }
            const sx = (s.x / s.z) * width + cx;
            const sy = (s.y / s.z) * height + cy;
            const radius = Math.max(0.2, (1 - s.z / width) * s.size * 2.1);
            const alpha = (1 - s.z / width) * 0.85;

            if (sx >= 0 && sx <= width && sy >= 0 && sy <= height) {
                ctx.beginPath();
                ctx.fillStyle = isLight
                    ? `rgba(109, 40, 217, ${alpha * 0.45})`
                    : `rgba(237, 233, 254, ${alpha})`;
                ctx.arc(sx, sy, radius, 0, Math.PI * 2);
                ctx.fill();
            }
        });

        nodes.forEach(n => {
            n.x += n.vx;
            n.y += n.vy;
            if (n.x < 0 || n.x > width) n.vx *= -1;
            if (n.y < 0 || n.y > height) n.vy *= -1;

            const distMouse = Math.hypot(n.x - mouse.x, n.y - mouse.y);
            if (distMouse < 185) {
                ctx.beginPath();
                ctx.strokeStyle = isLight
                    ? `rgba(124, 58, 237, ${(1 - distMouse / 185) * 0.3})`
                    : `rgba(167, 139, 250, ${(1 - distMouse / 185) * 0.4})`;
                ctx.lineWidth = 1;
                ctx.moveTo(n.x, n.y);
                ctx.lineTo(mouse.x, mouse.y);
                ctx.stroke();
            }
        });

        meteors.forEach(m => {
            m.update();
            m.draw(isLight);
        });

        requestAnimationFrame(animate);
    }

    animate();
});

function toggleTheme() {
    document.body.classList.toggle("light-mode");
    const isLight = document.body.classList.contains("light-mode");
    localStorage.setItem("sys_theme", isLight ? "light" : "dark");
    updateToggleButton();
}

function updateToggleButton() {
    const btn = document.getElementById("theme-btn");
    if (!btn) return;
    const isLight = document.body.classList.contains("light-mode");
    if (isLight) {
        btn.innerHTML = `<svg class="svg-icon" viewBox="0 0 24 24"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg> Dark mode`;
    } else {
        btn.innerHTML = `<svg class="svg-icon" viewBox="0 0 24 24"><circle cx="12" cy="12" r="5"></circle><line x1="12" y1="1" x2="12" y2="3"></line><line x1="12" y1="21" x2="12" y2="23"></line><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line><line x1="1" y1="12" x2="3" y2="12"></line><line x1="21" y1="12" x2="23" y2="12"></line><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line></svg> Light mode`;
    }
}