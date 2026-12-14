GYM PLAN: PHP SITE, PIN / PASSWORD LOGIN AUR MySQL
==================================================

Ye zip taiyar hai: api/config.php mein database ki details pehle se bhari hain.
Bas upload karna hai, kuch setup karne ki zarurat nahi.

UPLOAD KAISE KAREIN
-------------------
1. File Manager mein site ka folder kholein (gym.omvantara.com ya test.gym.omvantara.com).
2. Zip ko wahin upload karein aur "Extract" karein (purani files overwrite hone dein).
3. Purana  index.html  hai to DELETE kar dein (ab index.php chalta hai; .htaccess bhi usse hata deta hai).
4. Site kholein aur browser ko refresh kar lein (phone par tab band karke dobara kholein).

NAYA KYA HAI
------------
- Login: sirf PIN (keypad) se, email ki zarurat nahi. Password tab se email + password bhi chalta hai.
- PIN lock hata diya gaya hai: galat PIN par bas ek chhota intezaar hota hai, koi lock nahi lagta.
- Menu (upar daayein, gol button): Bhasha (Hinglish / English / Hindi), Theme (Auto / Light / Dark),
  PIN set/badlein/hatayein, Password badlein, Email badlein, Sync, Backup, System check, Logout, Account hataayein.
- PIN: 6 se 8 ank. Badalne ke liye "abhi ka PIN ya password" dena padta hai. Do accounts ka PIN ek jaisa nahi ho sakta.
- Rang: Ember fade (kaala, laal, orange) with liquid effect; naya logo (dumbbell) site, tab icon aur phone ke app icon mein.
- PIN / password / email badalne par success screen aur upar message dikhta hai. Koi galti ho to wajah ke saath code
  (jaise bad_login 401) bhi dikhta hai, taaki problem turant samajh aaye.
- Workout mode: bada "Set ho gaya" button neeche; ungli se left/right swipe karke agla/pichla exercise (Chest ke baad Back ya
  koi bhi). Exercise poori hote hi button hara ho jata hai. Swipe smooth chalta hai, keyboard ke arrow keys bhi.
- Aaj ka plan badlo (Dashboard): Din A/B/C mein se kuch aur karna, "gym nahi gaya" (wajah ke saath), ya "kal miss hua".
  Plan ka cycle us hisaab se aage badhta hai.
- Muscle focus: muscle chunein (Seena, Peeth, Biceps... ya Push/Pull/Legs), unhi ke exercise dikhte hain, "Workout shuru" se
  seedha workout mode.
- Din ka record: jis din gym nahi ja paye ya ghar par kiya, baad mein exercise (sets/weight/reps), kaisa laga (energy, dard),
  note, pani, steps, neend aur weight bhar sakte hain. Pichle 30 din tak.
- PIN ya password bhool gaye: login page par "PIN ya password bhool gaye?" > email + naya PIN/password. Koi verification nahi
  (aapka faisla). Isse band karne ke liye api/config.php mein 'open_reset' => false likhein.
- Menu > Display: "Kam motion" (animation aur blur band, purane phone par smooth) aur "Compact list" (chhoti photo).
- Liquid glass look: rang-birangi behti roshni ke upar sheesha jaise cards, chamakte graph, pill wale login fields aur blob button.
  Desktop par icon wala side menu (upar ke button se chhota ho jata hai) aur do-column dashboard.
- Dashboard par progress ke graph: weight, 8 hafte ke workout, 14 din ki habits, steps, pani, protein, muscle volume.
- Bhasha badalne par menu, login, dashboard, tracking aur buttons badal jate hain. Exercise ke lambe steps aur diet ke
  lambe paragraph Hinglish mein hi rehte hain.

PEHLI BAAR (naya khali database ho tab)
---------------------------------------
Agar database mein koi account nahi hai to api/config.php mein  admin_email / admin_password / admin_pin  ki 3 lines se
"//" hata kar apni details likhein. Site pehli baar kholte hi tables aur pehla account bana deti hai, aur password/PIN ki
lines config se apne aap hat jati hain. Jis database mein account pehle se hai wahan kuch karne ki zarurat nahi.

CHECK KARNA HO TO
-----------------
https://aapki-site/api/api.php?action=health   ->  "ok": true  aana chahiye.
Login ke baad Menu > System check > "Check chalayein": 13 cheezein ek saath check hoti hain.
Agar site par "Abhi connect nahi ho paya (code ...)" likha aaye to code ke saamne hint bhi likha hota hai:
  1045 = database user/password galat      1049 = database ka naam galat
  1044 / 1142 = user ko ALL PRIVILEGES nahi mile (cPanel > MySQL Databases > Add User To Database)
  2002 = host galat (aam taur par localhost)

DUSRE LOGON KO JODNA (agar chahiye)
-----------------------------------
api/config.php mein  'allow_register' => true  aur  'register_code' => 'koi-gupt-code'.
Tab login page par "Naya account" aayega aur invite code poochega. Kaam hone par dobara false kar dein.

SURAKSHA
--------
- Bina login ke plan/diet/tracking kisi ko nahi milti (page server par hi tay hota hai, sirf login ke baad bheja jata hai).
- config.php, lib.php, schema.sql aur private/ folder web se band hain (.htaccess). private/ ki PHP files direct kholne par
  .htaccess na chale tab bhi 403 deti hain.
- Passwords aur PIN hash hokar save hote hain. Session cookie HttpOnly hai. Password ki galat koshishein limit hoti hain.
- PIN lock na hone se PIN sirf suvidha hai: lamba (8 ank) aur andaza lagane mein mushkil rakhein. Asli suraksha password hai.
- Ye zip aur api/config.php kisi ko share na karein (database ka password isme hai).
- Password bhoolne par email se reset abhi nahi hai. PIN yaad ho to PIN se login karke Menu > Password badlein.
  Dono bhool gaye to phpMyAdmin mein  users  table ki row delete karein aur config.php mein admin_* lines chalu karein.
- Database ka backup (cPanel > Backup ya phpMyAdmin > Export) kabhi-kabhi le lein.

DATA KAISE MERGE HOTA HAI
-------------------------
- Har cheez (jaise weight ka box, ek din ki habits) ke liye jo badlav naya hai wahi rakha jata hai.
- Weight log aur exercise history do device par alag-alag badli ho to dono ki entries (tarikh ke hisaab se) jud jati hain.
