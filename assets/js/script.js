// Mobile menu toggle
document.getElementById('navToggle')?.addEventListener('click', function() {
    document.getElementById('navMenu').classList.toggle('active');
});

// Auto-hide flash message
setTimeout(() => {
    const flash = document.querySelector('.flash-message');
    if (flash) {
        flash.style.transition = 'opacity 0.3s';
        flash.style.opacity = '0';
        setTimeout(() => flash.remove(), 300);
    }
}, 5000);

// Delete confirmation
document.querySelectorAll('.delete-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        const url = this.getAttribute('href');
        const name = this.getAttribute('data-name') || 'item ini';
        
        if (confirm(`Apakah Anda yakin ingin menghapus "${name}"? Tindakan ini tidak dapat dibatalkan.`)) {
            window.location.href = url;
        }
    });
});

// Auto resize textarea
document.querySelectorAll('textarea[data-auto-resize]')?.forEach(textarea => {
    textarea.addEventListener('input', function() {
        this.style.height = 'auto';
        this.style.height = this.scrollHeight + 'px';
    });
});

// Slug auto-generate
const titleInput = document.getElementById('title');
const slugInput = document.getElementById('slug');
if (titleInput && slugInput && !slugInput.value) {
    titleInput.addEventListener('input', function() {
        let slug = this.value.toLowerCase()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-')
            .trim('-');
        slugInput.value = slug;
    });
}