<?php
// SEO AYARLARI (Bu kısım Google botları içindir, ekranda görünmez)
$baslik = "Kıdem ve İhbar Tazminatı Hesaplama 2026 | Ankara Avukat";
$meta_desc = "İşe giriş ve çıkış tarihlerinizle kıdem ve ihbar tazminatınızı anında net olarak hesaplayın. 2026 yılı tavan ücreti ve yasal kesintiler dahil güncel hesaplama aracı.";
$meta_key = "kıdem tazminatı hesaplama 2026, ihbar tazminatı hesaplama, tazminat hesaplama aracı, kıdem tazminatı tavanı 2026, istifa eden tazminat alabilir mi, iş hukuku avukatı ankara, Pars Hukuk";
?>

<main class="page-content">
	
	<div class="dz-bnr-inr dz-banner-dark overlay-secondary-middle dz-bnr-inr-md">
		<div class="container">
			<div class="dz-bnr-inr-entry d-table-cell">
				<ul class="bread-crumb">
					<li><a href="/"><?php echo $static["Anasayfa"]; ?></a></li>
					<?php echo buradayim($linkId);  ?> 
				</ul>
			</div>
		</div>
	</div>
</main>

<section class="content-inner" style="background-color: #f8f9fa;">
	<div class="container">
        
        <div class="row justify-content-center mb-5">
			<div class="col-lg-10">
				<div class="pars-calculator-card">
                    <div class="pars-calc-header" style="text-align: center;">
                        
                        <img src="https://avukatalialpercan.com/Theme/theme/images/logo.png" onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-block';" alt="Pars Hukuk" style="height: 75px; margin-bottom: 20px; object-fit: contain;">
                        <i class="fas fa-file-signature" style="display: none; font-size: 45px; color: #d4af37; margin-bottom: 20px;"></i>
                        
                        <h3 style="color: #fff; font-family: 'Times New Roman', Times, serif; font-weight: 700; margin-bottom: 15px; font-size: 26px;">Kıdem ve İhbar Tazminatı Simülatörü</h3>
                        <p style="color: #cccccc; font-size: 15px; margin: 0; line-height: 1.6;">İş sözleşmesinin feshine bağlı olarak doğan Kıdem ve İhbar tazminatlarınızı, güncel tavan ücretleri ve yasal vergi kesintileri dahilinde net olarak hesaplayın.</p>
                    </div>
                    
                    <div class="pars-calc-body">
                        
                        <div class="row mb-4">
                            <div class="col-md-4 mb-3 mb-md-0">
                                <label for="giris" class="pars-label">İşe Giriş Tarihi</label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background-color: #101d33; color: white; border: none;"><i class="far fa-calendar-plus"></i></span>
                                    <input type="date" class="form-control pars-input" id="giris">
                                </div>
                            </div>
                            
                            <div class="col-md-4 mb-3 mb-md-0">
                                <label for="cikis" class="pars-label">İşten Çıkış Tarihi</label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background-color: #101d33; color: white; border: none;"><i class="far fa-calendar-minus"></i></span>
                                    <input type="date" class="form-control pars-input" id="cikis">
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <label for="maas" class="pars-label">Aylık Giydirilmiş Brüt Maaş</label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background-color: #101d33; color: white; border: none; font-weight: bold; font-size: 18px;">₺</span>
                                    <input type="number" class="form-control pars-input" id="maas" placeholder="Örn: 45000" min="0">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mt-4 justify-content-center">
                            <div class="col-md-5 mb-3 mb-md-0">
                                <button class="btn btn-outline-dark w-100 pars-btn-clear" onclick="temizleTazminat()" style="padding: 15px; font-size: 16px; font-weight: bold;">Temizle</button>
                            </div>
                            <div class="col-md-5">
                                <button class="btn w-100 pars-btn-calc" onclick="hesaplaTazminat()">Tazminat Raporunu Çıkar</button>
                            </div>
                        </div>
                        
                        <div id="pars-sonuc-alani" class="pars-result-box" style="display:none; padding: 0; border: none; background: transparent; box-shadow: none; margin-top: 40px;">
                            
                            <div class="financial-report">
                                <div class="report-header">
                                    <h4>Tazminat Finansal Dökümü</h4>
                                    <span id="s_gun_ozet">Hesaplamaya Esas Süre: <strong>-</strong> Gün</span>
                                </div>
                                
                                <div class="report-section">
                                    <h5 class="section-title"><i class="fas fa-shield-alt"></i> 1. Kıdem Tazminatı</h5>
                                    
                                    <div class="res-row">
                                        <div class="res-label">Kıdeme Esas Brüt Ücret <small style="color:#888;">(Güncel tavana tabidir)</small></div>
                                        <div class="res-value" id="s_esas_ucret">-</div>
                                    </div>
                                    <div class="res-row" id="kidem_uyari_satiri" style="display: none; background: #ffebee;">
                                        <div class="res-label" style="color: #c62828;">Hukuki Durum:</div>
                                        <div class="res-value" style="color: #c62828; font-size: 13px;">1 tam yılı (365 gün) doldurmadığınız için Kıdem Tazminatına hak kazanamazsınız.</div>
                                    </div>
                                    <div class="res-row">
                                        <div class="res-label">Brüt Kıdem Tutarı</div>
                                        <div class="res-value" id="s_kidem_brut">-</div>
                                    </div>
                                    <div class="res-row" style="color: #d9534f;">
                                        <div class="res-label">Damga Vergisi Kesintisi (Binde 7.59)</div>
                                        <div class="res-value" id="s_kidem_damga">-</div>
                                    </div>
                                    <div class="res-row highlight-sub">
                                        <div class="res-label">NET KIDEM TAZMİNATI</div>
                                        <div class="res-value" id="s_kidem_net">-</div>
                                    </div>
                                </div>

                                <div class="report-section mt-4">
                                    <h5 class="section-title"><i class="fas fa-envelope-open-text"></i> 2. İhbar Tazminatı</h5>
                                    
                                    <div class="res-row">
                                        <div class="res-label">Hak Edilen İhbar Süresi</div>
                                        <div class="res-value"><strong id="s_ihbar_gun">-</strong> Gün</div>
                                    </div>
                                    <div class="res-row">
                                        <div class="res-label">Brüt İhbar Tutarı</div>
                                        <div class="res-value" id="s_ihbar_brut">-</div>
                                    </div>
                                    <div class="res-row" style="color: #d9534f;">
                                        <div class="res-label">Gelir Vergisi Kesintisi (%15)</div>
                                        <div class="res-value" id="s_ihbar_gelir_vergi">-</div>
                                    </div>
                                    <div class="res-row" style="color: #d9534f;">
                                        <div class="res-label">Damga Vergisi Kesintisi (Binde 7.59)</div>
                                        <div class="res-value" id="s_ihbar_damga">-</div>
                                    </div>
                                    <div class="res-row highlight-sub">
                                        <div class="res-label">NET İHBAR TAZMİNATI</div>
                                        <div class="res-value" id="s_ihbar_net">-</div>
                                    </div>
                                </div>

                                <div class="report-footer">
                                    <div class="res-label">ÖDENECEK TOPLAM NET TUTAR</div>
                                    <div class="res-value" id="s_toplam">-</div>
                                </div>
                            </div>
                            
                            <div class="pars-info-alert mt-4">
                                <strong><i class="fas fa-balance-scale" style="color: #d4af37;"></i> Önemli Not:</strong> Bu hesaplama aracı; kıdem tazminatı tavanını güncel <strong>(2026: 82.322,25 TL)</strong> olarak baz alır ve İhbar tazminatında ilk gelir vergisi dilimini (%15) uygular. Kümülatif vergi matrahınıza göre net ihbar tazminatında ufak değişiklikler olabilir.
                            </div>
                        </div>
                    </div>
				</div>
			</div>
		</div>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="pars-seo-content">
                    
                    <div class="pars-toc">
                        <div class="toc-title"><i class="fas fa-list-ul"></i> Sayfa İçeriği (Hızlı Erişim)</div>
                        <ul>
                            <li><a href="#kidem-nedir">1. Kıdem Tazminatı Nedir ve Kimler Alabilir?</a></li>
                            <li><a href="#tavan-uygulamasi">2. Kıdem Tazminatı Tavanı Ne Anlama Gelir?</a></li>
                            <li><a href="#ihbar-nedir">3. İhbar Tazminatı ve Bildirim Süreleri</a></li>
                            <li><a href="#vergi-kesintileri">4. Tazminatlardan Kesilen Vergiler</a></li>
                            <li><a href="#hukuki-destek">5. Arabuluculuk ve İş Davalarında Süreç Yönetimi</a></li>
                        </ul>
                    </div>

                    <h2 id="kidem-nedir"><strong>1. Kıdem Tazminatı Nedir ve Kimler Alabilir?</strong></h2>
                    <p>Kıdem tazminatı, bir işyerinde en az <strong>1 tam yıl (365 gün)</strong> çalışmış olan işçiye, iş sözleşmesinin kanunda belirtilen haklı nedenlerle sona ermesi (veya işveren tarafından haksız yere feshedilmesi) durumunda, çalıştığı her tam yıl için 30 günlük brüt ücreti tutarında ödenen toplu paradır.</p>
                    <p>İşçi kendi isteğiyle (istifa ederek) işten ayrılırsa kural olarak kıdem tazminatı alamaz. Ancak; haklı nedenle fesih, erkekler için askerlik, kadınlar için evlilik (1 yıl içinde), emeklilik veya vefat durumlarında işçi kendi ayrılsa dahi kıdem tazminatına hak kazanır.</p>

                    <h2 id="tavan-uygulamasi"><strong>2. Kıdem Tazminatı Tavanı Ne Anlama Gelir?</strong></h2>
                    <p>Devlet, işverenin mali yükünü dengelemek amacıyla kıdem tazminatına bir "Tavan (Üst Sınır)" getirmiştir. Maaşınız ne kadar yüksek olursa olsun, 1 yıllık kıdem tazminatı bedeliniz devletin belirlediği o yılın tavan rakamını geçemez.</p>
                    <p>Örneğin; 2026 yılı için belirlenen Kıdem Tazminatı Tavanı <strong>82.322,25 TL'dir</strong>. Eğer sizin brüt maaşınız 100.000 TL ise, tazminatınız 100.000 TL üzerinden değil, tavan rakam olan 82.322,25 TL üzerinden hesaplanır. Yukarıdaki hesaplama aracımız bu kuralı otomatik olarak algılayarak yasal sınırlar içinde hesap yapar.</p>

                    <h2 id="ihbar-nedir"><strong>3. İhbar Tazminatı ve Bildirim Süreleri</strong></h2>
                    <p>İş sözleşmesini feshetmek isteyen taraf (ister işçi ister işveren olsun), bu durumu karşı tarafa önceden "yazılı olarak" bildirmek zorundadır. Bu bildirim süreleri işçinin o işyerindeki çalışma süresine (kıdemine) göre değişir:</p>
                    <ul>
                        <li>6 Aydan az süren çalışmalarda: <strong>2 Hafta (14 Gün)</strong></li>
                        <li>6 Ay ile 1.5 Yıl arası çalışmalarda: <strong>4 Hafta (28 Gün)</strong></li>
                        <li>1.5 Yıl ile 3 Yıl arası çalışmalarda: <strong>6 Hafta (42 Gün)</strong></li>
                        <li>3 Yıldan uzun süren çalışmalarda: <strong>8 Hafta (56 Gün)</strong></li>
                    </ul>
                    <p>Eğer işveren sizi "Bugün işten çıkarıldın, yarın gelme" diyerek bildirimsiz olarak işten çıkarırsa, yukarıdaki sürelere ait maaşınızı size nakit olarak <strong>İhbar Tazminatı</strong> adı altında ödemek zorundadır. Kıdem tazminatından farklı olarak ihbar tazminatında "1 Yıl çalışma şartı" veya "Tavan sınırı" yoktur.</p>

                    <h2 id="vergi-kesintileri"><strong>4. Tazminatlardan Kesilen Vergiler</strong></h2>
                    <p>Brüt tazminat tutarlarının tamamı işçinin cebine girmez. İki tazminat türünün vergilendirilmesi birbirinden farklıdır:</p>
                    <p><strong>Kıdem Tazminatından:</strong> Sadece Binde 7,59 oranında Damga Vergisi kesilir. Başka hiçbir vergi veya SGK kesintisi yapılamaz.<br>
                    <strong>İhbar Tazminatından:</strong> Hem Binde 7,59 Damga Vergisi, hem de Gelir Vergisi (kümülatif matraha göre %15 ile %35 arası) kesilir. SGK kesintisi yapılmaz.</p>

                    <div id="hukuki-destek" class="pars-contact-box mt-5">
                        <h4 style="color: #101d33; margin-top: 0;">Zorunlu Arabuluculuk ve Stratejik Dava Yönetimi</h4>
                        <p style="margin-bottom: 0;">İşçi ve işveren arasındaki tazminat uyuşmazlıklarında doğrudan dava açılamaz; dava öncesi <strong>Zorunlu Arabuluculuk</strong> şarttır. Arabuluculuk masasında hak kaybına uğramamak, eksik hesaplanan tazminatlarınızı (Giydirilmiş ücret, fazla mesai, UBGT vb.) doğru tespit ettirip tahsil etmek için <strong>Ankara merkezli Pars Hukuk</strong> İş Davaları departmanıyla iletişime geçiniz.</p>
                    </div>
                </div>
            </div>
        </div>
        
	</div>
</section>

<script>
    function formatMoney(num) { 
        return num.toLocaleString("tr-TR", {minimumFractionDigits: 2, maximumFractionDigits: 2}) + " TL"; 
    }

    function temizleTazminat() {
        document.getElementById("giris").value = "";
        document.getElementById("cikis").value = "";
        document.getElementById("maas").value = "";
        document.getElementById("pars-sonuc-alani").style.display = "none";
        document.getElementById("giris").focus();
    }

    function hesaplaTazminat() {
        var g = new Date(document.getElementById("giris").value);
        var c = new Date(document.getElementById("cikis").value);
        var m = parseFloat(document.getElementById("maas").value);

        if(!m || isNaN(g) || isNaN(c) || m <= 0) { 
            alert("Lütfen Tarihleri ve Brüt Maaşı eksiksiz giriniz."); 
            return; 
        }
        if(c <= g) { 
            alert("İşten çıkış tarihi, giriş tarihinden önce veya aynı olamaz."); 
            return; 
        }

        var farkZaman = c.getTime() - g.getTime();
        var gunSayisi = Math.floor(farkZaman / (1000 * 3600 * 24));
        
        // 2026 Kıdem Tavanı (Güncel)
        var tavan = 82322.25; 
        var esas = (m > tavan) ? tavan : m;

        // KIDEM TAZMİNATI HESABI (1 Yıl Kontrolü ile)
        var k_brut = 0, k_damga = 0, k_net = 0;
        var uyarSatiri = document.getElementById("kidem_uyari_satiri");
        
        if (gunSayisi >= 365) {
            k_brut = (esas / 365) * gunSayisi;
            k_damga = k_brut * 0.00759;
            k_net = k_brut - k_damga; 
            uyarSatiri.style.display = "none";
        } else {
            k_brut = 0;
            k_damga = 0;
            k_net = 0;
            uyarSatiri.style.display = "flex";
        }

        // İHBAR TAZMİNATI HESABI (Sürelere göre hafta hesabı)
        var hafta = 2;
        if(gunSayisi >= 180 && gunSayisi < 540) hafta = 4;
        if(gunSayisi >= 540 && gunSayisi < 1080) hafta = 6;
        if(gunSayisi >= 1080) hafta = 8;
        
        var i_gun = hafta * 7;
        var i_brut = (m / 30) * i_gun;
        var i_gelir_vergi = i_brut * 0.15; // %15 Varsayılan ilk dilim
        var i_damga = i_brut * 0.00759;
        var i_net = i_brut - i_gelir_vergi - i_damga; 

        var toplam_net = k_net + i_net;

        document.getElementById("pars-sonuc-alani").style.display = "block";
        
        document.getElementById("s_gun_ozet").innerHTML = "Hesaplamaya Esas Süre: <strong>" + gunSayisi + " Gün</strong>";
        document.getElementById("s_esas_ucret").innerText = formatMoney(esas);
        
        document.getElementById("s_kidem_brut").innerText = formatMoney(k_brut);
        document.getElementById("s_kidem_damga").innerText = "- " + formatMoney(k_damga);
        document.getElementById("s_kidem_net").innerText = formatMoney(k_net);

        document.getElementById("s_ihbar_gun").innerText = i_gun;
        document.getElementById("s_ihbar_brut").innerText = formatMoney(i_brut);
        document.getElementById("s_ihbar_gelir_vergi").innerText = "- " + formatMoney(i_gelir_vergi);
        document.getElementById("s_ihbar_damga").innerText = "- " + formatMoney(i_damga);
        document.getElementById("s_ihbar_net").innerText = formatMoney(i_net);

        document.getElementById("s_toplam").innerText = formatMoney(toplam_net);
        
        document.getElementById("pars-sonuc-alani").scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }
</script>