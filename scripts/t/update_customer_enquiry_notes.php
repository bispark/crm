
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
	$ci->load->model("notes");
	$ci->load->model("enquiry_notes");

	$criteria = " callback_completed = ".VALUE_NO;

	$notes = $ci->notes->list_records(0, '',  'created',  'desc', "", "", $criteria);
	$cnt = 0;

	foreach ($notes as $note) {
		if($note->callback_result_text || $note->welcome_call_result_text || $note->lapsed_call_result_text || $note->marketing_call_result_text || $note->cloudtalk_call_result_text) {
			$ci->notes->update($note->id, array('callback_completed' => VALUE_YES));
			$cnt++;
		}
	}

		echo "$cnt  notes updated\n";

	$notes = $ci->enquiry_notes->list_records(0, '',  'created',  'desc', "", "", $criteria);
	$cnt = 0;

	foreach ($notes as $en_note) {
		if($note->callback_result_text ) {
			$ci->enquiry_notes->update($note->id, array('callback_completed' => VALUE_YES));
			$cnt++;
		}
	}

	echo "$cnt enquiry notes updated\n";

}
	catch (Exception $e) {
		echo $e->getMessage();
		var_dump( ' Error '.$e->getMessage());

}
