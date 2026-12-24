<script >
  var first_name_rules = "<?= $this->config->item('account_first_name_rules'); ?>";
  var last_name_rules = "<?= $this->config->item('account_last_name_rules'); ?>";

</script>

<?php
$img_width = $this->config->item("profile_image_width");
$img_height = $this->config->item("profile_image_height");


?>


<?php echo form_open(base_url('account/change_profile/'), 'class="row g-3 needs-validation"  enctype="multipart/form-data" novalidate'); ?>




  <div class="row mb-3">
    <label for="email" class="col-md-4 col-lg-3 col-form-label">Email:</label>
    <div class="col-md-6 col-lg-3">
      <input type="email" name="email" id="email" class="form-control"  value="<?=set_value('email', $user ? $user->email : '')?>"

      readonly/>
      <?=info_box("info_email", 'This can not be edited. Contact CRM administrators to have the email changed.') ?>
      <div class="clearfix"></div>
      <?=error_box("check_email", form_error('email')) ?>
      <div class="clearfix"></div>
    </div>
  </div>

  <div class="row mb-3">
   <label for="first_name" class="col-md-4 col-lg-3 col-form-label">First Name: <span class="crm-required">*</span></label>
   <div class="col-md-6 col-lg-3">
     <input type="text" name="first_name" id="first_name" class="form-control"  value="<?=set_value('first_name', $user ? $user->first_name : '')?>"
       onblur="crm.util.validate_input(this, 'first name')"
     />
     <?=info_box("info_first_name", '') ?>
     <div class="clearfix"></div>
     <?=error_box("check_first_name", form_error('first_name')) ?>
     <div class="clearfix"></div>
   </div>
  </div>

<div class="row mb-3">
  <label for="last_name" class="col-md-4 col-lg-3 col-form-label">Last Name:</label>
  <div class="col-md-6 col-lg-3">
    <input type="text" name="last_name" id="last_name" class="form-control"  value="<?=set_value('last_name', $user ? $user->last_name : '')?>"
      onblur="crm.util.validate_input(this, 'last name')"
    />
    <?=info_box("info_last_name", '') ?>
    <div class="clearfix"></div>
    <?=error_box("check_last_name", form_error('last_name')) ?>
    <div class="clearfix"></div>
  </div>
</div>






<div class="row mb-3">
  <label for="profile_image" class="col-md-4 col-lg-3 col-form-label">Profile Image</label>
  <div class="col-md-8 col-lg-9">


    <img src="<?=get_my_avatar()?>" style="width:<?=$img_width?>px; height:<?=$img_height?>px;" alt="profile" ><br>
    <input  class="mt-3" name="profile_image" id="profile_image"  type="file" accept="image/gif, image/jpeg,image/png" />
    <?=info_box("info_profile_image", '') ?>
    <div class="help-block"><?=get_valid_image_instruction($img_width,$img_height)?></div>

    <div class="pt-2">

      <?php if (get_has_avatar()): ?>
        <a href="#" class="btn btn-danger btn-sm delete_btn" title="Remove my profile image"><i class="bi bi-trash"></i></a>
      <?php endif ?>
    </div>
  </div>
</div>

  <div class="row mt-5">
   <label  class="col-md-4 col-lg-3 col-form-label"></label>
   <div class="col-md-6 col-lg-3">

     <button type="submit" class="btn btn-primary">Save</button>
   </div>
  </div>


</form>
