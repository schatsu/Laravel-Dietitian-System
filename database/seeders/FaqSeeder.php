<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [
            'İlk görüşmede neler yapılıyor?' => '<p>İlk görüşmede sağlık geçmişiniz, varsa güncel kan tahlilleriniz, beslenme alışkanlıklarınız ve günlük rutininiz değerlendirilir. Vücut ölçümleriniz alınır, hedefiniz birlikte belirlenir ve size özel beslenme planınız hazırlanır.</p>',
            'Görüşmeye gelirken yanımda ne getirmeliyim?' => '<p>Son 3-6 ay içinde yapılmış kan tahlilleriniz, kullandığınız ilaç ve takviyelerin listesi yeterlidir. Mümkünse görüşmeden önceki 2-3 gün yediklerinizi not almanız planlamayı kolaylaştırır.</p>',
            'Bir seans ne kadar sürüyor?' => '<p>Seanslar ortalama 45 dakika sürer. Randevu saatleri, görüşmeler birbirini etkilemeyecek şekilde aralıklı planlanır.</p>',
            'Kontrol randevuları hangi sıklıkla yapılıyor?' => '<p>Başlangıçta haftalık veya iki haftada bir kontrol önerilir. Alışkanlıklar yerleştikçe görüşme aralıkları birlikte kararlaştırılarak açılır.</p>',
            'Online danışmanlık alabilir miyim?' => '<p>Evet. Görüntülü görüşme ile yürütülen online danışmanlıkta planlama ve takip süreci yüz yüze görüşmeyle aynıdır. Ölçümlerinizi nasıl alacağınız size ayrıca anlatılır.</p>',
            'Ne kadar sürede kilo veririm?' => '<p>Bu süre yaşa, sağlık durumuna, hareket düzeyine ve başlangıç kilosuna göre değişir. Genel olarak haftada 0,5-1 kg arası kayıp sağlıklı ve sürdürülebilir kabul edilir. Kesin kilo ve süre sözü verilmez.</p>',
            'Beslenme planında yasak yiyecek var mı?' => '<p>Sağlık durumunuz gerektirmedikçe hiçbir besin tamamen yasaklanmaz. Amaç, sevdiğiniz yiyeceklere doğru porsiyon ve sıklıkla yer açan, uzun süre uygulayabileceğiniz bir düzen kurmaktır.</p>',
            'Kronik hastalığım var, danışmanlık alabilir miyim?' => '<p>Diyabet, hipertansiyon, böbrek hastalığı gibi durumlarda beslenme planı doktorunuzun tedavisiyle uyumlu olarak hazırlanır. İlaçlarınızı doktorunuza danışmadan bırakmayınız veya değiştirmeyiniz.</p>',
            'Randevumu nasıl iptal edebilir veya değiştirebilirim?' => '<p>Randevu saatinizden en az 24 saat önce telefon veya WhatsApp üzerinden haber vermeniz yeterlidir.</p>',
            'Kişisel bilgilerim güvende mi?' => '<p>Paylaştığınız sağlık ve iletişim bilgileri yalnızca danışmanlık süreciniz için kullanılır. Ayrıntılar için KVKK Aydınlatma Metni sayfasını inceleyebilirsiniz.</p>',
        ];

        $order = 0;

        foreach ($faqs as $question => $answer) {
            Faq::query()->firstOrCreate(
                ['question' => $question],
                ['answer' => $answer, 'order' => ++$order, 'status' => true],
            );
        }
    }
}
