/* Language switch (Hinglish = the page as written, English, Hindi).
   The page text is written in Hinglish. For English/Hindi, every text node, aria-label, placeholder and title that matches
   an entry below is swapped, also for content that scripts add later. T('Hinglish text') translates a string in code.
   The long texts (exercise cards, warm-up moves, diet, advanced) are in js/i18n-more.js, which is loaded only for English/Hindi. */
(function () {
  'use strict';
  var KEY = 'gp-lang', LANGS = ['hl', 'en', 'hi'];
  var D = {
    /* ---- navigation ---- */
    'Dashboard': ['Dashboard', 'डैशबोर्ड'], 'Din A · Chest': ['Day A · Chest', 'दिन A · छाती'], 'Din B · Back': ['Day B · Back', 'दिन B · पीठ'], 'Din C · Legs': ['Day C · Legs', 'दिन C · पैर'],
    'Diet plan': ['Diet plan', 'डाइट प्लान'], 'Track': ['Track', 'ट्रैक'], 'Advanced': ['Advanced', 'एडवांस्ड'],
    'Home': ['Home', 'होम'], 'Chest': ['Chest', 'छाती'], 'Back': ['Back', 'पीठ'], 'Legs': ['Legs', 'पैर'], 'Diet': ['Diet', 'डाइट'], 'Zyada': ['More', 'और'],
    'Menu': ['Menu', 'मेन्यू'], 'Menu kholein': ['Open menu', 'मेन्यू खोलें'], 'Upar jaayein': ['Back to top', 'ऊपर जाएं'], 'Band karein': ['Close', 'बंद करें'],
    'Rest': ['Rest', 'आराम'], 'Pichla': ['Previous', 'पिछला'], 'Agla': ['Next', 'अगला'], '← Pichla': ['← Previous', '← पिछला'], 'Agla →': ['Next →', 'अगला →'],
    'Pause': ['Pause', 'रुकें'], 'Chalu karein': ['Resume', 'चालू करें'], 'Fat loss + lean muscle': ['Fat loss + lean muscle', 'फैट लॉस + लीन मसल'],
    /* ---- menu ---- */
    'Bhasha': ['Language', 'भाषा'], 'Theme': ['Theme', 'थीम'], 'Suraksha': ['Security', 'सुरक्षा'], 'Data': ['Data', 'डेटा'], 'Auto': ['Auto', 'ऑटो'], 'Light': ['Light', 'लाइट'], 'Dark': ['Dark', 'डार्क'],
    'PIN set karein': ['Set a PIN', 'PIN सेट करें'], 'PIN badlein': ['Change PIN', 'PIN बदलें'], 'Password badlein': ['Change password', 'पासवर्ड बदलें'], 'Email badlein': ['Change email', 'ईमेल बदलें'],
    'Sirf PIN se login, email nahi chahiye': ['Log in with just the PIN, no email needed', 'सिर्फ PIN से लॉगिन, ईमेल नहीं चाहिए'], 'PIN set hai: sirf PIN se login hota hai': ['PIN is set: log in with just the PIN', 'PIN सेट है: सिर्फ PIN से लॉगिन होता है'],
    'Abhi sync karein': ['Sync now', 'अभी सिंक करें'], 'Backup aur restore': ['Backup & restore', 'बैकअप और रिस्टोर'], 'System check': ['System check', 'सिस्टम चेक'], 'Logout': ['Log out', 'लॉग आउट'],
    'Account hataayein': ['Delete account', 'अकाउंट हटाएं'], 'Wapas': ['Back', 'वापस'], 'Naya PIN (6 se 8 ank)': ['New PIN (6–8 digits)', 'नया PIN (6 से 8 अंक)'], 'Naya PIN dobara': ['Repeat new PIN', 'नया PIN दोबारा'],
    'Abhi ka PIN ya password': ['Current PIN or password', 'अभी का PIN या पासवर्ड'], 'PIN save karein': ['Save PIN', 'PIN सेव करें'], 'PIN hatayein': ['Remove PIN', 'PIN हटाएं'],
    'Is PIN se login hoga, email nahi poochha jayega. 123456 jaisa seedha ya sab ank ek jaise PIN allow nahi. PIN sirf aapke account ka hona chahiye.': ['This PIN logs you in, no email is asked. Simple PINs like 123456 or all the same digit are not allowed.', 'इस PIN से लॉगिन होगा, ईमेल नहीं पूछा जाएगा। 123456 जैसा सीधा या सब अंक एक जैसे PIN मान्य नहीं हैं।'],
    'Purana password': ['Current password', 'पुराना पासवर्ड'], 'Naya password (kam se kam 8 akshar)': ['New password (at least 8 characters)', 'नया पासवर्ड (कम से कम 8 अक्षर)'], 'Password save karein': ['Save password', 'पासवर्ड सेव करें'],
    'Naya email': ['New email', 'नया ईमेल'], 'Abhi ka password': ['Current password', 'अभी का पासवर्ड'], 'Email save karein': ['Save email', 'ईमेल सेव करें'],
    'Ye account aur uska saara data (weight, habits, history) hamesha ke liye hat jayega.': ['This deletes the account and all its data (weight, habits, history) for good.', 'यह अकाउंट और उसका सारा डेटा (वज़न, आदतें, हिस्ट्री) हमेशा के लिए हट जाएगा।'],
    'Account hamesha ke liye hatayein': ['Delete account for good', 'अकाउंट हमेशा के लिए हटाएं'], 'Password': ['Password', 'पासवर्ड'], 'Dikhayein': ['Show', 'दिखाएं'],
    /* ---- login ---- */
    'Apna plan aur tracking dekhne ke liye login karein.': ['Log in to see your plan and tracking.', 'अपना प्लान और ट्रैकिंग देखने के लिए लॉगिन करें।'], 'PIN': ['PIN', 'PIN'], 'Naya account': ['New account', 'नया अकाउंट'],
    'Email': ['Email', 'ईमेल'], 'PIN daalein': ['Enter your PIN', 'अपना PIN डालें'], 'Login': ['Log in', 'लॉगिन'], 'PIN se login': ['Log in with PIN', 'PIN से लॉगिन'], 'Account banayein': ['Create account', 'अकाउंट बनाएं'], 'Invite code': ['Invite code', 'इनवाइट कोड'],
    'PIN tabhi chalega jab aapne login ke baad menu mein PIN set kiya ho. Pehli baar password se login karein.': ['A PIN works only after you set one in the menu. Log in with your password the first time.', 'PIN तभी चलेगा जब आपने लॉगिन के बाद मेन्यू में PIN सेट किया हो। पहली बार पासवर्ड से लॉगिन करें।'],
    /* ---- dashboard ---- */
    'Is hafte': ['This week', 'इस हफ़्ते'], 'Weight': ['Weight', 'वज़न'], 'Aapki details': ['Your details', 'आपकी जानकारी'], 'Profile badlein': ['Edit profile', 'प्रोफ़ाइल बदलें'], 'Menu aur account': ['Menu & account', 'मेन्यू और अकाउंट'],
    'Aapki progress': ['Your progress', 'आपकी प्रगति'], 'Weight ka graph': ['Weight trend', 'वज़न का ग्राफ़'], 'Pichle 8 hafte ke workout': ['Workouts, last 8 weeks', 'पिछले 8 हफ़्ते के वर्कआउट'], 'Pichle 14 din ki habits': ['Habits, last 14 days', 'पिछले 14 दिन की आदतें'],
    'Pichle 7 din ke steps': ['Steps, last 7 days', 'पिछले 7 दिन के स्टेप्स'], 'Pichle 7 din ka pani': ['Water, last 7 days', 'पिछले 7 दिन का पानी'], 'Pichle 7 din ka protein': ['Protein, last 7 days', 'पिछले 7 दिन का प्रोटीन'], 'Is hafte ka volume (sets)': ['This week’s volume (sets)', 'इस हफ़्ते का वॉल्यूम (सेट)'],
    'Is hafte ka goal': ['This week’s goal', 'इस हफ़्ते का लक्ष्य'], 'Habit streak': ['Habit streak', 'आदत स्ट्रीक'], 'Is hafte ke sets': ['Sets this week', 'इस हफ़्ते के सेट'], 'Aaj ka protein': ['Protein today', 'आज का प्रोटीन'], 'Aaj ka pani': ['Water today', 'आज का पानी'], 'Abhi ka weight': ['Current weight', 'अभी का वज़न'],
    'din': ['days', 'दिन'], 'workout': ['workouts', 'वर्कआउट'], 'sets': ['sets', 'सेट'], 'glass': ['glasses', 'गिलास'], 'Shubh raatri': ['Good night', 'शुभ रात्रि'], 'Suprabhat': ['Good morning', 'सुप्रभात'], 'Namaste': ['Hello', 'नमस्ते'], 'Shubh sandhya': ['Good evening', 'शुभ संध्या'],
    'Dost': ['friend', 'दोस्त'], 'weight daalein': ['add weight', 'वज़न डालें'], 'pehli entry': ['first entry', 'पहली एंट्री'], 'shuru se': ['since start', 'शुरू से'], 'Walk': ['Walk', 'वॉक'], 'Rest day': ['Rest day', 'आराम का दिन'], 'Din': ['Day', 'दिन'],
    'Abhi koi weight entry nahi. Subah khali pet weight daalein, yahan trend dikhega.': ['No weight entries yet. Add your morning weight and the trend will show here.', 'अभी कोई वज़न एंट्री नहीं। सुबह खाली पेट वज़न डालें, यहाँ ट्रेंड दिखेगा।'],
    'Pehla weight daalein': ['Add first weight', 'पहला वज़न डालें'], 'Weight daalein / graph': ['Add weight / full graph', 'वज़न डालें / पूरा ग्राफ़'], 'Abhi data nahi': ['No data yet', 'अभी डेटा नहीं'],
    'Shuru': ['Start', 'शुरू'], 'Abhi': ['Now', 'अभी'], 'Farq': ['Change', 'बदलाव'], 'Target': ['Target', 'लक्ष्य'], 'Hafte ka average': ['Weekly average', 'साप्ताहिक औसत'],
    'Account bana': ['Account created', 'अकाउंट बना'], 'Pichla login': ['Last login', 'पिछला लॉगिन'], 'Gym shuru': ['Gym start', 'जिम शुरू'], 'Profile': ['Profile', 'प्रोफ़ाइल'], 'Roz ka target': ['Daily target', 'रोज़ का लक्ष्य'], 'Login PIN': ['Login PIN', 'लॉगिन PIN'], 'Sync': ['Sync', 'सिंक'],
    'Set hai': ['Set', 'सेट है'], 'Set nahi hai': ['Not set', 'सेट नहीं है'], 'Abhi tak nahi hua': ['Not yet', 'अभी तक नहीं हुआ'], 'sab saaf': ['all synced', 'सब सिंक'], 'Aaj': ['Today', 'आज'], 'Aaj par jao': ['Go to today', 'आज पर जाएं'],
    /* ---- track tab ---- */
    'Roz ki habits, weight ka graph, calculator, backup': ['Daily habits, weight graph, calculator, backup', 'रोज़ की आदतें, वज़न का ग्राफ़, कैलकुलेटर, बैकअप'], 'Habits': ['Habits', 'आदतें'], 'din ka streak': ['day streak', 'दिन की स्ट्रीक'],
    '(4 mein se 3 habits roz poori karo)': ['(complete 3 of 4 habits every day)', '(रोज़ 4 में से 3 आदतें पूरी करें)'], 'Pani': ['Water', 'पानी'], '1 glass = 250 ml, target 12 (3 litre)': ['1 glass = 250 ml, target 12 (3 litres)', '1 गिलास = 250 ml, लक्ष्य 12 (3 लीटर)'],
    'Steps': ['Steps', 'स्टेप्स'], 'target 8,000': ['target 8,000', 'लक्ष्य 8,000'], 'Neend (ghante)': ['Sleep (hours)', 'नींद (घंटे)'], 'target 7': ['target 7', 'लक्ष्य 7'], 'Protein': ['Protein', 'प्रोटीन'], 'Whey +24': ['Whey +24', 'व्हे +24'], 'Paneer 100 g +18': ['Paneer 100 g +18', 'पनीर 100 g +18'],
    'Greek yogurt +18': ['Greek yogurt +18', 'ग्रीक योगर्ट +18'], 'Soya 50 g +26': ['Soya 50 g +26', 'सोया 50 g +26'], 'Doodh +8': ['Milk +8', 'दूध +8'], 'Dal/rajma +8': ['Dal/rajma +8', 'दाल/राजमा +8'], 'Jodein': ['Add', 'जोड़ें'], 'Aakhri hatayein': ['Undo last', 'आखिरी हटाएं'],
    'Walk done': ['Walk done', 'वॉक हो गई'], 'Walk hua': ['Walked', 'वॉक हुई'], 'Walk hua ✓ · Hatayein': ['Walked ✓ · Remove', 'वॉक हुई ✓ · हटाएँ'], 'walk hua': ['walked', 'वॉक हुई'],
    'Done mark karein:': ['Mark as done:', 'पूरा हुआ मार्क करें:'], 'Galti se mark hua? Hatayein': ['Marked by mistake? Remove', 'गलती से मार्क हुआ? हटाएँ'],
    'Body': ['Body', 'बॉडी'], 'Muscle chunein': ['Pick a muscle', 'मांसपेशी चुनें'], '↑ Body': ['↑ Body', '↑ बॉडी'], 'Is naam ya filter ka koi exercise nahi mila.': ['No exercise matches this name or filter.', 'इस नाम या फ़िल्टर की कोई एक्सरसाइज़ नहीं मिली।'], 'Body se exercise': ['Exercises by body part', 'शरीर से एक्सरसाइज़'], 'Body par muscle chhuein, uski exercise neeche aa jayengi': ['Tap a muscle on the body to see its exercises', 'शरीर पर मांसपेशी छुएँ, उसकी एक्सरसाइज़ नीचे आ जाएँगी'], 'Body par muscle chhuein, uski exercise yahan aa jayengi.': ['Tap a muscle on the body to see its exercises here.', 'शरीर पर मांसपेशी छुएँ, उसकी एक्सरसाइज़ यहाँ आएँगी।'], 'List par wapas': ['Back to the list', 'सूची पर वापस'], '‹ List par wapas': ['‹ Back to the list', '‹ सूची पर वापस'], 'Saaman': ['Equipment', 'सामान'], 'Sab': ['All', 'सभी'], 'Bina saaman': ['No equipment', 'बिना सामान'], 'Aur': ['Other', 'अन्य'], 'Aur dikhayein': ['Show more', 'और दिखाएँ'], 'Body workout': ['Body workout', 'बॉडी वर्कआउट'], 'Gardan': ['Neck', 'गर्दन'], 'Forearm': ['Forearms', 'अग्रबाहु'], 'Beech ki peeth': ['Middle back', 'बीच की पीठ'], 'Kamar': ['Lower back', 'कमर'], 'Andar ki jaangh': ['Inner thigh', 'अंदर की जाँघ'], 'Bahar ka hip': ['Outer hip', 'बाहर का कूल्हा'], 'Workout ke liye chunein': ['Pick for a workout', 'वर्कआउट के लिए चुनें'], 'Exercise list aa rahi hai…': ['Loading the exercise list…', 'एक्सरसाइज़ सूची आ रही है…'], 'Halke weight se shuru karein': ['Start with a light weight', 'हल्के वज़न से शुरू करें'], 'Sirf body weight': ['Body weight only', 'सिर्फ़ शरीर का वज़न'], 'Bina weight, aaram se': ['No weight, gently', 'बिना वज़न, आराम से'],
    'Workout': ['Workout', 'वर्कआउट'], 'Din ke 60% sets tick karte hi apne aap gina jata hai': ['Counted automatically once 60% of the day’s sets are ticked', 'दिन के 60% सेट टिक होते ही अपने आप गिना जाता है'], 'Nahi hua': ['Not done', 'नहीं हुआ'],
    'Pichle 5 hafte (dabbe par tap karke us din ki habits dekhein)': ['Last 5 weeks (tap a box to see that day)', 'पिछले 5 हफ़्ते (उस दिन की आदतें देखने के लिए बॉक्स दबाएं)'], '4 habits': ['4 habits', '4 आदतें'], 'workout hua': ['workout done', 'वर्कआउट हुआ'],
    'Weight aur kamar': ['Weight & waist', 'वज़न और कमर'], 'Tarikh': ['Date', 'तारीख'], 'Weight (kg)': ['Weight (kg)', 'वज़न (kg)'], 'Kamar (cm)': ['Waist (cm)', 'कमर (cm)'], 'Save': ['Save', 'सेव करें'], 'Profile aur calculator': ['Profile & calculator', 'प्रोफ़ाइल और कैलकुलेटर'],
    'Umar': ['Age', 'उम्र'], 'Sex': ['Sex', 'लिंग'], 'Male': ['Male', 'पुरुष'], 'Female': ['Female', 'महिला'], 'Height (cm)': ['Height (cm)', 'ऊँचाई (cm)'], 'Roz ki activity': ['Daily activity', 'रोज़ की गतिविधि'],
    'Kam: poora din baithe, exercise nahi': ['Low: sitting all day, no exercise', 'कम: पूरा दिन बैठे, एक्सरसाइज़ नहीं'], 'Halki: desk job + hafte mein 1–3 din gym': ['Light: desk job + gym 1–3 days a week', 'हल्की: डेस्क जॉब + हफ़्ते में 1–3 दिन जिम'],
    'Medium: desk job + 4–5 din gym': ['Medium: desk job + gym 4–5 days', 'मध्यम: डेस्क जॉब + 4–5 दिन जिम'], 'Zyada: 6–7 din gym ya physical kaam': ['High: gym 6–7 days or physical work', 'ज़्यादा: 6–7 दिन जिम या शारीरिक काम'],
    'Deficit (roz kitni calories kam)': ['Deficit (calories below maintenance)', 'डेफ़िसिट (रोज़ कितनी कैलोरी कम)'], '300 (dheemi, aaram se)': ['300 (slow and easy)', '300 (धीमा, आराम से)'], '500 (aam, meri salah)': ['500 (typical, recommended)', '500 (आम, मेरी सलाह)'], '700 (tez, thakaan ho sakti hai)': ['700 (fast, may be tiring)', '700 (तेज़, थकान हो सकती है)'],
    'Ye meri target banao': ['Use as my target', 'इसे मेरा लक्ष्य बनाएं'], 'Is hafte ka volume': ['This week’s volume', 'इस हफ़्ते का वॉल्यूम'], 'Account aur sync': ['Account & sync', 'अकाउंट और सिंक'], 'Check chalayein': ['Run check', 'चेक चलाएं'], 'Report copy karein': ['Copy report', 'रिपोर्ट कॉपी करें'],
    'Dobara check karein': ['Run again', 'दोबारा चेक करें'], 'Data backup': ['Data backup', 'डेटा बैकअप'], 'Backup download karein': ['Download backup', 'बैकअप डाउनलोड करें'], 'Backup wapas laayein': ['Restore backup', 'बैकअप वापस लाएं'], 'Saara data mitayein': ['Erase all data', 'सारा डेटा मिटाएं'],
    'Muscle': ['Muscle', 'मसल'], 'Direct sets / hafta': ['Direct sets / week', 'डायरेक्ट सेट / हफ़्ता'], 'Kahan se': ['Source', 'कहाँ से'], 'Seena': ['Chest', 'छाती'], 'Peeth': ['Back', 'पीठ'], 'Kandhe': ['Shoulders', 'कंधे'], 'Aage ki jaanghein': ['Quads', 'आगे की जाँघें'], 'Peeche ki jaanghein': ['Hamstrings', 'पीछे की जाँघें'], 'Pindliyan': ['Calves', 'पिंडलियाँ'], 'Pet': ['Abs', 'पेट'],
    'Tarikh chunein.': ['Pick a date.', 'तारीख चुनें।'],
    /* ---- workout mode, timer ---- */
    'Workout mode shuru karein': ['Start workout mode', 'वर्कआउट मोड शुरू करें'], 'Aaj ki list': ['Today’s list', 'आज की लिस्ट'], 'Weight (kg) ': ['Weight (kg)', 'वज़न (kg)'], 'Reps': ['Reps', 'रेप्स'], 'Sets × Reps': ['Sets × Reps', 'सेट × रेप्स'], 'Steps ': ['Steps', 'स्टेप्स'],
    'Form video dekhein': ['Watch form video', 'फ़ॉर्म वीडियो देखें'], '▶ Form video dekhein': ['▶ Watch form video', '▶ फ़ॉर्म वीडियो देखें'], 'Grip kaise rakhein': ['How to grip', 'ग्रिप कैसे रखें'], 'Workout mode band karein': ['Close workout mode', 'वर्कआउट मोड बंद करें'], 'Timer band karein': ['Stop timer', 'टाइमर बंद करें'],
    'Phone ki home screen par rakhein': ['Add to your phone’s home screen', 'फ़ोन की होम स्क्रीन पर रखें'], 'Refresh': ['Refresh', 'रीफ़्रेश'],
    /* ---- plan headings ---- */
    'Hafte ka schedule': ['Weekly schedule', 'हफ़्ते का शेड्यूल'], 'Gym mein jaane se pehle': ['Before you go to the gym', 'जिम जाने से पहले'], 'Grip ka asool (chhota)': ['Grip basics (short)', 'ग्रिप का नियम (छोटा)'], 'Roz ka target ': ['Daily target', 'रोज़ का लक्ष्य'],
    '7 din ka menu': ['7-day menu', '7 दिन का मेन्यू'], 'Calories control karne ke tareeke': ['Ways to control calories', 'कैलोरी कंट्रोल के तरीके'], 'Protein ke swaps': ['Protein swaps', 'प्रोटीन के विकल्प'], 'Supplements': ['Supplements', 'सप्लीमेंट्स'], 'Research': ['Research', 'रिसर्च'],
    'Progress track karna': ['Tracking progress', 'प्रगति ट्रैक करना'], 'Kab ruk jaana hai': ['When to stop', 'कब रुकना है'], 'Plateau aaye to': ['If you hit a plateau', 'अगर प्रगति रुक जाए'], 'Cardio aur steps': ['Cardio & steps', 'कार्डियो और स्टेप्स'],
    'Mon se Sat: roz kaunse 2 muscle': ['Mon–Sat: which 2 muscles each day', 'सोम से शनि: रोज़ कौन सी 2 मसल'], 'Veg, no egg, dairy ke saath': ['Veg, no egg, with dairy', 'वेज, बिना अंडा, डेयरी के साथ'], 'Bahar khana, weekend, aur diet rules': ['Eating out, weekends and diet rules', 'बाहर खाना, वीकेंड और डाइट नियम'],

    'hafta': ['week', 'हफ़्ता'], 'aage ki date': ['future date', 'आगे की तारीख'], 'Date nahi daali (neeche "Aapne gym kab shuru kiya?" mein daalein)': ['No date set (enter it under “When did you start the gym?” below)', 'तारीख नहीं डाली (नीचे “आपने जिम कब शुरू किया?” में डालें)'],
    'Abhi set nahi (Track tab > Profile aur calculator)': ['Not set yet (Track tab > Profile & calculator)', 'अभी सेट नहीं (ट्रैक टैब > प्रोफ़ाइल और कैलकुलेटर)'],

    'Aaj gym nahi. 20–30 min tez walk aur 8,000+ steps.': ['No gym today. A 20–30 min brisk walk and 8,000+ steps.', 'आज जिम नहीं। 20–30 मिनट तेज़ वॉक और 8,000+ स्टेप्स।'],
    'Upar "Aapne gym kab shuru kiya?" mein date daalein, to site rotation, deload aur miss hue din khud sambhal legi.': ['Enter the date under “When did you start the gym?” above and the site will handle rotation, deload and missed days.', 'ऊपर “आपने जिम कब शुरू किया?” में तारीख डालें, साइट रोटेशन, डिलोड और छूटे दिन खुद संभाल लेगी।'],
    'Halki walk': ['Light walk', 'हल्की वॉक'], 'Halki walk, 8,000+ steps': ['Light walk, 8,000+ steps', 'हल्की वॉक, 8,000+ स्टेप्स'], 'Poora rest, 8,000+ steps': ['Full rest, 8,000+ steps', 'पूरा आराम, 8,000+ स्टेप्स'],
    'Date daalein to phase, rotation aur deload apne aap chalenge. Nahi daalein to Phase 1 se shuru karein.': ['Enter a date and phase, rotation and deload run automatically. Without a date, start from Phase 1.', 'तारीख डालें तो फेज़, रोटेशन और डिलोड अपने आप चलेंगे। न डालें तो फेज़ 1 से शुरू करें।'],
    'Aaj ke ticks saaf karein': ['Clear today’s ticks', 'आज के टिक साफ़ करें'], 'Warm-up aur cool-down': ['Warm-up & cool-down', 'वार्म-अप और कूल-डाउन'], 'Warm-up ke moves': ['Warm-up moves', 'वार्म-अप के मूव्स'], 'Cool-down ke moves': ['Cool-down moves', 'कूल-डाउन के मूव्स'],
    'roz ka weight': ['daily weight', 'रोज़ का वज़न'], '7 din ka average': ['7-day average', '7 दिन का औसत'], 'Shuru ka weight': ['Starting weight', 'शुरू का वज़न'], 'Kaunsa muscle zyada': ['Which muscle works most', 'कौन सी मसल ज़्यादा'], 'Galti se bachein:': ['Avoid these mistakes:', 'इन गलतियों से बचें:'],

    'PIN badal gaya': ['PIN changed', 'PIN बदल गया'], 'PIN set ho gaya': ['PIN is set', 'PIN सेट हो गया'], 'Ab login page par sirf is PIN se login ho jayega.': ['From now on this PIN alone logs you in.', 'अब लॉगिन पेज पर सिर्फ इसी PIN से लॉगिन हो जाएगा।'],
    'PIN hata diya': ['PIN removed', 'PIN हटा दिया'], 'Ab email aur password se login karein.': ['Log in with your email and password now.', 'अब ईमेल और पासवर्ड से लॉगिन करें।'],
    'Password badal gaya': ['Password changed', 'पासवर्ड बदल गया'], 'Ab agli baar naye password se login karein. Doosre devices par dobara login karna padega.': ['Use the new password next time. Other devices will need to log in again.', 'अगली बार नए पासवर्ड से लॉगिन करें। दूसरे डिवाइस पर दोबारा लॉगिन करना होगा।'],
    'Email badal gaya': ['Email changed', 'ईमेल बदल गया'], 'Theek hai': ['Done', 'ठीक है'], 'Ho gaya': ['Done', 'हो गया'], 'Naya password purane se alag rakhein.': ['The new password must differ from the old one.', 'नया पासवर्ड पुराने से अलग रखें।'],
    'Server ne sahi jawab nahi diya': ['The server sent an unexpected reply', 'सर्वर ने सही जवाब नहीं दिया'], 'Bahut zyada galat password. 15 minute baad try karein.': ['Too many wrong passwords. Try again in 15 minutes.', 'बहुत ज़्यादा गलत पासवर्ड। 15 मिनट बाद कोशिश करें।'],
    'PIN galat hai, ya is account mein PIN abhi set nahi hai. Pehli baar Password se login karke Menu mein PIN set karein.': ['Wrong PIN, or no PIN is set on this account yet. Log in with your password first, then set a PIN in the menu.', 'PIN गलत है, या इस अकाउंट में PIN अभी सेट नहीं है। पहली बार पासवर्ड से लॉगिन करके मेन्यू में PIN सेट करें।'],
    'Password se login karein': ['Log in with password', 'पासवर्ड से लॉगिन करें'], 'PIN set karke agli baar sirf PIN se login karein. Menu > PIN set karein.': ['Set a PIN to log in with just the PIN next time. Menu > Set a PIN.', 'PIN सेट करें, अगली बार सिर्फ PIN से लॉगिन करें। मेन्यू > PIN सेट करें।'],

    'PIN ya password bhool gaye?': ['Forgot your PIN or password?', 'PIN या पासवर्ड भूल गए?'], 'Naya PIN ya password': ['New PIN or password', 'नया PIN या पासवर्ड'],
    'Email aur naya PIN ya naya password likhein. Koi verification nahi hota, turant badal jata hai.': ['Enter your email and a new PIN or password. There is no verification; it changes right away.', 'ईमेल और नया PIN या नया पासवर्ड लिखें। कोई वेरिफिकेशन नहीं होता, तुरंत बदल जाता है।'],
    'Naya PIN': ['New PIN', 'नया PIN'], 'Naya password': ['New password', 'नया पासवर्ड'], 'Reset karein': ['Reset', 'रीसेट करें'], '← Login par wapas': ['← Back to login', '← लॉगिन पर वापस'],
    'PIN badal gaya. Ab naye PIN se login karein.': ['PIN changed. Log in with the new PIN.', 'PIN बदल गया। अब नए PIN से लॉगिन करें।'], 'Password badal gaya. Ab naye password se login karein.': ['Password changed. Log in with the new password.', 'पासवर्ड बदल गया। अब नए पासवर्ड से लॉगिन करें।'],
    'Is email ka account nahi mila.': ['No account with this email.', 'इस ईमेल का अकाउंट नहीं मिला।'], 'Reset band hai. Admin se sampark karein.': ['Reset is turned off. Contact the admin.', 'रीसेट बंद है। एडमिन से संपर्क करें।'], 'Bahut zyada reset koshishein. Ek ghante baad try karein.': ['Too many reset attempts. Try again in an hour.', 'बहुत ज़्यादा रीसेट कोशिशें। एक घंटे बाद कोशिश करें।'],
    'Aaj ka plan badlo': ['Change today\'s plan', 'आज का प्लान बदलें'],
    'Aaj kuch aur karna hai': ['Do something else today', 'आज कुछ और करना है'],
    'Muscle focus workout': ['Muscle focus workout', 'मसल फ़ोकस वर्कआउट'],
    'Jo muscle chunenge, usi ke exercise milenge': ['Pick muscles and get only their exercises', 'जो मसल चुनेंगे, उसी की एक्सरसाइज़ मिलेंगी'],
    'Ghar par kiya ya baad mein bharna': ['Did it at home, or fill in later', 'घर पर किया या बाद में भरना'],
    'Din ka record: exercise, feel, pani, weight': ['Day record: exercises, how you felt, water, weight', 'दिन का रिकॉर्ड: एक्सरसाइज़, कैसा लगा, पानी, वज़न'],
    'Gym nahi ja paunga': ['I can\'t make it to the gym', 'जिम नहीं जा पाऊँगा'],
    'Wajah (optional)': ['Reason (optional)', 'वजह (वैकल्पिक)'],
    'jaise: office, thakaan, baarish': ['e.g. office, tired, rain', 'जैसे: ऑफिस, थकान, बारिश'],
    'Aaj gym nahi gaya': ['Skipped the gym today', 'आज जिम नहीं गया'],
    'Kal miss hua': ['Missed yesterday', 'कल मिस हुआ'],
    'Aaj ka plan wapas normal karein': ['Reset today\'s plan', 'आज का प्लान वापस सामान्य करें'],
    'Aaj ka plan wapas normal': ['Reset today\'s plan', 'आज का प्लान वापस सामान्य'],
    'Din ka record': ['Day record', 'दिन का रिकॉर्ड'],
    'Din ka record bharein': ['Fill in the day record', 'दिन का रिकॉर्ड भरें'],
    'Gym mein ya ghar par, jo kiya wo yahan bhar dein': ['At the gym or at home, log what you did here', 'जिम में या घर पर, जो किया वो यहाँ भर दें'],
    'Save karein': ['Save', 'सेव करें'],
    'Jis muscle par focus karna hai wo chunein': ['Pick the muscles you want to focus on', 'जिस मसल पर फ़ोकस करना है वो चुनें'],
    'Workout shuru': ['Start workout', 'वर्कआउट शुरू'],
    'Aaj ka weight': ['Today\'s weight', 'आज का वज़न'],
    'jaise 98.6': ['e.g. 98.6', 'जैसे 98.6'],
    'Muscle focus': ['Muscle focus', 'मसल फ़ोकस'],
    'Pani +1': ['Water +1', 'पानी +1'],
    'Plan badlo': ['Change plan', 'प्लान बदलें'],
    'Jaldi kaam': ['Quick actions', 'जल्दी के काम'],
    'Display': ['Display', 'डिस्प्ले'],
    'Kam motion': ['Reduce motion', 'कम मोशन'],
    'Animation aur blur kam: purane phone par smooth': ['Less animation and blur: smoother on older phones', 'एनिमेशन और ब्लर कम: पुराने फ़ोन पर स्मूथ'],
    'Compact list': ['Compact list', 'कॉम्पैक्ट लिस्ट'],
    'Exercise list mein chhoti photo, ek screen par zyada': ['Smaller photos in the exercise list, more on one screen', 'एक्सरसाइज़ लिस्ट में छोटी फ़ोटो, एक स्क्रीन पर ज़्यादा'],
    'Upar se muscle chunein, uske exercise yahan aa jayenge.': ['Pick a muscle above and its exercises appear here.', 'ऊपर से मसल चुनें, उसकी एक्सरसाइज़ यहाँ आ जाएँगी।'],
    'Exercise dhoondhein': ['Search exercises', 'एक्सरसाइज़ खोजें'],
    'Exercise chunein': ['Pick exercises', 'एक्सरसाइज़ चुनें'],
    'Jodein': ['Add', 'जोड़ें'],
    'Saaf karein': ['Clear', 'साफ़ करें'],
    'exercise chune': ['exercises picked', 'एक्सरसाइज़ चुनी'],
    'Seedha in muscles ke exercise': ['Direct exercises for these muscles', 'इन मसल की सीधी एक्सरसाइज़'],
    'Ye bhi madad karte hain': ['These also help', 'ये भी मदद करते हैं'],
    'Is muscle ke liye koi exercise nahi mila.': ['No exercise found for this muscle.', 'इस मसल के लिए कोई एक्सरसाइज़ नहीं मिली।'],
    'Glutes': ['Glutes', 'ग्लूट्स'],
    'Kis din ka record': ['Which day', 'किस दिन का रिकॉर्ड'],
    'Kya hua': ['What happened', 'क्या हुआ'],
    'Gym gaya': ['Went to the gym', 'जिम गया'],
    'Ghar par kiya': ['Did it at home', 'घर पर किया'],
    'Nahi kiya': ['Didn\'t do it', 'नहीं किया'],
    'Konsa workout': ['Which workout', 'कौन सा वर्कआउट'],
    '+ Exercise jodein': ['+ Add exercise', '+ एक्सरसाइज़ जोड़ें'],
    'Aaj kaisa laga': ['How it felt', 'कैसा लगा'],
    'Bahut thaka': ['Very tired', 'बहुत थका'],
    'Thaka': ['Tired', 'थका'],
    'Theek-thaak': ['OK', 'ठीक-ठाक'],
    'Achha': ['Good', 'अच्छा'],
    'Zabardast': ['Great', 'ज़बरदस्त'],
    'Dard nahi': ['No soreness', 'दर्द नहीं'],
    'Halka dard': ['Mild soreness', 'हल्का दर्द'],
    'Zyada dard': ['Heavy soreness', 'ज़्यादा दर्द'],
    'Note (optional)': ['Note (optional)', 'नोट (वैकल्पिक)'],
    'jaise: neend kam thi, kandhe mein halka dard': ['e.g. slept little, mild shoulder ache', 'जैसे: नींद कम थी, कंधे में हल्का दर्द'],
    'Din ka tracking': ['Day tracking', 'दिन की ट्रैकिंग'],
    'Pani (glass)': ['Water (glasses)', 'पानी (गिलास)'],
    'Neend (ghante)': ['Sleep (hours)', 'नींद (घंटे)'],
    'Kal': ['Yesterday', 'कल'],
    'Is din ka workout pehle se record hai:': ['This day\'s workout is already recorded:', 'इस दिन का वर्कआउट पहले से रिकॉर्ड है:'],
    'Naya save karne par update hoga.': ['Saving will update it.', 'नया सेव करने पर अपडेट होगा।'],
    'Sets, weight aur reps wahi likhein jo kiye. Jo exercise nahi ki, uske sets 0 kar dein ya ✕ dabayein.': ['Enter the sets, weight and reps you actually did. Set sets to 0 or tap ✕ for exercises you skipped.', 'जो सेट, वज़न और रेप्स किए वही लिखें। जो एक्सरसाइज़ नहीं की, उसके सेट 0 कर दें या ✕ दबाएँ।'],
    'Din ya Muscle focus chunein, ya exercise jodein.': ['Pick a day or Muscle focus, or add exercises.', 'दिन या मसल फ़ोकस चुनें, या एक्सरसाइज़ जोड़ें।'],
    'Kam se kam ek exercise ke sets likhein, ya "Nahi kiya" chunein.': ['Enter sets for at least one exercise, or choose “Didn\'t do it”.', 'कम से कम एक एक्सरसाइज़ के सेट लिखें, या “नहीं किया” चुनें।'],
    'Din ka record save ho gaya (workout nahi hua).': ['Day record saved (no workout).', 'दिन का रिकॉर्ड सेव हो गया (वर्कआउट नहीं हुआ)।'],
    'Theek hai. Ye workout agle training din par shift ho gaya.': ['Okay. This workout moved to the next training day.', 'ठीक है। ये वर्कआउट अगले ट्रेनिंग दिन पर शिफ्ट हो गया।'],
    'Theek hai, note ho gaya.': ['Okay, noted.', 'ठीक है, नोट हो गया।'],
    'Aaj ka plan wapas normal.': ['Today\'s plan is back to normal.', 'आज का प्लान वापस सामान्य।'],
    'Weight 20 se 400 kg ke beech daalein.': ['Enter a weight between 20 and 400 kg.', 'वज़न 20 से 400 kg के बीच डालें।'],
    'Kam se kam 1 exercise chunein.': ['Pick at least 1 exercise.', 'कम से कम 1 एक्सरसाइज़ चुनें।'],
    'Kam motion chalu: animation aur blur kam.': ['Reduce motion is on: less animation and blur.', 'कम मोशन चालू: एनिमेशन और ब्लर कम।'],
    'Poora animation chalu.': ['Full animation is on.', 'पूरा एनिमेशन चालू।'],
    'Compact list chalu: photo chhoti.': ['Compact list is on: smaller photos.', 'कॉम्पैक्ट लिस्ट चालू: फ़ोटो छोटी।'],
    'Compact list band.': ['Compact list is off.', 'कॉम्पैक्ट लिस्ट बंद।'],
    'Exercise poori ✓ · Agla →': ['Exercise complete ✓ · Next →', 'एक्सरसाइज़ पूरी ✓ · अगला →'],
    'Workout khatam ✓': ['Finish workout ✓', 'वर्कआउट खत्म ✓'],
    'Workout khatam': ['Workout finished', 'वर्कआउट खत्म'],
    '← → swipe karke exercise badlein': ['← → swipe to change exercise', '← → स्वाइप करके एक्सरसाइज़ बदलें'],
    '← swipe karein: agla exercise': ['← swipe for the next exercise', '← स्वाइप करें: अगली एक्सरसाइज़'],
    '← swipe karke workout khatam karein': ['← swipe to finish the workout', '← स्वाइप करके वर्कआउट खत्म करें'],
    'Ab cool-down karein, pani piyein aur protein poora karein.': ['Now cool down, drink water and finish your protein.', 'अब कूल-डाउन करें, पानी पिएं और प्रोटीन पूरा करें।'],
    'Cool-down shuru': ['Start cool-down', 'कूल-डाउन शुरू'],
    'Warm-up, muscle release aur cool-down': ['Warm-up, muscle release and cool-down', 'वॉर्म-अप, मसल रिलीज़ और कूल-डाउन'],
    'Muscle release + cool-down': ['Muscle release + cool-down', 'मसल रिलीज़ + कूल-डाउन'],
    'Warm-up': ['Warm-up', 'वॉर्म-अप'],
    'Warm-up shuru': ['Start warm-up', 'वॉर्म-अप शुरू'],
    'Warm-up shuru (~4 min)': ['Start warm-up (~4 min)', 'वॉर्म-अप शुरू (~4 मिनट)'],
    'Cool-down shuru (~6 min)': ['Start cool-down (~6 min)', 'कूल-डाउन शुरू (~6 मिनट)'],
    'Cardio': ['Cardio', 'कार्डियो'],
    'Muscle release': ['Muscle release', 'मसल रिलीज़'],
    'Mere paas foam roller hai': ['I have a foam roller', 'मेरे पास फ़ोम रोलर है'],
    'Rest ya walk din: general routine': ['Rest or walk day: general routine', 'रेस्ट या वॉक का दिन: सामान्य रूटीन'],
    'General warm-up ke moves': ['General warm-up moves', 'सामान्य वॉर्म-अप के मूव'],
    'General cool-down ke moves': ['General cool-down moves', 'सामान्य कूल-डाउन के मूव'],
    'Aaj ka suggestion': ['Today\'s suggestion', 'आज का सुझाव'],
    'Cardio log karein': ['Log cardio', 'कार्डियो लॉग करें'],
    'Cardio save karein': ['Save cardio', 'कार्डियो सेव करें'],
    'Cardio save ho gaya': ['Cardio saved', 'कार्डियो सेव हो गया'],
    'Session hata diya': ['Session removed', 'सेशन हटा दिया'],
    'Pichle sessions': ['Recent sessions', 'पिछले सेशन'],
    'Heart-rate zones': ['Heart-rate zones', 'हार्ट-रेट ज़ोन'],
    'Sessions': ['Sessions', 'सेशन'],
    'Calories (andaza)': ['Calories (estimate)', 'कैलोरी (अंदाज़ा)'],
    'Halka': ['Light', 'हल्का'],
    'Madhyam': ['Medium', 'मध्यम'],
    'Tez': ['Hard', 'तेज़'],
    'Minutes': ['Minutes', 'मिनट'],
    'Cardio panel kholein': ['Open the cardio panel', 'कार्डियो पैनल खोलें'],
    'Ab muscle release aur cool-down karein, pani piyein aur protein poora karein.': ['Now do your muscle release and cool-down, drink water and finish your protein.', 'अब मसल रिलीज़ और कूल-डाउन करें, पानी पिएं और प्रोटीन पूरा करें।'],
    'Naya PIN dobara': ['Repeat new PIN', 'नया PIN दोबारा'],
    'Aaj nahi ja paunga': ['I can\'t go today', 'आज नहीं जा पाऊँगा'],
    'Workout shuru karein': ['Start workout', 'वर्कआउट शुरू करें'],
    'Poori list': ['Full list', 'पूरी लिस्ट'],
    'Phir bhi karna hai': ['Do it anyway', 'फिर भी करना है'],
    'Aaj ka workout taiyar hai. Ek-ek exercise screen par, bade buttons, rest timer aur screen on rahegi.': ['Today\'s workout is ready. One exercise per screen, big buttons, a rest timer and the screen stays on.', 'आज का वर्कआउट तैयार है। एक-एक एक्सरसाइज़ स्क्रीन पर, बड़े बटन, रेस्ट टाइमर और स्क्रीन चालू रहेगी।'],
    'Bhool gaye?': ['Forgot?', 'भूल गए?'], 'Side menu chhota ya bada karein': ['Collapse or expand the side menu', 'साइड मेन्यू छोटा या बड़ा करें'], 'Side menu': ['Side menu', 'साइड मेन्यू'], 'Invite code': ['Invite code', 'इनवाइट कोड'],
    'Focus': ['Focus', 'फ़ोकस'], 'Aaj kaunsa muscle?': ['Which muscle today?', 'आज कौन सी मसल?'],
    'Jo muscle chunenge, sirf unhi ke exercise dikhenge: main plan ke bhi aur optional ke bhi. Phir ek tap mein workout shuru.': ['Only exercises for the muscles you pick are shown, from the main plan and the optional ones. Then start the workout in one tap.', 'जो मसल चुनेंगे, सिर्फ उन्हीं की एक्सरसाइज़ दिखेंगी: मुख्य प्लान की भी और ऑप्शनल भी। फिर एक टैप में वर्कआउट शुरू।'],
    'Muscle chunein, phir exercise tick karein': ['Pick muscles, then tick exercises', 'मसल चुनें, फिर एक्सरसाइज़ टिक करें'],
    /* ---- messages ---- */
    'Aakhri sync:': ['Last sync:', 'आखिरी सिंक:'], 'badlav baaki': ['changes pending', 'बदलाव बाकी'], 'badlav server se aaye.': ['changes came from the server.', 'बदलाव सर्वर से आए।'], 'Sab sync hai.': ['Everything is in sync.', 'सब सिंक है।'],
    'Sync ho raha hai...': ['Syncing...', 'सिंक हो रहा है...'], 'Kuch gadbad hui.': ['Something went wrong.', 'कुछ गड़बड़ हुई।'], 'Kuch gadbad hui. Dobara try karein.': ['Something went wrong. Please try again.', 'कुछ गड़बड़ हुई। दोबारा कोशिश करें।'],
    'Server jawab nahi de raha.': ['The server is not responding.', 'सर्वर जवाब नहीं दे रहा।'], 'Internet ya server nahi mil raha.': ['Cannot reach the internet or the server.', 'इंटरनेट या सर्वर नहीं मिल रहा।'],
    'Kuch badlav abhi server tak nahi pahunche (internet?). Phir bhi logout karna hai to "Logout" dobara dabayein, ye badlav is device se hat jayenge.': ['Some changes have not reached the server yet (internet?). To log out anyway, tap “Log out” again; those changes will be lost on this device.', 'कुछ बदलाव अभी सर्वर तक नहीं पहुँचे (इंटरनेट?)। फिर भी लॉग आउट करना है तो “लॉग आउट” दोबारा दबाएं, ये बदलाव इस डिवाइस से हट जाएंगे।'],
    'PIN 6 se 8 ank ka hona chahiye (sirf ank).': ['The PIN must be 6 to 8 digits (numbers only).', 'PIN 6 से 8 अंक का होना चाहिए (सिर्फ अंक)।'], 'PIN mein sabhi ank ek jaise na rakhein.': ['Do not use the same digit everywhere in the PIN.', 'PIN में सभी अंक एक जैसे न रखें।'],
    'PIN 1234 ya 4321 jaisa seedha na rakhein.': ['Do not use a straight run like 1234 or 4321.', 'PIN 1234 या 4321 जैसा सीधा न रखें।'], 'Dono PIN same nahi hain.': ['The two PINs do not match.', 'दोनों PIN एक जैसे नहीं हैं।'],
    'Abhi ka PIN ya password daalein.': ['Enter your current PIN or password.', 'अभी का PIN या पासवर्ड डालें।'], 'Apna password daalein.': ['Enter your password.', 'अपना पासवर्ड डालें।'], 'Ek second...': ['One moment...', 'एक सेकंड...'],
    'PIN set ho gaya. Ab login page par sirf PIN se login kar sakte hain.': ['PIN saved. You can now log in with just the PIN.', 'PIN सेट हो गया। अब सिर्फ PIN से लॉगिन कर सकते हैं।'], 'Abhi ka PIN ya password galat hai.': ['The current PIN or password is wrong.', 'अभी का PIN या पासवर्ड गलत है।'],
    'PIN hatane ke liye abhi ka PIN ya password daalein.': ['To remove the PIN, enter your current PIN or password.', 'PIN हटाने के लिए अभी का PIN या पासवर्ड डालें।'], 'PIN hata diya.': ['PIN removed.', 'PIN हटा दिया।'], 'Dono password daalein.': ['Enter both passwords.', 'दोनों पासवर्ड डालें।'],
    'Naya password kam se kam 8 akshar ka rakhein.': ['The new password needs at least 8 characters.', 'नया पासवर्ड कम से कम 8 अक्षर का रखें।'], 'Password badal gaya. Doosre devices par dobara login karna padega.': ['Password changed. Other devices must log in again.', 'पासवर्ड बदल गया। दूसरे डिवाइस पर दोबारा लॉगिन करना होगा।'],
    'Naya email aur password daalein.': ['Enter the new email and your password.', 'नया ईमेल और पासवर्ड डालें।'], 'Email badal gaya:': ['Email changed:', 'ईमेल बदल गया:'], 'Logout ho raha hai...': ['Logging out...', 'लॉग आउट हो रहा है...'], 'Password daalein.': ['Enter your password.', 'पासवर्ड डालें।'],
    'PIN galat hai.': ['Wrong PIN.', 'PIN गलत है।'], 'Password galat hai.': ['Wrong password.', 'पासवर्ड गलत है।'], 'Email ya password galat hai.': ['Wrong email or password.', 'ईमेल या पासवर्ड गलत है।'], 'Bahut zyada galat koshish. 15 minute baad try karein.': ['Too many wrong attempts. Try again in 15 minutes.', 'बहुत ज़्यादा गलत कोशिशें। 15 मिनट बाद कोशिश करें।'],
    'Pehle login karein.': ['Please log in first.', 'पहले लॉगिन करें।'], 'Ye PIN pehle se kisi aur account mein hai. Doosra PIN rakhein.': ['This PIN is already used by another account. Choose a different one.', 'यह PIN पहले से किसी और अकाउंट में है। दूसरा PIN रखें।'],
    'Email sahi nahi lag raha.': ['That email does not look right.', 'ईमेल सही नहीं लग रहा।'], 'Abhi ka PIN galat hai.': ['The current PIN is wrong.', 'अभी का PIN गलत है।'], 'PIN poora daalein.': ['Enter the full PIN.', 'पूरा PIN डालें।'], 'Ho gaya...': ['Done...', 'हो गया...'], 'Email daalein.': ['Enter your email.', 'ईमेल डालें।'],
    'Server abhi jawab nahi de raha. Thodi der baad try karein.': ['The server is not responding. Please try again shortly.', 'सर्वर अभी जवाब नहीं दे रहा। थोड़ी देर बाद कोशिश करें।'], 'Naya data aaya.': ['New data arrived.', 'नया डेटा आया।'],
    'Logout nahi hua: server tak pahunch nahi paye. Internet aane par dobara Logout dabayein.': ['Not logged out: the server could not be reached. Tap Log out again once you are online.', 'लॉग आउट नहीं हुआ: सर्वर तक नहीं पहुँच पाए। इंटरनेट आने पर दोबारा लॉग आउट दबाएँ।']
  };
  var P = [   /* patterns for text with numbers: [regex, [en, hi]] ($1 $2 are kept) */
    [/^Set (\d+) ho gaya ✓$/, ['Set $1 done ✓', 'सेट $1 पूरा ✓']],
    [/^Aaj ka plan badal gaya: Din ([ABC]) · (.*)$/, ['Today\'s plan changed: Day $1 · $2', 'आज का प्लान बदला: दिन $1 · $2']],
    [/^Weight save ho gaya: (.*) kg$/, ['Weight saved: $1 kg', 'वज़न सेव हुआ: $1 kg']],
    [/^Din ka record save ho gaya: (\d+) sets$/, ['Day record saved: $1 sets', 'दिन का रिकॉर्ड सेव हुआ: $1 सेट']],
    [/^Hua · Muscle focus(?: · (\d+) sets)?$/, [function (m) { return 'Done · Muscle focus' + (m[1] ? ' · ' + m[1] + ' sets' : ''); }, function (m) { return 'हुआ · मसल फ़ोकस' + (m[1] ? ' · ' + m[1] + ' सेट' : ''); }]],
    [/^Pani: (\d+) \/ 12 glass$/, ['Water: $1 / 12 glasses', 'पानी: $1 / 12 गिलास']],
    [/^Aaj · (\w+)$/, ['Today · $1', 'आज · $1']],
    [/^Hafta ([\d–+]+) · (\d+) din$/, ['Week $1 · $2 days', 'हफ़्ता $1 · $2 दिन']],
    [/^· Hafta ([\d–+]+)$/, ['· Week $1', '· हफ़्ता $1']],
    [/^Din ([ABC]) kholein$/, ['Open Day $1', 'दिन $1 खोलें']],
    [/^(\d+) \/ (\d+) workout ho gaye\.?$/, ['$1 / $2 workouts done.', '$1 / $2 वर्कआउट हो गए।']],
    [/^Agla: Din ([ABC]) \((\w+)\)\.?$/, ['Next: Day $1 ($2).', 'अगला: दिन $1 ($2)।']],
    [/^Is hafte ka kaam poora, shabash!$/, ['This week’s work is done, well done!', 'इस हफ़्ते का काम पूरा, शाबाश!']],
    [/^(\d+) sets$/, ['$1 sets', '$1 सेट']],
    [/^(\d+) min pehle$/, ['$1 min ago', '$1 मिनट पहले']], [/^(\d+) ghante pehle$/, ['$1 hours ago', '$1 घंटे पहले']], [/^(\d+) din pehle$/, ['$1 days ago', '$1 दिन पहले']],
    [/^abhi$/, ['just now', 'अभी']], [/^abhi tak nahi$/, ['never', 'अभी तक नहीं']]
  ];
  var DAYS = { Monday: ['Monday', 'सोमवार'], Tuesday: ['Tuesday', 'मंगलवार'], Wednesday: ['Wednesday', 'बुधवार'], Thursday: ['Thursday', 'गुरुवार'], Friday: ['Friday', 'शुक्रवार'], Saturday: ['Saturday', 'शनिवार'], Sunday: ['Sunday', 'रविवार'] };
  var DS = { Mon: ['Mon', 'सोम'], Tue: ['Tue', 'मंगल'], Wed: ['Wed', 'बुध'], Thu: ['Thu', 'गुरु'], Fri: ['Fri', 'शुक्र'], Sat: ['Sat', 'शनि'], Sun: ['Sun', 'रवि'] };
  Object.keys(DAYS).forEach(function (k) { D[k] = DAYS[k]; }); Object.keys(DS).forEach(function (k) { D[k] = DS[k]; });

  var lang = 'hl';
  var moreSrc = (function () { var c = document.currentScript; return c && c.src ? c.src.replace(/i18n\.js(\?|$)/, 'i18n-more.js$1') : 'js/i18n-more.js'; })();
  var moreState = 0, moreWait = [];   // 0 not asked, 1 loading, 2 done (also when it could not be loaded)
  function loadMore(cb) {
    if (moreState === 2) { cb(); return; }
    moreWait.push(cb);
    if (moreState === 1) return;
    moreState = 1;
    var sc = document.createElement('script'), done = function () { if (moreState === 2) return; moreState = 2; var w = moreWait; moreWait = []; w.forEach(function (f) { f(); }); };
    sc.src = moreSrc; sc.onload = done; sc.onerror = done;
    (document.head || document.documentElement).appendChild(sc);
  }
  // js/i18n-more.js calls this: dict = { 'Hinglish text': ['English', 'Hindi'] }, pats = [[/regex/, ['English', 'Hindi']]]
  function add(dict, pats) {
    if (dict) Object.keys(dict).forEach(function (k) { if (!D[k]) D[k] = dict[k]; });
    if (pats) pats.forEach(function (p) { P.push(p); });
  }
  try { var s = localStorage.getItem(KEY); if (LANGS.indexOf(s) >= 0) lang = s; } catch (e) {}
  var idx = function (l) { return l === 'en' ? 0 : 1; };
  function norm(s) { return String(s).replace(/\s+/g, ' ').trim(); }
  var depth = 0;
  function tr(src, l) {
    var k = norm(src); if (!k) return null;
    var e = D[k]; if (e) return e[idx(l)];
    if (depth > 2) return null;
    for (var i = 0; i < P.length; i++) {
      var m = P[i][0].exec(k); if (!m) continue;
      var rep = P[i][1][idx(l)], look = function (x) { if (x == null) return ''; var y; depth++; try { y = tr(x, l); } finally { depth--; } return y == null ? x : y; };   // a part of the text is translated too (a date, a name, a number of minutes)
      // the replacement is a text with $1 $2 (each is looked up in the dictionary) or a function (match, look) for sentences with optional parts
      return typeof rep === 'function' ? rep(m, look) : rep.replace(/\$(\d)/g, function (_, n) { return look(m[+n]); });
    }
    return null;
  }
  function T(s) {
    if (lang === 'hl' || s == null) return s;
    var r = tr(s, lang); if (r == null) return s;
    var t = String(s); return /^\s|\s$/.test(t) ? /^\s*/.exec(t)[0] + r + /\s*$/.exec(t)[0] : r;   // keep the spaces around a piece of a sentence
  }

  var ATTRS = ['aria-label', 'placeholder', 'title', 'alt'];
  var busy = false, mo = null;
  function skip(n) { var p = n.parentNode; return !p || /^(SCRIPT|STYLE|TEXTAREA|NOSCRIPT)$/.test(p.nodeName) || (p.closest && p.closest('[data-notr]')); }
  function doText(n) {
    if (skip(n)) return;
    var cur = n.nodeValue, src = n.__gpo;
    if (src !== undefined && cur !== n.__gpt) src = n.__gpo = cur;          // script changed it: new source text
    if (src === undefined) src = cur;
    if (lang === 'hl') { if (n.__gpo !== undefined && n.nodeValue === n.__gpt) n.nodeValue = n.__gpo; n.__gpo = undefined; return; }
    var r = tr(src, lang);
    if (r == null) { if (n.__gpo !== undefined) { n.__gpo = undefined; } return; }
    var lead = /^\s*/.exec(src)[0], trail = /\s*$/.exec(src)[0];
    n.__gpo = src; n.__gpt = lead + r + trail; if (n.nodeValue !== n.__gpt) n.nodeValue = n.__gpt;
  }
  function doEl(el) {
    for (var i = 0; i < ATTRS.length; i++) {
      var a = ATTRS[i]; if (!el.hasAttribute || !el.hasAttribute(a)) continue;
      var k = '__gpa_' + a, cur = el.getAttribute(a), src = el[k];
      if (src !== undefined && cur !== el[k + 't']) src = el[k] = cur;
      if (src === undefined) src = cur;
      if (lang === 'hl') { if (el[k] !== undefined && cur === el[k + 't']) el.setAttribute(a, el[k]); el[k] = undefined; continue; }
      var r = tr(src, lang);
      if (r != null) { el[k] = src; el[k + 't'] = r; if (cur !== r) el.setAttribute(a, r); }
    }
  }
  /* A sentence with a bold word or a link inside is cut in pieces by its tags. When the whole inner HTML is in the dictionary
     (key = the HTML as the browser writes it), the element is swapped as one piece, so the word order can change. */
  var INLINE = /^(B|STRONG|EM|I|A|SMALL|SPAN|CODE|MARK|U|BR|SUB|SUP)$/, BLOCKY = 'p,div,ul,ol,li,table,section,h1,h2,h3,h4,button,input,select,textarea,img,svg,details,summary,label,form,[id]';
  function inlineMix(el) {
    var tag = false;
    for (var c = el.firstChild; c; c = c.nextSibling) {
      if (c.nodeType === 1) { if (!INLINE.test(c.nodeName) || c.querySelector(BLOCKY)) return false; tag = true; }
      else if (c.nodeType !== 3) return false;
    }
    return tag;
  }
  function doHtml(el) {
    if (!el || el.nodeType !== 1 || /^(SCRIPT|STYLE|TEXTAREA|NOSCRIPT)$/.test(el.nodeName) || (el.closest && el.closest('[data-notr]'))) return false;
    var cur, src = el.__gph;
    if (src === undefined) { if (lang === 'hl' || !inlineMix(el)) return false; cur = el.innerHTML; src = cur; }
    else {
      cur = el.innerHTML;
      if (cur === el.__gpht) { if (lang === 'hl') { el.innerHTML = src; el.__gph = undefined; return false; } if (el.__gphl === lang) return true; }
      else { src = el.__gph = cur; if (lang === 'hl' || !inlineMix(el)) { el.__gph = undefined; return false; } }   // script changed it: new source HTML
    }
    var r = tr(src, lang);
    if (r == null) { el.__gph = undefined; return false; }
    el.__gph = src; el.innerHTML = r; el.__gpht = el.innerHTML; el.__gphl = lang;
    return true;
  }
  function walk(root) {
    if (!root) return;
    if (root.nodeType === 3) { doText(root); return; }
    if (root.nodeType !== 1) return;
    doEl(root); doHtml(root);
    var w = document.createTreeWalker(root, NodeFilter.SHOW_ELEMENT | NodeFilter.SHOW_TEXT, null, false), n;
    while ((n = w.nextNode())) { if (n.nodeType === 3) doText(n); else { doEl(n); doHtml(n); } }
  }
  function apply() {
    busy = true;
    try { document.documentElement.setAttribute('lang', lang === 'en' ? 'en' : lang === 'hi' ? 'hi' : 'hi-Latn'); walk(document.body); } finally { busy = false; }
    if (lang !== 'hl') { var tt = tr(document.title, lang); if (tt) document.title = tt; }   // the tab title
    var root = document.documentElement; root.classList.add('i18n-ready');
    Array.prototype.forEach.call(document.querySelectorAll('button[data-lang]'), function (b) { b.setAttribute('aria-pressed', b.getAttribute('data-lang') === lang ? 'true' : 'false'); });
  }
  function observe() {
    if (mo || !window.MutationObserver) return;
    mo = new MutationObserver(function (list) {
      if (busy || lang === 'hl') return;
      busy = true;
      try {
        list.forEach(function (m) {
          if (m.type === 'characterData') doText(m.target);
          else if (m.type === 'attributes') doEl(m.target);
          else if (!doHtml(m.target)) Array.prototype.forEach.call(m.addedNodes, walk);   // a whole sentence first, then its pieces
        });
      } finally { busy = false; }
    });
    mo.observe(document.body, { childList: true, subtree: true, characterData: true, attributes: true, attributeFilter: ATTRS });
  }
  function set(l) {
    if (LANGS.indexOf(l) < 0) l = 'hl';
    try { if (l === 'hl') localStorage.removeItem(KEY); else localStorage.setItem(KEY, l); } catch (e) {}
    document.documentElement.setAttribute('data-lang', l);
    lang = l;
    if (l === 'hl') { apply(); window.dispatchEvent(new Event('gp-lang')); }
    else loadMore(function () { if (lang === l) { apply(); window.dispatchEvent(new Event('gp-lang')); } });
  }
  window.GPI = { get: function () { return lang; }, set: set, t: T, apply: apply, add: add };
  window.T = T;
  function start() {
    document.documentElement.setAttribute('data-lang', lang); observe();
    if (lang === 'hl') apply(); else loadMore(apply);
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start); else start();
  /* only the language buttons: <html data-lang> must never catch clicks (that blocked links, checkboxes and open/close lists) */
  document.addEventListener('click', function (e) { var b = e.target.closest && e.target.closest('button[data-lang]'); if (b) set(b.getAttribute('data-lang')); });
})();
