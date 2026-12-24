<?php
/*
 * Created on July 30, 2025
 *
 * www.bispark.com
 *
 */
/*
object(stdClass)#59 (1) {
  ["Items"]=>
  array(18) {
    [0]=>
    object(stdClass)#41 (5) {
      ["Id"]=>
      string(20) "GB|RM|A|55951405|ENG"
      ["Type"]=>
      string(7) "Address"
      ["Text"]=>
      string(23) "Bio 8 Ltd McGregors Way"
      ["Highlight"]=>
      string(0) ""
      ["Description"]=>
      string(20) "Chesterfield S40 2WB"
    }
    [1]=>
    object(stdClass)#42 (5) {
      ["Id"]=>
      string(20) "GB|RM|A|51005356|ENG"
      ["Type"]=>
      string(7) "Address"
      ["Text"]=>
      string(41) "Greenbrook Auto Motions Ltd McGregors Way"
      ["Highlight"]=>
      string(0) ""
      ["Description"]=>
      string(20) "Chesterfield S40 2WB"
    }
    [2]=>
    object(stdClass)#43 (5) {
      ["Id"]=>
      string(20) "GB|RM|A|20804641|ENG"
      ["Type"]=>
      string(7) "Address"
      ["Text"]=>
      string(40) "Greenbrook Automations Ltd McGregors Way"
      ["Highlight"]=>
      string(0) ""
      ["Description"]=>
      string(20) "Chesterfield S40 2WB"
    }
/////////////
    object(stdClass)#59 (57) {
      ["Id"]=>
      string(20) "GB|RM|A|55951405|ENG"
      ["DomesticId"]=>
      string(8) "55951405"
      ["Language"]=>
      string(3) "ENG"
      ["LanguageAlternatives"]=>
      string(3) "ENG"
      ["Department"]=>
      string(0) ""
      ["Company"]=>
      string(9) "Bio 8 Ltd"
      ["SubBuilding"]=>
      string(0) ""
      ["BuildingNumber"]=>
      string(0) ""
      ["BuildingName"]=>
      string(0) ""
      ["SecondaryStreet"]=>
      string(0) ""
      ["Street"]=>
      string(13) "McGregors Way"
      ["Block"]=>
      string(0) ""
      ["Neighbourhood"]=>
      string(0) ""
      ["District"]=>
      string(0) ""
      ["City"]=>
      string(12) "Chesterfield"
      ["Line1"]=>
      string(13) "McGregors Way"
      ["Line2"]=>
      string(0) ""
      ["Line3"]=>
      string(0) ""
      ["Line4"]=>
      string(0) ""
      ["Line5"]=>
      string(0) ""
      ["AdminAreaName"]=>
      string(10) "Derbyshire"
      ["AdminAreaCode"]=>
      string(0) ""
      ["Province"]=>
      string(10) "Derbyshire"
      ["ProvinceName"]=>
      string(10) "Derbyshire"
      ["ProvinceCode"]=>
      string(0) ""
      ["PostalCode"]=>
      string(7) "S40 2WB"
      ["CountryName"]=>
      string(14) "United Kingdom"
      ["CountryIso2"]=>
      string(2) "GB"
      ["CountryIso3"]=>
      string(3) "GBR"
      ["CountryIsoNumber"]=>
      string(3) "826"
      ["SortingNumber1"]=>
      string(5) "40162"
      ["SortingNumber2"]=>
      string(0) ""
      ["Barcode"]=>
      string(11) "(S402WB2EA)"
      ["POBoxNumber"]=>
      string(0) ""
      ["Label"]=>
      string(59) "Bio 8 Ltd
McGregors Way
CHESTERFIELD
S40 2WB
UNITED KINGDOM"
      ["Type"]=>
      string(10) "Commercial"
      ["DataLevel"]=>
      string(7) "Premise"
      ["Field1"]=>
      string(0) ""
      ["Field2"]=>
      string(0) ""
      ["Field3"]=>
      string(0) ""
      ["Field4"]=>
      string(0) ""
      ["Field5"]=>
      string(0) ""
      ["Field6"]=>
      string(0) ""
      ["Field7"]=>
      string(0) ""
      ["Field8"]=>
      string(0) ""
      ["Field9"]=>
      string(0) ""
      ["Field10"]=>
      string(0) ""
      ["Field11"]=>
      string(0) ""
      ["Field12"]=>
      string(0) ""
      ["Field13"]=>
      string(0) ""
      ["Field14"]=>
      string(0) ""
      ["Field15"]=>
      string(0) ""
      ["Field16"]=>
      string(0) ""
      ["Field17"]=>
      string(0) ""
      ["Field18"]=>
      string(0) ""
      ["Field19"]=>
      string(0) ""
      ["Field20"]=>
      string(0) ""
    }
  }
}


*/

function loqate_find_addresses ($text) {
  $ci = & get_instance();

  $text = urlencode($text);
  $countries = "GB";
  $ws_url = $ci->config->item('loqate_api_url')."Find/v1.20/json6.ws?Key=".$ci->config->item('loqate_api_key')."&Text=$text&Countries=$countries";

  $resp = json_decode( curl($ws_url));

  if(!$resp || !isset($resp->Items)) {
    throw new Exception ("loqate_find_addresses: Something failed, no results returned.");
  }

  return $resp->Items;
}

function loqate_retrieve_address ($id) {
  $ci = & get_instance();


  $ws_url = $ci->config->item('loqate_api_url')."Retrieve/v1.20/json6.ws?Key=".$ci->config->item('loqate_api_key')."&Id=$id";

  $resp = json_decode( curl($ws_url));


  if(!$resp || !isset($resp->Items) || count($resp->Items) <= 0) {
    throw new Exception ("loqate_retrieve_address: Something failed, no results returned.");
  }

  return $resp->Items[0];
}
