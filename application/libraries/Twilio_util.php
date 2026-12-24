<?php
require_once APPPATH.'vendor/Twilio/autoload.php';
use Twilio\Rest\Client;
use Twilio\TwiML\MessagingResponse;


if (!defined('BASEPATH'))
exit ('No direct script access allowed');
/*
* Created on October 18, 2024
*
* Bispark Software Services
* www.bispark.com
*/

#[\AllowDynamicProperties]




class Twilio_util {

	function __construct() {
		$this->ci = & get_instance();
		$this->ci->load->model('settings');
		$this->ci->load->helper('shorty');

		$this->twilio_sid = $this->ci->settings->get_value(Settings::TWILIO_ACCOUNT_SID);
		//	$this->twilio_auth_token = $this->ci->config->item('twilio_auth_token');


		$this->twilio_api_key = $this->ci->settings->get_value(Settings::TWILIO_API_KEY);
		$this->twilio_api_secret = $this->ci->settings->get_value(Settings::TWILIO_API_SECRET);

		$this->default_messaging_service_sid = $this->ci->config->item('default_messaging_service_sid');

	}

	function whatsapp_test ($to_nummber) {
		$this->sender_phone = $this->ci->config->item('default_short_message_sender_phone');
		$this->whatsapp_sender_phone = $this->ci->config->item('default_whatsapp_sender_phone');

		//sending to this number will work, responding from this is not working
		//$twilio_virtual_phone = 	'+18777804236';

		//$client = new Client($this->twilio_sid, $this->twilio_auth_token);
		$client = new Client($this->twilio_api_key, $this->twilio_api_secret, $this->twilio_sid);


		$message = $client->messages->create(
			// To
			//"+919035184798",


			//	$twilio_virtual_phone,


			"whatsapp:$to_nummber", // To

			[

				"body" =>

				"Testing ".time(),

				"from" =>      "whatsapp:".$this->whatsapp_sender_phone,
				"body" => "Hello there new meassage 3!",
				//	"contentSid" => "HX47d645d3b99ed336afc6bb5292d202eb",
				//	"contentVariables" => array('first_name' => "Dave", "vehicle_make_year" => '2015')

			]

		);

		print "\n";
		print $message->body;
		print "\n";
		// Print the message's SID
		print $message->sid;



	}


	function mms ($from_phone, $to_phone, $content, $media_urls = array()) {
		//	$client = new Client($this->twilio_sid, $this->twilio_auth_token);
		$client = new Client($this->twilio_api_key, $this->twilio_api_secret, $this->twilio_sid);
		$ret = new StdClass;
		$ret->error = "";
		$ret->record = null;

		if(!empty($media_urls)) {
			$short_urls = array();
			foreach ( $media_urls as $media_url) {
				$short_urls[] = shorty_get_url_encoded($media_url);
			}
			$content =  $content. " ".@implode("\r\n",  $short_urls);
		}


		try {
			$message = $client->messages->create(

				$to_phone,
				[
					"shortenUrls" => false,
					"messagingServiceSid" => $this->default_messaging_service_sid,
					"body" => $content,
					"from" =>  $from_phone,
					//	"mediaUrl" => array()

				]

			);

			if($message) {
				$ret->record = $this->_extract_message_data ($client, $message);
			}




		} catch (Exception $e) {
			// You can `catch` the exception, and perform any recovery method of your choice
			// print $e->getCode();
			//print $e->getMessage();
			$ret->error =  $e->getMessage();
		}

		return $ret;


	}

	function whatsapp ($from_phone, $to_phone, $content, $media_urls = array(), $content_sid = "", $content_variables_json = "" ) {
		//$client = new Client($this->twilio_sid, $this->twilio_auth_token);
		$client = new Client($this->twilio_api_key, $this->twilio_api_secret, $this->twilio_sid);
		$ret = new StdClass;
		$ret->error = "";
		$ret->record = null;

		if(!$content_sid && !empty($media_urls)) {
			$short_urls = array();
			foreach ( $media_urls as $media_url) {
				$short_urls[] = shorty_get_url_encoded($media_url);
			}
			$content =  $content. " ".@implode("\r\n",  $short_urls);
		}

		try {


			$args = array(	"messagingServiceSid" => $this->default_messaging_service_sid, 	"from" => "whatsapp:$from_phone");
			if($content_sid) {
				$args["contentSid"] = $content_sid;
				if($content_variables_json) {
						$args["contentVariables"] = $content_variables_json;
				}
				//json_encode(array()) is wrong. $args["contentVariables"] = $content_variables_json ? $content_variables_json : json_encode(array());
			}
			else {
				$args["body"] = $content;
			}

			//	var_dump($args);

			//+ is not required, but having country code maybe essential
			$message = $client->messages->create(

				"whatsapp:$to_phone", // To
				$args


			);


			if($message) {
				$ret->record = $this->_extract_message_data ($client, $message);
			}



		} catch (Exception $e) {
			// You can `catch` the exception, and perform any recovery method of your choice
			// print $e->getCode();
			loge("WhatsApp send error: ".$e->getMessage(). " content_sid ".$content_sid) ;
			$ret->error =  $e->getMessage();
		}

		return $ret;

	}

	function incoming_message() {
		$response = new MessagingResponse();

		logi("Incoming message".$response);
		logi("Incoming message".print_r($response, true));
	}


	function list_messages ($ts_after =0, $limit = 0) {
		//$client = new Client($this->twilio_sid, $this->twilio_auth_token);
		$client = new Client($this->twilio_api_key, $this->twilio_api_secret, $this->twilio_sid);
		$date_time = new \DateTime();
		$date_time->setTimestamp($ts_after);

		$ret = new StdClass;
		$ret->error = "";
		$ret->records = array();

		try {
			$message_list = $client->messages->read(
				[
					"dateSentAfter" => $date_time,
				], $limit);


				foreach ($message_list as $message) {


					if($message) {
						///test start
						//if($message->sid != 'MM2b702cb30ed64f407a1374e26dc57f22') {
						//	continue;
						//}

						$ret->records[] = $this->_extract_message_data ($client, $message);

					}


				}
			} catch (Exception $e) {
				// You can `catch` the exception, and perform any recovery method of your choice
				// print $e->getCode();
				//print $e->getMessage();
				$ret->error =  $e->getMessage();
			}

			return $ret;
		}

		function find_by_sid ($sid) {
			//$client = new Client($this->twilio_sid, $this->twilio_auth_token);
			$client = new Client($this->twilio_api_key, $this->twilio_api_secret, $this->twilio_sid);
			$ret = new StdClass;
			$ret->error = "";
			$ret->record = null;

			try {
				$message = $client->messages($sid)->fetch();
				if($message) {
					$ret->record = $this->_extract_message_data ($client, $message);
				}


		} catch (Exception $e) {
			// You can `catch` the exception, and perform any recovery method of your choice
			// print $e->getCode();
			//print $e->getMessage();
			$ret->error =  $e->getMessage();
		}

		return $ret;

	}



	function _extract_message_data ($client, $message) {
		$o = new StdClass;
		$o->sid = $message->sid;
		$o->direction = $message->direction;
		$o->from = $message->from;
		$o->to = $message->to;
		$o->api_ts = !is_null($message->dateSent)? $message->dateSent->getTimestamp() : 0;
		$o->status = $message->status; //queued, sent
		$o->content = $message->body;
		$o->media_urls = $message->subresourceUris['media'];
		$o->media_files = $this->extract_media_files($message->sid);
		return $o;
	}

	function extract_media_files($sid) {
		$client = new Client($this->twilio_api_key, $this->twilio_api_secret, $this->twilio_sid);

		$media = $client->messages($sid)->media->read(array(), 20);
		$files = array();
		foreach ($media as $media_record) {

			$api_url_without_forward_slash = rtrim($this->ci->config->item('twilio_api_url'), '/');
			$media_url_json = $api_url_without_forward_slash.$media_record->uri;

			$media_url = str_replace(".json", "", $media_url_json);

			$temp_file = tempnam(sys_get_temp_dir(), "");

			$api_key = $this->twilio_api_key;
			$api_secret = $this->twilio_api_secret;

			$ch = curl_init($media_url);
			$fp = fopen($temp_file, 'wb');

			// Set cURL options
			curl_setopt($ch, CURLOPT_USERPWD, "$api_key:$api_secret"); // Twilio requires authentication
			curl_setopt($ch, CURLOPT_FILE, $fp);
			curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true); // Essential for Twilio redirects
			curl_setopt($ch, CURLOPT_HEADER, 0);

			// Execute and close
			curl_exec($ch);
			curl_close($ch);
			fclose($fp);
			/*
			standard MMS/WhatsApp messages often do not provide a native "original" filename.
			*/

			$arr = @explode("/", $media_record->contentType);
			$file_extension = count($arr) > 1 ? $arr[1] : "";
			$files[] = array('sid' => $media_record->sid, 'media_content' => file_get_contents( $temp_file),  'file_extension'=> $file_extension, 'content_type' => $media_record->contentType);
		}
		return $files;

	}


}

/* End of file Twilio_util.php */
