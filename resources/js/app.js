import './bootstrap';

const $ = window.jQuery || window.$;

if ($) {
    const modalSelector = '#studentAjaxModal';
    const modalContentSelector = '#studentAjaxModalContent';
    const listPanelSelector = '#student-list-panel';

    const isStudentCrudPage = () => $(modalSelector).length > 0 && $(listPanelSelector).length > 0;

    const escapeHtml = (value) => $('<div>').text(value).html();

    const isModalOpen = () => $(modalSelector).hasClass('is-open');

    const replaceStudentForm = (html) => {
        if (isModalOpen()) {
            $(modalContentSelector).html(html);
            return;
        }

        const $wrapper = $('.student-form-wrapper').first();
        if ($wrapper.length > 0) {
            $wrapper.replaceWith(html);
            return;
        }

        $('main').first().html(html);
    };

    const showPanelNotice = (message, type = 'success') => {
        if (!message) {
            return;
        }

        const noticeClass = type === 'error' ? 'flash-error' : 'flash-success';
        const role = type === 'error' ? 'alert' : 'status';
        const $panel = $(listPanelSelector);

        $panel.find('.js-student-panel-notice').remove();
        $panel.prepend(`<div class="${noticeClass} js-student-panel-notice" role="${role}" aria-live="polite">${escapeHtml(message)}</div>`);
    };

    const openModal = (html) => {
        $(modalContentSelector).html(html);
        $(modalSelector).addClass('is-open').attr('aria-hidden', 'false');
        $('body').addClass('ajax-modal-open');
    };

    const closeModal = () => {
        $(modalContentSelector).empty();
        $(modalSelector).removeClass('is-open').attr('aria-hidden', 'true');
        $('body').removeClass('ajax-modal-open');
    };

    const showModalState = (message, className = 'ajax-modal-loading') => {
        openModal(`<div class="${className}">${message}</div>`);
    };

    const loadModal = (url) => {
        showModalState('Loading student details...');

        $.ajax({
            url,
            method: 'GET',
            dataType: 'html',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
            },
        })
            .done((html) => {
                openModal(html);
            })
            .fail(() => {
                showModalState('Unable to load this student view right now.', 'ajax-modal-error');
            });
    };

    const refreshList = (url, options = {}) => {
        const request = {
            url,
            method: options.method || 'GET',
            data: options.data || {},
            dataType: 'html',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
            },
        };

        return $.ajax(request).done((html) => {
            $(listPanelSelector).replaceWith(html);
        });
    };

    const replaceListFromResponse = (response) => {
        if (response && response.html) {
            $(listPanelSelector).replaceWith(response.html);
            showPanelNotice(response.message, 'success');
        }
    };

    $(document).on('click', '.js-student-create, .js-student-view, .js-student-edit', function (event) {
        if (!isStudentCrudPage()) {
            return;
        }

        event.preventDefault();
        loadModal($(this).attr('href'));
    });

    $(document).on('click', '.ajax-modal-close', function (event) {
        if ($(modalSelector).hasClass('is-open')) {
            event.preventDefault();
            closeModal();
        }
    });

    $(document).on('click', '.js-student-pagination a', function (event) {
        if (!isStudentCrudPage()) {
            return;
        }

        event.preventDefault();

        refreshList($(this).attr('href')).fail(() => {
            window.location.href = $(this).attr('href');
        });
    });

    $(document).on('submit', '.ajax-student-form', function (event) {
        event.preventDefault();

        const $form = $(this);
        const $submitButton = $form.find('button[type="submit"]').first();
        const originalLabel = $submitButton.text();
        const submitUrl = $form.data('submit-url') || $form.attr('action') || window.location.href;
        const submitMethod = ($form.data('submit-method') || $form.attr('method') || 'POST').toUpperCase();

        $submitButton.prop('disabled', true).text('Saving...');

        $.ajax({
            url: submitUrl,
            method: submitMethod,
            data: $form.serialize(),
            dataType: 'json',
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
        })
            .done((response) => {
                if (response && response.html && $(listPanelSelector).length > 0) {
                    replaceListFromResponse(response);
                    closeModal();
                    return;
                }

                if (response && response.redirect_url) {
                    window.location.href = response.redirect_url;
                    return;
                }

                if (isModalOpen()) {
                    closeModal();
                }
            })
            .fail((xhr) => {
                if (xhr.status === 422 && xhr.responseJSON?.html) {
                    replaceStudentForm(xhr.responseJSON.html);
                    return;
                }

                if (isModalOpen()) {
                    $(modalContentSelector).html('<div class="ajax-modal-error">Unable to save the student right now.</div>');
                    return;
                }

                showPanelNotice('Unable to save the student right now.', 'error');
            })
            .always(() => {
                $submitButton.prop('disabled', false).text(originalLabel);
            });
    });

    $(document).on('submit', '.js-student-delete-form', function (event) {
        if (!isStudentCrudPage()) {
            return;
        }

        event.preventDefault();

        const shouldDelete = window.confirm('Delete this student record?');
        if (!shouldDelete) {
            return;
        }

        const $form = $(this);
        const $button = $form.find('button[type="submit"]').first();
        const originalLabel = $button.text();

        $button.prop('disabled', true).text('Deleting...');

        $.ajax({
            url: $form.attr('action'),
            method: 'POST',
            data: $form.serialize(),
            dataType: 'json',
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
        }).done((response) => {
            replaceListFromResponse(response);
            closeModal();
        }).fail(() => {
            showPanelNotice('Unable to delete the student right now.', 'error');
        }).always(() => {
            $button.prop('disabled', false).text(originalLabel);
        });
    });

    $(document).on('keydown', function (event) {
        if (event.key === 'Escape' && $(modalSelector).hasClass('is-open')) {
            closeModal();
        }
    });
}
