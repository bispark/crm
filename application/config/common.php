<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');


$config['version'] = '1.1 ('.ENVIRONMENT.')';
$config['application_name'] = 'CVE CRM';
$config['fixably_webhook_secret'] = 'SOyztlwejkf8QFSqU4S71';
$config["fixably_api_url"] = "https://cvelectronics.fixably.com/";

$config['cvelectronics_url'] = 'https://cvelectronics.co.uk/';
$config['crm_base_url'] = 'https://crm.cvelectronics.co.uk/';
$config['cvelectronics_t_and_c'] = 'https://cvelectronics.co.uk/terms-and-conditions';
$config['parcel_insurance_details'] = 'https://cvelectronics.co.uk/goods-in-transit';

$config['unsubscriber_details_email'] = 'dave@cvelectronics.co.uk';
$config['overall_part_analysis_receiver_email'] = 'dave@cvelectronics.co.uk';



$config["cloudtalk_api_url"] = "https://my.cloudtalk.io/api/";
$config["cloudtalk_api_key_id"] = "WD1OJPOWLS47GYNC0G8S";
$config["cloudtalk_api_key_secret"] = "mFABsLqU85ftj6KJpCdz4]r!TXoNkw9VMWuEc1R0i3D";
$config["cloudtalk_custom_attribute_id"] = "4213";

$config["cloudtalk_webhook_secret"] = "87984ca393c79ed41fe";
$config["max_live_call_duration_seconds"] = "20";

if (ENVIRONMENT == 'development' || ENVIRONMENT == 'sandbox' ) {
	$config['unsubscriber_details_email'] = 'bisparkdev@gmail.com';
	$config["cloudtalk_webhook_secret"] = "123456789";
}


$config["cloudtalk_ai_api_url"] = "https://api.cloudtalk.io/v1/";



$config["cloudtalk_customer_view_url"] = "https://crm.cvelectronics.co.uk/customer/view/";

$config["twilio_api_url"] = "https://api.twilio.com/";

$config['aftership_api_key'] = 'asat_c7bdce37639e487984ca393c79ed41fe';
$config["aftership_api_url"] = "https://api.aftership.com/v4/";

$config['visitor_queue_api_token'] = '5s5y1QCYGBSJVG_vMH-9xiqG';
$config['visitor_queue_api_url'] = 'https://www.visitorqueue.com/api/v1/';


$config['linkly_api_url'] = 'https://app.linklyhq.com/api/v1/';
$config['linkly_workspace_id'] = '136844';
$config['linkly_api_key'] = 'BpYiji1B883x4mqw6EmRfg==';


$config['stannp_api_url'] = 'https://api-eu1.stannp.com/v1/';
$config['stannp_api_key'] = '7e013ed4c427d2902490fdfb';


$config['loqate_api_url'] = 'https://api.addressy.com/Capture/Interactive/';
$config['loqate_api_key'] = 'DU15-CU67-HY16-YM29';




$config['ship24_api_url'] = 'https://api.ship24.com/public/v1/';
$config['ship24_api_key'] = 'apik_em5dXEcqcr2ofITNFhH19D0d7iM41u';
$config['ship24_webhook_secret'] = 'whs_aFKAsUQVf7ejXHGjjfQmR11dHForWE';
$config['ship24_destination_postcode'] = 'S40 2WB';

/*$config['google_api_oauth2_client_id'] = '575242530211-ms7l750occc1j5a89rp87uubk9r7af49.apps.googleusercontent.com';
$config['google_api_oauth2_client_secret'] = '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';
$config['google_api_access_token'] = 'ya29.a0ARGnu0bea8W-7Z4ROAM7nHC18YYAUSBgzS_yKqgpgjRIq2Drz0IUox5qGq-ETM5f1C0tTDPc94L4jbWz4GLh9FnBsHaT4wfFl0gm2X_D3IYl5-7m5QZuTWEBzHr7ej7pE2RzepkGBLwsZTkZLuzogDwmPJVE11me920ek_Oetq6v4LJDbQwSPd1-h5RvOa8F3nwCzDoaCgYKAd4SARUSFQHGX2Mi4xbSaF3PrfQyNWHNHGhFew0206';
$config['google_refresh_token'] = '1//04e6-f1GOl_aMCgYIARAAGAQSNwF-L9IrHwnzxWLHNQt-XaTaeFZ24B0PUS_1DigCFNEi5wv1PYM68Gdxm-L5suiBFnGl-XLjiow';
$config['google_api_access_token_expires_in'] = 3600;
*/

$config['google_service_account_file_key'] = "google-service-account";

$config['mailchimp_api_url'] = 'https://us14.api.mailchimp.com/3.0/';
$config['mailchimp_admin_url'] = 'https://us14.admin.mailchimp.com/';
$config["mailchimp_api_label"] = "CVE PRODUCTION KEY";
$config["mailchimp_api_key"] = "543bc476b1420ee4f01e1e299bb104f2-us14";

$config["mailchimp_audience_id"] = "a5301c3d64";

$config["forminator_api_key"] = "612f222a-698b-4fee-81ce-f74153c67735";
$config['forminator_collection_form_id'] =  27662;
$config['forminator_enquiry_form_id'] =  27698;


$config["ups_api_url"] = "https://onlinetools.ups.com/";
$config["ups_api_version"] = "v2409";
$config["ups_account_country_code"] = "US";

$config["ups_capital_api_url"] = "https://onlinetools.ups.com/ent-services/";


$config["fedex_api_url"] = "https://apis-sandbox.fedex.com/";
$config["fedex_api_key"] = "l7b54bc2218f4948f3a4b1a03c946d832f";
$config["fedex_api_secret"] = "9ed8de5720e64b20913efb7dbc4810e9";


$config['default_short_message_sender_phone'] = '+447576992055';
$config['default_messaging_service_sid'] = 'MG49520589fc86b045540b0776f437d7b4';

$config['short_code_phone'] = '+44123456789';
$config['short_code_name'] = 'CV Elec Ltd';

$config['short_message_title_phone'] = '07576 992055';
$config['default_short_message_sender_name'] = $config['application_name'] ;

$config['default_whatsapp_sender_phone'] = '+447727806699';
$config['whatsapp_title_phone'] = '+447727806699';









$config["uk_vehicle_data_url"] = "https://uk1.ukvehicledata.co.uk/api/datapackage/";
$config["uk_vehicle_data_api_key"] = "e02f4b7c-4977-4b2c-9e01-b83f9ab99692";
$config["vehicle_data_email"] = "cvelectronics@eu.fixably.com";
$config["vehicle_data_email_subject"] = "Reg Chassis Lookup";



$config["uk_collection_id"] = 197;
$config["international_collection_id"] = 200;
$config["sales_processing_ids"] = array(189, 190, 191);
$config["awaiting_order_number_id"] = 208;
$config["awaiting_payment_id"] = 3;
$config["shipped_id"] = 151;

$config["eng_update_queue_id"] = 15;

$config["facebook_review_url"] = "https://www.facebook.com/cvelectronicsltd/reviews";
$config["google_review_url"] = "https://g.page/r/CabOLCCgL671EB0/review";
$config["trustpilot_review_url"] = "https://uk.trustpilot.com/evaluate/cvelectronics.co.uk";



$config['cve_name'] = "CV Electronics Ltd";
$config['cve_address1'] = "Unit 1 McGregor's Way";
$config['cve_address2'] = "Turnoaks Business Park";
$config['cve_city'] = "Chesterfield";
$config['cve_state'] = "";
$config['cve_country'] = "GB";
$config['cve_postcode'] = "S40 2WB";



$config["repair_request_link_expiry_seconds"] = 7*24*60*60;

$config["collection_postcode"] = 'S40 2WB';

$config['INS_500'] = array('product_id' => 2359, 'price' => '11.75', 'VAT' => '20.00', 'price_range'=>'STOCK');
$config['INS_1000'] = array('product_id' => 2332, 'price' => '23.50', 'VAT' => '20.00', 'price_range'=>'STOCK');





$config['order_id_excludes'] = array('20013042','20013119', '20014972', '20018784', '20026272');

$config['sender_agent_emails'] = array('james@cvelectronics.co.uk', 'mark@cvelectronics.co.uk', 'paula@cvelectronics.co.uk', 'stef@cvelectronics.co.uk');


$config['days_to_ts_factor'] = 24 * 60 *60;

/*
$data['setting_default_weightage_order_time_received'] = 60;
$data['setting_default_weightage_service_type'] = 20;
$data['setting_default_weightage_sales_note_time'] = 20;
*/


//$config['call_plus_users'] = array('dave@cvelectronics.co.uk', 'michelle@cvelectronics.co.uk', 'stef@cvelectronics.co.uk');

if (ENVIRONMENT == 'development' || ENVIRONMENT == 'sandbox' ) {
	$config['application_name'] = 'CVE CRM Sandbox';
	$config['fixably_webhook_secret'] = 'DtePlSIOs0';
	$config["fixably_api_url"] = "https://cvelectronics-sandbox.fixably.com/";

	$config['crm_base_url'] = ENVIRONMENT == 'development' ? 'http://localhost/~mhegde/crm/' : 'https://sandbox.cvelectronics.co.uk/';

	$config['overall_part_analysis_receiver_email'] = 'bisparkdev@gmail.com';

	$config["cloudtalk_customer_view_url"] = "https://sandbox.cvelectronics.co.uk/customer/view/";

	//$config['aftership_api_key'] = 'asat_d57b8b18d245497faf73b92d3d6727da';
	$config['visitor_queue_api_token'] = '5s5y1QCYGBSJVG_vMH-9xiqG';


	$config['mailchimp_api_url'] = 'https://us21.api.mailchimp.com/3.0/';
	$config['mailchimp_admin_url'] = 'https://us21.admin.mailchimp.com/';
	$config["mailchimp_api_label"] = "cve sandbox key";
	$config["mailchimp_api_key"] = "3ffc17701cf10f1a381a8934842d276f-us21";

	$config["mailchimp_audience_id"] = "e4e3174eeb";

		//	$config["uk_vehicle_data_api_key"] = "09cce216-8286-451d-9827-63b49f90f511";
		//trial

	$config["ups_api_url"] = "https://wwwcie.ups.com/";
  $config["ups_capital_api_url"] = "https://onlinetoolsuat.ups.com/ent-services/";


	$config["uk_collection_id"] = 190;
	$config["international_collection_id"] = 191;
	$config["sales_processing_ids"] = array(31);
	$config["awaiting_order_number_id"] = 188;
  $config["awaiting_payment_id"] = 3;
	$config["shipped_id"] = 30;
	$config["eng_update_queue_id"] = 15;


	$config['INS_500'] = array('product_id' => 29, 'price' => '14.50', 'VAT' => '2.90', 'price_range'=>'STOCK');
	$config['INS_1000'] = array('product_id' => 30, 'price' => '22.50', 'VAT' => '4.50', 'price_range'=>'STOCK');

	$config["repair_request_link_expiry_seconds"] = 1*60*60;
} //end of development/sandbox config


$config['fixably_api_version'] = "3";

/*only for the database inserted timestamps */
$config["MYSQL_TZ_OFFSET"] = "-7"; //MST is 7 hours behind GMT
if (ENVIRONMENT == 'development') {
	//changed from +0 to +5 on 15.02.2024  to fix elapsed time in cron-60.
	$config["MYSQL_TZ_OFFSET"] = "+5";
}

$config["fleet_rankings"]  = array("Mercedes" => 1, "DAF" => 2, "Man"=>3, "Volvo"=>4, "Renault"=>5, "Iveco" => 6, "Scania"=>7);

$config['webmaster_email'] = 'crm@cvelectronics.co.uk';

//namecheap
$config['MAIL_CONFIG'] = array(
    'protocol'  => 'sendmail',
    'mailpath'  => '/usr/sbin/sendmail',
		'smtp_port' => 25
    );


$config['pseudo_mailchimp_account_email'] = 'pseudo_mailchimp@bispark.local';

$config['core_request_reply_email'] = 'dave@cvelectronics.co.uk';
$config['core_request_reply_name'] = 'Dave Vickery';

$config['campaign_reply_email'] = 'dave@cvelectronics.co.uk';
$config['campaign_reply_name'] = 'Dave Vickery';

$config['admin_emails'] = array( 'dave@cvelectronics.co.uk', 'mike@cvelectronics.co.uk');

if (ENVIRONMENT == 'development' || ENVIRONMENT == 'sandbox' ) {

	$config['admin_emails'][] = 'bisparkdev@gmail.com';
	$config['core_request_reply_email'] = $config['webmaster_email'];
	$config['core_request_reply_name'] = $config['application_name'];

	$config['campaign_reply_email'] = $config['webmaster_email'];
	$config['campaign_reply_name'] = $config['application_name'];

	$config['sender_agent_emails'] = array('crm@cvelectronics.co.uk', 'm@bispark.local', 'eng@bispark.local');

}
if (ENVIRONMENT == 'development' ) {
	$config['forminator_collection_form_id'] =  148;
	$config['forminator_enquiry_form_id'] =  67;
}
$config['exclude_from_unsubscription'] = array_merge(array('tvapp400@gmail.com','bispark@gmail.com', 'bisparkdev1@gmail.com'),$config['admin_emails']) ;
$config['exclude_from_unsubscription'][] = $config['webmaster_email'];






$config['db_table_prefix'] = '';

$config['forgot_password_expire'] = 60 * 60*7; //GMT issue?

$config['allowed_image_types'] = array (
	'png',
	'gif',
	'jpg'
);

$config['dashboard_notes_list_size'] = 5;

$config['min_image_height'] = 16;
$config['min_image_width'] = 16;

$config['max_image_file_size'] = '512'; //kb
$config['image_file_size_label'] = '512 Kb';


$config['im_max_attachment_size'] = '1024'; //kb
$config['im_max_attachment_size_label'] = '1 Mb';


$config['report_request_max_form_attachment_size'] = '527'; //kb
$config['report_request_max_form_attachment_size_label'] = '0.5 Mb';
$config['report_request_allowed_form_attachment_extensions'] = array('pdf');

$config['report_request_max_diagnostics_attachment_size'] = '1024'; //kb
$config['report_request_max_diagnostics_attachment_size_label'] = '1.0 Mb';
$config['report_request_allowed_diagnostics_attachment_extensions'] = array('png', 'jpg', 'jpeg');


$config['order_file_allowed_extensions'] = array('png', 'jpg', 'jpeg', 'tif', 'tiff', 'pdf', 'doc', 'docx', 'xls', 'xlsx');
$config['order_file_allowed_types'] = array("image/png","image/tif", "image/tiff","image/jpg", "image/jpeg","application/pdf","application/vnd.ms-excel","application/vnd.openxmlformats-officedocument.wordprocessingml.document","application/vnd.openxmlformats-officedocument.spreadsheetml.sheet","application/msword");

$config['max_order_file_size'] = '20500'; //kb
$config['order_file_max_size_label'] = '20 MB';



$config['allowed_mail_attachment_types'] = array (
	'txt',
	'doc',
	'docx',
	'xls',
	'xlsx',
	'pdf',
	'png',
	'gif',
	'jpg'
);
$config['max_mail_attachment_size'] = '7000'; //kb
$config['mail_attachment_size_label'] = '6 MB';


$config['enquiry_import_size'] = '512'; //kb
$config['enquiry_import_size_label'] = '512 Kb';

$config['leadinfo_import_size'] = '2048'; //kb
$config['leadinfo_import_size_label'] = '2 MB';

$config['marketing_lead_import_size'] = '2048'; //kb
$config['marketing_lead_import_size_label'] = '2 MB';


$config['fleet_detail_import_size'] = '512'; //kb
$config['fleet_detail_import_size_label'] = '512 Kb';



$config['short_message_image_width'] = 150;
$config['short_message_image_height'] = 'any';
$config['short_message_max_image_file_size'] = '512'; //kb
$config['short_message_image_file_size_label'] = '512 Kb';


$config['product_image_width'] = 150;
$config['product_image_height'] = 'any';

$config['product_image_width_large'] = 300;
$config['product_image_height_large'] = 'any';

$config['profile_image_width'] = 120;
$config['profile_image_height'] = 120;

$config['email_block_image_width'] = 360;
$config['email_block_image_height'] = 'any';


$config['call_logs_highlight_tags'] = array();


$config['green_color'] = "#008000";
$config['red_color'] = "#ff0000";
$config['orange_color'] = "#FFA500";
$config['blue_color'] = "#0d6efd";
$config['amber_color'] = "#FFBF00";
$config['purple_color'] = "#800080";


$config['cloudtalk_alert_interval_seconds'] = 3; //2
$config['im_alert_interval_seconds'] = 4; //3


//////////////

$config['table_rows_page'] = 10;
$config['default_label_template_product_name'] = 'default';


$config['order_item_exclude_patterns'] = array('carriage', 'ins-', 'L-', 'ZFGL03-Box');


$config['shorty_chars'] = 'gZ6hdO59XTJmUP31YMG7FvQyqjlKkf8zwitx0AcupDVs2RWCIBaNreob4nLHES';
$config['shorty_padding'] = '3';
$config['shorty_salt'] = 'crm';

$config['line_item_analysis_order_closed_years'] = array( 2026, 2025, 2024, 2023);


/*
|--------------------------------------------------------------------------
| Captcha
|
| You can set captcha that created by Auth library in here.
| 'captcha_path' = Directory where the catpcha will be created.
| 'captcha_fonts_path' = Font in this directory will be used when creating captcha.
| 'captcha_font_size' = Font size when writing text to captcha. Leave blank for random font size.
| 'captcha_grid' = Show grid in created captcha.
| 'captcha_expire' = Life time of created captcha before expired, default is 3 minutes (180 seconds).
| 'captcha_case_sensitive' = Captcha case sensitive or not.
|--------------------------------------------------------------------------
*/

$config['captcha_path'] = CAPTCHA_PATH;
$config['captcha_url'] = CAPTCHA_URL;
$config['captcha_fonts_path'] = $config['captcha_path'] . 'fonts/3.ttf';
$config['captcha_width'] = 120; //175
$config['captcha_height'] = 46; //40
$config['captcha_font_size'] = 14;
$config['captcha_grid'] = FALSE;
$config['captcha_expire'] = 180;
$config['word_length'] = 4;

$config['captcha_case_sensitive'] = FALSE; //TRUE;

$config['login_email_rules'] = 'trim|required|valid_email';
$config['forgot_email_rules'] = 'trim|required|valid_email';

$config['unsubscribed_other_email_rules'] = 'trim|required|valid_email';
$config['unsubscribed_other_name_rules'] = 'trim|required';



$config['account_email_rules'] = 'trim|required|valid_email|new_unique_email';
$config['account_password_rules'] = 'trim';

$config['account_confirm_password_rules'] = 'trim|valid_password_match';
$config['account_first_name_rules'] = 'trim|required|valid_alpha';
$config['account_last_name_rules'] = 'trim|valid_alpha';

$config['comma_separated_part_number_or_pattern_rules'] = 'trim|comma_separated_part_number_or_pattern_rules';




$config['reset_password_rules'] = 'trim|required';
$config['reset_confirm_password_rules'] = 'trim|required|valid_password_match';


$config['unsubscribe_email_rules'] = 'trim|required|valid_email';


$config['supplier_email_rules'] = 'trim|required|valid_email|new_unique_supplier_email';
$config['supplier_first_name_rules'] = 'trim|required|valid_alpha';
$config['supplier_last_name_rules'] = 'trim|valid_alpha';
$config['supplier_company_rules'] = 'trim|max_chars[128]';
$config['supplier_note_rules'] = 'trim|max_chars[500]';



$config['email_flow_name_rules'] = 'trim|required|max_chars[30]|new_unique_email_flow_name';
$config['email_flow_description_rules'] = 'trim|max_chars[126]';

$config['email_flow_template_priority_rules'] = 'trim|numeric|required|new_unique_email_flow_template_priority';
$config['email_flow_template_message_template_id_rules'] = 'trim|numeric|required';



$config['catalog_flow_name_rules'] = 'trim|required|max_chars[30]|new_unique_catalog_flow_name';
$config['catalog_flow_description_rules'] = 'trim|max_chars[126]';

$config['catalog_flow_template_priority_rules'] = 'trim|numeric|required|new_unique_catalog_flow_template_priority';
$config['catalog_flow_template_catalog_template_id_rules'] = 'trim|numeric|required';




$config['product_name_rules'] = 'trim|required|max_chars[30]';
$config['product_part_number_rules'] = 'trim|required|max_chars[30]|unique_part_number';
$config['product_edit_part_number_rules'] = 'trim|required|max_chars[30]|new_unique_part_number';
$config['product_description_rules'] = 'trim|max_chars[2000]';
$config['product_url_rules'] = 'trim|max_chars[255]|valid_url';
$config['product_sequence_rules'] = 'trim|required|numeric';
$config['product_price_rules'] =  'trim|numeric';

$config['product_faults_rules'] = 'trim|max_chars[1024]';
$config['product_additional_services_rules'] = 'trim|max_chars[512]';
$config['product_services_rules'] = 'trim|max_chars[512]';
$config['product_category_rules'] = 'trim|max_chars[32]';
$config['product_subcategory_rules'] = 'trim|max_chars[32]';
$config['product_oem_part_numbers_rules'] = 'trim|max_chars[1000]';
$config['product_equivalent_part_numbers_rules'] = 'trim|max_chars[1000]';
$config['product_tags_rules'] = 'trim|max_chars[256]';



$config['linked_product_part_numbers_rules'] = 'trim|required|valid_part_numbers';



$config['subcategory_url_rules'] = 'trim|required|max_chars[255]|valid_url';



$config['note_text_rules'] = 'trim|required|max_chars[2000]';
$config['note_callback_result_text_rules'] = 'trim|max_chars[200]';
$config['note_callback_result_tag_rules'] = 'trim|max_chars[30]';

$config['message_subject_rules'] = 'trim|required|max_chars[200]';
$config['message_content_rules'] = 'trim|required';
$config['message_email_rules'] = 'trim|required|valid_email|valid_subscription';
$config['message_from_email_rules'] = 'trim|valid_email';
$config['message_from_name_rules'] = 'trim|max_chars[32]';
$config['message_schedule_date_rules'] = 'trim|valid_date_y_m_d';


$config['core_request_job_number_rules'] = 'trim|max_chars[16]|required';
$config['core_request_part_number_rules'] = 'trim|required|max_chars[32]';
$config['core_request_part_description_rules'] = 'trim|required|max_chars[1000]';
$config['core_request_quantity_rules'] = 'trim|required|numeric|greater_than[0]';
$config['core_request_note_rules'] = 'trim|max_chars[125]';
$config['core_request_file_name_rules'] = 'trim|max_chars[125]';


$config['supplier_request_price_rules'] = 'trim|numeric';
$config['supplier_request_status_id_rules'] = 'trim|numeric';
$config['supplier_request_tracking_number_rules'] = 'trim|max_chars[32]';
$config['supplier_request_courier_rules'] = 'trim|max_chars[125]';




$config['customer_info_job_title_rules'] = 'trim|max_chars[30]';
$config['customer_info_account_manager_rules'] = 'trim|max_chars[30]';
$config['customer_info_platform_rules'] = 'trim|max_chars[30]';
$config['customer_info_phone2_rules'] = 'trim|max_chars[32]|valid_phone|unique_phone2';

$config['customer_info_feedback_obtainer_rules'] = 'trim|max_chars[30]';
$config['customer_info_feedback_date_rules'] = 'trim|valid_date_y_m_d';
$config['customer_info_product_review_rules'] = 'trim|max_chars[60]';
$config['customer_info_review_received_date_rules'] = 'trim|valid_date_y_m_d';


$config['customer_info_last_performance_review_date_rules'] = 'trim|valid_date_y_m_d';
$config['customer_info_next_performance_review_date_rules'] = 'trim|valid_date_y_m_d';


$config['customer_info_linked_customer_id_rules'] = 'trim|required|valid_customer_id|unique_link_id';


$config['contact_phone_rules'] = 'trim|valid_phone|required|new_unique_contact_phone';
$config['contact_email_rules'] = 'trim|valid_email|new_unique_contact_email';
$config['contact_first_name_rules'] = 'trim|valid_alpha';
$config['contact_last_name_rules'] = 'trim|valid_alpha';
$config['contact_company_rules'] = 'trim|max_chars[128]';
$config['contact_address1_rules'] = 'trim|max_chars[128]';
$config['contact_address2_rules'] = 'trim|max_chars[128]';
$config['contact_city_rules'] = 'trim|max_chars[32]';
$config['contact_state_rules'] = 'trim|max_chars[32]';
$config['contact_postcode_rules'] = 'trim|max_chars[32]';
$config['contact_country_rules'] = 'trim|max_chars[32]';


//$config['vq_lead_customer_id_rules'] ='trim|valid_customer_id|unique_vq_lead_customer_id';
$config['vq_lead_customer_id_rules'] ='trim|valid_customer_id';
$config['vq_lead_postcode_rules'] = 'trim|max_chars[16]';
$config['vq_lead_address_rules'] = 'trim|max_chars[125]';
$config['vq_lead_agent_action_rules'] = 'trim|max_chars[125]';
$config['vq_lead_contact_name_rules'] = 'trim|max_chars[64]';
$config['vq_lead_job_title_rules'] = 'trim|max_chars[32]';

$config['vq_lead_note_text_rules'] = 'trim|required|max_chars[2000]';
$config['vq_lead_note_callback_result_text_rules'] = 'trim|max_chars[200]';
$config['vq_lead_note_callback_result_tag_rules'] = 'trim|max_chars[30]';


$config['marketing_lead_customer_id_rules'] ='trim|valid_customer_id';
$config['marketing_lead_email_rules'] = 'trim|valid_email';
$config['marketing_lead_phone_rules'] = 'trim|max_chars[32]|valid_phone';
$config['marketing_lead_agent_action_rules'] = 'trim|max_chars[125]';
$config['marketing_lead_contact_name_rules'] = 'trim|max_chars[64]';
$config['marketing_lead_job_title_rules'] = 'trim|max_chars[32]';


$config['marketing_lead_note_text_rules'] = 'trim|required|max_chars[2000]';
$config['marketing_lead_note_callback_result_text_rules'] = 'trim|max_chars[200]';
$config['marketing_lead_note_callback_result_tag_rules'] = 'trim|max_chars[30]';





$config['leadinfo_details_customer_id_rules'] ='trim|valid_customer_id';
$config['leadinfo_details_catalog_note_rules'] ='trim|max_chars[255]';

$config['leadinfo_details_postcode_rules'] = 'trim|max_chars[16]';
$config['leadinfo_details_address_rules'] = 'trim|max_chars[125]';
$config['leadinfo_details_agent_action_rules'] = 'trim|max_chars[125]';
$config['leadinfo_details_contact_name_rules'] = 'trim|max_chars[64]';
$config['leadinfo_details_job_title_rules'] = 'trim|max_chars[32]';

$config['leadinfo_note_text_rules'] = 'trim|required|max_chars[2000]';
$config['leadinfo_note_callback_result_text_rules'] = 'trim|max_chars[200]';
$config['leadinfo_note_callback_result_tag_rules'] = 'trim|max_chars[30]';




$config['enquiry_customer_id_rules'] = 'trim|valid_customer_id';
$config['enquiry_postcode_rules'] = 'trim|max_chars[16]';
$config['enquiry_address_rules'] = 'trim|max_chars[125]';
$config['enquiry_agent_action_rules'] = 'trim|max_chars[125]';
$config['automated_lapsed_enquiry_note_rules'] = 'trim|max_chars[1000]';



$config['enquiry_note_text_rules'] = 'trim|required|max_chars[2000]';
$config['enquiry_note_callback_result_text_rules'] = 'trim|max_chars[200]';
$config['enquiry_note_callback_result_tag_rules'] = 'trim|max_chars[30]';


$config['missed_opportunity_customer_id_rules'] ='trim|valid_customer_id';
$config['missed_opportunity_phone_rules'] = 'trim|max_chars[32]|valid_phone';
$config['missed_opportunity_contact_name_rules'] = 'trim|max_chars[64]';
$config['missed_opportunity_fault_rules'] = 'trim|required|max_chars[512]';
$config['missed_opportunity_part_description_rules'] = 'trim|required';
$config['missed_opportunity_company_rules'] = 'trim|max_chars[128]';
$config['missed_opportunity_vehicle_rules'] = 'trim|max_chars[64]';

$config['task_title_rules'] = 'trim|required|max_chars[60]';
$config['task_description_rules'] = 'trim|max_chars[500]';
$config['task_review_note_rules'] = 'trim|max_chars[500]';


$config['campaign_note_rules'] = 'trim|max_chars[125]';
$config['campaign_name_rules'] = 'trim|required|new_unique_campaign_name|max_chars[64]';
$config['campaign_schedule_date_rules'] = 'trim|required|valid_date_y_m_d';
$config['campaign_emails_rules'] = 'trim|required|valid_recipient_email';
$config['campaign_message_template_id_rules'] = 'trim|required';


$config['reg_followup_customer_id_rules'] = 'trim|required|valid_customer_id';
$config['reg_followup_company_rules'] = 'trim|required|max_chars[128]';
$config['reg_followup_contact_name_rules'] = 'trim|required|max_chars[64]';
$config['reg_followup_phone_rules'] =  'trim|required|max_chars[32]|valid_phone';
$config['reg_followup_email_rules'] =  'trim|required|max_chars[32]|valid_email';
$config['reg_followup_comments_rules'] =  'trim|max_chars[125]';
$config['reg_followup_message_template_id_rules'] = 'trim|required|numeric';
$config['reg_followup_part_number_rules'] = 'trim|required|valid_part_number';


$config['platform_name_rules'] = 'trim|required|unique_platform_name|max_chars[30]';
$config['callback_result_tag_name_rules'] = 'trim|required|unique_callback_result_tag_name|max_chars[30]';


$config['part_group_name_rules'] = 'trim|required|max_chars[30]|new_unique_part_group_name';
//$config['line_item_group_name_rules'] = 'trim|required|max_chars[30]|new_unique_line_item_group_name';

$config['core_product_group_name_rules'] = 'trim|required|max_chars[30]|new_unique_core_product_group_name';
$config['core_product_group_description_rules'] = 'trim|max_chars[120]';


$config['leadinfo_tag_url_tag_rules'] = 'trim|required|unique_leadinfo_tag|max_chars[120]';
$config['leadinfo_tag_url_url_rules'] = 'trim|required|valid_url|max_chars[1000]';




$config['message_template_subject_rules'] = 'trim|required|max_chars[200]';
$config['message_template_content_rules'] = 'trim|required';
$config['message_template_name_rules'] = 'trim|required|max_chars[60]|unique_message_template_name';
$config['message_template_edit_name_rules'] = 'trim|required|max_chars[60]|new_unique_message_template_name';

$config['message_template_category_rules'] = 'trim|max_chars[32]';
$config['message_template_reference_rules'] = 'trim|max_chars[32]';


$config['message_content_text_rules'] = 'trim|required|max_chars[10000]';
$config['message_content_category_rules'] = 'trim|max_chars[32]';

$config['chatgpt_prompt_direction_text_rules'] = 'trim|required';
$config['chatgpt_query_rules'] = 'trim|required|max_chars[2000]';
$config['chatgpt_prompt_direction_text_rules'] = 'trim|required|max_chars[2000]';


$config['chatgpt_prompt_template_content_rules'] = 'trim|required';
$config['chatgpt_prompt_template_name_rules'] = 'trim|required|max_chars[60]|unique_chatgpt_prompt_template_name';
$config['chatgpt_prompt_template_edit_name_rules'] = 'trim|required|max_chars[60]|new_unique_chatgpt_prompt_template_name';



$config['email_block_name_rules'] = 'trim|required|max_chars[60]|valid_no_space|unique_email_block_name';
$config['email_block_name_edit_rules'] = 'trim|required|max_chars[60]|valid_no_space|new_unique_email_block_name';
$config['email_block_url_rules'] = 'trim|max_chars[255]|valid_url';
$config['email_block_image_width_rules'] = 'trim|required|integer|greater_than[0]';

$config['availability_date_rules'] = 'trim|required|valid_date_y_m_d';
$config['availability_hours_rules'] = 'trim|required|numeric|max_value[24]|positive_number';
$config['availability_reason_rules'] = 'trim|max_chars[200]';


$config['setting_api_key_rules'] = 'trim|required|max_chars[256]';

$config['setting_repair_request_form_sender_template_id_rules'] = 'trim';
$config['setting_repair_request_ups_label_sender_template_id_rules'] = 'trim';

$config['setting_delivery_confirmation_template_id_rules'] = 'trim';
$config['setting_part_analysis_chatgpt_template_id_rules'] = 'trim';

$config['setting_weightage_order_time_received_rules'] = 'trim|required|numeric|max_value[100]';
$config['setting_weightage_service_type_rules'] = 'trim|required|numeric|max_value[100]';
$config['setting_weightage_sales_note_time_rules'] = 'trim|required|numeric|max_value[100]';


$config['setting_contact_date_margin_rules'] = 'trim|required|numeric';


$config['setting_auto_lapsed_schedule_interval_rules'] = 'trim|required|numeric|greater_than[0]';


$config['setting_time_in_hours_rules'] = 'trim|required|numeric|max_value[120]|greater_than[0]';

$config['setting_data_table_rows_per_page'] = 'trim|required|numeric|max_value[500]|greater_than[0]';

$config['setting_call_logs_highlight_tags'] = 'trim';


$config['setting_fleet_ranking_rules'] = 'trim|required|numeric';

$config['setting_default_label_template_product_name'] = 'trim|required|max_chars[500]';
$config['setting_default_label_template_qrcode_path'] = 'trim|required|max_chars[512]';




$config['parts_summary_warranty_time_rules'] = 'trim|required|numeric|positive_number';
$config['parts_summary_repair_time_rules'] = 'trim|required|numeric|positive_number';





$config['short_message_content_rules'] = 'trim|required';
$config['short_message_to_phone_rules'] = 'trim|required|valid_phone|valid_customer_or_enquiry_or_contact_phone_approx';
$config['short_message_from_name_rules'] = 'trim|max_chars[32]';
$config['short_message_schedule_date_rules'] = 'trim|valid_date_y_m_d';

$config['short_message_attachment_uploaded_order_id_rules'] = 'trim|required|valid_order_id';


$config['collection_internal_reference_rules'] = 'trim|max_chars[60]';

$config['spares_shipment_order_id_rules'] = 'trim|valid_optional_order_id';
$config['spares_shipment_collection_type_id_rules'] = 'trim|numeric';
$config['spares_shipment_company_rules'] = 'trim|required|max_chars[128]';
$config['spares_shipment_tracking_number_rules'] = 'trim|required|max_chars[32]';
$config['spares_shipment_reference_date_rules'] = 'trim|valid_date_y_m_d';


$config['spares_shipment_part_quantity_rules'] = 'trim|numeric|greater_than[0]';




//used in dashboard new note
$config['callback_note_company_rules'] = 'trim|required|max_chars[128]';
$config['callback_note_contact_name_rules'] = 'trim|required|max_chars[64]';
$config['callback_note_phone_rules'] =  'trim|required|max_chars[32]|valid_phone';
$config['callback_note_email_rules'] =  'trim|required|max_chars[32]|valid_email';
$config['callback_note_text_rules'] =  'trim|required|max_chars[2000]';
//used in dashboard new note and callback new note
$config['callback_note_customer_id_rules'] = 'trim|required|valid_customer_id';
//used in callback new note
$config['callback_note_enquiry_id_rules'] = 'trim|required|valid_enquiry_id';



$config['auto_lapsed_email_flow_id_rules'] = 'trim|numeric|required';
$config['auto_lapsed_email_flow_template_id_rules'] = 'trim|numeric|required';
$config['auto_lapsed_email_flow_schedule_date_rules'] = 'trim|valid_date_y_m_d|required';


$config['auto_lapsed_catalog_flow_id_rules'] = 'trim|numeric|required';
$config['auto_lapsed_catalog_flow_template_id_rules'] = 'trim|numeric|required';
$config['auto_lapsed_catalog_flow_schedule_date_rules'] = 'trim|valid_date_y_m_d|required';



$config['catalog_request_cemc_id_rules'] = 'trim|valid_cemc_id';
$config['catalog_request_multiple_cemc_id_rules'] = 'trim|required|valid_multiple_cemc_ids';
$config['catalog_request_name_prefix_rules'] = 'trim|valid_alpha|max_chars[16]';
$config['catalog_request_first_name_rules'] = 'trim|required|valid_alpha|max_chars[32]';
$config['catalog_request_last_name_rules'] = 'trim|required|valid_alpha|max_chars[32]';
$config['catalog_request_company_rules'] = 'trim|required|max_chars[128]';
$config['catalog_request_address1_rules'] = 'trim|required|max_chars[128]';
$config['catalog_request_address2_rules'] = 'trim|max_chars[128]';
$config['catalog_request_city_rules'] = 'trim|max_chars[32]';
$config['catalog_request_state_rules'] = 'trim|max_chars[32]';
$config['catalog_request_postcode_rules'] = 'trim|required|max_chars[32]';
$config['catalog_request_country_rules'] = 'trim|required|max_chars[32]';
$config['catalog_request_reason_rules'] = 'trim|max_chars[128]';
$config['catalog_request_template_id_rules'] = 'trim|required';
$config['catalog_request_internal_reference_rules'] = 'trim|max_chars[60]';
$config['catalog_request_phone_rules'] = 'trim|max_chars[32]|valid_phone';

$config['catalog_request_reason_name_rules'] = 'trim|required|unique_catalog_request_reason_name|max_chars[128]';
$config['internal_message_group_name_rules'] = 'trim|required|new_unique_internal_message_group_name|max_chars[32]';

$config['followup_request_order_id_rules'] = 'trim|required|valid_order_id|unique_followup_request_order_id';
$config['followup_request_part_number_rules'] = 'trim';
$config['followup_request_engineer_id_rules'] = 'trim';
$config['followup_request_reason_rules'] = 'trim|max_chars[200]';
$config['followup_request_conclusion_rules'] = 'trim|max_chars[200]';


//$config['call_plus_email_rules'] = 'trim|required|valid_email';
$config['call_plus_email_rules'] = 'trim|valid_email';
$config['call_plus_contact_name_rules'] = 'trim|valid_alpha';
$config['call_plus_first_name_rules'] = 'trim|required|valid_alpha|max_chars[30]';
$config['call_plus_last_name_rules'] = 'trim|required|valid_alpha|max_chars[30]';

$config['call_plus_company_rules'] = 'trim|max_chars[128]';
$config['call_plus_phone_rules'] = 'trim|required|valid_phone|max_chars[15]';
$config['call_plus_phone2_rules'] = 'trim|valid_phone|max_chars[15]';

$config['call_plus_job_title_rules'] = 'trim|max_chars[30]';
$config['call_plus_address1_rules'] = 'trim|max_chars[128]';
$config['call_plus_address2_rules'] = 'trim|max_chars[128]';
$config['call_plus_city_rules'] = 'trim|max_chars[32]';
$config['call_plus_state_rules'] = 'trim|max_chars[32]';
$config['call_plus_postcode_rules'] = 'trim|max_chars[32]';
$config['call_plus_country_rules'] = 'trim|max_chars[32]';

$config['call_plus_customer_type_rules'] = 'trim|max_chars[32]';
$config['call_plus_lead_rules'] = 'trim|required|max_chars[512]';
$config['call_plus_account_type_rules'] = 'trim|max_chars[128]';
$config['call_plus_call_type_other_comments_rules'] = 'trim|max_chars[256]';
//remove $config['call_plus_missed_opportunity_fault_rules'] = 'trim|max_chars[512]';
$config['call_plus_missed_opportunity_part_description_rules'] = 'trim';
//remove $config['call_plus_missed_opportunity_vehicle_rules'] = 'trim|max_chars[64]';
$config['call_plus_note_rules'] = 'trim|max_chars[120]';


$config['call_plus_reg_followup_comments_rules'] =  'trim|max_chars[125]';
$config['call_plus_reg_followup_message_template_id_rules'] = 'trim|numeric';
$config['call_plus_reg_followup_part_number_rules'] = 'trim|valid_part_number';
$config['call_plus_reg_followup_search_text_rules'] = 'trim|max_chars[64]';
$config['call_plus_reg_followup_filter_make_rules'] = 'trim|max_chars[64]';
$config['call_plus_reg_followup_filter_model_rules'] = 'trim|max_chars[64]';
$config['call_plus_reg_followup_filter_year_rules'] = 'trim|max_chars[16]';
$config['call_plus_reg_followup_all_products_rules'] = 'trim|numeric';







$config['label_template_name_rules'] = 'trim|required|max_chars[60]|unique_label_template_name';
$config['label_template_edit_name_rules'] = 'trim|required|max_chars[60]|new_unique_label_template_name';

$config['label_template_product_name_rules'] = 'trim|required|max_chars[500]';
$config['label_template_part_number_rules'] = 'trim|required|unique_label_part_number|valid_parts_number|max_chars[32]';
$config['label_template_edit_part_number_rules'] = 'trim|required|new_unique_label_part_number|valid_parts_number|max_chars[32]';



$config['label_template_part_number_bulk_rules'] = 'trim|required|valid_part_number_pattern';


$config['label_template_qrcode_path_rules'] = 'trim|required|max_chars[512]';


$config['print_label_order_id_rules'] = 'trim|required|valid_order_id';
//$config['print_label_product_name_rules'] = 'trim|required';
$config['print_label_template_id_rules'] = 'trim|required';


$config['pickup_order_id_rules'] = 'trim|required|valid_order_id';
$config['pickup_contact_name_rules'] = 'trim|max_chars[64]|required';
$config['pickup_company_rules'] = 'trim|required|max_chars[128]';
$config['pickup_phone_rules'] = 'trim|valid_phone|max_chars[32]|required';
$config['pickup_address1_rules'] = 'trim|max_chars[128]|required';
$config['pickup_address2_rules'] = 'trim|max_chars[128]';

$config['pickup_city_rules'] = 'trim|max_chars[64]|required';
$config['pickup_state_rules'] = 'trim|max_chars[64]';
$config['pickup_postcode_rules'] = 'trim|max_chars[16]|required';
$config['pickup_country_rules'] = 'trim|required|max_chars[32]';
$config['pickup_n_packages_rules'] = 'trim|numeric|required|greater_than[0]';
$config['pickup_weight_kg_rules'] = 'trim|numeric|required|greater_than[0]';
$config['pickup_pickup_date_rules'] = 'trim|required|valid_date_y_m_d';
$config['pickup_collection_reference_rules'] = 'trim|required|max_chars[60]';
$config['pickup_special_instruction_rules'] = 'trim|max_chars[500]';






$config['repair_request_contact_name_rules'] = 'trim|required|valid_alpha|max_chars[64]';
$config['repair_request_company_rules'] = 'trim|required|max_chars[128]';
$config['repair_request_address1_rules'] = 'trim|required|max_chars[128]';
$config['repair_request_address2_rules'] = 'trim|max_chars[128]';
$config['repair_request_state_rules'] = 'trim|max_chars[32]';
$config['repair_request_postcode_rules'] = 'trim|required|max_chars[32]';
$config['repair_request_country_rules'] = 'trim|required|max_chars[32]';
$config['repair_request_cve_order_reference_rules'] = 'trim|max_chars[60]';
$config['repair_request_customer_reference_rules'] = 'trim|max_chars[60]';

$config['repair_request_phone_rules'] = 'trim|max_chars[32]|required|valid_phone';
$config['repair_request_email_rules'] = 'trim|required|valid_email|max_chars[250]';
$config['repair_request_make_rules'] = 'trim|max_chars[64]';
$config['repair_request_model_rules'] = 'trim|max_chars[64]';
$config['repair_request_reg_number_rules'] = 'trim|max_chars[32]';
$config['repair_request_chassis_number_rules'] = 'trim|max_chars[32]';
$config['repair_request_fault_description_rules'] = 'trim|required';
$config['repair_request_repair_description_rules'] = 'trim';


$config['send_repair_request_email_rules'] = 'trim|required|valid_email';

$config['fleet_detail_customer_id_rules'] ='trim|valid_customer_id';
$config['fleet_detail_approach_rules'] ='trim';
$config['fleet_detail_haulier_rules'] ='trim|required';

$config['fleet_detail_approach_date_rules'] = 'trim|valid_date_y_m_d';


$config['core_product_part_code_rules'] ='trim|required|valid_part_code';
$config['core_product_edit_part_number_rules'] = 'trim|required|valid_part_code';


$config['core_product_group_id_rules'] ='trim|required|valid_core_product_group_id';
$config['core_product_location_rules'] = 'trim|max_chars[30]';
$config['core_product_note_rules'] = 'trim|max_chars[125]';
$config['core_product_order_id_rules'] = 'trim|valid_order_id';


/* End of file common.php */
/* Location: ./application/config/common.php */
