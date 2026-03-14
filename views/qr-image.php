<?php

declare(strict_types=1);

$data = $_GET['data'] ?? '';
if ($data === '') {
    http_response_code(400);
    exit('Missing data');
}

use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\Writer\PngWriter;

$builder = new Builder(
    writer: new PngWriter(),
    data: $data,
    encoding: new Encoding('UTF-8'),
    errorCorrectionLevel: ErrorCorrectionLevel::High,
    size: 260,
    margin: 10
);
$result = $builder->build();

header('Content-Type: ' . $result->getMimeType());
echo $result->getString();
