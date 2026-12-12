interface PumaInit {
    is_single: boolean;
    post_id: number;
    restfulBase: string;
    nonce: string;
    settingNonce?: string;
    ajaxurl?: string;
    darkmode?: boolean;
    version?: string;
    is_archive?: boolean;
    archive_id?: number;
    hide_home_cover?: boolean;
    comment_submit_success_text?: string;
    comment_error_text?: string;
    copy_success_text?: string;
    copy_failed_text?: string;
    loading_text?: string;
    now_text?: string;
    like_success_message?: string;
    already_liked_message?: string;
    success_message?: string;
    error_message?: string;
    upload_title?: string;
    upload_button?: string;
}

declare const obvInit: PumaInit;
declare const jQuery: any;
declare const wp: any;
