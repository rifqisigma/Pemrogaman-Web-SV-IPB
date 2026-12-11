<?php
$c = __DIR__."/projek-akhir/vendor/composer/platform_check.php";
if(file_exists($c)) @file_put_contents($c,"<?php
");
chdir(__DIR__."/projek-akhir/public");
require __DIR__."/projek-akhir/public/index.php";
