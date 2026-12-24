<?php
/*
* Created on March 19, 2025
*
* www.bispark.com
*
*/
/*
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
)

*/
function _create_unique_leadinfo_page_view_by_visits($leadinfo_details_id,$page, $visit_ts) {
	$ci = & get_instance();
	$ci->load->model('leadinfo_page_views');

	$values = array();
	$values['leadinfo_details_id'] = $leadinfo_details_id;

	$values['url'] =$page['url'];
	$values['page_title'] = $page['title'];
	$values['referrer'] = $page['referrer'];
	$values['visit_ts'] = $visit_ts;

	$values['duration'] =$page['duration'];

	$leadinfo_page_view = $ci->leadinfo_page_views->get_by_leadinfo_details_id_url($leadinfo_details_id,$page['url']);
	$id = null;
	if(!$leadinfo_page_view) {
		$id = $ci->leadinfo_page_views->create($values);
		logi("_create_unique_leadinfo_page_view_by_visits - CREATED page visit  ID:".$id . " URL: ".$values['url']);
	}
	else {
		$id = $leadinfo_page_view->id;
		$ci->leadinfo_page_views->update($id, $values);
		logi("_create_unique_leadinfo_page_view_by_visits - UPDATED page visit  ID:".$id . " URL: ".$values['url']);
	}



	return $id;

}

function _create_unique_leadinfo_page_view_by_tags($leadinfo_details_id, $page_url, $visit_ts) {
	$ci = & get_instance();
	$ci->load->model('leadinfo_page_views');

	$leadinfo_page_view = $ci->leadinfo_page_views->get_by_leadinfo_details_id_url($leadinfo_details_id, $page_url);
	if($leadinfo_page_view) {
		logi("_create_unique_leadinfo_page_view_by_tags: page view for $page_url already exists");
		return;
	}
	$values = array();
	$values['leadinfo_details_id'] = $leadinfo_details_id;

	$values['url'] =$page_url;
	$values['visit_ts'] = $visit_ts;

	$values['duration'] = 15;
	$id = $ci->leadinfo_page_views->create($values);
	logi("_create_unique_leadinfo_page_view_by_tags: ID:".$id . " URL: ".$values['url']);
	return $id;
}
function get_leadinfo_page_urls ($tags_str) {
	$ci = & get_instance();
	$ci->load->model('leadinfo_tag_urls');

	$urls_arr = array();
	if($tags_str) {
		$tag_urls = $ci->leadinfo_tag_urls->list_records();
		foreach ($tag_urls as $o)  {
			if (str_contains($tags_str, $o->tag)) {
				$urls_arr[] =  $o->url;
			}
		}
	}
	return $urls_arr;


}
function update_leadinfo_details ($arr) {
	$ci = & get_instance();
	$ci->load->model('leadinfo_details');

	$values = array();
	if(isset($arr['domain'])) {
		$values['domain'] = $arr['domain'];
	}
	if(isset($arr['company_name'])) {
		$values['company'] = $arr['company_name'];
	}
	if(isset($arr['purpose'])) {
		$values['description'] = $arr['purpose'];
	}


	if(isset($arr['address'])) {
		if(isset($arr['address']['address_line'])) {
			$values['address1'] = $arr['address']['address_line'];
		}

		if(isset($arr['address']['city'])) {
			$values['city'] = $arr['address']['city'];
		}
		if(isset($arr['address']['postal_code'])) {
			$values['postcode'] = $arr['address']['postal_code'];
		}
		if(isset($arr['address']['country'])) {
			$values['country'] = $arr['address']['country'];
		}
		if(isset($arr['address']['province'])) {
			$values['state'] = $arr['address']['province'];
		}
	}


	if(isset($arr['email_address'])) {
		$values['email'] = $arr['email_address'];
	}
	if(isset($arr['phone_number'])) {
		$values['phone'] = $arr['phone_number'];
	}

	if(isset($arr['tags'])) {
		//$tags_json = str_replace("'", '"', $arr['tags']);
		//$arr['tags'] = json_decode($tags_json);

		$tags = array();
		foreach ($arr['tags'] as $o) {
			$tags[] = $o['name'];
		}
		$values['tags'] = @implode(",", $tags);
	}
	if(isset($arr['pages'])) {

	//	$pages_json = str_replace("'", '"', $pages_json);

		//$arr['pages'] = json_decode($pages_json);
		$values['page_count'] = count($arr['pages']);
	}

	if(isset($arr['webhook_dispatch_timestamp'])) {
		$values['api_ts'] = strtotime($arr['webhook_dispatch_timestamp']);
	}
	if(isset($arr['founding_date'])) {
		$values['founding_year'] = date('Y', strtotime($arr['founding_date']));
	}
	if(isset($arr['company_codes'])) {
		if(isset($arr['company_codes']['vat_number'])) {
			$values['vat_number'] = $arr['company_codes']['vat_number'];
		}

	}

	if(isset($arr['comment'])) {
		$values['comments'] = $arr['comment'];
	}




	//[first_event_at] => 2026-01-01T09:00:00+00:00
	//[last_event_at] => 2026-01-10T09:58:00+00:00
	
	if(isset($arr['visit'])) {
		if(isset($arr['visit']['last_event_at'])) {
			$values['last_visit_ts'] = strtotime($arr['visit']['last_event_at']);
		}
		if(isset($arr['visit']['duration_raw'])) {
			$values['duration'] = $arr['visit']['duration_raw'];
		}


	}

	if(isset($arr['socials'])) {
		if(isset($arr['socials']['linkedin'])) {
			$values['linkedin'] = $arr['socials']['linkedin'];
			if($values['linkedin']) {
				$values['has_linkedin_profile'] = VALUE_YES;
			}
		}

		if(isset($arr['socials']['facebook'])) {
			$values['facebook'] = $arr['socials']['facebook'];
		}
		if(isset($arr['socials']['instagram'])) {
			$values['instagram'] = $arr['socials']['instagram'];
		}
		if(isset($arr['socials']['twitter'])) {
			$values['twitter'] = $arr['socials']['twitter'];
		}
	}



		if(isset($arr['size'])) {
			if(isset($arr['size']['employees_total'])) {
				$values['employee_total'] = $arr['size']['employees_total'];
				$values['employee_count'] = 	$values['employee_total'];
			}
			if(isset($arr['size']['sales_volume'])) {
				$values['sales_volume'] = $arr['size']['sales_volume'];
			}
		}

		if(empty($values)) {
			throw new Exception ("update_leadinfo_details:  empty values ".print_r($arr, true));
		}

		$leadinfo = null;
		if(isset($arr['id']) && $arr['id']) {
			$values['api_id'] = $arr['id'];
			$leadinfo =   $ci->leadinfo_details->get_by_api_id($values['api_id']);
		}

		$id = null;
		if(is_null($leadinfo)) {
			$id = $ci->leadinfo_details->create($values);
			if(is_null($id)) {
				throw new Exception ("update_leadinfo_details: Error ".print_r($values, true));
			}

		}
		else {
			$id = $leadinfo->id;
			$ci->leadinfo_details->update($leadinfo->id, $values);
		}
		if($id) {
			$api_ts = 0;
			if(isset($values['api_ts'])) {
				$api_ts = $values['api_ts'];
			}
			if(isset($values['tags']) && $values['tags']) {
				$page_urls = get_leadinfo_page_urls($values['tags']);
				if(!empty($page_urls)) {

					foreach ($page_urls as $page_url) {
						_create_unique_leadinfo_page_view_by_tags($id, $page_url,$api_ts);
					}
				}
			}
			//[pages] => [{'url': 'https: //www.leadinfo.com/','title': 'Leadinfo — Turn anonymous visitors into leads','duration': 45,'referrer': 'https: //www.google.com/'}, {'url': 'https: //www.leadinfo.com/features','title': 'Features','duration': 90,'referrer': 'https: //www.leadinfo.com/'}, {'url': 'https: //www.leadinfo.com/pricing','title': 'Pricing','duration': 75,'referrer': 'https: //www.leadinfo.com/features'}]

			if(isset($arr['pages'])) {
				foreach ($arr['pages'] as $page) {
					_create_unique_leadinfo_page_view_by_visits($id, $page, $api_ts);

				}
			}

		}

		logi("update_leadinfo_details: updated leadinfo details - ".$id);

	}

	/*
	function update_leadinfo_details_old($arr) {
	$ci = & get_instance();
	$ci->load->model('leadinfo_details');
	$values = array();
	if(isset($arr['domain'])) {
	$values['domain'] = $arr['domain'];
}
if(isset($arr['company'])) {
$values['company'] = $arr['company'];
}
if(isset($arr['city'])) {
$values['city'] = $arr['city'];
}
if(isset($arr['email'])) {
$values['email'] = $arr['email'];
}
if(isset($arr['phone'])) {
$values['phone'] = $arr['phone'];
}
if(isset($arr['country'])) {
$values['country'] = $arr['country'];
}
if(isset($arr['address1'])) {
$values['address1'] = $arr['address1'];
}
if(isset($arr['zip'])) {
$values['postcode'] = $arr['zip'];
}
if(isset($arr['tags'])) {
$values['tags'] = $arr['tags'];
}

if(isset($arr['pages'])) {
$values['page_count'] = $arr['pages'];
}
if(isset($arr['timestamp'])) {
$values['api_ts'] = strtotime($arr['timestamp']);
}
if(isset($arr['last visit'])) {
$values['last_visit_ts'] = strtotime($arr['last visit']);
}
else {
loge("last_visit_ts missing");
//$values['last_visit_ts'] = time();
}



if(isset($arr['linkedin'])) {
$values['linkedin'] = $arr['linkedin'];
if($arr['linkedin']) {
$values['has_linkedin_profile'] = VALUE_YES;
}
}

if(isset($arr['description'])) {
$values['description'] = $arr['description'];
}
if(isset($arr['province'])) {
$values['state'] = $arr['province'];
}
if(isset($arr['employees total'])) {
$values['employee_total'] = $arr['employees total'];
}
if(isset($arr['founding date'])) {
$values['founding_year'] = date('Y', strtotime($arr['founding date']));
}
if(isset($arr['sales volume'])) {
$values['sales_volume'] = $arr['sales volume'];
}
if(isset($arr['vat number'])) {
$values['vat_number'] = $arr['vat number'];
}
if(isset($arr['facebook'])) {
$values['facebook'] = $arr['facebook'];
}
if(isset($arr['instagram'])) {
$values['instagram'] = $arr['instagram'];
}
if(isset($arr['twitter'])) {
$values['twitter'] = $arr['twitter'];
}
if(isset($arr['duration'])) {
$values['duration'] = $arr['duration'];
}
if(isset($arr['link'])) {
$values['leadinfo_link'] = $arr['link'];
}
if(isset($arr['employee count'])) {
$values['employee_count'] = $arr['employee count'];
}

if(isset($arr['comments'])) {
$values['comments'] = $arr['comments'];
}



if(empty($values)) {
throw new Exception ("update_leadinfo_details:  empty values ".print_r($arr, true));
}

$leadinfo = null;
if(isset($arr['id']) && $arr['id']) {
$values['api_id'] = $arr['id'];
$leadinfo =   $ci->leadinfo_details->get_by_api_id($values['api_id']);
}

$id = null;
if(is_null($leadinfo)) {
$id = $ci->leadinfo_details->create($values);
if(is_null($id)) {
throw new Exception ("update_leadinfo_details: Error ".print_r($values, true));
}

}
else {
$id = $leadinfo->id;
$ci->leadinfo_details->update($leadinfo->id, $values);
}

if($id && isset($values['tags']) && $values['tags']) {
$page_urls = get_leadinfo_page_urls($values['tags']);
if(!empty($page_urls)) {
$api_ts = 0;
if(isset($values['api_ts'])) {
$api_ts = $values['api_ts'];
}
foreach ($page_urls as $page_url) {
_create_unique_leadinfo_page_view_by_tags($id, $page_url,$api_ts);
}
}
}


logi("update_leadinfo_details: updated leadinfo details - ".$id);


}*/
