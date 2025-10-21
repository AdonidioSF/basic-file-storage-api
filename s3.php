<?php

require 'vendor/autoload.php';

use Aws\S3\Exception\S3Exception;
use Aws\S3\S3Client;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

$file = 'file.txt';
$content = 'Hello, World!';

$s3 = new S3Client([
    'version' => 'latest',
    'region'  => $_ENV['S3_REGION'],
    'credentials' => [
        'key'    => $_ENV['S3_KEY'],
        'secret' => $_ENV['S3_SECRET'],
    ]
]);

try {
    $s3->putObject([
        'Bucket' => $_ENV['S3_BUCKET'],
        'Key'    => $file,
        'Body'   => $content,
    ]);
} catch (S3Exception $e) {
    echo "There was an error uploading the file.\n";
}
