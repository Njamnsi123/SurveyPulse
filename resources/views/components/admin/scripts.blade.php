<script>
// ═══════════════════════════
// SIDEBAR
// ═══════════════════════════
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('collapsed');
}

function openMobileSidebar() {
    document.getElementById('sidebar').classList.add('mobile-open');
    document.getElementById('sidebarOverlay').classList.add('show');
}

function closeMobileSidebar() {
    document.getElementById('sidebar').classList.remove('mobile-open');
    document.getElementById('sidebarOverlay').classList.remove('show');
}

// ═══════════════════════════
// THEME
// ═══════════════════════════
function toggleTheme() {
    const html = document.documentElement;
    const icon = document.getElementById('themeIcon');
    if (html.classList.contains('dark')) {
        html.classList.remove('dark');
        icon.classList.replace('fa-moon', 'fa-sun');
        localStorage.setItem('theme', 'light');
    } else {
        html.classList.add('dark');
        icon.classList.replace('fa-sun', 'fa-moon');
        localStorage.setItem('theme', 'dark');
    }
}

// Apply saved theme on load
(function () {
    const saved = localStorage.getItem('theme');
    const icon = document.getElementById('themeIcon');
    if (saved === 'light') {
        document.documentElement.classList.remove('dark');
        if (icon) icon.classList.replace('fa-moon', 'fa-sun');
    }
})();

// ═══════════════════════════
// TOAST
// ═══════════════════════════
function showToast(msg, type = 'info') {
    const wrap = document.getElementById('toastWrap');
    const iconMap = { success: 'fa-check', error: 'fa-xmark', warning: 'fa-exclamation-triangle', info: 'fa-info-circle' };
    const typeMap = { success: 'suc', error: 'err', warning: 'wrn', info: 'inf' };
    const t = document.createElement('div');
    t.className = 'toast';
    t.innerHTML = `<div class="toast-ic ${typeMap[type]}"><i class="fas ${iconMap[type]}"></i></div><span class="toast-msg">${msg}</span>`;
    wrap.appendChild(t);
    setTimeout(() => {
        t.classList.add('out');
        setTimeout(() => t.remove(), 200);
    }, 3000);
}

// ═══════════════════════════
// CONFIRM MODAL
// ═══════════════════════════
function confirmAction(title, text, confirmLabel, type, onConfirm) {
    const ov = document.createElement('div');
    ov.className = 'modal-overlay';
    const btnStyle = type === 'danger' ? 'background:var(--danger)' : 'background:var(--primary)';
    ov.innerHTML = `
        <div class="modal-box">
            <div class="modal-title">${title}</div>
            <div class="modal-text">${text}</div>
            <div class="modal-btns">
                <button class="btn-outline btn-sm" onclick="this.closest('.modal-overlay').remove()">Cancel</button>
                <button class="btn-primary btn-sm" style="${btnStyle}" id="modalConfirmBtn">${confirmLabel}</button>
            </div>
        </div>`;
    document.body.appendChild(ov);
    document.getElementById('modalConfirmBtn').addEventListener('click', () => {
        ov.remove();
        onConfirm();
    });
}

// ═══════════════════════════
// CSRF HELPER
// ═══════════════════════════
function csrfToken() {
    return document.querySelector('meta[name="csrf-token"]').content;
}

// ═══════════════════════════
// DELETE SURVEY (shared)
// ═══════════════════════════
function deleteSurvey(id, title) {
    confirmAction(
        'Delete Survey?',
        `This will permanently remove <strong>"${title}"</strong> and all its data.`,
        'Delete',
        'danger',
        () => {
            fetch(`/admin/surveys/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken(),
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showToast('Survey deleted', 'success');
                    setTimeout(() => window.location.reload(), 800);
                } else {
                    showToast(data.error || 'Delete failed', 'error');
                }
            })
            .catch(() => showToast('Server error', 'error'));
        }
    );
}
</script>