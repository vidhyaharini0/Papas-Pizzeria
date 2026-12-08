<?php
// Reads a setting (database login, Stripe key, ...).
// Order: 1) real environment variable (Docker, Railway)  2) config.php in the site's main folder.
// config.php works on hosts that block putenv(), such as InfinityFree. It must return an array.

function cfg($key, $default = false){
   static $file = null;
   if($file === null){
      $path = __DIR__ . '/../config.php';
      $file = [];
      if(file_exists($path)){
         $loaded = include $path;
         if(is_array($loaded)){ $file = $loaded; }
      }
   }
   $value = getenv($key);
   if($value !== false && $value !== ''){ return $value; }
   if(isset($file[$key]) && $file[$key] !== ''){ return $file[$key]; }
   return $default;
}
