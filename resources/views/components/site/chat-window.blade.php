<!-- Accessible Chat Window -->
<div id="mzChatDrawer"
     x-show="showChat"
     x-cloak
     x-transition.opacity.duration.200ms
     @keydown.escape.window="if (showChat && !window.__mzModalOpen) closeChat()"
     @keydown.tab="trapChatFocus($event)"
     class="mz-chat-drawer"
     role="dialog"
     aria-modal="true"
     aria-labelledby="mzChatTitle">

    <!-- Header -->
    <div class="mz-chat-header">
        <div class="mz-chat-brand">
            <img src="{{ asset('img/portfolio/Livechatbot.gif') }}" alt="" width="28" height="28" class="mz-chat-avatar" aria-hidden="true">
            <h3 id="mzChatTitle" data-i18n="chat.title">Asistente MZ IA</h3>
        </div>
        <button type="button" @click="closeChat()" class="mz-chat-close" aria-label="Cerrar chat" data-i18n-aria="a11y.close_chat">&times;</button>
    </div>

    <!-- Message Area -->
    <div class="chat-messages mz-chat-messages" x-ref="messageContainer" role="log" aria-live="polite" aria-relevant="additions text">
        <template x-for="message in messages" :key="message.id">
            <div class="mz-chat-row" :class="message.from === 'user' ? 'is-user' : 'is-ai'">
                <div class="mz-chat-bubble">
                    <p x-text="message.text"></p>
                </div>
            </div>
        </template>
        <div x-show="loading" class="mz-chat-row is-ai">
            <div class="mz-chat-bubble is-typing">
                <em data-i18n="chat.typing">Escribiendo...</em>
            </div>
        </div>
    </div>

    <!-- Quick Suggested Prompts -->
    <div class="mz-chat-prompts" x-show="messages.length <= 2 && !loading">
        <template x-for="prompt in quickPrompts" :key="prompt">
            <button type="button"
                    class="mz-chat-chip"
                    @click="askPrompt(prompt)"
                    x-text="prompt"></button>
        </template>
    </div>

    <!-- Input Area + Privacy Notice -->
    <div class="mz-chat-footer">
        <form @submit.prevent="sendMessage" class="mz-chat-form">
            <label for="mzChatInput" class="visually-hidden" data-i18n="chat.input_label">Escribe tu pregunta para el asistente</label>
            <input id="mzChatInput"
                   name="message"
                   autocomplete="off"
                   x-model="newMessage"
                   x-ref="chatInput"
                   type="text"
                   maxlength="255"
                   placeholder="Pregunta sobre Héctor, Lab, BIM..."
                   data-i18n-placeholder="chat.placeholder"
                   class="mz-chat-input">
            <button type="submit" :disabled="loading" class="mz-chat-send" aria-label="Enviar mensaje" data-i18n-aria="a11y.send_chat">
                <i class="bi bi-send-fill" aria-hidden="true"></i>
            </button>
        </form>
        <p class="mz-chat-notice" data-i18n="chat.notice">Impulsado por MZ IA (Gemini) · No compartas datos sensibles.</p>
    </div>
</div>
