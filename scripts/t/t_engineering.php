<?php
/*
 * Created on June 15, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */



if (isset ($_SERVER['REMOTE_ADDR'])) {
	die('Command Line Only!');
}

set_time_limit(0);

ob_start();
require dirname(__FILE__) . '/../../index.php';
ob_end_clean();



try {

	$ci = & get_instance();
	$ci->load->model("orders");
	$ci->load->helper("engineering");

	//setup_users();
	//setup_productive_times();

//	setup_engineering_jobs();

	//tests();
/*
	var_dump(engineering_get_availability_hours(26, '2026-07-08'));

	$inprogress_engineer_ids =  $ci->orders->list_engineer_ids_having_jobs_not_ended();
	$inprogress_engineer2_ids =  $ci->orders->list_engineer2_ids_having_jobs_not_ended();

var_dump($inprogress_engineer_ids);
var_dump($inprogress_engineer2_ids);*/

//1790891881 = Thursday, October 1, 2026 at 9:58:01 PM
//1790892094 = Thursday, October 1, 2026 at 10:01:34 PM
//same days
test_net_working_hours("2026-10-01 21:58:01", "2026-10-01 22:01:34");
//friday ending
//test_net_working_hours("2026-10-15 14:00:00", "2026-10-16 17:00:00");
//sunday ending
//test_net_working_hours("2026-10-15 14:00:00", "2026-10-18 17:00:00");

//saturday start monday end
//test_net_working_hours("2026-10-17 14:00:00", "2026-10-19 17:00:00");

}catch (Exception $e) {
		echo $e->getMessage();
		var_dump( 'CRON - Error '.$e->getMessage());

}

function setup_engineering_jobs () {

	if (ENVIRONMENT == 'production'  ) {
		die ("Only for test environment");
	}
	 $ci = & get_instance();
	 $ci->load->model("orders");
	 $ci->load->model("items");
	 $ci->load->model("users");
	 $ci->load->model("inprogress_time_slots");
	 $ci->load->helper("engineering");

	$users = $ci->users->list_records();
	$engineer_ids_inprogress = array();
	$engineer_ids_completed = array();
	foreach ($users as $user) {
		if($user->role == Users :: ENGINEER_ROLE) {
			if($user->id%2 == 0) {
				$engineer_ids_inprogress[] = $user->id;
			}
			else {
				$engineer_ids_completed[]  = $user->id;
			}

		}
	}

	$warranty_order_ids = array();
	$n_engineers = count($engineer_ids_inprogress) + count($engineer_ids_completed);

	$orders = $ci->orders->list_records(0, $n_engineers);
	foreach ($orders as $order) {
		$warranty_order_ids[] = $order->id;
	}

	$n_warranty_orders = count($warranty_order_ids);

	//var_dump($warranty_order_ids);
	//var_dump($engineer_ids);

	$orders = $ci->orders->list_records();
	$n_orders = $ci->orders->count_records();

	$items_incomplete = $ci->items->list_records(0, 5);
	$items_complete = $ci->items->list_records(5, 10000);



 $status_names = get_order_status_names();

	$i = 0;
	$ts = time(); // strtotime(date("Y-m-d 09:10:00")) ; //- ( ($i % 2) * (2 * 24 * 60 * 60));
	foreach ($orders as $order) {
		$values = array();
		$values['status_name'] = $status_names[$i % count($status_names)];
		$values['order_ts'] = $ts -  24 * 60 * 60 ;

		if($i < 3) {
			$values['engineer_id'] = 0;
			$values['job_assigned_ts'] = 0;
			$values['job_completion_ts'] = 0;
			$values['warranty_reference_1'] = 0;
			$values['warranty_reference_2'] = 0;

		//	$values['status_name'] = $status_names[$i % count($status_names)];


			$item = $items_incomplete[$i % count($items_incomplete)];
			$ci->items->update($item->id, array('order_id' => $order->id));
		//	var_dump($item->id. " = ".$order->id);
		}
		else {

			$seq_engineer_completed =  $i % count($engineer_ids_completed);
			$seq_engineer_inprogress =  $i % count($engineer_ids_inprogress);


			if(engineering_get_is_inprogress_status($values['status_name'])) {
				$values['engineer_id'] = $engineer_ids_inprogress[$seq_engineer_inprogress];

				$values['job_assigned_ts'] = $ts;
				if(str_contains(strtolower($values['status_name']), "daec")) {
					$values['job_assigned_ts'] = $ts +  60 * 60;
				 }
				$values['job_completion_ts'] = 0;
			}
			else {
				$values['engineer_id'] = $engineer_ids_completed[$seq_engineer_completed];
				$values['job_assigned_ts'] = $ts -24*60*60 ;
				$values['job_completion_ts'] = $values['job_assigned_ts'] + 1*60*60;
			}

			//goods in
			$values['inside_ts'] = $values['job_assigned_ts'] ; //- 1* 60*60;

			$values['latest_fixably_note_ts'] = $values['job_completion_ts'] + 1*60*60;



			if($i >= ($n_orders - $n_warranty_orders)) {
				$seq_warranty =  $i % $n_warranty_orders;
				if($i%2 == 0) {
						$values['warranty_reference_1'] = $warranty_order_ids[$seq_warranty];
						$values['warranty_reference_2'] =0;
				}
				else {
						$values['warranty_reference_1'] = 0;
						$values['warranty_reference_2'] =  $warranty_order_ids[$seq_warranty];
				}

			}

			$item = $items_complete[$i % count($items_complete)];
			$ci->items->update($item->id, array('order_id' => $order->id));
		//	var_dump($item->id. " = ".$order->id);

		} //else


		$ci->orders->update($order->id, $values);

		//update time slots
		$delta_t =  ($values['job_completion_ts'] - $values['job_assigned_ts'])/4;
		$ci->inprogress_time_slots->delete_by_order_id($order->id);
		$start_ts = $values['job_assigned_ts'];
		for ($n = 0; $n < 4; $n++) {
			$start_ts = $start_ts +  $delta_t;
			$end_ts = $start_ts + $delta_t;
			$ci->inprogress_time_slots->create(array('order_id' => $order->id, 'start_ts' => $start_ts, 'end_ts' =>$end_ts ));
		}


		$i++;
	}
}

function setup_users () {

	if (ENVIRONMENT == 'production'  ) {
		die ("Only for test environment");
	}
	$ci = & get_instance();
	$ci->load->model("users");

	$records =  $ci->users->list_records ();
	$i = 1;
	foreach ($records as $user) {
		if(in_array(strtolower($user->first_name), array('michelle', 'mir', 'sara', 'mark', 'paula'))) {
			$ci->users->update($user->id, array('first_name'=>"Engineer", 'last_name' => $i, 'role' => Users:: ENGINEER_ROLE));
			$i++;
		}

	}

}

function setup_productive_times () {
	$ci = & get_instance();
	$ci->load->model("parts_summary");

	$records =  $ci->parts_summary->list_records ();
	foreach ($records as $record) {
		$ci->parts_summary->update($record->id, array('repair_time'=>3, 'warranty_time' => 5));
	}

}

function test_net_working_hours($d1, $d2) {
	$ts1 = strtotime ($d1);
	$ts2 = strtotime ($d2);
	$secs = engineering_get_net_working_seconds_between_ts($ts1, $ts2);
//	$hrs = $secs/(60*60);
	var_dump( "$d1 ~ $d2 = ".seconds_to_days_hours_minutes_label($secs));
}


function tests () {
	if (ENVIRONMENT == 'production'  ) {
		die ("Only for test environment");
	}
	$ci = & get_instance();

	$date_ymd_from = date('Y-m-d', time() - 10 * 24*60*60);
	$date_ymd_to = date('Y-m-d', time() + 10 * 24*60*60);


//	var_dump(engineering_list_jobs_completed($date_ymd_from));

engineering_list_jobs_incomplete($date_ymd_from, $date_ymd_to);

}
