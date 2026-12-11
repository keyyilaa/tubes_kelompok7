import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

// Salin teks ke clipboard lalu tampilkan notifikasi kecil.
window.copyText = async (text, message = 'Disalin ke clipboard') => {
    try {
        await navigator.clipboard.writeText(text);
    } catch {
        const t = document.createElement('textarea');
        t.value = text; document.body.appendChild(t); t.select(); document.execCommand('copy'); t.remove();
    }
    window.dispatchEvent(new CustomEvent('toast', { detail: message }));
};

Alpine.start();
