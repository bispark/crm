

<div class="card info-card revenue-card shadow">
            <div class="card-body">

              <div class=" d-flex justify-content-between  align-items-center">
                <h5 class="card-title text-nowrap" > <?php /*Jobs */ ?> </h5>


                <form   action="<?=site_url('admin/engineering/index')?>" class="d-flex align-items-center" novalidate method="post" accept-charset="utf-8">
                  <label  id="dashboard_date_label" style="float:left; display:<?=$selected_job_type == 'type_jobs_engineer_completed' ? 'block': 'none' ?>"  class="col-form-label me-5">Completion Date Range:</label>

                  <input type="date" style="display:<?=$selected_job_type == 'type_jobs_complete' ? 'none': 'block' ?>"  name="dashboard_date_from" id="dashboard_date_from" class="form-control me-3"  style="width:140px;" value="<?= $dashboard_date_from ? get_date_formatted_ymd($dashboard_date_from) : date('Y-m-d')?>" />

                  <input type="date" name="dashboard_date_to" id="dashboard_date_to" class="form-control "  style="width:140px;" value="<?= $dashboard_date_to ? get_date_formatted_ymd($dashboard_date_to) : date('Y-m-d')?>" />

                  <input type="hidden" name="form_name" value="dashboard_date_filter_form" />

              	</form>

                <form action="<?=site_url('admin/engineering/index')?>" class="d-flex align-items-center" novalidate method="post" accept-charset="utf-8">

                  <select  style="display:<?=$selected_job_type == 'type_jobs_incomplete' ? 'block': 'none' ?>" onchange = "this.form.submit();" name="filter_technician_id" id= "filter_technician_id"  class="form-select" aria-label="" >
                    <option  value="" <?=!$filter_technician_id? "selected" : ""?>>All Technicians</option>
                   <?php foreach ($technician_assoc as  $technician_id=>$technician_name): ?>
                     <option  value="<?=$technician_id?>" <?=$filter_technician_id == $technician_id ? "selected" : ""?>><?=$technician_name?> </option>
                   <?php endforeach; ?>
                  </select>

                  <input type="hidden" name="form_name" value="technician_filter_form" />
              	</form>

                <form action="<?=site_url('admin/engineering/index')?>" class="d-flex align-items-center" novalidate method="post" accept-charset="utf-8">

                  <select  style="display:<?=$selected_job_type == 'type_jobs_incomplete' ? 'block': 'none' ?>" onchange = "this.form.submit();" name="filter_job_status" id= "filter_job_status"  class="form-select" aria-label="" >
                    <option  value="" <?=!$filter_job_status? "selected" : ""?>>All Statuses</option>
                   <?php foreach ($status_names as $status): ?>
                     <option  value="<?=$status?>" <?=$filter_job_status == $status ? "selected" : ""?>><?=$status?> </option>
                   <?php endforeach; ?>
                  </select>

                  <input type="hidden" name="form_name" value="status_filter_form" />
              	</form>

                <?php if (get_is_admin()): ?>
                  <a  class="export-link"  href="<?=site_url("admin/engineering/export_jobs")?>" >Export</a>
                <?php endif; ?>
              </div>

              <!-- Bordered Tabs -->
              <ul class="nav nav-tabs nav-tabs-bordered" id="borderedTab" role="tablist">
                <li class="nav-item" role="presentation">
                  <button  class="nav-link  <?= $selected_job_type == 'type_jobs_complete' ? 'active' : ''?>"  id="jobs-complete-tab" data-bs-toggle="tab" data-bs-target="#bordered-jobs-complete" type="button" role="tab" aria-controls="jobs-complete" aria-selected="true">Completed</button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link <?= $selected_job_type == 'type_jobs_incomplete' ? 'active' : ''?>" id="jobs-incomplete-tab" data-bs-toggle="tab" data-bs-target="#bordered-jobs-incomplete" type="button" role="tab" aria-controls="jobs-incomplete" aria-selected="false">Not Completed</button>
                </li>

                <li class="nav-item" role="presentation">
                  <button class="nav-link <?= $selected_job_type == 'type_jobs_engineer_completed' ? 'active' : ''?>" id="jobs-engineer-completed-tab" data-bs-toggle="tab" data-bs-target="#bordered-jobs-engineer-completed" type="button" role="tab" aria-controls="jobs-engineer-completed" aria-selected="false">Engineer Completed</button>
                </li>

              </ul>
              <div class="tab-content pt-3" id="borderedTabContent">

                <div class="tab-pane fade <?= $selected_job_type == 'type_jobs_complete' ? 'show active' : '' ?>" id="bordered-jobs-complete" role="tabpanel" aria-labelledby="jobs-complete-tab">
                  <?= $jobs_completed_block?>
                </div>
                <div class="tab-pane fade <?= $selected_job_type == 'type_jobs_incomplete' ? 'show active' : '' ?>" id="bordered-jobs-incomplete" role="tabpanel" aria-labelledby="jobs-incomplete-tab">
                <?= $jobs_incomplete_block?>
                </div>

                <div class="tab-pane fade <?= $selected_job_type == 'type_jobs_engineer_completed' ? 'show active' : '' ?>" id="bordered-jobs-engineer-completed" role="tabpanel" aria-labelledby="jobs-engineer-completed-tab">
                <?= $jobs_engineer_completed_block?>
                </div>

              </div><!-- End Bordered Tabs -->

            </div>
          </div>

          <script >
          (function() {


            var datePicker_from = document.getElementById('dashboard_date_from');
              if(datePicker_from) {
                datePicker_from.addEventListener('change', function (e) {
            			this.form.submit();
                });
              }

              var datePicker_to = document.getElementById('dashboard_date_to');
                if(datePicker_to) {
                  datePicker_to.addEventListener('change', function (e) {
                    this.form.submit();
                  });
                }


          })();


          </script>
