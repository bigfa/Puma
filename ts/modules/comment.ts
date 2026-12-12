interface PumaCommentData {
    author_avatar_urls: string;
    comment_author: string;
    comment_author_url: string;
    comment_content: string;
    comment_date: string;
    comment_date_gmt: string;
    comment_ID: number;
}

class pumaComment extends pumaBase {
    loading: boolean = false;

    constructor() {
        super();
        this.init();
    }

    private buildCommentElement(comment: PumaCommentData): HTMLLIElement {
        const li = document.createElement('li');
        li.className = 'comment pComment--item';
        li.id = `comment-${comment.comment_ID}`;

        const body = document.createElement('div');
        body.className = 'pComment--body comment-body__fresh';

        const header = document.createElement('div');
        header.className = 'pComment--header';

        const avatar = document.createElement('img');
        avatar.alt = '';
        avatar.src = comment.author_avatar_urls || '';
        avatar.className = 'avatar';
        avatar.height = 42;
        avatar.width = 42;
        header.appendChild(avatar);

        const author = document.createElement('div');
        author.className = 'pComment--author';
        author.textContent = comment.comment_author || '';
        header.appendChild(author);

        const content = document.createElement('div');
        content.className = 'pComment--content';
        content.innerHTML = comment.comment_content || '';

        const footer = document.createElement('footer');
        footer.className = 'pComment--footer';

        const time = document.createElement('time');
        time.className = 'pComment--time';
        time.textContent = obvInit.now_text || 'Just now';
        footer.appendChild(time);

        body.appendChild(header);
        body.appendChild(content);
        body.appendChild(footer);
        li.appendChild(body);

        return li;
    }

    private init(): void {
        const form = document.querySelector<HTMLFormElement>('.comment-form');
        if (!form) {
            return;
        }

        form.addEventListener('submit', (e: Event) => {
            e.preventDefault();
            if (this.loading) {
                return;
            }

            const formData = new FormData(form);
            const formDataObj: { [index: string]: FormDataEntryValue } = {};
            formData.forEach((value, key) => {
                formDataObj[key] = value;
            });

            this.loading = true;
            fetch(obvInit.restfulBase + 'puma/v1/comment', {
                method: 'POST',
                body: JSON.stringify(formDataObj),
                headers: {
                    'X-WP-Nonce': obvInit.nonce,
                    'Content-Type': 'application/json',
                },
            })
                .then((response) => response.json().then((data) => ({ ok: response.ok, data })))
                .then(({ ok, data }) => {
                    this.loading = false;
                    if (!ok || !data || data.code !== 200) {
                        const errMsg =
                            (data && data.message) ||
                            obvInit.comment_error_text ||
                            'Failed to submit comment. Please try again.';
                        this.showNotice(String(errMsg), 'error');
                        return;
                    }

                    const cancelLink = document.getElementById('cancel-comment-reply-link');
                    const respond = document.getElementById('respond');
                    const tempDiv = document.getElementById('wp-temp-form-div');
                    const parentInput = document.getElementById(
                        'comment_parent'
                    ) as HTMLInputElement | null;
                    const commentField = document.getElementById(
                        'comment'
                    ) as HTMLTextAreaElement | null;

                    const parentId = parentInput ? parentInput.value : '0';
                    const comment: PumaCommentData = data.data;
                    const newCommentEl = this.buildCommentElement(comment);

                    if (cancelLink) {
                        cancelLink.style.display = 'none';
                        cancelLink.onclick = null;
                    }
                    if (parentInput) {
                        parentInput.value = '0';
                    }
                    if (tempDiv && respond && tempDiv.parentNode) {
                        tempDiv.parentNode.insertBefore(respond, tempDiv);
                        tempDiv.parentNode.removeChild(tempDiv);
                    }

                    const prevFresh = document.querySelector('.comment-body__fresh');
                    if (prevFresh) {
                        prevFresh.classList.remove('comment-body__fresh');
                    }

                    if (commentField) {
                        commentField.value = '';
                    }

                    if (parentId && parentId !== '0') {
                        const parentLi = document.getElementById('comment-' + parentId);
                        if (parentLi) {
                            let childrenList: Element | null = null;
                            for (let idx = 0; idx < parentLi.children.length; idx++) {
                                const child = parentLi.children[idx];
                                if (
                                    child.tagName === 'OL' &&
                                    child.classList.contains('children')
                                ) {
                                    childrenList = child;
                                    break;
                                }
                            }
                            if (!childrenList) {
                                childrenList = document.createElement('ol');
                                childrenList.className = 'children';
                                parentLi.appendChild(childrenList);
                            }
                            childrenList.appendChild(newCommentEl);
                        }
                    } else {
                        const emptyItem = document.querySelector('.pComment--empty');
                        if (emptyItem && emptyItem.parentNode) {
                            emptyItem.parentNode.removeChild(emptyItem);
                        }
                        const list = document.querySelector('.pComment--list');
                        if (list) {
                            list.appendChild(newCommentEl);
                        }
                    }

                    newCommentEl.scrollIntoView({ behavior: 'smooth' });
                    this.showNotice(
                        obvInit.comment_submit_success_text || 'Comment submitted successfully!'
                    );
                })
                .catch(() => {
                    this.loading = false;
                    this.showNotice(
                        obvInit.comment_error_text ||
                            'Failed to submit comment. Please try again.',
                        'error'
                    );
                });
        });
    }
}

new pumaComment();
