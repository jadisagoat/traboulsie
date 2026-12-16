<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/*
| The guides (yoursite/guides, yoursite/guides/address and the same under yoursite/ar/).
| Articles that answer what customers search for before they buy.
|
|	'address' => array(
|		'date'   => day it was written (YYYY-MM-DD)
|		'sector' => the sector page linked at the end (an address of config/sectors.php)
|		'en' / 'ar' => title + description (Google), h1, lead, sections: array(heading, paragraphs, list)
|	)
| A new guide only needs a block here: it appears in the list, in the footer and in sitemap.xml.
*/
$config['guides'] = array(

	'restaurant-kitchen-checklist' => array(
		'date' => '2026-11-19',
		'sector' => 'restaurant',
		'en' => array(
			'title' => 'How to Equip a Restaurant Kitchen in Lebanon: Complete Checklist | Traboulsi Est.',
			'description' => 'A practical checklist for opening a restaurant in Lebanon: the kitchen zones, the equipment each one needs, gas and electricity, ventilation and the mistakes to avoid.',
			'h1' => 'How to equip a restaurant kitchen in Lebanon: the complete checklist',
			'lead' => 'Before you buy a single machine, decide the menu, the number of meals and the flow of the kitchen. This checklist follows the order we use when we plan a kitchen for a customer.',
			'sections' => array(
				array('1. Start from the menu and the volume', array('The equipment follows the menu, not the other way round. A grill restaurant, a pizzeria and a snack shop need three different kitchens. Write down what you will serve, how many meals at the busiest hour, and how many people will work in the kitchen. These three numbers decide the size of the cooking line and of the refrigeration.'), array()),
				array('2. Divide the kitchen into zones', array('A kitchen that works is one where food moves in one direction and clean never crosses dirty.'), array(
					'Receiving and storage: cold room or upright fridges, freezer, dry shelving',
					'Preparation: stainless-steel tables, sinks, vegetable cutter, meat mincer, mixer',
					'Cooking: stoves, griddle, fryer, grill, oven, under the exhaust hood',
					'Service: pass table, hot food showcase, plate warmer, salad bar',
					'Washing: sink, dishwasher, racks and a table on each side',
				)),
				array('3. Size the refrigeration first', array('Refrigeration is what protects your stock and what works twenty-four hours a day. In the Lebanese climate, and with power cuts, choose well-insulated fridges and count on a generator or a backup for the cold room. As a rule, plan separate cold storage for meat, for vegetables and dairy, and for prepared food.'), array()),
				array('4. Gas, electricity and ventilation', array('Check what your premises can supply before choosing the machines: the available electrical power, whether three-phase power is available, where the gas line will run and where the hood can exhaust. A hood that is too small makes the kitchen hot and smoky, and it is expensive to change after the opening.'), array()),
				array('5. Stainless steel made to measure', array('Tables, sinks, shelves and hoods are worth making to the exact sizes of the room: no lost corners, no gaps where dirt collects. Ask for food-grade stainless steel and for rounded, easy-to-clean edges.'), array()),
				array('6. Mistakes we see most often', array(), array(
					'Buying the cooking line before fixing the menu',
					'Too little cold storage for the weekend volume',
					'No space left around machines for cleaning and maintenance',
					'An undersized hood or no fresh-air intake',
					'Choosing equipment with no local spare parts or service',
				)),
				array('7. Ask for one plan and one offer', array('The easiest way to stay on budget is to give one supplier the plan of the room and the menu, and to receive one layout and one priced list. Traboulsi Est. prepares this for you, manufactures the stainless steel and the refrigeration, supplies the cooking equipment and installs everything.'), array()),
			),
		),
		'ar' => array(
			'title' => 'كيف تجهّز مطبخ مطعم في لبنان: لائحة كاملة بالمعدات | مؤسسة طرابلسي',
			'description' => 'لائحة عملية لمن يفتح مطعماً في لبنان: أقسام المطبخ، المعدات التي يحتاجها كل قسم، الغاز والكهرباء، التهوية والأخطاء التي يجب تجنّبها.',
			'h1' => 'كيف تجهّز مطبخ مطعم في لبنان: اللائحة الكاملة',
			'lead' => 'قبل أن تشتري أي ماكينة، حدّد لائحة الطعام وعدد الوجبات وحركة العمل داخل المطبخ. هذه اللائحة تتبع الترتيب الذي نعتمده عندما نخطّط مطبخاً لأحد عملائنا.',
			'sections' => array(
				array('1. ابدأ من لائحة الطعام وحجم العمل', array('المعدات تتبع لائحة الطعام وليس العكس. مطعم المشاوي والبيتزا ومحل السناك تحتاج إلى ثلاثة مطابخ مختلفة. اكتب ما ستقدّمه، عدد الوجبات في ساعة الذروة، وعدد العاملين في المطبخ. هذه الأرقام الثلاثة تحدّد حجم خط الطبخ وحجم التبريد.'), array()),
				array('2. قسّم المطبخ إلى أقسام', array('المطبخ الناجح هو الذي يتحرّك فيه الطعام باتجاه واحد، ولا يلتقي فيه النظيف بالمتّسخ.'), array(
					'الاستلام والتخزين: غرفة تبريد أو برادات عمودية، فريزر ورفوف للمواد الجافة',
					'التحضير: طاولات ومغاسل ستانلس ستيل، آلة تقطيع خضار، فرّامة لحمة، عجّانة',
					'الطبخ: غازات، صاج، قلاية، شواية وفرن، كلها تحت الشفاط',
					'التقديم: طاولة تسليم، واجهة طعام ساخن، سخان صحون وبار سلطات',
					'الغسيل: مغسلة، غسالة صحون، رفوف وطاولة من كل جهة',
				)),
				array('3. حدّد حجم التبريد أولاً', array('التبريد هو الذي يحمي بضاعتك ويعمل أربعاً وعشرين ساعة في اليوم. في مناخ لبنان ومع انقطاع الكهرباء، اختر برادات جيدة العزل واحسب حساب مولّد أو بديل لغرفة التبريد. والقاعدة أن تخصّص تبريداً منفصلاً للحوم، وللخضار والألبان، وللطعام المحضّر.'), array()),
				array('4. الغاز والكهرباء والتهوية', array('تأكّد ممّا يمكن أن يؤمّنه محلّك قبل اختيار الماكينات: القدرة الكهربائية المتوفرة، وجود كهرباء ثلاثية الأطوار، مسار خط الغاز ومكان خروج هواء الشفاط. الشفاط الصغير يجعل المطبخ حاراً ومليئاً بالدخان، وتغييره بعد الافتتاح مكلف.'), array()),
				array('5. ستانلس ستيل حسب المقاس', array('الطاولات والمغاسل والرفوف والشفاطات تستحق أن تُصنّع بمقاسات الغرفة الدقيقة: لا زوايا ضائعة ولا فراغات تتجمّع فيها الأوساخ. اطلب ستانلس ستيل غذائياً وحوافّ مدوّرة سهلة التنظيف.'), array()),
				array('6. أكثر الأخطاء التي نراها', array(), array(
					'شراء خط الطبخ قبل تثبيت لائحة الطعام',
					'تبريد أقل من حاجة نهاية الأسبوع',
					'عدم ترك مساحة حول الماكينات للتنظيف والصيانة',
					'شفاط أصغر من اللازم أو بدون إدخال هواء نقي',
					'اختيار معدات لا تتوفر لها قطع غيار أو صيانة محلية',
				)),
				array('7. اطلب مخططاً واحداً وعرضاً واحداً', array('أسهل طريقة للبقاء ضمن الميزانية هي أن تعطي مورّداً واحداً مخطط المحل ولائحة الطعام، وتستلم توزيعاً واحداً ولائحة أسعار واحدة. مؤسسة طرابلسي تحضّر لك ذلك، تصنّع الستانلس ستيل والبرادات، تورّد معدات الطبخ وتركّب كل شيء.'), array()),
			),
		),
	),

	'choosing-display-fridge-cold-room' => array(
		'date' => '2026-11-19',
		'sector' => 'supermarket',
		'en' => array(
			'title' => 'Display Fridge or Cold Room? How to Choose Commercial Refrigeration in Lebanon | Traboulsi Est.',
			'description' => 'How to choose commercial refrigeration for a supermarket, butchery or pastry shop in Lebanon: types of display fridges, when you need a cold room, sizes, temperatures and running costs.',
			'h1' => 'Display fridge or cold room? How to choose commercial refrigeration',
			'lead' => 'The right refrigeration sells your products and protects your stock. The wrong one wastes electricity every hour of the day. Here is how to choose.',
			'sections' => array(
				array('Display or storage: two different jobs', array('A display fridge is built to show the product and to be opened all day; a cold room or an upright fridge is built to hold stock at a steady temperature. Most shops need both: the display at the front and the storage behind it.'), array()),
				array('Which display fridge for which product', array(), array(
					'Meat: a meat display fridge with a stainless-steel deck, easy to wash, around 0 to 2 °C',
					'Cheese, deli and dairy: a showcase fridge with tempered glass, around 2 to 6 °C',
					'Cakes and Arabic sweets: a cake display fridge with shelves and gentle ventilation so the product does not dry',
					'Drinks and packed dairy: an open chiller or a sliding-door fridge that customers serve themselves from',
					'Ice cream: a display freezer, around -18 °C',
				)),
				array('When you need a cold room', array('If your weekly stock does not fit in two or three upright fridges, a cold room costs less to run and keeps a steadier temperature. Butcher shops, supermarkets, restaurants with high volume and central kitchens almost always need one. Decide whether you need chilling (above zero), freezing (below zero) or one room of each.'), array()),
				array('Sizes: measure before you order', array('Measure the length available for the counter, the width of the door the fridge must pass through, and the height of the ceiling for a cold room. Equipment made to order can use the full length of your wall, which is often worth more than a standard size that leaves a gap.'), array()),
				array('Electricity and power cuts', array('Refrigeration runs day and night, so insulation thickness, door seals and the quality of the compressor decide your bill. Ask how long the fridge holds its temperature without power, and plan the generator load for the start-up of the compressors.'), array()),
				array('Service matters more than the price tag', array('A fridge that stops for two days costs more than the difference between two offers. Buy from a supplier who installs it, keeps the spare parts and can send a technician to your region. Traboulsi Est. manufactures display fridges and cold rooms in Deir El Zahrani and maintains them all over Lebanon.'), array()),
			),
		),
		'ar' => array(
			'title' => 'برّاد عرض أم غرفة تبريد؟ كيف تختار التبريد التجاري في لبنان | مؤسسة طرابلسي',
			'description' => 'كيف تختار التبريد التجاري لسوبرماركت أو ملحمة أو محل حلويات في لبنان: أنواع برادات العرض، متى تحتاج غرفة تبريد، المقاسات، درجات الحرارة وكلفة التشغيل.',
			'h1' => 'برّاد عرض أم غرفة تبريد؟ كيف تختار التبريد التجاري',
			'lead' => 'التبريد الصحيح يبيع بضاعتك ويحمي مخزونك، والتبريد الخاطئ يهدر الكهرباء كل ساعة. إليك كيف تختار.',
			'sections' => array(
				array('العرض والتخزين: وظيفتان مختلفتان', array('برّاد العرض مصنوع ليُظهر البضاعة ويُفتح طوال النهار، أما غرفة التبريد أو البرّاد العمودي فمصنوع ليحفظ المخزون على حرارة ثابتة. معظم المحلات تحتاج إلى الاثنين: العرض في الواجهة والتخزين خلفها.'), array()),
				array('أي برّاد عرض لأي بضاعة', array(), array(
					'اللحوم: برّاد عرض لحوم بأرضية ستانلس ستيل سهلة الغسل، بحرارة بين 0 و2 درجة مئوية تقريباً',
					'الأجبان والألبان: برّاد عرض بزجاج مقوّى، بحرارة بين 2 و6 درجات تقريباً',
					'الكاتو والحلويات العربية: برّاد عرض حلويات برفوف وتهوية خفيفة كي لا تجفّ البضاعة',
					'المشروبات والألبان المعلّبة: برّاد مفتوح أو برّاد بأبواب منزلقة يخدم الزبون نفسه منه',
					'البوظة: فريزر عرض بحرارة 18 تحت الصفر تقريباً',
				)),
				array('متى تحتاج غرفة تبريد', array('إذا كان مخزونك الأسبوعي لا يتّسع في برّادين أو ثلاثة برادات عمودية، فغرفة التبريد أقل كلفة في التشغيل وأثبت في الحرارة. الملاحم والسوبرماركت والمطاعم ذات الحجم الكبير والمطابخ المركزية تحتاج إليها في أغلب الأحيان. حدّد إن كنت تحتاج تبريداً (فوق الصفر) أو تجميداً (تحت الصفر) أو غرفة من كل نوع.'), array()),
				array('المقاسات: قِس قبل أن تطلب', array('قِس الطول المتوفر للكونتوار، وعرض الباب الذي سيدخل منه البرّاد، وارتفاع السقف لغرفة التبريد. المعدات المصنّعة حسب الطلب تستعمل طول الحائط كاملاً، وهذا في الغالب أفضل من مقاس جاهز يترك فراغاً.'), array()),
				array('الكهرباء وانقطاعها', array('التبريد يعمل ليلاً ونهاراً، لذلك سماكة العزل وإحكام الأبواب وجودة الكمبريسور هي التي تحدّد فاتورتك. اسأل كم يحافظ البرّاد على حرارته بدون كهرباء، واحسب حمل المولّد عند إقلاع الكمبريسورات.'), array()),
				array('الصيانة أهم من السعر', array('البرّاد الذي يتوقف يومين يكلّف أكثر من الفرق بين عرضَي سعر. اشترِ من مورّد يركّب البرّاد ويحتفظ بقطع غياره ويستطيع إرسال فنّي إلى منطقتك. مؤسسة طرابلسي تصنّع برادات العرض وغرف التبريد في دير الزهراني وتصونها في كل لبنان.'), array()),
			),
		),
	),

	'commercial-kitchen-design-layout' => array(
		'date' => '2026-12-16',
		'sector' => 'restaurant',
		'en' => array(
			'title' => 'Commercial Kitchen Design & Layout in Lebanon: From Plan to Installation | Traboulsi Est.',
			'description' => 'How a restaurant kitchen layout is planned in Lebanon: what to prepare, how to choose the layout, what the plan must show, and how to compare equipment offers.',
			'h1' => 'Commercial kitchen design: from the plan to the installation',
			'lead' => 'A good kitchen layout places the equipment in the order the food is prepared, and fixes the water, gas, electricity and exhaust points before any machine is bought. Here is how to plan it and what to ask your supplier for.',
			'sections' => array(
				array('What to prepare before asking for a layout', array('The more exact the information, the closer the first plan and the first offer will be to what you really need.'), array(
					'The dimensions of the room, with doors, windows, columns and ceiling height',
					'The menu, even as a draft',
					'The number of meals at the busiest hour and the number of people in the kitchen',
					'The available electrical power, and the position of water, drains and gas',
					'The equipment you already own and want to keep',
				)),
				array('Which kitchen layout suits your project', array(), array(
					'Straight line: everything along one wall, for snack shops and narrow rooms',
					'Two parallel lines: cooking on one side, preparation and refrigeration on the other, for most restaurants',
					'Island: the cooking line in the middle under one hood, for large kitchens and hotels',
					'Separate zones: one area for each type of work, for central kitchens, hospitals and catering',
				)),
				array('What a complete plan must show', array('A drawing that only places the machines is not enough. The electrician, the plumber and the gas technician also work from it.'), array(
					'Every machine with its dimensions and the space needed to open its doors and clean around it',
					'The electricity, water, drain and gas points, with their heights',
					'The hood, the path of its duct and the fresh-air intake',
					'The way of the food from receiving to service, and the separate way of the dirty dishes',
				)),
				array('New kitchen or a few machines?', array('If you are opening or renovating, start with the layout: it decides the sizes of the tables, the hood and the refrigeration. If you are replacing one fridge or one oven, the dimensions of its place, its power supply and the width of the door it must pass through are enough to get an offer.'), array()),
				array('How to compare two equipment offers', array('The total at the bottom of the page is not enough. Check that both offers cover the same things.'), array(
					'The same capacity, dimensions and type of stainless steel',
					'Delivery, installation and commissioning: included or not',
					'The length of the warranty and what it covers',
					'Who does the maintenance, and whether spare parts are available in Lebanon',
					'The delivery time of the equipment made to measure',
				)),
				array('How Traboulsi Est. works with you', array('Send us the dimensions of the room and your menu by WhatsApp or through the contact form. We study the project, propose the equipment and its layout, and send you a detailed offer. We manufacture the refrigeration, the grills and the stainless steel in our factory in Deir El Zahrani, supply the rest of the equipment, then install and maintain it all over Lebanon.'), array()),
			),
		),
		'ar' => array(
			'title' => 'تصميم مطابخ المطاعم في لبنان: من المخطط إلى التركيب | مؤسسة طرابلسي',
			'description' => 'كيف يُخطَّط مطبخ المطعم في لبنان: ما الذي تحضّره، أي توزيع يناسب مشروعك، ما الذي يجب أن يظهر في المخطط، وكيف تقارن عروض أسعار المعدات.',
			'h1' => 'تصميم المطبخ التجاري: من المخطط إلى التركيب',
			'lead' => 'التصميم الجيد يرتّب المعدات حسب مراحل تحضير الطعام، ويحدّد نقاط المياه والغاز والكهرباء والشفط قبل شراء أي ماكينة. إليك كيف تخطّط مطبخك وماذا تطلب من المورّد.',
			'sections' => array(
				array('ماذا تحضّر قبل أن تطلب مخططاً', array('كلما كانت المعلومات أدق، كان المخطط الأول وعرض السعر الأول أقرب إلى حاجتك الفعلية.'), array(
					'مقاسات المكان مع الأبواب والشبابيك والأعمدة وارتفاع السقف',
					'لائحة الطعام، ولو كانت أولية',
					'عدد الوجبات في ساعة الذروة وعدد العاملين في المطبخ',
					'القدرة الكهربائية المتوفرة، ومواقع المياه والصرف والغاز',
					'المعدات الموجودة لديك والتي تريد الاحتفاظ بها',
				)),
				array('أي توزيع يناسب مشروعك', array(), array(
					'خط واحد: كل المعدات على حائط واحد، لمحلات السناك والأماكن الضيقة',
					'خطّان متقابلان: الطبخ من جهة والتحضير والتبريد من الجهة الأخرى، لمعظم المطاعم',
					'جزيرة وسطية: خط الطبخ في الوسط تحت شفاط واحد، للمطابخ الكبيرة والفنادق',
					'أقسام منفصلة: مساحة لكل نوع من العمل، للمطابخ المركزية والمستشفيات والتموين',
				)),
				array('ما الذي يجب أن يظهر في المخطط', array('الرسم الذي يحدّد أماكن الماكينات فقط لا يكفي، فالكهربائي والسنكري وفنّي الغاز يعملون أيضاً على أساسه.'), array(
					'كل ماكينة بمقاساتها، مع المساحة اللازمة لفتح أبوابها والتنظيف حولها',
					'نقاط الكهرباء والمياه والصرف والغاز مع ارتفاعاتها',
					'الشفاط ومسار مجرى الهواء ومدخل الهواء النقي',
					'مسار الطعام من الاستلام إلى التقديم، ومسار منفصل للصحون المتّسخة',
				)),
				array('مطبخ جديد كامل أم معدات محددة؟', array('إذا كنت تفتتح مشروعاً أو تجدّده فابدأ بالمخطط، لأنه يحدّد مقاسات الطاولات والشفاط والتبريد. أما إذا كنت تستبدل برّاداً أو فرناً واحداً، فيكفي لطلب عرض سعر أن ترسل مقاسات مكانه ونوع الكهرباء أو الغاز المتوفر وعرض الباب الذي سيدخل منه.'), array()),
				array('كيف تقارن بين عرضَي سعر', array('المجموع في أسفل الصفحة لا يكفي. تأكّد من أن العرضين يشملان الأشياء نفسها.'), array(
					'السعة والمقاسات ونوع الستانلس ستيل نفسها',
					'التوصيل والتركيب والتشغيل: هل هي ضمن السعر؟',
					'مدة الكفالة وما الذي تغطّيه',
					'من يقوم بالصيانة، وهل قطع الغيار متوفرة في لبنان',
					'مدة تسليم المعدات المصنّعة حسب المقاس',
				)),
				array('كيف تعمل مؤسسة طرابلسي معك', array('أرسل لنا مقاسات المكان ولائحة الطعام عبر واتساب أو نموذج الاتصال. ندرس المشروع، نقترح المعدات وتوزيعها، ونرسل لك عرض سعر مفصّلاً. نصنّع البرادات والشوايات والستانلس ستيل في مصنعنا في دير الزهراني، ونورّد بقية المعدات، ثم نركّبها ونصونها في كل لبنان.'), array()),
			),
		),
	),

	'choose-restaurant-equipment-company-lebanon' => array(
		'date' => '2026-12-16',
		'sector' => 'stainless-steel-kitchen',
		'en' => array(
			'title' => 'How to Choose a Restaurant Equipment Company in Lebanon: 7 Questions | Traboulsi Est.',
			'description' => 'Seven questions to ask before you choose a company to equip a restaurant, hotel, bakery or supermarket in Lebanon, with the answers of Traboulsi Est.',
			'h1' => 'How to choose a restaurant equipment company in Lebanon',
			'lead' => 'Choose a company that can show you its workshop, past projects and a detailed offer, and that installs and maintains what it sells. Here are the seven questions to ask any supplier, then our own answers.',
			'sections' => array(
				array('The seven questions to ask any supplier', array(), array(
					'Do you manufacture, or only resell? A manufacturer can change a size, a trader can only offer what is in stock',
					'Can I visit the factory or the showroom and see the work before I pay?',
					'Which projects like mine have you equipped, and can I call one of them?',
					'Does the offer list every item with its capacity and dimensions, or only a total?',
					'Are delivery, installation and start-up included in the price?',
					'Who repairs the equipment, how quickly, and are the spare parts in Lebanon?',
					'What does the warranty cover, and for how long? Ask for it in writing',
				)),
				array('Manufacturer, importer or both?', array('Imported machines make sense for ovens, dishwashers and preparation machines. Tables, sinks, hoods and much of the refrigeration are better made to measure, because they have to fit the room. A company that does both gives you one person responsible for the whole kitchen.'), array()),
				array('Signs that call for caution', array(), array(
					'A price given before anyone asks for your measurements or your menu',
					'An offer without brands, capacities or dimensions',
					'No address to visit and no previous client to call',
					'Maintenance left to "any technician"',
				)),
				array('The answers of Traboulsi Est.', array('So that you can compare us with the same questions:'), array(
					'Founded in 1982, with a factory and main showroom in Deir El Zahrani (Nabatieh) and a branch in Khalde that serves greater Beirut',
					'We manufacture refrigeration, grills and stainless-steel work, and import the rest of the equipment',
					'Our clients include public hospitals, restaurants, pastry shops and supermarkets in several Lebanese regions; the list is on the page "Our clients"',
					'We equip restaurants, broasted chicken restaurants, hotels, supermarkets, butcheries, bakeries, cafes and hospital kitchens',
					'Our own team delivers, installs and maintains all over Lebanon and provides spare parts',
				)),
				array('Where to start', array('Prepare your equipment list on the page "Plan your project", send it to two or three companies including us, and compare the offers line by line.'), array()),
			),
		),
		'ar' => array(
			'title' => 'كيف تختار شركة تجهيز مطاعم في لبنان: 7 أسئلة قبل أن تدفع | مؤسسة طرابلسي',
			'description' => 'سبعة أسئلة تطرحها قبل اختيار شركة لتجهيز مطعم أو فندق أو فرن أو سوبرماركت في لبنان، مع إجابات مؤسسة طرابلسي عنها.',
			'h1' => 'كيف تختار شركة تجهيز مطاعم في لبنان',
			'lead' => 'اختر شركة تستطيع أن تريك مصنعها ومشاريعها السابقة وعرض سعر مفصّلاً، وتركّب وتصون ما تبيعه. إليك سبعة أسئلة تطرحها على أي مورّد، ثم إجاباتنا نحن عنها.',
			'sections' => array(
				array('سبعة أسئلة تطرحها على أي مورّد', array(), array(
					'هل تصنّعون أم تبيعون فقط؟ المصنّع يستطيع تغيير المقاس، أما التاجر فيعرض الموجود لديه',
					'هل يمكنني زيارة المصنع أو المعرض ورؤية العمل قبل الدفع؟',
					'ما المشاريع المشابهة لمشروعي التي جهّزتموها، وهل يمكنني الاتصال بأحدها؟',
					'هل يذكر العرض كل قطعة بسعتها ومقاساتها، أم المجموع فقط؟',
					'هل التوصيل والتركيب والتشغيل ضمن السعر؟',
					'من يصلّح المعدات، وبأي سرعة، وهل قطع الغيار موجودة في لبنان؟',
					'ماذا تغطّي الكفالة وكم مدتها؟ اطلبها مكتوبة',
				)),
				array('مصنّع أم مستورد أم الاثنان؟', array('المعدات المستوردة مناسبة للأفران وغسالات الصحون وماكينات التحضير. أما الطاولات والمغاسل والشفاطات وقسم كبير من التبريد فالأفضل تصنيعها حسب المقاس، لأنها يجب أن تلائم المكان. الشركة التي تقوم بالأمرين تعطيك جهة واحدة مسؤولة عن المطبخ كله.'), array()),
				array('إشارات تستدعي الحذر', array(), array(
					'سعر يُعطى قبل أن يسألك أحد عن المقاسات أو لائحة الطعام',
					'عرض بلا ماركات أو سعات أو مقاسات',
					'لا عنوان تزوره ولا عميل سابق تتصل به',
					'صيانة متروكة لـ«أي فنّي»',
				)),
				array('إجابات مؤسسة طرابلسي', array('حتى تقارننا بالأسئلة نفسها:'), array(
					'تأسست عام 1982، ولها مصنع ومعرض رئيسي في دير الزهراني (النبطية) وفرع في خلدة يخدم بيروت الكبرى',
					'نصنّع البرادات والشوايات وأعمال الستانلس ستيل، ونستورد بقية المعدات',
					'من عملائنا مستشفيات حكومية ومطاعم ومحلات حلويات وسوبرماركت في مناطق لبنانية عدة، واللائحة في صفحة «عملاؤنا»',
					'نجهّز المطاعم ومطاعم البروستد والفنادق والسوبرماركت والملاحم والأفران والمقاهي ومطابخ المستشفيات',
					'فريقنا نفسه يسلّم ويركّب ويصون في كل لبنان ويؤمّن قطع الغيار',
				)),
				array('من أين تبدأ', array('حضّر لائحة معداتك في صفحة «جهّز مشروعك»، أرسلها إلى شركتين أو ثلاث ونحن منها، ثم قارن العروض سطراً بسطر.'), array()),
			),
		),
	),
);
