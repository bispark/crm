<?php
/*
 * Created on May 30, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>


<script >
	var text_rules = "<?= $this->config->item('note_text_rules'); ?>";
  var callback_result_text_rules = "<?= $this->config->item('note_callback_result_text_rules'); ?>";
  var callback_result_tag_rules = "<?= $this->config->item('note_callback_result_tag_rules'); ?>";


</script>

<?php
$callback_required = $edit_action && ($note->callback_required == VALUE_YES)? true: false;
$callback_result = $edit_action && ($note->callback_result == VALUE_YES)? true: false;
$welcome_call = $edit_action && ($note->welcome_call == VALUE_YES)? true: false;
$lapsed_call = $edit_action && ($note->lapsed_call == VALUE_YES)? true: false;
 ?>

<div class="modal fade modal-lg edit_dlg " id="crm_dlg" tabindex="-1">
  <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><?=$edit_action? "Edit" : "Add"?> Note</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">


        <div class="row mb-3">
          <label for="text" class="col-md-4 col-lg-3 col-form-label">Note Text: <span class="crm-required">*</span></label>
          <div class="col-md-8 col-lg-9">
            <?= form_textarea( array(
              'name' => 'text',
                  'id'          => 'text',
                'value'       =>	$edit_action ? $note->text : '',
                  'rows'        => '3',
                  'cols'        => '10',
                  'class' => "form-control",
                  'onblur'=>"crm.util.validate_input(this, 'text')"
            ));?>

            <?=info_box("info_text", 'Max. 200 characters.') ?>
            <div class="clearfix"></div>
            <?=error_box("check_text", form_error('text')) ?>
            <div class="clearfix"></div>
          </div>
       </div>


       <div class="row mb-3">

         <label for="text" class="col-md-4 col-lg-3 col-form-label"></label>


         <div class="col-md-4 col-lg-5">

           <input type="checkbox" name="callback_required"  value="1" <?= $callback_required?  'checked' : ''?>  /> Call back required

           <?=info_box("info_callback_required", '') ?>
           <div class="clearfix"></div>

         </div>



         <div class="col-md-4 col-lg-4">

           <input type="checkbox" name="welcome_call"  value="1" <?= $welcome_call?  'checked' : ''?>  /> Welcome call

           <?=info_box("info_welcome_call", '') ?>
           <div class="clearfix"></div>

         </div>
      </div>


     <div class="row mb-3 ">

       <label for="text" class="col-md-4 col-lg-3 col-form-label"></label>

       <div class="col-md-4 col-lg-5">

         <input type="checkbox" name="callback_result" id="callback_result"  onclick='toggleCBResultTextArea()' value="1" <?= $callback_result?  'checked' : ''?>  /> Call back result

         <?=info_box("info_callback_result", '') ?>
         <div class="clearfix"></div>

       </div>

       <div class="col-md-4 col-lg-4">

         <input type="checkbox" name="lapsed_call"  value="1" <?= $lapsed_call?  'checked' : ''?>  /> Lapsed call

         <?=info_box("info_lapsed_call", '') ?>
         <div class="clearfix"></div>

       </div>
    </div>



  <div class="row mb-3 callback_result_text_row"  style="display:<?=$callback_result == VALUE_YES? 'flex!important': 'none'?>;" >
    <label for="callback_result_text"  class="col-md-4 col-lg-3 col-form-label">Call Back Result Text: <span class="crm-required">*</span></label>

    <div class="col-md-8 col-lg-9">
        <?= form_textarea( array(
          'name' => 'callback_result_text',
              'id'          => 'callback_result_text',
            'value'       =>	$edit_action ? $note->callback_result_text : '',
              'rows'        => '3',
              'cols'        => '10',
              'class' => "form-control",
              'onblur'=>"crm.util.validate_input(this, 'text')"
        ));?>

        <?=info_box("info_callback_result_text", 'Max. 200 characters.') ?>
        <div class="clearfix"></div>
        <?=error_box("check_callback_result_text", form_error('callback_result_text')) ?>
        <div class="clearfix"></div>
      </div>

   </div>

   <div class="row mb-3 callback_result_text_row"  style="display:<?=$callback_result == VALUE_YES? 'flex!important': 'none'?>;">
     <label for="callback_result_tag" class="col-md-4 col-lg-3 col-form-label">Call Back Result Tag: <span class="crm-required"></span></label>
     <div class="col-md-8 col-lg-9">

       <?php $selected_callback_result_tag = $note ? $note->callback_result_tag : ''; ?>

       <select name="callback_result_tag" id= "callback_result_tag"  class="form-select" aria-label="" >
         <?php foreach ($callback_result_tags as $name): ?>
           <option  value="<?=$name?>" <?=$selected_callback_result_tag == $name ? "selected" : ""?>><?=$name?></option>
         <?php endforeach; ?>


       </select>
       <?=info_box("info_callback_result_tag", '') ?>
       <div class="clearfix"></div>
       <?=error_box("check_callback_result_tag", form_error('callback_result_tag')) ?>
       <div class="clearfix"></div>
     </div>
  </div>





        <div class="modal-footer">


          <input type="button" name="update" id="update_dlg_btn_<?=$customer_id?>_<?=$edit_action ? $note->id : '' ?>" value="Save" class="btn btn-primary update_dlg_btn" /> &nbsp;
          <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</div>

<script >

function toggleCBResultTextArea() {
  var callback_result_cbx = document.getElementById("callback_result");
  var display = callback_result_cbx.checked ? "flex" : "none";

  const callback_result_text_rows = document.getElementsByClassName("callback_result_text_row");
  for (let i = 0; i < callback_result_text_rows.length; i++) {
    callback_result_text_rows[i].style.display = display;
  }

}

</script>
