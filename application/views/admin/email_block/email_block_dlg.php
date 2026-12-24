<?php
/*
 * Created on November 29, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>


<script >
	var name_rules ="<?= $edit_action ? $this->config->item('email_block_name_edit_rules') : $this->config->item('email_block_name_rules'); ?>";
  var url_rules = "<?= $this->config->item('email_block_url_rules'); ?>";
  var image_width_rules = "<?= $this->config->item('email_block_image_width_rules'); ?>";

</script>
<?php

$img_width =  $this->config->item('email_block_image_width');
$img_height = $this->config->item("email_block_image_height");

if($email_block && $email_block->image_width > 0) {
  $img_width = $email_block->image_width;
}
 ?>



<div class="modal fade modal-xl edit_dlg" id="crm_dlg" tabindex="-1">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><?=$email_block? "Edit" : "Add"?> Email Block</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">

          <div class="row mb-3">
            <label for="name" class="col-md-4 col-lg-3 col-form-label">Name: <span class="crm-required">*</span></label>
            <div class="col-7 col-lg-4">
              <input type="text" name="name" id="name" class="form-control"  value="<?=set_value('name', $email_block ? $email_block->name : '')?>"
                onblur="crm.util.validate_input(this, 'name', null,{current_name: $j('input#current_name').val()})"
              />
              <?=info_box("info_name", '') ?>
              <div class="clearfix"></div>
              <?=error_box("check_name", form_error('name')) ?>
              <div class="clearfix"></div>
            </div>
         </div>

         <div class="row mb-3">
           <label for="url" class="col-md-4 col-lg-3 col-form-label">URL: </label>
           <div class="col-md-8 col-lg-9">
             <input type="text" name="url" id="url" class="form-control"  value="<?=set_value('url', $email_block ? $email_block->url : '')?>"
               onblur="crm.util.validate_input(this, 'url')"
             />
             <?=info_box("info_url", 'Images in email are linked to this URL.') ?>
             <div class="clearfix"></div>
             <?=error_box("check_url", form_error('url')) ?>
             <div class="clearfix"></div>
           </div>
        </div>


        <div class="row mb-3">
          <label for="image_width" class="col-md-4 col-lg-3 col-form-label">Image Width: <span class="crm-required">*</span></label>
          <div class="col-7 col-lg-4">
            <input type="text" onchange="return set_upload_instruction()" name="image_width" id="image_width" class="form-control"  value="<?=set_value('image_width', $img_width)?>"
              onblur="crm.util.validate_input(this, 'image width')"
            />
            <?=info_box("info_image_width", '') ?>
            <div class="clearfix"></div>
            <?=error_box("check_image_width", form_error('image_width')) ?>
            <div class="clearfix"></div>
          </div>
       </div>

       <div class="row mb-3">
         <label for="fit_to_device_width" class="col-md-4 col-lg-3 col-form-label">&nbsp;</label>
         <div class="col-md-8 col-lg-4">
           <input  type="checkbox" name="fit_to_device_width" id="fit_to_device_width"   value="1"   <?=$email_block && $email_block->fit_to_device_width == VALUE_YES  ? 'checked': '' ?>  /> Image as wide as device screen in vertical layouts
           <?=info_box("info_fit_to_device_width", 'Select to apply image width matching device width in  mobile screens. Applicable to vertical {{...}} layouts only.') ?>
           <div class="clearfix"></div>
           <?=error_box("check_fit_to_device_width", form_error('fit_to_device_width')) ?>
           <div class="clearfix"></div>
         </div>
       </div>

     <div class="row mb-3">
       <label for="email_block_image" class="col-md-4 col-lg-3 col-form-label">Email Block Image:</label>
       <div class="col-md-8 col-lg-9">


         <img style="width:<?=$img_width?>px; "
         src="<?=get_email_block_image_url_for_email_block($edit_action ? $email_block: null)?>" alt="email_block image" ><br>
         <input  name="email_block_image" id="email_block_image"  type="file" accept="image/gif, image/jpeg,image/png" />
         <?=info_box("info_email_block_image", '') ?>
         <div class="help-block" id="image_uplod_help_block"><?=get_valid_image_instruction($img_width,$img_height)?></div>


       </div>
     </div>

     <div class="row mb-3">

       <label for="alignment" class="col-md-4 col-lg-3 col-form-label">Alignment:</label>
       <div class="col-md-8 col-lg-9">

         <div class="btn-group " role="group" aria-label="Basic radio toggle button group">
           <input type="radio" class="btn-check" name="alignment" value="left" id="btnradio_left" autocomplete="off" <?= !$email_block || $email_block->alignment == 'left'?  'checked' : ''?>>
           <label class="btn btn-outline-primary" for="btnradio_left">Left</label>


           <input type="radio" class="btn-check" name="alignment"  value="center" id="btnradio_center" autocomplete="off" <?= $email_block && $email_block->alignment == 'center' ?  'checked' : ''?>>
           <label class="btn btn-outline-primary" for="btnradio_center">Center</label>

           <input type="radio" class="btn-check" name="alignment"  value="right" id="btnradio_right" autocomplete="off" <?= $email_block && $email_block->alignment == 'right' ?  'checked' : ''?>>
           <label class="btn btn-outline-primary" for="btnradio_right">Right</label>

         </div>
           <div class="crm-field-info-text mt-1" id="info_alignment">Alignments applied to  horizontal [[...]] template layouts only.</div>
         <div class="clearfix"></div>
       </div>

    </div>






        <div class="modal-footer">

          <input type="hidden"  name="current_name" id="current_name" value="<?=$edit_action ? $email_block->name : ''?>" />

          <input type="button" name="update" id="update_dlg_btn_<?=$edit_action ? $email_block->id : '' ?>" value="Save" class="btn btn-primary update_dlg_btn" /> &nbsp;
          <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
function set_upload_instruction() {

  let image_width_bx = document.getElementById('image_width');

  if(image_width_bx) {
    let image_uplod_help_block = document.getElementById('image_uplod_help_block');
    if(image_uplod_help_block) {
      let help_text = image_uplod_help_block.innerHTML;
      let posn  = help_text.indexOf("Preferred");
      let phrase = help_text.substring(posn);
      let new_phrase = "Preferred image dimensions, "+image_width_bx.value+" px X any px";
      image_uplod_help_block.innerHTML = help_text.replace(phrase, new_phrase);
    }
  }
}



</script>
