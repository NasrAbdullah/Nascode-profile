document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const openButton = document.getElementById('mobileMenuButton');
    const closeButton = document.getElementById('closeSidebar');
    const themeButton = document.getElementById('themeButton');

    // Mobile navigation
    function openSidebar() {
        sidebar?.classList.add('is-open');
        overlay?.classList.add('is-visible');
        openButton?.setAttribute('aria-expanded', 'true');
        document.body.style.overflow = 'hidden';
    }

    function closeSidebar() {
        sidebar?.classList.remove('is-open');
        overlay?.classList.remove('is-visible');
        openButton?.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
    }

    openButton?.addEventListener('click', openSidebar);
    closeButton?.addEventListener('click', closeSidebar);
    overlay?.addEventListener('click', closeSidebar);

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') closeSidebar();
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth > 760) closeSidebar();
    });

    // Real dark and light themes
    const savedTheme = localStorage.getItem('nascode-theme');
    const initialTheme = savedTheme === 'light' ? 'light' : 'dark';

    function applyTheme(theme) {
        document.documentElement.dataset.theme = theme;

        if (themeButton) {
            themeButton.innerHTML = theme === 'dark'
                ? '<i class="fa-solid fa-sun"></i>'
                : '<i class="fa-solid fa-moon"></i>';

            themeButton.setAttribute(
                'aria-label',
                theme === 'dark' ? 'Switch to light theme' : 'Switch to dark theme'
            );
        }
    }

    applyTheme(initialTheme);

    themeButton?.addEventListener('click', () => {
        const nextTheme =
            document.documentElement.dataset.theme === 'dark'
                ? 'light'
                : 'dark';

        localStorage.setItem('nascode-theme', nextTheme);
        applyTheme(nextTheme);
    });
});

// NASCODE project image preview
document.addEventListener('DOMContentLoaded', () => {
    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('projectImagePreview');
    const placeholder = document.getElementById('imageUploadPlaceholder');

    imageInput?.addEventListener('change', () => {
        const file = imageInput.files?.[0];

        if (!file) return;

        const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

        if (!allowedTypes.includes(file.type)) {
            alert('Please choose a JPG, PNG, or WEBP image.');
            imageInput.value = '';
            return;
        }

        if (file.size > 4 * 1024 * 1024) {
            alert('The image must not exceed 4MB.');
            imageInput.value = '';
            return;
        }

        const reader = new FileReader();

        reader.onload = (event) => {
            imagePreview.src = event.target.result;
            imagePreview.style.display = 'block';

            if (placeholder) {
                placeholder.style.display = 'none';
            }
        };

        reader.readAsDataURL(file);
    });
});

// NASCODE Services icon preview
document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('serviceIconInput');
    const preview = document.getElementById('serviceIconPreview');

    if (!input || !preview) return;

    const updateIcon = () => {
        const value = input.value.trim();
        preview.className = value || 'fa-solid fa-code';
    };

    input.addEventListener('input', updateIcon);
    updateIcon();
});