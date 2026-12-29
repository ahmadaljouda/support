document.documentElement.classList.add('js');

const root = document.documentElement;
const body = document.body;
const themeButton = document.querySelector('[data-theme-toggle]');

function applyTheme(theme) {
    root.dataset.theme = theme;
    if (themeButton) {
        const label = theme === 'dark' ? body.dataset.light : body.dataset.dark;
        themeButton.setAttribute('aria-label', label);
        themeButton.title = label;
        themeButton.querySelector('.theme-icon').textContent = theme === 'dark' ? '☀' : '☾';
    }
}

applyTheme(root.dataset.theme);
themeButton?.addEventListener('click', () => {
    const theme = root.dataset.theme === 'dark' ? 'light' : 'dark';
    applyTheme(theme);
    try { localStorage.setItem('softcircle-theme', theme); } catch (error) {}
});

if (matchMedia('(pointer: fine) and (hover: hover)').matches && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const halo = document.createElement('div');
    halo.className = 'cursor-halo';
    halo.setAttribute('aria-hidden', 'true');
    body.append(halo);
    document.addEventListener('pointermove', event => {
        halo.style.left = event.clientX + 'px';
        halo.style.top = event.clientY + 'px';
        halo.classList.add('visible');
        halo.classList.toggle('interactive', !!event.target.closest('a, button, select'));
        root.style.setProperty('--mx', event.clientX + 'px');
        root.style.setProperty('--my', event.clientY + 'px');
    }, { passive: true });
    document.addEventListener('pointerleave', () => halo.classList.remove('visible'));
}

document.querySelectorAll('[data-password]').forEach(button => {
    const input = document.querySelector(button.dataset.password);
    button.addEventListener('click', () => {
        const visible = input.type === 'password';
        input.type = visible ? 'text' : 'password';
        button.textContent = visible ? button.dataset.hide : button.dataset.show;
        button.setAttribute('aria-pressed', String(visible));
    });
});

document.querySelectorAll('[data-copy]').forEach(button => {
    const target = document.querySelector(button.dataset.copy);
    const original = button.textContent;
    button.addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(target.value);
            button.textContent = button.dataset.copied;
        } catch (error) {
            target.focus();
            target.select();
            button.textContent = button.dataset.failed;
        }
        setTimeout(() => button.textContent = original, 1800);
    });
});

document.querySelectorAll('[data-upload]').forEach(zone => {
    const input = zone.querySelector('input[type=file]');
    input.tabIndex = -1;
    const preview = zone.querySelector('.upload-preview');
    const image = zone.querySelector('[data-preview]');
    const filename = zone.querySelector('[data-filename]');
    const message = zone.querySelector('[data-upload-error]');
    let previewUrl;

    function clearImage() {
        input.value = '';
        if (previewUrl) URL.revokeObjectURL(previewUrl);
        previewUrl = undefined;
        image.removeAttribute('src');
        filename.textContent = '';
        preview.hidden = true;
        zone.classList.remove('has-file');
        message.hidden = true;
    }

    function showImage() {
        const file = input.files[0];
        if (previewUrl) URL.revokeObjectURL(previewUrl);
        previewUrl = undefined;
        if (!file) {
            clearImage();
            return;
        }
        const types = ['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/bmp', 'image/x-ms-bmp'];
        if (!types.includes(file.type) || file.size > 2 * 1024 * 1024) {
            clearImage();
            message.textContent = zone.dataset.error;
            message.hidden = false;
            return;
        }
        previewUrl = URL.createObjectURL(file);
        image.src = previewUrl;
        filename.textContent = file.name;
        message.hidden = true;
        preview.hidden = false;
        zone.classList.add('has-file');
    }

    zone.querySelector('[data-pick]').addEventListener('click', () => input.click());
    zone.querySelector('[data-remove]').addEventListener('click', clearImage);
    input.addEventListener('change', showImage);
    zone.addEventListener('dragover', event => {
        event.preventDefault();
        zone.classList.add('dragging');
    });
    zone.addEventListener('dragleave', () => zone.classList.remove('dragging'));
    zone.addEventListener('drop', event => {
        event.preventDefault();
        zone.classList.remove('dragging');
        if (!event.dataTransfer.files.length) return;
        const transfer = new DataTransfer();
        transfer.items.add(event.dataTransfer.files[0]);
        input.files = transfer.files;
        showImage();
    });
});

document.querySelectorAll('form[data-loading]').forEach(form => {
    const button = form.querySelector('button[type=submit]');
    const original = button.innerHTML;
    form.addEventListener('submit', () => {
        if (button.disabled) return;
        button.disabled = true;
        const spinner = document.createElement('span');
        spinner.className = 'spinner';
        spinner.setAttribute('aria-hidden', 'true');
        button.replaceChildren(spinner, document.createTextNode(body.dataset.working));
    });
    window.addEventListener('pageshow', () => {
        button.disabled = false;
        button.innerHTML = original;
    });
});

const sidebarToggle = document.querySelector('[data-sidebar-toggle]');
const smallScreen = matchMedia('(max-width: 780px)');

function updateSidebar() {
    if (!sidebarToggle) return;
    const expanded = smallScreen.matches ? body.classList.contains('sidebar-open') : !body.classList.contains('sidebar-collapsed');
    sidebarToggle.setAttribute('aria-expanded', String(expanded));
}

sidebarToggle?.addEventListener('click', () => {
    if (smallScreen.matches) body.classList.toggle('sidebar-open');
    else body.classList.toggle('sidebar-collapsed');
    updateSidebar();
});

function closeSidebar() {
    body.classList.remove('sidebar-open');
    updateSidebar();
}

document.querySelector('[data-sidebar-close]')?.addEventListener('click', closeSidebar);
document.querySelectorAll('.sidebar-nav a').forEach(link => link.addEventListener('click', closeSidebar));
document.addEventListener('keydown', event => {
    if (event.key === 'Escape') closeSidebar();
});
smallScreen.addEventListener('change', () => {
    body.classList.remove('sidebar-open', 'sidebar-collapsed');
    updateSidebar();
});
updateSidebar();

const search = document.querySelector('#ticket-search');
const filter = document.querySelector('#status-filter');
const rows = [...document.querySelectorAll('[data-ticket-row]')];

function filterTickets() {
    const query = search.value.trim().toLowerCase();
    const status = filter.value;
    let visible = 0;
    rows.forEach(row => {
        const matches = row.textContent.toLowerCase().includes(query) && (!status || row.dataset.status === status);
        row.hidden = !matches;
        if (matches) visible++;
    });
    document.querySelector('#visible-count').textContent = visible;
    document.querySelector('#no-matches').hidden = visible !== 0 || rows.length === 0;
}

search?.addEventListener('input', filterTickets);
filter?.addEventListener('change', filterTickets);

if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
    document.querySelectorAll('[data-count]').forEach(element => {
        const count = Number(element.dataset.count);
        if (!count) return;
        const start = performance.now();
        function animate(now) {
            const progress = Math.min((now - start) / 600, 1);
            element.textContent = Math.round(count * (1 - Math.pow(1 - progress, 3)));
            if (progress < 1) requestAnimationFrame(animate);
        }
        requestAnimationFrame(animate);
    });
}

const dialog = document.querySelector('[data-image-dialog]');
document.querySelector('[data-image-open]')?.addEventListener('click', () => dialog.showModal());
document.querySelector('[data-image-close]')?.addEventListener('click', () => dialog.close());
dialog?.addEventListener('click', event => {
    if (event.target === dialog) dialog.close();
});
