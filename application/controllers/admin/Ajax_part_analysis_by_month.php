<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on October 06, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Ajax_part_analysis_by_month extends CI_Controller {

	function __construct() {
		parent :: __construct();

		check_admin(true);
		$this->load->model('service_type_ai_analysis');
	}

	function delete() {
		$data = get_page_data();
		$id = $this->input->post('id');
		$data['service_type_ai_analysis'] = ($id != '') ? $this->service_type_ai_analysis->get_by_pk($id, array('id')) : null;

		if (is_null($data['service_type_ai_analysis']) ) {
			return respond_error('Invalid dataset identifier.');
		}


		if (!$this->service_type_ai_analysis->delete(
				 $id
			)) {
			return  respond_error('Error while deleting the service type ai analysis.');
		}

		set_flash_message('Service type ai analysis deleted successfully.');
		return respond_success();
	}
	function show_analysis($type, $id) {
		$this->load->library('parse_down');
		$data = get_page_data();

		$cols =  $type == 'query' ? array('query') : array('response');
		$data['service_type_ai_analysis'] = $id ?  $this->service_type_ai_analysis->get_by_pk($id, $cols) : null;
		if(is_null($data['service_type_ai_analysis'])) {
			respond_error("Invalid service_type_ai_analysis ID. No dataset found.");
		}
		$data['response_content'] = "";
		$data['query_content'] = "";

		if($type == 'query') {
			$data['query_content'] =  $data['service_type_ai_analysis']->query;
		}
		else {
			$data['response_content'] =  $this->parse_down->to_html($data['service_type_ai_analysis']->response);
		}

		respond_success($this->load->view('admin/part_analysis_by_month/weekly_ai_summary/view_analysis_dlg', $data, TRUE));

	}





}

/* End of file ajax_part_analysis_by_month.php */
