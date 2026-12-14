<?php
// Setup ab apne aap hota hai (api/config.php se). Ye file ab kuch nahi karti, delete kar sakte hain.
http_response_code(404);
header('Content-Type: text/plain; charset=utf-8');
echo 'Not found';
