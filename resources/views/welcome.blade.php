<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Dashboard</title>

  <!-- Inter font -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Tailwind -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: { sans: ['Inter','ui-sans-serif','system-ui'] },
          colors: { border: '#E5E7EB' }
        }
      }
    }
  </script>

  <!-- Feather + Chart.js -->
  <script src="https://unpkg.com/feather-icons"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    .card { box-shadow: 0 1px 2px rgba(16,24,40,.04), 0 1px 3px rgba(16,24,40,.1); }
    .kpi  { border: 1px solid #E5E7EB; }
    .pill { border:1px solid #E5E7EB; border-radius:9999px; padding:6px 12px; font-size:12px; }
    .pill-active { background:#111827; color:#fff; border-color:#111827; }
    .search { border:1px solid #E5E7EB; background:#F9FAFB; }
    .slider { position: relative; overflow: hidden; }
    .slider-track { display: flex; transition: transform 0.5s ease-in-out; }
    .slider img { flex-shrink: 0; width: 100%; height: 100%; object-cover; }
    .dots { position: absolute; bottom: 12px; left: 50%; transform: translateX(-50%); display: flex; gap: 6px; }
    .dot { width: 8px; height: 8px; border-radius: 50%; background: rgba(255,255,255,0.6); cursor: pointer; transition: background 0.3s; }
    .dot.active { background: white; }
  </style>
</head>
<body class="bg-[#F7F7F7] text-gray-900 font-sans min-h-screen">

  <!-- HEADER -->
<header class="bg-white sticky top-0 z-40 border-b border-gray-100 shadow-sm">
  <div class="mx-auto max-w-[1400px] px-4 sm:px-6">
    <div class="h-16 flex items-center justify-between">

      <!-- Left: Hamburger (mobile only) -->
      <div class="flex items-center gap-3 lg:hidden">
        <button id="menuBtn" class="inline-flex items-center justify-center w-10 h-10 rounded-md hover:bg-gray-50">
          <i data-feather="menu" class="w-6 h-6"></i>
        </button>
      </div>

      <!-- Desktop Nav aligned left -->
      <nav class="hidden lg:flex items-center gap-20 text-[14px] leading-5">
        <a class="flex items-center gap-2 font-semibold text-gray-900 bg-gray-100 px-3 py-2 rounded-md" href="#">
          <img src="https://i.imgur.com/qX35aWR.png" alt="Dashboard" class="w-5 h-5"> Dashboard
        </a>
        <a class="flex items-center gap-2 text-gray-600 hover:text-gray-900 font-medium" href="#">
          <img src="https://i.imgur.com/gC5XNqX.png" alt="Listings" class="w-5 h-5"> Listings
        </a>
        <a class="flex items-center gap-2 text-gray-600 hover:text-gray-900 font-medium" href="#">
          <img src="https://i.imgur.com/BMLvuCg.png" alt="Users" class="w-5 h-5"> Users
        </a>
        <a class="flex items-center gap-2 text-gray-600 hover:text-gray-900 font-medium" href="#">
          <img src="https://i.imgur.com/0d4Q2eb.png" alt="Request" class="w-5 h-5"> Request
        </a>
        <a class="flex items-center gap-2 text-gray-600 hover:text-gray-900 font-medium" href="#">
          <img src="https://i.imgur.com/Mbsffuk.png" alt="Applications" class="w-5 h-5"> Applications
        </a>
      </nav>

      <!-- Search aligned right -->
      <div class="relative hidden lg:block">
        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
          <i data-feather="search" class="w-4 h-4"></i>
        </span>
        <input class="search rounded-xl pl-9 pr-3 py-2 w-[400px] text-sm placeholder-gray-400" placeholder="Search listings, users here..." />
      </div>

    </div>
  </div>
</header>

  <!-- Mobile Overlay Nav -->
  <div id="overlay" class="fixed inset-0 bg-black/40 hidden z-50"></div>
  <div id="mobileNav" class="fixed top-0 right-0 w-72 h-full bg-white shadow-lg transform translate-x-full transition-transform duration-300 z-50">
    <div class="mx-auto max-w-[1400px] px-4 sm:px-6">
      <div class="flex items-center justify-between h-16 border-b">
        <span class="font-bold text-lg">Menu</span>
        <button id="closeMenu"><i data-feather="x" class="w-6 h-6"></i></button>
      </div>
      <div class="py-4">
        <!-- Mobile Search -->
        <div class="relative mb-5">
          <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
            <i data-feather="search" class="w-4 h-4"></i>
          </span>
          <input class="search rounded-xl pl-9 pr-3 py-2 w-full text-sm placeholder-gray-400" placeholder="Search..." />
        </div>
        <!-- Links -->
        <nav class="flex flex-col gap-3 text-[15px]">
          <a href="#" class="flex items-center gap-2 font-semibold text-gray-900 bg-gray-100 px-3 py-2 rounded-md">
            <img src="https://i.imgur.com/qX35aWR.png" alt="Dashboard" class="w-5 h-5"> Dashboard
          </a>
          <a href="#" class="flex items-center gap-2 text-gray-600 hover:text-gray-900">
            <img src="https://i.imgur.com/gC5XNqX.png" alt="Listings" class="w-5 h-5"> Listings
          </a>
          <a href="#" class="flex items-center gap-2 text-gray-600 hover:text-gray-900">
            <img src="https://i.imgur.com/BMLvuCg.png" alt="Users" class="w-5 h-5"> Users
          </a>
          <a href="#" class="flex items-center gap-2 text-gray-600 hover:text-gray-900">
            <img src="https://i.imgur.com/0d4Q2eb.png" alt="Request" class="w-5 h-5"> Request
          </a>
          <a href="#" class="flex items-center gap-2 text-gray-600 hover:text-gray-900">
            <img src="https://i.imgur.com/Mbsffuk.png" alt="Applications" class="w-5 h-5"> Applications
          </a>
        </nav>
      </div>
    </div>
  </div>


  <!-- MAIN -->
  <main class="mx-auto max-w-[1400px] px-4 sm:px-6 mt-6 pb-20">
    <h2 class="text-[22px] leading-7 font-semibold mb-4">Welcome, Ahmed</h2>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <!-- Sales Overview -->
      <section class="lg:col-span-2 bg-white card rounded-lg p-5">
        <div class="flex items-center justify-between mb-1">
          <h3 class="text-[18px] font-semibold">Sales Overview</h3>
          <button class="pill">View Transactions</button>
        </div>
        <p class="text-[13px] text-gray-500 mb-4">Showing overview Jan 2022 - Sep 2022</p>

        <div class="flex items-center justify-end gap-2 mb-3">
          <span class="pill">1 Week</span>
          <span class="pill">1 Month</span>
          <span class="pill pill-active">1 Year</span>
        </div>

        <!-- Chart + KPIs taller -->
        <div class="flex flex-col md:flex-row gap-4 h-[320px]">
          <div class="flex-1 border rounded-lg p-3">
            <canvas id="salesChart" class="w-full h-full"></canvas>
          </div>
          <div class="flex-1 grid grid-cols-2 gap-3 h-full">
            <div class="kpi rounded-lg p-4 flex flex-col justify-between">
              <p class="text-[12px] text-gray-500">Total Inflow <span class="text-emerald-600">2.5%</span></p>
              <p class="text-indigo-600 text-[18px] font-extrabold" style="color:#4545FE;">₦120,000,000.00</p>
            </div>
            <div class="kpi rounded-lg p-4 flex flex-col justify-between">
              <p class="text-[12px] text-gray-500">MRR <span class="text-emerald-600">2.5%</span></p>
              <p class="text-emerald-600 text-[18px] font-extrabold" style="color:#12B76A;">₦50,000,000.00</p>
            </div>
            <div class="kpi rounded-lg p-4 flex flex-col justify-between">
              <p class="text-[12px] text-gray-500">Commission Revenue <span class="text-emerald-600">0.5%</span></p>
              <p class="text-emerald-600 text-[18px] font-extrabold"  style="color:#12B76A;">₦200,000,000.00</p>
            </div>
            <div class="kpi rounded-lg p-4 flex flex-col justify-between">
              <p class="text-[12px] text-gray-500">GMV <span class="text-rose-600">0.5%</span></p>
              <p class="text-rose-600 text-[18px] font-extrabold">₦100,000,000.00</p>
            </div>
          </div>
        </div>
      </section>

      <!-- Listings + Users Overview -->
      <aside class="bg-white card rounded-lg p-5 flex flex-col justify-between h-[320px]">
        <div>
          <div class="flex items-center justify-between mb-2">
            <div class="flex items-center gap-2">
              <span class="rounded-lg bg-indigo-50 p-2 text-indigo-600"><i data-feather="home" class="w-4 h-4"></i></span>
              <h4 class="font-semibold text-[16px]">Listings Overview</h4>
            </div>
            <a href="#" class="text-[13px] text-indigo-600">View all ›</a>
          </div>
          <div class="grid grid-cols-3 text-center mb-4">
            <div><p class="text-[18px] font-semibold">1.8k</p><p class="text-[12px] text-gray-500">Total</p></div>
            <div><p class="text-[18px] font-semibold">80</p><p class="text-[12px] text-gray-500">Active</p></div>
            <div><p class="text-[18px] font-semibold">1k</p><p class="text-[12px] text-gray-500">Archived</p></div>
          </div>
        </div>
        <div>
          <div class="flex items-center justify-between mb-2">
            <div class="flex items-center gap-2">
              <span class="rounded-lg bg-indigo-50 p-2 text-indigo-600"><i data-feather="user" class="w-4 h-4"></i></span>
              <h4 class="font-semibold text-[16px]">Users Overview</h4>
            </div>
            <a href="#" class="text-[13px] text-indigo-600">View all ›</a>
          </div>
          <div class="grid grid-cols-3 text-center">
            <div><p class="text-[18px] font-semibold">20.7k</p><p class="text-[12px] text-gray-500">Total</p></div>
            <div><p class="text-[18px] font-semibold">8.5k</p><p class="text-[12px] text-gray-500">Riders</p></div>
            <div><p class="text-[18px] font-semibold">7.5k</p><p class="text-[12px] text-gray-500">Subscribers</p></div>
          </div>
        </div>
      </aside>
    </div>

    <!-- Bottom Listing Cards with Auto Sliders -->
    <section class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-6">
      <!-- Slider 1 -->
      <article class="relative rounded-xl overflow-hidden card h-[350px] slider">
        <div class="slider-track">
          <img src="https://i.imgur.com/LqCaqqf.png" alt="">
          <img src="https://i.imgur.com/pCFLXEW.png" alt="">
          <img src="https://i.imgur.com/8VjRfOI.png" alt="">
        </div>
        <div class="dots"></div>
      </article>
      <!-- Slider 2 -->
      <article class="relative rounded-xl overflow-hidden card h-[350px] slider">
        <div class="slider-track">
          <img src="https://i.imgur.com/8VjRfOI.png" alt="">
          <img src="https://i.imgur.com/pCFLXEW.png" alt="">
          <img src="https://i.imgur.com/LqCaqqf.png" alt="">
        </div>
        <div class="dots"></div>
      </article>
      <!-- Slider 3 -->
      <article class="relative rounded-xl overflow-hidden card h-[350px] slider">
        <div class="slider-track">
          <img src="https://i.imgur.com/pCFLXEW.png" alt="">
          <img src="https://i.imgur.com/8VjRfOI.png" alt="">
          <img src="https://i.imgur.com/LqCaqqf.png" alt="">
        </div>
        <div class="dots"></div>
      </article>
    </section>
  </main>

  <script>
    feather.replace();

    // Mobile nav toggle
    const menuBtn = document.getElementById('menuBtn');
    const closeBtn = document.getElementById('closeMenu');
    const nav = document.getElementById('mobileNav');
    const overlay = document.getElementById('overlay');

    function openNav() {
      nav.classList.remove('translate-x-full');
      overlay.classList.remove('hidden');
    }
    function closeNav() {
      nav.classList.add('translate-x-full');
      overlay.classList.add('hidden');
    }
    menuBtn?.addEventListener('click', openNav);
    closeBtn?.addEventListener('click', closeNav);
    overlay?.addEventListener('click', closeNav);

    // Chart
    (function initChartOnce() {
      if (window.__salesChart) return;
      const ctx = document.getElementById('salesChart').getContext('2d');
      window.__salesChart = new Chart(ctx, {
        type: 'bar',
        data: {
          labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep'],
          datasets: [
            { label: 'Revenue', data: [20,14,22,19,28,35,48,40,33], backgroundColor: '#2563EB' },
            { label: 'MRR',     data: [10,12,14,18,22,26,30,28,24], backgroundColor: '#22C55E' },
            { label: 'GMV',     data: [6,8,12,10,14,18,24,22,20],  backgroundColor: '#EF4444' }
          ]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: { legend: { display:false } },
          scales: {
            y: { beginAtZero:true, grid:{ color:'#F1F5F9' } },
            x: { grid:{ display:false } }
          }
        }
      });
    })();

    // Dotted Auto Sliders
    document.querySelectorAll('.slider').forEach(slider => {
      const track = slider.querySelector('.slider-track');
      const slides = track.children.length;
      const dotsContainer = slider.querySelector('.dots');
      let index = 0;

      // create dots
      for (let i = 0; i < slides; i++) {
        const dot = document.createElement('div');
        dot.className = 'dot' + (i === 0 ? ' active' : '');
        dot.addEventListener('click', () => {
          index = i;
          update();
          resetAutoSlide();
        });
        dotsContainer.appendChild(dot);
      }

      function update() {
        track.style.transform = `translateX(-${index * 100}%)`;
        dotsContainer.querySelectorAll('.dot').forEach((dot, i) => {
          dot.classList.toggle('active', i === index);
        });
      }

      function nextSlide() {
        index = (index + 1) % slides;
        update();
      }

      let auto = setInterval(nextSlide, 3000);
      function resetAutoSlide() {
        clearInterval(auto);
        auto = setInterval(nextSlide, 3000);
      }
    });
  </script>
</body>
</html>
