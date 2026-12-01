@extends('layouts.app')

@section('title', '企業を追加')
@section('page', 'company-create')

@section('content')
    <div class="mx-auto max-w-[880px]">
        <h1 class="text-[22px] font-bold text-navy">企業を追加</h1>
        {{-- No.6（画面詳細設計書「企業追加・ES作成・帳票」v0.2 第3章）。
             業界の候補は API-17、登録は API-07。登録すると企業研究が始まる。
             処理は resources/js/screens/company-create.js --}}
        <p id="privacy-notice" class="mt-4 rounded-xl border border-orange-200 bg-orange-50 px-4 py-3 text-sm font-bold text-orange-800">個人名・連絡先は入力しないでください</p>
        <form id="company-form" class="mt-5 rounded-2xl border border-slate-200 bg-white px-6 py-6">
            <div>
                <label for="company-name" class="mb-2 block text-xs font-bold text-slate-600">企業名</label>
                <input id="company-name" name="company_name" type="text" required class="h-11 w-full rounded-xl border border-slate-300 px-3 text-sm outline-none focus:border-brand">
                <p id="company-name-error" class="mt-1.5 text-sm text-red-600" hidden></p>
            </div>
            <div class="mt-5">
                <label for="industry" class="mb-2 block text-xs font-bold text-slate-600">業界</label>
                <select id="industry" name="industry" required class="h-11 w-full rounded-xl border border-slate-300 px-3 text-sm outline-none focus:border-brand"></select>
                <span id="industry-loading" class="mt-1.5 block text-xs text-slate-500" hidden>業界の候補を確認しています</span>
                <p id="industry-error" class="mt-1.5 text-sm text-red-600" hidden></p>
            </div>
            <div class="mt-5">
                <label for="job-info-text" class="mb-2 block text-xs font-bold text-slate-600">募集要項・企業情報の貼り付け（任意）</label>
                <textarea id="job-info-text" name="job_info_text" rows="8" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm outline-none focus:border-brand"></textarea>
                <p class="mt-1.5 text-right text-xs text-slate-500"><span id="job-info-count">0</span> / 5,000字</p>
                <p id="job-info-error" class="mt-1.5 text-sm text-red-600" hidden></p>
            </div>
            <p id="form-message" class="mt-5 rounded-xl border border-blue-200 bg-brand-bg px-4 py-3 text-sm text-navy" hidden></p>
            <div class="mt-6 flex items-center gap-3">
                <button type="submit" name="action" value="register" class="rounded-xl bg-brand px-5 py-3 text-sm font-bold text-white shadow-sm disabled:opacity-60">登録</button>
                <button type="submit" name="action" value="register-and-es" class="rounded-xl bg-navy px-5 py-3 text-sm font-bold text-white shadow-sm disabled:opacity-60">登録してESを作成</button>
                <a href="{{ route('companies.index') }}" class="px-2 text-sm text-slate-500 hover:text-navy">キャンセル</a>
            </div>
        </form>
    </div>
@endsection
