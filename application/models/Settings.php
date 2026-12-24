<?php
/*
 * Created on May 29, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */

if (!defined('BASEPATH'))
	exit ('No direct script access allowed');


class Settings extends CI_Model {

	const JOB_NONE = 1;
	const JOB_PENDING = 2;
	const JOB_INPROGRESS = 3;


	const FIXABLY_API_KEY = 1;
	const CONTACT_DATE_MARGINS = 2;


	const GRADE_CONTACT_MARGINS = array("PLATINUM" => 20, "GOLD"=>30, "SILVER"=>45, "COPPER"=> 60, "BRONZE"=>90 );

	const DATA_TABLE_ROWS_PER_PAGE = 3;

	const MAX_MC_CAMPAIGN_SEND_TS = 4;



	const LAPSED_CUSTOMER_EMAIL_TEMPLATE_ID_1 = 6;
	const LAPSED_CUSTOMER_EMAIL_TEMPLATE_ID_2 = 7;
	const LAPSED_CUSTOMER_EMAIL_TEMPLATE_ID_3 = 8;

	const REG_FOLLOWUP_TEMPLATE_ID = 9;
	const LAPSED_ENQUIRY_EMAIL_TEMPLATE_ID =  10;

	const REFRESH_CRM_REQUEST_HRS =  20;
	const REFRESH_CRM_REFRESH_TYPE =  21;

	const REFRESH_CRM_REQUEST_STATUS =  22;
	const REFRESH_CRM_LAST_MESSAGE =  23;

	const REFRESH_ALL_OPEN_ORDERS_SCHEDULED =  24;
	const REFRESH_ALL_OPEN_ORDERS_TS =  25;



  const CRON_1_STATUS =  31;
	const CRON_1_START_TS = 32;
	const CRON_1_LAST_MESSAGE =  33;

	const CRON_1_1_STATUS =  34;
	const CRON_1_1_START_TS = 35;
	const CRON_1_1_LAST_MESSAGE =  36;



	const CRON_5_STATUS =  41;
	const CRON_5_START_TS =42;
	const CRON_5_LAST_MESSAGE =  43;

	const CRON_15_STATUS =  51;
	const CRON_15_START_TS =  52;
	const CRON_15_LAST_MESSAGE =  53;

	const CRON_60_STATUS =  61;
	const CRON_60_START_TS =  62;
	const CRON_60_LAST_MESSAGE =  63;

	const CRON_24_STATUS =  71;
	const CRON_24_START_TS =  72;
	const CRON_24_LAST_MESSAGE =  73;

	const CRON_24_1_STATUS =  74;
	const CRON_24_1_START_TS =  75;
	const CRON_24_1_LAST_MESSAGE =  76;

	const CRON_SUNDAY_STATUS =  77;
	const CRON_SUNDAY_START_TS =  78;
	const CRON_SUNDAY_LAST_MESSAGE =  79;


	const CRON_30_STATUS =  81;
	const CRON_30_START_TS =  82;
	const CRON_30_LAST_MESSAGE =  83;


  const WELCOME_TEMPLATE_ID_EMAIL = 91;
	const WELCOME_TEMPLATE_ID_MMS = 92;
	const WELCOME_TEMPLATE_ID_WHATSAPP = 93;



	const LAPSED_CUSTOMER_SHOW_LATEST_ORDER_CLOSED_DATE_COLUMN = 101;
	const LAPSED_CUSTOMER_SHOW_LATEST_NOTE_DATE_COLUMN = 102;
	const LAPSED_CUSTOMER_SHOW_LATEST_MESSAGE_DATE_COLUMN = 103;
	const LAPSED_CUSTOMER_SHOW_EMAIL_FLOW_TEMPLATE_COLUMN = 104;
	const LAPSED_CUSTOMER_SHOW_SCHEDULE_DATE_COLUMN = 105;

	const LAPSED_CUSTOMER_HIDE_CUSTOMERS_HAVING_SENT_EMAIL_IN_7_DAYS = 106;
	const LAPSED_CUSTOMER_SHOW_GB_CUSTOMERS_ONLY = 1061;

	const LAPSED_ENQUIRY_HIDE_ENQUIRIES_HAVING_EMAIL_ADDRESS =  107;
	const LAPSED_ENQUIRY_HIDE_ENQUIRIES_HAVING_NO_EMAIL_ADDRESS =  108;
	const LAPSED_ENQUIRY_HIDE_ENQUIRIES_LINKED_TO_CUSTOMERS =  109;




	const AUTO_LAPSED_SCHEDULE_INTERVAL = 110;


	const CALL_LOGS_HIGHLIGHT_TAGS_POSITIVE = 120;
	const CALL_LOGS_HIGHLIGHT_TAGS_NEGATIVE = 121;

	const LINKLY_LAST_REFRESH_TS =  131;


	const TWILIO_ACCOUNT_SID = 141;
	const TWILIO_API_KEY = 142;
	const TWILIO_API_SECRET = 143;

	const FLEET_RANKINGS = 151;

	const DEFAULT_LABEL_TEMPLATE_PRODUCT_NAME =  161;
	const DEFAULT_LABEL_TEMPLATE_QRCODE_PATH =  162;


	const UPS_CLIENT_ID = 171;
	const UPS_CLIENT_SECRET = 172;
	const UPS_ACCOUNT_NUMBER = 173;

	const UPS_CAPITAL_CLIENT_ID = 181;
	const UPS_CAPITAL_CLIENT_SECRET = 182;
	const UPS_CAPITAL_PARTNER_ID= 183;


	const AUTO_LAPSED_CATALOG_CUSTOMER_HIDE_CUSTOMERS_HAVING_SENT_CATALOG_IN_7_DAYS = 191;
	const AUTO_LAPSED_CATALOG_SHOW_UK_CUSTOMERS_ONLY = 192;
	const CATALOG_REQUESTS_HIDE_NON_STANNP_REQUESTS = 193;




	const REPAIR_REQUEST_FORM_SENDER_TEMPLATE_ID = 201;
	const REPAIR_REQUEST_UPS_LABEL_SENDER_TEMPLATE_ID = 202;
	const DELIVERY_CONFIRMATION_TEMPLATE_ID = 203;

	const SERVICE_TYPE_PRIMARY_PART_ANALYSIS_CHATGPT_TEMPLATE_ID = 204;
	const OVERALL_PRIMARY_PART_ANALYSIS_CHATGPT_TEMPLATE_ID = 205;

	const SERVICE_TYPE_SECONDARY_PART_ANALYSIS_CHATGPT_TEMPLATE_ID = 206;
	const OVERALL_SECONDARY_PART_ANALYSIS_CHATGPT_TEMPLATE_ID = 207;

	const WORKSHEET_API_KEY_ID = 211;
	const WORKSHEET_API_KEY_ENABLED = 212;


	const OPENAI_API_KEY = 221;

	const TAWLKTO_WEBHOOK_SECRET = 231;

	const PART_ANALYSIS_LAST_UPDATE_TS = 241;
	const PART_ANALYSIS_BY_MONTH_LAST_UPDATE_TS = 242;

	const ADMIN_HIDE_BLOCKED_USERS =  251;

	const CURRENT_AGENT_INDEX_VALUE =  252;

	const WEIGHTAGE_ORDER_TIME_RECEIVED = 261;
	const WEIGHTAGE_SERVICE_TYPE = 262;
	const WEIGHTAGE_SALES_NOTE_TIME = 263;


	private $table_name = 'settings';


	function __construct() {
		parent :: __construct();

		$ci = & get_instance();
		$this->table_name = $ci->config->item('db_table_prefix', 'common') . $this->table_name;
	}

	function get_value($key) {

		$record = $this->get_by_key($key);
		if(is_null($record)) {
			$this->create(array('key'=>$key, 'value'=>''));
			return '';
		}

		return $record->value;
	}
	function set_value($key, $value) {

		$record = $this->get_by_key($key);
		if(is_null($record)) {
			$this->create(array('key'=>$key, 'value'=>$value));
		}
		else {
			$this->update($record->id, array( 'value'=>$value));
		}


	}


	function create($data) {
		$data['created'] = date('Y-m-d H:i:s');

		if ($this->db->insert($this->table_name, $data)) {
			return $this->db->insert_id();
		}
		return NULL;
	}


	function update($id, $data) {
		$this->db->where('id', $id);
		$this->db->update($this->table_name, $data);
		return TRUE;
	}

	function get_by_pk($id) {
		$this->db->where('id', $id);

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row();
		}
		return NULL;
	}
	function get_by_key($key) {

		$this->db->where('key', $key);
		$this->db->limit(1);

		$query = $this->db->get($this->table_name);
		if ($query->num_rows() == 1) {
			return $query->row();
		}
		return NULL;
	}
	function get_is_key_exists($str) {
		$this->db->from($this->table_name);
		$this->db->limit(1);
		$this->db->where('key', $str);
		return $this->db->count_all_results() > 0;
	}

	function delete($id) {

		$this->db->where('id', $id);
		$this->db->delete($this->table_name);

		return ($this->db->affected_rows() > 0);
	}



}

/* End of file settings.php */
