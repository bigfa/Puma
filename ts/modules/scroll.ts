class pumaScroll {
    is_single: boolean = false;

    constructor() {
        this.is_single = !!obvInit.is_single;

        const backToTop = document.querySelector<HTMLElement>('.backToTop');
        if (backToTop) {
            window.addEventListener(
                'scroll',
                () => {
                    const t = window.scrollY || window.pageYOffset;
                    if (t > 200) {
                        backToTop.classList.add('is-active');
                    } else {
                        backToTop.classList.remove('is-active');
                    }
                },
                { passive: true }
            );

            backToTop.addEventListener('click', () => {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        }
    }
}

new pumaScroll();
