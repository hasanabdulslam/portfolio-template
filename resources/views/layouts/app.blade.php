@php
    $locale = app()->getLocale();
    $rtl = in_array($locale, ['ar', 'ckb', 'bad']);
    $siteName = \App\Models\Setting::get('site_name', 'Hasan Abdulsalam Mohammed');
    $siteImage = \App\Models\Setting::file('profile_image', asset('images/hasan.png'));
@endphp
<!doctype html>
{{-- [1] أضفنا x-data و x-bind:class لإدارة الوضع عبر Alpine.js --}}
{{-- إذا اختار المستخدم يدوياً نتبع اختياره، وإلا نتبع إعداد الجهاز --}}
<html lang="{{ $locale }}" dir="{{ $rtl ? 'rtl' : 'ltr' }}" class="scroll-smooth"
      x-data="{ dark: localStorage.getItem('theme') ? localStorage.getItem('theme') === 'dark' : window.matchMedia('(prefers-color-scheme: dark)').matches }"
      x-bind:class="{ 'dark': dark }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $siteName }} — {{ \App\Models\Setting::get('ui_role', __('site.role')) }}</title>
    <meta name="description" content="{{ \App\Models\Setting::get('ui_hero_subtitle', __('site.hero_subtitle')) }}">

    {{-- Open Graph — يتحكم بشكل الرابط عند مشاركته على LinkedIn/Facebook/WhatsApp --}}
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $siteName }} — {{ \App\Models\Setting::get('ui_role', __('site.role')) }}">
    <meta property="og:description" content="{{ \App\Models\Setting::get('ui_hero_subtitle', __('site.hero_subtitle')) }}">
    <meta property="og:image" content="{{ $siteImage }}">
    <meta property="og:url" content="{{ url()->current() }}">

    {{-- Twitter Card — يتحكم بشكل الرابط على X/Twitter --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $siteName }} — {{ \App\Models\Setting::get('ui_role', __('site.role')) }}">
    <meta name="twitter:description" content="{{ \App\Models\Setting::get('ui_hero_subtitle', __('site.hero_subtitle')) }}">
    <meta name="twitter:image" content="{{ $siteImage }}">

    {{-- أيقونة الموقع في تبويب المتصفح (favicon) --}}
    <link rel="icon" href="{{ $siteImage }}">

    {{-- [2] سكربت يطبّق الوضع فوراً قبل رسم الصفحة، لمنع وميض الألوان --}}
    {{-- إذا اختار المستخدم يدوياً نتبع اختياره، وإلا نتبع إعداد الجهاز تلقائياً --}}
    <script>
        const saved = localStorage.getItem('theme');
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        if (saved === 'dark' || (!saved && prefersDark)) {
            document.documentElement.classList.add('dark');
        }
    </script>

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',   {{-- [3] هذا السطر يفعّل وضع dark المعتمد على كلاس "dark" في <html> --}}
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui'],
                        mono: ['"JetBrains Mono"', 'ui-monospace', 'monospace'],
                    },
                    colors: { brand: { 400:'#22d3ee', 500:'#06b6d4', 600:'#0891b2' } },
                    keyframes: {
                        float: { '0%,100%':{transform:'translateY(0)'}, '50%':{transform:'translateY(-12px)'} },
                        fadeUp: { '0%':{opacity:0, transform:'translateY(24px)'}, '100%':{opacity:1, transform:'translateY(0)'} },
                        glow: { '0%,100%':{opacity:0.35}, '50%':{opacity:0.7} },
                    },
                    animation: {
                        float: 'float 6s ease-in-out infinite',
                        glow: 'glow 5s ease-in-out infinite',
                    }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        html, body { overflow-x: hidden; max-width: 100%; }
        body{font-family:'Inter',ui-sans-serif,system-ui}
        [dir="rtl"] body{font-family:'Inter','Tahoma',sans-serif}
        .mono{font-family:'JetBrains Mono',monospace}
        [x-cloak]{display:none!important}

        {{-- [4] خطوط الشبكة في الخلفية: لون فاتح خفيف للوضع الفاتح --}}
        .grid-bg{
            background-image:
                linear-gradient(rgba(8,145,178,0.08) 1px, transparent 1px),
                linear-gradient(90deg, rgba(8,145,178,0.08) 1px, transparent 1px);
            background-size: 44px 44px;
        }
        {{-- [4ب] وفي الوضع الداكن نستخدم اللون السماوي الخفيف كما كان --}}
        .dark .grid-bg{
            background-image:
                linear-gradient(rgba(34,211,238,0.06) 1px, transparent 1px),
                linear-gradient(90deg, rgba(34,211,238,0.06) 1px, transparent 1px);
        }

        .reveal{opacity:0; transform:translateY(28px); transition:opacity .7s ease, transform .7s ease;}
        .reveal.show{opacity:1; transform:translateY(0);}
    </style>
</head>
{{-- [5] الجسم: في الوضع الفاتح خلفية بيضاء ونص داكن، وفي الداكن العكس (dark:) --}}
<body class="bg-white text-slate-900 dark:bg-[#070b14] dark:text-slate-100 antialiased selection:bg-brand-500/30 transition-colors duration-300">
    @include('partials.particles')
    @include('partials.nav')
    <main>
        @yield('content')
    </main>
    @include('partials.footer')

    <script>
        // Scroll reveal
        const io = new IntersectionObserver((entries) => {
            entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('show'); });
        }, { threshold: 0.12 });
        document.querySelectorAll('.reveal').forEach(el => io.observe(el));
    </script>
    <script>
        // 3D Tilt — ربط على مستوى الصفحة كلها (event delegation) لضمان العمل
        document.addEventListener('mousemove', function (e) {
            const card = e.target.closest('.tilt');
            if (!card) return;
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            const rotateX = ((y - rect.height / 2) / (rect.height / 2)) * -12;
            const rotateY = ((x - rect.width / 2) / (rect.width / 2)) * 12;
            card.style.transition = 'transform 0.1s ease-out';
            card.style.transform =
                'perspective(800px) rotateX(' + rotateX + 'deg) rotateY(' + rotateY + 'deg) scale(1.04)';
        });
        document.addEventListener('mouseout', function (e) {
            const card = e.target.closest('.tilt');
            if (!card) return;
            if (!card.contains(e.relatedTarget)) {
                card.style.transform = 'perspective(800px) rotateX(0deg) rotateY(0deg) scale(1)';
            }
        });
    </script>

    {{-- [6] الاستماع لتغيّر إعداد الجهاز — يطبّقه فقط إن لم يختَر المستخدم يدوياً --}}
    <script>
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
            if (!localStorage.getItem('theme')) {
                document.documentElement.classList.toggle('dark', e.matches);
            }
        });
    </script>
</body>
</html>