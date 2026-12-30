<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\File;
use Tests\TestCase;

class LocaleTest extends TestCase
{
    public function test_the_browser_language_is_used_by_default(): void
    {
        $this->get(route('login'), ['Accept-Language' => 'pt-BR,pt;q=0.9'])->assertSee('Esqueceu a senha?');
        $this->get(route('login'), ['Accept-Language' => 'en-US'])->assertSee('Forgot your password?');
    }

    public function test_the_chosen_language_wins_over_the_browser(): void
    {
        $this->put(route('locale.update'), ['locale' => 'pt_BR'])->assertRedirect();

        $this->get(route('login'), ['Accept-Language' => 'en-US'])->assertSee('Esqueceu a senha?');
    }

    public function test_unknown_languages_are_rejected(): void
    {
        $this->put(route('locale.update'), ['locale' => '../xx'])->assertSessionHasErrors('locale');
    }

    public function test_every_interface_text_has_a_portuguese_translation(): void
    {
        $translations = File::json(lang_path('pt_BR.json'));
        $files = [...File::allFiles(resource_path('views')), ...File::allFiles(app_path())];

        foreach ($files as $file) {
            preg_match_all("/__\\('([^']+)'/", $file->getContents(), $matches);

            foreach ($matches[1] as $text) {
                if (! str_starts_with($text, 'auth.')) {
                    $this->assertArrayHasKey($text, $translations, $file->getRelativePathname());
                }
            }
        }
    }
}
