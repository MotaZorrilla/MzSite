<!-- Animated MZ IA Robot Trigger (Replicated from motazorrilla.com Livechatbot.gif) -->
<button type="button"
        x-ref="chatTrigger"
        x-show="!showChat"
        @click="openChat()"
        class="mz-dock-btn ai-gif"
        aria-haspopup="dialog"
        aria-controls="mzChatDrawer"
        aria-label="Abrir Asistente MZ IA"
        title="Asistente MZ IA"
        data-i18n-aria="a11y.open_chat">
    <img src="{{ asset('img/portfolio/Livechatbot.gif') }}" alt="" width="72" height="72" decoding="async" fetchpriority="low" class="mz-ai-gif" aria-hidden="true">
    <span class="mz-ai-badge" data-i18n="chat.trigger">MZ IA</span>
</button>
