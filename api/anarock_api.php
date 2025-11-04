<?php
function hit_api($name, $phone, $email, $campaign_id, $country_code)
{
    $key = "YOUR_KEY";
    $channel = "LandingPage";
    $domain = "anarock.com";
    $referer = $_SERVER["HTTP_REFERER"] ?? '';
    $country_code = $country_code;
    $source = "";
    $sub_source = "";
    $placement = "";
    $extra_details = "{}";

    try {
        if (strpos($referer, 'utm_source=') !== false)
            $source = preg_split("/&/", (preg_split("/utm_source=/", $referer)[1]))[0];
        if (strpos($referer, 'utm_medium=') !== false)
            $sub_source = preg_split("/&/", (preg_split("/utm_medium=/", $referer)[1]))[0];
        if (strpos($referer, 'utm_campaign=') !== false)
            $placement = preg_split("/&/", (preg_split("/utm_campaign=/", $referer)[1]))[0];
        if (strpos($referer, 'gclid=') !== false)
            $gclid = preg_split("/&/", (preg_split("/gclid=/", $referer)[1]))[0];

        $extra_details = json_encode(array("gclid" => $gclid ?? '', "referer" => $referer));
    } catch (Exception $e) {
        // silent fail
    }

    $api_url = 'https://lead.' . $domain . '/api/v0/' . $channel . '/sync-lead';
    $current_time = (string)time();
    $hash = hash_hmac('sha256', $current_time, $key);

    $postFields = http_build_query([
        'name'          => $name,
        'phone'         => $phone,
        'email'         => $email,
        'purpose'       => 'buy',
        'current_time'  => $current_time,
        'country_code'  => $country_code,
        'source'        => $source,
        'sub_source'    => $sub_source,
        'placement'     => $placement,
        'hash'          => $hash,
        'campaign_id'   => $campaign_id,
        'extra_details' => $extra_details
    ]);

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $api_url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postFields);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $server_output = curl_exec($ch);
    curl_close($ch);

    return $server_output;
}
?>
