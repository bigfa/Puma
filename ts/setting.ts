document.querySelectorAll('.leftpanel li').forEach((element, index) => {
    element.addEventListener('click', () => {
        document.querySelectorAll('.leftpanel li').forEach((item) => {
            item.classList.remove('active');
        });
        element.classList.add('active');
        const tabs = document.querySelectorAll('.div-tab');
        tabs.forEach((tab) => {
            tab.classList.add('hidden');
        });
        if (tabs[index]) {
            tabs[index].classList.remove('hidden');
        }
    });
});

document.querySelector('#upload-categoryCover')?.addEventListener('click', (event) => {
    event.preventDefault();
    const image = wp
        .media({
            title: obvInit.upload_title,
            multiple: false,
            button: {
                text: obvInit.upload_button,
            },
        })
        .open()
        .on('select', function () {
            const uploadedImage = image.state().get('selection').first();
            const imageUrl = uploadedImage.toJSON().url;
            const input = document.querySelector<HTMLInputElement>('#_category_cover');
            if (input) {
                input.value = imageUrl;
                input.setAttribute('value', imageUrl);
            }
        });
});

function showSettingNotice(message: string, isError: boolean = false): void {
    const existing = document.getElementById('puma-settings_updated');
    if (existing && existing.parentNode) {
        existing.parentNode.removeChild(existing);
    }

    const wrapper = document.createElement('div');
    wrapper.id = 'puma-settings_updated';
    wrapper.className = isError
        ? 'notice notice-error settings-error is-dismissible'
        : 'notice notice-success settings-error is-dismissible';

    const p = document.createElement('p');
    const strong = document.createElement('strong');
    strong.textContent = message;
    p.appendChild(strong);
    wrapper.appendChild(p);

    const dismissBtn = document.createElement('button');
    dismissBtn.type = 'button';
    dismissBtn.className = 'notice-dismiss';
    wrapper.appendChild(dismissBtn);

    const pureWrap = document.querySelector('.pure-wrap');
    if (pureWrap && pureWrap.parentNode) {
        pureWrap.parentNode.insertBefore(wrapper, pureWrap);
    }
    window.scrollTo(0, 0);
}

document.querySelector('#pure-save')?.addEventListener('click', (event) => {
    event.preventDefault();
    const form = document.querySelector<HTMLFormElement>('#pure-form');
    if (!form) {
        return;
    }

    const formData = new FormData(form);
    const params = new URLSearchParams();
    formData.forEach((value, key) => {
        params.append(key, String(value));
    });
    params.append('action', 'puma_setting');
    params.append('nonce', obvInit.settingNonce || '');

    jQuery.ajax({
        url: obvInit.ajaxurl,
        data: params.toString(),
        type: 'POST',
        success: function (response: any) {
            if (response && response.code === 200) {
                showSettingNotice(obvInit.success_message || 'Setting saved success!', false);
            } else {
                const msg =
                    (response && response.message) ||
                    obvInit.error_message ||
                    'Failed to save settings.';
                showSettingNotice(String(msg), true);
            }
        },
        error: function (xhr: any) {
            const msg =
                (xhr && xhr.responseJSON && xhr.responseJSON.message) ||
                obvInit.error_message ||
                'Failed to save settings.';
            showSettingNotice(String(msg), true);
        },
    });
});

(function ($: any) {
    $(document).on('click', '#puma-settings_updated .notice-dismiss', function () {
        $('#puma-settings_updated').remove();
    });
    const $switch = $('.pure-setting-switch');
    $switch.on('click', function (this: HTMLElement) {
        const $this = $(this);
        const $input = $('#' + $this.attr('data-id'));

        if (!$this.hasClass('active')) {
            $this.addClass('active');
            $input.val(1);
        } else {
            $this.removeClass('active');
            $input.val(0);
        }

        $input.trigger('change');
    });
})(jQuery);
