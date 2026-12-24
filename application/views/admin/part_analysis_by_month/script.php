<script>
var JS_YEAR = "<?=$js_year?>";
var JS_MONTH = "<?=$js_month?>";
var CURRENT_HOLIDAYS = [];
<?php foreach ($current_holidays as $date): ?>
  CURRENT_HOLIDAYS.push("<?=$date?>");
<?php endforeach; ?>
//console.log(CURRENT_HOLIDAYS);

var $j = jQuery.noConflict();
$j(document).ready(function() {

    init_datepicker();


    $j('body').on('click','#update_holidays_btn', function(event) {
      var year = $j(this).data('year');
      var month = $j(this).data('month');
      var dates = $j('#datepicker').multiDatesPicker('getDates');

      //console.log(dates);

      var update_url = BASE_URL+"ajax_util/add_holiday/";
      crm.util.ajax_exec('main',  update_url, {dates:dates, year: year, month: month},
          function(message) {
            CURRENT_HOLIDAYS = dates;


            $j('#calendar_modal').modal('hide');
          }
      );
    //did not work  $j('#datepicker').multiDatesPicker('resetDates', 'picked');

      event.preventDefault();
    });

    $j('body').on('click','.reset_holidays_btn', function(event) {

     $j('#datepicker').multiDatesPicker('resetDates', 'picked');
     $j('#datepicker').multiDatesPicker('addDates', CURRENT_HOLIDAYS);
      event.preventDefault();
    });



});

function init_datepicker() {
  //datepicker DOC =  https://api.jqueryui.com/datepicker/
  //https://www.jqueryscript.net/time-clock/multi-dates-picker.html
  var options = {};
  options.dateFormat = 'yy-mm-dd';
  options.addDisabledDates = [4, 11, 18, 25];
  if(CURRENT_HOLIDAYS.length > 0) {
    options.addDates = CURRENT_HOLIDAYS;
  }
  options.defaultDate = new Date(JS_YEAR, JS_MONTH, 1);
  options.beforeShowDay = function(date) {
          var day = date.getDay();
          // 0 = Sunday, 6 = Saturday
          if (day === 0 || day === 6) {
              return [true, "holiday"];
          }
          return [true, ""];
      };

  $j('#datepicker').multiDatesPicker(options);

}
</script>
