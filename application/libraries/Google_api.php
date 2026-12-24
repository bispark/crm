<?php
require_once APPPATH.'vendor/google_api/vendor/autoload.php';
use \Google\Client;
use \Google\Service\Gmail;

if (!defined('BASEPATH'))
exit ('No direct script access allowed');
/*
* Created on July 11, 2026
*
* Bispark Software Services
* www.bispark.com
*/

#[\AllowDynamicProperties]

//composer update
//https://developers.google.com/oauthplayground/

//refresh token:
//=== 1//04mbjGcRAYt-UCgYIARAAGAQSNwF-L9IrjAl1QjNI6GuwWWwx1ttvMLabOqpgzy5LhBOnVSv8qKWzHpnyJiIbB39GRtqoCuOA3BM

//access tokem

//=== ya29.a0ARGnu0an9sL-KCh7gCEIKgmdHEmLDLbKefdzOAKetPDehNQbliGeQNoPw5k8gXCyVOr1qweAEHqwCA1FQxaNOs88XutvQN2vMJR8Bh4PteMzEhrNgVquUXtRGc_cvxld1LdVchiy_AsMqGxSxnswJKJlWjZy_Xzrxz_3oIMNsujMaPgVIEgUr4Jp7dxBXjIpDnHReIwaCgYKASISARISFQHGX2MiUrb-lLZVsTEQYAsbGXdpEg0206

class Google_api {

	function __construct() {
		$this->ci = & get_instance();
		$this->ci->load->library('encryption');
		$this->ci->load->model('private_files');

		$this->client = new Google\Client();

		$service_account_file = $this->ci->private_files->get_by_file_name($this->ci->config->item('google_service_account_file_key'));

		if(!is_null($service_account_file)) {
			$decrypted_text = $this->ci->encryption->decrypt(base64_decode($service_account_file->file_data));
			$auth_config_array = json_decode($decrypted_text, true);

			$this->client->setAuthConfig($auth_config_array);

		}

		$this->client->setScopes([Gmail::GMAIL_READONLY]);

		$this->client->setSubject('files@cvelectronics.info');
		$this->attachment_paths = array();

	}
	function extract_attachments($ts,  int $max_results = 10) {

		// Initialize the Gmail Service
		$service = new \Google\Service\Gmail($this->client);
		$user_id = 'me'; // 'me' refers to the authenticated user


		// Configure query parameters to target the INBOX label and limit quantity

		//$formatted_date = date('Y/m/d H:i:s', $ts);
		$opt_params = [
			'maxResults' => $max_results,
			'labelIds'   => ['INBOX'],
			'q' => "after:$ts has:attachment"
		];

		try {
			// Step 1: Fetch the list of message summaries (returns IDs and Thread IDs)
			$messages_response = $service->users_messages->listUsersMessages($user_id, $opt_params);
			$messages = $messages_response->getMessages();

			if (empty($messages)) {

				logi("google_api - extract_attachments:No messages found in the inbox.");
				return $this->attachment_paths;
			}

			//echo "--- Latest " . count($messages) . " Messages in Inbox ---\n\n";



			// Step 2: Loop through each message metadata item to fetch full details
			foreach ($messages as $message_summary) {
				$message_id = $message_summary->getId();

				// Retrieve details for this specific message ID
				$message = $service->users_messages->get($user_id, $message_id);
				$payload = $message->getPayload();
				$parts = $payload->getParts();

				$message_ts = $message->getInternalDate()/1000;
				if($message_ts <= $ts) {
					continue;
				}


/*
				$headers = $message->getPayload()->getHeaders();
		    $subject = 'No Subject Found';

		    foreach ($headers as $header) {
		        if ($header->getName() === 'Subject') {
		            $subject = $header->getValue();
		            break;
		        }
		    }
		    echo "Subject: " . $subject;
				*/

		    if (empty($parts)) {
		        logi("google_api - extract_attachments: No message parts found");
		        continue;
		    }


				$temp_dir = sys_get_temp_dir();
				$save_folder_path = $temp_dir.DIRECTORY_SEPARATOR.$message_id;
				if (!is_dir($save_folder_path)) {
					// Attempt to create the directory
					if (!mkdir($save_folder_path, 0755, true)) {
						throw new Exception (" Error while creating temporary directory $save_folder_path ");
					}
				}


				$this->_parse_parts($service, $user_id, $message_id,  $save_folder_path, $parts, $message_ts);


			}

		} catch (\Exception $e) {
			loge('google_api - extract_attachments: ' . $e->getMessage());
		}
		return $this->attachment_paths;
	}



	function _parse_parts($service, $user_id, $message_id,  $save_folder, $parts, $message_ts) {
	    foreach ($parts as $part) {
	        $file_name = $part->getFilename();
	        $body = $part->getBody();
	        $attachment_id = $body->getAttachmentId();

	        // Check if this part contains a valid attachment ID
	        if (!empty($attachment_id) && !empty($file_name)) {
							$file_size = $body->getSize();
	            // 3. Request raw attachment content from the API
	            $attachment_data = $service->users_messages_attachments->get($user_id, $message_id, $attachment_id);
	            $raw_content = $attachment_data->getData();

	            // 4. Decode base64url data safely
							$decoded_data = $this->base64_url_decode($raw_content);

            // 5. Save the file to disk
	            $file_path = $save_folder . DIRECTORY_SEPARATOR . $file_name;
	            file_put_contents($file_path, $decoded_data);
	            logi("google_api - _parse_parts: Saved to: " . $file_path . "\n");
							$this->attachment_paths[] = array('file'=>$file_path, 'ts'=>$message_ts, 'size'=>$file_size);
        }

        // Handle sub-parts recursively (common in multi-part alternative/related emails)
        if ($part->getParts()) {
            $this->_parse_parts($service, $user_id, $message_id,  $save_folder, $part->getParts(), $message_ts);
        }
    }
	}

	function base64_url_decode($data) {
    $remainder = strlen($data) % 4;
    if ($remainder) {
        $padlen = 4 - $remainder;
        $data .= str_repeat('=', $padlen);
    }
    return base64_decode(strtr($data, '-_', '+/'));
  }

}

/* End of file Google_api.php */
