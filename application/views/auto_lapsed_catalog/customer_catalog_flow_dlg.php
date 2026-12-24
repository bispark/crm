<?php
/*
 * Created on March 17, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>

<script >
  var catalog_flow_id_rules = "<?= $this->config->item('auto_lapsed_catalog_flow_id_rules'); ?>";
  var catalog_flow_template_id_rules = "<?= $this->config->item('auto_lapsed_catalog_flow_template_id_rules'); ?>";
  var catalog_flow_schedule_date_rules = "<?= $this->config->item('auto_lapsed_catalog_flow_schedule_date_rules'); ?>";

</script>

<?php
$next_template_suggestion_label = "Suggested next template";
$next_template_suggestion ="";

 if(isset($next_catalog_flow_template) && !is_null($next_catalog_flow_template)) {
   $next_template_suggestion =  "$next_template_suggestion_label: <br>".$next_catalog_flow_template->catalog_flow_name." ~ [".$next_catalog_flow_template->priority."] ". $next_catalog_flow_template->template_name;
 }

 $next_schedule_date_suggestion_label ="Suggested next schedule date";
 $next_schedule_date_suggestion ="";

 if(isset($next_schedule_ts) && $next_schedule_ts > 0) {
   $next_schedule_date_suggestion =  "$next_schedule_date_suggestion_label: ".date('d/m/Y', $next_schedule_ts);
 }
?>





<div class="modal fade edit_dlg modal-lg" id="crm_dlg" tabindex="-1">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Customer Catalogue Flow </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">


         <div class="row mb-3">
           <label for="catalog_flow_id" class="col-md-4 col-lg-3 col-form-label">Catalogue Flow: <span class="crm-required">*</span></label>
           <div class="col-md-8 col-lg-9">



             <select name="catalog_flow_id" id= "catalog_flow_id"  class="form-select" aria-label=""
             onblur="crm.util.validate_input(this, 'catalogue flow')"
             >
               <?php /* <option  value="" ></option> */ ?>
               <?php foreach ($catalog_flows as $catalog_flow): ?>
                 <option  value="<?=$catalog_flow->id?>" <?=$selected_catalog_flow_id == $catalog_flow->id ? "selected" : ""?>><?=ucwords_null($catalog_flow->name)?></option>
               <?php endforeach; ?>


             </select>
             <?=info_box("info_catalog_flow_id", '') ?>
             <div class="clearfix"></div>
             <?=error_box("check_catalog_flow_id", form_error('catalog_flow_id')) ?>
             <div class="clearfix"></div>
           </div>
        </div>

        <div class="row mb-3" id="catalog_flow_templates_block" style="display: <?=$selected_catalog_flow_id? 'flex' : 'none'; ?>">
          <label for="catalog_flow_template_id" class="col-md-4 col-lg-3 col-form-label">Catalogue Template: <span class="crm-required">*</span></label>
          <div class="col-md-8 col-lg-9">

            <?php $selected_catalog_flow_template_id = $customer?   $customer->catalog_flow_template_id : ''; ?>


            <select  name="catalog_flow_template_id" id= "catalog_flow_template_id"  class="form-select" aria-label=""

             onblur="crm.util.validate_input(this, 'catalogue flow catalogue template')"
            >
              <option  value="" ></option>
            <?php foreach ($catalog_flows as $catalog_flow): ?>
              <?php $display_style = $selected_catalog_flow_id == $catalog_flow->id ? "block" : "none"; ?>

                <?php foreach ($catalog_flow->templates as $catalog_flow_template): ?>
                  <?php $is_checked = false;
                  if($selected_catalog_flow_template_id) {
                    $is_checked = $selected_catalog_flow_template_id == $catalog_flow_template->id;
                  }
                  else if($next_catalog_flow_template) {
                    $is_checked = $next_catalog_flow_template->id == $catalog_flow_template->id;
                  }
                  ?>
                  <option class="catalog_flow_template_select_block catalog_flow_template_select_block_<?=$catalog_flow->id?>" style="display: <?=$display_style?>" value="<?=$catalog_flow_template->id?>" <?=$is_checked ? "selected" : ""?>>[<?=$catalog_flow_template->priority?>]&nbsp;<?=ucwords_null($catalog_flow_template->template_name)?> (Vehicle: <?=get_vehicle_make_label($catalog_flow_template->template_vehicle_make_id)?>) </option>
                <?php endforeach; ?>

            <?php endforeach; ?>

              </select>


            <?=info_box("info_catalog_flow_template_id", '') ?>
            <div class="clearfix"></div>
            <?=error_box("check_catalog_flow_template_id", form_error('catalog_flow_template_id')) ?>
            <div class="clearfix"></div>
          </div>
       </div>

       <?php if($is_bulk_update || ($next_template_suggestion && !$is_bulk_update)): ?>

       <div class="row mb-3">
         <label for="use_suggested_catalog_flow_template" class="col-md-4 col-lg-3 col-form-label">&nbsp;</label>
         <div class="col-md-8 col-lg-9">
           <input type="checkbox" name="use_suggested_catalog_flow_template" id="use_suggested_catalog_flow_template"  value="1"  /> Use suggested catalogue template.<br>

           <?=info_box("info_use_suggested_catalog_flow_template", $next_template_suggestion) ?>
           <div class="clearfix"></div>

         </div>
      </div>
    <?php endif; ?>




       <?php
       $catalog_flow_schedule_date = "";
       if($customer && $customer->catalog_flow_schedule_date) {
         $catalog_flow_schedule_date = get_date_formatted_ymd($customer->catalog_flow_schedule_date);
       }
       else if(isset($next_schedule_ts) && $next_schedule_ts > 0){
         $catalog_flow_schedule_date = date('Y-m-d', $next_schedule_ts);
       }
       ?>

       <div class="row mb-3">
         <label for="catalog_flow_schedule_date" class="col-md-4 col-lg-3 col-form-label">Schedule Date: <span class="crm-required">*</span></label>
         <div class="col-md-8 col-lg-9">
           <input type="date" name="catalog_flow_schedule_date" id="catalog_flow_schedule_date" class="form-control"  value="<?=set_value('catalog_flow_schedule_date', $catalog_flow_schedule_date)?>"
             onblur="crm.util.validate_input(this, 'catalogue flow schedule date')"
           />
           <?=info_box("info_catalog_flow_schedule_date", '') ?>
           <div class="clearfix"></div>
           <?=error_box("check_catalog_flow_schedule_date", form_error('catalog_flow_schedule_date')) ?>
           <div class="clearfix"></div>
         </div>
      </div>

      <?php if($is_bulk_update || ($next_schedule_date_suggestion && !$is_bulk_update)): ?>

      <div class="row mb-3">
        <label for="use_suggested_schedule_date" class="col-md-4 col-lg-3 col-form-label">&nbsp;</label>
        <div class="col-md-8 col-lg-9">
          <input type="checkbox" name="use_suggested_schedule_date" id="use_suggested_schedule_date"  value="1"  /> Use suggested schedule date.<br>

          <?=info_box("info_use_suggested_schedule_date", $next_schedule_date_suggestion) ?>
          <div class="clearfix"></div>

        </div>
     </div>
   <?php endif; ?>



        <div class="modal-footer">
          <input type="button" name="update" data-customer_id="<?=$customer_id?>" value="Save" class="btn btn-primary update_customer_catalog_flow_btn" /> &nbsp;
          <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</div>
