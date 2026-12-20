/**
 * Landing page hero: a grid carrying data pulses. Most are harmless, a red one now and then
 * gets caught (a square snaps around it). The grid lights up around the pointer.
 */
const canvas = document.querySelector('[data-hero-canvas]');

if (canvas) {
    const context = canvas.getContext('2d');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const cell = 64;
    const pointer = { x: -999, y: -999 };
    let width = 0;
    let height = 0;
    let pulses = [];
    let frame = null;
    let visible = true;
    let previous = 0;

    const createPulse = (onScreen = false) => {
        const horizontal = Math.random() > 0.5;
        const threat = Math.random() < 0.18;
        const lines = Math.floor((horizontal ? height : width) / cell);
        const length = horizontal ? width : height;

        return {
            horizontal,
            threat,
            line: (1 + Math.floor(Math.random() * lines)) * cell,
            position: onScreen ? Math.random() * length : -Math.random() * length * 0.4,
            speed: 60 + Math.random() * 120,
            catchAt: threat ? length * (0.3 + Math.random() * 0.5) : null,
            caught: 0,
        };
    };

    const resize = () => {
        const ratio = Math.min(window.devicePixelRatio || 1, 2);
        width = canvas.clientWidth;
        height = canvas.clientHeight;
        canvas.width = width * ratio;
        canvas.height = height * ratio;
        context.setTransform(ratio, 0, 0, ratio, 0, 0);
        pulses = Array.from({ length: Math.round(width / 70) }, () => createPulse(true));
        draw(0);
    };

    const drawGrid = () => {
        context.fillStyle = 'rgba(148, 163, 184, 0.16)';

        for (let x = cell; x < width; x += cell) {
            for (let y = cell; y < height; y += cell) {
                const near = Math.max(0, 1 - Math.hypot(x - pointer.x, y - pointer.y) / 220);
                const size = 2 + near * 4;
                context.fillStyle = near > 0 ? `rgba(58, 153, 249, ${0.2 + near * 0.8})` : 'rgba(148, 163, 184, 0.16)';
                context.fillRect(x - size / 2, y - size / 2, size, size);
            }
        }
    };

    const drawPulse = (pulse) => {
        const x = pulse.horizontal ? pulse.position : pulse.line;
        const y = pulse.horizontal ? pulse.line : pulse.position;
        const tailX = pulse.horizontal ? x - 90 : x;
        const tailY = pulse.horizontal ? y : y - 90;
        const colour = pulse.threat ? '251, 86, 107' : '58, 153, 249';
        const fade = pulse.caught > 0 ? Math.max(0, 1 - pulse.caught / 1.6) : 1;
        const gradient = context.createLinearGradient(tailX, tailY, x, y);

        gradient.addColorStop(0, `rgba(${colour}, 0)`);
        gradient.addColorStop(1, `rgba(${colour}, ${0.9 * fade})`);
        context.strokeStyle = gradient;
        context.lineWidth = 1.5;
        context.beginPath();
        context.moveTo(tailX, tailY);
        context.lineTo(x, y);
        context.stroke();

        context.fillStyle = `rgba(${colour}, ${fade})`;
        context.fillRect(x - 2.5, y - 2.5, 5, 5);

        if (pulse.caught > 0) {
            const size = 12 + Math.max(0, 0.25 - pulse.caught) * 90;
            context.strokeStyle = `rgba(${colour}, ${fade})`;
            context.strokeRect(x - size, y - size, size * 2, size * 2);
        }
    };

    const draw = (delta) => {
        context.clearRect(0, 0, width, height);
        drawGrid();

        pulses.forEach((pulse, index) => {
            if (pulse.caught > 0 || (pulse.threat && pulse.position >= pulse.catchAt)) {
                pulse.caught += delta;
            } else {
                pulse.position += pulse.speed * delta;
            }

            drawPulse(pulse);

            if (pulse.caught > 1.6 || pulse.position - 90 > (pulse.horizontal ? width : height)) {
                pulses[index] = createPulse();
            }
        });
    };

    const tick = (time) => {
        draw(Math.min((time - previous) / 1000, 0.05));
        previous = time;
        frame = requestAnimationFrame(tick);
    };

    const toggle = () => {
        const shouldRun = visible && !document.hidden && !reducedMotion;

        if (shouldRun && frame === null) {
            previous = performance.now();
            frame = requestAnimationFrame(tick);
        } else if (!shouldRun && frame !== null) {
            cancelAnimationFrame(frame);
            frame = null;
        }
    };

    new ResizeObserver(resize).observe(canvas);
    new IntersectionObserver(([entry]) => {
        visible = entry.isIntersecting;
        toggle();
    }).observe(canvas);
    document.addEventListener('visibilitychange', toggle);
    canvas.parentElement.addEventListener('pointermove', (event) => {
        const box = canvas.getBoundingClientRect();
        pointer.x = event.clientX - box.left;
        pointer.y = event.clientY - box.top;
    });
    canvas.parentElement.addEventListener('pointerleave', () => {
        pointer.x = pointer.y = -999;
    });
}
