class pumaAction extends pumaBase {
    like_btn: HTMLElement | null;
    selector: string = '.like-btn';
    private liking: boolean = false;

    constructor() {
        super();
        this.like_btn = document.querySelector<HTMLElement>(this.selector);
        if (this.like_btn) {
            this.like_btn.addEventListener('click', () => {
                this.handleLike();
            });
            if (this.getCookie('like_' + this.post_id)) {
                this.like_btn.classList.add('is-active');
            }
        }

        if (this.darkmode) {
            this.initThemeSwitcher();
        }

        const shareBtn = document.querySelector<HTMLElement>('.pArticle--share');
        if (shareBtn) {
            const triggerCopy = () => this.copyCurrentLink();
            shareBtn.addEventListener('click', triggerCopy);
            shareBtn.addEventListener('keydown', (e: KeyboardEvent) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    triggerCopy();
                }
            });
        }

        if (this.is_single && this.post_id > 0) {
            this.trackPostView();
        }

        if (this.is_archive) {
            this.trackArchiveView();
        }
    }

    private getStoredTheme(): string {
        try {
            return localStorage.getItem('theme') || 'auto';
        } catch (e) {
            return 'auto';
        }
    }

    private setStoredTheme(value: string): void {
        try {
            localStorage.setItem('theme', value);
        } catch (e) {
            // Ignore storage errors in restricted environments.
        }
    }

    private initThemeSwitcher(): void {
        const theme = this.getStoredTheme();
        const html = `<div class="fixed--theme">
        <button type="button" class="${theme === 'dark' ? 'is-active' : ''}" data-action-value="dark" aria-label="Dark mode">
            <svg fill="none" height="24" shape-rendering="geometricPrecision" stroke="currentColor" stroke-linecap="round"
                stroke-linejoin="round" stroke-width="1.5" viewBox="0 0 24 24" width="24" aria-hidden="true"
                style="color: currentcolor; width: 16px; height: 16px;">
                <path d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"></path>
            </svg>
        </button>
        <button type="button" class="${theme === 'light' ? 'is-active' : ''}" data-action-value="light" aria-label="Light mode">
            <svg fill="none" height="24" shape-rendering="geometricPrecision" stroke="currentColor" stroke-linecap="round"
                stroke-linejoin="round" stroke-width="1.5" viewBox="0 0 24 24" width="24" aria-hidden="true"
                style="color: currentcolor; width: 16px; height: 16px;">
                <circle cx="12" cy="12" r="5"></circle>
                <path d="M12 1v2"></path>
                <path d="M12 21v2"></path>
                <path d="M4.22 4.22l1.42 1.42"></path>
                <path d="M18.36 18.36l1.42 1.42"></path>
                <path d="M1 12h2"></path>
                <path d="M21 12h2"></path>
                <path d="M4.22 19.78l1.42-1.42"></path>
                <path d="M18.36 5.64l1.42-1.42"></path>
            </svg>
        </button>
        <button type="button" class="${theme === 'auto' ? 'is-active' : ''}" data-action-value="auto" aria-label="System theme">
            <svg fill="none" height="24" shape-rendering="geometricPrecision" stroke="currentColor" stroke-linecap="round"
                stroke-linejoin="round" stroke-width="1.5" viewBox="0 0 24 24" width="24" aria-hidden="true"
                style="color: currentcolor; width: 16px; height: 16px;">
                <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                <path d="M8 21h8"></path>
                <path d="M12 17v4"></path>
            </svg>
        </button>
    </div>`;

        document.body.insertAdjacentHTML('beforeend', html);

        const buttons = document.querySelectorAll<HTMLButtonElement>('.fixed--theme button');
        buttons.forEach((item) => {
            item.addEventListener('click', () => {
                if (item.classList.contains('is-active')) {
                    return;
                }
                buttons.forEach((btn) => btn.classList.remove('is-active'));
                const value = item.dataset.actionValue;
                if (value === 'dark') {
                    this.setStoredTheme('dark');
                    document.body.classList.remove('auto');
                    document.body.classList.add('dark');
                } else if (value === 'light') {
                    this.setStoredTheme('light');
                    document.body.classList.remove('auto', 'dark');
                } else if (value === 'auto') {
                    this.setStoredTheme('auto');
                    document.body.classList.remove('dark');
                    document.body.classList.add('auto');
                }
                item.classList.add('is-active');
            });
        });
    }

    private copyCurrentLink(): void {
        const text = document.location.href;
        const successMsg = obvInit.copy_success_text || 'Copy success.';
        const failMsg = obvInit.copy_failed_text || 'Failed to copy link.';

        if (navigator.clipboard && typeof navigator.clipboard.writeText === 'function') {
            navigator.clipboard
                .writeText(text)
                .then(() => {
                    this.showNotice(successMsg);
                })
                .catch(() => {
                    this.fallbackCopy(text, successMsg, failMsg);
                });
            return;
        }

        this.fallbackCopy(text, successMsg, failMsg);
    }

    private fallbackCopy(text: string, successMsg: string, failMsg: string): void {
        const textarea = document.createElement('textarea');
        textarea.value = text;
        textarea.setAttribute('readonly', 'readonly');
        textarea.style.position = 'fixed';
        textarea.style.opacity = '0';
        document.body.appendChild(textarea);
        textarea.select();
        let copied = false;
        try {
            copied = document.execCommand('copy');
        } catch (e) {
            copied = false;
        }
        document.body.removeChild(textarea);
        this.showNotice(copied ? successMsg : failMsg, copied ? 'success' : 'error');
    }

    trackPostView(): void {
        const url = obvInit.restfulBase + 'puma/v1/view';
        fetch(url, {
            method: 'POST',
            body: JSON.stringify({ id: this.post_id }),
            headers: {
                'X-WP-Nonce': obvInit.nonce,
                'Content-Type': 'application/json',
            },
        }).catch(() => {});
    }

    trackArchiveView(): void {
        const archiveId = Number(obvInit.archive_id) || 0;
        if (archiveId > 0 && document.querySelector('.pTerm--header')) {
            fetch(`${obvInit.restfulBase}puma/v1/archive/${archiveId}`, {
                method: 'POST',
                headers: {
                    'X-WP-Nonce': obvInit.nonce,
                    'Content-Type': 'application/json',
                },
            }).catch(() => {});
        }
    }

    handleLike(): void {
        if (this.getCookie('like_' + this.post_id)) {
            this.showNotice(
                obvInit.already_liked_message || 'You have already liked this post!'
            );
            return;
        }
        if (this.liking) {
            return;
        }
        this.liking = true;

        const url = obvInit.restfulBase + 'puma/v1/like';
        fetch(url, {
            method: 'POST',
            body: JSON.stringify({
                id: this.post_id,
            }),
            headers: {
                'X-WP-Nonce': obvInit.nonce,
                'Content-Type': 'application/json',
            },
        })
            .then((response) => response.json().then((data) => ({ ok: response.ok, data })))
            .then(({ ok, data }) => {
                this.liking = false;
                if (!ok || !data || data.code !== 200) {
                    return;
                }
                if (this.like_btn) {
                    this.like_btn.classList.add('is-active');
                }
                this.setCookie('like_' + this.post_id, '1', 1);
                this.showNotice(obvInit.like_success_message || 'You liked this post!');
            })
            .catch(() => {
                this.liking = false;
            });
    }

    refresh(): void {}
}

new pumaAction();
