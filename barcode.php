<?php
// Pola Code 39: w = garis/spasi lebar, n = sempit (urutan: bar,spasi,bar,spasi,...)
function code39($txt, $h = 60, $w = 2) {
  static $t = ['0'=>'nnnwwnwnn','1'=>'wnnwnnnnw','2'=>'nnwwnnnnw','3'=>'wnwwnnnnn','4'=>'nnnwwnnnw','5'=>'wnnwwnnnn',
   '6'=>'nnwwwnnnn','7'=>'nnnwnnwnw','8'=>'wnnwnnwnn','9'=>'nnwwnnwnn','A'=>'wnnnnwnnw','B'=>'nnwnnwnnw','C'=>'wnwnnwnnn',
   'D'=>'nnnnwwnnw','E'=>'wnnnwwnnn','F'=>'nnwnwwnnn','G'=>'nnnnnwwnw','H'=>'wnnnnwwnn','I'=>'nnwnnwwnn','J'=>'nnnnwwwnn',
   'K'=>'wnnnnnnww','L'=>'nnwnnnnww','M'=>'wnwnnnnwn','N'=>'nnnnwnnww','O'=>'wnnnwnnwn','P'=>'nnwnwnnwn','Q'=>'nnnnnnwww',
   'R'=>'wnnnnnwwn','S'=>'nnwnnnwwn','T'=>'nnnnwnwwn','U'=>'wwnnnnnnw','V'=>'nwwnnnnnw','W'=>'wwwnnnnnn','X'=>'nwnnwnnnw',
   'Y'=>'wwnnwnnnn','Z'=>'nwwnwnnnn','-'=>'nwnnnnwnw','.'=>'wwnnnnwnn',' '=>'nwwnnnwnn','*'=>'nwnnwnwnn'];
  $x = 10 * $w; $bars = '';
  foreach (str_split('*' . strtoupper($txt) . '*') as $ch) {
    foreach (str_split($t[$ch] ?? $t['-']) as $k => $c) {
      $wd = ($c == 'w' ? 3 : 1) * $w;
      if ($k % 2 == 0) $bars .= "<rect x='$x' width='$wd' height='$h' fill='#000'/>";
      $x += $wd;
    }
    $x += $w;
  }
  $W = $x + 10 * $w - $w;
  return "<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 $W $h' width='100%' preserveAspectRatio='none' style='display:block;max-width:{$W}px'><rect width='$W' height='$h' fill='#fff'/>$bars</svg>";
}
// Code 128 (subset B: ASCII 32-126, termasuk huruf besar/kecil, angka, tanda minus)
function code128($txt, $h = 60, $w = 2) {
  static $P = ['11011001100','11001101100','11001100110','10010011000','10010001100','10001001100','10011001000','10011000100','10001100100','11001001000','11001000100','11000100100','10110011100','10011011100','10011001110','10111001100','10011101100','10011100110','11001110010','11001011100','11001001110','11011100100','11001110100','11101101110','11101001100','11100101100','11100100110','11101100100','11100110100','11100110010','11011011000','11011000110','11000110110','10100011000','10001011000','10001000110','10110001000','10001101000','10001100010','11010001000','11000101000','11000100010','10110111000','10110001110','10001101110','10111011000','10111000110','10001110110','11101110110','11010001110','11000101110','11011101000','11011100010','11011101110','11101011000','11101000110','11100010110','11101101000','11101100010','11100011010','11101111010','11001000010','11110001010','10100110000','10100001100','10010110000','10010000110','10000101100','10000100110','10110010000','10110000100','10011010000','10011000010','10000110100','10000110010','11000010010','11001010000','11110111010','11000010100','10001111010','10100111100','10010111100','10010011110','10111100100','10011110100','10011110010','11110100100','11110010100','11110010010','11011011110','11011110110','11110110110','10101111000','10100011110','10001011110','10111101000','10111100010','11110101000','11110100010','10111011110','10111101110','11101011110','11110101110','11010000100','11010010000','11010011100'];
  $txt = preg_replace('/[^\x20-\x7e]/', '-', (string)$txt);
  $v = [104]; $sum = 104;                       // 104 = karakter awal subset B
  foreach (str_split($txt) as $i => $ch) { $c = ord($ch) - 32; $v[] = $c; $sum += $c * ($i + 1); }
  $v[] = $sum % 103;                            // karakter cek
  $bits = ''; foreach ($v as $c) $bits .= $P[$c];
  $bits .= '1100011101011';                     // karakter stop
  $x = 10 * $w; $bars = ''; $n = strlen($bits);
  for ($k = 0; $k < $n;) {
    $j = $k; while ($j < $n && $bits[$j] == $bits[$k]) $j++;
    if ($bits[$k] == '1') $bars .= "<rect x='" . ($x + $k * $w) . "' width='" . (($j - $k) * $w) . "' height='$h' fill='#000'/>";
    $k = $j;
  }
  $W = $x * 2 + $n * $w;
  return "<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 $W $h' width='100%' preserveAspectRatio='none' shape-rendering='crispEdges' style='display:block;max-width:{$W}px'><rect width='$W' height='$h' fill='#fff'/>$bars</svg>";
}
// Buat unit yang belum ada agar jumlah unit = stok tersedia + sedang dipinjam.
// Contoh: Laptop Praktik stok 10 -> BRG-001-001 ... BRG-001-010 (setiap unit kodenya berbeda)
function sinkron() {
  foreach (q("SELECT id_barang FROM barang")->fetchAll() as $x) {
    $s = q("CALL sp_sinkron_unit(?)", [$x['id_barang']]);
    $s->closeCursor();
  }
}
