<?php

$root = 'storage';
$file = 'file.txt';
$contents = 'Hello, World!';
$savePath = "{$root}/{$file}";

if (!is_dir(dirname($savePath))) {
    mkdir(dirname($savePath), 0777, true);
}

file_put_contents($root . '/' . $file, $contents);
