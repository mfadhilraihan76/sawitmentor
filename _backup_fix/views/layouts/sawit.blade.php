<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SawitMentor')</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root { --warna: @yield('warna', '#7367f0'); }
        body { background:#f5f5f9; }
        .side { width:250px; min-height:100vh; background:#fff; box-shadow:0 0 12px rgba(0,0,0,.06); }
        .side .logo { width:100%; height:auto; }
        .side a.nav-link { color:#555; border-radius:8px; margin-bottom:4px; }
        .side a.nav-link.active, .side a.nav-link:hover { background:var(--warna); color:#fff; }
        .hero { background:var(--warna); color:#fff; border-radius:12px; }
        .kartu { background:#fff; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,.06); }
        @media print {
            .side, .no-print { display:none !important; }
            body { background:#fff; }
            .kartu { box-shadow:none; }
        }
    </style>
</head>
<body>
<div class="d-flex">
    <aside class="side p-3">
        <div class="mb-4"><img class="logo" src="{{ asset('images/logo.png') }}" alt="SawitMentor"></div>
        <nav class="nav flex-column">
            @yield('menu')
        </nav>
    </aside>
    <main class="flex-grow-1 p-4">
        <div class="d-flex justify-content-between align-items-center mb-4 no-print">
            <span class="badge" style="background:var(--warna)">{{ strtoupper(auth()->user()->role) }}</span>
            </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-box-arrow-right"></i> Logout</button>
                </form>
            </div>
        </div>
        @yield('content')
    </main>
</div>
<script id="sawit-exact-layout">
document.addEventListener("DOMContentLoaded", function() {
    if (window.innerWidth < 992) return;

    // Cari elemen sidebar kiri gelap (berisi logo SawitMentor / menu Data Master)
    const sidebar = Array.from(document.querySelectorAll('aside, nav, div')).find(el => {
        const r = el.getBoundingClientRect();
        const bg = window.getComputedStyle(el).backgroundColor;
        return r.left <= 5 && r.width >= 180 && r.width <= 320 && r.height >= window.innerHeight * 0.75
               && bg !== 'rgba(0, 0, 0, 0)' && bg !== 'rgb(255, 255, 255)';
    });

    if (!sidebar) return;

    // Pastikan sidebar fixed di kiri dengan lebar pasti 250px
    const sbWidth = Math.round(sidebar.getBoundingClientRect().width) || 250;
    sidebar.style.setProperty('position', 'fixed', 'important');
    sidebar.style.setProperty('top', '0', 'important');
    sidebar.style.setProperty('left', '0', 'important');
    sidebar.style.setProperty('bottom', '0', 'important');
    sidebar.style.setProperty('width', sbWidth + 'px', 'important');
    sidebar.style.setProperty('z-index', '1030', 'important');

    // Dorong body / wrapper utama agar seluruh area konten dimulai tepat di kanan sidebar
    document.body.style.setProperty('padding-left', sbWidth + 'px', 'important');
    document.body.style.setProperty('overflow-x', 'hidden', 'important');

    // Jika ada elemen di dalam body yang tetap memakai margin-left negatif atau width 100vw, normalkan
    Array.from(document.body.children).forEach(child => {
        if (child === sidebar || child.tagName === 'SCRIPT' || child.tagName === 'STYLE') return;
        const cr = child.getBoundingClientRect();
        if (cr.left < sbWidth - 2) {
            child.style.setProperty('margin-left', '0px', 'important');
            child.style.setProperty('width', '100%', 'important');
        }
        child.style.setProperty('padding-left', '24px', 'important');
        child.style.setProperty('padding-right', '24px', 'important');
    });
});
</script>
<script id="sawit-topbar-fix">
document.addEventListener("DOMContentLoaded", function() {
    const profilePill = document.querySelector('a[title="Edit Profil"]');
    const logoutEl = Array.from(document.querySelectorAll('form[action*="logout"], a[href*="logout"], button'))
        .find(el => el.textContent.trim().includes('Logout'));
    const adminBadge = Array.from(document.querySelectorAll('span, div, small'))
        .find(el => el.children.length === 0 && el.textContent.trim() === 'ADMIN');

    if (logoutEl && profilePill) {
        // Ambil form pembungkus jika Logout berupa button di dalam <form>
        const logoutNode = logoutEl.closest('form') || logoutEl;

        // Cari baris header atas tempat ADMIN berada
        const topRow = adminBadge ? adminBadge.parentElement : logoutNode.parentElement;
        if (topRow) {
            topRow.style.setProperty('display', 'flex', 'important');
            topRow.style.setProperty('align-items', 'center', 'important');
            topRow.style.setProperty('justify-content', 'space-between', 'important');
            topRow.style.setProperty('width', '100%', 'important');
            topRow.style.setProperty('margin-bottom', '16px', 'important');

            if (adminBadge) {
                adminBadge.style.setProperty('margin-left', '0px', 'important');
            }

            // Satukan pill profil & tombol Logout dalam satu wadah di pojok kanan atas
            const rightBox = document.createElement('div');
            rightBox.style.setProperty('display', 'inline-flex', 'important');
            rightBox.style.setProperty('align-items', 'center', 'important');
            rightBox.style.setProperty('gap', '10px', 'important');
            rightBox.style.setProperty('margin-left', 'auto', 'important');

            logoutNode.style.setProperty('margin', '0', 'important');
            rightBox.appendChild(profilePill);
            rightBox.appendChild(logoutNode);
            topRow.appendChild(rightBox);
        }
    }
});
</script>
</body>
</html>