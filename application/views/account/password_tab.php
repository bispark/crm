<script >
  var password_rules = "<?=$this->config->item('account_password_rules')."|required"; ?>";
  var confirm_password_rules = "<?= $this->config->item('account_confirm_password_rules')."|required"; ?>";
  var confirm_required_rules = "<?= $this->config->item('account_confirm_password_rules')."|required"; ?>";

</script>


<?php echo form_open(base_url('account/change_password/'), 'class="row g-3 needs-validation" novalidate'); ?>


  <div class="row mb-3">
    <label for="password" class="col-md-4 col-lg-3 col-form-label">New Password:</label>
    <div class="col-md-6 col-lg-3">
      <input type="password" name="password" id="password" class="form-control"  value="<?=set_value('password')?>"
        onblur="crm.util.validate_input(this, 'password')"
      />
      <?=info_box("info_password", '') ?>
      <div class="clearfix"></div>
      <?=error_box("check_password", form_error('password')) ?>
      <div class="clearfix"></div>
    </div>
  </div>

  <div class="row mb-3">
   <label for="confirm_password" class="col-md-4 col-lg-3 col-form-label">Confirm New Password:</label>
   <div class="col-md-6 col-lg-3">
     <input type="password" name="confirm_password" id="confirm_password" class="form-control"  value="<?=set_value('confirm_password')?>"
       onblur="crm.util.validate_input(this, 'confirm password', $j('#password').val() ? confirm_required_rules: confirm_password_rules, {password:$j('#password').val()})"
     />
     <?=info_box("info_confirm_password", '') ?>
     <div class="clearfix"></div>
     <?=error_box("check_confirm_password", form_error('confirm_password')) ?>
     <div class="clearfix"></div>
   </div>
  </div>

  <div class="row mt-5">
   <label  class="col-md-4 col-lg-3 col-form-label"></label>
   <div class="col-md-6 col-lg-3">

     <button type="submit" class="btn btn-primary">Save</button>
   </div>
  </div>

 <?php /*

  <div class="text-center">
    <button type="submit" class="btn btn-primary">Save</button>
  </div> */ ?>

</form>
