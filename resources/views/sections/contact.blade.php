{{-- CONTACT --}}
<section id="contact" class="py-16 md:py-24 px-6 border-t border-slate-200 dark:border-white/5 bg-slate-50 dark:bg-white/[0.015]">
    <div class="max-w-2xl mx-auto text-center reveal">
        <p class="mono text-xs uppercase tracking-widest text-brand-600 dark:text-brand-400">// {{ \App\Models\Setting::get('ui_contact_kicker', __('site.contact_kicker')) }}</p>
        <h2 class="mt-3 text-3xl font-bold text-slate-900 dark:text-white mb-4">{{ \App\Models\Setting::get('ui_contact_title', __('site.contact_title')) }}</h2>
        <p class="text-slate-600 dark:text-slate-400 mb-10">{{ \App\Models\Setting::get('ui_contact_subtitle', __('site.contact_subtitle')) }}</p>

        @if (session('status'))
            <div class="mb-6 px-4 py-3 rounded-lg bg-emerald-500/10 border border-emerald-500/30 text-emerald-600 dark:text-emerald-400 text-sm">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('contact.store') }}" class="text-start space-y-4">
            @csrf
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="{{ \App\Models\Setting::get('ui_form_name', __('site.form_name')) }}" class="w-full px-4 py-3 rounded-lg bg-white dark:bg-[#070b14] border border-slate-300 dark:border-white/10 text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:border-brand-500 dark:focus:border-brand-400">
                    @error('name') <p class="text-red-500 dark:text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="{{ \App\Models\Setting::get('ui_form_email', __('site.form_email')) }}" class="w-full px-4 py-3 rounded-lg bg-white dark:bg-[#070b14] border border-slate-300 dark:border-white/10 text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:border-brand-500 dark:focus:border-brand-400">
                    @error('email') <p class="text-red-500 dark:text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
            <input type="text" name="subject" value="{{ old('subject') }}" placeholder="{{ \App\Models\Setting::get('ui_form_subject', __('site.form_subject')) }}" class="w-full px-4 py-3 rounded-lg bg-white dark:bg-[#070b14] border border-slate-300 dark:border-white/10 text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:border-brand-500 dark:focus:border-brand-400">
            <div>
                <textarea name="message" rows="5" placeholder="{{ \App\Models\Setting::get('ui_form_message', __('site.form_message')) }}" class="w-full px-4 py-3 rounded-lg bg-white dark:bg-[#070b14] border border-slate-300 dark:border-white/10 text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:border-brand-500 dark:focus:border-brand-400">{{ old('message') }}</textarea>
                @error('message') <p class="text-red-500 dark:text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="w-full md:w-auto px-8 py-3 rounded-lg bg-brand-500 hover:bg-brand-400 text-white dark:text-slate-950 font-semibold transition">{{ \App\Models\Setting::get('ui_form_send', __('site.form_send')) }}</button>
        </form>
    </div>
</section>


