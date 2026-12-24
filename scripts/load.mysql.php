<?php

/*
 * Created on May 15, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */

if (isset ($_SERVER['REMOTE_ADDR'])) {
	die('Command Line Only!');
}


define('BASEPATH', '');
require_once(dirname(dirname(__FILE__)) . DIRECTORY_SEPARATOR . 'env.php');
require_once (dirname(__FILE__) . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR  . 'application' . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'database.php');


$con = mysqli_connect($db['default']['hostname'], $db['default']['username'], $db['default']['password']);

mysqli_query($con, "SET CHARACTER SET 'utf8';");
mysqli_query($con, "SET COLLATION_CONNECTION = 'utf8_unicode_ci';");

try {
$db_name = $db['default']['database'];
$db = mysqli_select_db($con, $db_name);

//verify database


if (!has_db($con, $db_name)) {
	throw new Exception("Error, could not install the schema\nPlease create a database by name   $db_name  before executing this script\n");
}
//verify whether database is empty


if (!is_empty($con, $db_name)) {
	throw new Exception("Error, could not install the schema\nThe database $db_name should be blank to have this schema installed!\n");
}



	$schema_sql = file_get_contents(dirname(__FILE__) . '/schema.mysql.sql');
	// use the connection directly to load sql in batches


	$user_data_sql = file_get_contents(dirname(__FILE__) . '/user_data.mysql.sql');






	//mysqli_multi_query seems to have issue on linux+mysql5*,
	$st1 = my_schema_query($con, $schema_sql. "\t".$user_data_sql);


	if ($st1 ) {
		echo 'Database schema installed successfully' . PHP_EOL;
	} else {
		echo 'There was an error while executing database schema '.mysqli_error ($con) . PHP_EOL;
	}

} catch (Exception $e) {
	echo 'An error has occured:' . PHP_EOL;
	echo $e->getMessage() . PHP_EOL;
	return false;
}

function my_schema_query($con, $str) {
	$statements = explode(";", $str);
	foreach ($statements as $statement) {
		$statement = trim($statement);
		if ($statement) {
			if (!mysqli_query($con, $statement)) {
				die('There was an error while executing database schema ' . $statement);
			}
		}

	}
	return true;
}

function has_db($con, $db_name) {
	$statement = "SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = '$db_name'";
	$res = mysqli_query($con, $statement);
	if (!$res) {
		die('There was an error while querying the schema ');
	}

	return $res->num_rows > 0;

}

function is_empty($con, $db_name) {
	$statement = "SELECT COUNT(*) as n_tables FROM information_schema.tables WHERE table_schema = '$db_name'";

	$res = mysqli_query($con, $statement);
	if (!$res) {
		die('There was an error while querying the schema ');
	}
	$row = $res->fetch_object();
	return !$row ||  $row->n_tables <= 0;
}
