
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
	$ci->load->helper("fixably");



	//"firstName":"okm","lastName":"ok","company":"ggg","phone":"1111222222","email":"m@n.com","shippingAddress":{"address1":"","address2":"","zip":"","city":"","state":"","country":""},"billingAddress":{"address1":"","address2":"","zip":"","city":"","state":"","country":""},"customFields":{"lead":["Other"],"welcome-box-sent":"0","welcome-pack-sent":"0","created-by":"cloudtalk"}}


/*
	$custom_fields = array('created-by' => 'cloudtalk', 'lead' => "Other"); //, 'lead'=> array('Other')

	$values = array ('contact_name' => 'NEW last', 'company'=>"comp".time(), 'phone'=> "+911234567892", 'email' => time()."@example.com");
	$customer_id = "";
	fixably_create_or_update_customer($values, $custom_fields, $customer_id);*/

//	fixably_update_order('20000044', '11.12.2025');

//var_dump(fixably_create_order_note('20000008', 'Unit / Part Ordered - '.site_url('collections/list_spares_shipments')));

//var_dump(fixably_get_end_user_details(20000007));

//refresh_custom_fields();
//var_dump(fixably_create_new_order(1127));

//update_customer_delay_percent();
//var_dump(get_customer_score_by_customer_id(2844));

//with notes - issues, details....
//refresh_orders(20000061);
//refresh all parts
	//refresh_parts("", 1);;

//refresh_orders(20000108);
//select * from orders where id=20000108

//$file_name = "1Z7YV1770493638397";
//var_dump(fetch_order_file(20000108,$file_name));
//$ins_500 = $ci->config->item('INS_500');
//fixably_add_order_line(20000007,  $ins_500['product_id'], 1, $ins_500['price_range'],$ins_500['price'],$ins_500['VAT']);


//20000135 20000139
//$debug = true;
//fetch_orders('',  0, 1, 20000135, $debug);

//fixably_update_order(20000011, array('internalReference'=>'INTREF'));

//fixably_create_part("mypartnumber1", "mypartnumber1", "testing", "description etc");

//$debug = true;
//fetch_orders('',  0, 1, 20000108, $debug);

$cont = fixably_get_shipment_label(20000055, '1Z7YV1770499291189');
var_dump($cont);

} catch (Exception $e) {
		echo $e->getMessage();
		var_dump( ' Error '.$e->getMessage());

}
