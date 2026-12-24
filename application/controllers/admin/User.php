<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on May 25, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */

class User extends Base_Controller {


	function __construct()
	{
		parent::__construct();
		check_manager_or_admin();
		$this->load->model('users');
		$this->load->model('user_skills');
		$this->load->model('settings');

		$this->load->library('form_validation');
		$this->load->library('user_validation');

		$error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;


	}


	function index() {

		$data =get_page_data();
		$data['selected_mi'] = 'user';

		$data['sort_col'] = 'created';
		$data['sort_order'] = 'desc';

		$data['hide_blocked_users'] = $this->settings->get_value(Settings::ADMIN_HIDE_BLOCKED_USERS);
    if(!$data['hide_blocked_users']) {
      $data['hide_blocked_users'] = VALUE_YES;
      $this->settings->set_value(Settings::ADMIN_HIDE_BLOCKED_USERS, $data['hide_blocked_users']);
    }


		$page = 1;

		$uris = array('admin', 'user', 'index', 'page');
		$items_per_page = get_table_rows_per_page();

		$get = $this->uri->uri_to_assoc(4);
		if (isset ($get['page']) && !empty ($get['page'])) {
				$page = $get['page'];
		}

		if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

			$this->session->set_userdata('user_sort_col', $get['sort_col']);
		}
		if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

			$this->session->set_userdata('user_sort_order', $get['sort_order']);
		}


		$sort_col = $this->session->userdata('user_sort_col');
		$sort_order = $this->session->userdata('user_sort_order');

		if ($sort_col) {
			$data['sort_col'] = $sort_col;
		}
		if ($sort_order) {
			$data['sort_order'] = $sort_order;
		}


	 $offset = $page - 1;
	 $exclude_name = "mailchimp";
	 $only_active = $data['hide_blocked_users'] == VALUE_YES;
	 $data['records'] = $this->users->list_records($offset*$items_per_page, $items_per_page, $data['sort_col'], $data['sort_order'], $exclude_name, $only_active);




		$total_rows = $this->users->count_records($exclude_name, $only_active);

		$pagination_link_db = site_url().implode('/', $uris) . "/";

		$data['from_record'] = $offset*$items_per_page + 1;
		$data['to_record'] = $data['from_record'] + count($data['records']) -1;


		$data['current_page'] = $page;
		$data['items_per_page'] = $items_per_page;
		$data['total_rows'] = $total_rows;

		$data['num_display_entries'] = 3;
		$data['pagination_link_db'] = $pagination_link_db;



		$data['vendor_js_files'] = array(
	    'bootstrap-5-multiselect/dist/js/bootstrap-multiselect.min',
	  );
	  $data['vendor_css_files'] = array(
	    'bootstrap-5-multiselect/dist/css/bootstrap-multiselect.min'
	  );


		$data['pagination_block'] = $this->load->view('pagination_block', $data, true);

		$data['script_block'] = $this->load->view('admin/user/script', array(), true);
		$data['page'] = $this->load->view('admin/user/list_users', $data, true);


		$this->_load($data);

	}

	public function list_skills($user_id ="") {
    $data =get_page_data();
    $data['selected_mi'] = 'user';
    $data['sort_col'] = 'created';
		$data['sort_order'] = 'desc';

		$data["user"] = $user_id? $this->users->get_by_pk($user_id, array('id', 'first_name', 'last_name')) : null;

		if(is_null($data["user"])) {
			set_flash_message("No such user exists!", true);
			redirect('admin/user');
		}


		$data['records'] = $this->user_skills->list_records($user_id,  $data['sort_col'], $data['sort_order']);
		$data['total_rows'] = count($data['records']);

    $data['script_block'] = $this->load->view('admin/user/skills/script', array(), true);
		$data['page'] = $this->load->view('admin/user/skills/list_skills', $data, true);


		$this->_load($data);
	}


  function add_skill() {
    $data = get_page_data();
    $data['selected_mi'] = 'user';

		$user_id = $this->input->post('user_id');
		if(!$user_id) {
			set_flash_message("No such user found.", true);
			redirect('admin/user');
		}

		$this->form_validation->set_rules('part_number_or_pattern', 'part number or pattern', $this->config->item('comma_separated_part_number_or_pattern_rules'));

		try {
			if ($this->form_validation->run()) { // validation ok


				$added_skills = array();

				$str = $this->input->post('part_number_or_pattern');
				$part_number_or_patterns = @explode(",", $str);
	 		  $part_number_or_patterns = array_filter(array_map('trim', $part_number_or_patterns)); //remove empty values

			 foreach ($part_number_or_patterns as $part_number_or_pattern) {
				 if($this->user_skills->get_is_user_id_part_number_exists($user_id, $part_number_or_pattern)) {
					 continue;
				 }
				 $ret = $this->user_skills->create(array('user_id' => $user_id, 'part_number_or_pattern'=>$part_number_or_pattern));


				 if(!$ret) {
					 throw new Exception ("Error while adding product skill.");
				 }
				 $added_skills[] = $part_number_or_pattern;
			 }





        $data['message'] = (!empty($added_skills)) ? "Skills  ~ ".@implode(", ", $added_skills)." added successfully."
				: "No new skills added.";

				set_flash_message($data['message']);

				redirect('admin/user/list_skills/'.$user_id);
      }


		} catch (exception $excep) {
			$data['errors'][] = $excep->getMessage();
		}
		return $this->list_skills($user_id);

  }

  function delete_skill ($id= "") {
    $data = get_page_data();
    $data['selected_mi'] = 'user';

    $data['user_skill'] = ($id != '') ? $this->user_skills->get_by_pk($id) : null;

    $msg = "";

    if (is_null($data['user_skill']) ) {

      $msg = 'Error while deleting the product skill. No such dataset exists.';
    }
    else {
      if (!$this->user_skills->delete($id )) {
        $msg = 'Error while deleting the product skill.';
      }

    }



    if(!$msg) {
      $msg = 'Skill deleted successfully.';
    }
    set_flash_message($msg);
    redirect ('admin/user/list_skills/'.$data['user_skill']->user_id);

  }




}
/* End of file user.php */
