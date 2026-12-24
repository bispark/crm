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
	 //$ci->load->model("orders");
	 //$ci->load->model("invoices");
	 $ci->load->helper("fixably");
	  //not used $ci->load->helper("aftership");
	   $ci->load->helper("mailchimp");
	  $ci->load->helper("ship24");
		$ci->load->model("shipments");
		$ci->load->model("trackings");

		$ci->load->model('items');
		$ci->load->model('orders');

		$ci->load->helper("engineering");



		//_part_analysis_timeframe($ci);

//refresh_orders("20031786");

//refresh_orders("", 1);


/*
$order_ids = $ci->items->list_order_ids();
//var_dump($order_ids);
foreach ($order_ids  as $order_id) {
    var_dump($order_id);
		fetch_orders("", 0, 1, $order_id);

}
*/



//	refresh_orders("", time() - 6 * 24*60*60);
//	refresh_orders("", 1);

	//refresh_orders();

	//	export_customer_to_mc(1030);

		//var_dump($ci->shipments->list_non_delivered_tracking_numbers());


	 //$ci->load->helper("vq");
	   //refresh_customers();
	 //refresh_orders("", time()-1000*24*60*60);
	 //', '20000041, 20000043
	// refresh_shipments(20000045);
	//
	/*$shipments = $ci->shipments->list_records();
	foreach ($shipments as $shipment) {
		if($shipment->tracking_number) {
			echo "refresh $shipment->tracking_number \n";
			refresh_orders($shipment->order_id);
		}
	}*/

	//test_order('20011099');

	 //refresh_orders(20011147); //20000041, 20000002
	 //refresh_invoices(0);
	 //$ci->load->model("items");

	 //var_dump($ci->items->get_order_id(2));

	 //refresh_customers(7423);
	 //cust id should be 1014
	 //var_dump($ci->orders->get_customer_id(20000034));
	 //var_dump($ci->invoices->get_customer_id(1003));
	 //refresh_dates();

	 // refresh_trackings();

	  //refresh_trackings(''1z7YV1770493638397');

	 // get_visitors();
	// get_trackings();

	//refresh_leads(time()-1000*24*60*60)
	//var_dump(refresh_leads());

	//fetch_lead_contacts(18178621);


//test_order('20011147');
//refresh_tracking('1z7YV1770493638397');



}catch (Exception $e) {
		echo $e->getMessage();
		var_dump( 'CRON - Error '.$e->getMessage());

}

function _part_analysis_timeframe($ci) {
	/*
	array(2) {
	  [0]=>
	  object(stdClass)#32 (4) {
	    ["id"]=>
	    string(8) "20000069"
	    ["job_completion_ts"]=>
	    string(10) "1767281882"
	    ["warranty_reference_1"]=>
	    string(8) "20000043"
	    ["warranty_reference_2"]=>
	    string(1) "0"
	  }
	  [1]=>
	  object(stdClass)#33 (4) {
	    ["id"]=>
	    string(8) "20000010"
	    ["job_completion_ts"]=>
	    string(10) "1767281882"
	    ["warranty_reference_1"]=>
	    string(8) "20000058"
	    ["warranty_reference_2"]=>
	    string(1) "0"
	  }
	  */

	  $t = time();
		$d =  24*60*60;
		$td5 = $t - $d *5;

		$td30 = $t - $d *30;
		$td50 = $t - $d *50;
		$ci->orders->update(20000069, array('job_completion_ts' => $t, 'closed_ts' => $t));
		$ci->orders->update(20000043, array('job_completion_ts' => $td5, 'closed_ts' => $td5));

		$ci->orders->update(20000010, array('job_completion_ts' => $td30, 'closed_ts' => $td30));
		$ci->orders->update(20000058, array('job_completion_ts' => $td50, 'closed_ts' => $td50));
}
