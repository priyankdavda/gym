<?php
// Is file ko "config.php" naam se copy karein aur neeche ki values bharein.
// config.php kabhi kisi ko share na karein (isme database ka password hai).
return [
    // MySQL (cPanel > MySQL Databases mein banaya hua)
    'db_host' => 'localhost',
    'db_port' => 3306,
    'db_name' => 'cpaneluser_gymplan',
    'db_user' => 'cpaneluser_gym',
    'db_pass' => 'yahan-database-ka-password',

    // Naye account banane ki permission. Sirf aap use karein to false kar dein (account ban jane ke baad).
    'allow_register' => true,
    // Khaali chhodne par koi bhi account bana sakta hai. Kuch likhenge to register karte waqt ye "invite code" poochha jayega.
    'register_code' => '',

    // Ek IP/email se 15 minute mein kitne galat password-login ke baad rok diya jaye
    // PIN / password bhool jane par email + naya PIN/password se reset (koi verification nahi). Band karne ke liye false.
    'open_reset' => true,

    'max_failed_logins' => 10,
    // PIN-login ke liye (PIN chhota hota hai, isliye limit sakht). 15 minute mein itne galat PIN ke baad rok
    // Itne galat PIN ke baad PIN band ho jata hai, jab tak password se login na ho
    // Ek IP se ek ghante mein kitne naye account
    'max_registrations_per_hour' => 5,

    // Cloudflare jaisi service ke peeche ho to asli IP ka header, jaise 'HTTP_CF_CONNECTING_IP'. Warna khaali.
    'ip_header' => '',

    // api.php?action=health se setup check hota hai. Sab theek chalne par false kar sakte hain.
    'health' => true,
];
