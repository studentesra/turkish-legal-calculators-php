<?php
// SEO AYARLARI (Bu kısım Google botları içindir, ekranda görünmez)
$baslik = "Araç Değer Kaybı Hesaplama 2026 | Ankara Avukat";
$meta_desc = "Araç değer kaybı simülatörü ile trafik kazası sonrası alacağınız tahmini tazminatı hemen hesaplayın. Ankara Pars Hukuk Bürosu ile sigorta tahkim süreçlerinizi yönetin.";
$meta_key = "araç değer kaybı hesaplama 2026, araç değer kaybı nasıl hesaplanır, trafik kazası değer kaybı, sigorta tahkim komisyonu, araç değer kaybı avukatı ankara, araç değer kaybı şartları, araç rayiç bedel hesaplama, Pars Hukuk";
?>

<!DOCTYPE html>
<html lang="tr">
<head>
	<title><?php echo $baslik . ' | Pars Hukuk'; ?></title>
	<meta name="description" content="<?php echo $meta_desc;?>">
	<meta name="keywords" content="<?php echo $meta_key;?>">
</head>
<body>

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
                        <i class="fas fa-car-crash" style="display: none; font-size: 45px; color: #d4af37; margin-bottom: 20px;"></i>
                        
                        <h3 style="color: #fff; font-family: 'Times New Roman', Times, serif; font-weight: 700; margin-bottom: 15px; font-size: 26px;">Araç Değer Kaybı Simülatörü</h3>
                        <p style="color: #cccccc; font-size: 15px; margin: 0; line-height: 1.6;">Trafik kazası sonrası aracınızda oluşan yasal değer kaybını; rayiç bedel, hasar boyutu ve kilometre çarpanlarına göre anında hesaplayın.</p>
                    </div>
                    
                    <div class="pars-calc-body">
                        
                        <div class="row mb-4">
                            <div class="col-md-4 mb-3 mb-md-0">
                                <label for="deger" class="pars-label">Aracın Kaza Öncesi Rayiç Değeri</label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background-color: #101d33; color: white; border: none; font-weight: bold; font-size: 18px;">₺</span>
                                    <input type="number" class="form-control pars-input" id="deger" placeholder="Örn: 1500000" min="0">
                                </div>
                            </div>
                            
                            <div class="col-md-4 mb-3 mb-md-0">
                                <label for="hasar" class="pars-label">Onarım/Hasar Tutarı</label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background-color: #101d33; color: white; border: none; font-weight: bold; font-size: 18px;">₺</span>
                                    <input type="number" class="form-control pars-input" id="hasar" placeholder="Örn: 150000" min="0">
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <label for="km" class="pars-label">Aracın Güncel Kilometresi</label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background-color: #e0e0e0; color: #333; border: none; font-weight: bold; font-size: 16px;"><i class="fas fa-tachometer-alt"></i></span>
                                    <input type="number" class="form-control pars-input" id="km" placeholder="Örn: 65000" min="0">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mt-4 justify-content-center">
                            <div class="col-md-5 mb-3 mb-md-0">
                                <button class="btn btn-outline-dark w-100 pars-btn-clear" onclick="temizleDegerKaybi()" style="padding: 15px; font-size: 16px; font-weight: bold;">Temizle</button>
                            </div>
                            <div class="col-md-5">
                                <button class="btn w-100 pars-btn-calc" onclick="hesaplaDegerKaybi()">Değer Kaybını Hesapla</button>
                            </div>
                        </div>
                        
                        <div id="pars-sonuc-alani" class="pars-result-box" style="display:none;">
                            <div class="row align-items-center text-center justify-content-center">
                                <div class="col-md-8">
                                    <span style="font-size: 16px; color: #666; text-transform: uppercase; font-weight: bold;">Sigorta Şirketinden Talep Edilecek Tahmini Tutar</span><br>
                                    <strong id="s_sonuc" class="pars-total-price" style="font-size: 42px;">-</strong>
                                </div>
                            </div>
                            
                            <div class="pars-info-alert mt-4">
                                <strong><i class="fas fa-exclamation-triangle" style="color: #d4af37;"></i> Hukuki Uyarı:</strong> Bu modül; Yargıtay kriterleri ve genel sigorta çarpanları baz alınarak "tahmini" bir ön hesaplama yapar. Sigorta şirketinden tam ve eksiksiz ödeme alabilmek için, hesaplamanın SPK veya Hazine Müsteşarlığına bağlı <strong>Bağımsız Sigorta Eksperleri</strong> tarafından yapılması zorunludur.
                            </div>
                        </div>
                    </div>
				</div>
			</div>
		</div>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="pars-seo-content">
                    <h2><strong>Araç Değer Kaybı Nedir?</strong></h2>
                    <p>Meydana gelen bir trafik kazası sonrasında aracınız yetkili veya özel serviste orijinal parçalarla kusursuz bir şekilde tamir edilse bile, aracınızın Tramer (Hasar) kaydına işlenen bu kazadan dolayı ikinci el piyasasındaki satış fiyatı düşer. İşte aracın kaza öncesi hasarsız piyasa değeri ile kaza sonrası onarılmış halindeki piyasa değeri arasındaki bu yasal farka <strong>Araç Değer Kaybı</strong> denir.</p>

                    <h2><strong>Değer Kaybını Kim Öder ve Şartları Nelerdir?</strong></h2>
                    <p>Aracınızdaki değer kaybını; kazaya sebebiyet veren karşı tarafın zorunlu Trafik Sigortası ödemekle yükümlüdür. Değer kaybı tazminatı alabilmek için kanunun aradığı temel şartlar şunlardır:</p>
                    <ul>
                        <li><strong>Kusur Oranı:</strong> Kazada %100 kusurlu olmamalısınız. Haklılık oranınız nispetinde (örneğin %100 haklıysanız tamamını, %50 haklıysanız yarısını) tazminat alabilirsiniz.</li>
                        <li><strong>Parça Geçmişi:</strong> Kazada hasar gören ve değişen/boyanan parçaların, o aracın geçmişinde <strong>daha önce işlem görmemiş</strong> (orijinal) olması gerekir. Daha önce boyanmış bir kapının tekrar boyanması durumunda değer kaybı oluşmaz.</li>
                        <li><strong>Zamanaşımı Süresi:</strong> Değer kaybı talepleri için yasal zamanaşımı süresi kazanın olduğu tarihten itibaren <strong>2 yıldır.</strong> Bu süre geçerse dava hakkınız düşer.</li>
                    </ul>

                    <h2><strong>Sigorta Şirketlerinin Eksik Ödeme Taktikleri</strong></h2>
                    <p>Kazadan sonra sigorta şirketlerine yapılan bireysel değer kaybı başvurularında, şirketler genellikle kendi iç yazılımlarını kullanarak olması gerekenden çok daha düşük (bazen %30 - %40 daha az) tutarlar teklif eder veya "Aracınızın kilometresi yüksek" diyerek talebi tamamen reddeder.</p>
                    <p>Bu aşamada sigorta şirketinin sunduğu ilk rakamı kabul edip <strong>"İbraname (Aklama Belgesi)"</strong> imzalamak yapılan en büyük hatadır. Eksik ödeme durumunda süreç; Sigorta Tahkim Komisyonu'na taşınmalı ve bağımsız mahkeme bilirkişileri tarafından yeniden hesaplatılmalıdır.</p>

                    <div class="pars-contact-box mt-5">
                        <h4 style="color: #101d33; margin-top: 0;">Sigorta Tahkim Komisyonu ve Hukuki Tahsilat</h4>
                        <p style="margin-bottom: 0;">Aracınızda oluşan değer kaybını sigorta şirketlerinin inisiyatifine bırakmayın. Bağımsız eksper raporlarının alınması, sigorta şirketine yasal ihtar çekilmesi ve eksik ödemelerin <strong>Sigorta Tahkim Komisyonu</strong> nezdinde 4-6 ay gibi kısa bir sürede faiziyle tahsil edilmesi için <strong>Ankara merkezli Pars Hukuk Bürosu'nun</strong> Sigorta departmanıyla iletişime geçebilirsiniz.</p>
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

    function temizleDegerKaybi() {
        document.getElementById("deger").value = "";
        document.getElementById("hasar").value = "";
        document.getElementById("km").value = "";
        document.getElementById("pars-sonuc-alani").style.display = "none";
        document.getElementById("deger").focus();
    }

    function hesaplaDegerKaybi() {
        var d = parseFloat(document.getElementById("deger").value);
        var h = parseFloat(document.getElementById("hasar").value);
        var k = parseFloat(document.getElementById("km").value);

        if(!d || !h || isNaN(k) || d <= 0 || h <= 0 || k < 0) { 
            alert("Lütfen Rayiç Değer, Hasar Tutarı ve Kilometre alanlarını eksiksiz doldurunuz."); 
            document.getElementById("deger").focus();
            return; 
        }

        // KM Çarpanı (Simülasyon Mantığı)
        var kmCarpan = 0.90; 
        if (k > 150000) kmCarpan = 0.50; 
        else if (k > 75000) kmCarpan = 0.70;

        // Baz Kayıp
        var bazKayip = (h * 0.70) * kmCarpan;

        // Tavan Kontrolü (Aracın değerinin %20'si limiti)
        var tavan = d * 0.20;
        var nihaiKayip = (bazKayip > tavan) ? tavan : bazKayip;

        document.getElementById("pars-sonuc-alani").style.display = "block";
        document.getElementById("s_sonuc").innerText = formatMoney(nihaiKayip);
        
        document.getElementById("pars-sonuc-alani").scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }
</script>
</body>
</html>