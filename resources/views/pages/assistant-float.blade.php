<button type="button" id="gang-ai-launcher" class="gang-ai-launcher"
    aria-label="{{ app()->isLocale('ar') ? __('Open chat with Gang Assistant') : 'Chat with Gang AI' }}"
    aria-haspopup="dialog" aria-controls="gang-ai-dialog" aria-expanded="false">
    <x-gang-mark />
</button>

<dialog id="gang-ai-dialog" class="gang-ai-dialog" aria-labelledby="gang-ai-dialog-title">
    @include('pages.assistant-chat', [
        'floatingChat' => true,
        'messages' => auth('web')->check() ? [] : session('gang_ai_guest_messages', []),
        'current' => null,
    ])
</dialog>
<div id="gang-ai-hint" dir="auto" hidden></div>

<style>
#gang-ai-hint {
    position: fixed;
    right: 5.5rem;
    bottom: 1.5rem;
    z-index: 6;
    max-width: min(280px, calc(100vw - 110px));
    padding: 12px 18px;
    background: light-dark(#ffffff, #193b29);
    color: light-dark(#193b29, #ffffff);
    border: 1px solid #a4ce4f;
    border-radius: 18px;
    box-shadow: 0 5px 20px #0002;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
    animation: gangHintIn .3s ease;
}

@keyframes gangHintIn {
    from { opacity: 0; transform: translateY(8px); }
    to { opacity: 1; transform: translateY(0); }
}

@media (max-width: 767px) {
    #gang-ai-hint {
        bottom: 5.5rem;
    }
}

@media (prefers-reduced-motion: reduce) {
    #gang-ai-hint {
        animation: none;
    }
}
</style>

<script>
(() => {
    const hint = document.getElementById('gang-ai-hint');
    const launcher = document.getElementById('gang-ai-launcher');
    const dialog = document.getElementById('gang-ai-dialog');

    if (!hint || !launcher || !dialog) return;

    const messages = document.documentElement.lang === 'ar'
        ? [
            'عَ بالك تلعب؟ أنا بساعدك! 👋',
            'بتدور على ملعب قريب؟ خلّيها عليّ! 📍',
            'محتار وين تلعب؟ اسألني! ⚽',
            'بدك تجمع الشلّة؟ أنا هون! 🔥',
            'احكيلي شو ببالك ونرتّب لعبتك! 🏀'
        ]
        : [
            'Ready to play? I got you! 👋',
            'Looking for a nearby court? 📍',
            'Need a hand? Just ask! ⚽',
            'Let’s get your gang together! 🔥'
        ];

    let lastIndex = -1;
    let hideTimer;

    function showHint() {
        if (dialog.open || document.hidden) return;

        let randomIndex;

do {
    randomIndex = Math.floor(Math.random() * messages.length);
} while (randomIndex === lastIndex);

lastIndex = randomIndex;
hint.textContent = messages[randomIndex];
        hint.hidden = false;

        clearTimeout(hideTimer);
        hideTimer = setTimeout(() => {
            hint.hidden = true;
        }, 6000);
    }

    setTimeout(showHint, 3000);
    setInterval(showHint, 25000);

    launcher.addEventListener('click', () => {
        hint.hidden = true;
    });

    hint.addEventListener('click', () => {
        hint.hidden = true;
        launcher.click();
    });
})();
</script>