(function () {
    // Keeps the event-type specific panels in sync with the selected event type.
    const initEventTypePanels = () => {
        const eventTypeSelect = document.querySelector('[data-event-type-select]');
        const panels = Array.from(document.querySelectorAll('[data-event-type-panel]'));
        const mediaGroups = Array.from(document.querySelectorAll('[data-event-media-group]'));
        const isCreateScreen = window.location.pathname === '/admin/events/create';

        if (!eventTypeSelect) {
            return;
        }

        const applyState = () => {
            const selectedType = eventTypeSelect.value;

            panels.forEach((panel) => {
                panel.classList.toggle('d-none', panel.getAttribute('data-event-type-panel') !== selectedType);
            });

            mediaGroups.forEach((group) => {
                group.classList.toggle('d-none', group.getAttribute('data-event-media-group') !== selectedType);
            });
        };

        eventTypeSelect.addEventListener('change', () => {
            if (isCreateScreen) {
                const selectedType = eventTypeSelect.value.trim();
                const nextUrl = selectedType === ''
                    ? '/admin/events/create'
                    : '/admin/events/create?event_type_id=' + encodeURIComponent(selectedType);

                window.location.assign(nextUrl);
                return;
            }

            applyState();
        });

        applyState();
    };

    // Updates the visible numbering for one dynamic item list without renaming the submitted fields.
    const refreshLabels = (container) => {
        Array.from(container.children).forEach((item, index) => {
            const label = item.querySelector('[data-item-label]');

            if (label) {
                label.textContent = label.getAttribute('data-item-label') + ' ' + (index + 1);
            }
        });
    };

    // Clears one dynamic form card so it can be reused as a fresh empty row.
    const clearItem = (item) => {
        item.querySelectorAll('.is-invalid').forEach((field) => field.classList.remove('is-invalid'));
        item.querySelectorAll('.invalid-feedback, .alert-danger').forEach((element) => element.remove());

        item.querySelectorAll('input, textarea, select').forEach((field) => {
            if (field.type === 'hidden' && field.name.endsWith('[ticket_type_id]')) {
                return;
            }

            if (field.type === 'checkbox') {
                field.checked = true;
                return;
            }

            if (field.type === 'file') {
                field.value = '';
                return;
            }

            if (field.tagName === 'SELECT') {
                field.selectedIndex = 0;
                return;
            }

            field.value = '';
        });

        item.querySelectorAll('.bg-light').forEach((preview) => preview.remove());
        item.querySelectorAll('[data-cms-text-ready="1"]').forEach((textarea) => {
            const editor = textarea.closest('.cms-text-editor');

            if (editor) {
                editor.remove();
            }

            textarea.dataset.cmsTextReady = '0';
            textarea.classList.remove('cms-text-editor__source');
        });
    };

    // Inserts one fresh dynamic item from its HTML template.
    const appendTemplateItem = (container, template) => {
        const nextIndex = Number(container.dataset.nextIndex || '0');
        const markup = template.innerHTML.replace(/__INDEX__/g, String(nextIndex));
        const wrapper = document.createElement('div');

        wrapper.innerHTML = markup.trim();
        const item = wrapper.firstElementChild;

        if (!item) {
            return;
        }

        container.appendChild(item);
        container.dataset.nextIndex = String(nextIndex + 1);
        refreshLabels(container);

        if (window.CmsTextEditor) {
            window.CmsTextEditor.init(item);
        }
    };

    // Wires one repeatable card list used by the CMS event editor.
    const initCollection = (listSelector, templateSelector, addSelector, removeSelector) => {
        const container = document.querySelector(listSelector);
        const template = document.querySelector(templateSelector);
        const addButton = document.querySelector(addSelector);

        if (!container || !template || !addButton) {
            return;
        }

        refreshLabels(container);

        addButton.addEventListener('click', () => {
            appendTemplateItem(container, template);
        });

        container.addEventListener('click', (event) => {
            const button = event.target.closest(removeSelector);

            if (!button) {
                return;
            }

            const item = button.closest('[data-session-item], [data-pass-item]');

            if (!item) {
                return;
            }

            if (container.children.length === 1) {
                clearItem(item);

                if (window.CmsTextEditor) {
                    window.CmsTextEditor.init(item);
                }
            } else {
                item.remove();
            }

            refreshLabels(container);
        });
    };

    initEventTypePanels();
    initCollection('[data-session-list]', '[data-session-template]', '[data-add-session]', '[data-remove-session]');
    initCollection('[data-pass-list]', '[data-pass-template]', '[data-add-pass]', '[data-remove-pass]');
})();
