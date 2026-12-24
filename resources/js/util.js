var $j = jQuery.noConflict();

$j(document).ready(function(e) {
	crm.util.init();
});
var crm = crm || {};
crm.util=  {

	init: function () {
		this.show_flash_message();
		this.init_text_fields();

	},


	alert_error: function (message) {
		alert(message);

	},
	alert_info: function (message, cb, title) {
		if($j("#modal_alert_dlg").length == 0) {
			alert(message);
		}
		else {
			if(cb) {
				$j("#modal_alert_dlg_ok").off('click').on('click', function () {
					cb();
				});
			}

		 $j("#modal_alert_dlg_title").html(title ? title : "Information");
		 $j("#modal_alert_dlg_message").html(message);
		 $j("#modal_alert_dlg").modal("show");
		}
	},






	show_flash_message: function() {

		$j(".flash_message").show("normal",
		        function()
		        {
		            $j(".flash_message").fadeOut(10000,'linear');
		        }
		);
		 $j("#flash_message").show("normal",
			        function()
			        {
			            $j("#flash_message").fadeOut(10000,'linear');
			        }
		);

	},




	init_text_fields: function() {
		$j("body").on('focusin','.text_field', function(event){
			$j(this).addClass("text_selected");

		});
		$j("body").on('focusout','.text_field',function(event){

			$j(this).removeClass("text_selected");
		});
	},

	close_all_dlgs: function() {

		$j(".closeable_dlg").each(function(){
			$j(this).html('');
		});
	},



	ajax_update: function(dlg, dlg_form, update_url, ok_fptr, is_get) {
		//var arg =  dlg_form ? new FormData(document.getElementById("dlg_form")) : {};

		var arg = this.get_form_data(dlg_form);
		var block_region = "main";
		//this.block_div(block_region);

		var me = this;
		//this.show_progress();

		var params =  {	url: update_url,
				type: is_get ? "GET" : "POST",
				data: arg,
				processData: false,
				contentType: false  ,

			};
		if  (this.detect_IE()) {
			params.headers =   {
			    'Content-Type': 'application/x-www-form-urlencoded' // Note the appropriate header
			  };
		}

		$j.ajax(params)
				.done(
				   function(data) {
					if ( data==='') {
							me.alert_error('There was an error ');
					}

					var xml = $j( data );
					var status = xml.find( "status" ).text();
					var message = xml.find( "message" ).text();
					if ( status==='ok') {
						if( message == '') {

							if(ok_fptr) {
								ok_fptr();

							}
						}
						else {
							 $j("#"+dlg).html(message);
							// me.hide_progress();

							$j('body').removeClass('modal-open');
							$j('.modal-backdrop').remove();

							 $j("#crm_dlg").modal("show");

						}
					 }
					else if ( status==='authenticate') {
						 window.location.href =CURRENT_URL;
					 }
					else if ( status==='redirect') {
						//message is URL here
						 window.location.href =message;
					 }
					 else if ( status==='export_and_reload') {
 						//message is URL here
 						 window.location.href =message;

						 setTimeout(function () {
							 window.location.reload();
						 }, 3000)
 					 }
					else if ( status==='refresh') {
						 window.location.href =CURRENT_URL;
					 }
					else  {
						if(message != '') {

							me.close_all_dlgs();

							if(dlg_form) {
								//$j("#"+dlg_form).dialog("close");
								 $j("#crm_modal").modal("hide");
							}
							//end change
							me.alert_error(message);

						}

					}

				//	me.unblock_div(block_region);
					//me.hide_progress();
				}

			);
	},


	ajax_exec: function(block_region,  call_url, arg, ok_fptr, error_fptr) {
		arg = arg || {};
		block_region = block_region || 'main';

		this.block_div(block_region);
		var me = this;

		$j.post(call_url, arg,
				   function(data) {

					if ( data==='') {
						if (error_fptr) {
							error_fptr();
						}
						else {
							me.alert_error('There was an error ');
						}

					}
					else {
						var xml = $j( data );
						var status = xml.find( "status" ).text();
						var message = xml.find( "message" ).text();

						if ( status==='ok') {
							//do nothing
							if(ok_fptr) {

								ok_fptr(message);
							}

						 }
						else if ( status==='authenticate') {
							 window.location.href =CURRENT_URL;
						 }
						else if ( status==='redirect') {
							//message is URL here
							 window.location.href =message;
						 }
						else if ( status==='refresh') {
							 window.location.href =CURRENT_URL;
						 }
						else  { //error
							if(message != '') {
								if (error_fptr) {
									error_fptr(message);
								}
								else {
									me.alert_error(message);
								}

							}
						}
					}
					me.unblock_div(block_region);

				}
			);
	},
	validate_input: function(element, label, rule, options_arg, cb_success, cb_error) {
		var me = this;
		var jsonOptions= options_arg ? options_arg : {};
		jsonOptions[element.name] =  element.value;
		jsonOptions["control_label"] =  label;
		jsonOptions["control_name"] =  element.name;

		//selectbox element name having square bracket[] - issue fix - 01.12.2025
		var element_name = element.name.replaceAll("[]","");
		jsonOptions["control_rule"] =  rule ? rule : eval(element_name+"_rules");

		var validation_span_id = "validation_"+element_name;
		$j("#"+validation_span_id).remove();

		/*$j("#check_"+element.name).html(this.get_small_loader_icon());*/
		//console.log ("++++ " + JSON.stringify(jsonOptions));
		$j.post(BASE_URL+"ajax_validation/validate_input", jsonOptions,
		function(txt){
			if(txt === 'ok') {
			//$j("#info_"+element.name).before('<span id="'+validation_span_id+'"><img src="' + IMAGE_URL + 'accept.png" alt="accept" /></span>');
				$j("#info_"+element_name).before('<span id="'+validation_span_id+'">');
				$j("#check_"+element_name).html('');
				if(cb_success) {
					cb_success(element);
				}
			}
			else{
			//$j("#info_"+element.name).before('<span id="'+validation_span_id+'"><img src="' + IMAGE_URL + 'reject.png" alt="reject" /></span>');
				$j("#info_"+element_name).before('<span id="'+validation_span_id+'"></span>');
				$j("#check_"+element_name).html(txt);
				if(cb_error) {
					cb_error();
				}

			}


			});

	},




	get_loader_icon_regular: function() {
		return '<div align="center"><img src="'+IMAGE_URL+'ajax_loader_regular.gif" class="icon" /></div>';
	},
	get_small_loader_icon: function() {
		return '<div align="left"><img src="'+IMAGE_URL+'ajax_loader_small.gif" class="icon" /></div>';
	},

	block_div: function(id) {
		/*if($j("#" + id).length > 0) {
			$j("#"+id).block({ message: '<h1><img src="'+IMAGE_URL+'ajax_loader_small.gif" class="icon" /> Just a moment...</h1>' });

		}*/
		/*21.04.2019*/
		if(id == 'none') {
			return;
		}
		//var img_url =IMAGE_URL+'loader-icon.gif';


		if($j(".loading-overlay").length == 0) {
				var loaderElem= [
					'<div class="spinner-border loading-overlay"  style="position: absolute; top:50%; left:50%; display:block; z-index:10000" role="status">',
							'<span class="sr-only"></span>',
					'</div>',

				].join('');
				$j("#" + id).prepend(loaderElem);
		}

		 $j('.loading-overlay').show();
	},
	unblock_div: function(id) {
		/*if($j("#" + id).length > 0) {
			$j("#"+id).unblock();
		}*/
		/*21.04.2019*/
		if(id == 'none') {
			return;
		}
		 $j('.loading-overlay').hide();
	},
	isNumber: function (n) {
		  return !isNaN(parseFloat(n)) && isFinite(n);
	},
	log: function (txt, arg) {
		var console = console ? console : null; //ie 6 issue
		if(window.console) {
			arg ? window.console.log (txt, arg) :window.console.log(txt) ;
		}
		else if(console) {
			arg ? console.log (txt, arg) : console.log(txt) ;
		}

	},

	is_valid_whole_number: function (n) {
		return isNaN(n) || n < 0 ||  (n % 1 != 0) ? false : true;
	},
	parse_int: function (str) {
		var value = parseInt(str);
		return isNaN(value) ? 0 : value;
	},
	get_date_from_ymd: function (date_dmy) {
		var dmy_arr = date_dmy.split('/');

		if(dmy_arr.length ==  3) {
			return new Date(dmy_arr[2], dmy_arr[1]-1, dmy_arr[0], 0, 0, 0, 0);
		}
		return null;

	},
	get_form_data: function( dlg_form ) {
		var arg = {};
		if (this.detect_IE()) {

				arg = dlg_form ? ($j("#"+dlg_form).serialize()) : "";

		}
		else {
			//21/04/2019 changed from 'dlg_form' to  dlg_form
			  arg =  dlg_form ? new FormData(document.getElementById(dlg_form)) : {};
		}

		return arg;
	},
	 detect_IE: function() {
		var ua = window.navigator.userAgent;
	   var msie = ua.indexOf('MSIE ');
	  if (msie > 0) {
	    // IE 10 or older => return version number
	    return parseInt(ua.substring(msie + 5, ua.indexOf('.', msie)), 10);
	  }

	  var trident = ua.indexOf('Trident/');
	  if (trident > 0) {
	    // IE 11 => return version number
	    var rv = ua.indexOf('rv:');
	    return parseInt(ua.substring(rv + 3, ua.indexOf('.', rv)), 10);
	  }

	  var edge = ua.indexOf('Edge/');
	  if (edge > 0) {
	    // Edge (IE 12+) => return version number
	    return parseInt(ua.substring(edge + 5, ua.indexOf('.', edge)), 10);
	  }

	  // other browser
	  return false;
	},

	 get_tag_value: function (xmlDoc, tag_name) {
	  var tag_value = "";
	  var tag_node = xmlDoc.getElementsByTagName(tag_name);

	  if(tag_node && tag_node.length > 0) {
	    tag_value = tag_node[0].childNodes[0].nodeValue;
	  }

	  return tag_value;
	}


}
