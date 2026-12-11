<?php
@mkdir("/tmp/storage/framework/views",0777,true);
@mkdir("/tmp/storage/framework/cache",0777,true);
@mkdir("/tmp/storage/framework/sessions",0777,true);
@mkdir("/tmp/storage/logs",0777,true);
chdir(__DIR__."/projek-akhir/public");
require __DIR__."/projek-akhir/public/index.php";
