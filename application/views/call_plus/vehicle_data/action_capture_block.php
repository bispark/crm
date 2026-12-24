
<script >

	var reg_followup_comments_rules = "<?= $this->config->item('call_plus_reg_followup_comments_rules'); ?>";
	var reg_followup_message_template_id_rules = "<?= $this->config->item('call_plus_reg_followup_message_template_id_rules'); ?>";
	var reg_followup_part_number_rules = "<?= $this->config->item('call_plus_reg_followup_part_number_rules'); ?>";



</script>

<?php
$is_no_action = true; $is_send_email = false; $is_send_mms = false; $is_send_whatsapp = false;   $is_complete = false;

if(isset($reg_followup_action_id)) {
  $is_send_email =  $reg_followup_action_id == Vehicle_details::REG_FOLLOWUP_SEND_EMAIL;
	$is_send_mms =  $reg_followup_action_id == Vehicle_details::REG_FOLLOWUP_SEND_MMS;
  $is_send_whatsapp =  $reg_followup_action_id == Vehicle_details::REG_FOLLOWUP_SEND_WHATSAPP;
	$is_no_action =  $reg_followup_action_id == Vehicle_details::REG_FOLLOWUP_NA;
	$is_complete =  $reg_followup_action_id == Vehicle_details::REG_FOLLOWUP_COMPLETE;
}
$show_enquiry_block = $is_no_action || $is_complete ? false: true;

$reg_followup_all_products = isset($reg_followup_all_products) && $reg_followup_all_products == VALUE_YES;
?>


<div class="row  mt-4">
  <div class="col-lg-2 col-sm-4">

    	<input onclick="display_input_capture_block(true, 'email')" type="radio" name="reg_followup_action_id"  value="<?=Vehicle_details::REG_FOLLOWUP_SEND_EMAIL?>"  <?= $is_send_email ? 'checked' : ''?> /> Send Email

	</div>

  <div class="col-lg-2 col-sm-4">
    <input onclick="display_input_capture_block(true, 'mms')" type="radio" name="reg_followup_action_id"  value="<?=Vehicle_details::REG_FOLLOWUP_SEND_MMS?>"  <?= $is_send_mms ? 'checked' : ''?> /> Send SMS
  </div>
  <div class="col-lg-3 col-sm-4">
    <input onclick="display_input_capture_block(true, 'whatsapp')" type="radio" name="reg_followup_action_id"  value="<?=Vehicle_details::REG_FOLLOWUP_SEND_WHATSAPP?>"  <?= $is_send_whatsapp ? 'checked' : ''?> /> Send WhatsApp
  </div>
  <div class="col-lg-2 col-sm-4">
    <input onclick="display_input_capture_block(false, '')" type="radio" name="reg_followup_action_id"  value="<?=Vehicle_details::REG_FOLLOWUP_COMPLETE?>"  <?= $is_complete ? 'checked' : ''?> /> Complete
  </div>
  <div class="col-lg-3 col-sm-4">
    <input onclick="display_input_capture_block(false, '')" type="radio" name="reg_followup_action_id"  value="<?=Vehicle_details::REG_FOLLOWUP_NA?>"   <?= $is_no_action ? 'checked' : ''?> /> No Action Required
  </div>
</div> <!--end of row -->
<input type="hidden" name="reg_followup_euro_status" value="<?=isset($reg_followup_euro_status) ? $reg_followup_euro_status : ''?>" />
<input type="hidden" name="reg_followup_vrm" value="<?=isset($reg_followup_vrm) ? $reg_followup_vrm : ''?>" />
<input type="hidden" name="reg_followup_make" value="<?=isset($reg_followup_make) ? $reg_followup_make : ''?>" />
<input type="hidden" name="reg_followup_model" value="<?=isset($reg_followup_model) ? $reg_followup_model : ''?>" />
<input type="hidden" name="reg_followup_year" value="<?=isset($reg_followup_year) ? $reg_followup_year : ''?>" />


<div class="row  mt-4"  id="reg-input-capture-block" style="display:<?=$show_enquiry_block ? 'flex': 'none'?>"> <!--   d-flex align-items-center -->

  <div class="col-lg-6 col-sm-6">
    <?= form_textarea( array(
      'name' => 'reg_followup_comments',
          'id'          => 'reg_followup_comments',
        'value'       =>	set_value('reg_followup_comments', $reg_followup_comments ? $reg_followup_comments : ''),
         'placeholder' => "Enquiry",
         'rows' => 2,
          'class' => "form-control crm-search-input",
          'onblur'=>"crm.util.validate_input(this, 'comments')"
    ));?>
    <?=info_box("info_reg_followup_comments", '') ?>
    <div class="clearfix"></div>
    <?=error_box("check_reg_followup_comments", form_error('reg_followup_comments')) ?>
    <div class="clearfix"></div>

  </div>



	<div class="col-lg-3 col-sm-3" id="email-template-col" style="display: <?= $is_send_email ? 'block' : 'none'?>;">

		<select  name="reg_followup_message_template_id_email" id= "reg_followup_message_template_id_email"  class="form-select crm-search-input my-2 my-sm-0" aria-label="" >

			 <?php if(!$reg_followup_message_template_id): ?>
				 <option selected disabled value=""  >Message Template</option>
			 <?php endif; ?>
				<?php foreach (array_keys($category_template_assoc_email) as $category): ?>
					 <optgroup  label="<?=$category?>">
						 <?php foreach ($category_template_assoc_email[$category] as $message_template): ?>
									<option  value="<?=$message_template->id?>" <?= ($message_template->id == $reg_followup_message_template_id)? "selected" : ""?>><?=ucwords_null($message_template->name)?></option>
						<?php endforeach; ?>

					 </optgroup>
				<?php endforeach; ?>



		</select>

		<?=info_box("info_reg_followup_message_template_id_email", '') ?>
		<div class="clearfix"></div>
		<?=error_box("check_reg_followup_message_template_id_email", form_error('reg_followup_message_template_id_email')) ?>
		<div class="clearfix"></div>
	</div>


<div class="col-lg-3 col-sm-3" id="mms-template-col" style="display:<?= $is_send_mms ? 'block' : 'none'?>;">


  <select  name="reg_followup_message_template_id_mms" id= "reg_followup_message_template_id_mms"  class="form-select crm-search-input my-2 my-sm-0" aria-label="" >

     <?php if(!$reg_followup_message_template_id): ?>
       <option selected disabled value=""  >SMS Template</option>
     <?php endif; ?>


      <?php foreach (array_keys($category_template_assoc_mms) as $category): ?>
        <optgroup  label="<?=$category?>">
          <?php foreach ($category_template_assoc_mms[$category] as $message_template): ?>
               <option  value="<?=$message_template->id?>" <?=($reg_followup_message_template_id == $message_template->id) ? "selected" : ""?>><?=ucwords_null($message_template->name)?> </option>
         <?php endforeach; ?>

        </optgroup>
      <?php endforeach; ?>

  </select>

  <?=info_box("info_reg_followup_message_template_id_mms", '') ?>
  <div class="clearfix"></div>
  <?=error_box("check_reg_followup_message_template_id_mms", form_error('reg_followup_message_template_id_mms')) ?>
  <div class="clearfix"></div>
</div>

<div class="col-lg-3 col-sm-3" id="whatsapp-template-col" style="display:<?= $is_send_whatsapp ? 'block' : 'none'?>;">


  <select  name="reg_followup_message_template_id_whatsapp" id= "reg_followup_message_template_id_whatsapp"  class="form-select crm-search-input my-2 my-sm-0" aria-label="" >

     <?php if(!$reg_followup_message_template_id): ?>
       <option selected disabled value=""  >WhatsApp Template</option>
     <?php endif; ?>


      <?php foreach (array_keys($category_template_assoc_whatsapp) as $category): ?>
        <optgroup  label="<?=$category?>">
          <?php foreach ($category_template_assoc_whatsapp[$category] as $message_template): ?>
               <option  value="<?=$message_template->id?>" <?=($reg_followup_message_template_id == $message_template->id) ? "selected" : ""?>><?=ucwords_null($message_template->name)?></option>
         <?php endforeach; ?>

        </optgroup>
      <?php endforeach; ?>

  </select>

  <?=info_box("info_reg_followup_message_template_id_whatsapp", '') ?>
  <div class="clearfix"></div>
  <?=error_box("check_reg_followup_message_template_id_whatsapp", form_error('reg_followup_message_template_id_whatsapp')) ?>
  <div class="clearfix"></div>
</div>


<div class="col-lg-3 col-sm-3">

  <select name="reg_followup_part_number" id="reg_followup_part_number" class="form-select crm-search-input my-2 my-sm-0" onblur="crm.util.validate_input(this, 'reg_followup_part_number')">
    <?php if(!$reg_followup_part_number): ?>
      <option selected disabled>Select Product</option>
    <?php endif; ?>


    <?php foreach ($popular_products as $popular_product): ?>
      <option style="display:<?=$reg_followup_all_products? 'none' : 'block'?>;" class="popular-product-option"  value="<?=$popular_product->part_number?>" <?=$reg_followup_part_number == $popular_product->part_number ? "selected" : ""?>><?=$popular_product->name?> (<?=$popular_product->part_number?>)</option>
    <?php endforeach; ?>

		<?php foreach ($extended_products as $extended_product): ?>
      <option style="display:<?=$reg_followup_all_products? 'block' : 'none'?>;" class="extended-product-option" value="<?=$extended_product->part_number?>" <?=$reg_followup_part_number == $extended_product->part_number ? "selected" : ""?>><?=$extended_product->name?> (<?=$extended_product->part_number?>)</option>
    <?php endforeach; ?>

  </select>
  <?=info_box("info_reg_followup_part_number", '') ?>
  <div class="clearfix"></div>
  <?=error_box("check_reg_followup_part_number", form_error('reg_followup_part_number')) ?>
  <div class="clearfix"></div>


  <div  class="mt-3 ">
    <input type="checkbox" name="reg_followup_all_products" id="reg_followup_all_products" onclick="toggle_product_select_options()" value="1"  <?=  $reg_followup_all_products?  'checked' : '' ?> /> All Products

    <?=info_box("info_reg_followup_all_products", '') ?>
    <div class="clearfix"></div>
  </div>

</div>

</div> <!--end of row -->
