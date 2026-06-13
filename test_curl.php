<?php
$html = file_get_contents("http://127.0.0.1:8000/reports");
$start = strpos($html, 'var staffOptions');
if ($start !== false) {
    $snippet = substr($html, $start, 1500);
    echo $snippet;
} else {
    echo "staffOptions not found in output!";
}
