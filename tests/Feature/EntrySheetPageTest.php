<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * ES作成・編集画面（No.7）の表示の確認。
 * 企業の候補・設問の表示と API の呼び出しは画面の処理（JS）で行うため、
 * ここでは Blade が出力する項目だけを確かめる。
 */
class EntrySheetPageTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_page_has_the_company_and_title_fields(): void
    {
        $response = $this->get('/entry-sheets/new');

        $response->assertOk();
        $response->assertSee('ES作成・編集');
        $response->assertSee('<a href="'.route('companies.index').'"', false);
        $response->assertSeeInOrder([
            '対象企業',
            'id="es-company-input" type="text" role="combobox"',
            'id="es-company-list" role="listbox"',
            '保存した後は、企業を変更できません。',
            'ES名',
            'placeholder="例：本選考、夏のインターンシップ"',
        ], false);
        // 企業が0件のときの案内（基本設計書 v18 4.4 No.7）
        $response->assertSee('企業がまだ登録されていません。先に', false);
    }

    public function test_actions_are_in_the_fixed_bar_in_order(): void
    {
        $response = $this->get('/entry-sheets/new');

        $response->assertSeeInOrder([
            'id="es-actions" class="fixed',
            'id="btn-generate"',
            'AI生成',
            'id="btn-pdf"',
            'ES PDF出力',
            'id="btn-excel"',
            '履歴書Excel出力',
            'id="btn-save"',
            '保存',
        ], false);
        $response->assertSee('id="btn-add-question"', false);
    }

    public function test_title_and_questions_are_hidden_until_a_company_is_chosen(): void
    {
        $content = (string) $this->get('/entry-sheets/new')->getContent();

        $this->assertMatchesRegularExpression('#<div id="es-title-field"\s+hidden\s*>#', $content);
        $this->assertMatchesRegularExpression('#<div id="es-form"\s+hidden\s*>#', $content);
    }

    public function test_title_and_questions_are_shown_when_the_company_is_given(): void
    {
        $paths = [
            '/entry-sheets/new?company_id=00000000-0000-0000-0000-000000000001',
            '/entry-sheets/00000000-0000-0000-0000-000000000002',
        ];

        foreach ($paths as $path) {
            $content = (string) $this->get($path)->assertOk()->getContent();

            $this->assertMatchesRegularExpression('#<div id="es-title-field"\s*>#', $content, $path);
            $this->assertMatchesRegularExpression('#<div id="es-form"\s*>#', $content, $path);
        }
    }

    public function test_prefetch_script_takes_the_company_list_for_a_new_es(): void
    {
        $response = $this->get('/entry-sheets/new');

        // 画面に直接書くスクリプトには nonce を付ける（決定23）
        $response->assertSee('<script nonce=', false);
        $response->assertSee("prefetch['/api/v1/companies'] = start('/api/v1/companies');", false);
    }
}
