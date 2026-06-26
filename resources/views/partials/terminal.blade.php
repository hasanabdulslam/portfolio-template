{{-- تيرمينال حي: سطوره تُدار من الأدمن (جدول terminal_lines) مع تلوين تلقائي --}}
@php
    $termLines = \App\Models\TerminalLine::orderBy('sort_order')->get();
@endphp
<div class="rounded-xl overflow-hidden border border-slate-200 dark:border-white/10 bg-white dark:bg-[#0d1320] shadow-2xl max-w-full">
    <div class="flex items-center gap-2 px-4 py-3 border-b border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-white/[0.02]">
        <span class="w-3 h-3 rounded-full bg-red-400"></span>
        <span class="w-3 h-3 rounded-full bg-yellow-400"></span>
        <span class="w-3 h-3 rounded-full bg-green-400"></span>
        <span class="mono text-xs text-slate-400 dark:text-slate-500 ms-2">~/hasan — zsh</span>
    </div>
    <div class="mono text-xs sm:text-sm p-4 leading-relaxed text-slate-700 dark:text-slate-300 min-h-[220px] overflow-x-auto" dir="ltr">
        <div id="term-out"></div><span id="term-cursor" class="inline-block w-2 h-4 bg-brand-500 align-middle"></span>
    </div>
</div>

<script id="term-data" type="application/json">
[
@foreach ($termLines as $tl)
{"type": {!! json_encode($tl->type) !!}, "content": {!! json_encode($tl->content ?? '') !!}}@if(!$loop->last),@endif
@endforeach
]
</script>

@verbatim
<script>
(function () {
    const out = document.getElementById('term-out');
    const cursor = document.getElementById('term-cursor');
    const dataEl = document.getElementById('term-data');
    if (!out || !dataEl) return;

    let steps = [];
    try { steps = JSON.parse(dataEl.textContent) || []; } catch (e) { steps = []; }
    if (!steps.length) return;

    const COL = {
        prompt: '#22d3ee',
        comment: '#64748b',
        kw: '#22d3ee',     // function, if, else, return...
        str: '#34d399',    // "نصوص"
        fn: '#818cf8',     // أسماء الدوال
        num: '#f59e0b',    // أرقام
        out: '#94a3b8',    // ناتج عادي
        ok: '#34d399'
    };
    const KEYWORDS = ['function','return','if','else','const','let','var','for','while','new','await','async','true','false','null','import','export','class'];

    function esc(t){ return t.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;'); }

    // تلوين تلقائي لسطر كود/ناتج
    function highlight(text) {
        // 1) احمِ النصوص بين علامات اقتباس والتعليقات أولاً عبر علامات مؤقتة
        let tokens = [];
        let i = 0;
        // التعليقات //...
        // نقسّم يدوياً: نمرّ على النص
        let result = '';
        let rest = text;

        // تعليق على مستوى السطر
        let commentIdx = rest.indexOf('//');
        let codePart = rest, commentPart = '';
        if (commentIdx !== -1) {
            codePart = rest.slice(0, commentIdx);
            commentPart = rest.slice(commentIdx);
        }

        // نعالج codePart: نلوّن النصوص "..." و '...' أولاً
        let out = '';
        let re = /("[^"]*"|'[^']*')/g;
        let lastIndex = 0; let m;
        while ((m = re.exec(codePart)) !== null) {
            out += colorCode(codePart.slice(lastIndex, m.index));
            out += '<span style="color:' + COL.str + '">' + esc(m[0]) + '</span>';
            lastIndex = m.index + m[0].length;
        }
        out += colorCode(codePart.slice(lastIndex));

        if (commentPart) {
            out += '<span style="color:' + COL.comment + '">' + esc(commentPart) + '</span>';
        }
        return out;
    }

    // تلوين الكلمات المفتاحية + الدوال + الأرقام داخل جزء كود (بلا نصوص/تعليقات)
    function colorCode(code) {
        if (!code) return '';
        // نقسّم مع الحفاظ على الفواصل
        return code.replace(/([A-Za-z_]\w*)(\s*\()?|(\d+)|([^A-Za-z_\d]+)/g, function (full, word, paren, num, other) {
            if (word !== undefined && word !== '') {
                if (KEYWORDS.indexOf(word) !== -1) {
                    return '<span style="color:' + COL.kw + ';font-weight:700">' + esc(word) + '</span>' + (paren || '');
                }
                if (paren) { // اسم متبوع بقوس = دالة
                    return '<span style="color:' + COL.fn + '">' + esc(word) + '</span>' + paren;
                }
                return esc(word);
            }
            if (num !== undefined && num !== '') {
                return '<span style="color:' + COL.num + '">' + esc(num) + '</span>';
            }
            return esc(other || '');
        });
    }

    let si = 0;
    function nextStep() {
        if (si >= steps.length) {
            setTimeout(function () { out.innerHTML = ''; si = 0; nextStep(); }, 5000);
            return;
        }
        const step = steps[si];
        const type = step.type || 'cmd';
        const content = step.content || '';

        if (type === 'gap') {
            out.innerHTML += '<div style="height:0.5rem"></div>';
            si++; return nextStep();
        }
        if (type === 'comment') {
            out.innerHTML += '<div style="color:' + COL.comment + '">// ' + esc(content) + '</div>';
            si++; return setTimeout(nextStep, 250);
        }
        if (type === 'output') {
            out.innerHTML += '<div>' + highlight(content) + '</div>';
            si++; return setTimeout(nextStep, 450);
        }
        // cmd: يُكتب حرفاً حرفاً، ثم يُلوّن عند الاكتمال
        const lineEl = document.createElement('div');
        lineEl.innerHTML = '<span style="color:' + COL.prompt + ';font-weight:700">\u279C ~</span> <span class="cmd-typed"></span>';
        out.appendChild(lineEl);
        const typedEl = lineEl.querySelector('.cmd-typed');
        let ci = 0;
        (function typeChar() {
            if (ci <= content.length) {
                typedEl.textContent = content.slice(0, ci);
                ci++;
                setTimeout(typeChar, Math.random() * 50 + 30);
            } else {
                typedEl.innerHTML = highlight(content); // تلوين بعد الكتابة
                si++;
                setTimeout(nextStep, 450);
            }
        })();
    }

    setInterval(function () {
        cursor.style.opacity = cursor.style.opacity === '0' ? '1' : '0';
    }, 530);

    nextStep();
})();
</script>
@endverbatim
