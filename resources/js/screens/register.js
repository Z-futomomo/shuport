import { supabase } from '../lib/supabase.js';
import { TERMS_VERSION } from '../lib/constants.js';

// No.2 新規登録（詳細設計書 v6 第4章、画面詳細設計書 v0.3 4章）。
// 登録は Supabase Auth を直接呼ぶ（signUp）。利用者の行は DB のトリガーが作る。
// 年齢確認のチェックは設けない（決定12）。
// 文言は基本設計書 v16 4.5 を優先し、4.5 に無いものは画面詳細設計書 v0.3 による。

// パスワード規則：8文字以上で、英大文字・英小文字・数字をすべて含む（要件定義書 v18 受入⑭）
function meetsPasswordRule(password) {
    return [...password].length >= 8 && /[A-Z]/.test(password) && /[a-z]/.test(password) && /[0-9]/.test(password);
}

export default function init() {
    const form = document.getElementById('register-form');
    const errorBox = document.getElementById('form-error');
    const submitButton = document.getElementById('register-submit');

    const showError = (text) => {
        errorBox.textContent = text;
        errorBox.hidden = false;
    };
    const setFieldError = (name, text) => {
        const input = form[name];
        const box = document.getElementById(`${name}-error`);
        box.textContent = text ?? '';
        box.hidden = !text;
        input.setAttribute('aria-invalid', text ? 'true' : 'false');
    };
    // 登録済みのメールアドレスでも同じ表示にする（アカウントの有無を示さない）
    const showComplete = () => {
        errorBox.hidden = true;
        form.hidden = true;
        document.getElementById('register-complete').hidden = false;
    };

    form?.addEventListener('submit', async (e) => {
        e.preventDefault();
        errorBox.hidden = true;

        // 押したときに、メール形式・パスワード規則・同意を確かめる。入力内容は残す
        form.email.value = form.email.value.trim();
        const email = form.email.value;
        const password = form.password.value;
        let emailError = null;
        if (email === '') {
            emailError = 'メールアドレスを入力してください';
        } else if (form.email.validity.typeMismatch) {
            emailError = 'メールアドレスの形式を確認してください';
        }
        let passwordError = null;
        if (password === '') {
            passwordError = 'パスワードを入力してください';
        } else if (!meetsPasswordRule(password)) {
            passwordError = 'パスワードは8文字以上で、英大文字・英小文字・数字をすべて含めてください';
        }
        const agreeError = form.agree.checked ? null : '利用規約・プライバシーポリシーへの同意が必要です';
        setFieldError('email', emailError);
        setFieldError('password', passwordError);
        setFieldError('agree', agreeError);
        if (emailError || passwordError || agreeError) return;

        submitButton.disabled = true;
        const { error } = await supabase.auth.signUp({
            email,
            password,
            options: {
                // 確認メールの URL を押した後は、自前のログイン画面へ戻す（決定22）。
                emailRedirectTo: `${location.origin}/login`,
                // 同意した規約の版。トリガーが users.terms_version に写し、同意日時はトリガーが入れる。
                // 版が無いと登録そのものが失敗する（DB定義書 v7 users）
                data: { terms_version: TERMS_VERSION },
            },
        });
        submitButton.disabled = false;
        if (error) {
            if (error.code === 'user_already_exists' || error.code === 'email_exists') {
                showComplete();
            } else if (error.code === 'over_email_send_rate_limit') {
                showError('現在メールを送信できません。時間をおいて再度お試しください');
            } else if (error.status === 429) {
                showError('時間をおいて再度お試しください');
            } else if (error.code === 'weak_password') {
                setFieldError('password', 'パスワードは8文字以上で、英大文字・英小文字・数字をすべて含めてください');
            } else {
                showError('登録できませんでした。入力内容を確認してください');
            }
            return;
        }
        showComplete();
    });
}
