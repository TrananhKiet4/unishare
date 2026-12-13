const menu = document.querySelector('[data-menu]');
if (menu) {
    const content = document.getElementById(menu.getAttribute('aria-controls'));
    menu.addEventListener('click', () => {
        const open = content.classList.toggle('open');
        menu.setAttribute('aria-expanded', String(open));
        menu.setAttribute('aria-label', open ? 'Đóng menu' : 'Mở menu');
    });
}

document.querySelectorAll('[data-submit]').forEach((control) => {
    control.addEventListener('change', () => control.form.requestSubmit());
});

document.querySelectorAll('[data-password-toggle]').forEach((button) => {
    const input = document.getElementById(button.getAttribute('aria-controls'));
    const showIcon = button.querySelector('[data-password-show]');
    const hideIcon = button.querySelector('[data-password-hide]');
    const showLabel = button.getAttribute('aria-label');

    button.hidden = false;
    button.addEventListener('click', () => {
        const showing = input.type === 'password';
        input.type = showing ? 'text' : 'password';
        showIcon.hidden = showing;
        hideIcon.hidden = !showing;
        button.setAttribute('aria-label', showing ? showLabel.replace('Hiện', 'Ẩn') : showLabel);
    });
});

const filters = document.querySelector('.filter-panel');
if (filters && matchMedia('(max-width: 620px)').matches) {
    filters.open = false;
}

const gallery = document.getElementById('gallery-main');
if (gallery) {
    const thumbnails = document.querySelectorAll('[data-gallery]');
    thumbnails.forEach((thumbnail) => {
        thumbnail.addEventListener('click', (event) => {
            if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
            event.preventDefault();
            gallery.src = thumbnail.href;
            thumbnails.forEach((item) => item.removeAttribute('aria-current'));
            thumbnail.setAttribute('aria-current', 'true');
        });
    });
}

const post = document.querySelector('[data-post]');
if (post) {
    const type = post.querySelector('[data-type]');
    const typeFields = post.querySelectorAll('[data-for]');
    const updateFields = () => {
        typeFields.forEach((field) => {
            const visible = field.dataset.for.split(' ').includes(type.value);
            const input = field.querySelector('input,select');
            field.hidden = !visible;
            input.disabled = !visible;
            input.required = visible;
        });
        post.querySelector('[data-price-label]').textContent = type.value === 'rent' ? 'Giá thuê' : 'Giá bán';
    };
    type.addEventListener('change', updateFields);
    updateFields();

    const input = post.querySelector('[data-images]');
    const previews = post.querySelector('[data-previews]');
    const state = document.getElementById('upload-state');
    let urls = [];
    input.addEventListener('change', () => {
        urls.forEach((url) => URL.revokeObjectURL(url));
        urls = [];
        previews.replaceChildren();
        const files = Array.from(input.files);
        const tooMany = files.length > 5;
        const tooLarge = files.some((file) => file.size > 4 * 1024 * 1024);
        const error = tooMany ? 'Chỉ được tải tối đa 5 ảnh.' : tooLarge ? 'Mỗi ảnh phải nhỏ hơn hoặc bằng 4 MB.' : '';
        input.setCustomValidity(error);
        state.textContent = error || (files.length ? `Đã chọn ${files.length} ảnh` : '');
        if (error) return;

        files.forEach((file, index) => {
            const preview = new Image();
            preview.alt = `Ảnh đã chọn ${index + 1}`;
            preview.src = URL.createObjectURL(file);
            urls.push(preview.src);
            previews.append(preview);
        });
    });
}

const chat = document.querySelector('[data-chat-log]');
if (chat) chat.scrollTop = chat.scrollHeight;
