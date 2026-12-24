<?php

$availability_days = array();
if(isset($user) && $user->availability_days) {
  $availability_days = @explode(",", $user->availability_days);
}

?>
<h5 class="card-title">Standard Availability</h5>
<div class="card">

  <div class="card-body">


    <?php echo form_open(base_url('admin/availability/update_standard_availability/'.$user->id), 'class="row mb-4 needs-validation" novalidate'); ?>
    <div class="row mt-4  mb-3">

      <label for="hours" class="col-sm-3 col-form-label">Hours / Day: <span class="crm-required">*</span></label>
      <div class="col-sm-2">
        <input type="text" name="hours" id="hours" class="form-control"  value="<?=$user->availability_hours?>"
        onblur="crm.util.validate_input(this, 'hours')"
        />
        <?=info_box("info_hours", '') ?>
        <div class="clearfix"></div>
        <?=error_box("check_hours", form_error('hours')) ?>
        <div class="clearfix"></div>
      </div>

    </div>

    <div class="row  mb-3">

      <label for="availability_days" class="col-sm-3 col-form-label ">Working Days: </label>
      <div class="col-sm-12 d-flex justify-content-between align-items-center mt-4">
        <div class="form-check form-switch ">
          <input class="form-check-input" type="checkbox" name="week_day_1" id="week_day_1" value="1" <?=in_array("1", $availability_days) ? 'checked': ''?>>
          <label class="form-check-label" for="week_day_1">Monday</label>
        </div>
        <div class="form-check form-switch">
          <input class="form-check-input" type="checkbox" id="week_day_2" name="week_day_2" value="2"  <?=in_array("2", $availability_days) ? 'checked': ''?>>
          <label class="form-check-label" for="week_day_2">Tuesday</label>
        </div>
        <div class="form-check form-switch">
          <input class="form-check-input" type="checkbox" id="week_day_3" name="week_day_3" value="3"  <?=in_array("3", $availability_days) ? 'checked': ''?>>
          <label class="form-check-label" for="week_day_3">Wednesday</label>
        </div>
        <div class="form-check form-switch">
          <input class="form-check-input" type="checkbox" id="week_day_4" name="week_day_4" value="4"  <?=in_array("4", $availability_days) ? 'checked': ''?>>
          <label class="form-check-label" for="week_day_4">Thrusday</label>
        </div>
        <div class="form-check form-switch">
          <input class="form-check-input" type="checkbox" id="week_day_5" name="week_day_5" value="5"  <?=in_array("5", $availability_days) ? 'checked': ''?>>
          <label class="form-check-label" for="week_day_5">Friday</label>
        </div>

      </div>

    </div>

    <div class="row ">
      <div  class=" col-sm-12">
        <input type="submit" name="update"  value="Update" class="btn btn-primary float-end " />
      </div>
    </div>


  </form><!-- end of form open -->
</div>
</div>
