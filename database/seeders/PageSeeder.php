<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Settings\SiteSettings;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    /**
     * Alt menüdeki kurumsal sayfalar. Hukuki metinler genel şablondur, yayına almadan önce uzmana gösterilmelidir.
     */
    public function run(): void
    {
        $settings = app(SiteSettings::class);
        $owner = e($settings->site_description ?: $settings->site_name);
        $email = e($settings->site_email);
        $address = e($settings->address);

        $pages = [
            [
                'title' => 'KVKK Aydınlatma Metni',
                'slug' => 'kvkk-aydinlatma-metni',
                'seo_description' => 'Kişisel verilerinizin hangi amaçlarla işlendiği ve 6698 sayılı Kanun kapsamındaki haklarınız.',
                'seo_keywords' => 'kvkk, aydınlatma metni, kişisel veriler',
                'content' => <<<HTML
                    <p>Bu metin, 6698 sayılı Kişisel Verilerin Korunması Kanunu (KVKK) uyarınca veri sorumlusu sıfatıyla {$owner} tarafından hazırlanmıştır.</p>
                    <h3>İşlenen Kişisel Veriler</h3>
                    <ul>
                        <li>Kimlik ve iletişim bilgileri: ad soyad, telefon numarası, e-posta adresi</li>
                        <li>Randevu bilgileri: tarih, saat ve randevu notu</li>
                        <li>Danışmanlık sürecinde paylaştığınız sağlık ve beslenme bilgileri</li>
                    </ul>
                    <h3>İşleme Amaçları</h3>
                    <ul>
                        <li>Randevu taleplerinin alınması ve yönetilmesi</li>
                        <li>Kişiye özel beslenme planının hazırlanması ve takibi</li>
                        <li>İletişim formundan gelen soruların yanıtlanması</li>
                        <li>Yasal yükümlülüklerin yerine getirilmesi</li>
                    </ul>
                    <p>Sağlık verileriniz özel nitelikli kişisel veridir; yalnızca Kanun'da öngörülen şartlara uygun olarak işlenir.</p>
                    <h3>Verilerin Aktarılması</h3>
                    <p>Kişisel verileriniz, yasal zorunluluklar ve hizmetin yürütülmesi için gerekli teknik altyapı sağlayıcıları dışında üçüncü kişilerle paylaşılmaz.</p>
                    <h3>Haklarınız</h3>
                    <p>KVKK'nın 11. maddesi uyarınca verilerinizin işlenip işlenmediğini öğrenme, bilgi talep etme, düzeltilmesini veya silinmesini isteme ve zarara uğramanız hâlinde giderilmesini talep etme haklarına sahipsiniz.</p>
                    <h3>Başvuru</h3>
                    <p>Taleplerinizi {$email} adresine e-posta göndererek veya {$address} adresine yazılı olarak iletebilirsiniz.</p>
                    HTML,
            ],
            [
                'title' => 'Gizlilik Politikası',
                'slug' => 'gizlilik-politikasi',
                'seo_description' => 'Web sitemizi kullanırken paylaştığınız bilgilerin nasıl toplandığı ve korunduğu.',
                'seo_keywords' => 'gizlilik politikası, veri güvenliği',
                'content' => <<<HTML
                    <p>{$owner} olarak gizliliğinize önem veriyoruz. Bu politika, web sitemizi kullanırken paylaştığınız bilgilerin nasıl ele alındığını açıklar.</p>
                    <h3>Topladığımız Bilgiler</h3>
                    <p>Randevu ve iletişim formlarında yalnızca size dönüş yapabilmemiz için gerekli olan ad soyad, telefon, e-posta ve mesaj bilgilerini isteriz.</p>
                    <h3>Bilgilerin Kullanımı</h3>
                    <p>Bilgileriniz randevunuzu planlamak, sorularınızı yanıtlamak ve danışmanlık sürecinizi yürütmek için kullanılır. İzniniz olmadan tanıtım amacıyla kullanılmaz ve satılmaz.</p>
                    <h3>Bilgilerin Korunması</h3>
                    <p>Danışan bilgilerine yalnızca yetkili kişiler şifreli oturumla erişebilir. Bilgileriniz, yasal süreler ve hizmetin gerektirdiği süre boyunca saklanır.</p>
                    <h3>İletişim</h3>
                    <p>Gizlilikle ilgili sorularınız için {$email} adresinden bize ulaşabilirsiniz.</p>
                    HTML,
            ],
            [
                'title' => 'Çerez Politikası',
                'slug' => 'cerez-politikasi',
                'seo_description' => 'Web sitemizde kullanılan çerezler ve çerez tercihlerinizi nasıl yönetebileceğiniz.',
                'seo_keywords' => 'çerez politikası, cookie',
                'content' => <<<'HTML'
                    <p>Çerezler, ziyaret ettiğiniz web sitelerinin tarayıcınıza kaydettiği küçük metin dosyalarıdır.</p>
                    <h3>Kullandığımız Çerez Türleri</h3>
                    <ul>
                        <li><strong>Zorunlu çerezler:</strong> Formların güvenli çalışması ve oturumun sürdürülmesi için gereklidir.</li>
                        <li><strong>Analiz çerezleri:</strong> Etkinleştirildiğinde, sitenin nasıl kullanıldığını anlamamıza yardımcı olur.</li>
                    </ul>
                    <h3>Çerezleri Yönetme</h3>
                    <p>Tarayıcınızın ayarlarından çerezleri silebilir veya engelleyebilirsiniz. Zorunlu çerezleri engellemeniz hâlinde randevu ve iletişim formları çalışmayabilir.</p>
                    HTML,
            ],
            [
                'title' => 'Kullanım Koşulları',
                'slug' => 'kullanim-kosullari',
                'seo_description' => 'Web sitemizin ve randevu sisteminin kullanım koşulları.',
                'seo_keywords' => 'kullanım koşulları, randevu koşulları',
                'content' => <<<'HTML'
                    <p>Bu web sitesini kullanarak aşağıdaki koşulları kabul etmiş olursunuz.</p>
                    <h3>Bilgilendirme Amacı</h3>
                    <p>Sitedeki yazılar genel bilgilendirme amaçlıdır; tıbbi teşhis veya tedavi yerine geçmez. Sağlık sorunlarınız için doktorunuza başvurunuz.</p>
                    <h3>Randevular</h3>
                    <p>Online randevu talepleri onaylandıktan sonra kesinleşir. İptal ve değişiklik için randevu saatinden en az 24 saat önce haber verilmesi rica olunur.</p>
                    <h3>Fikri Haklar</h3>
                    <p>Sitedeki metin ve görseller izin alınmadan kopyalanamaz ve başka bir yerde yayımlanamaz.</p>
                    HTML,
            ],
        ];

        foreach ($pages as $index => $page) {
            Page::query()->firstOrCreate(
                ['slug' => $page['slug']],
                [...$page, 'seo_title' => $page['title'], 'order' => $index + 1, 'status' => true],
            );
        }
    }
}
