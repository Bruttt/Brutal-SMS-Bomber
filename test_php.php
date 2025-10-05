<?php
echo "<h1>BrutalBomber - PHP Environment Test</h1>";

if (function_exists('curl_version')) {
    echo "<p style='color: green;'>✓ cURL is enabled</p>";
    $curl_version = curl_version();
    echo "<p>cURL version: " . $curl_version['version'] . "</p>";
} else {
    echo "<p style='color: red;'>✗ cURL is NOT enabled</p>";
}

if (function_exists('json_encode') && function_exists('json_decode')) {
    echo "<p style='color: green;'>✓ JSON functions are available</p>";
} else {
    echo "<p style='color: red;'>✗ JSON functions are NOT available</p>";
}

if (file_exists('apidata.json')) {
    echo "<p style='color: green;'>✓ apidata.json file found</p>";
    $apis = json_decode(file_get_contents('apidata.json'), true);
    if (is_array($apis)) {
        echo "<p style='color: green;'>✓ apidata.json is valid JSON with " . count($apis) . " APIs</p>";
    } else {
        echo "<p style='color: red;'>✗ apidata.json is not valid JSON</p>";
    }
} else {
    echo "<p style='color: red;'>✗ apidata.json file NOT found</p>";
}

if (file_exists('brutal_bomber_ajax.php')) {
    echo "<p style='color: green;'>✓ brutal_bomber_ajax.php file found</p>";
} else {
    echo "<p style='color: red;'>✗ brutal_bomber_ajax.php file NOT found</p>";
}

if (file_exists('config.php')) {
    echo "<p style='color: green;'>✓ config.php file found</p>";
} else {
    echo "<p style='color: red;'>✗ config.php file NOT found</p>";
}

if (file_exists('proxies.txt')) {
    echo "<p style='color: green;'>✓ proxies.txt file found</p>";
    $proxies = file('proxies.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $proxyCount = count(array_filter(array_map('trim', $proxies)));
    echo "<p>Number of proxies found: " . $proxyCount . "</p>";
} else {
    echo "<p style='color: orange;'>⚠ proxies.txt file NOT found (optional for proxy support)</p>";
}

echo "<h2>PHP Configuration</h2>";
echo "<p>PHP Version: " . phpversion() . "</p>";

echo "<h2>cURL Test</h2>";
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "http://httpbin.org/get");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 5);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($response !== false && $httpCode == 200) {
    echo "<p style='color: green;'>✓ cURL is working correctly</p>";
} else {
    echo "<p style='color: red;'>✗ cURL test failed with HTTP code: $httpCode</p>";
}

if (file_exists('proxies.txt')) {
    echo "<h2>Proxy Test</h2>";
    $proxies = file('proxies.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $proxies = array_values(array_filter(array_map('trim', $proxies)));
    
    if (!empty($proxies)) {
        $firstProxy = $proxies[0];
        $proxyParts = explode(':', $firstProxy);
        
        if (count($proxyParts) >= 2) {
            echo "<p>Testing with proxy: " . $proxyParts[0] . ":" . $proxyParts[1] . "</p>";
            
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, "http://httpbin.org/get");
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 5);
            curl_setopt($ch, CURLOPT_PROXY, $proxyParts[0]);
            curl_setopt($ch, CURLOPT_PROXYPORT, $proxyParts[1]);
            
            if (count($proxyParts) >= 4) {
                curl_setopt($ch, CURLOPT_PROXYUSERPWD, $proxyParts[2] . ':' . $proxyParts[3]);
            }
            
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            if ($response !== false && $httpCode == 200) {
                echo "<p style='color: green;'>✓ Proxy is working correctly</p>";
            } else {
                echo "<p style='color: red;'>✗ Proxy test failed with HTTP code: $httpCode</p>";
                echo "<p>Make sure the proxy is valid and accessible.</p>";
            }
        } else {
            echo "<p style='color: red;'>✗ Invalid proxy format in proxies.txt</p>";
        }
    } else {
        echo "<p>No proxies found in proxies.txt</p>";
    }
}

echo "<h2>Next Steps</h2>";
echo "<p><a href='brutal_bomber_ajax.php'>Go to BrutalBomber Interface</a></p>";
echo "<p><a href='index.php'>Go to Main Page</a></p>";
?>