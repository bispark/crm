<?php
/*
* Created on May 29, 2026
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
	$ci->load->model('items');

	$make="mercedes";
	$year = 2014;

//array( 2026, 2025, 2024, 2023);


	//$x = fleet_detail_find_significant_range_parts(2026, $make, $year);
	//var_dump($x);

	$primary_groups = $ci->items->list_primary_groups_by_vehicle_type_reg_year_for_analysis ($make, $year);

var_dump($primary_groups);


}catch (Exception $e) {
	echo $e->getMessage();
	var_dump( 't - Error '.$e->getMessage());

}

function get_date() {
	"Array
	(
	    [address] => Array
	        (
	            [address_line] => Museum Park 1
	            [city] => Rotterdam
	            [country] => NL
	            [postal_code] => 3015CB
	            [province] => Zuid-Holland
	        )

	    [branch] => Array
	        (
	            [branch_international_01] => 62.01
	            [branch_international_type] => NACE
	            [branch_local_01] => 6201
	            [branch_local_type] => SBI
	        )

	    [comment] => Hot lead — replied to last campaign, schedule a follow-up.
	    [company_codes] => Array
	        (
	            [coc_number] => 12345678
	            [vat_number] => NL888888888B01
	        )

	    [company_name] => Leadinfo Global Solutions
	    [domain] => leadinfo.com
	    [email_address] => hello@leadinfo.com
	    [founding_date] => 2017-02-01T00:00:00+00:00
	    [id] => 9999999
	    [leadinfo_inbox_url] => https://portal.leadinfo.com/inbox/today/9999999
	    [legal_form] => Besloten Vennootschap (BV)
	    [legal_form_name] => Leadinfo Insights B.V.
	    [name] => Leadinfo Insights B.V.
	    [pages] => [{'url': 'https: //www.leadinfo.com/','title': 'Leadinfo — Turn anonymous visitors into leads','duration': 45,'referrer': 'https: //www.google.com/'}, {'url': 'https: //www.leadinfo.com/features','title': 'Features','duration': 90,'referrer': 'https: //www.leadinfo.com/'}, {'url': 'https: //www.leadinfo.com/pricing','title': 'Pricing','duration': 75,'referrer': 'https: //www.leadinfo.com/features'}]
	    [phone_number] => +31108080570
	    [purpose] => Het leveren van innovatieve softwareoplossingen voor leadgeneratie en website-analyse om B2B-bedrijven te helpen groeien door websitebezoekers om te zetten in waardevolle klanten.
	    [sessions] => 5
	    [size] => Array
	        (
	            [employees_primary_location] => 120
	            [employees_total] => 150
	            [sales_volume] => 14000000
	        )

	    [socials] => Array
	        (
	            [dribbble] => https://dribbble.com/leadinfo
	            [facebook] => https://www.facebook.com/leadinfo
	            [github] => https://github.com/leadinfo
	            [instagram] => https://www.instagram.com/leadinfo
	            [linkedin] => https://www.linkedin.com/company/leadinfo
	            [pinterest] => https://www.pinterest.com/leadinfo
	            [twitter] => https://twitter.com/leadinfo
	            [vimeo] => https://vimeo.com/leadinfo
	            [whatsapp] => +31108080570
	            [xing] => https://www.xing.com/companies/leadinfo
	            [youtube] => https://www.youtube.com/@leadinfo
	        )

	    [tags] => [{'id': 101,'name': 'Power User','is_global': 0,'company_id': null}, {'id': 102,'name': 'Expansion','is_global': 0,'company_id': null}]
	    [trigger_id] => 1
	    [trigger_name] => My name for this awesome trigger
	    [unique_days] => 3
	    [visit] => Array
	        (
	            [campaign] => brand_awareness
	            [duration_raw] => 120500
	            [first_event_at] => 2026-01-01T09:00:00+00:00
	            [last_event_at] => 2026-01-10T09:58:00+00:00
	            [medium] => organic
	            [session_click_id] => CjwKCAiAz--OBhBIEiwAG1rIOhR4zewqkzT10HJ4rIYQjQpsT7KBqiOgTEN25-ECZ7e3t83MG5NM2BoCt7IQAvD_BwE
	            [session_click_provider] => Google Ads
	            [source] => google
	            [term] => lead generation software
	        )

	    [webhook_dispatch_timestamp] => 2026-01-10T10:00:00+00:00
	)";
}
