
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
	$ci->load->helper('linkly');
	$resp = linkly_fetch_links();
	var_dump($resp->total_entries);
	var_dump($resp->links[0]);


	/*
	$headers = [ 'Accept: application/json'];

	//https://app.linklyhq.com/api/v1/workspace/300296/clicks?end=2025-06-25&start=2025-05-27&workspace_id=300296&api_key=nv4FJE9vsgGNQFVte%2F%2BlBQ%3D%3D

	$ws_url = 'https://app.linklyhq.com/api/v1/workspace/136844/list_links?page=1&page_size=3&api_key=BpYiji1B883x4mqw6EmRfg==&sort_by=name&sort_dir=desc';

//click data for sparline charts
//https://app.linklyhq.com/api/v1/workspace/42/clicks?link_id=24&bots=false&unique=false&format=json&timezone=America%2FNew_York&frequency=day
//$ws_url = 'https://app.linklyhq.com/api/v1/workspace/136844/clicks?link_id=31276767&bots=false&unique=false&format=json&timezone=UTC&api_key=BpYiji1B883x4mqw6EmRfg==';


	$o =  curl($ws_url, $headers);
	var_dump(json_decode($o));
	*/

} catch (Exception $e) {
		echo $e->getMessage();
		var_dump( ' Error '.$e->getMessage());

}
