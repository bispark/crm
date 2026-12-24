<?php
/*
* Created on November 21, 2024
*
* Bispark Software Services
* www.bispark.com

* Thanks to https://github.com/mikecao/shorty/blob/master/shorty.php
*/
function shorty_get_url_encoded($url) {
  $ci = & get_instance();
  $ci->load->model('short_urls');
  $id =  $ci->short_urls->create_if_not_exists($url);
  $encoded =   _shorty_encode($id);
  return $ci->config->item('crm_base_url').'?'.$encoded;
}

function shorty_get_url_decoded($str) {
  $ci = & get_instance();
  $ci->load->model('short_urls');
  $id =   _shorty_decode($str);
  $url =  $ci->short_urls->get_url_by_id($id);
  if(!$url) {
    $url = $ci->config->item('cvelectronics_url');
  }
  return $url;
}

function _shorty_encode($n) {
  $ci = & get_instance();
  $padding = $ci->config->item('shorty_padding');
  $salt = $ci->config->item('shorty_salt');
  $k = 0;

  if ($padding > 0 && !empty($salt)) {
    $k = _shorty_get_seed($n, $salt, $padding);
    $n = (int)($k.$n);
  }
  return _shorty_num_to_alpha($n);
}
function _shorty_decode($str) {
  $ci = & get_instance();
  $padding = $ci->config->item('shorty_padding');
  $salt = $ci->config->item('shorty_salt');
  $n = _shorty_alpha_to_num($str);

  return !empty($salt) ? substr($n, $padding) : $n;
}

function _shorty_num_to_alpha($n) {
  $ci = & get_instance();
  $s = $ci->config->item('shorty_chars');

  $b = strlen($s);
  $m = $n % $b;

  if ($n - $m == 0) return substr($s, $n, 1);

  $a = '';

  while ($m > 0 || $n > 0) {
    $a = substr($s, $m, 1).$a;
    $n = ($n - $m) / $b;
    $m = $n % $b;
  }

  return $a;
}

function _shorty_alpha_to_num($a) {
  $ci = & get_instance();
  $s = $ci->config->item('shorty_chars');

  $b = strlen($s);
  $l = strlen($a);

  for ($n = 0, $i = 0; $i < $l; $i++) {
    $n += strpos($s, substr($a, $i, 1)) * pow($b, $l - $i - 1);
  }

  return $n;
}
function _shorty_get_seed($n, $salt, $padding) {
  $hash = md5($n.$salt);
  $dec = hexdec(substr($hash, 0, $padding));
  $num = $dec % pow(10, $padding);
  if ($num == 0) {
    $num = 1;
  }
  $num = str_pad($num, $padding, '0');

  return $num;
}
