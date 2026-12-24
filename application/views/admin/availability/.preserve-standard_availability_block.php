<h5 class="card-title">Standard Availability</h5>
<div class="card">

  <div class="card-body">


    <?php echo form_open(base_url('admin/availability/update_standard_availability/'.$user->id), 'class="row mb-4 needs-validation" novalidate'); ?>
    <div class="row mt-4">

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
      <div class="col-sm-7">
        <input type="submit" name="update"  value="Update" class="btn btn-primary  my-3 my-sm-0" />
      </div>
    </div>
  </form><!-- end of form open -->
</div>
</div>
