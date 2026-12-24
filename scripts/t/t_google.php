<?php
/*
* Created on June 15, 2023
*
* Bispark Software Services
* www.bispark.com
*/



if (isset ($_SERVER['REMOTE_ADDR'])) {
	die('Command Line Only!');
}

set_time_limit(0);

ob_start();
require dirname(__FILE__) . '/../../index.php';
ob_end_clean();


try {
	$ci = & get_instance();
	$ci->load->library("google_api");

	$ts = time() - 25 * 60 *60;
	$file_paths_and_ts = $ci->google_api->extract_attachments($ts);
	var_dump($file_paths_and_ts);

}catch (Exception $e) {
	echo $e->getMessage();
	var_dump( 't - Error '.$e->getMessage());

}


//https://github.com/googleapis/google-api-php-client
//https://github.com/webklex/php-imap

//https://github.com/google/gmail-oauth2-tools/blob/master/php/oauth2.php
//https://github.com/google/gmail-oauth2-tools/wiki/PhpSampleCode
//https://developers.google.com/identity/protocols/oauth2
//https://developers.google.com/identity/protocols/oauth2/service-account
/*


<?php
$tenantId = 'YOUR_TENANT_ID';
$clientId = 'YOUR_CLIENT_ID';
$clientSecret = 'YOUR_CLIENT_SECRET';

$url = "https://microsoftonline.com";
$data = [
    'grant_type' => 'client_credentials',
    'client_id' => $clientId,
    'client_secret' => $clientSecret,
    'scope' => 'https://office365.com' // Required for IMAP
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
$response = json_decode(curl_exec($ch), true);
curl_close($ch);

$accessToken = $response['access_token'] ?? null;
if (!$accessToken) {
    die("Failed to fetch access token.");
}



require 'vendor/autoload.php';

use Webklex\PHPIMAP\ClientManager;

$cm = new ClientManager();

$client = $cm->make([
    'host'          => 'outlook.office365.com',
    'port'          => 993,
    'encryption'    => 'ssl',
    'validate_cert' => true,
    'username'      => 'mailbox@yourdomain.com',
    'password'      => $accessToken, // Use the fetched token here
    'protocol'      => 'imap',
    'authentication'=> 'oauth' // Instructs the client to use XOAUTH2 mechanism
]);

try {
    // Connect to server
    $client->connect();

    // Get Inbox folder
    $folder = $client->getFolder('INBOX');

    // Get unread messages
    $messages = $folder->query()->unseen()->get();

    foreach($messages as $message) {
        echo "Subject: " . $message->getSubject() . "<br>";
        echo "From: " . $message->getFrom()[0]->mail . "<br>";
    }

} catch (\Exception $e) {
    echo "Connection failed: " . $e->getMessage();
}
*/
