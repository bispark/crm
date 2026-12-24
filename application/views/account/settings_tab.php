
<?php
$allow_cloudtalk_popup = VALUE_NO;
$allow_im = VALUE_NO;
$redirect_im_alert = VALUE_NO;
$allow_call_plus = VALUE_NO;

$is_team_general = VALUE_YES; $is_team_engineer = VALUE_NO; $is_team_sales = VALUE_NO; $is_team_dispatch = VALUE_NO;


if($user) {
  $allow_cloudtalk_popup = $user->allow_cloudtalk_popup == VALUE_YES;
  $allow_im = $user->allow_im == VALUE_YES;
  $allow_goods_inward = $user->allow_goods_inward == VALUE_YES;
  $redirect_im_alert = $user->redirect_im_alert == VALUE_YES;
  $allow_call_plus = $user->allow_call_plus == VALUE_YES;

  if($user->team_id == Users::TEAM_ENGINEER) {
    $is_team_engineer = VALUE_YES;
  }
  else if($user->team_id == Users::TEAM_SALES) {
    $is_team_sales = VALUE_YES;
  }

  else if($user->team_id == Users::TEAM_DISPATCH) {
    $is_team_dispatch = VALUE_YES;
  }
}

?>


<?php echo form_open(base_url('account/change_settings/'), 'class="row g-3 needs-validation"  enctype="multipart/form-data" novalidate'); ?>




<?php $disabled = get_is_admin() ? "" : 'disabled'; ?>
<div  class="row mb-3" >
  <label for="allow_goods_inward" class="col-md-4 col-lg-3 col-form-label">Engineering</label>

  <div class="col-md-6 col-lg-3">
    <input <?=$disabled?> type="checkbox" name="allow_goods_inward" id="allow_goods_inward"   value="1" <?= $allow_goods_inward?  'checked' : ''?>  /> Allow goods inward

    <?=info_box("info_allow_goods_inward", 'Select to allow goods inward.') ?>
    <div class="clearfix"></div>
    <?=error_box("check_allow_goods_inward", form_error('allow_goods_inward')) ?>
    <div class="clearfix"></div>
  </div>

</div>

<div  class="row mb-3" >
  <label for="allow_cloudtalk_popup" class="col-md-4 col-lg-3 col-form-label">CloudTalk</label>

  <div class="col-md-6 col-lg-3">
    <input <?=$disabled?> type="checkbox" name="allow_cloudtalk_popup" id="allow_cloudtalk_popup"   value="1" <?= $allow_cloudtalk_popup?  'checked' : ''?>  /> Allow CloudTalk popup

    <?=info_box("info_allow_cloudtalk_popup", 'Select to allow CloudTalk Popup.') ?>
    <div class="clearfix"></div>
    <?=error_box("check_allow_cloudtalk_popup", form_error('allow_cloudtalk_popup')) ?>
    <div class="clearfix"></div>
  </div>

</div>

<div  class="row mb-3" >
  <label for="allow_im" class="col-md-4 col-lg-3 col-form-label">Internal Messaging</label>

  <div class="col-md-6 col-lg-3">
    <input  <?=$disabled?> type="checkbox" name="allow_im" id="allow_im"   value="1" <?= $allow_im?  'checked' : ''?>  /> Allow internal messaging

    <?=info_box("info_allow_im", 'Select to allow internal messaging.') ?>
    <div class="clearfix"></div>
    <?=error_box("check_allow_im", form_error('allow_im')) ?>
    <div class="clearfix"></div>
  </div>

</div>

<div  class="row mb-3" >
  <label for="redirect_im_alert" class="col-md-4 col-lg-3 col-form-label">&nbsp;</label>

  <div class="col-md-6 col-lg-3">
    <input type="checkbox" name="redirect_im_alert" id="redirect_im_alert"   value="1" <?= $redirect_im_alert?  'checked' : ''?>  /> Select sender when a message arrives

    <?=info_box("info_redirect_im_alert", 'Select to have the sender selected on message arrival.') ?>
    <div class="clearfix"></div>
    <?=error_box("check_redirect_im_alert", form_error('redirect_im_alert')) ?>
    <div class="clearfix"></div>
  </div>

</div>


<div  class="row mb-3" >
  <label for="allow_call_plus" class="col-md-4 col-lg-3 col-form-label">&nbsp;</label>
  <div class="col-md-8 col-lg-9">
    <input <?=$disabled?> type="checkbox" name="allow_call_plus" id="allow_call_plus"   value="1" <?= $allow_call_plus?  'checked' : ''?>  /> Allow Call Plus

    <?=info_box("info_allow_call_plus", 'Select to allow Call Plus.') ?>
    <div class="clearfix"></div>

  </div>

</div>




<?php if (get_is_admin()): ?>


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


  <div class="row mt-5">
   <label  class="col-md-4 col-lg-3 col-form-label"></label>
   <div class="col-md-6 col-lg-3">

     <button  <?=$disabled?> type="submit" class="btn btn-primary" >Save</button>

   </div>
  </div>
<?php endif; ?>



</form>
