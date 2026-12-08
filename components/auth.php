<?php
// Password helpers.
// New passwords are stored with password_hash() (bcrypt). Accounts created before this change
// still have a 40-character SHA-1 hash; they can log in once, and are then upgraded
// to the modern hash automatically.

function pw_hash($plain){
   return password_hash($plain, PASSWORD_DEFAULT);
}

function pw_is_legacy($stored){
   return preg_match('/^[a-f0-9]{40}$/i', (string)$stored) === 1;
}

function pw_verify($plain, $stored){
   if(pw_is_legacy($stored)){
      return hash_equals(strtolower($stored), sha1($plain));
   }
   return password_verify($plain, (string)$stored);
}

function pw_needs_upgrade($stored){
   return pw_is_legacy($stored) || password_needs_rehash((string)$stored, PASSWORD_DEFAULT);
}
