
<script>

var $j = jQuery.noConflict();
$j(document).ready(function() {

  $j('#refresh_order_uploads').off('click');
  $j('body').on('click','#refresh_order_uploads',function(event) {



    var update_url = BASE_URL+"admin/ajax_order_file/refresh_order_uploads/";
    crm.util.ajax_exec('main',  update_url, {},
        function(message) {
          if(message) {
            crm.util.alert_error (message);
          }
          else {
            window.location.href =CURRENT_URL;
          }

        }
      );
  });


});


var drop_zone = document.getElementById('drop_zone');
var file_input = document.getElementById('file_input');
var upload_form = document.getElementById('upload_form');

// 1. Prevent default browser behavior for all drag events
// (Prevents the browser from opening the file automatically)
['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
  drop_zone.addEventListener(eventName, (e) => e.preventDefault(), false);
});

// 2. Toggle visual feedback when dragging over the zone
['dragenter', 'dragover'].forEach(eventName => {
  drop_zone.addEventListener(eventName, () => drop_zone.classList.add('active'), false);
});

['dragleave', 'drop'].forEach(eventName => {
  drop_zone.addEventListener(eventName, () => drop_zone.classList.remove('active'), false);
});

// 3. Handle dropped files
drop_zone.addEventListener('drop', (e) => {
  var files = e.dataTransfer.files; // Get the list of dropped files
  if (files.length > 0) {
    file_input.files = files;
    upload_form.requestSubmit();
  }

});
file_input.addEventListener('change', () => {
    // Only submit if a file was actually selected
    if (file_input.files.length > 0) {
      upload_form.requestSubmit();
    }
  });

</script>
