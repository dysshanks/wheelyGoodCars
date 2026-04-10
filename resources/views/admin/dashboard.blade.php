<!DOCTYPE html>
<html lang="nl" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoMarkt — Live Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        tailwind.config = {
            theme: { extend: { fontFamily: { display: ['Syne','sans-serif'], mono: ['DM Mono','monospace'] } } }
        }
    </script>
</head>
<body class="bg-zinc-950 text-slate-300 font-mono h-screen overflow-hidden flex flex-col">

{{-- Scanlines --}}
<div class="fixed inset-0 pointer-events-none z-50"
     style="background:repeating-linear-gradient(0deg,transparent,transparent 2px,rgba(0,0,0,0.04) 2px,rgba(0,0,0,0.04) 4px)"></div>

{{-- Header --}}
<header class="flex items-center justify-between px-8 h-14 bg-zinc-900 border-b border-zinc-800 flex-shrink-0">
    <div class="font-display text-lg font-800 tracking-tight">
        AUTO<span class="text-orange-500">MARKT</span>
        <span class="text-zinc-600 text-xs font-mono font-400 tracking-widest ml-2">LIVE DASHBOARD</span>
    </div>
    <div class="flex items-center gap-5">
        <a href="{{ route('admin.tags') }}" class="text-zinc-600 hover:text-orange-500 text-xs uppercase tracking-widest transition-colors">← Beheer</a>
        <span class="text-zinc-600 text-xs font-mono" id="clock"></span>
        <div class="flex items-center gap-2 text-xs text-zinc-600 uppercase tracking-widest">
            <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
            <span id="last-update">laden...</span>
        </div>
        <button onclick="document.fullscreenElement?document.exitFullscreen():document.documentElement.requestFullscreen()"
                class="border border-zinc-800 hover:border-orange-500 hover:text-orange-500 text-zinc-600 text-xs px-3 py-1 rounded transition-colors uppercase tracking-widest">
            ⛶ Fullscreen
        </button>
    </div>
</header>

{{-- Grid --}}
<div class="flex-1 grid gap-px bg-zinc-800 overflow-hidden"
     style="grid-template-columns:repeat(12,1fr);grid-template-rows:repeat(10,1fr);">

    {{-- Total cars --}}
    <div class="bg-zinc-900 p-5 flex flex-col justify-between relative overflow-hidden" style="grid-column:1/4;grid-row:1/4;">
        <div class="text-xs uppercase tracking-widest text-zinc-600">Totaal aangeboden</div>
        <div>
            <div class="font-display font-800 text-5xl text-orange-500 transition-all" id="total-cars">—</div>
            <div class="text-xs text-zinc-600 mt-1">voertuigen in systeem</div>
            <div class="mt-4">
                <div class="flex justify-between text-xs mb-2">
                    <span class="text-green-400">Actief <span id="active-cars">—</span></span>
                    <span class="text-zinc-600">Verkocht <span id="sold-cars">—</span></span>
                </div>
                <div class="h-1 bg-zinc-800 rounded-full overflow-hidden">
                    <div id="active-bar" class="h-full bg-gradient-to-r from-green-600 to-green-400 rounded-full transition-all duration-700" style="width:0%"></div>
                </div>
            </div>
        </div>
        <div class="absolute bottom-0 left-0 h-0.5 bg-orange-500" style="animation:refreshbar 10s linear infinite"></div>
    </div>

    {{-- Today --}}
    <div class="bg-zinc-900 p-5 flex flex-col justify-between" style="grid-column:4/7;grid-row:1/3;">
        <div class="text-xs uppercase tracking-widest text-zinc-600">Vandaag aangeboden</div>
        <div>
            <div class="font-display font-800 text-5xl text-cyan-400" id="today-cars">—</div>
            <div class="text-xs text-zinc-600 mt-1">nieuwe auto's</div>
        </div>
    </div>

    {{-- Views today --}}
    <div class="bg-zinc-900 p-5 flex flex-col justify-between" style="grid-column:4/7;grid-row:3/4;">
        <div class="text-xs uppercase tracking-widest text-zinc-600">Views vandaag</div>
        <div class="font-display font-800 text-3xl text-white" id="views-today">—</div>
    </div>

    {{-- Sellers --}}
    <div class="bg-zinc-900 p-5 flex flex-col justify-between" style="grid-column:7/10;grid-row:1/3;">
        <div class="text-xs uppercase tracking-widest text-zinc-600">Aanbieders</div>
        <div>
            <div class="font-display font-800 text-5xl text-white" id="total-sellers">—</div>
            <div class="text-xs text-zinc-600 mt-1">geregistreerd</div>
        </div>
    </div>

    {{-- Avg --}}
    <div class="bg-zinc-900 p-5 flex flex-col justify-between" style="grid-column:7/10;grid-row:3/4;">
        <div class="text-xs uppercase tracking-widest text-zinc-600">Gem. auto's / aanbieder</div>
        <div class="font-display font-800 text-3xl text-orange-500" id="avg-cars">—</div>
    </div>

    {{-- Sold ratio --}}
    <div class="bg-zinc-900 p-5 flex flex-col justify-between" style="grid-column:10/13;grid-row:1/4;">
        <div class="text-xs uppercase tracking-widest text-zinc-600">Verkooppercentage</div>
        <div>
            <div class="font-display font-800 text-5xl text-green-400" id="sold-ratio">—<span class="text-2xl">%</span></div>
            <div class="text-xs text-zinc-600 mt-1">van totaal verkocht</div>
        </div>
        <div>
            <div class="h-2 bg-zinc-800 rounded-full overflow-hidden">
                <div id="sold-ratio-bar" class="h-full bg-gradient-to-r from-orange-700 to-orange-500 rounded-full transition-all duration-700" style="width:0%"></div>
            </div>
            <div class="flex justify-between text-xs text-zinc-700 mt-1"><span>0%</span><span>100%</span></div>
        </div>
    </div>

    {{-- Week chart --}}
    <div class="bg-zinc-900 p-5 flex flex-col" style="grid-column:1/7;grid-row:4/8;">
        <div class="text-xs uppercase tracking-widest text-zinc-600 mb-3">Aangeboden afgelopen 7 dagen</div>
        <div class="flex-1 min-h-0"><canvas id="weekChart"></canvas></div>
    </div>

    {{-- Top makes --}}
    <div class="bg-zinc-900 p-5 flex flex-col" style="grid-column:7/13;grid-row:4/8;">
        <div class="text-xs uppercase tracking-widest text-zinc-600 mb-3">Top merken</div>
        <div id="makes-bars" class="flex-1 flex flex-col justify-center gap-2"></div>
    </div>

    {{-- Price ranges --}}
    <div class="bg-zinc-900 p-5 flex flex-col" style="grid-column:1/5;grid-row:8/11;">
        <div class="text-xs uppercase tracking-widest text-zinc-600 mb-3">Prijssegmenten</div>
        <div id="price-ranges" class="flex-1 flex flex-col justify-center divide-y divide-zinc-800"></div>
    </div>

    {{-- Donut --}}
    <div class="bg-zinc-900 p-5 flex flex-col" style="grid-column:5/9;grid-row:8/11;">
        <div class="text-xs uppercase tracking-widest text-zinc-600 mb-3">Actief vs verkocht</div>
        <div class="flex-1 flex items-center justify-center relative">
            <canvas id="donutChart" style="max-height:130px;max-width:130px;"></canvas>
            <div class="absolute text-center pointer-events-none">
                <div class="font-display font-800 text-2xl text-white" id="donut-center">—</div>
                <div class="text-xs text-zinc-600 uppercase tracking-widest">totaal</div>
            </div>
        </div>
    </div>

    {{-- Status --}}
    <div class="bg-zinc-900 p-5 flex flex-col justify-between" style="grid-column:9/13;grid-row:8/11;">
        <div class="text-xs uppercase tracking-widest text-zinc-600">Systeem status</div>
        <div class="space-y-3">
            <div class="flex justify-between"><span class="text-xs text-zinc-600">Laatste refresh</span><span class="text-xs text-green-400" id="status-time">—</span></div>
            <div class="flex justify-between"><span class="text-xs text-zinc-600">Interval</span><span class="text-xs text-orange-500">10s</span></div>
            <div class="flex justify-between"><span class="text-xs text-zinc-600">Databron</span><span class="text-xs text-slate-300">Live DB</span></div>
            <div>
                <div class="text-xs text-zinc-600 uppercase tracking-widest mb-2">Volgende refresh</div>
                <div class="h-1 bg-zinc-800 rounded-full overflow-hidden">
                    <div id="next-refresh-bar" class="h-full bg-gradient-to-r from-cyan-700 to-cyan-400 rounded-full" style="width:100%;transition:width 10s linear;"></div>
                </div>
            </div>
        </div>
    </div>

</div>

<style>
    @keyframes refreshbar { from{width:100%} to{width:0%} }
</style>

<script>
    setInterval(() => document.getElementById('clock').textContent = new Date().toLocaleTimeString('nl-NL'), 1000);

    Chart.defaults.color = '#52525b';
    Chart.defaults.borderColor = '#27272a';
    Chart.defaults.font.family = "'DM Mono', monospace";
    Chart.defaults.font.size = 10;

    const weekChart = new Chart(document.getElementById('weekChart'), {
        type: 'bar',
        data: { labels: [], datasets: [{ data: [], backgroundColor: 'rgba(249,115,22,0.25)', borderColor: '#f97316', borderWidth: 1, borderRadius: 3 }] },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { grid: { color: '#27272a' } }, y: { grid: { color: '#27272a' }, ticks: { stepSize: 1 } } } }
    });

    const donutChart = new Chart(document.getElementById('donutChart'), {
        type: 'doughnut',
        data: { labels: ['Actief','Verkocht'], datasets: [{ data: [0,0], backgroundColor: ['#22c55e','#f97316'], borderWidth: 0 }] },
        options: { responsive: true, maintainAspectRatio: false, cutout: '72%', plugins: { legend: { display: false } } }
    });

    function animateValue(el, newVal) {
        const start = parseInt(el.textContent) || 0;
        let step = 0;
        const t = setInterval(() => {
            el.textContent = Math.round(start + (newVal - start) * ++step / 20);
            if (step >= 20) clearInterval(t);
        }, 20);
    }

    function updateDashboard(d) {
        animateValue(document.getElementById('total-cars'),    d.total_cars);
        animateValue(document.getElementById('active-cars'),   d.active_cars);
        animateValue(document.getElementById('sold-cars'),     d.sold_cars);
        animateValue(document.getElementById('today-cars'),    d.today_cars);
        animateValue(document.getElementById('total-sellers'), d.total_sellers);
        animateValue(document.getElementById('views-today'),   d.views_today);

        document.getElementById('avg-cars').textContent    = d.avg_cars_per_seller;
        document.getElementById('sold-ratio').innerHTML    = d.sold_ratio + '<span class="text-2xl">%</span>';
        document.getElementById('donut-center').textContent= d.total_cars;
        document.getElementById('status-time').textContent = d.updated_at;
        document.getElementById('last-update').textContent = 'bijgewerkt ' + d.updated_at;

        const ap = d.total_cars > 0 ? (d.active_cars / d.total_cars) * 100 : 0;
        document.getElementById('active-bar').style.width     = ap + '%';
        document.getElementById('sold-ratio-bar').style.width = d.sold_ratio + '%';

        weekChart.data.labels = d.last_7_days.map(x => x.date);
        weekChart.data.datasets[0].data = d.last_7_days.map(x => x.count);
        weekChart.update('active');

        donutChart.data.datasets[0].data = [d.active_cars, d.sold_cars];
        donutChart.update('active');

        const maxMake = Math.max(...d.top_makes.map(m => m.count));
        document.getElementById('makes-bars').innerHTML = d.top_makes.map(m => `
            <div class="flex items-center gap-2">
                <div class="text-xs text-zinc-500 w-20 truncate">${m.make}</div>
                <div class="flex-1 h-1.5 bg-zinc-800 rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-orange-700 to-orange-400 rounded-full transition-all duration-700" style="width:${maxMake>0?(m.count/maxMake)*100:0}%"></div>
                </div>
                <div class="text-xs text-zinc-600 w-7 text-right">${m.count}</div>
            </div>`).join('');

        const maxPrice = Math.max(...Object.values(d.price_ranges));
        document.getElementById('price-ranges').innerHTML = Object.entries(d.price_ranges).map(([l,c]) => `
            <div class="flex items-center gap-2 py-2">
                <div class="text-xs text-zinc-500 w-20">${l}</div>
                <div class="flex-1 h-1 bg-zinc-800 rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-cyan-700 to-cyan-400 rounded-full transition-all duration-700" style="width:${maxPrice>0?(c/maxPrice)*100:0}%"></div>
                </div>
                <div class="text-xs text-orange-500 w-7 text-right">${c}</div>
            </div>`).join('');

        const bar = document.getElementById('next-refresh-bar');
        bar.style.transition = 'none';
        bar.style.width = '100%';
        setTimeout(() => { bar.style.transition = 'width 10s linear'; bar.style.width = '0%'; }, 50);
    }

    async function fetchData() {
        try {
            const data = await fetch('{{ route('admin.dashboard.data') }}').then(r => r.json());
            updateDashboard(data);
        } catch(e) { console.error(e); }
    }

    fetchData();
    setInterval(fetchData, 10000);
</script>
</body>
</html>
