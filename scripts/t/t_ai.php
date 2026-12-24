
<?php

//var_dump(json_encode(array()));
//var_dump(json_decode("[]"));
//exit();

ai();

function ai() {
		$url = "https://api.openai.com/v1/chat/completions";
/*$content = "For Nick Sampson MES Ltd, EX31 1JY
Please answer the following questions by referring to companies house data, by responding to the questions and keep the answers short. Please state the questions and then the answers. If you cannot find the information please return N/A
· What is their full trading name and address?
· How long have they been trading? Just return only how many years value
· What is their last reported turnover? Please only return £ amount
· What general contact details are available for the company?
· Is it a haulage company, vehicle lease company, vehicle repair company, etc? Return a very short re-
sponse
· What make of vehicle do they have in there fleet? Please return a short response i.e Mercedes, Scania,
Volvo etc
· How many vehicle licenses in total off https://www.vehicle-operator-licensing.service.gov.uk/search/
find-lorry-bus-operators do they have? Please only return total vehicle amount i.e 85 vehicles.
· If they are a main agent what brand of commercial vehicles do they repair or sell?
";*/

//$content = "What is the full trading name of Nick Sampson MES Ltd?";
//$content = "How long Nick Sampson MES Ltd have been trading based on the information held at companies house? Just return only how many years value.";
//$content = "What make of vehicle do Nick Sampson MES Ltd have in their fleet ?";

//$content = " If Nick Sampson MES Ltd are a main agent what brand of commercial vehicles do they repair or sell ?";

//$content ="How many vehicle licenses in total  do Nick Sampson MES Ltd have?";

//$content ="Is Nick Sampson MES Ltd a haulage company, vehicle lease company, vehicle repair company, etc? Return a very short response.

//$content = "What is the official website of CV Electronics?";
 //$content = "Please respond the following. What is an opinion poll?";
 $content= _get_part_analysis_query();

//$openai_api_key = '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';

$openai_api_key = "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";
$cont = array( 'model' => "gpt-5.5", "temperature" => 1.0);
$q = array('role' => 'developer', 'content' => $content, );
$cont['messages'] = array(  $q);

//gpt-5.3-codex

//$cont = array( 'model' => "gpt-5.3-codex", "parameters" => array('reasoning_effort' => 'high'));
// Options: low, medium, high, xhigh

//$cont['input'] = $content;

	  /*$jsonobj = '{
        "model": "gpt-4o",
        "messages": [

            {
                "role": "user",
                "content": $cont

            }
        ]
    }';*/



    $headers  = array(
              'Content-Type: application/json',
              "Authorization: Bearer $openai_api_key"
          );


	$options = array (
		CURLOPT_COOKIESESSION => false,
		CURLOPT_RETURNTRANSFER => true, // return web page
		CURLOPT_FOLLOWLOCATION => true, // follow redirects
		CURLOPT_ENCODING => true, // handle all encodings
		CURLOPT_AUTOREFERER => true, // set referer on redirect
		CURLOPT_CONNECTTIMEOUT => 120, // timeout on connect
		CURLOPT_TIMEOUT => 120, // timeout on response
    CURLOPT_HTTPHEADER => $headers,
    CURLOPT_SSL_VERIFYPEER => false
	);



  $options[CURLOPT_POST] = 1; // its a post request
  $options[CURLOPT_POSTFIELDS] = json_encode($cont); // data for post request





	$ch = curl_init($url);
	curl_setopt_array($ch, $options);

	$response = curl_exec($ch);
  /*if($response === false) {

    echo 'Curl error: ' . curl_error($ch);
  }
	else {
		$o = json_decode($response);
		var_dump($o->candidates[0]->content->parts[0]->text);
	}*/
  var_dump(	$response);
	curl_close($ch);

}

function _get_part_analysis_query() {
	$text =<<<txt

Below is a CSV content.
W1, W2, W3 and W4 are weeks in Septemebr. W4 was having 3 working days, W1, W2, W3 each having 5 working days.
Numbers in rows represent orders completed.


"Primary Group","Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct- MTD","W1","W2","W3","W4","YTD"
"primary_1","0","0","0","0","0","0","0","0","0","67","23","21","17","6","67"
"primary_2","0","0","0","0","0","0","0","0","0","97","28","22","28","19","97"


Please produce an analysis for the  week W4. Advise on the main positive and negative aspects for the week in bullet points.
Please bring into the equation how many working days in each Week i.e W1, W2 etc and in each month when analyzing.
txt;
return $text;
}
