
<script >

	var reg_data_comments_rules = "<?= $this->config->item('reg_followup_comments_rules'); ?>";
	var message_template_id_rules = "<?= $this->config->item('reg_followup_message_template_id_rules'); ?>";
	var part_number_rules = "<?= $this->config->item('reg_followup_part_number_rules'); ?>";



</script>

<?php
$is_send_email = true; $is_send_mms = false; $is_send_whatsapp = false;  $is_no_action = false; $is_complete = false;

if(isset($reg_followup_action)) {
  $is_send_email =  $reg_followup_action == Vehicle_details::REG_FOLLOWUP_SEND_EMAIL;
	$is_send_mms =  $reg_followup_action == Vehicle_details::REG_FOLLOWUP_SEND_MMS;
  $is_send_whatsapp =  $reg_followup_action == Vehicle_details::REG_FOLLOWUP_SEND_WHATSAPP;
	$is_no_action =  $reg_followup_action == Vehicle_details::REG_FOLLOWUP_NA;
	$is_complete =  $reg_followup_action == Vehicle_details::REG_FOLLOWUP_COMPLETE;
}
$show_enquiry_block = $is_no_action || $is_complete ? false: true;

$all_products = isset($all_products) && $all_products == VALUE_YES;
?>


<div class="row  mt-4">
  <div class="col-lg-2 col-sm-4">
    <input onclick="display_input_capture_block(true, '')" type="radio" name="reg_followup_action"  value="<?=Vehicle_details::REG_FOLLOWUP_SEND_EMAIL?>"  <?= $is_send_email ? 'checked' : ''?> /> Send Email
  </div>

  <div class="col-lg-2 col-sm-4">
    <input onclick="display_input_capture_block(true, 'mms')" type="radio" name="reg_followup_action"  value="<?=Vehicle_details::REG_FOLLOWUP_SEND_MMS?>"  <?= $is_send_mms ? 'checked' : ''?> /> Send SMS
  </div>
  <div class="col-lg-3 col-sm-4">
    <input onclick="display_input_capture_block(true, 'whatsapp')" type="radio" name="reg_followup_action"  value="<?=Vehicle_details::REG_FOLLOWUP_SEND_WHATSAPP?>"  <?= $is_send_whatsapp ? 'checked' : ''?> /> Send WhatsApp
  </div>
  <div class="col-lg-2 col-sm-4">
    <input onclick="display_input_capture_block(false, '')" type="radio" name="reg_followup_action"  value="<?=Vehicle_details::REG_FOLLOWUP_COMPLETE?>"  <?= $is_complete ? 'checked' : ''?> /> Complete
  </div>
  <div class="col-lg-3 col-sm-4">
    <input onclick="display_input_capture_block(false, '')" type="radio" name="reg_followup_action"  value="<?=Vehicle_details::REG_FOLLOWUP_NA?>"   <?= $is_no_action ? 'checked' : ''?> /> No Action Required
  </div>
</div> <!--end of row -->


<div class="row  mt-4"  id="reg-input-capture-block" style="display:<?=$show_enquiry_block ? 'flex': 'none'?>"> <!--   d-flex align-items-center -->

  <div class="col-lg-6 col-sm-6">
    <?= form_textarea( array(
      'name' => 'reg_data_comments',
          'id'          => 'reg_data_comments',
        'value'       =>	set_value('reg_data_comments'),
         'placeholder' => "Enquiry",
         'rows' => 2,
          'class' => "form-control crm-search-input",
          'onblur'=>"crm.util.validate_input(this, 'comments')"
    ));?>
    <?=info_box("info_reg_data_comments", '') ?>
    <div class="clearfix"></div>
    <?=error_box("check_reg_data_comments", form_error('reg_data_comments')) ?>
    <div class="clearfix"></div>

  </div>

  <div class="col-lg-3 col-sm-3" id="email-template-col" style="display: <?= $is_send_email ? 'block' : 'none'?>;">

    <select  name="message_template_id" id= "message_template_id"  class="form-select crm-search-input my-2 my-sm-0" aria-label="" >

       <?php if(!$selected_message_template_id): ?>
         <option selected disabled value=""  >Message Template</option>
       <?php endif; ?>
        <?php foreach (array_keys($category_template_assoc_email) as $category): ?>
           <optgroup  label="<?=$category?>">
             <?php foreach ($category_template_assoc_email[$category] as $message_template): ?>
                  <option  value="<?=$message_template->id?>" <?=$selected_message_template_id == $message_template->id ? "selected" : ""?>><?=ucwords_null($message_template->name)?></option>
            <?php endforeach; ?>

           </optgroup>
        <?php endforeach; ?>



    </select>

    <?=info_box("info_message_template_id", '') ?>
    <div class="clearfix"></div>
    <?=error_box("check_message_template_id", form_error('message_template_id')) ?>
    <div class="clearfix"></div>
</div>

<div class="col-lg-3 col-sm-3" id="mms-template-col" style="display:<?= $is_send_mms ? 'block' : 'none'?>;">


  <select  name="message_template_id" id= "message_template_id"  class="form-select crm-search-input my-2 my-sm-0" aria-label="" >

     <?php if(!$selected_message_template_id): ?>
       <option selected disabled value=""  >SMS Template</option>
     <?php endif; ?>


      <?php foreach (array_keys($category_template_assoc_mms) as $category): ?>
        <optgroup  label="<?=$category?>">
          <?php foreach ($category_template_assoc_mms[$category] as $message_template): ?>
               <option  value="<?=$message_template->id?>" <?=$selected_message_template_id == $message_template->id ? "selected" : ""?>><?=ucwords_null($message_template->name)?></option>
         <?php endforeach; ?>

        </optgroup>
      <?php endforeach; ?>

  </select>

  <?=info_box("info_message_template_id", '') ?>
  <div class="clearfix"></div>
  <?=error_box("check_message_template_id", form_error('message_template_id')) ?>
  <div class="clearfix"></div>
</div>

<div class="col-lg-3 col-sm-3" id="whatsapp-template-col" style="display:<?= $is_send_whatsapp ? 'block' : 'none'?>;">


  <select  name="message_template_id" id= "message_template_id"  class="form-select crm-search-input my-2 my-sm-0" aria-label="" >

     <?php if(!$selected_message_template_id): ?>
       <option selected disabled value=""  >WhatsApp Template</option>
     <?php endif; ?>


      <?php foreach (array_keys($category_template_assoc_whatsapp) as $category): ?>
        <optgroup  label="<?=$category?>">
          <?php foreach ($category_template_assoc_whatsapp[$category] as $message_template): ?>
               <option  value="<?=$message_template->id?>" <?=$selected_message_template_id == $message_template->id ? "selected" : ""?>><?=ucwords_null($message_template->name)?></option>
         <?php endforeach; ?>

        </optgroup>
      <?php endforeach; ?>

  </select>

  <?=info_box("info_message_template_id", '') ?>
  <div class="clearfix"></div>
  <?=error_box("check_message_template_id", form_error('message_template_id')) ?>
  <div class="clearfix"></div>
</div>


<div class="col-lg-3 col-sm-3">
	<div id="product_select_options_block"><?=$product_option_select_block?></div>
	<?php /*
  <select name="part_number" id="part_number" class="form-select crm-search-input my-2 my-sm-0" onblur="crm.util.validate_input(this, 'part_number')">
    <?php if(!$reg_followup_part_number): ?>
      <option selected disabled>Product</option>
    <?php endif; ?>

    <?php $selectable_products = $all_products ? $extended_products : $popular_products; ?>
    <?php foreach ($selectable_products as $popular_product): ?>
      <option  value="<?=$popular_product->part_number?>" <?=$reg_followup_part_number == $popular_product->part_number ? "selected" : ""?>><?=$popular_product->name?> (<?=$popular_product->part_number?>)</option>
    <?php endforeach; ?>

  </select>
  <?=info_box("info_part_number", '') ?>
  <div class="clearfix"></div>
  <?=error_box("check_part_number", form_error('part_number')) ?>
  <div class="clearfix"></div>
	*/ ?>

  <div  class="mt-3 ">
    <input type="checkbox" name="all_products" id="all_products" onclick="toggle_product_select_options()" value="1"  <?=  $all_products?  'checked' : '' ?> /> All Products

    <?=info_box("info_callback_required", '') ?>
    <div class="clearfix"></div>
  </div>

</div>

</div> <!--end of row -->
