// Content shared by Design A's venue pages (About, Restaurant, Tennis Restaurant, Congress,
// Celebrations, Menu of the Day): the classic pages' built-in fallback texts (copied verbatim, so
// both designs say the same thing) and the few new labels these pages need, in all five locales.
// Use with useLocale's ml():  ml(V.openingHours)  ·  ABOUT_FAQ[locale] || ABOUT_FAQ.en

export const V = {
    alsoAtHotel: { en: 'Also at the hotel', mk: 'Исто така во хотелот', sr: 'Takođe u hotelu', tr: 'Otelde ayrıca', sq: 'Gjithashtu në hotel' },
    atAGlance: { en: 'At a glance', mk: 'Накратко', sr: 'Ukratko', tr: 'Bir bakışta', sq: 'Me një vështrim' },
    toCentre: { en: 'to the centre of Skopje', mk: 'до центарот на Скопје', sr: 'do centra Skoplja', tr: 'Üsküp merkezine', sq: 'deri në qendër të Shkupit' },
    checkInFrom: { en: 'Check-in from', mk: 'Пријавување од', sr: 'Prijava od', tr: 'Giriş saati', sq: 'Check-in nga ora' },
    openingHours: { en: 'Opening hours', mk: 'Работно време', sr: 'Radno vreme', tr: 'Çalışma saatleri', sq: 'Orari i punës' },
    hoursAndTables: { en: 'Hours & reservations', mk: 'Работно време и резервации', sr: 'Radno vreme i rezervacije', tr: 'Saatler ve rezervasyon', sq: 'Orari dhe rezervimet' },
    restaurant: { en: 'Restaurant', mk: 'Ресторан', sr: 'Restoran', tr: 'Restoran', sq: 'Restorant' },
    kitchen: { en: 'Kitchen open until', mk: 'Кујната работи до', sr: 'Kuhinja radi do', tr: 'Mutfak açık', sq: 'Kuzhina punon deri' },
    fromKitchen: { en: 'From the kitchen', mk: 'Од кујната', sr: 'Iz kuhinje', tr: 'Mutfaktan', sq: 'Nga kuzhina' },
};

// About: "Our History" fallback (classic About.vue), first paragraph is the lead
export const ABOUT_HISTORY = {
    "en": {
        "lead": "Hotel Aleksandar Palace is one of the most recognizable hotels in Macedonia, set on the right bank of the river Vardar, right next to the city park. Just 3 kilometres from the centre of Skopje, the hotel offers an ideal location for guests who want to be close to the rhythm of the city while enjoying calm and pleasant surroundings.",
        "body": [
            "With its distinctive architecture, elegant ambience and high level of service, Aleksandar Palace is a place where the tradition of hospitality is complemented by modern standards of comfort and luxury.",
            "Its location provides easy access to the most important administrative, cultural and historical landmarks of Skopje. The hotel offers spaces and an ambience adapted to different needs – from a comfortable stay and gastronomic experiences to business meetings, congresses, celebrations and formal events.",
            "With carefully designed spaces, a rich offering and dedication to every detail, Hotel Aleksandar Palace continues to create pleasant and unforgettable experiences for its guests."
        ]
    },
    "mk": {
        "lead": "Хотелот Александар Палас е еден од најпрепознатливите хотели во Македонија, сместен на десниот брег на реката Вардар, веднаш до градскиот парк. На само 3 километри од центарот на Скопје, хотелот нуди идеална локација за гостите кои сакаат да бидат во близина на градскиот ритам, а истовремено да уживаат во мирна и пријатна околина.",
        "body": [
            "Со својата препознатлива архитектура, елегантен амбиент и високо ниво на услуга, Александар Палас претставува место каде што традицијата на гостопримството се надополнува со современи стандарди на удобност и луксуз.",
            "Неговата локација овозможува лесен пристап до најзначајните административни, културни и историски знаменитости на Скопје. Хотелот располага со простор и амбиент прилагодени за различни потреби – од удобен престој и гастрономски искуства, до деловни состаноци, конгреси, прослави и свечени настани.",
            "Со внимателно осмислените простори, богатата понуда и посветеноста на секој детал, Хотел Александар Палас продолжува да создава пријатни и незаборавни искуства за своите гости."
        ]
    },
    "sr": {
        "lead": "Hotel Aleksandar Palas je jedan od najprepoznatljivijih hotela u Makedoniji, smešten na desnoj obali reke Vardar, odmah pored gradskog parka. Na samo 3 kilometra od centra Skoplja, hotel nudi idealnu lokaciju za goste koji žele da budu blizu gradskog ritma, a istovremeno da uživaju u mirnom i prijatnom okruženju.",
        "body": [
            "Sa svojom prepoznatljivom arhitekturom, elegantnim ambijentom i visokim nivoom usluge, Aleksandar Palas predstavlja mesto gde se tradicija gostoprimstva dopunjuje savremenim standardima udobnosti i luksuza.",
            "Njegova lokacija omogućava lak pristup najznačajnijim administrativnim, kulturnim i istorijskim znamenitostima Skoplja. Hotel raspolaže prostorom i ambijentom prilagođenim različitim potrebama – od udobnog boravka i gastronomskih doživljaja, do poslovnih sastanaka, kongresa, proslava i svečanih događaja.",
            "Sa pažljivo osmišljenim prostorima, bogatom ponudom i posvećenošću svakom detalju, Hotel Aleksandar Palas nastavlja da stvara prijatna i nezaboravna iskustva za svoje goste."
        ]
    },
    "tr": {
        "lead": "Aleksandar Palace Oteli, Makedonya'nın en tanınmış otellerinden biri olup, Vardar Nehri'nin sağ kıyısında, şehir parkının hemen yanında yer almaktadır. Üsküp'ün merkezine yalnızca 3 kilometre uzaklıktaki otel, şehrin ritmine yakın olmak isteyen, aynı zamanda sakin ve keyifli bir ortamın tadını çıkarmak isteyen misafirler için ideal bir konum sunar.",
        "body": [
            "Kendine özgü mimarisi, zarif atmosferi ve yüksek hizmet seviyesiyle Aleksandar Palace, misafirperverlik geleneğinin modern konfor ve lüks standartlarıyla birleştiği bir yerdir.",
            "Konumu, Üsküp'ün en önemli idari, kültürel ve tarihi simgelerine kolay erişim sağlar. Otel, farklı ihtiyaçlara uygun mekânlar ve atmosfer sunar – konforlu bir konaklama ve gastronomik deneyimlerden iş toplantılarına, kongrelere, kutlamalara ve resmi etkinliklere kadar.",
            "Özenle tasarlanmış mekânları, zengin sunumu ve her ayrıntıya gösterilen özenle Aleksandar Palace Oteli, misafirleri için keyifli ve unutulmaz deneyimler yaratmaya devam ediyor."
        ]
    },
    "sq": {
        "lead": "Hoteli Aleksandar Palace është një nga hotelet më të njohura në Maqedoni, i vendosur në bregun e djathtë të lumit Vardar, pikërisht pranë parkut të qytetit. Vetëm 3 kilometra nga qendra e Shkupit, hoteli ofron një vendndodhje ideale për mysafirët që duan të jenë pranë ritmit të qytetit, ndërkohë që shijojnë një mjedis të qetë dhe të këndshëm.",
        "body": [
            "Me arkitekturën e tij të veçantë, ambientin elegant dhe nivelin e lartë të shërbimit, Aleksandar Palace përfaqëson një vend ku tradita e mikpritjes plotësohet me standardet moderne të komoditetit dhe luksit.",
            "Vendndodhja e tij mundëson qasje të lehtë në pikat më të rëndësishme administrative, kulturore dhe historike të Shkupit. Hoteli disponon hapësira dhe ambient të përshtatura për nevoja të ndryshme – nga një qëndrim komod dhe përvoja gastronomike, deri te takimet e biznesit, kongreset, festat dhe ngjarjet solemne.",
            "Me hapësirat e menduara me kujdes, ofertën e pasur dhe përkushtimin ndaj çdo detaji, Hoteli Aleksandar Palace vazhdon të krijojë përvoja të këndshme dhe të paharrueshme për mysafirët e tij."
        ]
    }
};

export const ABOUT_AMENITIES = {
    en: [
        {
            title: 'Local Restaurants',
            description: 'Discover the authentic flavors of Skopje, from traditional Macedonian taverns to modern fine dining. Enjoy local specialties such as tavče gravče, grilled meats, fresh salads, and homemade desserts in welcoming restaurants throughout the city.',
            links: [
                { name: 'Skopski Merak', url: 'https://www.google.com/maps/dir/?api=1&destination=Restaurant%20Skopski%20Merak%2CDebarca%20St%2051%2C%201000%2C%20Skopje%201000%2C%20North%20Macedonia' },
                { name: 'Pelister', url: 'https://www.google.com/maps/dir/?api=1&destination=Pelister%2CBoulevard%20Macedonia%2C%20Skopje%201000%2C%20North%20Macedonia' },
                { name: 'Vodenica Mulino', url: 'https://www.google.com/maps/dir/?api=1&destination=Vodenica%20Mulino%2CMitropolit%20Teodosij%20Gologanov%2069%2C%20Skopje%201000%2C%20North%20Macedonia' },
            ]
        },
        {
            title: 'Nature',
            description: 'Escape into nature just minutes from the city center. Visit the breathtaking Matka Canyon Skopje, where you can enjoy hiking, kayaking, boat tours, and spectacular limestone cliffs. For panoramic views over the city, take a walk or cable car up Mount Vodno and experience one of Skopje\'s most beautiful landscapes.',
        },
        {
            title: 'Art & Culture',
            description: 'Skopje blends centuries of history with contemporary creativity. Wander through the historic Old Bazaar, visit the Museum of Contemporary Art Skopje, explore Kale Fortress, and admire the city\'s museums, galleries, and monuments. From Ottoman architecture to modern exhibitions, Skopje offers a rich cultural experience for every visitor.',
            links: [
                { name: 'Museum of Contemporary Art', url: 'https://www.google.com/maps/dir/?api=1&destination=Museum%20of%20Contemporary%20Art%20Skopje%2CSamoilova%2017%2C%20Skopje%201000%2C%20North%20Macedonia' },
            ]
        },
    ],
    mk: [
        {
            title: 'Локални Ресторани',
            description: 'Откријте ги автентичните вкусови на Скопје, од традиционални македонски кафеани до модерни ресторани за фино вечерање. Уживајте во локални специјалитети како тавче гравче, скара, свежи салати и домашни десерти во гостопримливи ресторани низ целиот град.',
            links: [
                { name: 'Skopski Merak', url: 'https://www.google.com/maps/dir/?api=1&destination=Restaurant%20Skopski%20Merak%2CDebarca%20St%2051%2C%201000%2C%20Skopje%201000%2C%20North%20Macedonia' },
                { name: 'Pelister', url: 'https://www.google.com/maps/dir/?api=1&destination=Pelister%2CBoulevard%20Macedonia%2C%20Skopje%201000%2C%20North%20Macedonia' },
                { name: 'Vodenica Mulino', url: 'https://www.google.com/maps/dir/?api=1&destination=Vodenica%20Mulino%2CMitropolit%20Teodosij%20Gologanov%2069%2C%20Skopje%201000%2C%20North%20Macedonia' },
            ]
        },
        {
            title: 'Природа',
            description: 'Побегнете во природата само неколку минути од центарот на градот. Посетете го прекрасниот кањон Матка во Скопје, каде можете да уживате во пешачење, кајак, бродски тури и импресивни варовнички карпи. За панорамски поглед на градот, прошетајте се или качете се со жичница на планината Водно и доживејте еден од најубавите пејзажи во Скопје.',
        },
        {
            title: 'Уметност и Култура',
            description: 'Скопје ги спојува вековите историја со современата креативност. Прошетајте низ историската Стара чаршија, посетете го Музејот на современа уметност Скопје, истражете ја тврдината Кале и восхитете се на музеите, галериите и спомениците на градот. Од отоманска архитектура до модерни изложби, Скопје нуди богато културно искуство за секој посетител.',
            links: [
                { name: 'Museum of Contemporary Art', url: 'https://www.google.com/maps/dir/?api=1&destination=Museum%20of%20Contemporary%20Art%20Skopje%2CSamoilova%2017%2C%20Skopje%201000%2C%20North%20Macedonia' },
            ]
        },
    ],
    sr: [
        {
            title: 'Lokalni Restorani',
            description: 'Otkrijte autentične ukuse Skoplja, od tradicionalnih makedonskih kafana do modernih restorana sa finom kuhinjom. Uživajte u lokalnim specijalitetima kao što su tavče gravče, roštilj, sveže salate i domaći deserti u gostoljubivim restoranima širom grada.',
            links: [
                { name: 'Skopski Merak', url: 'https://www.google.com/maps/dir/?api=1&destination=Restaurant%20Skopski%20Merak%2CDebarca%20St%2051%2C%201000%2C%20Skopje%201000%2C%20North%20Macedonia' },
                { name: 'Pelister', url: 'https://www.google.com/maps/dir/?api=1&destination=Pelister%2CBoulevard%20Macedonia%2C%20Skopje%201000%2C%20North%20Macedonia' },
                { name: 'Vodenica Mulino', url: 'https://www.google.com/maps/dir/?api=1&destination=Vodenica%20Mulino%2CMitropolit%20Teodosij%20Gologanov%2069%2C%20Skopje%201000%2C%20North%20Macedonia' },
            ]
        },
        {
            title: 'Priroda',
            description: 'Pobegnite u prirodu samo nekoliko minuta od centra grada. Posetite prelepi kanjon Matka u Skoplju, gde možete uživati u planinarenju, kajaku, brodskim turama i impresivnim krečnjačkim liticama. Za panoramski pogled na grad, prošetajte ili se popnite žičarom na planinu Vodno i doživite jedan od najlepših pejzaža Skoplja.',
        },
        {
            title: 'Umetnost i Kultura',
            description: 'Skoplje spaja vekovnu istoriju sa savremenom kreativnošću. Prošetajte kroz istorijsku Staru čaršiju, posetite Muzej savremene umetnosti Skoplje, istražite tvrđavu Kale i divite se muzejima, galerijama i spomenicima grada. Od otomanske arhitekture do modernih izložbi, Skoplje nudi bogato kulturno iskustvo za svakog posetioca.',
            links: [
                { name: 'Museum of Contemporary Art', url: 'https://www.google.com/maps/dir/?api=1&destination=Museum%20of%20Contemporary%20Art%20Skopje%2CSamoilova%2017%2C%20Skopje%201000%2C%20North%20Macedonia' },
            ]
        },
    ],
    tr: [
        {
            title: 'Yerel Restoranlar',
            description: 'Geleneksel Makedon meyhanelerinden modern şık restoranlara kadar Üsküp\'ün otantik lezzetlerini keşfedin. Şehir genelindeki misafirperver restoranlarda tavče gravče, ızgara etler, taze salatalar ve ev yapımı tatlılar gibi yöresel lezzetlerin tadını çıkarın.',
            links: [
                { name: 'Skopski Merak', url: 'https://www.google.com/maps/dir/?api=1&destination=Restaurant%20Skopski%20Merak%2CDebarca%20St%2051%2C%201000%2C%20Skopje%201000%2C%20North%20Macedonia' },
                { name: 'Pelister', url: 'https://www.google.com/maps/dir/?api=1&destination=Pelister%2CBoulevard%20Macedonia%2C%20Skopje%201000%2C%20North%20Macedonia' },
                { name: 'Vodenica Mulino', url: 'https://www.google.com/maps/dir/?api=1&destination=Vodenica%20Mulino%2CMitropolit%20Teodosij%20Gologanov%2069%2C%20Skopje%201000%2C%20North%20Macedonia' },
            ]
        },
        {
            title: 'Doğa',
            description: 'Şehir merkezinden sadece birkaç dakika uzaklıkta doğaya kaçış yapın. Yürüyüş, kano ve tekne turlarının yanı sıra etkileyici kireçtaşı kayalıklarıyla nefes kesici Matka Kanyonu\'nu ziyaret edin. Şehrin panoramik manzarası için Vodno Dağı\'na yürüyün veya teleferikle çıkın ve Üsküp\'ün en güzel manzaralarından birini yaşayın.',
        },
        {
            title: 'Sanat ve Kültür',
            description: 'Üsküp, asırlık tarihi çağdaş yaratıcılıkla harmanlıyor. Tarihi Eski Çarşı\'da gezinin, Üsküp Çağdaş Sanatlar Müzesi\'ni ziyaret edin, Kale Kalesi\'ni keşfedin ve şehrin müzelerine, galerilerine ve anıtlarına hayran kalın. Osmanlı mimarisinden modern sergilere kadar Üsküp, her ziyaretçiye zengin bir kültürel deneyim sunar.',
            links: [
                { name: 'Museum of Contemporary Art', url: 'https://www.google.com/maps/dir/?api=1&destination=Museum%20of%20Contemporary%20Art%20Skopje%2CSamoilova%2017%2C%20Skopje%201000%2C%20North%20Macedonia' },
            ]
        },
    ],
    sq: [
        {
            title: 'Restorante Lokale',
            description: 'Zbuloni shijet autentike të Shkupit, nga tavernat tradicionale maqedonase deri te restorantet moderne elegante. Shijoni specialitete lokale si tavče gravče, mish në skarë, sallata të freskëta dhe ëmbëlsira shtëpiake në restorante mikpritëse në të gjithë qytetin.',
            links: [
                { name: 'Skopski Merak', url: 'https://www.google.com/maps/dir/?api=1&destination=Restaurant%20Skopski%20Merak%2CDebarca%20St%2051%2C%201000%2C%20Skopje%201000%2C%20North%20Macedonia' },
                { name: 'Pelister', url: 'https://www.google.com/maps/dir/?api=1&destination=Pelister%2CBoulevard%20Macedonia%2C%20Skopje%201000%2C%20North%20Macedonia' },
                { name: 'Vodenica Mulino', url: 'https://www.google.com/maps/dir/?api=1&destination=Vodenica%20Mulino%2CMitropolit%20Teodosij%20Gologanov%2069%2C%20Skopje%201000%2C%20North%20Macedonia' },
            ]
        },
        {
            title: 'Natyra',
            description: 'Shpëtoni në natyrë vetëm disa minuta larg qendrës së qytetit. Vizitoni kanionin mahnitës Matka të Shkupit, ku mund të shijoni ecje në natyrë, kajak, ture me varkë dhe shkëmbinj gëlqerorë spektakolarë. Për pamje panoramike mbi qytet, ecni ose merrni teleferikun në malin Vodno dhe përjetoni një nga peizazhet më të bukura të Shkupit.',
        },
        {
            title: 'Arti dhe Kultura',
            description: 'Shkupi bashkon shekuj histori me krijimtarinë bashkëkohore. Bredhni nëpër Çarshinë e Vjetër historike, vizitoni Muzeun e Artit Bashkëkohor të Shkupit, eksploroni Kalanë Kale dhe admironi muzetë, galeritë dhe monumentet e qytetit. Nga arkitektura osmane deri te ekspozitat moderne, Shkupi ofron një përvojë të pasur kulturore për çdo vizitor.',
            links: [
                { name: 'Museum of Contemporary Art', url: 'https://www.google.com/maps/dir/?api=1&destination=Museum%20of%20Contemporary%20Art%20Skopje%2CSamoilova%2017%2C%20Skopje%201000%2C%20North%20Macedonia' },
            ]
        },
    ],
};

export const ABOUT_FACILITIES = {
    en: [
        { title: 'Private Parking', description: 'Complimentary private parking is available for all hotel guests, ensuring a convenient and secure stay.' },
        { title: 'High Speed Wifi', description: 'Stay connected with complimentary high-speed WiFi available throughout the hotel and in all rooms.' },
        { title: 'Bar & Restaurant', description: 'Enjoy exquisite dining at our restaurant and unwind at our bar with a selection of fine wines and cocktails.' },
        { title: 'Swimming Pool', description: 'Relax and refresh in our indoor swimming pool, perfect for a rejuvenating swim any time of year.' },
    ],
    mk: [
        { title: 'Приватен Паркинг', description: 'Бесплатен приватен паркинг е достапен за сите гости на хотелот.' },
        { title: 'Брз WiFi', description: 'Останете поврзани со бесплатен брз WiFi достапен низ целиот хотел.' },
        { title: 'Бар и Ресторан', description: 'Уживајте во извонредна храна во нашиот ресторан и опуштете се во нашиот бар.' },
        { title: 'Базен', description: 'Релаксирајте и освежете се во нашиот затворен базен.' },
    ],
    sr: [
        { title: 'Privatni Parking', description: 'Besplatan privatni parking je dostupan svim gostima hotela, obezbeđujući udoban i bezbedan boravak.' },
        { title: 'Brz WiFi', description: 'Ostanite povezani sa besplatnim brzim WiFi-jem dostupnim u celom hotelu i u svim sobama.' },
        { title: 'Bar i Restoran', description: 'Uživajte u izvrsnoj hrani u našem restoranu i opustite se u našem baru uz izbor finih vina i koktela.' },
        { title: 'Bazen', description: 'Opustite se i osvežite u našem zatvorenom bazenu, savršenom za okrepljujuće plivanje u bilo koje doba godine.' },
    ],
    tr: [
        { title: 'Özel Otopark', description: 'Tüm otel misafirlerimiz için ücretsiz özel otopark hizmeti sunulmaktadır, konforlu ve güvenli bir konaklama sağlar.' },
        { title: 'Yüksek Hızlı Wifi', description: 'Otelin her yerinde ve tüm odalarda ücretsiz yüksek hızlı WiFi ile bağlantıda kalın.' },
        { title: 'Bar ve Restoran', description: 'Restoranımızda enfes yemeklerin tadını çıkarın ve barımızda seçkin şarap ve kokteyllerle rahatlayın.' },
        { title: 'Yüzme Havuzu', description: 'Kapalı yüzme havuzumuzda dinlenin ve tazelenin, yılın her döneminde canlandırıcı bir yüzme için idealdir.' },
    ],
    sq: [
        { title: 'Parking Privat', description: 'Parkingu privat falas është i disponueshëm për të gjithë mysafirët e hotelit, duke siguruar një qëndrim të rehatshëm dhe të sigurt.' },
        { title: 'Wifi me Shpejtësi të Lartë', description: 'Qëndroni të lidhur me Wifi falas me shpejtësi të lartë të disponueshëm në të gjithë hotelin dhe në të gjitha dhomat.' },
        { title: 'Bar dhe Restorant', description: 'Shijoni ushqime të shkëlqyera në restorantin tonë dhe relaksohuni në barin tonë me një përzgjedhje verërash dhe koktejesh të shkëlqyera.' },
        { title: 'Pishinë', description: 'Relaksohuni dhe freskohuni në pishinën tonë të mbyllur, ideale për një not rigjenerues në çdo kohë të vitit.' },
    ],
};

export const ABOUT_FAQ = {
    en: [
        { question: 'Cancellation Policy', answer: 'Free cancellation is available up to 48 hours before check-in. Cancellations made within 48 hours of arrival may be subject to a charge equivalent to one night\'s stay. No-shows will be charged the full reservation amount.' },
        { question: 'Payment Methods', answer: 'We accept all major credit cards (Visa, MasterCard, American Express), bank transfers, and cash payments. A valid credit card is required at check-in for incidentals. Full payment can be made upon arrival or departure.' },
        { question: 'Check In / Out Times', answer: 'Check-in time is from 14:00 (2:00 PM). Check-out time is until 11:00 (11:00 AM). Early check-in and late check-out may be available upon request, subject to availability and additional charges.' },
        { question: 'Accessibility', answer: 'Our hotel is fully accessible for guests with disabilities. We offer accessible rooms, ramps, elevators, and accessible parking spaces. Please contact us in advance to arrange any special requirements.' },
    ],
    mk: [
        { question: 'Политика за Откажување', answer: 'Бесплатно откажување е достапно до 48 часа пред пријавување. Откажувањата направени во рок од 48 часа од пристигнувањето може да бидат наплатени еквивалентно на една ноќевање.' },
        { question: 'Начини на Плаќање', answer: 'Прифаќаме сите главни кредитни картички (Visa, MasterCard, American Express), банкарски трансфери и готовински плаќања. Валидна кредитна картичка е потребна при пријавување.' },
        { question: 'Време на Пријавување / Одјавување', answer: 'Времето за пријавување е од 14:00 часот. Времето за одјавување е до 11:00 часот. Рано пријавување и доцно одјавување може да бидат достапни на барање.' },
        { question: 'Пристапност', answer: 'Нашиот хотел е целосно пристапен за гости со попреченост. Нудиме пристапни соби, рампи, лифтови и пристапни паркинг места. Контактирајте нè однапред за посебни барања.' },
    ],
    sr: [
        { question: 'Politika Otkazivanja', answer: 'Besplatno otkazivanje je moguće do 48 sati pre prijave. Otkazivanja izvršena u roku od 48 sati pre dolaska mogu biti naplaćena u iznosu jedne noćenja. Nedolazak bez otkazivanja naplaćuje se u punom iznosu rezervacije.' },
        { question: 'Načini Plaćanja', answer: 'Prihvatamo sve glavne kreditne kartice (Visa, MasterCard, American Express), bankovne transfere i gotovinska plaćanja. Važeća kreditna kartica je potrebna prilikom prijave za dodatne troškove. Puno plaćanje se može izvršiti po dolasku ili odlasku.' },
        { question: 'Vreme Prijave / Odjave', answer: 'Prijava je moguća od 14:00 časova. Odjava je do 11:00 časova. Ranija prijava i kasnija odjava mogu biti dostupne na zahtev, u zavisnosti od raspoloživosti i uz dodatnu naplatu.' },
        { question: 'Pristupačnost', answer: 'Naš hotel je u potpunosti pristupačan gostima sa invaliditetom. Nudimo pristupačne sobe, rampe, liftove i pristupačna parking mesta. Kontaktirajte nas unapred kako biste dogovorili posebne zahteve.' },
    ],
    tr: [
        { question: 'İptal Politikası', answer: 'Giriş yapmadan 48 saat öncesine kadar ücretsiz iptal mümkündür. Varıştan 48 saat içinde yapılan iptallerde bir gecelik konaklama ücreti tahsil edilebilir. Gelmeyen misafirlerden rezervasyonun tam tutarı tahsil edilir.' },
        { question: 'Ödeme Yöntemleri', answer: 'Tüm büyük kredi kartlarını (Visa, MasterCard, American Express), banka havalelerini ve nakit ödemeleri kabul ediyoruz. Giriş sırasında ek masraflar için geçerli bir kredi kartı gereklidir. Tam ödeme varışta veya ayrılışta yapılabilir.' },
        { question: 'Giriş / Çıkış Saatleri', answer: 'Giriş saati 14:00\'ten itibarendir. Çıkış saati 11:00\'e kadardır. Erken giriş ve geç çıkış, müsaitlik durumuna ve ek ücrete tabi olarak talep üzerine sağlanabilir.' },
        { question: 'Erişilebilirlik', answer: 'Otelimiz engelli misafirler için tamamen erişilebilirdir. Erişilebilir odalar, rampalar, asansörler ve erişilebilir otopark alanları sunuyoruz. Özel gereksinimlerinizi düzenlemek için lütfen önceden bizimle iletişime geçin.' },
    ],
    sq: [
        { question: 'Politika e Anulimit', answer: 'Anulimi falas është i mundur deri në 48 orë para check-in. Anulimet e bëra brenda 48 orëve nga mbërritja mund t\'i nënshtrohen një pagese ekuivalente me një natë qëndrimi. Mospërdorimi pa anulim do të faturohet me shumën e plotë të rezervimit.' },
        { question: 'Mënyrat e Pagesës', answer: 'Pranojmë të gjitha kartat kryesore të kreditit (Visa, MasterCard, American Express), transfertat bankare dhe pagesat në para të gatshme. Një kartë krediti e vlefshme kërkohet gjatë check-in për shpenzime shtesë. Pagesa e plotë mund të bëhet në mbërritje ose nisje.' },
        { question: 'Orari i Check-in / Check-out', answer: 'Check-in është nga ora 14:00. Check-out është deri në orën 11:00. Check-in i hershëm dhe check-out i vonuar mund të jenë të disponueshëm sipas kërkesës, në varësi të disponueshmërisë dhe pagesave shtesë.' },
        { question: 'Aksesueshmëria', answer: 'Hoteli ynë është plotësisht i aksesueshëm për mysafirët me aftësi të kufizuara. Ofrojmë dhoma të aksesueshme, rampa, ashensorë dhe vende parkimi të aksesueshme. Ju lutemi na kontaktoni paraprakisht për të organizuar çdo kërkesë të veçantë.' },
    ],
};

// Congress: "Additional Equipment" (classic Congress.vue)
export const CONGRESS_EQUIPMENT = {
    "en": [
        "Infrared simultaneous translation system",
        "Receivers",
        "Microphones in conference system",
        "Wireless microphones",
        "Computers",
        "Computers with internet connection",
        "Analog telephone line/internet",
        "Photocopy machines",
        "Wireless internet",
        "LCD projectors",
        "Telephone / Fax",
        "Screens",
        "Audio Recording",
        "Flip Charts",
        "Audio Equipment",
        "Piano"
    ],
    "mk": [
        "Систем за симултан превод со инфрацрвена технологија",
        "Приемници",
        "Микрофони во конференциски систем",
        "Безжични микрофони",
        "Компјутери",
        "Компјутери со интернет конекција",
        "Аналогна телефонска линија/интернет",
        "Фотокопир апарати",
        "Безжичен интернет",
        "LCD проектори",
        "Телефон / Факс",
        "Екрани",
        "Аудио снимање",
        "Флип чарт табли",
        "Аудио опрема",
        "Пијано"
    ],
    "sr": [
        "Sistem za simultano prevođenje sa infracrvenom tehnologijom",
        "Prijemnici",
        "Mikrofoni u konferencijskom sistemu",
        "Bežični mikrofoni",
        "Računari",
        "Računari sa internet konekcijom",
        "Analogna telefonska linija/internet",
        "Fotokopir aparati",
        "Bežični internet",
        "LCD projektori",
        "Telefon / Faks",
        "Ekrani",
        "Audio snimanje",
        "Flip chart table",
        "Audio oprema",
        "Klavir"
    ],
    "tr": [
        "Kızılötesi simultane çeviri sistemi",
        "Alıcılar",
        "Konferans sistemi mikrofonları",
        "Kablosuz mikrofonlar",
        "Bilgisayarlar",
        "İnternet bağlantılı bilgisayarlar",
        "Analog telefon hattı/internet",
        "Fotokopi makineleri",
        "Kablosuz internet",
        "LCD projektörler",
        "Telefon / Faks",
        "Ekranlar",
        "Ses Kaydı",
        "Flip Şart Tahtaları",
        "Ses Ekipmanı",
        "Piyano"
    ],
    "sq": [
        "Sistem përkthimi simultan me teknologji infra të kuqe",
        "Marrës",
        "Mikrofona në sistemin e konferencës",
        "Mikrofona pa tel",
        "Kompjuterë",
        "Kompjuterë me lidhje interneti",
        "Linjë telefonike analoge/internet",
        "Makina fotokopjimi",
        "Internet pa tel",
        "Projektorë LCD",
        "Telefon / Faks",
        "Ekrane",
        "Regjistrim Audio",
        "Tabela Flip Chart",
        "Pajisje Audio",
        "Piano"
    ]
};

// Menu of the Day: classic's sample menu, shown while no menu categories are active (same as classic)
export const MENU_DEMO = {
    en: [
        {
            title: 'Starters',
            subtitle: 'A dish of your choice from the list below',
            items: [
                { name: 'Marinated Shrimp', description: 'Fresh Shrimp, Olive Oil, Tomato Sauce' },
                { name: 'Avocado & Mango', description: 'Avocado, Mango, Tomatoes' },
                { name: 'Cream of Asparagus', description: 'Asparagus, Potato, Celery, Onion' },
            ],
        },
        {
            title: 'Main Dishes',
            subtitle: 'A dish of your choice from the list below',
            items: [
                { name: 'Prime Rib', description: 'Rib, Rosemary, Black pepper' },
                { name: 'Sriracha Beef', description: 'Beef, Sriracha, Spring onion' },
                { name: 'Soft shell crab', description: 'Crab, Potato, Salad' },
                { name: 'Chicken with Garlic', description: 'Chicken, Cherry tomatoes, Olive oil' },
                { name: 'Turkey Chili', description: 'Turkey, Oregano, Tomato paste' },
            ],
        },
        {
            title: 'Desserts',
            subtitle: 'A dish of your choice from the list below',
            items: [
                { name: 'Chocolate Cupcakes', description: 'Chocolate, Eggs, Vanilla' },
                { name: 'Summer Berry', description: 'Raspberries, Blackberries' },
                { name: 'Coconut Tart', description: 'Blueberries, Graham cracker crumbs' },
            ],
        },
        {
            title: 'Drinks',
            subtitle: 'A dish of your choice from the list below',
            items: [
                { name: 'Glass Red Wine', description: 'Vranec — Macedonia' },
                { name: 'Glass White Wine', description: 'Smederevka — Macedonia' },
                { name: 'Bottle of Beer', description: 'Local craft beer' },
            ],
        },
    ],
    mk: [
        {
            title: 'Предјадења',
            subtitle: 'Јадење по ваш избор од листата подолу',
            items: [
                { name: 'Мариниран Шкампи', description: 'Свежи шкампи, маслиново масло, сос од домати' },
                { name: 'Авокадо и Манго', description: 'Авокадо, манго, домати' },
                { name: 'Крем од Аспарагус', description: 'Аспарагус, компир, целер, кромид' },
            ],
        },
        {
            title: 'Главни јадења',
            subtitle: 'Јадење по ваш избор од листата подолу',
            items: [
                { name: 'Говедско Ребро', description: 'Ребро, рузмарин, црн пипер' },
                { name: 'Шрирача Говедско', description: 'Говедско месо, шрирача, кромид на пролет' },
                { name: 'Мек рак', description: 'Рак, компир, салата' },
                { name: 'Пилешко со Лук', description: 'Пилешко, чери домати, маслиново масло' },
                { name: 'Чили од Мисирка', description: 'Мисирка, оригано, доматна паста' },
            ],
        },
        {
            title: 'Десерти',
            subtitle: 'Јадење по ваш избор од листата подолу',
            items: [
                { name: 'Чоколадни Мафини', description: 'Чоколадо, јајца, ванила' },
                { name: 'Летни Бобинки', description: 'Малини, капини' },
                { name: 'Кокосова Торта', description: 'Боровинки, дробени бисквити' },
            ],
        },
        {
            title: 'Пијалаци',
            subtitle: 'Јадење по ваш избор од листата подолу',
            items: [
                { name: 'Чаша Црвено Вино', description: 'Вранец — Македонија' },
                { name: 'Чаша Бело Вино', description: 'Смедеревка — Македонија' },
                { name: 'Шише Пиво', description: 'Локално занаетчиско пиво' },
            ],
        },
    ],
    sr: [
        {
            title: 'Predjela',
            subtitle: 'Jelo po vašem izboru sa liste ispod',
            items: [
                { name: 'Marinirane Škampe', description: 'Sveže škampe, maslinovo ulje, sos od paradajza' },
                { name: 'Avokado i Mango', description: 'Avokado, mango, paradajz' },
                { name: 'Krem od Šparoge', description: 'Šparoga, krompir, celer, crni luk' },
            ],
        },
        {
            title: 'Glavna Jela',
            subtitle: 'Jelo po vašem izboru sa liste ispod',
            items: [
                { name: 'Goveđe Rebro', description: 'Rebro, ruzmarin, crni biber' },
                { name: 'Šriraća Govedina', description: 'Govedina, šriraća, mladi luk' },
                { name: 'Meka Rakovica', description: 'Rakovica, krompir, salata' },
                { name: 'Piletina sa Belim Lukom', description: 'Piletina, čeri paradajz, maslinovo ulje' },
                { name: 'Ćureći Čili', description: 'Ćuretina, origano, pasta od paradajza' },
            ],
        },
        {
            title: 'Deserti',
            subtitle: 'Jelo po vašem izboru sa liste ispod',
            items: [
                { name: 'Čokoladni Mafini', description: 'Čokolada, jaja, vanila' },
                { name: 'Letnje Bobičasto Voće', description: 'Maline, kupine' },
                { name: 'Kokosova Torta', description: 'Borovnice, mrvice keksa' },
            ],
        },
        {
            title: 'Pića',
            subtitle: 'Jelo po vašem izboru sa liste ispod',
            items: [
                { name: 'Čaša Crnog Vina', description: 'Vranac — Makedonija' },
                { name: 'Čaša Belog Vina', description: 'Smederevka — Makedonija' },
                { name: 'Flaša Piva', description: 'Lokalno zanatsko pivo' },
            ],
        },
    ],
    tr: [
        {
            title: 'Başlangıçlar',
            subtitle: 'Aşağıdaki listeden seçeceğiniz bir yemek',
            items: [
                { name: 'Marine Karides', description: 'Taze karides, zeytinyağı, domates sosu' },
                { name: 'Avokado ve Mango', description: 'Avokado, mango, domates' },
                { name: 'Kuşkonmaz Kreması', description: 'Kuşkonmaz, patates, kereviz, soğan' },
            ],
        },
        {
            title: 'Ana Yemekler',
            subtitle: 'Aşağıdaki listeden seçeceğiniz bir yemek',
            items: [
                { name: 'Prime Rib', description: 'Kaburga, biberiye, karabiber' },
                { name: 'Sriracha Biftek', description: 'Dana eti, sriracha, taze soğan' },
                { name: 'Yumuşak Kabuklu Yengeç', description: 'Yengeç, patates, salata' },
                { name: 'Sarımsaklı Tavuk', description: 'Tavuk, kiraz domates, zeytinyağı' },
                { name: 'Hindi Chili', description: 'Hindi eti, kekik, domates salçası' },
            ],
        },
        {
            title: 'Tatlılar',
            subtitle: 'Aşağıdaki listeden seçeceğiniz bir yemek',
            items: [
                { name: 'Çikolatalı Kek', description: 'Çikolata, yumurta, vanilya' },
                { name: 'Yaz Meyveleri', description: 'Ahududu, böğürtlen' },
                { name: 'Hindistan Cevizli Turta', description: 'Yaban mersini, bisküvi kırıntıları' },
            ],
        },
        {
            title: 'İçecekler',
            subtitle: 'Aşağıdaki listeden seçeceğiniz bir yemek',
            items: [
                { name: 'Bir Kadeh Kırmızı Şarap', description: 'Vranec — Makedonya' },
                { name: 'Bir Kadeh Beyaz Şarap', description: 'Smederevka — Makedonya' },
                { name: 'Şişe Bira', description: 'Yerel el yapımı bira' },
            ],
        },
    ],
    sq: [
        {
            title: 'Antipasta',
            subtitle: 'Një pjatë sipas zgjedhjes suaj nga lista më poshtë',
            items: [
                { name: 'Karkaleca të Marinuar', description: 'Karkaleca të freskët, vaj ulliri, salcë domatesh' },
                { name: 'Avokado dhe Mango', description: 'Avokado, mango, domate' },
                { name: 'Krem Sperzhelle', description: 'Sperzhelle, patate, selino, qepë' },
            ],
        },
        {
            title: 'Pjata Kryesore',
            subtitle: 'Një pjatë sipas zgjedhjes suaj nga lista më poshtë',
            items: [
                { name: 'Brinjë Viçi', description: 'Brinjë, trumzë, piper i zi' },
                { name: 'Viç me Sriracha', description: 'Mish viçi, sriracha, qepë e re' },
                { name: 'Gaforre e Butë', description: 'Gaforre, patate, sallatë' },
                { name: 'Pulë me Hudhër', description: 'Pulë, domate qershie, vaj ulliri' },
                { name: 'Chili Gjeldeti', description: 'Gjeldeti, borzilok origan, pastë domatesh' },
            ],
        },
        {
            title: 'Ëmbëlsira',
            subtitle: 'Një pjatë sipas zgjedhjes suaj nga lista më poshtë',
            items: [
                { name: 'Kek Çokollate', description: 'Çokollatë, vezë, vanilje' },
                { name: 'Fruta Vere', description: 'Mjedra, manaferra' },
                { name: 'Tortë Kokosi', description: 'Boronica, thërrime biskotash' },
            ],
        },
        {
            title: 'Pije',
            subtitle: 'Një pjatë sipas zgjedhjes suaj nga lista më poshtë',
            items: [
                { name: 'Gotë Verë të Kuqe', description: 'Vranec — Maqedoni' },
                { name: 'Gotë Verë të Bardhë', description: 'Smederevka — Maqedoni' },
                { name: 'Shishe Birrë', description: 'Birrë lokale artizanale' },
            ],
        },
    ],
};
