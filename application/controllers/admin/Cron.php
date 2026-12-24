<?php
/*
 * Created on November 25, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */

 if (!defined('BASEPATH'))
 	exit ('No direct script access allowed');



class Cron extends Base_Controller {

	function __construct()
	{
		parent::__construct();
		check_non_engineer_logged_in();
    $this->load->model('settings');


	}


	public function index()
	{

    $data =get_page_data();
    $data['selected_mi'] = 'cron';

    $data['cron_1_status'] = $this->settings->get_value(Settings::CRON_1_STATUS);
    if($data['cron_1_status'] == Settings::JOB_NONE) {
      $data['cron_1_status'] = Settings::JOB_PENDING;
    }
    $start_ts_value =  $this->settings->get_value(Settings::CRON_1_START_TS);
    $data['cron_1_started'] = $start_ts_value > 0 ? utc_to_london_formatted_dmyhi($start_ts_value) : '';
    $data['cron_1_last_message'] = $this->settings->get_value(Settings::CRON_1_LAST_MESSAGE);

    $data['cron_1_1_status'] = $this->settings->get_value(Settings::CRON_1_1_STATUS);
    if($data['cron_1_1_status'] == Settings::JOB_NONE) {
      $data['cron_1_1_status'] = Settings::JOB_PENDING;
    }
    $start_ts_value =  $this->settings->get_value(Settings::CRON_1_1_START_TS);
    $data['cron_1_1_started'] = $start_ts_value > 0 ? utc_to_london_formatted_dmyhi($start_ts_value) : '';
    $data['cron_1_1_last_message'] = $this->settings->get_value(Settings::CRON_1_1_LAST_MESSAGE);


    $data['cron_5_status'] = $this->settings->get_value(Settings::CRON_5_STATUS);
    if($data['cron_5_status'] == Settings::JOB_NONE) {
      $data['cron_5_status'] = Settings::JOB_PENDING;
    }
    $start_ts_value =  $this->settings->get_value(Settings::CRON_5_START_TS);
    $data['cron_5_started'] = $start_ts_value > 0 ? utc_to_london_formatted_dmyhi($start_ts_value) : '';
    $data['cron_5_last_message'] = $this->settings->get_value(Settings::CRON_5_LAST_MESSAGE);



    $data['cron_15_status'] = $this->settings->get_value(Settings::CRON_15_STATUS);
    if($data['cron_15_status'] == Settings::JOB_NONE) {
      $data['cron_15_status'] = Settings::JOB_PENDING;
    }
    $start_ts_value =  $this->settings->get_value(Settings::CRON_15_START_TS);
    $data['cron_15_started'] = $start_ts_value > 0 ? utc_to_london_formatted_dmyhi($start_ts_value) : '';
    $data['cron_15_last_message'] = $this->settings->get_value(Settings::CRON_15_LAST_MESSAGE);



    $data['cron_30_status'] = $this->settings->get_value(Settings::CRON_30_STATUS);
    if($data['cron_30_status'] == Settings::JOB_NONE) {
      $data['cron_30_status'] = Settings::JOB_PENDING;
    }
    $start_ts_value =  $this->settings->get_value(Settings::CRON_30_START_TS);
    $data['cron_30_started'] = $start_ts_value > 0 ? utc_to_london_formatted_dmyhi($start_ts_value) : '';
    $data['cron_30_last_message'] = $this->settings->get_value(Settings::CRON_30_LAST_MESSAGE);





    $data['cron_60_status'] = $this->settings->get_value(Settings::CRON_60_STATUS);
    if($data['cron_60_status'] == Settings::JOB_NONE) {
      $data['cron_60_status'] = Settings::JOB_PENDING;
    }
    $start_ts_value =  $this->settings->get_value(Settings::CRON_60_START_TS);
    $data['cron_60_started'] = $start_ts_value > 0 ? utc_to_london_formatted_dmyhi($start_ts_value) : '';
    $data['cron_60_last_message'] = $this->settings->get_value(Settings::CRON_60_LAST_MESSAGE);


    $data['cron_24_status'] = $this->settings->get_value(Settings::CRON_24_STATUS);
    if($data['cron_24_status'] == Settings::JOB_NONE) {
      $data['cron_24_status'] = Settings::JOB_PENDING;
    }

    $start_ts_value =  $this->settings->get_value(Settings::CRON_24_START_TS);
    $data['cron_24_started'] = $start_ts_value > 0 ? utc_to_london_formatted_dmyhi($start_ts_value) : '';
    $data['cron_24_last_message'] = $this->settings->get_value(Settings::CRON_24_LAST_MESSAGE);


    $data['cron_24_1_status'] = $this->settings->get_value(Settings::CRON_24_1_STATUS);
    if($data['cron_24_1_status'] == Settings::JOB_NONE) {
      $data['cron_24_1_status'] = Settings::JOB_PENDING;
    }

    $start_ts_value =  $this->settings->get_value(Settings::CRON_24_1_START_TS);
    $data['cron_24_1_started'] = $start_ts_value > 0 ? utc_to_london_formatted_dmyhi($start_ts_value) : '';
    $data['cron_24_1_last_message'] = $this->settings->get_value(Settings::CRON_24_1_LAST_MESSAGE);



    $data['cron_sunday_status'] = $this->settings->get_value(Settings::CRON_SUNDAY_STATUS);
    if($data['cron_sunday_status'] == Settings::JOB_NONE) {
      $data['cron_sunday_status'] = Settings::JOB_PENDING;
    }

    $start_ts_value =  $this->settings->get_value(Settings::CRON_SUNDAY_START_TS);
    $data['cron_sunday_started'] = $start_ts_value > 0 ? utc_to_london_formatted_dmyhi($start_ts_value) : '';
    $data['cron_sunday_last_message'] = $this->settings->get_value(Settings::CRON_SUNDAY_LAST_MESSAGE);





		$data['page'] = $this->load->view('admin/cron/list_crons', $data, true);

		$this->_load($data);
	}

}
