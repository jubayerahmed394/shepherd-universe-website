<?php
// Generates clearly labelled placeholder images (no photography) in brand tones.
// Usage: php tools/make-placeholders.php <output-dir>   (writes .webp for the theme and .jpg for seeding)
[$_, $out] = $argv;
$font = '/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf';
$specs = [
  // name, w, h, bg, fg, label
  ['hero.webp', 2400, 1350, '1B2B40', 'C6A66B', 'HERO PHOTOGRAPH — TO BE SUPPLIED'],
  ['card-a.webp', 1440, 960, 'E9E2D3', '8A7E66', 'PLACEHOLDER IMAGE · 3:2'],
  ['card-b.webp', 1440, 960, 'DCD3C1', '7D7159', 'PLACEHOLDER IMAGE · 3:2'],
  ['card-c.webp', 1440, 960, 'EFEAE0', '8A7E66', 'PLACEHOLDER IMAGE · 3:2'],
  ['portrait-a.webp', 800, 1000, 'DCD3C1', '7D7159', 'DOG PHOTO · 4:5'],
  ['portrait-b.webp', 800, 1000, 'E9E2D3', '8A7E66', 'DOG PHOTO · 4:5'],
  ['square-a.webp', 900, 900, 'EFEAE0', '8A7E66', 'PRODUCT PHOTO · 1:1'],
  ['square-b.webp', 900, 900, 'E9E2D3', '7D7159', 'PRODUCT PHOTO · 1:1'],
];
$hex = fn($im, $h) => imagecolorallocate($im, hexdec(substr($h,0,2)), hexdec(substr($h,2,2)), hexdec(substr($h,4,2)));
foreach ($specs as [$name, $w, $h, $bg, $fg, $label]) {
  $im = imagecreatetruecolor($w, $h);
  imagefilledrectangle($im, 0, 0, $w, $h, $hex($im, $bg));
  $c = $hex($im, $fg);
  $m = (int) round(min($w, $h) * 0.04);
  imagesetthickness($im, max(1, (int) round($w / 900)));
  imagerectangle($im, $m, $m, $w - $m, $h - $m, $c);
  $size = max(12, (int) round($w / 70));
  $box = imagettfbbox($size, 0, $font, $label);
  $tw = $box[2] - $box[0];
  if (str_starts_with($name, 'hero')) {
    // Hero: small label centred at the bottom so it never sits behind the headline.
    $size = (int) round($w / 110);
    $box = imagettfbbox($size, 0, $font, $label);
    imagettftext($im, $size, 0, (int)(($w - ($box[2] - $box[0])) / 2), $h - $m - $size, $c, $font, $label); // centred: survives cover cropping
  } else {
    imagettftext($im, $size, 0, (int)(($w - $tw) / 2), (int)($h / 2 + $size / 2), $c, $font, $label);
  }
  imagewebp($im, "$out/$name", 78);
  imagejpeg($im, "$out/" . str_replace('.webp', '.jpg', $name), 82); // JPG copies for media-library imports.
  imagedestroy($im);
}
echo "done\n";
