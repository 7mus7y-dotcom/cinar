<?php
defined( 'ABSPATH' ) || exit;

// Stable keys also identify the per-era Media Library overrides.
function cinar_history() {
	$encyclopedia = 'https://turkiyeturizmansiklopedisi.com/cinar-otel';
	return array(
		1958 => array(
			'1958', __( 'Kıyıda bir otel', 'cinar-yesilkoy' ),
			__( 'Yeşilköy sahilinde önce ahşap bir Çınar Oteli vardı. Aynı yerde yükselen yeni otel, Ağustos 1958’de 125 odasıyla ilk konuklarını ağırladı.', 'cinar-yesilkoy' ),
			__( 'İlk yılların fotoğrafları · Art-Sanat, s. 74', 'cinar-yesilkoy' ),
			'https://dergipark.org.tr/tr/download/article-file/773816#page=18',
		),
		1959 => array(
			'1959', __( 'Dünyaya açılan salonlar', 'cinar-yesilkoy' ),
			__( 'Açılışından bir yıl sonra Çınar, Bilderberg Konferansı’na ev sahipliği yaptı. İki yıl sonra bu kez Avrupa Ekonomik İşbirliği Teşkilatı’nın delegeleri aynı otelde buluştu.', 'cinar-yesilkoy' ),
			__( 'Türkiye Turizm Ansiklopedisi', 'cinar-yesilkoy' ), $encyclopedia,
		),
		1960 => array(
			__( '1960’lar – 70’ler', 'cinar-yesilkoy' ), __( 'Yeşilçam’ın kadrajında', 'cinar-yesilkoy' ),
			__( 'Çınar’ı hiç konaklamadan tanıyanlar da vardı. Yeşilçam filmlerinde kimi zaman lobideki bir karşılaşmanın, kimi zaman havuz başında geçen bir yaz gününün fonunda otel görünüyordu.', 'cinar-yesilkoy' ),
			__( 'Türkiye Turizm Ansiklopedisi', 'cinar-yesilkoy' ), $encyclopedia,
		),
		1987 => array(
			'1987', __( 'Gazetede bir büyüme haberi', 'cinar-yesilkoy' ),
			__( '15 Mayıs tarihli Cumhuriyet’in altıncı sayfasında Çınar’dan bir haber vardı. Otelin açılışının üzerinden 29 yıl geçmiş, ikinci bir konaklama binası gündeme gelmişti.', 'cinar-yesilkoy' ),
			__( 'Cumhuriyet · 15 Mayıs 1987', 'cinar-yesilkoy' ), 'https://egazete.cumhuriyet.com.tr/katalog/192/1987/5/15/6',
		),
		2008 => array(
			'2008', __( 'Çınar elli yaşında', 'cinar-yesilkoy' ),
			__( 'Çınar, ellinci yılını mimar Mustafa Toner’in yenilediği iç mekânlarla karşıladı. Açılış yazından bu yana yarım yüzyıl geçmişti.', 'cinar-yesilkoy' ),
			__( 'Turizmin Sesi · 22 Temmuz 2008', 'cinar-yesilkoy' ), 'https://www.turizminsesi.com/haber/efsane-cinar-hotel,-50-yasinda-166.htm',
		),
		2025 => array(
			'2025', __( 'Otele veda', 'cinar-yesilkoy' ),
			__( 'Eylül ayında otel binasının yıkımına başlandı. Yeşilköylüler, sahilde yıllardır görmeye alıştıkları Çınar’a veda ederken anılarını gazetecilerle paylaştı.', 'cinar-yesilkoy' ),
			__( 'Serbestiyet · 24 Eylül 2025', 'cinar-yesilkoy' ), 'https://serbestiyet.com/featured/bilderberg-toplantilarindan-yesilcam-yildizlarina-istanbulun-ikonik-oteli-cinar-66-yillik-seruvenin-ardindan-yikildi-219659/',
		),
		'today' => array(
			__( 'Bugün', 'cinar-yesilkoy' ), __( 'Aynı kıyıda, Çınar', 'cinar-yesilkoy' ),
			__( 'Bir zamanlar otel odalarının pencerelerinden görünen Marmara, bugün Çınar Yeşilköy konut projesinin hikâyesinde yer alıyor.', 'cinar-yesilkoy' ),
			__( 'Mimariyi keşfedin', 'cinar-yesilkoy' ), '#mimari',
		),
	);
}
