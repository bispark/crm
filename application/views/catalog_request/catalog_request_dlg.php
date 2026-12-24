<?php
/*
 * Created on July 11, 2025
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>
  <script >

  var cemc_id_rules = "<?= $this->config->item('catalog_request_cemc_id_rules'); ?>";
  var name_prefix_rules = "<?= $this->config->item('catalog_request_name_prefix_rules'); ?>";
 	var first_name_rules = "<?= $this->config->item('catalog_request_first_name_rules'); ?>";
 	var last_name_rules = "<?= $this->config->item('catalog_request_last_name_rules'); ?>";
  var address1_rules = "<?= $this->config->item('catalog_request_address1_rules'); ?>";
  var address2_rules = "<?= $this->config->item('catalog_request_address2_rules'); ?>";

  var company_rules = "<?= $this->config->item('catalog_request_company_rules'); ?>";
  var city_rules = "<?= $this->config->item('catalog_request_city_rules'); ?>";
  var state_rules = "<?= $this->config->item('catalog_request_state_rules'); ?>";
  var postcode_rules = "<?= $this->config->item('catalog_request_postcode_rules'); ?>";
  var country_rules = "<?= $this->config->item('catalog_request_country_rules'); ?>";

  var template_id_rules = "<?= $this->config->item('catalog_request_template_id_rules'); ?>";
  var reason_rules = "<?= $this->config->item('catalog_request_reason_rules'); ?>";
  var internal_reference_rules = "<?= $this->config->item('catalog_request_internal_reference_rules'); ?>";

  var phone_rules = "<?= $this->config->item('catalog_request_phone_rules'); ?>";


  var cemc_ids_rules = "<?= $this->config->item('catalog_request_multiple_cemc_id_rules'); ?>";

  <?php if($load_customer_details): ?>
    $j('#crm_dlg').on('shown.bs.modal', function () {

      if($j('#cemc_id').val()) {
        $j('#cemc_id').trigger('blur');
      }

    });
  <?php endif;?>

  var $j = jQuery.noConflict();
  $j(document).ready(function() {
    $j('#template_id').multiselect({
        nonSelectedText: 'Select',
        disableIfEmpty: true,
       maxHeight: 200
    });

});



 </script>




 <div class="modal fade edit_dlg modal-lg" id="crm_dlg" tabindex="-1">
   <div class="modal-dialog">
       <div class="modal-content">
         <div class="modal-header">
           <h5 class="modal-title"><?= $catalog_request ? "Edit " : "Add " ?>Catalogue Request</h5>

           <?php if(!$catalog_request): ?>
         		<div class="btn-group ms-5" role="group" aria-label="Basic radio toggle button group">
         				<input type="radio" class="btn-check edit_single_catalog_request_btn" name="catalog_request_type" value="1" id="radio1" autocomplete="off"
         					 <?= $is_single_catalog_request_type_tab?  'checked' : ''?>>
         				<label class="btn btn-outline-primary" for="radio1">Single</label>


         				<input type="radio" class="btn-check edit_multiple_catalog_request_btn" name="catalog_request_type"   value="2" id="radio2" autocomplete="off"
         				 <?= !$is_single_catalog_request_type_tab?  'checked' : ''?>>
         				<label class="btn btn-outline-primary" for="radio2">Multiple</label>
         		</div>
          <?php endif; ?>

           <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">
           <?= $catalog_request_block?>



       </div>
     </div>
   </div>
 </div>
