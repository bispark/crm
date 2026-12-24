<?php
/*
 * Created on May 28, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>
<script >
	var email_rules = "<?= $this->config->item('account_email_rules'); ?>";
	var password_rules = "<?= $edit_action ? $this->config->item('account_password_rules') : $this->config->item('account_password_rules')."|required"; ?>";
	var confirm_password_rules = "<?= $this->config->item('account_confirm_password_rules'); ?>";
	var confirm_required_rules = "<?= $this->config->item('account_confirm_password_rules')."|required"; ?>";

	var first_name_rules = "<?= $this->config->item('account_first_name_rules'); ?>";
	var last_name_rules = "<?= $this->config->item('account_last_name_rules'); ?>";
</script>

<?php
$is_agent = VALUE_YES; $is_admin = VALUE_NO; $is_engineer = VALUE_NO; $is_senior_engineer =  VALUE_NO; $is_manager = VALUE_NO;

$is_team_general = VALUE_YES; $is_team_engineer = VALUE_NO; $is_team_sales = VALUE_NO; $is_team_dispatch = VALUE_NO;

$allow_cloudtalk_popup = VALUE_NO;
$allow_im = VALUE_NO;
$allow_goods_inward = VALUE_NO;
$allow_call_plus = VALUE_NO;

if($user) {
  if($user->role == Users::ENGINEER_ROLE) {
    $is_engineer = VALUE_YES;
  }

  if($user->role == Users::SENIOR_ENGINEER_ROLE) {
    $is_senior_engineer = VALUE_YES;
  }
  else if($user->role == Users::MANAGER_ROLE) {
    $is_manager = VALUE_YES;
  }

  else if($user->role == Users::ADMIN_ROLE) {
    $is_admin = VALUE_YES;
  }

  if($user->team_id == Users::TEAM_ENGINEER) {
    $is_team_engineer = VALUE_YES;
  }
  else if($user->team_id == Users::TEAM_SALES) {
    $is_team_sales = VALUE_YES;
  }

  else if($user->team_id == Users::TEAM_DISPATCH) {
    $is_team_dispatch = VALUE_YES;
  }

  $allow_cloudtalk_popup = $user->allow_cloudtalk_popup == VALUE_YES;
  $allow_im = $user->allow_im == VALUE_YES;
  $allow_goods_inward = $user->allow_goods_inward == VALUE_YES;
  $allow_call_plus = $user->allow_call_plus == VALUE_YES;

}

?>

<div class="modal fade edit_dlg " id="crm_dlg" tabindex="-1">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><?= $user ? "Edit " : "Add " ?>User</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">

          <div class="row mb-3">
            <label for="email" class="col-md-4 col-lg-3 col-form-label">Email: <span class="crm-required">*</span></label>
            <div class="col-md-8 col-lg-9">
              <input type="email" name="email" id="email" class="form-control"  value="<?=set_value('email', $user ? $user->email : '')?>"
                onblur="crm.util.validate_input(this, 'email', null,{current_email: $j('input#current_email').val()})"
              />
              <?=info_box("info_email", '') ?>
              <div class="clearfix"></div>
              <?=error_box("check_email", form_error('email')) ?>
              <div class="clearfix"></div>
            </div>
         </div>

         <div class="row mb-3">
           <label for="first_name" class="col-md-4 col-lg-3 col-form-label">First Name: <span class="crm-required">*</span></label>
           <div class="col-md-8 col-lg-9">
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
          <div class="col-md-8 col-lg-9">
            <input type="text" name="last_name" id="last_name" class="form-control"  value="<?=set_value('last_name', $user ? $user->last_name : '')?>"
              onblur="crm.util.validate_input(this, 'last name')"
            />
            <?=info_box("info_last_name", '') ?>
            <div class="clearfix"></div>
            <?=error_box("check_last_name", form_error('last_name')) ?>
            <div class="clearfix"></div>
          </div>
       </div>

       <?php if(get_is_admin()): ?>

         <div  class="row mb-3" >
           <label for="allow_cloudtalk_popup" class="col-md-4 col-lg-3 col-form-label">&nbsp;</label>
           <div class="col-md-8 col-lg-9">
             <input type="checkbox" name="allow_cloudtalk_popup" id="allow_cloudtalk_popup"   value="1" <?= $allow_cloudtalk_popup?  'checked' : ''?>  /> Allow CloudTalk popup

             <?=info_box("info_allow_cloudtalk_popup", 'Select to allow CloudTalk popup.') ?>
             <div class="clearfix"></div>

           </div>

         </div>

         <div  class="row mb-3" >
           <label for="allow_call_plus" class="col-md-4 col-lg-3 col-form-label">&nbsp;</label>
           <div class="col-md-8 col-lg-9">
             <input type="checkbox" name="allow_call_plus" id="allow_call_plus"   value="1" <?= $allow_call_plus?  'checked' : ''?>  /> Allow Call Plus

             <?=info_box("info_allow_call_plus", 'Select to allow Call Plus.') ?>
             <div class="clearfix"></div>

           </div>

         </div>

         <div  class="row mb-3" >
           <label for="allow_im" class="col-md-4 col-lg-3 col-form-label">&nbsp;</label>
           <div class="col-md-8 col-lg-9">
             <input type="checkbox" name="allow_im" id="allow_im"   value="1" <?= $allow_im?  'checked' : ''?>  /> Allow internal messaging

             <?=info_box("info_allow_im", 'Select to allow internal messaging.') ?>
             <div class="clearfix"></div>

           </div>
         </div>
          <div class="row mb-3">
             <?php $allowed_im_receiver_ids = $user? @explode(",", $user->allowed_im_receiver_ids) : array(); ?>
             <label for="allowed_im_receiver_ids" class="col-md-4 col-lg-3 col-form-label">&nbsp;</label>
             <div class="col-md-8 col-lg-9" style="border: 1px solid lightgrey;">
               <div>Allowed internal message receivers</div><br>
             <select  name="allowed_im_receiver_ids[]" size="3"  id="allowed_im_receiver_ids"  class="form-select mb-3" multiple aria-label="">
                 <?php foreach ($im_receivers as $im_receiver): ?>
                   <?php if($user && $user->id == $im_receiver->id): ?>
                     <?php continue;?>
                   <?php endif; ?>

                  <option  value="<?=$im_receiver->id?>" <?= set_select("allowed_im_receiver_ids[]",$im_receiver->id, in_array($im_receiver->id, $allowed_im_receiver_ids))?>><?=ucwords_null($im_receiver->first_name. " ".$im_receiver->last_name)?></option>
                 <?php endforeach; ?>


              </select>

              <?=info_box("info_allowed_im_receiver_ids", 'Select to restrict internal message receivers. No selections means no restrictions.') ?>
              <div class="clearfix"></div>
              <?=error_box("check_allowed_im_receiver_ids", form_error('allowed_im_receiver_ids[]')) ?>
              <div class="clearfix"></div>
             </div>
         </div>

         <div  class="row mb-3" >
           <label for="allow_goods_inward" class="col-md-4 col-lg-3 col-form-label">&nbsp;</label>
           <div class="col-md-8 col-lg-9">
             <input type="checkbox" name="allow_goods_inward" id="allow_goods_inward"   value="1" <?= $allow_goods_inward?  'checked' : ''?>  /> Allow goods inward

             <?=info_box("info_allow_im", 'Select to allow goods inward.') ?>
             <div class="clearfix"></div>

           </div>

         </div>

     <?php endif; ?>

       <div class="row mb-3">

         <label for="role" class="col-md-4 col-lg-2 col-form-label">Role:</label>
         <div class="col-md-8 col-lg-10">

           <div class="btn-group " role="group" aria-label="Basic radio toggle button group">
             <input type="radio" class="btn-check" name="role" value="<?=Users::AGENT_ROLE?>" id="btnradio_agent" autocomplete="off" <?= $is_agent == VALUE_YES?  'checked' : ''?>>
             <label class="btn btn-outline-primary" for="btnradio_agent"><?=get_role_label(Users::AGENT_ROLE)?></label>


             <input type="radio" class="btn-check" name="role"  value="<?=Users::ENGINEER_ROLE?>" id="btnradio_engineer" autocomplete="off" <?= $is_engineer == VALUE_YES?  'checked' : ''?>>
             <label class="btn btn-outline-primary" for="btnradio_engineer"><?=get_role_label(Users::ENGINEER_ROLE)?></label>

             <input type="radio" class="btn-check" name="role"  value="<?=Users::SENIOR_ENGINEER_ROLE?>" id="btnradio_senior_engineer" autocomplete="off" <?= $is_senior_engineer == VALUE_YES?  'checked' : ''?>>
             <label class="btn btn-outline-primary" for="btnradio_senior_engineer"><?=get_role_label(Users::SENIOR_ENGINEER_ROLE)?></label>


             <input type="radio" class="btn-check" name="role"  value="<?=Users::MANAGER_ROLE?>" id="btnradio_manager" autocomplete="off" <?= $is_manager == VALUE_YES?  'checked' : ''?>>
             <label class="btn btn-outline-primary" for="btnradio_manager"><?=get_role_label(Users::MANAGER_ROLE)?></label>

             <input type="radio" class="btn-check" name="role"  value="<?=Users::ADMIN_ROLE?>" id="btnradio_admin" autocomplete="off" <?= $is_admin == VALUE_YES?  'checked' : ''?>>
             <label class="btn btn-outline-primary" for="btnradio_admin"><?=get_role_label(Users::ADMIN_ROLE)?></label>

           </div>
             <div class="crm-field-info-text mt-1" id="info_role"></div>
           <div class="clearfix"></div>
         </div>

      </div>


      <div class="row mb-3">

        <label for="team_id" class="col-md-4 col-lg-2 col-form-label">Team:</label>
        <div class="col-md-8 col-lg-10">

          <div class="btn-group " role="group" aria-label="Basic radio toggle button group">
            <input type="radio" class="btn-check" name="team_id" value="<?=Users::TEAM_GENERAL?>" id="btnradio_team_general" autocomplete="off" <?= $is_team_general == VALUE_YES?  'checked' : ''?>>
            <label class="btn btn-outline-primary" for="btnradio_team_general"><?=get_team_label(Users::TEAM_GENERAL)?></label>


            <input type="radio" class="btn-check" name="team_id"  value="<?=Users::TEAM_ENGINEER?>" id="btnradio_team_engineer" autocomplete="off" <?= $is_team_engineer == VALUE_YES?  'checked' : ''?>>
            <label class="btn btn-outline-primary" for="btnradio_team_engineer"><?=get_team_label(Users::TEAM_ENGINEER)?></label>

            <input type="radio" class="btn-check" name="team_id"  value="<?=Users::TEAM_SALES?>" id="btnradio_team_sales" autocomplete="off" <?= $is_team_sales == VALUE_YES?  'checked' : ''?>>
            <label class="btn btn-outline-primary" for="btnradio_team_sales"><?=get_team_label(Users::TEAM_SALES)?></label>

            <input type="radio" class="btn-check" name="team_id"  value="<?=Users::TEAM_DISPATCH?>" id="btnradio_team_dispatch" autocomplete="off" <?= $is_team_dispatch == VALUE_YES?  'checked' : ''?>>
            <label class="btn btn-outline-primary" for="btnradio_team_dispatch"><?=get_team_label(Users::TEAM_DISPATCH)?></label>

          </div>
            <div class="crm-field-info-text mt-1" id="info_team_id"></div>
          <div class="clearfix"></div>
        </div>

     </div>





       <?php if ($edit_action): ?>
          <div class="row mb-3">
              <label for="instr" class="col-md-4 col-lg-3 col-form-label"></label>
              <div class="col-md-8 col-lg-9">
                <h5 class="card-title" id="instr" ><span>Leave the following fields blank if you do not want to change password.</span></h5>
              </div>
          </div>
        <?php endif; ?>

       <div class="row mb-3">
         <label for="password" class="col-md-4 col-lg-3 col-form-label">Password:
           <?php if (!$edit_action): ?>
             <span class="crm-required">*</span>
           <?php endif; ?>

         </label>
         <div class="col-md-8 col-lg-9">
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
        <label for="confirm_password" class="col-md-4 col-lg-3 col-form-label">Confirm Password:
          <?php if (!$edit_action): ?>
            <span class="crm-required">*</span>
          <?php endif; ?>

        </label>
        <div class="col-md-8 col-lg-9">
          <input type="password" name="confirm_password" id="confirm_password" class="form-control"  value="<?=set_value('confirm_password')?>"
            onblur="crm.util.validate_input(this, 'confirm password', $j('#password').val() ? confirm_required_rules: confirm_password_rules, {password:$j('#password').val()})"
          />
          <?=info_box("info_confirm_password", '') ?>
          <div class="clearfix"></div>
          <?=error_box("check_confirm_password", form_error('confirm_password')) ?>
          <div class="clearfix"></div>
        </div>
     </div>







        <div class="modal-footer">

          <input type="hidden"  name="current_email" id="current_email" value="<?=$edit_action ? $user->email : ''?>" />

          <input type="button" name="update" id="update_dlg_btn_<?=$edit_action ? $user->id : '' ?>" value="Save" class="btn btn-primary update_dlg_btn" /> &nbsp;
          <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
$j('#allowed_im_receiver_ids').multiselect({
    nonSelectedText: 'Select',
    disableIfEmpty: true
});
</script>
