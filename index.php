<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OverScroller</title>
    <link rel="stylesheet" href="ovscroll.css">
</head>

<body>
    <div class="overflow-scroller">
        <img src="https://i.pravatar.cc/410?img=1" alt="" />
        <img src="https://i.pravatar.cc/410?img=2" alt="" />
        <img src="https://i.pravatar.cc/410?img=3" alt="" />
        <img src="https://i.pravatar.cc/410?img=4" alt="" />
        <img src="https://i.pravatar.cc/410?img=5" alt="" />
        <img src="https://i.pravatar.cc/410?img=6" alt="" />
        <img src="https://i.pravatar.cc/410?img=7" alt="" />
        <img src="https://i.pravatar.cc/410?img=8" alt="" />
        <img src="https://i.pravatar.cc/410?img=9" alt="" />
        <img src="https://i.pravatar.cc/410?img=10" alt="" />
        <img src="https://i.pravatar.cc/410?img=11" alt="" />
        <img src="https://i.pravatar.cc/410?img=12" alt="" />
        <img src="https://i.pravatar.cc/410?img=13" alt="" />
        <img src="https://i.pravatar.cc/410?img=14" alt="" />
        <img src="https://i.pravatar.cc/410?img=15" alt="" />
        <img src="https://i.pravatar.cc/410?img=16" alt="" />
        <img src="https://i.pravatar.cc/410?img=17" alt="" />
        <img src="https://i.pravatar.cc/410?img=18" alt="" />
        <img src="https://i.pravatar.cc/410?img=19" alt="" />
        <img src="https://i.pravatar.cc/410?img=20" alt="" />
        <img src="https://i.pravatar.cc/410?img=21" alt="" />
        <img src="https://i.pravatar.cc/410?img=22" alt="" />
        <img src="https://i.pravatar.cc/410?img=23" alt="" />
        <img src="https://i.pravatar.cc/410?img=24" alt="" />
    </div>

    <script>
        const scroller = document.querySelector('.overflow-scroller');

        if (scroller && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            scroller.classList.add('auto-scroll-active');
            const slides = Array.from(scroller.children);

            let direction = 1;
            let paused = false;
            let pausedByMouse = false;
            const speed = 140;
            let position = scroller.scrollLeft;
            let lastTime = performance.now();

            const updateSlideFocus = () => {
                const centerX = scroller.scrollLeft + scroller.clientWidth / 2;
                const falloff = scroller.clientWidth * 0.75;

                for (const slide of slides) {
                    const slideCenter = slide.offsetLeft + slide.offsetWidth / 2;
                    const distance = Math.abs(centerX - slideCenter);
                    const t = Math.min(distance / falloff, 1);
                    const scale = 1 - t * 0.25;
                    const opacity = 1 - t * 0.95;
                    const sepiaPercent = Math.round(t * 100);
                    const saturationPercent = Math.round(100 - t * 35);

                    slide.style.transform = `scale(${scale})`;
                    slide.style.opacity = opacity;
                    slide.style.filter = `sepia(${sepiaPercent}%) saturate(${saturationPercent}%)`;
                }
            };

            const tick = (time) => {
                const maxScroll = scroller.scrollWidth - scroller.clientWidth;
                const deltaSeconds = Math.min((time - lastTime) / 1000, 0.033);
                lastTime = time;

                if (!paused && maxScroll > 0) {
                    position += speed * deltaSeconds * direction;

                    if (position >= maxScroll) {
                        position = maxScroll;
                        direction = -1;
                    } else if (position <= 0) {
                        position = 0;
                        direction = 1;
                    }

                    scroller.scrollLeft = position;
                } else if (maxScroll <= 0) {
                    position = 0;
                }

                updateSlideFocus();

                requestAnimationFrame(tick);
            };

            scroller.addEventListener('mouseenter', () => {
                paused = true;
                pausedByMouse = true;
            });

            scroller.addEventListener('mouseleave', () => {
                if (pausedByMouse) {
                    direction *= -1;
                    pausedByMouse = false;
                }
                paused = false;
                lastTime = performance.now();
            });

            updateSlideFocus();
            requestAnimationFrame(tick);
        }
    </script>
</body>

</html>