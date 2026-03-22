(() => {
    const TOOLBAR_BUTTONS = [
        { action: 'bold', label: 'Bold' },
        { action: 'italic', label: 'Italic' },
        { action: 'underline', label: 'Underline' },
        { action: 'insertUnorderedList', label: 'Bullet List' },
        { action: 'insertOrderedList', label: 'Numbered List' },
        { action: 'createLink', label: 'Link' },
        { action: 'removeFormat', label: 'Clear Formatting' },
    ];

    const buildToolbar = (editable, textarea) => {
        const toolbar = document.createElement('div');
        toolbar.className = 'cms-text-editor__toolbar';

        TOOLBAR_BUTTONS.forEach((buttonConfig) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'btn btn-sm btn-outline-secondary';
            button.textContent = buttonConfig.label;
            button.dataset.textAction = buttonConfig.action;

            button.addEventListener('click', () => {
                editable.focus();

                if (buttonConfig.action === 'createLink') {
                    const href = window.prompt('Enter the link URL');
                    if (href && href.trim() !== '') {
                        document.execCommand('createLink', false, href.trim());
                    }
                } else {
                    document.execCommand(buttonConfig.action, false, null);
                }

                textarea.value = editable.innerHTML.trim();
                editable.dispatchEvent(new Event('input', { bubbles: true }));
            });

            toolbar.appendChild(button);
        });

        return toolbar;
    };

    const enhanceTextarea = (textarea) => {
        if (!(textarea instanceof HTMLTextAreaElement) || textarea.dataset.cmsTextReady === '1') {
            return;
        }

        textarea.dataset.cmsTextReady = '1';
        textarea.classList.add('cms-text-editor__source');

        const wrapper = document.createElement('div');
        wrapper.className = 'cms-text-editor';

        const editable = document.createElement('div');
        editable.className = 'cms-text-editor__surface form-control';
        editable.contentEditable = 'true';
        editable.innerHTML = textarea.value.trim();

        editable.addEventListener('input', () => {
            textarea.value = editable.innerHTML.trim();
        });

        textarea.insertAdjacentElement('beforebegin', wrapper);
        wrapper.appendChild(buildToolbar(editable, textarea));
        wrapper.appendChild(editable);
        wrapper.appendChild(textarea);
    };

    const init = (root = document) => {
        root.querySelectorAll('textarea[data-cms-text]').forEach((textarea) => {
            enhanceTextarea(textarea);
        });
    };

    window.CmsTextEditor = {
        init,
        enhanceTextarea,
    };

    document.addEventListener('DOMContentLoaded', () => init(document));
})();

