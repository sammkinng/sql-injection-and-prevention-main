<?php
function prevent_sql_injection($query) {
    $url = "http://127.0.0.1:5000/query";
    $data = json_encode(["query" => $query]);

    $options = [
        'http' => [
            'header'  => "Content-Type: application/json\r\n",
            'method'  => 'POST',
            'content' => $data,
            'ignore_errors' => true // ✅ Important: Allows reading response even if 400
        ]
    ];

    $context = stream_context_create($options);
    $result = file_get_contents($url, false, $context);

    // Get HTTP response code
    $httpCode = 200;
    if (isset($http_response_header[0])) {
        preg_match('/HTTP\/\d\.\d\s+(\d+)/', $http_response_header[0], $matches);
        $httpCode = intval($matches[1]);
    }

    return [$httpCode, $result];
}
?>
