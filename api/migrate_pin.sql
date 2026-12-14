-- Sirf un logon ke liye jinhone pehle wala schema.sql import kar liya tha (PIN login nahi tha).
-- phpMyAdmin > apna database > "SQL" tab mein ye paste karke "Go" dabayein. Ek hi baar chalana hai.
ALTER TABLE users
  ADD COLUMN pin_hash  VARCHAR(255) NULL AFTER pass_hash,
  ADD COLUMN pin_fails SMALLINT UNSIGNED NOT NULL DEFAULT 0 AFTER pin_hash;
