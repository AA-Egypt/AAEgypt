<?php

namespace Tests\Feature\Public;

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class BilingualRoutingTest extends TestCase
{
    /**
     * Test root URL automatically redirects to /en.
     */
    public function test_root_url_redirects_to_english_prefix(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/en');
    }

    /**
     * Test Arabic pages render dir=rtl and lang=ar.
     */
    public function test_visiting_ar_who_we_are_renders_rtl_direction(): void
    {
        $response = $this->get('/ar/who-we-are');

        $response->assertOk();
        $response->assertSee('dir="rtl"', false);
        $response->assertSee('lang="ar"', false);
        $response->assertSee('fonts/alyamama-arabic.woff2', false);
        $this->assertSame('ar', App::getLocale());
    }

    /**
     * Test English pages render dir=ltr and lang=en.
     */
    public function test_visiting_en_who_we_are_renders_ltr_direction(): void
    {
        $response = $this->get('/en/who-we-are');

        $response->assertOk();
        $response->assertSee('dir="ltr"', false);
        $response->assertSee('lang="en"', false);
        $response->assertDontSee('fonts/alyamama-arabic.woff2', false);
        $this->assertSame('en', App::getLocale());
    }

    /**
     * Test language switcher preserves slug from Arabic to English.
     */
    public function test_language_switcher_preserves_slug_from_arabic_to_english(): void
    {
        $response = $this->get('/ar/who-we-are');

        $response->assertOk();
        $response->assertSee('/en/who-we-are');
    }

    /**
     * Test language switcher preserves slug from English to Arabic.
     */
    public function test_language_switcher_preserves_slug_from_english_to_arabic(): void
    {
        $response = $this->get('/en/who-we-are');

        $response->assertOk();
        $response->assertSee('/ar/who-we-are');
    }

    /**
     * Test language switcher toggles root locales correctly.
     */
    public function test_language_switcher_toggles_root_locale(): void
    {
        $arResponse = $this->get('/ar');
        $arResponse->assertOk();
        $arResponse->assertSee('href="'.url('/en').'"', false);

        $enResponse = $this->get('/en');
        $enResponse->assertOk();
        $enResponse->assertSee('href="'.url('/ar').'"', false);
    }

    /**
     * Test header contains mobile-responsive hamburger menu.
     */
    public function test_header_contains_hamburger_menu(): void
    {
        $response = $this->get('/ar/who-we-are');

        $response->assertOk();
        $response->assertSee('id="mobile-menu-toggle"', false);
        $response->assertSee('id="mobile-menu"', false);
    }

    /**
     * Test footer displays AA declaration, disclaimer, and privacy link in Arabic.
     */
    public function test_footer_displays_required_elements_in_arabic(): void
    {
        $response = $this->get('/ar/who-we-are');

        $response->assertOk();
        $response->assertSee('أنا مسؤول');
        $response->assertSee('لا ترتبط بأي طائفة');
        $response->assertSee('/ar/privacy');
        $response->assertSee('images/logo.jpg', false);
        $response->assertSee('https://www.aa.org', false);
    }

    /**
     * Test footer displays AA declaration, disclaimer, and privacy link in English.
     */
    public function test_footer_displays_required_elements_in_english(): void
    {
        $response = $this->get('/en/who-we-are');

        $response->assertOk();
        $response->assertSee('I am responsible');
        $response->assertSee('Alcoholics Anonymous is not allied');
        $response->assertSee('/en/privacy');
        $response->assertSee('images/logo.jpg', false);
        $response->assertSee('https://www.aa.org', false);
    }

    /**
     * Test unprefixed public routes redirect to /en prefix.
     */
    public function test_unprefixed_public_routes_redirect_to_english_prefix(): void
    {
        $this->get('/who-we-are')->assertRedirect('/en/who-we-are');
        $this->get('/reach-out')->assertRedirect('/en/reach-out');
        $this->get('/contact-us')->assertRedirect('/en/reach-out');
        $this->get('/privacy')->assertRedirect('/en/privacy');
    }

    /**
     * Test homepage renders bilingual sections and stats without the WhatsApp link.
     */
    public function test_homepage_renders_bilingual_sections_and_stats(): void
    {
        $enResponse = $this->get('/en');
        $enResponse->assertOk();
        $enResponse->assertSee('11 Meetings Per Week');
        $enResponse->assertSee('Cairo Meetings');
        $enResponse->assertSee('El Gouna Meetings');
        $enResponse->assertSee('/en/meetings?city=Cairo', false);
        $enResponse->assertDontSee('chat.whatsapp.com');
        $enResponse->assertSee('Tradition Three');
        $enResponse->assertSee('images/logo.jpg', false);
        $enResponse->assertSee('alt="Alcoholics Anonymous®"', false);

        $arResponse = $this->get('/ar');
        $arResponse->assertOk();
        $arResponse->assertSee('11 اجتماعاً أسبوعياً');
        $arResponse->assertSee('اجتماعات القاهرة');
        $arResponse->assertSee('اجتماعات الجونة');
        $arResponse->assertSee('/ar/meetings?city=Cairo', false);
        $arResponse->assertDontSee('chat.whatsapp.com');
        $arResponse->assertSee('التقليد الثالث');
        $arResponse->assertSee('images/logo.jpg', false);
        $arResponse->assertSee('alt="Alcoholics Anonymous®"', false);
    }

    /**
     * Test who we are page renders full preamble and purpose quote.
     */
    public function test_who_we_are_renders_full_content_and_quote(): void
    {
        $enResponse = $this->get('/en/who-we-are');
        $enResponse->assertOk();
        $enResponse->assertSee('Alcoholics Anonymous is a fellowship');
        $enResponse->assertSee('primary purpose is to help alcoholics to achieve sobriety');

        $arResponse = $this->get('/ar/who-we-are');
        $arResponse->assertOk();
        $arResponse->assertSee('مدمنو الخمر المجهولون هي زمالة');
    }

    /**
     * Test reach out page displays contact details and redirects from contact-us.
     */
    public function test_reach_out_renders_contacts_and_redirects(): void
    {
        $enResponse = $this->get('/en/reach-out');
        $enResponse->assertOk();
        $enResponse->assertSee('info@aaegypt.org');
        $enResponse->assertSee('cairoaajust42day@gmail.com');
        $enResponse->assertSee('+17815307250');
        $enResponse->assertSee('+201282281394');
        $enResponse->assertSee('+201110972072');
        $enResponse->assertSee('wa.me/201282281394', false);
        $enResponse->assertSee('WhatsApp');
        $enResponse->assertDontSee('chat.whatsapp.com');

        $arResponse = $this->get('/ar/reach-out');
        $arResponse->assertOk();
        $arResponse->assertSee('تواصل معنا');
        $arResponse->assertSee('info@aaegypt.org');
        $arResponse->assertSee('واتساب');
        $arResponse->assertDontSee('chat.whatsapp.com');

        $this->get('/en/contact-us')->assertRedirect('/en/reach-out');
        $this->get('/ar/contact-us')->assertRedirect('/ar/reach-out');
    }

    /**
     * Test header navigation includes reach out.
     */
    public function test_header_navigation_includes_reach_out(): void
    {
        $enResponse = $this->get('/en');
        $enResponse->assertSee('/en/reach-out');
        $enResponse->assertSee('Reach Out');

        $arResponse = $this->get('/ar');
        $arResponse->assertSee('/ar/reach-out');
        $arResponse->assertSee('تواصل معنا');
    }

    /**
     * Test fonts are bundled locally with zero external font CDNs.
     */
    public function test_zero_external_font_cdns_and_local_fonts_bundled(): void
    {
        $this->assertTrue(File::exists(public_path('fonts/cairo.woff2')));
        $this->assertTrue(File::exists(public_path('fonts/tajawal-regular.woff2')));

        $response = $this->get('/ar/who-we-are');
        $content = $response->getContent();

        $this->assertStringNotContainsString('fonts.googleapis.com', $content);
        $this->assertStringNotContainsString('fonts.gstatic.com', $content);
        $this->assertStringNotContainsString('fonts.bunny.net', $content);
    }
}
