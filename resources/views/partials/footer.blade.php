@php use App\Models\Setting; @endphp
<footer class="border-t border-white/5 py-10 mt-24">
    <div class="max-w-6xl mx-auto px-6 flex flex-col md:flex-row items-center justify-between gap-4 text-sm text-slate-500">
        <p class="mono">&copy; {{ date('Y') }} {{ \App\Models\Setting::get('site_name', 'Hasan Abdulsalam Mohammed') }} — {{ \App\Models\Setting::get('ui_footer_rights', __('site.footer_rights')) }}</p>
        <div class="flex items-center gap-5">
            @if (Setting::get('social_linkedin'))
                <a href="{{ Setting::get('social_linkedin') }}" target="_blank" class="hover:text-brand-400 transition">LinkedIn</a>
            @endif
            @if (Setting::get('social_github'))
                <a href="{{ Setting::get('social_github') }}" target="_blank" class="hover:text-brand-400 transition">GitHub</a>
            @endif
            @if (Setting::get('social_email'))
                <a href="mailto:{{ Setting::get('social_email') }}" class="hover:text-brand-400 transition">Email</a>
            @endif
            @if (Setting::get('social_phone'))
                <a href="tel:{{ Setting::get('social_phone') }}" class="hover:text-brand-400 transition">Phone</a>
            @endif
        </div>
    </div>
</footer>
