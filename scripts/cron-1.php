<?php
/*
 * Created on June 15, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */

define('CRON', TRUE);

if (isset ($_SERVER['REMOTE_ADDR'])) {
	die('Command Line Only!');
}

set_time_limit(0);

ob_start();
require dirname(__FILE__) . '/../index.php';
ob_end_clean();

run();

function run () {
	$ci = & get_instance();
	$ci->load->model("settings");
	$ci->load->helper("aftership");
	$message = "";



	$job_status_val = $ci->settings->get_value(Settings::CRON_1_STATUS);

	if( $job_status_val == Settings::JOB_INPROGRESS) {
		$start_ts_value =  $ci->settings->get_value(Settings::CRON_1_START_TS);
		$t_lapsed =  time() - $start_ts_value;
		if($t_lapsed <= 10*60)  { //10 minutes
			logi("CRON 1:  in-progress.");
			return;
		}
		else {
			logi("CRON 1:  restarted after 1 hour wait.");
		}


	}

	$ci->settings->set_value(Settings::CRON_1_STATUS, Settings:: JOB_INPROGRESS);
	$t1 = time();
	$ci->settings->set_value(Settings::CRON_1_START_TS, $t1);

	logi( "CRON 1 - started.");

	try {

		process_webhook_actions ($ci);
		if (ENVIRONMENT == 'production'  ) {
			//refresh_trackings();
		}
		//if (is_working_hour_london()) {
		process_campaigns($ci);
		//}


		process_supplier_requests($ci);
		process_imports($ci);

		$message = get_cron_end_message_formated("Status: Success ", time() - $t1);
		logi( "CRON 1 - $message.");

	} catch (Exception $e) {
		$message = get_cron_end_message_formated("Status: Error ".$e->getMessage(), time() - $t1);
		loge( 'CRON 1 - '.$message);

	}

	$ci->settings->set_value(Settings::CRON_1_STATUS, Settings:: JOB_NONE);
	$ci->settings->set_value(Settings::CRON_1_START_TS, 0);
	$ci->settings->set_value(Settings::CRON_1_LAST_MESSAGE, $message);
	logi( "CRON 1 - ended.");

}






function process_webhook_actions ($ci) {
	$ci->load->model("webhook_actions");
	$ci->load->model("customers");
	$ci->load->model('orders');
	$ci->load->model('invoices');
	$ci->load->model('fixably_notes');
	$ci->load->model('parts');
	$ci->load->model('items');
	$ci->load->helper("fixably");
	$ci->load->helper("cloudtalk");
	logi( "CRON - process_webhook_actions started.");

	$elapsed_secs = 30;
	$records = $ci->webhook_actions->list_records($elapsed_secs);
	//var_dump($records);

	foreach ($records as $webhook_action) {

		switch($webhook_action->entity_type) {
			case "customer":
			$customer_id = $webhook_action->entity_id;
			if($webhook_action->action_name == "deleted") {
				$ci->customers->delete($customer_id);
			}
			else {
				refresh_customers($customer_id);
				refresh_dates($customer_id);
				//this does not throw excption
				if (ENVIRONMENT == 'production'  ) {
					update_cloudtalk_contact($customer_id);
				}

			}


			break;

			case "order":
			$order_id = $webhook_action->entity_id;
			$customer_id = $ci->orders->get_customer_id($order_id);
			if($webhook_action->action_name == "deleted") {
				$ci->orders->delete($order_id);
			}
			else {
				refresh_orders($order_id);
			}
			if($customer_id) {
				refresh_dates($customer_id);
				update_customer_summary_values($customer_id);
			}


			break;

			case "invoice":
			$invoice_id = $webhook_action->entity_id;
			$customer_id = $ci->invoices->get_customer_id($invoice_id);
			if($webhook_action->action_name == "deleted") {
				$ci->invoices->delete($invoice_id);
			}
			else {
				refresh_invoices($invoice_id);
			}
			if($customer_id) {
				refresh_dates($customer_id);
				update_customer_summary_values($customer_id);
			}


			break;


			case "product":
			$part_id = $webhook_action->entity_id;

			if($webhook_action->action_name == "deleted") {
				$ci->parts->delete($part_id);
			}
			else {
				refresh_parts($part_id);
			}



			break;

			case "note":
			$note_id = $webhook_action->entity_id;
			$order_id = $webhook_action->order_id;

			if($webhook_action->action_name == "deleted") {
				$ci->fixably_notes->delete($note_id);
			}
			if($order_id) {
				refresh_orders($order_id);
			}



			break;

			case "order_line":
			$item_id = $webhook_action->entity_id;
		//	$order_id = $ci->items->get_order_id($item_id);
			$order_id = $webhook_action->order_id;
			if($webhook_action->action_name == "deleted") {
				$ci->items->delete($item_id);
			}
			if($order_id) {
				refresh_orders($order_id);
				$customer_id = $ci->orders->get_customer_id($order_id);
				update_customer_summary_values($customer_id);
			}
			break;

			default:
			break;
		}
		$ci->webhook_actions->delete($webhook_action->id);


	}

	logi( "CRON - process_webhook_actions ended.");

}


function process_campaigns ($ci) {
	$ci->load->model("campaigns");
	$ci->load->helper("campaign");

	$limit = 5;

	$is_short_message_type = false;
	if(is_working_hour_london($is_short_message_type)) {
		logi( "CRON 1 - process_mail_campaigns started.");
		process_mail_campaign_types (array(CAMPAIGN_TYPE_FOLLOWUP), $limit);
		logi( "CRON 1 - process_mail_campaigns ended.");
	}

	process_mail_campaign_types (array(CAMPAIGN_TYPE_ONE_ONE), $limit);


	$ci->load->model("short_campaigns");
	$ci->load->helper("short_campaign");

	$is_short_message_type = true;
	if(is_working_hour_london($is_short_message_type)) {
		logi( "CRON 1 - process_short_campaigns started.");

		process_short_campaigns (MESSAGE_TYPE_MMS, array(CAMPAIGN_TYPE_ONE_ONE, CAMPAIGN_TYPE_FOLLOWUP), $limit);
		process_short_campaigns (MESSAGE_TYPE_WHATSAPP, array(CAMPAIGN_TYPE_ONE_ONE, CAMPAIGN_TYPE_FOLLOWUP), $limit);
		logi( "CRON 1 - process_short_campaigns ended.");
	}



	$ci->load->helper("twilio");
	logi( "CRON 1 - refresh_queued_messages started.");
	refresh_queued_messages();
	logi( "CRON 1 - refresh_queued_messages ended.");
}


function process_supplier_requests ($ci) {
	$ci->load->model("supplier_requests");

	logi( "CRON - process_supplier_requests started.");
	$inprogress_requests = $ci->supplier_requests->list_records( 0, '', 'created',  'asc', "", Supplier_requests::PROCESSING);

	foreach ($inprogress_requests as $supplier_request) {
		$elapsed_time_secs = time() - strtotime(mysql_date_to_utc($supplier_request->modified, $ci->config->item('MYSQL_TZ_OFFSET')));
		//10 minutes
		if($elapsed_time_secs > 10*60) {
			$ci->supplier_requests->update($supplier_request->id, array('status_id'=> Supplier_requests::ERROR, 'error'=> "Something failed, giving up after 10 minutes."));
		}
	}


	$pending_requests = $ci->supplier_requests->list_records( 0, '', 'created',  'asc', "", Supplier_requests::PENDING);

	/*
	$pending_requests =array_merge($pending_requests, $ci->supplier_requests->list_records( 0, '', 'created',  'asc', "", Supplier_requests::ERROR) );
	$pending_requests =array_merge($pending_requests, $ci->supplier_requests->list_records( 0, '', 'created',  'asc', "", Supplier_requests::SENT) );
	$pending_requests =array_merge($pending_requests, $ci->supplier_requests->list_records( 0, '', 'created',  'asc', "", Supplier_requests::PROCESSING) );
	*/
	foreach ($pending_requests as $supplier_request) {

		//check once again (parallel/slow process issue, some other process might have changed the status to processing)
		if($ci->supplier_requests->get_status_id($supplier_request->id) != Supplier_requests::PENDING) {
			continue;
		}
		$ci->supplier_requests->update($supplier_request->id, array('status_id'=> Supplier_requests::PROCESSING));

		$from_email = $supplier_request->from_email;
		$from_name =  $supplier_request->from_name;

		if(!$from_email ) {
			$from_email = $ci->config->item('webmaster_email');
		}
		if(!$from_name) {
			$from_name =  $ci->config->item('application_name');
		}


		$reply_to_email = $supplier_request->reply_to_email;
		$reply_to_name = $supplier_request->reply_to_name;

		$to_email = $supplier_request->to_email;

		$subject = $supplier_request->subject;
		$content = $supplier_request->content;


		$type = 'html';

		$file_path = "";
		if ($supplier_request->file_name) {
			$file_path =	get_core_request_attachment_path($supplier_request->core_request_id, $supplier_request->file_name);
		}


		$ret = @send_mail($from_email, $from_name, $reply_to_email,  $reply_to_name, $to_email, $subject, $content, $type, $file_path);


		if($ret == "success") {
			$ci->supplier_requests->update($supplier_request->id, array('status_id'=> Supplier_requests::SENT));
		}
		else {
			$ci->supplier_requests->update($supplier_request->id, array('status_id'=> Supplier_requests::ERROR, 'error'=>'Something failed.'.$ret));
		}

	}
	logi( "CRON - process_supplier_requests ended.");
}

function process_imports ($ci) {
	$ci->load->model("import_logs");
	$ci->load->helper("import");

	logi( "CRON - process_imports started.");


	$pending_import_logs = $ci->import_logs->list_records( 0, '', 'created',  'asc',  Import_logs::PENDING);

	foreach ($pending_import_logs as $import_log) {

		$ci->import_logs->update($import_log->id, array('status_id'=> Import_logs::PROCESSING));
		try {
			$error_messages = import_marketing_leads_csv(get_crm_temp_folder().$import_log->file_name);
			if(!empty ($error_messages)) {
				throw new Exception (implode("\n", $error_messages));
			}
			$ci->import_logs->update($import_log->id,array( 'status_id'=>Import_logs::COMPLETED));
		}
		catch (Exception $e) {
			echo $e->getMessage();
			$ci->import_logs->update($import_log->id,array('error'=>$e->getMessage(), 'status_id'=>Import_logs::ERROR));
			loge( 'process_imports - Error '.$e->getMessage());

		}
	}
	logi( "CRON - process_imports ended.");
}
