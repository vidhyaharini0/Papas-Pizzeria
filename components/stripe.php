<?php
require_once __DIR__ . '/cfg.php';
// Minimal Stripe Checkout helper (no Composer needed; uses PHP's cURL).
// Set STRIPE_SECRET_KEY as an environment variable. TEST keys only (sk_test_...).
// Live keys are refused unless you deliberately set STRIPE_ALLOW_LIVE=1.

function stripe_key(){
   $key = cfg('STRIPE_SECRET_KEY');
   if(!$key){ return ''; }
   if(strpos($key, 'sk_test_') !== 0 && cfg('STRIPE_ALLOW_LIVE') !== '1'){ return ''; }
   return $key;
}

function stripe_enabled(){
   return stripe_key() !== '';
}

function app_base_url(){
   $url = cfg('APP_URL');
   if($url){ return rtrim($url, '/'); }
   $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
         || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
   $dir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
   // Folder names with spaces (e.g. "Papas Pizzeria V4") must be URL-encoded for Stripe.
   $dir = implode('/', array_map('rawurlencode', explode('/', $dir)));
   return ($https ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . $dir;
}

// Returns the decoded JSON answer, or ['error' => ['message' => ...]] on failure.
function stripe_request($method, $path, $params = []){
   $base = cfg('STRIPE_API_BASE') ?: 'https://api.stripe.com';
   $ch = curl_init($base . $path);
   curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
   curl_setopt($ch, CURLOPT_USERPWD, stripe_key() . ':');
   curl_setopt($ch, CURLOPT_TIMEOUT, 20);
   if($method === 'POST'){
      curl_setopt($ch, CURLOPT_POST, true);
      curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($params));
   }
   $body = curl_exec($ch);
   if($body === false){
      $err = curl_error($ch);
      curl_close($ch);
      return ['error' => ['message' => 'Could not reach Stripe: ' . $err]];
   }
   curl_close($ch);
   $data = json_decode($body, true);
   return is_array($data) ? $data : ['error' => ['message' => 'Unexpected answer from Stripe']];
}
