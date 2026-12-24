<?php
if (!defined('BASEPATH'))
	exit ('No direct script access allowed');
/*
 * Created on October 09, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */

function get_is_email_unsubscribed ($email) {
	$ci = & get_instance();
	$ci->load->model('unsubscriptions');
	//if email exists, it means the email is unsubscribed
	return $ci->unsubscriptions->get_is_email_exists($email);
}
function set_subscribed ($email) {
	$ci = & get_instance();
	$ci->load->model('unsubscriptions');

	$is_unsubscribed = get_is_email_unsubscribed($email);
	if($is_unsubscribed) {
			$ci->unsubscriptions->delete_by_email($email);
	}
}

function pause_unsubscribed ($email, $subscription_resume_date_ymd) {
	$ci = & get_instance();
	$ci->load->model('unsubscriptions');

	$unsubscription = $ci->unsubscriptions->get_by_email($email);

	$values = array();
	$values['email'] = $email;
	$values['subscription_resume_date'] = $subscription_resume_date_ymd;


	if(is_null($unsubscription)) {
		$ci->unsubscriptions->create($values);
	}
	else {
		$ci->unsubscriptions->update($unsubscription->id, $values);
	}
}

function set_unsubscribed ($email) {
	$ci = & get_instance();
	$ci->load->model('unsubscriptions');

	$is_unsubscribed = get_is_email_unsubscribed($email);
	if (!$is_unsubscribed ) {
		$ci->unsubscriptions->create(array('email'=>$email));
	}
}
function resume_subscriptions_paused_till_today() {
	$ci = & get_instance();
	$ci->load->model('unsubscriptions');

	$d_today = date('Y-m-d');
	$ci->unsubscriptions->delete_by_subscription_resume_date($d_today);
}

function set_contacts_for_unsubscribed($email, $other_name, $other_email) {
	$ci = & get_instance();
	$ci->load->model('unsubscriptions');

	$unsubscription = $ci->unsubscriptions->get_by_email($email);
	if(is_null($unsubscription)) {
		throw new Exception("not unsubscribed");
	}

	$values = array();
	$values['other_name'] = $other_name;
	$values['other_email'] = $other_email;

	$ci->unsubscriptions->update($unsubscription->id, $values);

}
