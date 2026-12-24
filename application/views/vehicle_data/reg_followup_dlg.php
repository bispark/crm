<script >

 	var customer_id_rules = "<?= $this->config->item('reg_followup_customer_id_rules'); ?>";
	var company_rules = "<?= $this->config->item('reg_followup_company_rules'); ?>";
	var contact_name_rules = "<?= $this->config->item('reg_followup_contact_name_rules'); ?>";
  var phone_rules = "<?= $this->config->item('reg_followup_phone_rules'); ?>";
  var email_rules = "<?= $this->config->item('reg_followup_email_rules'); ?>";
	var comments_rules = "<?= $this->config->item('reg_followup_comments_rules'); ?>";
	var message_template_id_email_rules = "<?= $this->config->item('reg_followup_message_template_id_rules'); ?>";
  var message_template_id_mms_rules = "<?= $this->config->item('reg_followup_message_template_id_rules'); ?>";
  var message_template_id_whatsapp_rules = "<?= $this->config->item('reg_followup_message_template_id_rules'); ?>";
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

$is_by_customer_id_checked = true; $is_by_lead_info_checked = false;
if(isset($followup_option)) {
	$is_by_customer_id_checked = $followup_option == Vehicle_details::REG_FOLLOWUP_BY_CUSTOMER_ID;
	$is_by_lead_info_checked = !$is_by_customer_id_checked;

}
$all_products = isset($all_products) && $all_products == VALUE_YES;
?>
<?php show_errors($errors)?>

<div class="btn-group" role="group" aria-label="followup by customer number or by lead info">
  <input type="radio" class="btn-check" name="followup_option" value="<?=Vehicle_details::REG_FOLLOWUP_BY_CUSTOMER_ID?>" id="by_customer_number" autocomplete="off"
  onclick="show_customer_number_block()" <?=$is_by_customer_id_checked ? 'checked' : ''?>>
  <label class="btn btn-outline-primary" for="by_customer_number">By Customer Number</label>

  <input type="radio" class="btn-check" name="followup_option"  value="<?=Vehicle_details::REG_FOLLOWUP_BY_LEAD_INFO?>" id="by_lead_info" autocomplete="off"
  onclick="show_lead_info_block()" <?=$is_by_lead_info_checked ? 'checked' : ''?>>
  <label class="btn btn-outline-primary" for="by_lead_info">By Lead Info</label>

</div>

<?php if (get_is_non_engineer()): ?>
  <div style="float:right; margin-right:25%">
    <a target="_blank" href="https://login.partsnumber.com" class="mt-4 mt-md-0" style="" >EPC<i  class="bi bi-arrow-up-right-square ms-2 "></i></a>
    <div class="crm-field-info-text"> Username: cveltd / Password: cveltd202527</div>
  </div>
<?php endif; ?>

<div class="row mb-3 mt-3" style="display:none;" id="reg_followup_info">
  <div class="col-6 alert alert-info alert-dismissible  fade show " role="alert"><i class="bi bi-exclamation-octagon me-1"></i>&nbsp;Done<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>
</div>


<div class="row mb-3 mt-3 reg-followup-customer-details" style="display:<?=$is_by_customer_id_checked ? 'none': 'block'?>">
  <div class="col-12 col-sm-6 d-flex align-items-center">
    <input type="text" id="search_text" placeholder="Search by enquiry ID, contact name,  company, email" class="crm-search-input" title="Enter search keyword" value="" onblur='$j(".search_enquiry_btn").trigger("click"); '/>
    <button  name="search_btn"  title="Search" class="crm-search-button search_enquiry_btn"><i class="bi bi-search"></i></button>
     <button style="display:none;"   name="clear_search_btn" value="clear" class="crm-search-button clear_search_btn"><i class="bi bi-x-lg"></i></button>
   </div>

   <div class="col-md-8 col-lg-7 " id="address_list"> </div>

</div>

<div class="row mb-3 mt-3">

    <div class="col-8 col-sm-3 my-2 my-sm-0 " id="reg-followup-customer-number-block" style="display:<?=$is_by_customer_id_checked ? 'block': 'none'?>">
        <input type="text" name="customer_id" id="customer_id" class="form-control crm-search-input"  placeholder="Customer Number" value="<?=set_value('customer_id') ?>"
        onblur="crm.util.validate_input(this, 'customer number')" />
        <?=info_box("info_customer_id", '') ?>
        <div class="clearfix"></div>
        <?=error_box("check_customer_id", form_error('customer_id')) ?>
        <div class="clearfix"></div>
    </div>



    <div class="col-8 col-sm-3 my-2 my-sm-0 reg-followup-customer-details" style="display:<?=$is_by_customer_id_checked ? 'none': 'block'?>">
      <input type="text" id="enquiry_company" name="company"  class="form-control crm-search-input" placeholder="Company Name" value="<?=set_value('company') ?>"
        onblur="crm.util.validate_input(this, 'company')"
      >
      <?=info_box("info_company", '') ?>
      <div class="clearfix"></div>
      <?=error_box("check_company", form_error('company')) ?>
      <div class="clearfix"></div>
    </div>
    <div class="col-8 col-sm-3 my-2 my-sm-0 reg-followup-customer-details" style="display:<?=$is_by_customer_id_checked ? 'none': 'block'?>">
      <input type="text" id="enquiry_contact_name" name="contact_name"  class="form-control crm-search-input " placeholder="Contact Name" value="<?=set_value('contact_name') ?>"
        onblur="crm.util.validate_input(this, 'contact name')"
      >
      <?=info_box("info_contact_name", '') ?>
      <div class="clearfix"></div>
      <?=error_box("check_contact_name", form_error('contact_name')) ?>
      <div class="clearfix"></div>
    </div>
    <div class="col-8 col-sm-3 my-2 my-sm-0 reg-followup-customer-details" style="display:<?=$is_by_customer_id_checked ? 'none': 'block'?>">
      <input type="text" id="enquiry_phone" name="phone"  class="form-control crm-search-input " placeholder="Phone"  value="<?=set_value('phone') ?>"
        onblur="crm.util.validate_input(this, 'phone')"
      >
      <?=info_box("info_phone", '') ?>
      <div class="clearfix"></div>
      <?=error_box("check_phone", form_error('phone')) ?>
      <div class="clearfix"></div>
    </div>
    <div class="col-8 col-sm-3 my-2 my-sm-0 reg-followup-customer-details" style="display:<?=$is_by_customer_id_checked ? 'none': 'block'?>">
      <input type="text" id="enquiry_email" name="email" class="form-control crm-search-input " placeholder="Email" value="<?= /*set_value('email')*/ $unique_email ?>"
        onblur="crm.util.validate_input(this, 'email')"
      >
      <?=info_box("info_email", '') ?>
      <div class="clearfix"></div>
      <?=error_box("check_email", form_error('email')) ?>
      <div class="clearfix"></div>
    </div>

</div>  <!--end of row -->

<div class="row mb-3 mt-3">
  <input type="hidden" name="popular_part_numbers" value="<?=@implode(",", $popular_part_numbers)?>" />
  <input type="hidden" name="reg_followup_vrm" value="<?=$reg_followup_vrm?>" />
  <input type="hidden" name="reg_followup_euro_status" value="<?=$reg_followup_euro_status?>" />
  <input type="hidden" name="reg_followup_make" value="<?=$reg_followup_make?>" />
  <input type="hidden" name="reg_followup_model" value="<?=$reg_followup_model?>" />
  <input type="hidden" name="reg_followup_year" value="<?=$reg_followup_year?>" />



  <div class="col-lg-2 col-sm-4">
    <input onclick="display_input_capture_block(true, 'email')" type="radio" name="reg_followup_action"  value="<?=Vehicle_details::REG_FOLLOWUP_SEND_EMAIL?>"  <?= $is_send_email ? 'checked' : ''?> /> Send Email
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


<div class="row  mb-3"  id="reg-input-capture-block" style="display:<?=$show_enquiry_block ? 'flex': 'none'?>"> <!--   d-flex align-items-center -->

  <div class="col-lg-6 col-sm-6">
    <?= form_textarea( array(
      'name' => 'comments',
          'id'          => 'comments',
        'value'       =>	set_value('comments'),
         'placeholder' => "Enquiry",
         'rows' => 2,
          'class' => "form-control crm-search-input",
          'onblur'=>"crm.util.validate_input(this, 'comments')"
    ));?>
    <?=info_box("info_comments", '') ?>
    <div class="clearfix"></div>
    <?=error_box("check_comments", form_error('comments')) ?>
    <div class="clearfix"></div>

  </div>

  <div class="col-lg-3 col-sm-3" id="email-template-col" style="display: <?= $is_send_email ? 'block' : 'none'?>;">

    <select  name="message_template_id_email" id= "message_template_id_email"  class="form-select crm-search-input my-2 my-sm-0" aria-label="" >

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

    <?=info_box("info_message_template_id_email", '') ?>
    <div class="clearfix"></div>
    <?=error_box("check_message_template_id_email", form_error('message_template_id_email')) ?>
    <div class="clearfix"></div>
</div>

<div class="col-lg-3 col-sm-3" id="mms-template-col" style="display:<?= $is_send_mms ? 'block' : 'none'?>;">


  <select  name="message_template_id_mms" id= "message_template_id_mms"  class="form-select crm-search-input my-2 my-sm-0" aria-label="" >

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

  <?=info_box("info_message_template_id_mms", '') ?>
  <div class="clearfix"></div>
  <?=error_box("check_message_template_id_mms", form_error('message_template_id_mms')) ?>
  <div class="clearfix"></div>
</div>

<div class="col-lg-3 col-sm-3" id="whatsapp-template-col" style="display:<?= $is_send_whatsapp ? 'block' : 'none'?>;">


  <select  name="message_template_id_whatsapp" id= "message_template_id_whatsapp"  class="form-select crm-search-input my-2 my-sm-0" aria-label="" >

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

  <?=info_box("info_message_template_id_whatsapp", '') ?>
  <div class="clearfix"></div>
  <?=error_box("check_message_template_id_whatsapp", form_error('message_template_id_whatsapp')) ?>
  <div class="clearfix"></div>
</div>


<div class="col-lg-3 col-sm-3">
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

  <div  class="mt-3 ">
    <input type="checkbox" name="all_products" id="all_products" onclick="click_reg_followup_btn()" value="1"  <?=  $all_products?  'checked' : '' ?> /> All Products

    <?=info_box("info_all_products", '') ?>
    <div class="clearfix"></div>
  </div>

</div>

</div> <!--end of row -->

<div class="row  mb-3 mt-3">
  <div class="col-lg-12 col-sm-2 text-end">
       <button  name="reg_followup" value="reg_followup" class="btn btn-outline-primary reg_followup my-2 my-sm-0"><i class="bi bi-arrow-right"></i></button>
  </div>
</div> <!--end of row -->
