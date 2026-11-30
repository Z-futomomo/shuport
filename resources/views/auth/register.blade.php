@extends('layouts.guest')

@section('title', '新規登録')
@section('page', 'register')

@section('content')
    {{-- No.2 新規登録（詳細設計書 第4章）。処理は resources/js/screens/register.js。
         見た目はログイン画面（No.1）にそろえた（タブはログインへのリンクで、
         「ログイン画面に戻る」を兼ねる）。年齢確認のチェックは設けない（決定12）。 --}}
    <h1 class="mt-6 text-center text-xl font-bold text-slate-800">就活を、前へ。</h1>
    <p class="mt-2 text-center text-sm text-slate-500">アカウントにログイン、または新規登録</p>

    <div class="mt-8 flex rounded-lg bg-slate-100 p-1 text-center text-sm font-semibold">
        <a href="{{ route('login') }}" class="flex-1 rounded-md py-2 text-slate-500 transition hover:text-navy">ログイン</a>
        <span class="flex-1 rounded-md bg-white py-2 text-navy shadow-sm">新規登録</span>
    </div>

    <p id="form-error" class="mt-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" hidden></p>
    {{-- 入力のチェックは画面の処理で行い、欄の直下にエラーを出す（novalidate） --}}
    <form id="register-form" class="mt-6 space-y-5" novalidate>
        <div>
            <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700">メールアドレス</label>
            <input id="email" name="email" type="email" required maxlength="254" autocomplete="username" placeholder="メールアドレス" aria-describedby="email-error"
                class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-base outline-none transition focus:border-brand focus:ring-2 focus:ring-brand-light/40">
            <p id="email-error" class="mt-1.5 text-sm text-red-700" hidden></p>
        </div>
        <div>
            <label for="password" class="mb-1.5 block text-sm font-medium text-slate-700">パスワード</label>
            <input id="password" name="password" type="password" required maxlength="72" autocomplete="new-password" placeholder="パスワード" aria-describedby="password-rule password-error"
                class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-base outline-none transition focus:border-brand focus:ring-2 focus:ring-brand-light/40">
            <p id="password-rule" class="mt-1.5 text-sm text-slate-500">8文字以上で、英大文字・英小文字・数字をすべて含めてください</p>
            <p id="password-error" class="mt-1.5 text-sm text-red-700" hidden></p>
        </div>
        <div>
            <p class="mb-1.5 block text-sm font-medium text-slate-700">利用規約・プライバシーポリシー</p>
            {{-- TODO: 規約の本文は確定後にここへ入れる（（仮）の間は枠だけ）。
                 本文を変えたら resources/js/lib/constants.js の TERMS_VERSION も上げる --}}
            <div class="h-40 space-y-3 overflow-y-auto rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm text-slate-600" tabindex="0">
                <div>
                    <h2 class="font-semibold text-slate-700">利用規約</h2>
                    <div id="terms-body"></div>
                </div>
                <div>
                    <h2 class="font-semibold text-slate-700">プライバシーポリシー</h2>
                    <div id="privacy-body"></div>
                </div>
            </div>
        </div>
        <div>
            <label class="flex items-start gap-2 text-sm text-slate-700">
                <input type="checkbox" name="agree" required aria-describedby="agree-error" class="mt-0.5 h-4 w-4 shrink-0 accent-brand">
                <span>利用規約・プライバシーポリシーと、入力した文章が外部のAIへ送信・処理されることに同意します</span>
            </label>
            <p id="agree-error" class="mt-1.5 text-sm text-red-700" hidden></p>
        </div>
        <div>
            <button id="register-submit" type="submit" class="mx-auto block w-48 rounded-lg bg-navy py-3 font-semibold text-white transition hover:bg-brand disabled:cursor-not-allowed disabled:opacity-60">登録する</button>
            <p class="mt-3 text-center text-sm text-slate-500">登録すると確認メールが届きます。メールのリンクを押すまで、ログインできません</p>
        </div>
    </form>
    <div id="register-complete" class="mt-6 space-y-3 text-center text-sm" hidden>
        <p class="rounded-lg border border-blue-200 bg-brand-bg px-4 py-3 text-navy">確認メールを送信しました。メールのリンクを押すと登録が完了します</p>
        <p class="text-slate-500">メールが届かない場合は、迷惑メールフォルダを確認してください</p>
        <p><a href="{{ route('login') }}" class="text-brand hover:underline">ログイン画面へ</a></p>
    </div>
@endsection
