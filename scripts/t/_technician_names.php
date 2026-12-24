
<?php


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
	$ci->load->helper("fixably");


	$cols = array('id');
	$filter = array('engineer_id >' => '0');

	$orders = $ci->orders->list_records(0, '','created','desc', $filter, $cols);
	$technicians = array();
	foreach ($orders as $order) {
		$arr = _get_fixably_order_technician($order->id);
		if(!$arr || !isset($arr['technician']) || !isset($arr['technician_1'])) {
			echo "Skipping $order->id, no details \n";
			continue;
		}
		if(!in_array($arr['technician'], $technicians)) {
			$technicians[] = $arr['technician'];
		}

	/*	if($arr['technician_1']) {
			echo "Skipping $order->id, {$arr['technician_1']} already defined \n";
			continue;
		}
		if($arr['technician']) {
			$custom_fields = array();
			$custom_fields['1st-technician'] = $arr['technician'];
			echo "updating 1st-technician: {$arr['technician']} order-id:  $order->id \n";
		  fixably_update_order($order->id, array(), $custom_fields);

		}*/


	}

	echo (@implode("\n", $technicians));


} catch (Exception $e) {
		echo $e->getMessage();
		var_dump( ' Error '.$e->getMessage());

}

function _get_fixably_order_technician ($order_id) {
	$ci = & get_instance();
  $ci->load->model('settings');


	$headers = ['Authorization: '.$ci->settings->get_value(Settings::FIXABLY_API_KEY), 'Accept: application/json'];
	$ws_url = get_fixably_api_url()."orders/".$order_id.'?expand=status,orderedBy,lines(items(product)),shipments,queue,items(notes(createdBy)),handledBy';

	$resp = new stdClass();
	$o = json_decode( curl($ws_url, $headers));
	$resp->items = isset($o->id) ? array($o) : array();
	$resp->totalItems = count($resp->items);

	if(!$resp) {
     return;
  }
  if(isset($resp->status) && isset($resp->message)) {
    return;
  }

	$technician ="";
  foreach ($resp->items as $resp_item) {
		if ($resp_item->handledBy &&  isset($resp_item->handledBy->firstName)) {
		  $handler_first_name =  $resp_item->handledBy->firstName;
		  $handler_last_name = isset($resp_item->handledBy->lastName) ? $resp_item->handledBy->lastName : '';
			$technician =  $handler_first_name. " ".$handler_last_name;
		}
	}
 $technician_1 = "";
	if(isset($resp_item->customFields)) {
	  if(isset($resp_item->customFields->{"1st-technician"})) {
	    $technician_1 = $resp_item->customFields->{"1st-technician"};

	  }
	}

	return array('technician' => $technician, 'technician_1' => $technician_1);
}
