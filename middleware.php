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

function checkForSQLInjection($query) {
    $apiUrl = 'http://127.0.0.1:5000/predict';

    $data = ['query' => $query];
    $options = [
        'http' => [
            'header'  => "Content-Type: application/json\r\n",
            'method'  => 'POST',
            'content' => json_encode($data),
            'ignore_errors' => true  // To fetch response body even on non-200 status
        ]
    ];

    $context = stream_context_create($options);
    $response = @file_get_contents($apiUrl, false, $context);

    // Extract HTTP response code
    $httpCode = 0;
    if (isset($http_response_header)) {
        foreach ($http_response_header as $header) {
            if (preg_match('#HTTP/\d+\.\d+ (\d+)#', $header, $matches)) {
                $httpCode = (int)$matches[1];
                break;
            }
        }
    }

    // Check if response was successful
    if ($response === FALSE) {
        return [
            'http_code' => $httpCode ?: 500,
            'error' => 'Request failed or server not reachable'
        ];
    }

    $decoded = json_decode($response, true);

    return [
        'http_code' => $httpCode,
        'result' => $decoded
    ];
}

?>
