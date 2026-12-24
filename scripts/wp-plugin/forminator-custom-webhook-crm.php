<?php
/**
 * @package forminator_custom_webhook
 * @version 1.0.0
 */
/*
Plugin Name: forminator custom webhook (Production)
Plugin URI: https://gist.github.com/adczk/a314ad50036ffd449147d28f2e876e2b#file-forminator-send-to-external-url-like-html-form-php
Description:
Author: adamcz/WPMU DEV
Version: 1.0.0
Author URI:
*/


add_filter( 'forminator_custom_form_submit_field_data', 'forminator_external_url_post', 10, 2);
function forminator_external_url_post( $field_data, $id ) {

	### config below ###
  $form_ids = array( 27698, 27662 ); // ID of form(s) to push to external source; one or more, comma separated
  $target_url = 'https://crm.cvelectronics.co.uk/refresh/forminator'; // URL to post data to


	$do_json = true; // if to JSON encode data or not

	// Map form fields to target fields;
	// array element key is local form field ID
	// array element value is remote field



	$field_mapping = array(
		'name-1' => 'contact_name',
		'text-1' => 'company',
		'text-2' => 'job_title',
    'text-3' => 'vrm',
    "address-1" => 'country',
    'checkbox-1' => 'interest',
    'email-1' => 'email',
    'phone-1' => 'phone',
    'checkbox-2' => 'industry',
    'textarea-1' => 'message'
	);



	$fields_extra = array(
    'api_key' =>'612f222a-698b-4fee-81ce-f74153c67735',
    'api_ts' => time(),
    'form_id' => $id
	);

	#### END OF CONFIG; DON"T EDIT BELOW ###
	$request_args = array(
		'method' => 'POST',
		'timeout' => 30,
	);
	$request_body = array();


	if ( in_array( $id, $form_ids ) ) {


		// loop through all submitted fields
		foreach ( $field_data as $single_field) {

			// loop through fields mapping
			foreach ( $field_mapping as $field_local => $field_remote ) {

				if ( $single_field['name'] == $field_local ) {
					$request_body[$field_remote] = $single_field['value'];
				}


			}

		}

		// combine request settings, extra and body to single arg array
		$request_args['body'] = array_merge( $fields_extra, $request_body );

		// jsone encode if enabled
		if ( $do_json ) {

			$request_args['body'] = json_encode( $request_args['body'] );
			$request_args['headers'] = array(
				'Content-Type' => 'application/json',
				'Content-Lenght' => strlen( $request_args['body'] )
				);

		}

		// and POST data to remote service
		$response = wp_remote_post( $target_url, $request_args );
    //wp_die("++++");

		// log response if debugging enabled
		if ( defined( 'WP_DEBUG' ) && true === WP_DEBUG ) {
			error_log( print_r( $response, true ) );
		}


	}

	// return unchanged field data
	return $field_data;

}
