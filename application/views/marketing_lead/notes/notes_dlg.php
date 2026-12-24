<?php
/*
 * Created on January 24, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>


<script >
	var text_rules = "<?= $this->config->item('marketing_lead_note_text_rules'); ?>";
  var callback_result_text_rules = "<?= $this->config->item('marketing_lead_note_callback_result_text_rules'); ?>";
  var callback_result_tag_rules = "<?= $this->config->item('marketing_lead_note_callback_result_tag_rules'); ?>";



</script>

<?php
$callback_required = $edit_action && ($marketing_lead_note->callback_required == VALUE_YES)? true: false;


$callback_result = $edit_action && ($marketing_lead_note->callback_result == VALUE_YES)? true: false;


 ?>

<div class="modal fade  edit_dlg " id="crm_dlg" tabindex="-1">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><?=$edit_action? "Edit" : "Add"?> Marketing Lead Note</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">


        <div class="row mb-3">
            <label for="text" class="form-label">Note Text: <span class="crm-required">*</span></label>
            <div class="">
              <?= form_textarea( array(
                'name' => 'text',
                    'id'          => 'text',
                  'value'       =>	$edit_action ? $marketing_lead_note->text : '',
                    'rows'        => '3',
                    'cols'        => '12',
                    'class' => "form-control",
                    'onblur'=>"crm.util.validate_input(this, 'text')"
              ));?>

              <?=info_box("info_text", 'Max. 2000 characters.') ?>
              <div class="clearfix"></div>
              <?=error_box("check_text", form_error('text')) ?>
              <div class="clearfix"></div>
            </div>

       </div>


       <div class="row mb-3">
                   <div  class="mb-3 ">
                     <input type="checkbox" name="callback_required"  value="1" <?= $callback_required?  'checked' : ''?>  /> Call back required

                     <?=info_box("info_callback_required", '') ?>
                     <div class="clearfix"></div>
                   </div>

                   <div  class="mb-3" >
                     <input type="checkbox" name="callback_result" id="callback_result"  onclick='toggleCBResultTextArea("callback_result")' value="1" <?= $callback_result?  'checked' : ''?>  /> Call back result

                     <?=info_box("info_callback_result", '') ?>
                     <div class="clearfix"></div>
                   </div>

                   <div class="mb-3 callback_result_text_row"  style="display:<?=$callback_result == VALUE_YES? 'block': 'none'?>;">
                     <label for="callback_result_text"  class="form-label">Call Back Result Text: <span class="crm-required">*</span></label>

                         <?= form_textarea( array(
                           'name' => 'callback_result_text',
                               'id'          => 'callback_result_text',
                             'value'       =>	$edit_action ? $marketing_lead_note->callback_result_text : '',
                               'rows'        => '3',
                               'cols'        => '5',
                               'class' => "form-control",
                               'onblur'=>"crm.util.validate_input(this, 'text')"
                         ));?>

                         <?=info_box("info_callback_result_text", 'Max. 200 characters.') ?>
                         <div class="clearfix"></div>
                         <?=error_box("check_callback_result_text", form_error('callback_result_text')) ?>
                         <div class="clearfix"></div>
                   </div>

                   <div class="mb-3 callback_result_text_row" style="display:<?=$callback_result == VALUE_YES? 'block': 'none'?>;">
                     <label for="callback_result_tag" class="form-label">Call Back Result Tag: <span class="crm-required"></span></label>

                       <?php $selected_callback_result_tag = $marketing_lead_note ? $marketing_lead_note->callback_result_tag : ''; ?>

                       <select name="callback_result_tag" id= "callback_result_tag"  class="form-select" aria-label="" >
                         <?php foreach ($callback_result_tags as $name): ?>
                           <option  value="<?=$name?>" <?=$selected_callback_result_tag == $name ? "selected" : ""?>><?=$name?></option>
                         <?php endforeach; ?>
                       </select>
                       <?=info_box("info_callback_result_tag", '') ?>
                       <div class="clearfix"></div>
                       <?=error_box("check_callback_result_tag", form_error('callback_result_tag')) ?>
                       <div class="clearfix"></div>

                  </div> <!--end of tags -->



      </div>


        <div class="modal-footer">


          <input type="button" name="update"  data-marketing_lead_id="<?=$marketing_lead_id?>"  data-note_id="<?=!is_null($marketing_lead_note) ? $marketing_lead_note->id : ''?>" value="Save" class="btn btn-primary update_marketing_lead_note_dlg_btn" /> &nbsp;
          <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</div>

<script >

function toggleCBResultTextArea(callback_result_name) {
  var callback_result_cbx = document.getElementById(callback_result_name);
  var display = callback_result_cbx.checked ? "block" : "none";

  const callback_result_text_rows = document.getElementsByClassName(callback_result_name+"_text_row");
  for (let i = 0; i < callback_result_text_rows.length; i++) {
    callback_result_text_rows[i].style.display = display;
  }

}

</script>
