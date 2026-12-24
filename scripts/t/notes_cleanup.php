<?php
/*
* Created on July 25, 2026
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
	$ci->load->model("campaigns");
	$ci->load->model("short_campaigns");
	$ci->load->model("notes");
	$ci->load->model("enquiry_notes");
	$ci->load->model("marketing_lead_notes");

	//Report request
	$notes = $ci->notes->list_notes_matching_text("uploaded Report Request");
	if(count($notes) > 0 ) {
		echo " report request  notes " . count($notes). "\n";
		_del_notes($ci,$notes);
	}

	$notes = $ci->notes->list_notes_matching_text("Repair Request Form already completed");
	if(count($notes) > 0 ) {
		echo " report request  notes " . count($notes). "\n";
		_del_notes($ci,$notes);
	}

/*

	$campaign_notes = $ci->notes->TMP_list_campaign_type_notes();
	if(count($campaign_notes) > 0 ) {
		echo " campaign notes  " . count($campaign_notes). "\n";
		_del_notes($ci,$campaign_notes);

	}

	$campaigns = $ci->campaigns->list_records();
	foreach ($campaigns as $campaign) {
		$notes = $ci->notes->list_notes_matching_text($campaign->name);
		if(count($notes) > 0 ) {
			echo " customer notes (campaign) " . count($notes). "\n";
			_del_notes($ci, $notes);
		}


		$e_notes = $ci->enquiry_notes->list_notes_matching_text($campaign->name);
		if(count($e_notes) > 0 ) {
			echo " enquiry notes (campaign) " . count($e_notes). "\n";
			_del_e_notes($ci,$e_notes);
		}
	}



	//Template
	$notes = $ci->notes->list_notes_matching_text("Template");
	if(count($notes) > 0 ) {
		echo " customer catalog notes " . count($notes). "\n";
		_del_notes($ci,$notes);
	}

	$e_notes = $ci->enquiry_notes->list_notes_matching_text("Template");
	if(count($e_notes) > 0 ) {
		echo " enquiry catalog notes " . count($e_notes). "\n";
		_del_e_notes($ci,$e_notes);
	}

	$m_notes = $ci->marketing_lead_notes->list_notes_matching_text("Template");
	if(count($m_notes) > 0 ) {
		echo " marketing lead catalog notes " . count($m_notes). "\n";
		_del_m_notes($ci,$m_notes);
	}



	$short_campaigns = $ci->short_campaigns->list_records();
	foreach ($short_campaigns as $s_campaign) {

		$notes = $ci->notes->list_notes_matching_text($s_campaign->name);
		if(count($notes) > 0 ) {
			echo " customer notes (short campaign)" . count($notes). "\n";
			_del_notes($ci,$notes);
		}

		$e_notes = $ci->enquiry_notes->list_notes_matching_text($s_campaign->name);
		if(count($e_notes) > 0 ) {
			echo " enquiry notes (short campaign)" . count($e_notes). "\n";
			_del_e_notes($ci,$e_notes);
		}
	}


*/



}catch (Exception $e) {
	echo $e->getMessage();
	var_dump( 't - Error '.$e->getMessage());

}

function _del_notes($ci, $records) {
	echo " Notes - ".count($records). "  DELETED\n";
	foreach ($records as $record) {
		$ci->notes->delete( $record->id);
	}

}

function _del_e_notes($ci, $records) {
	echo " Enquiry Notes - ".count($records). "  DELETED\n";
	foreach ($records as $record) {
		$ci->enquiry_notes->delete( $record->id);
	}

}

function _del_m_notes($ci, $records) {
	echo " Marketing Notes - ".count($records). "  DELETED\n";
	foreach ($records as $record) {
		$ci->marketing_lead_notes->delete( $record->id);
	}

}
