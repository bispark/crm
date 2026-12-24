<script>

          var $j = jQuery.noConflict();
          $j(document).ready(function() {

          $j('body').on('click','#jobs-complete-tab',function(event) {
            var update_url = BASE_URL+"admin/ajax_engineering/set_tab_selection/";

            $j("#dashboard_date_label").hide();
            $j("#dashboard_date_from").hide();

            $j("#filter_job_status").hide();
            $j("#filter_technician_id").hide();
              crm.util.ajax_exec('main',  update_url, {selected_job_type:'type_jobs_complete'},
                  function(message) {
                  }
              );
          });

          $j('body').on('click','#jobs-incomplete-tab',function(event) {
            $j("#dashboard_date_label").hide();
            $j("#dashboard_date_from").show();
            $j("#filter_job_status").show();
            $j("#filter_technician_id").show();
            var update_url = BASE_URL+"admin/ajax_engineering/set_tab_selection/";
              crm.util.ajax_exec('main',  update_url, {selected_job_type:'type_jobs_incomplete'},
                  function(message) {
                  }
              );
          });

          $j('body').on('click','#jobs-engineer-completed-tab',function(event) {
            $j("#dashboard_date_label").show();
            $j("#dashboard_date_from").show();
            $j("#filter_job_status").hide();
            $j("#filter_technician_id").hide();
            var update_url = BASE_URL+"admin/ajax_engineering/set_tab_selection/";
              crm.util.ajax_exec('main',  update_url, {selected_job_type:'type_jobs_engineer_completed'},
                  function(message) {
                  }
              );
          });

          ////////

          $j('.refresh-order').off('click');
          $j('body').on('click','.refresh-order',function(event) {
            var order_id = $j(this).data('order_id');



            var update_url = BASE_URL+"admin/ajax_setting/refresh_order/";
            crm.util.ajax_exec('main',  update_url, {order_id:order_id},
                function(message) {
                    window.location.href =CURRENT_URL;
                }
            );


          });



        });



</script>
