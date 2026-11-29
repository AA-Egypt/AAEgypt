<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        Page::updateOrCreate(
            ['slug' => 'who-we-are'],
            [
                'title_en' => 'Who We Are',
                'title_ar' => 'من نحن',
                'body_en' => "<p>Alcoholics Anonymous is a fellowship of men and women who share their experience, strength and hope with each other that they may solve their common problem and help others to recover from alcoholism. The only requirement for membership is a desire to stop drinking. There are no dues or fees for AA membership; we are self-supporting through our own contributions. AA is not allied with any sect, denomination, politics, organization or institution; does not wish to engage in any controversy; neither endorses nor opposes any causes. Our primary purpose is to stay sober and help other alcoholics to achieve sobriety.</p>\n\n<p>Copyright by the AA Grapevine, Inc.; reprinted with permission.</p>\n\n<blockquote class=\"wp-block-quote is-style-large\"><p>A.A.’s primary purpose is to help alcoholics to achieve sobriety.</p></blockquote>",
                'body_ar' => "<p>مدمنو الخمر المجهولون هي زمالة من الرجال والنساء الذين يتقاسمون خبراتهم وقوتهم وأملهم مع بعضهم البعض حتى يتمكنوا من حل مشكلتهم المشتركة ومساعدة الآخرين على التعافي من إدمان الخمر.</p>\n<p>الشرط الوحيد للعضوية هو الرغبة في التوقف عن الشرب. لا توجد رسوم أو مستحقات لعضوية مدمني الخمر المجهولين؛ نحن نعتمد على أنفسنا من خلال مساهماتنا الذاتية.</p>\n<p>إن زمالة مدمني الخمر المجهولين لا ترتبط بأي طائفة، أو مذهب، أو سياسة، أو منظمة أو مؤسسة؛ ولا ترغب في الخوض في أي جدل؛ ولا تؤيد ولا تعارض أي قضايا. هدفنا الأساسي هو أن نبقى ممتنعين عن الشرب ومساعدة مدمني الخمر الآخرين على تحقيق الامتناع.</p>",
                'is_published' => true,
            ]
        );

        Page::updateOrCreate(
            ['slug' => 'reach-out'],
            [
                'title_en' => 'Reach Out',
                'title_ar' => 'تواصل معنا',
                'body_en' => "<p><strong>Email</strong><br><a href=\"mailto:cairoaajust42day@gmail.com\">cairoaajust42day@gmail.com</a><br><a href=\"mailto:info@aaegypt.org\">info@aaegypt.org</a></p>\n<p><strong>Cairo</strong><br><a href=\"tel:+17815307250\">+17815307250</a></p>\n<p><strong>Gouna</strong><br><a href=\"tel:+201282281394\">+201282281394</a></p>\n<p><strong>Hurghada</strong><br><a href=\"tel:+201110972072\">+201110972072</a></p>",
                'body_ar' => "<p><strong>البريد الإلكتروني</strong><br><a href=\"mailto:cairoaajust42day@gmail.com\">cairoaajust42day@gmail.com</a><br><a href=\"mailto:info@aaegypt.org\">info@aaegypt.org</a></p>\n<p><strong>القاهرة</strong><br>+17815307250</p>\n<p><strong>الجونة</strong><br><a href=\"tel:+201282281394\">+201282281394</a></p>\n<p><strong>الغردقة</strong><br><a href=\"tel:+201110972072\">+201110972072</a></p>",
                'is_published' => true,
            ]
        );
    }
}
