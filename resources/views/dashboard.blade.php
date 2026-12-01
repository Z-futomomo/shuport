@extends('layouts.app')

@section('title', 'ダッシュボード')
@section('page', 'dashboard')

@section('content')
    <div class="mx-auto max-w-[1120px]">
        <h1 class="text-[22px] font-bold text-navy">ダッシュボード</h1>
        {{-- No.3（詳細設計書 第4章）。データは API-14・API-35 で取得し、
             resources/js/screens/dashboard.js が各セクションへ描く（決定13） --}}
        <p id="load-error" class="mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" hidden>読み込みに失敗しました。時間をおいて再度開いてください。</p>
        <div id="line-suspension-banner" class="mt-4 rounded-xl border border-orange-200 bg-orange-50 px-4 py-3 text-sm text-orange-800" hidden>
            <p>今月のLINE通知は上限に達したため停止しています。予定と締切はWeb画面で確認してください</p>
        </div>
        <div class="mt-5 grid grid-cols-2 items-start gap-5">
            <section id="upcoming-events" class="rounded-2xl border border-slate-200 bg-white px-5 py-5">
                <h2 class="text-base font-bold text-slate-800">直近7日間の予定</h2>
            </section>
            <section id="near-deadlines" class="rounded-2xl border border-slate-200 bg-white px-5 py-5">
                <h2 class="text-base font-bold text-slate-800">締切が近いもの</h2>
            </section>
        </div>
        <section id="status-counts" class="mt-5 rounded-2xl border border-slate-200 bg-white px-5 py-5">
            <h2 class="text-base font-bold text-slate-800">選考ステータス別の企業数</h2>
        </section>
        <section id="open-tasks" class="mt-5 rounded-2xl border border-slate-200 bg-white px-5 py-5">
            <h2 class="text-base font-bold text-slate-800">未完了タスク</h2>
        </section>
    </div>
@endsection
