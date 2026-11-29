
document.addEventListener('DOMContentLoaded', () => {

    // Elementos de notificaciones
    const notifBtn = document.getElementById('notifBtn');
    const notifPanel = document.getElementById('notifPanel');
    const notifWrapper = document.querySelector('.notif-wrapper');
    const markRead = document.getElementById('notifMarkRead');

    // Elementos del perfil
    const profileBtn = document.getElementById('profileBtn');
    const profileMenu = document.getElementById('profileMenu');
    const profileWrapper = document.querySelector('.profile-wrapper');

    // Cerrar notificaciones
    const cerrarNotificaciones = () => {
        if (!notifPanel || !notifBtn) return;

        notifPanel.hidden = true;
        notifBtn.setAttribute('aria-expanded', 'false');
    };

    // Cerrar perfil
    const cerrarPerfil = () => {
        if (!profileMenu || !profileBtn) return;

        profileMenu.hidden = true;
        profileBtn.setAttribute('aria-expanded', 'false');
    };

    // Abrir/cerrar notificaciones
    notifBtn?.addEventListener('click', (e) => {
        e.stopPropagation();

        const abrir = notifPanel.hidden;

        cerrarPerfil();

        notifPanel.hidden = !abrir;
        notifBtn.setAttribute('aria-expanded', String(abrir));
    });

    // Abrir/cerrar perfil
    profileBtn?.addEventListener('click', (e) => {
        e.stopPropagation();

        const abrir = profileMenu.hidden;

        cerrarNotificaciones();

        profileMenu.hidden = !abrir;
        profileBtn.setAttribute('aria-expanded', String(abrir));
    });

    // Cerrar al hacer clic fuera
    document.addEventListener('click', (e) => {

        if (notifWrapper && !notifWrapper.contains(e.target)) {
            cerrarNotificaciones();
        }

        if (profileWrapper && !profileWrapper.contains(e.target)) {
            cerrarPerfil();
        }
    });

    // Cerrar con Escape
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            cerrarNotificaciones();
            cerrarPerfil();
        }
    });

    // Marcar notificaciones como leídas (solo visual por ahora)
    markRead?.addEventListener('click', () => {

        notifPanel.querySelectorAll('.notif-item.unread')
            .forEach(item => item.classList.remove('unread'));

        notifPanel.querySelector('.notif-empty')?.remove();

        notifBtn.querySelector('.notification-dot')?.remove();

        markRead.textContent = 'Todas leídas';
        markRead.disabled = true;
    });

});
