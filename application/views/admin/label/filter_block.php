<section class="section ">

        <div class="card ">
          <div class="card-body">

        <div class="d-flex justify-content-between ">
          <form class="mt-3" action="<?=site_url('admin/label')?>"  novalidate method="post" accept-charset="utf-8">
              <input type="hidden" name="form_name" value="technician_filter_form" />

            <select onchange = "this.form.submit();" name="filter_technician_id" id= "filter_technician_id"  class="form-select" aria-label="" >
              <option  value="" <?=!$filter_technician_id? "selected" : ""?>>All Technicians </option>
             <?php foreach ($technician_assoc as $technician_id=>$technician_name): ?>
               <option  value="<?=$technician_id?>" <?=$filter_technician_id == $technician_id ? "selected" : ""?>><?=$technician_name?> </option>
             <?php endforeach; ?>

            </select>
          </form>

          <form class="mt-3" action="<?=site_url('admin/label')?>"  novalidate method="post" accept-charset="utf-8">
            <input type="hidden" name="form_name" value="status_filter_form" />

          <select onchange = "this.form.submit();" name="filter_job_status" id= "filter_job_status"  class="form-select" aria-label="" >
            <option  value="all" <?=!$filter_job_status? "selected" : ""?>>All Statuses</option>
           <?php foreach ($status_names as $status): ?>
             <option  value="<?=$status?>" <?=$filter_job_status == $status ? "selected" : ""?>><?=$status?> </option>
           <?php endforeach; ?>

          </select>
        </form>
        <div></div>
</div>

</div> <!-- end of card body -->
</div> <!-- end of card -->


</section>
