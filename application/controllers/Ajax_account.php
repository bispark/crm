<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on May 25, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */

class Ajax_account extends CI_Controller {

	function __construct() {
		parent :: __construct();

		check_logged_in(true);

		$this->load->model('users');

	}


	function delete_avatar() {

		$avatar = $this->users->get_avatar(get_user_id());
		if ($avatar) {
			delete_profile_image($avatar);
			$this->users->update(get_user_id(), array('avatar'=>''));
			reset_my_avatar();
			set_flash_message('Avatar has been removed.');

		}
		respond_success();


	}


}

/* End of file ajax_account.php */
