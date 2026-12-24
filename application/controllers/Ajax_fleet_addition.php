<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on August 03, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Ajax_fleet_addition extends CI_Controller {

	function __construct() {
		parent :: __construct();

		check_non_engineer_logged_in(true);
		$this->load->model('fleet_additions');



	}

 function toggle_actioned() {

	 $id = $this->input->post('fleet_addition_id');
	 $value = $this->fleet_additions->get_is_actioned_value($id);
	 $new_value = $value ==  VALUE_YES ? VALUE_NO : VALUE_YES;
	 $this->fleet_additions->update ($id, array("is_actioned" => $new_value));


	 return respond_success($new_value == VALUE_YES ? 'Yes': 'No');
 }


}


/* End of file Ajax_fleet_addition.php */
