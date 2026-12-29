# Üşengeç — WordPress Hızlı Kurulum ve Otomasyon Eklentisi

![Sürüm](https://img.shields.io/badge/version-1.0.2-blue)
![WordPress](https://img.shields.io/badge/WordPress-5.0%2B-21759b)
![Tested up to](https://img.shields.io/badge/tested%20up%20to-6.8-brightgreen)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-777bb4)
![Lisans](https://img.shields.io/badge/license-GPL--2.0%2B-orange)

**Üşengeç**, yeni bir WordPress kurulumunda tekrar eden temel ayarları otomatik olarak yapılandıran ve Elementor tabanlı kurulumlar için gerekli tema/eklentileri tek tıkla indirip etkinleştiren bir WordPress eklentisidir.

## Özellikler

### Otomatik Temel WordPress & Türkiye Ayarları

Eklenti etkinleştirildiğinde (veya yönetim ekranından **Ayarlar → Üşengeç → Ayarları Uygula** tıklandığında) aşağıdaki ayarları uygular:

- Klasik Düzenleyiciyi (Classic Editor) ve Klasik Widget'ları aktif eder
- Saat dilimini `Europe/Istanbul` (UTC+3) olarak ayarlar
- Tarih formatını `d/m/Y` (GG/AA/YYYY), saat formatını `H:i` (24 saat) yapar
- Kalıcı bağlantıları `/%postname%/` (SEO dostu Yazı Adı) olarak günceller
- Avatarların görüntülenmesini devre dışı bırakır (`show_avatars = 0`)
- Tartışma ayarlarını kapatır (geri bağlantılar kapalı, yorumlar kapalı, yorum için kayıt zorunlu)
- `Hello Dolly` eklentisini, `1` ID'li *"Merhaba Dünya"* yazısını (yorumlarıyla birlikte) ve `2` ID'li *"Örnek Sayfa"* sayfasını siler

### Tema ve Eklenti Yükleyici (`Ayarlar → Üşengeç`)

- **Hello Elementor** teması (otomatik yükleme ve etkinleştirme)
- **Elementor** eklentisi (otomatik yükleme ve etkinleştirme)
- **Template Kit Import** eklentisi (otomatik yükleme ve etkinleştirme)
- **PRO Elements** eklentisi (GitHub Releases API üzerinden en güncel sürümü dinamik olarak indirip etkinleştirir)
- Tekil veya toplu yükleme ve AJAX tabanlı adım adım ilerleme göstergesi

## Gereksinimler

- **WordPress:** 5.0+ (6.8'e kadar test edilmiştir)
- **PHP:** 7.4+

## Kurulum

### Yöntem 1: ZIP Dosyası ile (Önerilen)

1. [Releases](https://github.com/rdncgr/Usengec/releases) sayfasından `usengec.zip` dosyasını indirin.
2. WordPress yönetim panelinden **Eklentiler → Yeni Ekle → Eklenti Yükle** yolunu izleyin.
3. İndirdiğiniz `usengec.zip` dosyasını yükleyip eklentiyi etkinleştirin.

### Yöntem 2: Git ile

```bash
git clone https://github.com/rdncgr/Usengec.git /wp-content/plugins/usengec
```

## Kullanım, Devre Dışı Bırakma ve Kaldırma

- **Yönetim Ekranı:** **Ayarlar → Üşengeç** (`options-general.php?page=usengec-settings`) üzerinden mevcut ayarları görüntüleyebilir, ayarları uygulayabilir/geri alabilir ve tema/eklenti yükleyiciyi kullanabilirsiniz.
- **Devre Dışı Bırakma:** Eklenti devre dışı bırakıldığında klasik düzenleyici, klasik widget, tarih/saat formatı, saat dilimi ve tartışma ayarları WordPress varsayılanlarına döner; kalıcı bağlantı yapısı ve avatar ayarı korunur.
- **Kaldırma:** Eklenti kaldırıldığında ([`uninstall.php`](uninstall.php)) Türkiye saat dilimi (`Europe/Istanbul`), tarih/saat formatları (`d/m/Y`, `H:i`) ve SEO dostu URL yapısı (`/%postname%/`) korunur.

## Sürüm Geçmişi

Tüm değişiklikler için [`CHANGELOG.md`](CHANGELOG.md) dosyasına göz atabilirsiniz.

## Geliştirici ve Destek

- **Geliştirici:** Erdinç Gür — [rdncgr.tr](https://rdncgr.tr)
- **Topluluk / Destek:** [WordPress Türkiye](https://wordpresstr.org)
- **Hata Bildirimi ve Öneriler:** [GitHub Issues](https://github.com/rdncgr/Usengec/issues)

## Lisans

Bu proje **GPL-2.0+** lisansı ile lisanslanmıştır. Detaylar için [`LICENSE`](LICENSE) dosyasına bakın.
