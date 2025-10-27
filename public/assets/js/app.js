document.addEventListener('DOMContentLoaded', () => {
    const typingForms = document.querySelectorAll('[data-chat-input]');
    typingForms.forEach(form => {
        form.addEventListener('input', () => {
            // placeholder para envio de flag "digitando..."
        });
    });
});
