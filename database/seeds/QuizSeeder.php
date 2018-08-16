<?php

use Illuminate\Database\Seeder;

class QuizSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
    	DB::table('languages')->insert([
            [
	            'language' => 'Svenska',
	            'image' => 'svenska.jpg',
	            // 'question_text_plural' => 'frågor',
	            // 'question_text' => 'fråga',
	            // 'correct_text' => 'rätt',
	            // 'of_text' => 'av',
	            // 'explanation_text' => 'förklaring',
	            // 'next_question_text' => 'nästa fråga',
	            // 'time_text' => 'återstående tid',
	        ],
	        [
	            'language' => 'Turkiska',
	            'image' => 'turkiska.png',
	            // 'question_text_plural' => 'sorular',
	            // 'question_text' => 'soru',
	            // 'correct_text' => 'doğru',
	            // 'of_text' => 'arasında',
	            // 'explanation_text' => 'açıklama',
	            // 'next_question_text' => 'sonraki soru',
	            // 'time_text' => 'Kalan süre',
	        ],
        ]);
        DB::table('quiz')->insert([
            [
	            'language_id' => 2,
	            'slug' => 'test1',
	            'title' => 'TÜRKCE EHLIYET SINAV SORULARI SEVIYE (A)',
	            'image' => null,
	            'time' => 3600,
	            'approved' => 50,
	        ],
        ]);
        DB::table('questions')->insert([
        	// Quiz 1
            [
	            'quiz_id' => 1,
	            'question' => 'Kavşakta sağa dönmen gerekir. Bu durumda nasil davranman lazim?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question1.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Bu trafik sinyalina yaklaşıyorsun. Ne yapman lazim?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question2.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Sen B lisansına sahipsin. Bir araba (toplam ağırlığı 1.500 kg) ve bir römork (toplam ağırlığı 2100 kg) birleştiğinde sürebilirmisin?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question3.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Bu tek yönlü bir yolda sürüyorsun ve kavşakta sola dönmen gerekir. Araci nasil yerlestirmelisin?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question4.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Kirmizi arabayi süruyorsun bu caddeye geri girebilirmisin?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question5.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Kavşakta sağa dönmek istiyorsun. Nasıl yapmalısin?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question6.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Bu trafik levhasi ne anlama geliyor?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question7.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Bu ek levha ne anlama geliyor?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question8.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Bu trafik levhasi ne anlama geliyor?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question9.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Hangi noktada sesli uyarı (korna) vermek zorundadırlar?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question10.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Sen yola düz devam edeceksin. Bu durumda nasill davranman gerekir?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question11.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Bisikletçi bir bisiklet yolu üzerinde yolunu kesiyor. Bu kavşakta hangi kural',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question12.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Nasıl en iyi şekilde sürüş zorlugunu azaltabilirsin?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question13.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Bu durumda ne yapmalısin?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question14.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Hangi durumda yol vermelisin?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question15.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Bir kavşak geliyorsun, sağa dönmeyi planliyorsun, bu levhayi göruyorsun, buna göre asagidakilerden hangisi dogrudur?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question16.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Neden özellikle etrafta çocuk olduğunda geri sürmek tehlikelidir?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question17.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Kırmızı arabanın sürücü uygun bir şekilde durmuş mı?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question18.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Sıcak ve güneşli havalarda uzun bir süre sonra yağmur başlar. Ne zaman yol zemini kötü?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question19.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Bu işareti yolda sürüş sırasında göruyorsun, hangi kurallar gerekir?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question20.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Hangi madde veya maddeleri, katalizör temizleyebilir?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question21.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Resimde gösterildiği gibi karşılaşabilirsin. Ortaya çıkabilcek risk durumları önlemek için ne yapmalısin?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question22.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Bu yolda römork takılı ağır kamyon için azami hız nedir?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question23.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Hangi sınır isareti genelikle bir kavşakta yolun sağ tarafında bulunur ?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question24.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Cogu trafik kazalarinin genel sebebi nedir?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question25.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Bu plaka bir binek aracin, normalde hangi süre icnde kontrolün yapilmasi gerekir?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question26.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Sen kavşak üzerinden düz süreceksin, ne yapmalısin?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question27.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Bu levha ne analama geliyor?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question28.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Bu yol levhasi olan kavsakta ne gecerlidir?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question29.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Kavsakta saga döneceksin. Yol levhasina göre yol önceligi vermek mecburimidir?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question30.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Aşağıdaki durumlarin hangisinde görüş mesafesi kısıtlıdir?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question31.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Bu davranışların hangisi defansif / savunmaci sürüşe bir örnektir?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question32.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Bir köpeğe çarptın ve köpek yaralandi, öncelikle ne yapmak zorundasin?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question33.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Ne zaman tam ışık (far) kullanmak gerekir?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question34.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Karşıdan gelen aracin hiz ve mesafesini tahmin etmek en cok ne zaman zordur?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question35.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Ne zaman çocuklar sadece araba kemerini kullanabilir?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question36.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Yeni ehliyet almışsin. Nasıl en iyi şekilde bir kaza durumunu önleyebilirsin?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question37.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'En cok haftanin hangi günlerinde 30 yaşından daha genç kişiler trafik kazalarinda hayatini kaybediyor?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question38.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Hangi durumda bir römork her zaman hafif sayilir?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question39.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Hiz körlüğü özelikle ne zaman bir kazaya neden hızlandırmak için muhtemeldir?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question40.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Sen Landskrona`ya doğru sola döneceksin . Kavşakta kendini nasil konumlandırman / yerlestirmen gerekir?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question41.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Karanlikta araba kuyrugunda sürüyorsun, arkanda rahatsis edecek şekilde bir araba yaklaşıyor, nasil yapman gerekir?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question42.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Traktörler en yüksek hangi hız için tasarlanmıştir?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question43.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Çevre için kötü bir şekilde hangi sürücü-yolcu kombinasyonu araba sürüyor',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question44.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Genç sürücüler trafikte genellikle 50 yaşlarında deneyimli bir sürücünün yaptığından daha yavaş tepki gösterir. Nedeni ne olabilir?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question45.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Normalde bu işaretin oldugu bir kavşakta sollama yapabilirmisin?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question46.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Otoban / Otoyol girişinde ne gecerli?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question47.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Düşünki eğer bu yerlerde karanlıkta bir arabayla karşılaşirsan. Hangi durumda tam ışıgi daha uzun süre kullanabilirsin, yarim ışıga gecmeden.',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question48.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Hangi araçlar bu yansıma işareti (reflex) ile donatılmış olmalıdır?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question49.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Sen demiryolunu geçeceksin. Doğrusu ne?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question50.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Bu levhanin anlami ne?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question51.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Sen yolda araba sürerken bu levhayi görüyorsun. Bu ne anlama geliyor?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question52.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Hangi ışık kombinasyonu kullanmak yasaktır?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question53.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Ne zaman dörtlü (uyari) farları kullanılmalıdır ?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question54.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Aşağıdaki ifadelerden hangisi doğrudur?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question55.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Aracinin kaç yolcu için onaylanmış oldugu hakkında bilgiyi nerede bulabilirsin?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question56.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Park yeri ariyorsun ve bir otobüs durağına yakin bir yer buluyorsun. Işarete ne kadar mesafade park edebilirisin?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question57.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Çevre için kötü olan nedir?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question58.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Ne kadar taşıt araç vergisi ödeyecegini belirleyen nedir?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question59.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'En iyi suda kızaklamayi nasıl önlersin?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question60.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Ne zaman tam ışık kullanmak yasaktır ?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question61.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Direksiyon sistemi icin hangisi doğrudur?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question62.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Hızını 40 km / s `den 80 km / s artırmak durumunda tepki mesafesi ve kinetik enerji (yaşayan güc) hemde fren mesafesi etkilenir. Bu durumda doğru olan nedir?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question63.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Aracınızın freni devre dışıdır. Park freni (el freni) çalışiyorsa araci kullanabilirmisin?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question64.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Hangi durumda geçen trafik yol önceligi bırakmak yükümlülüğü var?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question65.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Eğer B ehliyetiniz varsa hangi araci sürebilirsin?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question66.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Eğer römork takılmış bir araba sürüyorsan yanınızda hangi belgelerin olmasi olması gerekmektedir?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question67.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Durmayi düsünuyorsun, bu durumda ne gerekmektedir?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question68.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Eğer B ehliyetiniz varsa hangi araci sürebilirsin?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question69.png',
	        ],
	        [
	            'quiz_id' => 1,
	            'question' => 'Olasılık öğrenme trafikte nasil bir etki sağlayabilir?',
	            'message' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eveniet qui similique in molestiae quae sit non voluptatem labore odio maxime vitae architecto dolor harum voluptatum totam quasi, odit, illo quisquam.',
	            'image' => 'test1question70.png',
	        ],
        ]);
        DB::table('options')->insert([
        	// Question 1
            [
	            'question_id' => 1,
	            'correct' => 0,
	            'option' => 'Benim isaret vermeme gerek yok',
	        ],
	        [
	            'question_id' => 1,
	            'correct' => 0,
	            'option' => 'Ben soldan gelen trafiğe yol vermek zorundayim',
	        ],
	        [
	            'question_id' => 1,
	            'correct' => 1,
	            'option' => 'Soldan gelen trafik bana yol vermek zorunda',
	        ],
	        // Question 2
            [
	            'question_id' => 2,
	            'correct' => 0,
	            'option' => 'Sert fren yap, birazdan kırmızı ışık olur',
	        ],
	        [
	            'question_id' => 2,
	            'correct' => 1,
	            'option' => 'Sürüşe devam et, yeşil ışık olacak',
	        ],
	        // Question 3
            [
	            'question_id' => 3,
	            'correct' => 0,
	            'option' => 'Evet',
	        ],
	        [
	            'question_id' => 3,
	            'correct' => 1,
	            'option' => 'Hayır',
	        ],
	        // Question 4
            [
	            'question_id' => 4,
	            'correct' => 0,
	            'option' => 'Mümkün olduğunca sağa',
	        ],
	        [
	            'question_id' => 4,
	            'correct' => 1,
	            'option' => 'Mümkün olduğunca sola',
	        ],
	        [
	            'question_id' => 4,
	            'correct' => 0,
	            'option' => 'Yolun ortasina',
	        ],
	        // Question 5
            [
	            'question_id' => 5,
	            'correct' => 0,
	            'option' => 'Evet',
	        ],
	        [
	            'question_id' => 5,
	            'correct' => 1,
	            'option' => 'Hayir',
	        ],
	        // Question 6
            [
	            'question_id' => 6,
	            'correct' => 0,
	            'option' => 'Ben duracagim ve bir yeşil ışık gelene kadar bekleyeceğim',
	        ],
	        [
	            'question_id' => 6,
	            'correct' => 0,
	            'option' => 'Polis isaretine göre düz gitmek gerekir',
	        ],
	        [
	            'question_id' => 6,
	            'correct' => 1,
	            'option' => 'Ben durmadan sağa dönerim',
	        ],
	        // Question 7
            [
	            'question_id' => 7,
	            'correct' => 1,
	            'option' => 'Bisikletçiler ve motorbisiklet geçebilir veya karayolunda çikabilirler',
	        ],
	        [
	            'question_id' => 7,
	            'correct' => 0,
	            'option' => 'Benim sürdügum yolda bir bisiklet yolu olduğunu',
	        ],
	        [
	            'question_id' => 7,
	            'correct' => 0,
	            'option' => 'Bisiklet yolunu geçersem sağ kural geçerlidir',
	        ],
	        // Question 8
	        [
	            'question_id' => 8,
	            'correct' => 0,
	            'option' => 'çocuklar',
	        ],
	        [
	            'question_id' => 8,
	            'correct' => 1,
	            'option' => 'Görme engelli',
	        ],
	        [
	            'question_id' => 8,
	            'correct' => 0,
	            'option' => 'Işitme engelli',
	        ],
            [
	            'question_id' => 8,
	            'correct' => 0,
	            'option' => 'Hareket engelli',
	        ],
	        // Question 9
	        [
	            'question_id' => 9,
	            'correct' => 0,
	            'option' => 'Tek rakamli evlerin bulundugu cadde tarafında park yapmak yazak',
	        ],
	        [
	            'question_id' => 9,
	            'correct' => 1,
	            'option' => 'Tek rakamli tarihlerde park edemezsiniz',
	        ],
	        [
	            'question_id' => 9,
	            'correct' => 0,
	            'option' => 'Cift rakamli ev numarasi olan evlerin bulundugu cadde tarafında park yapmak yazak',
	        ],
            [
	            'question_id' => 9,
	            'correct' => 0,
	            'option' => 'Çift sayılı tarihlerde parkı yapmak yasak',
	        ],
	        // Question 10
	        [
	            'question_id' => 10,
	            'correct' => 0,
	            'option' => 'Mahalle alanı içinde bir sollama yaptığımda',
	        ],
	        [
	            'question_id' => 10,
	            'correct' => 0,
	            'option' => 'Önde kuyrukta duran araçi hızlandırmak için',
	        ],
	        [
	            'question_id' => 10,
	            'correct' => 1,
	            'option' => 'Bir tehlike önlemek için gerekli olduğunda',
	        ],
	        [
	            'question_id' => 10,
	            'correct' => 0,
	            'option' => 'Mahalle alaninin dışında bir sollama yaptığınızda',
	        ],
	        // Question 11
            [
	            'question_id' => 11,
	            'correct' => 1,
	            'option' => 'Hizimi yavaşlatatarak ve gerekirse dururum',
	        ],
	        [
	            'question_id' => 11,
	            'correct' => 0,
	            'option' => 'Sürmeye devam edeceğim',
	        ],
	        // Question 12
            [
	            'question_id' => 12,
	            'correct' => 1,
	            'option' => 'Bu kavşakta sağ kurali gecerli',
	        ],
	        [
	            'question_id' => 12,
	            'correct' => 0,
	            'option' => 'T-kavşaklarda her zaman yol vermek zorunlulugu var',
	        ],
	        // Question 13
            [
	            'question_id' => 13,
	            'correct' => 0,
	            'option' => 'Reaksiyon süremi praktiklestitirim',
	        ],
	        [
	            'question_id' => 13,
	            'correct' => 1,
	            'option' => 'Sürüşümü planlarim ki bol zamanim olsun',
	        ],
	        [
	            'question_id' => 13,
	            'correct' => 0,
	            'option' => 'Her zaman izin verilen hız sinirini tutarim',
	        ],
	        // Question 14
            [
	            'question_id' => 14,
	            'correct' => 1,
	            'option' => 'Polisin arkasında duracagim',
	        ],
	        [
	            'question_id' => 14,
	            'correct' => 0,
	            'option' => 'Sadece hızını azaltacagim',
	        ],
	        [
	            'question_id' => 14,
	            'correct' => 0,
	            'option' => 'Durarak ve arkadan gelen araçların geçmesine izin verecegim',
	        ],
	        // Question 15
            [
	            'question_id' => 15,
	            'correct' => 0,
	            'option' => 'Resim A',
	        ],
	        [
	            'question_id' => 15,
	            'correct' => 1,
	            'option' => 'Resim B',
	        ],
	        [
	            'question_id' => 15,
	            'correct' => 0,
	            'option' => 'Resim C',
	        ],
	        [
	            'question_id' => 15,
	            'correct' => 0,
	            'option' => 'Resim D',
	        ],
	        // Question 16
            [
	            'question_id' => 16,
	            'correct' => 1,
	            'option' => 'Sokakta işim yoksa, farklı bir rota seçmeli',
	        ],
	        [
	            'question_id' => 16,
	            'correct' => 0,
	            'option' => 'Sadece bisiklete bu sokakta izin verilir',
	        ],
	        [
	            'question_id' => 16,
	            'correct' => 0,
	            'option' => 'Bu sokakların sonunda herzaman bir dönüş var',
	        ],
	        [
	            'question_id' => 16,
	            'correct' => 0,
	            'option' => 'Bu sokakta sürmek yasaktır',
	        ],
	        // Question 17
            [
	            'question_id' => 17,
	            'correct' => 0,
	            'option' => 'çocuklara çok fazla baktigimdan diğer trafigi unutma ihtmali var',
	        ],
	        [
	            'question_id' => 17,
	            'correct' => 1,
	            'option' => 'Çocuklar riskleri anlamıyorlar ve aniden arabanın arkasında "gizlenmis" olabilir',
	        ],
	        // Question 18
            [
	            'question_id' => 18,
	            'correct' => 0,
	            'option' => 'Evet, yolcu almak veya yolcu bırakmak için durmuşsa',
	        ],
	        [
	            'question_id' => 18,
	            'correct' => 0,
	            'option' => 'Evet, mal almak veya boşaltmak için durmuşsa',
	        ],
	        [
	            'question_id' => 18,
	            'correct' => 0,
	            'option' => 'Evet, sadece bir işe yetişmek için 5 dakik durmuş ise',
	        ],
	        [
	            'question_id' => 18,
	            'correct' => 1,
	            'option' => 'Hayır, burada durmak yasak',
	        ],
	        // Question 19
            [
	            'question_id' => 19,
	            'correct' => 1,
	            'option' => 'Yağmur yağışin başlangıcında',
	        ],
	        [
	            'question_id' => 19,
	            'correct' => 0,
	            'option' => 'Yağmur durduğunda.',
	        ],
	        [
	            'question_id' => 19,
	            'correct' => 0,
	            'option' => 'Uzun zaman yağmur yağdığında.',
	        ],
	        // Question 20
            [
	            'question_id' => 20,
	            'correct' => 1,
	            'option' => 'Tam çizgi yok oldugu sürece, sollamayi kolaylaştırmak için yol kenarini kullanabilirsiniz',
	        ],
	        [
	            'question_id' => 20,
	            'correct' => 0,
	            'option' => 'Bağlantılı trafik her zaman yol hakkına sahiptir',
	        ],
	        [
	            'question_id' => 20,
	            'correct' => 0,
	            'option' => 'Bu yolda karşıdan gelen traffik olmaz',
	        ],
	        [
	            'question_id' => 20,
	            'correct' => 0,
	            'option' => 'Bu işaretin oldugu yollarda hiz herzaman 110 km / s',
	        ],
	        // Question 21
            [
	            'question_id' => 21,
	            'correct' => 1,
	            'option' => 'Karbonmonoksit ve hidrokarbon',
	        ],
	        [
	            'question_id' => 21,
	            'correct' => 0,
	            'option' => 'Tüm zararlı egzoz gazlari',
	        ],
	        [
	            'question_id' => 21,
	            'correct' => 0,
	            'option' => 'Karbon',
	        ],
	        // Question 22
            [
	            'question_id' => 22,
	            'correct' => 1,
	            'option' => 'Hemen yol kenarina cevirim, sert bir fren tutarak dururum',
	        ],
	        [
	            'question_id' => 22,
	            'correct' => 0,
	            'option' => 'Oldugum durumda /yerde sert fren tutarim',
	        ],
	        [
	            'question_id' => 22,
	            'correct' => 0,
	            'option' => 'Ben devam ederim karşıdan gelen araba sürücüsü durumu çözer',
	        ],
	        [
	            'question_id' => 22,
	            'correct' => 0,
	            'option' => 'Bekleyerek herhangi bir şey yapmadan önce mutlaka karşıdan gelen arabanin ne yapacigina bagli hareket ederim',
	        ],
	        // Question 23
            [
	            'question_id' => 23,
	            'correct' => 0,
	            'option' => '70 km/s',
	        ],
	        [
	            'question_id' => 23,
	            'correct' => 1,
	            'option' => '80 km/s',
	        ],
	        [
	            'question_id' => 23,
	            'correct' => 0,
	            'option' => '90 km/s',
	        ],
	        [
	            'question_id' => 23,
	            'correct' => 0,
	            'option' => '100 km/s',
	        ],
	        // Question 24
            [
	            'question_id' => 24,
	            'correct' => 0,
	            'option' => 'Resim A',
	        ],
	        [
	            'question_id' => 24,
	            'correct' => 1,
	            'option' => 'Resim B',
	        ],
	        [
	            'question_id' => 24,
	            'correct' => 0,
	            'option' => 'Resim C',
	        ],
	        // Question 25
            [
	            'question_id' => 25,
	            'correct' => 0,
	            'option' => 'Araç donanımları',
	        ],
	        [
	            'question_id' => 25,
	            'correct' => 1,
	            'option' => 'Sürücü sürüş tarzı',
	        ],
	        [
	            'question_id' => 25,
	            'correct' => 0,
	            'option' => 'Yol durumu',
	        ],
	        // Question 26
            [
	            'question_id' => 26,
	            'correct' => 0,
	            'option' => '1 Mart - 31 Temmuz',
	        ],
	        [
	            'question_id' => 26,
	            'correct' => 1,
	            'option' => '1 Mayıs-30 Eylül',
	        ],
	        [
	            'question_id' => 26,
	            'correct' => 0,
	            'option' => '1 Temmuz-30 Kasım',
	        ],
	        [
	            'question_id' => 26,
	            'correct' => 0,
	            'option' => '1 Ağustos-31 Aralık',
	        ],
	        // Question 27
            [
	            'question_id' => 27,
	            'correct' => 0,
	            'option' => 'Acele geçerim',
	        ],
	        [
	            'question_id' => 27,
	            'correct' => 0,
	            'option' => 'Ben büyük bir yolda sürüyorum onun için öncelilk benim, ben sürerim',
	        ],
	        [
	            'question_id' => 27,
	            'correct' => 0,
	            'option' => 'Ben mevcut trafik kurralina uymak zorundayim, durmaliyim',
	        ],
	        [
	            'question_id' => 27,
	            'correct' => 1,
	            'option' => 'Ben yol vermeyi düşündügumu hızınmi düşürerek açıkça gösteririm',
	        ],
	        // Question 28
            [
	            'question_id' => 28,
	            'correct' => 0,
	            'option' => 'Tek rakamli ev numaralarinin oldugu cadde tarafinda park etmek yasaktir',
	        ],
	        [
	            'question_id' => 28,
	            'correct' => 1,
	            'option' => 'Tek rakamli tarihlerde park etmek yasaktir',
	        ],
	        [
	            'question_id' => 28,
	            'correct' => 0,
	            'option' => 'Cift rakamli ev numaralarinin oldugu cadde tarafinda park etmek yasaktir',
	        ],
	        [
	            'question_id' => 28,
	            'correct' => 0,
	            'option' => 'Cift rakamli tarihlerde park etmek yasaktir',
	        ],
	        // Question 29
            [
	            'question_id' => 29,
	            'correct' => 1,
	            'option' => 'Herkesin durmasi gerekir ve sonra birbirine anlayis göstererek yola devam etmek gerekir',
	        ],
	        [
	            'question_id' => 29,
	            'correct' => 0,
	            'option' => 'Herkesin durmasi gerekir ve sonnra sagkurali gecerlidir',
	        ],
	        [
	            'question_id' => 29,
	            'correct' => 0,
	            'option' => 'Herkesin durmasi gerekir ve sonra kücük yolda olan digerine yol hakki vermelidir',
	        ],
	        // Question 30
            [
	            'question_id' => 30,
	            'correct' => 0,
	            'option' => 'Evet, dönmeden önce yol önceligi vermem lazim',
	        ],
	        [
	            'question_id' => 30,
	            'correct' => 1,
	            'option' => 'Hayir, cünkü trafik isigi yesil gösteriyor',
	        ],
	        // Question 31
            [
	            'question_id' => 31,
	            'correct' => 1,
	            'option' => 'Karli havada tam far yaktginda',
	        ],
	        [
	            'question_id' => 31,
	            'correct' => 0,
	            'option' => 'Sıcak bir yaz günü düz toprakli yolda',
	        ],
	        [
	            'question_id' => 31,
	            'correct' => 0,
	            'option' => 'Karanlıkta tam fari çalıştırdığımda',
	        ],
	        [
	            'question_id' => 31,
	            'correct' => 0,
	            'option' => 'Karanlıkta yarim fari çalıştırdığımda',
	        ],
	        // Question 32
            [
	            'question_id' => 32,
	            'correct' => 0,
	            'option' => 'Arabayi her zaman bakimli ve iyi durumda tutmak',
	        ],
	        [
	            'question_id' => 32,
	            'correct' => 1,
	            'option' => 'Düşük hızda kırmızı trafik ışığına yaklaşmak',
	        ],
	        [
	            'question_id' => 32,
	            'correct' => 0,
	            'option' => 'Daima yavaş sürmek',
	        ],
	        // Question 33
            [
	            'question_id' => 33,
	            'correct' => 1,
	            'option' => 'Köpek sahibi veya polise başvurun',
	        ],
	        [
	            'question_id' => 33,
	            'correct' => 0,
	            'option' => 'Bir veterinere ulaşın',
	        ],
	        [
	            'question_id' => 33,
	            'correct' => 0,
	            'option' => 'kaza yerini işaretleyin',
	        ],
	        // Question 34
            [
	            'question_id' => 34,
	            'correct' => 1,
	            'option' => 'Sokak aydinlatmasi zayif olan bir kentsel alanda sürdüğümde',
	        ],
	        [
	            'question_id' => 34,
	            'correct' => 0,
	            'option' => 'Yoğun siste sürdüğüm zaman',
	        ],
	        [
	            'question_id' => 34,
	            'correct' => 0,
	            'option' => 'Gün ışığında sürdüğümde',
	        ],
	        [
	            'question_id' => 34,
	            'correct' => 0,
	            'option' => 'Başka bir arabanın arkasında sürdüğümde',
	        ],
	        // Question 35
            [
	            'question_id' => 35,
	            'correct' => 1,
	            'option' => 'Gündüz düz bir yolda sürerken',
	        ],
	        [
	            'question_id' => 35,
	            'correct' => 0,
	            'option' => 'Gündüz acik görüşlü bir virajda sürerken',
	        ],
	        [
	            'question_id' => 35,
	            'correct' => 0,
	            'option' => 'Düz bir yolda karanlıkta sürerken',
	        ],
	        [
	            'question_id' => 35,
	            'correct' => 0,
	            'option' => 'Karanlikta acik görüşlü bir virajda sürerken',
	        ],
	        // Question 36
            [
	            'question_id' => 36,
	            'correct' => 0,
	            'option' => '7 yili tamamladıklarinda',
	        ],
	        [
	            'question_id' => 36,
	            'correct' => 0,
	            'option' => '70 kg olduklarinda',
	        ],
	        [
	            'question_id' => 36,
	            'correct' => 1,
	            'option' => 'En az 135 cm olduklarinda',
	        ],
	        // Question 37
            [
	            'question_id' => 37,
	            'correct' => 0,
	            'option' => 'Yoğun trafikte sürerim zor durumlarda praktik yaparim',
	        ],
	        [
	            'question_id' => 37,
	            'correct' => 0,
	            'option' => 'Her zaman yavaş sürerim',
	        ],
	        [
	            'question_id' => 37,
	            'correct' => 1,
	            'option' => 'Geniş güvenlik marjları ile sürerim',
	        ],
	        [
	            'question_id' => 37,
	            'correct' => 0,
	            'option' => 'Genellikle freni kullanirim',
	        ],
	        // Question 38
            [
	            'question_id' => 38,
	            'correct' => 0,
	            'option' => 'Pazartesi, Salı ve Çarşamba',
	        ],
	        [
	            'question_id' => 38,
	            'correct' => 0,
	            'option' => 'Salı, Çarşamba ve Perşembe',
	        ],
	        [
	            'question_id' => 38,
	            'correct' => 1,
	            'option' => 'Cuma, Cumartesi ve Pazar',
	        ],
	        // Question 39
            [
	            'question_id' => 39,
	            'correct' => 0,
	            'option' => 'Römorkun toplam ağırlığı aracın yüksüz ağırlığında daha az olduğunda.',
	        ],
	        [
	            'question_id' => 39,
	            'correct' => 0,
	            'option' => 'Römorkun yüksüz ağırlığı 750 kg veya daha az olduğunda.',
	        ],
	        [
	            'question_id' => 39,
	            'correct' => 1,
	            'option' => 'Römorkun toplam ağırlığı 750 kg veya daha az olduğunda.',
	        ],
	        // Question 40
            [
	            'question_id' => 40,
	            'correct' => 1,
	            'option' => 'Bir otoban çıkışında',
	        ],
	        [
	            'question_id' => 40,
	            'correct' => 0,
	            'option' => 'Bir otoban girişinde',
	        ],
	        [
	            'question_id' => 40,
	            'correct' => 0,
	            'option' => 'Karanlıkta sürerken',
	        ],
	        [
	            'question_id' => 40,
	            'correct' => 0,
	            'option' => 'Parlak güneş ışığı altında sürerken',
	        ],
	        // Question 41
            [
	            'question_id' => 41,
	            'correct' => 0,
	            'option' => 'youlun en soluna',
	        ],
	        [
	            'question_id' => 41,
	            'correct' => 1,
	            'option' => 'Yolun ortasina',
	        ],
	        [
	            'question_id' => 41,
	            'correct' => 0,
	            'option' => 'Yolun en sağina',
	        ],
	        // Question 42
            [
	            'question_id' => 42,
	            'correct' => 1,
	            'option' => 'Önümdeki arabaya mesafeyi artırırim',
	        ],
	        [
	            'question_id' => 42,
	            'correct' => 0,
	            'option' => 'Sollamayi kolaylaştırmak için yol kenarına sürerim',
	        ],
	        [
	            'question_id' => 42,
	            'correct' => 0,
	            'option' => 'Önümdeki arabaya mesafeyi azaltirim, böylece arkadaki araba mesafesini büyütürum.',
	        ],
	        // Question 43
            [
	            'question_id' => 43,
	            'correct' => 0,
	            'option' => '20 km/s',
	        ],
	        [
	            'question_id' => 43,
	            'correct' => 0,
	            'option' => '30 km/s',
	        ],
	        [
	            'question_id' => 43,
	            'correct' => 1,
	            'option' => '40 km/s',
	        ],
	        [
	            'question_id' => 43,
	            'correct' => 0,
	            'option' => '50 km/s',
	        ],
	        // Question 44
            [
	            'question_id' => 44,
	            'correct' => 0,
	            'option' => 'Arabadaki herkes genç kadınlar kadın',
	        ],
	        [
	            'question_id' => 44,
	            'correct' => 0,
	            'option' => 'Sürücü orta yaşlı bir adam ve yolcular',
	        ],
	        [
	            'question_id' => 44,
	            'correct' => 0,
	            'option' => 'Sürücü orta yaşlı bir kadın ve yolcular erkek',
	        ],
	        [
	            'question_id' => 44,
	            'correct' => 1,
	            'option' => 'Arabadaki herkes genç erkekler',
	        ],
	        // Question 45
            [
	            'question_id' => 45,
	            'correct' => 0,
	            'option' => 'Çoğu genç sürücüler kendilerinden emin değiler',
	        ],
	        [
	            'question_id' => 45,
	            'correct' => 1,
	            'option' => 'Çoğu deneyimli sürücüler, beklenmedik bir şey olabilir diye daha hazırlıklılar',
	        ],
	        [
	            'question_id' => 45,
	            'correct' => 0,
	            'option' => 'Çoğu deneyimli sürücüler daha yavaş sürüyorlar',
	        ],
	        // Question 46
            [
	            'question_id' => 46,
	            'correct' => 0,
	            'option' => 'Evet, eğer güvenli ise yapılabilir',
	        ],
	        [
	            'question_id' => 46,
	            'correct' => 1,
	            'option' => 'Hayır, sollama yasak',
	        ],
	        // Question 47
            [
	            'question_id' => 47,
	            'correct' => 0,
	            'option' => 'Özel bir kural yoktur',
	        ],
	        [
	            'question_id' => 47,
	            'correct' => 0,
	            'option' => 'Benim özel bir şey yapmama gerek yoktur, Otobana girmek isteyen arabalar uyum sağlamak zorundadırlar',
	        ],
	        [
	            'question_id' => 47,
	            'correct' => 1,
	            'option' => 'Otobana girmek isteyen arabalara kolaylık sağlamakla borçluyum',
	        ],
	        [
	            'question_id' => 47,
	            'correct' => 0,
	            'option' => 'Ben her zaman sol şeritte değiştirmek zorunda kalıyorum',
	        ],
	        // Question 48
            [
	            'question_id' => 48,
	            'correct' => 1,
	            'option' => 'Bir sol virajda (dönemec)',
	        ],
	        [
	            'question_id' => 48,
	            'correct' => 0,
	            'option' => 'Bir sag virajda (dönemec)',
	        ],
	        [
	            'question_id' => 48,
	            'correct' => 0,
	            'option' => 'Düz bir yolda',
	        ],
	        // Question 49
            [
	            'question_id' => 49,
	            'correct' => 1,
	            'option' => 'Toplam ağırlığı 3,5 tondan fazla olan kamyonlar',
	        ],
	        [
	            'question_id' => 49,
	            'correct' => 0,
	            'option' => 'Tüm kamyonlar',
	        ],
	        [
	            'question_id' => 49,
	            'correct' => 0,
	            'option' => 'Toplam ağırlığı 3,5 tonu aşan römorklar',
	        ],
	        [
	            'question_id' => 49,
	            'correct' => 0,
	            'option' => 'Tüm römorklar',
	        ],
	        // Question 50
            [
	            'question_id' => 50,
	            'correct' => 1,
	            'option' => 'Sinyale rağmen dikkatli olamliyim.',
	        ],
	        [
	            'question_id' => 50,
	            'correct' => 0,
	            'option' => 'Sinyal hazır olduğunu gösteriyor.',
	        ],
	        [
	            'question_id' => 50,
	            'correct' => 0,
	            'option' => 'Barlar olduğundan risk olmadan geçebilirim.',
	        ],
	        [
	            'question_id' => 50,
	            'correct' => 0,
	            'option' => 'Her zaman durmaliyim.',
	        ],
	        // Question 51
            [
	            'question_id' => 51,
	            'correct' => 0,
	            'option' => 'Ağır vasıta yasağı',
	        ],
	        [
	            'question_id' => 51,
	            'correct' => 1,
	            'option' => 'Tehlikeli malların taşınması yasaği',
	        ],
	        [
	            'question_id' => 51,
	            'correct' => 0,
	            'option' => 'Römorklu kamyon yasağı',
	        ],
	        // Question 52
            [
	            'question_id' => 52,
	            'correct' => 0,
	            'option' => 'Sol şeritteki trafigin her zaman önceliği vardır',
	        ],
	        [
	            'question_id' => 52,
	            'correct' => 1,
	            'option' => 'Yoğun trafikte cark dişi princibini kullanirim',
	        ],
	        [
	            'question_id' => 52,
	            'correct' => 0,
	            'option' => 'Levha yol calismasi olduğunu gösteriyor',
	        ],
	        [
	            'question_id' => 52,
	            'correct' => 0,
	            'option' => 'Levhanin rengi geçici bir yol olduğunu gösterir',
	        ],
	        // Question 53
            [
	            'question_id' => 53,
	            'correct' => 0,
	            'option' => 'Kısa farlar ve park lambaları',
	        ],
	        [
	            'question_id' => 53,
	            'correct' => 1,
	            'option' => 'Kısa farlar ve sis farları',
	        ],
	        [
	            'question_id' => 53,
	            'correct' => 0,
	            'option' => 'Tam far ve park lambası',
	        ],
	        [
	            'question_id' => 53,
	            'correct' => 0,
	            'option' => 'Tam far ve sis farları',
	        ],
	        // Question 54
            [
	            'question_id' => 54,
	            'correct' => 1,
	            'option' => 'Araba arizali durumda ise ve diğer yol kullanıcıları için bir tehlike teşkil ediyorsa',
	        ],
	        [
	            'question_id' => 54,
	            'correct' => 0,
	            'option' => 'Kavşaga 10 metre içinde indirme- bindirme yaparken',
	        ],
	        [
	            'question_id' => 54,
	            'correct' => 0,
	            'option' => 'Bir tepede hemen sonra indirme- bindirme yaparken',
	        ],
	        [
	            'question_id' => 54,
	            'correct' => 0,
	            'option' => 'Mustakil bir evin önünde park ederken',
	        ],
	        // Question 55
            [
	            'question_id' => 55,
	            'correct' => 1,
	            'option' => 'Bir sandalye üzerinde durmak ve yere düz aşağı düşmek 15-20 km /s yaşayan güce karşılık gelir',
	        ],
	        [
	            'question_id' => 55,
	            'correct' => 0,
	            'option' => 'Viraj alırken yaşayan güc büyük bir etkiye sahiptir',
	        ],
	        [
	            'question_id' => 55,
	            'correct' => 0,
	            'option' => 'Yaşayan gücün çarpışmalarda hiçbir anlamı yoktur',
	        ],
	        // Question 56
            [
	            'question_id' => 56,
	            'correct' => 1,
	            'option' => 'Tescil belgesinde (ruhsat)',
	        ],
	        [
	            'question_id' => 56,
	            'correct' => 0,
	            'option' => 'Muayene raporunda',
	        ],
	        [
	            'question_id' => 56,
	            'correct' => 0,
	            'option' => 'Sigorta belgesinde',
	        ],
	        [
	            'question_id' => 56,
	            'correct' => 0,
	            'option' => 'Kullanım kılavuzunda',
	        ],
	        // Question 57
            [
	            'question_id' => 57,
	            'correct' => 0,
	            'option' => 'Levhadan 12 m önce ve 12 m sonra',
	        ],
	        [
	            'question_id' => 57,
	            'correct' => 0,
	            'option' => 'Levhadan 20 m önce ve 20 m sonra',
	        ],
	        [
	            'question_id' => 57,
	            'correct' => 1,
	            'option' => 'Levhadan 20 önce ve 5 m sonra',
	        ],
	        [
	            'question_id' => 57,
	            'correct' => 0,
	            'option' => 'Levhadan 12 m önce ve 7 m sonra',
	        ],
	        // Question 58
            [
	            'question_id' => 58,
	            'correct' => 1,
	            'option' => 'Acik klima ile sürmek',
	        ],
	        [
	            'question_id' => 58,
	            'correct' => 0,
	            'option' => 'Yüksek viteste sürmek',
	        ],
	        [
	            'question_id' => 58,
	            'correct' => 0,
	            'option' => 'Yüksek basincli lastiklerle sürmek',
	        ],
	        // Question 59
            [
	            'question_id' => 59,
	            'correct' => 1,
	            'option' => 'Karbondioksit miktari',
	        ],
	        [
	            'question_id' => 59,
	            'correct' => 0,
	            'option' => 'Toplam ağırlık',
	        ],
	        [
	            'question_id' => 59,
	            'correct' => 0,
	            'option' => 'yüksüz ağırlık',
	        ],
	        // Question 60
            [
	            'question_id' => 60,
	            'correct' => 1,
	            'option' => 'Düşük hızda sürmekle',
	        ],
	        [
	            'question_id' => 60,
	            'correct' => 0,
	            'option' => 'Geniş lastiklerle sürmekle',
	        ],
	        [
	            'question_id' => 60,
	            'correct' => 0,
	            'option' => 'Yol kenarina sürerek',
	        ],
	        [
	            'question_id' => 60,
	            'correct' => 0,
	            'option' => 'En az 3 mm diş derinliği olan lastikler ile sürerek',
	        ],
	        // Question 61
            [
	            'question_id' => 61,
	            'correct' => 0,
	            'option' => 'Ben sollama yaptığımda',
	        ],
	        [
	            'question_id' => 61,
	            'correct' => 1,
	            'option' => 'Yaklaşmakta olan bir trene parlama riski olduğunda.',
	        ],
	        [
	            'question_id' => 61,
	            'correct' => 0,
	            'option' => 'Sokak lambaları düsuk bir kentsel alanda karanlıkta sürdügumde.',
	        ],
	        // Question 62
            [
	            'question_id' => 62,
	            'correct' => 0,
	            'option' => 'Motor kapalıyken hidrolik direksiyonlu bir otomobilde faaliyet olamaz',
	        ],
	        [
	            'question_id' => 62,
	            'correct' => 1,
	            'option' => 'Ben dönus yapigimda direksiyondaki titreşme varsa,muhtemelen servo sistemi içinde hava veya kir var',
	        ],
	        [
	            'question_id' => 62,
	            'correct' => 0,
	            'option' => 'Direksiyonda titreşim varsa hidrolik direksiyon sıvı seviyesi düşük oldugundandir.',
	        ],
	        // Question 63
            [
	            'question_id' => 63,
	            'correct' => 0,
	            'option' => 'Kinetik enerji (yasayan güc) iki katına cikar',
	        ],
	        [
	            'question_id' => 63,
	            'correct' => 0,
	            'option' => 'Reaksiyon mesafesi değişmez',
	        ],
	        [
	            'question_id' => 63,
	            'correct' => 0,
	            'option' => 'Reaksiyon mesafesi dört kat daha uzun olur',
	        ],
	        [
	            'question_id' => 63,
	            'correct' => 1,
	            'option' => 'Frenleme mesafesi dört kat daha uzun olacak ve kinetik enerji dört kat daha büyüktür',
	        ],
	        // Question 64
            [
	            'question_id' => 64,
	            'correct' => 1,
	            'option' => 'Hayır, bir kurtarma şirketinden cekici kiralamak gerekir',
	        ],
	        [
	            'question_id' => 64,
	            'correct' => 0,
	            'option' => 'Evet, ama sadece yakın tamirhaneye kadar',
	        ],
	        [
	            'question_id' => 64,
	            'correct' => 0,
	            'option' => 'Hayır, ben arabayı baska bir arabayla çekmem gerekir',
	        ],
	        [
	            'question_id' => 64,
	            'correct' => 0,
	            'option' => 'Evet, ama sadece yürüme hızında sürebilirim',
	        ],
	        // Question 65
            [
	            'question_id' => 65,
	            'correct' => 0,
	            'option' => 'Resim A',
	        ],
	        [
	            'question_id' => 65,
	            'correct' => 0,
	            'option' => 'Resim B',
	        ],
	        [
	            'question_id' => 65,
	            'correct' => 1,
	            'option' => 'Resim C',
	        ],
	        [
	            'question_id' => 65,
	            'correct' => 0,
	            'option' => 'Resim D',
	        ],
	        // Question 66
            [
	            'question_id' => 66,
	            'correct' => 0,
	            'option' => 'Toplam ağırlığı 3.1 ton olan kamyon',
	        ],
	        [
	            'question_id' => 66,
	            'correct' => 0,
	            'option' => 'Sepetli motosiklet',
	        ],
	        [
	            'question_id' => 66,
	            'correct' => 1,
	            'option' => 'Toplam ağırlığı 3.1 ton olan otobüs',
	        ],
	        [
	            'question_id' => 66,
	            'correct' => 0,
	            'option' => 'Ağır bir römorku oalan bir araba',
	        ],
	        // Question 67
            [
	            'question_id' => 67,
	            'correct' => 0,
	            'option' => 'Ehliyet ve ruhsat',
	        ],
	        [
	            'question_id' => 67,
	            'correct' => 0,
	            'option' => 'Sigorta belgesi',
	        ],
	        [
	            'question_id' => 67,
	            'correct' => 0,
	            'option' => 'Muayne belgesi',
	        ],
	        [
	            'question_id' => 67,
	            'correct' => 1,
	            'option' => 'Ehliyet',
	        ],
	        // Question 68
            [
	            'question_id' => 68,
	            'correct' => 0,
	            'option' => 'Durmamak gerekmektedir',
	        ],
	        [
	            'question_id' => 68,
	            'correct' => 1,
	            'option' => 'Araba ve tam cizgi hattı arasında en az üç metre ise durabilirim',
	        ],
	        [
	            'question_id' => 68,
	            'correct' => 0,
	            'option' => 'Tam cigi hattina bakılmaksızın durabilirim',
	        ],
	        // Question 69
            [
	            'question_id' => 69,
	            'correct' => 1,
	            'option' => 'Traktör ve hafif ticari araba',
	        ],
	        [
	            'question_id' => 69,
	            'correct' => 0,
	            'option' => 'Hafif ve ağır motosiklet',
	        ],
	        [
	            'question_id' => 69,
	            'correct' => 0,
	            'option' => 'Ağırlığı ne olursa olsun römorklar',
	        ],
	        [
	            'question_id' => 69,
	            'correct' => 0,
	            'option' => 'Ağırlığı 3,5 tondan fazla olan toplam kamyonlar',
	        ],
	        // Question 70
            [
	            'question_id' => 70,
	            'correct' => 0,
	            'option' => 'Ben görüşün iyi ve nadiren araç gecen kavşaklarda yavaş sürerim',
	        ],
	        [
	            'question_id' => 70,
	            'correct' => 1,
	            'option' => 'Ben görüşün kötü ve nadiren araç gecen kavşaklarda hizli sürerim',
	        ],
	        [
	            'question_id' => 70,
	            'correct' => 0,
	            'option' => 'Ben görüşün kötü ve sık sık araç gecen kavşaklarda hizli sürerim',
	        ],
        ]);
    }
}
