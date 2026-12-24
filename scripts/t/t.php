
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
	//$ci->load->library('parse_down');
	//$markdown_text = "### Another Heading\n\nSome inline `code` block.";
//	var_dump($ci->parse_down->to_html($markdown_text));
	 //$ci->load->helper('db_backup');

	//db_backup_run();

	$year = 2026;
$week = 40;

$startDate = date("Y-m-d", strtotime("{$year}-W{$week}-1")); // Monday
$endDate   = date("Y-m-d", strtotime("{$year}-W{$week}-7")); // Sunday

echo "Start: $startDate\n";
echo "End: $endDate\n";

var_dump(get_week_number_details_assoc(2026, 9));


} catch (Exception $e) {
		echo $e->getMessage();
		var_dump( ' Error '.$e->getMessage());

}

function get_week_number_details_assoc($year, $month) {
    $first_day = strtotime("$year-$month-01");
    $last_day = strtotime("last day of $year-$month");

    $week_numbers = [];
    $current = $first_day;

    while ($current <= $last_day) {
        $week_numbers[] = (int)date('W', $current);
        // Advance to the next week (or last day if close to the end)
        $current = strtotime('+1 week', $current);
    }

    // Add the final day's week number just in case the loop stepped over it
    $week_numbers[] = (int)date('W', $last_day);

		$week_numbers = array_values(array_unique($week_numbers));

		$n = 1;
		$week_details_assoc = array();
		foreach ($week_numbers as $week_number) {
			$o = new StdClass;
			$o->week_number_of_month = $n;
			$o->week_number = $week_number;
			$o->start_date =  date("Y-m-d", strtotime("{$year}-W{$week_number}-1")); //Monday
			$o->end_date   = date("Y-m-d", strtotime("{$year}-W{$week_number}-7")); // Sunday
			$week_details_assoc[$week_number] = $o;
			$n++;
		}

    return $week_details_assoc;
}
