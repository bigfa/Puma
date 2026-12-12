class pumaBase {
    is_single: boolean = false;
    post_id: number = 0;
    is_archive: boolean = false;
    darkmode: boolean = false;
    VERSION: string = '';

    constructor() {
        this.is_single = !!obvInit.is_single;
        this.post_id = Number(obvInit.post_id) || 0;
        this.is_archive = !!obvInit.is_archive;
        this.darkmode = !!obvInit.darkmode;
        this.VERSION = obvInit.version || '';
    }

    getCookie(name: string): string {
        if (!document.cookie) {
            return '';
        }
        const prefix = encodeURIComponent(name) + '=';
        const cookies = document.cookie.split(';');
        for (let i = 0; i < cookies.length; i++) {
            const item = cookies[i].trim();
            if (item.indexOf(prefix) === 0) {
                return decodeURIComponent(item.substring(prefix.length));
            }
        }
        return '';
    }

    setCookie(name: string, value: string, days: number): void {
        const date = new Date();
        date.setTime(date.getTime() + days * 24 * 60 * 60 * 1000);
        const expires = 'expires=' + date.toUTCString();
        document.cookie =
            encodeURIComponent(name) +
            '=' +
            encodeURIComponent(value) +
            ';' +
            expires +
            ';path=/;SameSite=Lax';
    }

    showNotice(message: string, type: string = 'success'): void {
        const wrapper = document.createElement('div');
        wrapper.className = 'notice--wrapper';
        if (type) {
            wrapper.classList.add('is-' + type);
        }
        wrapper.setAttribute('role', 'status');
        wrapper.textContent = String(message || '');

        document.body.appendChild(wrapper);
        wrapper.classList.add('is-active');

        window.setTimeout(() => {
            if (wrapper.parentNode) {
                wrapper.parentNode.removeChild(wrapper);
            }
        }, 3000);
    }
}
