@extends('layouts.app')

@section('title', 'マイページ')
@section('page', 'mypage')

@section('content')
    <div class="mx-auto max-w-[880px]">
        <h1 class="text-[22px] font-bold text-navy">マイページ</h1>
        {{-- No.4（詳細設計書 第4章）。取得は API-15、保存は API-16。
             入力欄の id と API の項目名の対応は付録A A.4 で確定する。
             処理は resources/js/screens/mypage.js --}}
        <p id="load-error" class="mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" hidden>読み込みに失敗しました。時間をおいて再度開いてください。</p>
        <p class="mt-3 text-sm text-slate-500">個人名・連絡先は入力しないでください</p>
        <p id="form-error" class="mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" hidden></p>
        <form id="profile-form">
            <section class="mt-5 rounded-2xl border border-slate-200 bg-white px-6 py-5">
                <h2 class="text-base font-bold text-slate-800">学歴</h2>
                <div id="educations"></div>
                <button type="button" id="btn-add-education" class="mt-3 rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-bold text-slate-600 disabled:opacity-40">学歴を追加</button>
            </section>
            <section class="mt-5 rounded-2xl border border-slate-200 bg-white px-6 py-5">
                <h2 class="text-base font-bold text-slate-800">自己PR・ガクチカ・長所・短所</h2>
                <div class="mt-4">
                    <label for="self-pr" class="block text-xs font-bold text-slate-600">自己PR</label>
                    <textarea id="self-pr" rows="6" class="mt-2 block w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm leading-relaxed outline-none focus:border-brand"></textarea>
                </div>
                <div class="mt-4">
                    <label for="gakuchika" class="block text-xs font-bold text-slate-600">学生時代に力を入れたこと（ガクチカ）</label>
                    <textarea id="gakuchika" rows="6" class="mt-2 block w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm leading-relaxed outline-none focus:border-brand"></textarea>
                </div>
                <div class="mt-4">
                    <label for="strengths" class="block text-xs font-bold text-slate-600">長所</label>
                    <textarea id="strengths" rows="4" class="mt-2 block w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm leading-relaxed outline-none focus:border-brand"></textarea>
                </div>
                <div class="mt-4">
                    <label for="weaknesses" class="block text-xs font-bold text-slate-600">短所</label>
                    <textarea id="weaknesses" rows="4" class="mt-2 block w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm leading-relaxed outline-none focus:border-brand"></textarea>
                </div>
            </section>
            <section class="mt-5 rounded-2xl border border-slate-200 bg-white px-6 py-5">
                <h2 class="text-base font-bold text-slate-800">資格</h2>
                <div class="mt-3 flex gap-5 text-sm text-slate-700">
                    <label class="flex items-center gap-2">
                        <input type="radio" name="has-qualifications" id="has-qual-yes" value="yes" class="h-4 w-4 accent-[#1e3a8a]">
                        資格あり
                    </label>
                    <label class="flex items-center gap-2">
                        <input type="radio" name="has-qualifications" id="has-qual-no" value="no" class="h-4 w-4 accent-[#1e3a8a]">
                        資格なし
                    </label>
                </div>
                <div id="qualifications"></div>
                <button type="button" id="btn-add-qualification" class="mt-3 rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-bold text-slate-600 disabled:opacity-40">資格を追加</button>
            </section>
            <section class="mt-5 rounded-2xl border border-slate-200 bg-white px-6 py-5">
                <h2 class="text-base font-bold text-slate-800">任意項目</h2>
                <div class="mt-4">
                    <label for="academic-other" class="block text-xs font-bold text-slate-600">学業以外で力を入れたこと</label>
                    <textarea id="academic-other" rows="4" class="mt-2 block w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm leading-relaxed outline-none focus:border-brand"></textarea>
                </div>
                <div class="mt-4">
                    <label for="club" class="block text-xs font-bold text-slate-600">クラブ・サークル</label>
                    <textarea id="club" rows="4" class="mt-2 block w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm leading-relaxed outline-none focus:border-brand"></textarea>
                </div>
                <div class="mt-4">
                    <label for="hobby" class="block text-xs font-bold text-slate-600">趣味・特技</label>
                    <textarea id="hobby" rows="4" class="mt-2 block w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm leading-relaxed outline-none focus:border-brand"></textarea>
                </div>
            </section>
            <section class="mt-5 rounded-2xl border border-slate-200 bg-white px-6 py-5">
                <h2 class="text-base font-bold text-slate-800">リンク</h2>
                <p class="mt-2 text-sm text-slate-500">本名が含まれるURLは登録しないでください</p>
                <div id="links"></div>
                <button type="button" id="btn-add-link" class="mt-3 rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-bold text-slate-600 disabled:opacity-40">リンクを追加</button>
            </section>
            <section class="mt-5 rounded-2xl border border-slate-200 bg-white px-6 py-5">
                <h2 class="text-base font-bold text-slate-800">自由記入</h2>
                <div id="free-entries"></div>
                <button type="button" id="btn-add-free" class="mt-3 rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-bold text-slate-600 disabled:opacity-40">自由記入を追加</button>
            </section>
            <div class="mt-6">
                <button type="submit" class="rounded-xl bg-navy px-6 py-3 text-sm font-bold text-white shadow-sm disabled:opacity-60">保存する</button>
                <p id="save-complete" class="mt-4 rounded-xl border border-blue-200 bg-brand-bg px-4 py-3 text-sm text-navy" hidden>保存しました。</p>
            </div>
        </form>
    </div>
@endsection
