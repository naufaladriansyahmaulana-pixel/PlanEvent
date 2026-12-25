<!-- Global Adaptive Page Navigation Loader -->
<div id="planevent-page-loader"
     class="fixed inset-0 z-[9999] pointer-events-none opacity-0 transition-opacity duration-200 flex flex-col items-center justify-center bg-slate-950/25 backdrop-blur-[2px]"
     aria-hidden="true">
    <!-- Top Progress Bar -->
    <div class="fixed top-0 left-0 right-0 h-1 bg-slate-200/50 overflow-hidden">
        <div id="planevent-loader-bar"
             class="h-full bg-gradient-to-r from-[#FF4F17] via-amber-400 to-[#FF4F17] w-0 transition-all duration-300 ease-out"></div>
    </div>

    <!-- Centered Floating Loader Card -->
    <div class="bg-white/95 backdrop-blur-md border border-slate-200 rounded-2xl px-6 py-5 shadow-2xl flex flex-col items-center gap-3">
        <div class="relative w-16 h-16 flex items-center justify-center">
            <div class="absolute inset-0 rounded-full border-2 border-slate-200 border-t-[#FF4F17] animate-spin"></div>
            <div class="w-12 h-12 rounded-full bg-white overflow-hidden flex items-center justify-center p-1 animate-pulse">
                <img src="{{ route('brand.logo') }}"
                     alt="PlanEvent"
                     class="w-full h-full object-contain">
            </div>
        </div>
        <div class="text-center">
            <span class="text-xs font-extrabold text-slate-900 tracking-tight block">PlanEvent</span>
            <span class="text-[10px] font-semibold text-slate-500">Memuat halaman...</span>
        </div>
    </div>
</div>

<script>
    (function () {
        const loader = document.getElementById('planevent-page-loader');
        const bar = document.getElementById('planevent-loader-bar');
        if (!loader || !bar) return;

        let progressTimer = null;
        let currentProgress = 0;

        function startLoading() {
            clearInterval(progressTimer);
            currentProgress = 18;
            bar.style.width = currentProgress + '%';
            loader.classList.remove('opacity-0', 'pointer-events-none');
            loader.classList.add('opacity-100');

            // Smoothly advance bar up to 90% while waiting for server response (adapts to fast or slow connections)
            progressTimer = setInterval(() => {
                if (currentProgress < 90) {
                    const step = currentProgress < 50 ? 8 : (currentProgress < 75 ? 3 : 1);
                    currentProgress = Math.min(90, currentProgress + step);
                    bar.style.width = currentProgress + '%';
                }
            }, 180);
        }

        function stopLoading() {
            clearInterval(progressTimer);
            bar.style.width = '100%';
            setTimeout(() => {
                loader.classList.add('opacity-0', 'pointer-events-none');
                loader.classList.remove('opacity-100');
                bar.style.width = '0%';
            }, 120);
        }

        // Trigger on internal link clicks
        document.addEventListener('click', function (e) {
            const link = e.target.closest('a');
            if (!link) return;
            if (e.defaultPrevented || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;

            const href = link.getAttribute('href');
            if (!href || href.startsWith('#') || href.startsWith('javascript:') || href.startsWith('mailto:') || href.startsWith('tel:')) return;
            if (link.hasAttribute('download') || link.getAttribute('target') === '_blank') return;
            if (link.dataset.noLoader === 'true') return;

            try {
                const url = new URL(link.href, window.location.origin);
                if (url.origin !== window.location.origin) return;
                if (url.pathname === window.location.pathname && url.search === window.location.search && url.hash) return;
            } catch (_) {
                return;
            }

            startLoading();
        }, true);

        // Trigger on standard full-page form submissions (skip AJAX / Alpine @submit.prevent)
        document.addEventListener('submit', function (e) {
            const form = e.target;
            if (!form || e.defaultPrevented) return;
            if (form.getAttribute('target') === '_blank' || form.dataset.noLoader === 'true') return;
            startLoading();
        });

        // Hide immediately when page finishes loading or restored from bfcache
        window.addEventListener('pageshow', stopLoading);
        window.addEventListener('load', stopLoading);
    })();
</script>
