<?php
/*
 * Created on April 16, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */

 if (!defined('BASEPATH'))
 	exit ('No direct script access allowed');



class Line_item_analysis extends Base_Controller {

	function __construct()
	{
		parent::__construct();
		check_manager_or_admin();

    $this->load->library('form_validation');
    $this->load->library('user_validation');

    $this->load->model('items');
    $this->load->model('parts');
    $this->load->model('part_groups');
    $this->load->model('part_group_vehicle_types');
    $this->load->model('excluded_parts');

    $this->load->helper('line_item_analysis');



    $error_delimiters = get_error_delimiters();
		$this->user_validation->set_error_delimiters($error_delimiters[0], $error_delimiters[1]);

		//do not change this, object pointed to  form_obj is used by form_error helper!
		$this->form_validation = $this->user_validation;

	}

  public function index() {
    $data =get_page_data();
    $data['selected_mi'] = 'admin-line-item-analysis';
    $data['sort_col'] = 'name';
    $data['sort_order'] = 'asc';

    $data['part_group'] = null;


    $vehicle_types =  array();
    $part_numbers =  array();




    $excluded_part_numbers = $this->excluded_parts->list_part_numbers();
    $data['records'] = $this->items->list_items_for_analysis($vehicle_types, $part_numbers, $excluded_part_numbers);



    $part_number_summary_assoc = array();

    foreach($data['records'] as $record) {
      if(!isset($part_number_summary_assoc[$record->part_number])) {
        $o = new StdClass;
        $o->part_total = 0;
        $o->highest_quantity = 0;
        $o->highest_quantity_year = "";
        $o->cve_remanufactured_year = "";
        $o->significant_range = array();
        $o->year_totals = array();
        $part_number_summary_assoc[$record->part_number] = $o;
      }

      $part_summary = $part_number_summary_assoc[$record->part_number];
      $part_summary->part_total = $part_summary->part_total + $record->year_total;
      if($record->year_total > $part_summary->highest_quantity) {
        $part_summary->highest_quantity = $record->year_total;
        $part_summary->highest_quantity_year = $record->reg_data_year;
      }
      $part_summary->year_totals[] = $record->year_total;

      $order_closed_ts = $this->items->get_latest_order_closed_ts_for_part_numbers(array($record->part_number));
      $year = $order_closed_ts > 0 ? date('Y', $order_closed_ts) : 0;
      $part_summary->cve_remanufactured_year = $year; //$year >= 2025 ? $year : '';
    }

    foreach($data['records'] as $record) {
      $part_summary = $part_number_summary_assoc[$record->part_number];
      $record->year_percentage = 0.0;
      if($part_summary->part_total > 0) {
        $record->year_percentage = $record->year_total*100/$part_summary->part_total;
        if($record->year_percentage > 10) {
          $part_summary->significant_range[] = $record->reg_data_year;
        }
      }

      $part_summary->variance = line_item_analysis_compute_variance($part_summary->year_totals);

    }


    $data['part_number_summary_assoc'] = $part_number_summary_assoc;

    $prev_part_number = "";
    for($i = 0; $i < count($data['records']); $i++) {

      $record = $data['records'][$i];

      $is_first_record = $i == 0;
      $is_prev_part_number_different = !$is_first_record && $data['records'][$i-1]->part_number != $record->part_number;
      $record->show_header_row = $is_first_record || $is_prev_part_number_different;

      $is_last_record = ($i == count($data['records']) - 1);
      $is_next_part_number_different = !$is_last_record && $data['records'][$i+1]->part_number != $record->part_number;
      $record->show_summary_row = $is_last_record || $is_next_part_number_different;




      $record->part_number_label  = $record->part_number == $prev_part_number ? "" : $record->part_number;
      $prev_part_number = $record->part_number;
    }




    $data['page'] = $this->load->view('admin/line_item_analysis/list_analysis', $data, true);

    $this->_load($data);
  }

  public function by_part_group($part_group_id="") {
    $data =get_page_data();
    $data['selected_mi'] = 'admin-line-item-analysis';


    $data['sort_col'] = 'name';
    $data['sort_order'] = 'asc';

    $data['part_group'] = $part_group_id ? $this->part_groups->get_by_pk($part_group_id) : null;
    if(is_null($data['part_group'])) {
      set_flash_message('invalid part group.');
      redirect('admin/part_analysis/part_groups');
    }

    $vehicle_types =  array(); //$this->part_group_vehicle_types->get_vehicle_types_by_part_group_id($part_group_id);

    $ret = line_item_analysis_part_group_analysis ($part_group_id,   $vehicle_types);


    $data['part_numbers'] = $ret['part_numbers'];
    $closed_year_reg_year_records = $ret['closed_year_reg_year_records'];

    $data['closed_year_tables'] = array();
    //var_dump($closed_year_reg_year_records);
    //exit();

    foreach ($closed_year_reg_year_records as $record) {
      $data['closed_year_tables'][] = $this->load->view('admin/line_item_analysis/closed_order_year_table', array('order_closed_year' => $record['order_closed_year'], 'closed_year_records' => $record['closed_year_records'], 'summary' => $record['summary']), true);
    }


    $data['page'] = $this->load->view('admin/line_item_analysis/list_analysis_by_part_group', $data, true);

    $this->_load($data);
  }
/*
  public function by_part_group_OLD($part_group_id="") {
    $data =get_page_data();
    $data['selected_mi'] = 'admin-line-item-analysis';


    $data['sort_col'] = 'name';
    $data['sort_order'] = 'asc';

    $data['part_group'] = $part_group_id ? $this->part_groups->get_by_pk($part_group_id) : null;
    if(is_null($data['part_group'])) {
      set_flash_message('invalid part group.');
      redirect('admin/part_analysis/part_groups');
    }


    $vehicle_types =  array(); //$this->part_group_vehicle_types->get_vehicle_types_by_part_group_id($part_group_id);
    $data['part_numbers'] = $this->parts->list_part_numbers_by_primary_group_id($part_group_id);



    $closed_years = $this->config->item('line_item_analysis_order_closed_years');
    $data['closed_year_tables'] = array();

    $excluded_part_numbers = $this->excluded_parts->list_part_numbers();

    foreach ($closed_years as $closed_year) {
      $closed_year_records = $this->items->list_items_for_analysis_grouped_by_reg_year_for_order_closed_year($closed_year, $vehicle_types, $data['part_numbers'], $excluded_part_numbers);
      $summary = new StdClass;
      $summary->year_totals = array_column($closed_year_records, 'year_total');
      $summary->variance = $this->_compute_variance($summary->year_totals);
      $summary->part_total = array_sum($summary->year_totals);
      $summary->significant_range = array();

      $summary->highest_quantity = 0;
      $summary->highest_quantity_year = "";

      foreach ($closed_year_records as $record) {

        $record->year_percentage = 0.0;
        if($summary->part_total > 0) {
          $record->year_percentage = number_format($record->year_total*100/$summary->part_total, 2) ;
          if($record->year_percentage > 10) {
            $summary->significant_range[] = $record->reg_data_year;
          }
        }

        if($record->year_total > $summary->highest_quantity) {
          $summary->highest_quantity = $record->year_total;
          $summary->highest_quantity_year = $record->reg_data_year;
        }
      }




      $data['closed_year_tables'][] = $this->load->view('admin/line_item_analysis/closed_order_year_table', array('order_closed_year' => $closed_year, 'closed_year_records' => $closed_year_records, 'summary' => $summary), true);
    }


    $data['page'] = $this->load->view('admin/line_item_analysis/list_analysis_by_part_group', $data, true);

    $this->_load($data);
  }
*/

	public function part_groups() {
    $data =get_page_data();
    $data['selected_mi'] = 'admin-line-item-analysis';
    $data['sort_col'] = 'name';
		$data['sort_order'] = 'asc';

    $uris = array('admin', 'line_item_analysis', 'part_groups', 'page');

		$get = $this->uri->uri_to_assoc(4);
		if (isset ($get['page']) && !empty ($get['page'])) {
				$page = $get['page'];
		}

    if (isset ($get['sort_col']) && !empty ($get['sort_col'])) {

			$this->session->set_userdata('line_item_analysis_part_group_sort_col', $get['sort_col']);
		}
		if (isset ($get['sort_order']) && !empty ($get['sort_order'])) {

			$this->session->set_userdata('line_item_analysis_part_group_sort_order', $get['sort_order']);
		}


		$sort_col = $this->session->userdata('line_item_analysis_part_group_sort_col');
		$sort_order = $this->session->userdata('line_item_analysis_part_group_sort_order');

		if ($sort_col) {
			$data['sort_col'] = $sort_col;
		}
		if ($sort_order) {
			$data['sort_order'] = $sort_order;
		}



		$data['records'] = $this->part_groups->list_records( $data['sort_col'], $data['sort_order'], Part_groups::TYPE_PRIMARY);
    foreach ($data['records'] as $record) {
      $vehicle_types =  $this->part_group_vehicle_types->get_vehicle_types_by_part_group_id($record->id);
      $record->vehicle_types = empty($vehicle_types) ? "" : @implode(", ", $vehicle_types);
    }
		$data['total_rows'] = $this->part_groups->count_records( Part_groups::TYPE_PRIMARY);

    $data['script_block'] = $this->load->view('admin/line_item_analysis/script', array(), true);
		$data['page'] = $this->load->view('admin/line_item_analysis/list_part_groups', $data, true);


		$this->_load($data);
	}



}
