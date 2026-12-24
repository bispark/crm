<?php
if (! defined('BASEPATH'))
exit('No direct script access allowed');

/*
* Created on April 11, 2026
*
* Bispark Software Services
* www.bispark.com
*/
class Api01 extends Base_Controller
{

  function __construct()
  {
    header('Access-Control-Allow-Origin: *');
    header("Access-Control-Allow-Headers: X-API-KEY, Origin, X-Requested-With, Content-Type, Accept, Access-Control-Request-Method");
    header("Access-Control-Allow-Methods: POST");

    parent::__construct();

    $this->load->helper('worksheet');

    $this->api_version = '01';

  }

  function save_worksheet () {
    $ret = array();
    $ret['url'] = site_url('api'.$this->api_version . '/save_worksheet');
    $ret['status'] = 'success';
    $ret['message'] = '';

    try {
      if ($this->input->server('REQUEST_METHOD') !== 'POST') {
        throw new Exception ( 'Invalid request type.' );
      }

      $header_arr = $this->input->request_headers();
      logi ("api01 - save_worksheet headers: ".print_r($header_arr, true));
      $api_key = isset($header_arr['apiKey']) ? $header_arr['apiKey'] : '';
      if(!$api_key) {
        $api_key = isset($header_arr['Apikey']) ? $header_arr['Apikey'] : '';
      }

    

      $this->_validate_worksheet_api_request($api_key);



      $body_arr = json_decode($this->input->raw_input_stream, true);
      logi ("api01 - save_worksheet BODY : ".print_r($body_arr, true));

      $workbook_name = isset($body_arr['workbookName']) ? $body_arr['workbookName'] : '';
      $saved_by = isset($body_arr['savedBy']) ? $body_arr['savedBy'] : '';
      $data = isset($body_arr['data']) ? $body_arr['data'] : array();

      worksheet_save_data($workbook_name, $data);

    } catch (Exception $excep) {
      $ret['status'] = 'error';
      $ret['message'] = $excep->getMessage();
    }

    emit_json(json_encode($ret));
  }

  function _validate_worksheet_api_request($api_key="") {
  	$this->load->model('settings');

  	if (!$api_key ) {
  		throw new Exception ( 'Invalid authorization.' );
  	}

    $is_api_enabled = $this->settings->get_value(Settings::WORKSHEET_API_KEY_ENABLED);

    if($is_api_enabled != VALUE_YES) {
      throw new Exception ( 'API access is disabled.' );
    }

   if($api_key !=  $this->settings->get_value(Settings::WORKSHEET_API_KEY_ID)) {
  	 throw new Exception ( 'Invalid authorization.' );
   }


  	return true;
  }



}
/* End of file Api51.php */
