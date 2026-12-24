<?php
/*
* Created on January 26, 2026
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
	$ci->load->model('users');
	$ci->load->model('live_calls');
	$ci->load->model('user_live_calls');
	$ci->load->helper('cloudtalk');

  $agent_email = 'bisparkdev@gmail.com'; //'dave@cvelectronics.co.uk'; //

	$ci->live_calls->cleanup(0);

	$live_call_id = create_call_started($ci, $agent_email);
	sleep(5);

	update_call_as_answered($ci, $live_call_id);
	sleep(300);
	//update_call_as_ended($ci, $live_call_id);




}catch (Exception $e) {
	echo $e->getMessage();
	var_dump( 't - Error '.$e->getMessage());

}
function cleanup($ci) {
	$ci->user_live_calls;
}

function create_call_started ($ci, $agent_email) {
	$values = array();


	//	$values['phone'] = '11221122112'; //enquiry
	$values['phone'] = '1772283743'; //alt customer number
//	$values['phone'] =  mt_rand(1000000000, 9999999999);
	$values['event'] = 'call started';
	$values['call_uuid'] = "uuid-".time();
	$values['call_id'] = 0;

	$values['agent_email'] = $agent_email;
	$u = $ci->users->get_by_email($agent_email);
	if(!is_null($u)) {
		$values['agent_first_name'] = $u->first_name;
		$values['agent_last_name'] =  $u->last_name;
	}

	return $ci->live_calls->create($values);
}

function update_call_as_answered($ci, $live_call_id) {
	$ci->live_calls->update($live_call_id, array('event' => 'call answered'));
}

function update_call_as_ended($ci, $live_call_id) {
	$ci->live_calls->update($live_call_id, array('event' => 'call ended', 'call_id' => time()));
	$live_call = $ci->live_calls->get_by_pk($live_call_id);
	if(!is_null($live_call)) {
		cloudtalk_update_call_plus_form_call_id($live_call->call_uuid, $live_call->call_id);
	}

}
