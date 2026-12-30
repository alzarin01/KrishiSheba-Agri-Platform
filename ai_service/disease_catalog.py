"""What the CNN's classes mean, in English and Bangla.

Class key = crop__condition. Treatments are shared by diseases that are managed the same way.
They name no dose on purpose: the farmer follows the product label and the local agriculture officer.
"""

CROPS = {
    "banana": ("Banana", "কলা"), "bitter_gourd": ("Bitter gourd", "করলা"), "bottle_gourd": ("Bottle gourd", "লাউ"),
    "brinjal": ("Brinjal", "বেগুন"), "cauliflower": ("Cauliflower", "ফুলকপি"), "chili": ("Chili", "মরিচ"),
    "cucumber": ("Cucumber", "শসা"), "maize": ("Maize", "ভুট্টা"), "mango": ("Mango", "আম"), "papaya": ("Papaya", "পেঁপে"),
    "potato": ("Potato", "আলু"), "rice": ("Rice", "ধান"), "tomato": ("Tomato", "টমেটো"),
}

LABEL_EN = " Follow the product label, wear a mask and gloves, keep the waiting period before harvest and confirm with the local agriculture officer."
LABEL_BN = " প্যাকেটের নির্দেশ মেনে চলুন, মাস্ক ও গ্লাভস পরুন, ফসল তোলার আগে অপেক্ষার সময় মানুন এবং উপজেলা কৃষি কর্মকর্তার সাথে মিলিয়ে নিন।"

# group: (cause, organic_en, organic_bn, chemical_en, chemical_bn)
GROUPS = {
    "fungus": ("fungus",
        "Pick off and destroy the affected leaves. Water at the base, not over the leaves, and leave space for air between plants. Do not grow the same crop on the same plot next season.",
        "আক্রান্ত পাতা তুলে পুড়িয়ে বা পুঁতে ফেলুন। পাতায় নয়, গাছের গোড়ায় পানি দিন এবং গাছের মাঝে বাতাস চলাচলের জায়গা রাখুন। পরের মৌসুমে একই জমিতে একই ফসল করবেন না।",
        "Fungicides with mancozeb, difenoconazole or azoxystrobin are commonly used." + LABEL_EN,
        "সাধারণত ম্যানকোজেব, ডাইফেনোকোনাজল বা অ্যাজক্সিস্ট্রবিন জাতীয় ছত্রাকনাশক ব্যবহার করা হয়।" + LABEL_BN),
    "mildew": ("fungus",
        "Remove the affected leaves early, before the disease spreads in damp weather. Keep the field drained, stop watering in the evening and support climbing plants off the ground.",
        "ভেজা আবহাওয়ায় ছড়ানোর আগেই আক্রান্ত পাতা সরিয়ে ফেলুন। জমিতে পানি জমতে দেবেন না, সন্ধ্যায় সেচ দেবেন না এবং লতানো গাছ মাচায় তুলে দিন।",
        "Fungicides with mancozeb plus metalaxyl, or cymoxanil, are commonly used." + LABEL_EN,
        "সাধারণত ম্যানকোজেব ও মেটালেক্সিল অথবা সাইমোক্সানিল জাতীয় ছত্রাকনাশক ব্যবহার করা হয়।" + LABEL_BN),
    "rice_fungus": ("fungus",
        "Use clean seed and a resistant variety next season. Do not apply too much urea; keep potash balanced. Remove straw and weeds that carry the disease.",
        "পরের মৌসুমে সুস্থ বীজ ও রোগ সহনশীল জাত ব্যবহার করুন। অতিরিক্ত ইউরিয়া দেবেন না, পটাশ সার সুষম রাখুন। রোগাক্রান্ত খড় ও আগাছা সরিয়ে ফেলুন।",
        "Fungicides with tricyclazole (blast) or azoxystrobin, propiconazole or hexaconazole (spots and sheath blight) are commonly used." + LABEL_EN,
        "ব্লাস্টে ট্রাইসাইক্লাজল এবং দাগ ও খোলপোড়া রোগে অ্যাজক্সিস্ট্রবিন, প্রোপিকোনাজল বা হেক্সাকোনাজল জাতীয় ছত্রাকনাশক ব্যবহার করা হয়।" + LABEL_BN),
    "bacteria": ("bacteria",
        "Remove badly affected leaves or plants when the field is dry, and wash hands and tools afterwards. Avoid splashing water. Use clean seed and rotate the crop.",
        "শুকনো অবস্থায় বেশি আক্রান্ত পাতা বা গাছ তুলে ফেলুন, তারপর হাত ও যন্ত্রপাতি ধুয়ে নিন। পানির ছিটা এড়িয়ে চলুন। সুস্থ বীজ ব্যবহার করুন এবং ফসল পালাবদল করুন।",
        "Copper-based products can slow the spread; fungicides do not cure bacteria." + LABEL_EN,
        "কপার জাতীয় বালাইনাশক ছড়ানো কমাতে পারে; ছত্রাকনাশকে ব্যাকটেরিয়া সারে না।" + LABEL_BN),
    "wilt": ("fungus",
        "Pull out wilted plants with their roots and destroy them. Do not let water run from the sick spot to healthy plants. Rotate with rice or maize for two or three seasons.",
        "ঢলে পড়া গাছ শিকড়সহ তুলে নষ্ট করুন। আক্রান্ত জায়গার পানি সুস্থ গাছে যেতে দেবেন না। দুই-তিন মৌসুম ধান বা ভুট্টার সাথে পালাবদল করুন।",
        "A plant that has wilted cannot be cured. Seed or soil treatment before planting (for example with carbendazim or Trichoderma) helps the next crop." + LABEL_EN,
        "ঢলে পড়া গাছ আর সারে না। পরের বার লাগানোর আগে বীজ বা মাটি শোধন (যেমন কার্বেন্ডাজিম বা ট্রাইকোডার্মা) কাজে আসে।" + LABEL_BN),
    "virus": ("virus",
        "Pull out and bury the sick plants quickly so that insects cannot carry the virus further. Hang yellow sticky traps and clear weeds around the field. Use virus-free seedlings.",
        "আক্রান্ত গাছ দ্রুত তুলে মাটিতে পুঁতে ফেলুন, যাতে পোকা ভাইরাস ছড়াতে না পারে। হলুদ আঠালো ফাঁদ ঝুলান, জমির চারপাশের আগাছা পরিষ্কার করুন। ভাইরাসমুক্ত চারা ব্যবহার করুন।",
        "No medicine cures a virus. Insecticides such as imidacloprid are used only against the whitefly, aphid or leafhopper that spreads it." + LABEL_EN,
        "ভাইরাস সারানোর কোনো ওষুধ নেই। যে সাদামাছি, জাব পোকা বা পাতাফড়িং এটা ছড়ায়, শুধু তার জন্য ইমিডাক্লোপ্রিড জাতীয় কীটনাশক ব্যবহার করা হয়।" + LABEL_BN),
    "pest": ("pest",
        "Look under the leaves and crush eggs and insects by hand. Remove badly damaged leaves. Neem oil spray and light or pheromone traps reduce the numbers.",
        "পাতার নিচে দেখে ডিম ও পোকা হাতে মেরে ফেলুন। বেশি ক্ষতিগ্রস্ত পাতা সরিয়ে ফেলুন। নিম তেল স্প্রে এবং আলোক বা ফেরোমন ফাঁদ পোকা কমায়।",
        "If the damage keeps growing, an insecticide for that pest (for example emamectin benzoate for caterpillars, abamectin for leaf miners and mites) is used." + LABEL_EN,
        "ক্ষতি বাড়তে থাকলে ওই পোকার জন্য নির্দিষ্ট কীটনাশক ব্যবহার করা হয় (যেমন লেদা পোকায় এমামেকটিন বেনজোয়েট, পাতা সুড়ঙ্গকারী ও মাকড়ে অ্যাবামেকটিন)।" + LABEL_BN),
    "deficiency": ("deficiency",
        "Add well-rotted compost or vermicompost and have the soil tested before adding more fertiliser. Keep the soil evenly moist.",
        "ভালো পচা কম্পোস্ট বা কেঁচো সার দিন এবং আরও সার দেওয়ার আগে মাটি পরীক্ষা করান। মাটিতে সমান আর্দ্রতা রাখুন।",
        "This is not an infection, so no pesticide is needed. A foliar feed with the missing nutrient can help." + LABEL_EN,
        "এটা সংক্রমণ নয়, তাই বালাইনাশক লাগে না। ঘাটতি থাকা পুষ্টি পাতায় স্প্রে করলে উপকার হতে পারে।" + LABEL_BN),
    "healthy": ("none",
        "Keep watering and feeding the crop as you do now, and look over the field once a week.",
        "এখনকার মতোই সেচ ও সার দিন এবং সপ্তাহে একবার জমি ঘুরে দেখুন।",
        "No medicine is needed.", "কোনো ওষুধের দরকার নেই।"),
}

# class: (name_en, name_bn, group, symptoms_en, symptoms_bn)
DISEASES = {
    "banana__cordana": ("Cordana leaf spot (Cordana musae)", "কলার কর্ডানা পাতার দাগ রোগ", "fungus", "Large pale brown oval patches with a yellow border, often from the leaf edge.", "পাতার কিনারা থেকে বড় হালকা বাদামি ডিম্বাকার দাগ, চারপাশে হলুদ রেখা।"),
    "banana__pestalotiopsis": ("Pestalotiopsis leaf blight", "কলার পেস্টালোশিওপসিস পাতা ঝলসানো রোগ", "fungus", "Grey to brown dry patches with a dark margin, scattered over the leaf.", "পাতাজুড়ে ধূসর থেকে বাদামি শুকনো দাগ, কিনারা গাঢ়।"),
    "banana__sigatoka": ("Sigatoka leaf spot (Pseudocercospora)", "কলার সিগাটোকা রোগ", "fungus", "Narrow streaks along the veins that grow into dark spots with a grey centre.", "শিরা বরাবর সরু দাগ, পরে বড় হয়ে গাঢ় দাগ ও মাঝখানে ধূসর হয়।"),
    "bitter_gourd__downy_mildew": ("Downy mildew", "করলার ডাউনি মিলডিউ", "mildew", "Angular yellow patches between the veins that turn brown; greyish growth below in damp weather.", "শিরার মাঝে কোনাকার হলুদ দাগ, পরে বাদামি; ভেজা আবহাওয়ায় নিচে ধূসর আস্তরণ।"),
    "bitter_gourd__fusarium_wilt": ("Fusarium wilt", "করলার ফিউজেরিয়াম ঢলে পড়া রোগ", "wilt", "Leaves turn yellow from the edge and the vine droops although the soil is moist.", "পাতা কিনারা থেকে হলুদ হয় এবং মাটি ভেজা থাকলেও লতা ঢলে পড়ে।"),
    "bitter_gourd__mosaic_virus": ("Mosaic virus", "করলার মোজাইক ভাইরাস", "virus", "Light and dark green mottling with small, distorted leaves.", "পাতায় হালকা ও গাঢ় সবুজের ছোপ, পাতা ছোট ও বিকৃত।"),
    "bottle_gourd__anthracnose": ("Anthracnose (Colletotrichum)", "লাউয়ের অ্যানথ্রাকনোজ", "fungus", "Round brown spots whose centre dries and falls out.", "গোল বাদামি দাগ, মাঝখান শুকিয়ে ঝরে যায়।"),
    "bottle_gourd__downy_mildew": ("Downy mildew", "লাউয়ের ডাউনি মিলডিউ", "mildew", "Angular yellow patches limited by the veins, drying to brown.", "শিরায় ঘেরা কোনাকার হলুদ দাগ, পরে শুকিয়ে বাদামি হয়।"),
    "brinjal__cercospora": ("Cercospora leaf spot", "বেগুনের সারকোস্পোরা পাতার দাগ রোগ", "fungus", "Round to irregular brown spots with a lighter centre; the leaf yellows and drops.", "গোল বা অসমান বাদামি দাগ, মাঝখান হালকা; পাতা হলুদ হয়ে ঝরে যায়।"),
    "brinjal__mosaic_virus": ("Begomovirus (yellow mosaic)", "বেগুনের হলুদ মোজাইক ভাইরাস", "virus", "Bright yellow and green mosaic; the leaves stay small.", "পাতায় উজ্জ্বল হলুদ ও সবুজ ছোপ; পাতা ছোট থেকে যায়।"),
    "brinjal__verticillium_wilt": ("Verticillium wilt", "বেগুনের ভার্টিসিলিয়াম ঢলে পড়া রোগ", "wilt", "Yellow then brown areas between the veins, often on one side of the leaf, followed by wilting.", "শিরার মাঝে হলুদ, পরে বাদামি; অনেক সময় পাতার এক পাশে, তারপর গাছ ঢলে পড়ে।"),
    "cauliflower__black_rot": ("Black rot (Xanthomonas campestris)", "ফুলকপির কালো পচা রোগ", "bacteria", "V-shaped yellow patches from the leaf edge with blackened veins.", "পাতার কিনারা থেকে V আকারের হলুদ দাগ, শিরা কালো হয়ে যায়।"),
    "cauliflower__downy_mildew": ("Downy mildew", "ফুলকপির ডাউনি মিলডিউ", "mildew", "Yellow patches above and white-grey growth below the leaf.", "পাতার ওপরে হলুদ দাগ, নিচে সাদা-ধূসর আস্তরণ।"),
    "chili__bacterial_spot": ("Bacterial spot (Xanthomonas)", "মরিচের ব্যাকটেরিয়াজনিত দাগ রোগ", "bacteria", "Small dark, slightly raised spots with a yellow edge; leaves drop early.", "ছোট গাঢ়, সামান্য উঁচু দাগ, কিনারা হলুদ; পাতা আগেই ঝরে যায়।"),
    "chili__cercospora": ("Cercospora leaf spot (frog-eye)", "মরিচের সারকোস্পোরা (ব্যাঙের চোখ) দাগ রোগ", "fungus", "Round spots with a pale centre and a dark ring.", "গোল দাগ, মাঝখান ফ্যাকাশে ও চারপাশে গাঢ় বলয়।"),
    "chili__leaf_curl": ("Leaf curl virus", "মরিচের পাতা কোঁকড়ানো ভাইরাস", "virus", "Leaves curl upward, become small and thick, and the plant stays short.", "পাতা ওপরের দিকে কুঁকড়ে ছোট ও মোটা হয়, গাছ খাটো থেকে যায়।"),
    "chili__nutrient_deficiency": ("Nutrient deficiency", "মরিচের পুষ্টির ঘাটতি", "deficiency", "The leaf pales or yellows evenly or between the veins, without true spots.", "দাগ ছাড়াই পাতা সমানভাবে বা শিরার মাঝে ফ্যাকাশে বা হলুদ হয়।"),
    "chili__white_spot": ("White spot", "মরিচের সাদা দাগ রোগ", "fungus", "Small white to pale spots with a thin brown edge.", "ছোট সাদা বা ফ্যাকাশে দাগ, কিনারায় সরু বাদামি রেখা।"),
    "cucumber__anthracnose": ("Anthracnose (Colletotrichum)", "শসার অ্যানথ্রাকনোজ", "fungus", "Round brown spots that dry and crack in the middle.", "গোল বাদামি দাগ, মাঝখান শুকিয়ে ফেটে যায়।"),
    "cucumber__downy_mildew": ("Downy mildew (Pseudoperonospora)", "শসার ডাউনি মিলডিউ", "mildew", "Angular yellow patches limited by the veins; dark growth below in damp weather.", "শিরায় ঘেরা কোনাকার হলুদ দাগ; ভেজা আবহাওয়ায় নিচে গাঢ় আস্তরণ।"),
    "maize__common_rust": ("Common rust (Puccinia sorghi)", "ভুট্টার মরিচা রোগ", "fungus", "Raised cinnamon-brown pustules on both sides of the leaf.", "পাতার দুই পিঠে উঁচু মরিচা রঙের ফুসকুড়ি।"),
    "maize__fall_armyworm": ("Fall armyworm damage", "ভুট্টার ফল আর্মিওয়ার্ম পোকার আক্রমণ", "pest", "Ragged holes and windows in the leaves, wet droppings in the whorl.", "পাতায় এবড়োখেবড়ো ছিদ্র, গাছের মাঝের পাতায় ভেজা মল।"),
    "maize__gray_leaf_spot": ("Gray leaf spot (Cercospora)", "ভুট্টার ধূসর পাতার দাগ রোগ", "fungus", "Narrow rectangular grey-brown spots between the veins.", "শিরার মাঝে সরু আয়তাকার ধূসর-বাদামি দাগ।"),
    "maize__leaf_blight": ("Northern leaf blight (Exserohilum)", "ভুট্টার পাতা ঝলসানো রোগ", "fungus", "Long cigar-shaped grey-green to brown patches.", "লম্বা চুরুটের মতো ধূসর-সবুজ থেকে বাদামি দাগ।"),
    "maize__streak_virus": ("Maize streak virus", "ভুট্টার স্ট্রিক ভাইরাস", "virus", "Fine broken yellow-white lines along the veins.", "শিরা বরাবর সরু ভাঙা ভাঙা হলদে-সাদা রেখা।"),
    "mango__anthracnose": ("Anthracnose (Colletotrichum gloeosporioides)", "আমের অ্যানথ্রাকনোজ", "fungus", "Dark brown to black irregular spots that join and tear.", "গাঢ় বাদামি থেকে কালো অসমান দাগ, একসাথে মিশে পাতা ছিঁড়ে যায়।"),
    "mango__bacterial_canker": ("Bacterial canker (Xanthomonas citri)", "আমের ব্যাকটেরিয়াজনিত ক্যাঙ্কার", "bacteria", "Small angular, water-soaked spots that turn black and raised with a yellow edge.", "ছোট কোনাকার পানিভেজা দাগ, পরে কালো ও উঁচু হয়, কিনারা হলুদ।"),
    "mango__cutting_weevil": ("Leaf cutting weevil damage", "আমের পাতা কাটা উইভিল পোকার আক্রমণ", "pest", "Young leaves are cut straight across near the base as if with scissors.", "কচি পাতা গোড়ার কাছে কাঁচি দিয়ে কাটার মতো সোজা কাটা।"),
    "mango__die_back": ("Die back (Lasiodiplodia)", "আমের আগা মরা রোগ", "fungus", "Leaves turn brown and dry while the twig dies from the tip downward.", "পাতা বাদামি হয়ে শুকায়, ডাল আগা থেকে নিচের দিকে মরে যায়।"),
    "mango__gall_midge": ("Gall midge damage", "আমের গল মিজ পোকার আক্রমণ", "pest", "Many small raised bumps on the leaf.", "পাতায় অনেক ছোট ছোট গুটি।"),
    "mango__powdery_mildew": ("Powdery mildew (Oidium mangiferae)", "আমের পাউডারি মিলডিউ", "fungus", "White powder on young leaves and flowers.", "কচি পাতা ও মুকুলে সাদা পাউডারের মতো আস্তরণ।"),
    "mango__sooty_mould": ("Sooty mould", "আমের ঝুল রোগ (শুটি মোল্ড)", "fungus", "Black sooty layer that can be rubbed off; it grows on the sugary liquid of hoppers and scale insects.", "কালিঝুলির মতো কালো আস্তরণ, ঘষলে ওঠে; হপার ও স্কেল পোকার মিষ্টি রসের ওপর জন্মায়।"),
    "papaya__anthracnose": ("Anthracnose (Colletotrichum)", "পেঁপের অ্যানথ্রাকনোজ", "fungus", "Round brown spots with a darker edge, sometimes with holes.", "গোল বাদামি দাগ, কিনারা গাঢ়, কখনো ছিদ্র হয়ে যায়।"),
    "papaya__bacterial_spot": ("Bacterial leaf spot", "পেঁপের ব্যাকটেরিয়াজনিত দাগ রোগ", "bacteria", "Small angular, water-soaked spots that turn brown.", "ছোট কোনাকার পানিভেজা দাগ, পরে বাদামি হয়।"),
    "papaya__leaf_curl": ("Leaf curl or mosaic virus", "পেঁপের পাতা কোঁকড়ানো বা মোজাইক ভাইরাস", "virus", "Young leaves are small, twisted or narrow, often with yellow mottling. Papaya ringspot virus can look the same.", "কচি পাতা ছোট, মোচড়ানো বা সরু হয়, প্রায়ই হলুদ ছোপ থাকে। পেঁপের রিং স্পট ভাইরাসও দেখতে এমন হয়।"),
    "papaya__ring_spot": ("Papaya ringspot virus", "পেঁপের রিং স্পট ভাইরাস", "virus", "Scattered yellowish ring-shaped spots on the leaf; rings can also appear on the fruit.", "পাতায় ছড়ানো হলদে গোল রিংয়ের মতো দাগ; ফলেও রিং দেখা যেতে পারে।"),
    "potato__bacterial_wilt": ("Bacterial wilt (Ralstonia)", "আলুর ব্যাকটেরিয়াজনিত ঢলে পড়া রোগ", "bacteria", "The plant droops quickly while the leaves are still green.", "পাতা সবুজ থাকতেই গাছ দ্রুত ঢলে পড়ে।"),
    "potato__early_blight": ("Early blight (Alternaria solani)", "আলুর আগাম ধসা রোগ (আর্লি ব্লাইট)", "fungus", "Dry dark brown spots with rings like a target, first on older leaves.", "শুকনো গাঢ় বাদামি দাগ, ভেতরে গোল গোল রিং; আগে পুরনো পাতায় হয়।"),
    "potato__late_blight": ("Late blight (Phytophthora infestans)", "আলুর নাবি ধসা রোগ (লেট ব্লাইট)", "mildew", "Water-soaked patches from the leaf tip or edge that blacken fast; white growth below in fog.", "পাতার আগা বা কিনারা থেকে পানিভেজা দাগ, দ্রুত কালো হয়; কুয়াশায় নিচে সাদা আস্তরণ।"),
    "potato__pest": ("Insect damage", "আলুর পোকার আক্রমণ", "pest", "Holes, scraped patches or curled leaves without true disease spots.", "রোগের দাগ ছাড়া ছিদ্র, চাঁছা অংশ বা কোঁকড়ানো পাতা।"),
    "potato__virus": ("Potato virus (mosaic or leaf roll)", "আলুর ভাইরাস রোগ (মোজাইক বা পাতা মোড়ানো)", "virus", "Mottled, wrinkled or rolled leaves and a small plant.", "পাতায় ছোপ ছোপ রং, কুঁচকানো বা মোড়ানো পাতা, গাছ ছোট।"),
    "rice__bacterial_blight": ("Bacterial leaf blight (Xanthomonas oryzae)", "ধানের পাতা পোড়া রোগ", "bacteria", "Yellow to straw-coloured wavy bands from the tip along the edges.", "আগা থেকে কিনারা বরাবর হলুদ থেকে খড় রঙের ঢেউখেলানো দাগ।"),
    "rice__blast": ("Rice blast (Magnaporthe oryzae)", "ধানের ব্লাস্ট রোগ", "rice_fungus", "Eye- or spindle-shaped spots with pointed ends and a grey centre.", "চোখের মতো দুই মাথা সরু দাগ, মাঝখান ধূসর।"),
    "rice__brown_spot": ("Brown spot (Bipolaris oryzae)", "ধানের বাদামি দাগ রোগ", "rice_fungus", "Many small round or oval brown spots spread evenly over the leaf.", "পাতাজুড়ে সমানভাবে ছড়ানো ছোট গোল বা ডিম্বাকার বাদামি দাগ।"),
    "rice__leaf_scald": ("Leaf scald (Microdochium)", "ধানের পাতা ফোস্কা রোগ", "rice_fungus", "Wide patches from the tip with light and dark bands, as if scalded.", "আগা থেকে চওড়া দাগ, হালকা ও গাঢ় রেখা, গরম পানিতে ঝলসানোর মতো।"),
    "rice__sheath_blight": ("Sheath blight (Rhizoctonia solani)", "ধানের খোলপোড়া রোগ", "rice_fungus", "Oval grey-green patches with a brown edge on the sheath, like snake skin.", "খোলে গোখরা সাপের চামড়ার মতো ধূসর-সবুজ দাগ, কিনারা বাদামি।"),
    "rice__tungro": ("Rice tungro virus", "ধানের টুংরো রোগ", "virus", "Orange-yellow leaves from the tip and a short plant.", "পাতা আগা থেকে কমলা-হলুদ হয়, গাছ খাটো থাকে।"),
    "tomato__bacterial_spot": ("Bacterial spot (Xanthomonas)", "টমেটোর ব্যাকটেরিয়াজনিত দাগ রোগ", "bacteria", "Many small dark greasy spots, often with a yellow edge.", "অনেক ছোট গাঢ় তেলতেলে দাগ, প্রায়ই কিনারা হলুদ।"),
    "tomato__early_blight": ("Early blight (Alternaria solani)", "টমেটোর আগাম ধসা রোগ (আর্লি ব্লাইট)", "fungus", "Dark brown spots with rings like a target, first on the lower leaves.", "গাঢ় বাদামি দাগ, ভেতরে গোল গোল রিং; আগে নিচের পাতায় হয়।"),
    "tomato__late_blight": ("Late blight (Phytophthora infestans)", "টমেটোর নাবি ধসা রোগ (লেট ব্লাইট)", "mildew", "Large water-soaked patches that turn brown-black quickly.", "বড় পানিভেজা দাগ, দ্রুত বাদামি-কালো হয়ে যায়।"),
    "tomato__leaf_curl": ("Yellow leaf curl virus (TYLCV)", "টমেটোর হলুদ পাতা কোঁকড়ানো ভাইরাস", "virus", "Small leaves with yellow edges that curl upward.", "পাতা ছোট, কিনারা হলুদ ও ওপরের দিকে কোঁকড়ানো।"),
    "tomato__leaf_miner": ("Leaf miner", "টমেটোর পাতা সুড়ঙ্গকারী পোকা", "pest", "Winding pale tunnels inside the leaf.", "পাতার ভেতরে আঁকাবাঁকা সাদাটে সুড়ঙ্গ।"),
    "tomato__leaf_mold": ("Leaf mold (Passalora fulva)", "টমেটোর পাতার ছাতা রোগ (লিফ মোল্ড)", "mildew", "Pale yellow patches above and olive velvet growth below.", "ওপরে হালকা হলুদ দাগ, নিচে জলপাই রঙের মখমলের মতো আস্তরণ।"),
    "tomato__magnesium_deficiency": ("Magnesium deficiency", "টমেটোর ম্যাগনেসিয়ামের ঘাটতি", "deficiency", "Yellow between the veins of older leaves while the veins stay green.", "পুরনো পাতায় শিরা সবুজ থাকে, মাঝখান হলুদ হয়।"),
    "tomato__mosaic_virus": ("Mosaic virus", "টমেটোর মোজাইক ভাইরাস", "virus", "Light and dark green mottling, narrow or wrinkled leaves.", "হালকা ও গাঢ় সবুজের ছোপ, পাতা সরু বা কুঁচকানো।"),
    "tomato__septoria": ("Septoria leaf spot", "টমেটোর সেপ্টোরিয়া পাতার দাগ রোগ", "fungus", "Many small round spots with a grey centre and dark edge.", "অনেক ছোট গোল দাগ, মাঝখান ধূসর ও কিনারা গাঢ়।"),
    "tomato__spider_mites": ("Spider mites", "টমেটোর মাকড়ের আক্রমণ", "pest", "Fine pale dots and thin webs, mostly below the leaf.", "সূক্ষ্ম ফ্যাকাশে বিন্দু ও পাতলা জাল, বেশি পাতার নিচে।"),
    "tomato__spotted_wilt": ("Spotted wilt virus (TSWV)", "টমেটোর স্পটেড উইল্ট ভাইরাস", "virus", "Bronze patches and small rings on young leaves, then drooping.", "কচি পাতায় তামাটে দাগ ও ছোট রিং, তারপর ঢলে পড়ে।"),
}


def describe(class_key: str) -> dict:
    crop, condition = class_key.split("__", 1)
    crop_en, crop_bn = CROPS[crop]
    if condition == "healthy":
        entry = ("Healthy", f"সুস্থ {crop_bn} গাছ", "healthy", "Even green leaf without spots, holes or curling.", "পাতা সমান সবুজ, দাগ, ছিদ্র বা কোঁকড়ানো নেই।")
    else:
        entry = DISEASES[class_key]
    cause, organic_en, organic_bn, chemical_en, chemical_bn = GROUPS[entry[2]]
    return {
        "crop": crop_en, "crop_bn": crop_bn, "is_healthy": condition == "healthy", "cause": cause,
        "name_en": f"{crop_en}: {entry[0]}", "name_bn": entry[1],
        "symptoms": entry[3], "symptoms_bn": entry[4],
        "organic": organic_en, "organic_bn": organic_bn, "chemical": chemical_en, "chemical_bn": chemical_bn,
    }
