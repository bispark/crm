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

  var welcome_call_result_text_rules = "<?= $this->config->item('note_callback_result_text_rules'); ?>";
  var welcome_call_result_tag_rules = "<?= $this->config->item('note_callback_result_tag_rules'); ?>";

  var lapsed_call_result_text_rules = "<?= $this->config->item('note_callback_result_text_rules'); ?>";
  var lapsed_call_result_tag_rules = "<?= $this->config->item('note_callback_result_tag_rules'); ?>";


  var marketing_call_result_text_rules = "<?= $this->config->item('note_callback_result_text_rules'); ?>";
  var marketing_call_result_tag_rules = "<?= $this->config->item('note_callback_result_tag_rules'); ?>";

  var cloudtalk_call_result_text_rules = "<?= $this->config->item('note_callback_result_text_rules'); ?>";
  var cloudtalk_call_result_tag_rules = "<?= $this->config->item('note_callback_result_tag_rules'); ?>";



</script>

<?php
$callback_required = $edit_action && ($note->callback_required == VALUE_YES)? true: false;
$callback_completed = $edit_action && ($note->callback_completed == VALUE_YES)? true: false;
$welcome_call = $edit_action && ($note->welcome_call == VALUE_YES)? true: false;
$lapsed_call = $edit_action && ($note->lapsed_call == VALUE_YES)? true: false;
$marketing_call = $edit_action && ($note->marketing_call == VALUE_YES)? true: false;
$cloudtalk_call = $edit_action && ($note->cloudtalk_call == VALUE_YES)? true: false;


$callback_result = $edit_action && ($note->callback_result == VALUE_YES)? true: false;
$is_having_callback_result_text = $edit_action && $note->callback_result_text;

$welcome_call_result = $edit_action && ($note->welcome_call_result == VALUE_YES)? true: false;
$lapsed_call_result = $edit_action && ($note->lapsed_call_result == VALUE_YES)? true: false;
$marketing_call_result = $edit_action && ($note->marketing_call_result == VALUE_YES)? true: false;
$cloudtalk_call_result = $edit_action && ($note->cloudtalk_call_result == VALUE_YES)? true: false;

 ?>

<div class="modal fade modal-lg edit_dlg " id="crm_dlg" tabindex="-1">
  <div class="modal-dialog modal-fullscreen">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><?=$edit_action? "Edit" : "Add"?> Note</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">


        <div class="row g-3 mb-3">
          <div class="col-12">
            <label for="text" class="form-label">Note Text: <span class="crm-required">*</span></label>
            <div class="col-12 col-sm-12">
              <?= form_textarea( array(
                'name' => 'text',
                    'id'          => 'text',
                  'value'       =>	 set_value('text', $edit_action ? $note->text : ''), // $edit_action ? $note->text : '',
                    'rows'        => '3',
                    'cols'        => '10',
                    'class' => "form-control",
                    'onblur'=>"crm.util.validate_input(this, 'text')"
              ));?>

              <?=info_box("info_text", 'Max. 2000 characters.'.$last_modified_label) ?>
              <div class="clearfix"></div>
              <?=error_box("check_text", form_error('text')) ?>
              <div class="clearfix"></div>
            </div>
        </div> <!-- end of col -->
       </div>


       <div class="row  g-3 ">
         <div class="col-12">
             <div class="row">

               <div class="col-12 col-sm-2">
                 <div class="p-3 border rounded bg-light">
                   <div  class="mb-3 ">
                     <input type="checkbox" name="callback_required" id= "callback_required" value="1"  <?=set_checkbox('callback_required',1, $callback_required)?>   /> Call back required

                     <?=info_box("info_callback_required", '') ?>
                     <div class="clearfix"></div>
                   </div>

                   <div  class="mb-3 ">
                     <input type="checkbox" name="callback_completed" id= "callback_completed" value="1" onclick='selectCBResultCB("callback_result")'  <?=set_checkbox('callback_completed',1, $callback_completed)?>   /> Call back completed

                     <?=info_box("info_callback_completed", '') ?>
                     <div class="clearfix"></div>
                   </div>

                   <?php $check_callback_result =  $callback_completed || $is_having_callback_result_text ?>
                   <?php $display_callback_result_block =  $check_callback_result; ?>

                   <div  class="mb-3 fw-bold" id="mandatory_callback_result_instruction" style="display:<?=$display_callback_result_block ? 'block' : 'none'?>">
                     Input call back result when the call back is completed.
                   </div>

                   <div  class="mb-3" >
                     <input type="checkbox" name="callback_result" id="callback_result"  onclick='toggleCBResultTextArea("callback_result")' value="1" <?=set_checkbox('callback_result',1, $check_callback_result)?>  /> Call back result

                     <?=info_box("info_callback_result", '') ?>
                     <div class="clearfix"></div>
                   </div>



                   <div class="mb-3 callback_result_text_row"  style="display:<?=$display_callback_result_block? 'block': 'none'?>;">
                     <label for="callback_result_text"  class="form-label">Call Back Result Text: <span class="crm-required">*</span></label>

                         <?= form_textarea( array(
                           'name' => 'callback_result_text',
                               'id'          => 'callback_result_text',
                             'value'       =>	set_value('callback_result_text', $edit_action ? $note->callback_result_text : ''),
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

                   <div class="mb-3 callback_result_text_row" style="display:<?=$callback_result == VALUE_YES? 'block': 'none'?>;">
                     <label for="callback_result_tag" class="form-label">Call Back Result Tag: <span class="crm-required"></span></label>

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

                  </div> <!--end of tags -->
                </div> <!--end of gutter -->

               </div> <!-- end of col -->


               <div class="col-12 col-sm-3">
                 <div class="p-3 border rounded bg-light">

                   <div  class="mb-3">
                     <input type="checkbox" name="welcome_call" id="welcome_call" value="1"  <?=set_checkbox('welcome_call',1, $welcome_call)?> /> Welcome call

                     <?=info_box("info_welcome_call", '') ?>
                     <div class="clearfix"></div>
                   </div>
                   <div  class="mb-3 ">
                     <input type="checkbox" name="welcome_call_result" id="welcome_call_result"  onclick='toggleCBResultTextArea("welcome_call_result")' value="1" <?=set_checkbox('welcome_call_result',1, $welcome_call_result)?>  /> Welcome call result

                     <?=info_box("info_welcome_call_result", '') ?>
                     <div class="clearfix"></div>
                   </div>

                   <div class="mb-3 welcome_call_result_text_row" style="display:<?=$welcome_call_result == VALUE_YES? 'block': 'none'?>;">
                     <label for="welcome_call_result_text"  class="form-label">Welcome Call Result Text: <span class="crm-required">*</span></label>

                         <?= form_textarea( array(
                           'name' => 'welcome_call_result_text',
                               'id'          => 'welcome_call_result_text',
                             'value'       =>	set_value('welcome_call_result_text',  $edit_action ? $note->welcome_call_result_text : ''),
                               'rows'        => '3',
                               'cols'        => '10',
                               'class' => "form-control",
                               'onblur'=>"crm.util.validate_input(this, 'text')"
                         ));?>

                         <?=info_box("info_welcome_call_result_text", 'Max. 200 characters.') ?>
                         <div class="clearfix"></div>
                         <?=error_box("check_welcome_call_result_text", form_error('welcome_call_result_text')) ?>
                         <div class="clearfix"></div>
                   </div>

                   <div class="mb-3 welcome_call_result_text_row" style="display:<?=$welcome_call_result == VALUE_YES? 'block': 'none'?>;">
                     <label for="welcome_call_result_tag" class="form-label">Welcome Call Result Tag: <span class="crm-required"></span></label>

                       <?php $selected_welcome_call_result_tag = $note ? $note->welcome_call_result_tag : ''; ?>

                       <select name="welcome_call_result_tag" id= "welcome_call_result_tag"  class="form-select" aria-label="" >
                         <?php foreach ($callback_result_tags as $name): ?>
                           <option  value="<?=$name?>" <?=$selected_welcome_call_result_tag == $name ? "selected" : ""?>><?=$name?></option>
                         <?php endforeach; ?>
                       </select>
                       <?=info_box("info_welcome_call_result_tag", '') ?>
                       <div class="clearfix"></div>
                       <?=error_box("check_welcome_call_result_tag", form_error('welcome_call_result_tag')) ?>
                       <div class="clearfix"></div>

                  </div> <!--end of tags -->
                </div> <!--end of gutter -->
               </div>  <!-- end of col -->

               <div class="col-12 col-sm-2">

                 <div class="p-3 border rounded bg-light">
                   <div  class="mb-3">
                     <input type="checkbox" name="lapsed_call"  id="lapsed_call" value="1"  <?=set_checkbox('lapsed_call',1, $lapsed_call)?> /> Lapsed call

                     <?=info_box("info_lapsed_call", '') ?>
                     <div class="clearfix"></div>
                  </div>
                  <div  class="mb-3" >
                    <input type="checkbox" name="lapsed_call_result" id="lapsed_call_result"  onclick='toggleCBResultTextArea("lapsed_call_result")' value="1"  <?=set_checkbox('lapsed_call_result',1, $lapsed_call_result)?>  /> Lapsed call result

                    <?=info_box("info_lapsed_call_result", '') ?>
                    <div class="clearfix"></div>
                  </div>

                  <div class="mb-3 lapsed_call_result_text_row" style="display:<?=$lapsed_call_result == VALUE_YES? 'block': 'none'?>;">
                    <label for="lapsed_call_result_text"  class="form-label">Lapsed Call Result Text: <span class="crm-required">*</span></label>

                        <?= form_textarea( array(
                          'name' => 'lapsed_call_result_text',
                              'id'          => 'lapsed_call_result_text',
                            'value'       =>	set_value('lapsed_call_result_text', $edit_action ? $note->lapsed_call_result_text : ''),
                              'rows'        => '3',
                              'cols'        => '10',
                              'class' => "form-control",
                              'onblur'=>"crm.util.validate_input(this, 'text')"
                        ));?>

                        <?=info_box("info_lapsed_call_result_text", 'Max. 200 characters.') ?>
                        <div class="clearfix"></div>
                        <?=error_box("check_lapsed_call_result_text", form_error('lapsed_call_result_text')) ?>
                        <div class="clearfix"></div>
                  </div>

                  <div class="mb-3 lapsed_call_result_text_row" style="display:<?=$lapsed_call_result == VALUE_YES? 'block': 'none'?>;">
                    <label for="lapsed_call_result_tag" class="form-label">Lapsed Call Result Tag: <span class="crm-required"></span></label>

                      <?php $selected_lapsed_call_result_tag = $note ? $note->lapsed_call_result_tag : ''; ?>

                      <select name="lapsed_call_result_tag" id= "lapsed_call_result_tag"  class="form-select" aria-label="" >
                        <?php foreach ($callback_result_tags as $name): ?>
                          <option  value="<?=$name?>" <?=$selected_lapsed_call_result_tag == $name ? "selected" : ""?>><?=$name?></option>
                        <?php endforeach; ?>
                      </select>
                      <?=info_box("info_lapsed_call_result_tag", '') ?>
                      <div class="clearfix"></div>
                      <?=error_box("check_lapsed_call_result_tag", form_error('lapsed_call_result_tag')) ?>
                      <div class="clearfix"></div>

                 </div> <!--end of tags -->
                </div> <!--end of gutter -->
               </div>  <!-- end of col -->

               <div class="col-12 col-sm-3">
                 <div class="p-3 border rounded bg-light">
                   <div  class="mb-3">
                     <input type="checkbox" name="marketing_call"  id="marketing_call" value="1"   <?=set_checkbox('marketing_call',1, $marketing_call)?> /> Marketing email

                     <?=info_box("info_marketing_call", '') ?>
                     <div class="clearfix"></div>
                  </div>
                  <div  class="mb-3" >
                    <input type="checkbox" name="marketing_call_result" id="marketing_call_result"  onclick='toggleCBResultTextArea("marketing_call_result")' value="1" <?=set_checkbox('marketing_call_result',1, $marketing_call_result)?>  /> Marketing email result

                    <?=info_box("info_marketing_call_result", '') ?>
                    <div class="clearfix"></div>
                  </div>

                  <div class="mb-3  marketing_call_result_text_row" style="display:<?=$marketing_call_result == VALUE_YES? 'block': 'none'?>;" >
                    <label for="marketing_call_result_text"  class="form-label">Marketing Email Result Text: <span class="crm-required">*</span></label>

                        <?= form_textarea( array(
                          'name' => 'marketing_call_result_text',
                              'id'          => 'marketing_call_result_text',
                            'value'       =>	set_value('marketing_call_result_text', $edit_action ? $note->marketing_call_result_text : ''),
                              'rows'        => '3',
                              'cols'        => '10',
                              'class' => "form-control",
                              'onblur'=>"crm.util.validate_input(this, 'text')"
                        ));?>

                        <?=info_box("info_marketing_call_result_text", 'Max. 200 characters.') ?>
                        <div class="clearfix"></div>
                        <?=error_box("check_marketing_call_result_text", form_error('marketing_call_result_text')) ?>
                        <div class="clearfix"></div>
                  </div>
                  <div class="mb-3  marketing_call_result_text_row" style="display:<?=$marketing_call_result == VALUE_YES? 'block': 'none'?>;" >
                    <label for="marketing_call_result_tag" class="form-label">Marketing Email Result Tag: <span class="crm-required"></span></label>

                      <?php $selected_marketing_call_result_tag = $note ? $note->marketing_call_result_tag : ''; ?>

                      <select name="marketing_call_result_tag" id= "marketing_call_result_tag"  class="form-select" aria-label="" >
                        <?php foreach ($callback_result_tags as $name): ?>
                          <option  value="<?=$name?>" <?=$selected_marketing_call_result_tag == $name ? "selected" : ""?>><?=$name?></option>
                        <?php endforeach; ?>
                      </select>
                      <?=info_box("info_marketing_call_result_tag", '') ?>
                      <div class="clearfix"></div>
                      <?=error_box("check_marketing_call_result_tag", form_error('marketing_call_result_tag')) ?>
                      <div class="clearfix"></div>

                 </div> <!--end of tags -->
                </div> <!--end of gutter -->
               </div>  <!-- end of col -->



               <div class="col-12 col-sm-2">
                 <div class="p-3 border rounded bg-light">
                   <div  class="mb-3">
                     <input type="checkbox" name="cloudtalk_call"  id="cloudtalk_call" value="1"    <?=set_checkbox('cloudtalk_call',1, $cloudtalk_call)?>  /> CloudTalk AI

                     <?=info_box("info_cloudtalk_call", '') ?>
                     <div class="clearfix"></div>
                  </div>
                  <div  class="mb-3" >
                    <input type="checkbox" name="cloudtalk_call_result" id="cloudtalk_call_result"  onclick='toggleCBResultTextArea("cloudtalk_call_result")' value="1"  <?=set_checkbox('cloudtalk_call_result',1, $cloudtalk_call_result)?> /> CloudTalk call result

                    <?=info_box("info_cloudtalk_call_result", '') ?>
                    <div class="clearfix"></div>
                  </div>

                  <div class="mb-3  cloudtalk_call_result_text_row" style="display:<?=$cloudtalk_call_result == VALUE_YES? 'block': 'none'?>;" >
                    <label for="cloudtalk_call_result_text"  class="form-label">CloudTalk Call Result Text: <span class="crm-required">*</span></label>

                        <?= form_textarea( array(
                          'name' => 'cloudtalk_call_result_text',
                              'id'          => 'cloudtalk_call_result_text',
                            'value'       =>	set_value('cloudtalk_call_result_text', $edit_action ? $note->cloudtalk_call_result_text : ''),
                              'rows'        => '3',
                              'cols'        => '10',
                              'class' => "form-control",
                              'onblur'=>"crm.util.validate_input(this, 'text')"
                        ));?>

                        <?=info_box("info_cloudtalk_call_result_text", 'Max. 200 characters.') ?>
                        <div class="clearfix"></div>
                        <?=error_box("check_cloudtalk_call_result_text", form_error('cloudtalk_call_result_text')) ?>
                        <div class="clearfix"></div>
                  </div>
                  <div class="mb-3  cloudtalk_call_result_text_row" style="display:<?=$cloudtalk_call_result == VALUE_YES? 'block': 'none'?>;" >
                    <label for="cloudtalk_call_result_tag" class="form-label">CloudTalk Call Result Tag: <span class="crm-required"></span></label>

                      <?php $selected_cloudtalk_call_result_tag = $note ? $note->cloudtalk_call_result_tag : ''; ?>

                      <select name="cloudtalk_call_result_tag" id= "cloudtalk_call_result_tag"  class="form-select" aria-label="" >
                        <?php foreach ($callback_result_tags as $name): ?>
                          <option  value="<?=$name?>" <?=$selected_cloudtalk_call_result_tag == $name ? "selected" : ""?>><?=$name?></option>
                        <?php endforeach; ?>
                      </select>
                      <?=info_box("info_cloudtalk_call_result_tag", '') ?>
                      <div class="clearfix"></div>
                      <?=error_box("check_cloudtalk_call_result_tag", form_error('cloudtalk_call_result_tag')) ?>
                      <div class="clearfix"></div>

                 </div> <!--end of tags -->
                </div> <!--end of gutter -->
               </div>  <!-- end of col -->





           </div> <!-- end of row -->
         </div> <!-- end of col -->




      </div>


        <div class="modal-footer">


          <input type="button" name="update"  data-customer_id="<?=$customer_id?>"  data-note_id="<?=!is_null($note) ? $note->id : ''?>" value="Save" class="btn btn-primary update_note_dlg_btn" /> &nbsp;
          <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</div>
<?php /*
<?=$confirm_update_dialog?>
*/ ?>
<script >


init_result_text_on_load();
function init_result_text_on_load() {
  var callback_completed_cbx = document.getElementById('callback_completed');
  var callback_result_cbx = document.getElementById('callback_result');
  var welcome_result_cbx = document.getElementById('welcome_call_result');
  var lapsed_result_cbx = document.getElementById('lapsed_call_result');
  var marketing_result_cbx = document.getElementById('marketing_call_result');
  var cloudtalk_result_cbx = document.getElementById('cloudtalk_call_result');

  var mandatory_callback_result_instruction = document.getElementById("mandatory_callback_result_instruction");




var welcome_call = document.getElementById('welcome_call');
var marketing_call = document.getElementById('marketing_call');
var lapsed_call = document.getElementById('lapsed_call');
var cloudtalk_call = document.getElementById('cloudtalk_call');


  if(callback_completed_cbx.checked) {
    if(mandatory_callback_result_instruction) {
      mandatory_callback_result_instruction.style.display = 'block';
    }
    if(welcome_call.checked) {
      welcome_result_cbx.checked = true;

      marketing_call.checked = false;
      lapsed_call.checked = false;
      cloudtalk_call.checked = false;

      callback_result_cbx.checked = false;
      marketing_result_cbx.checked = false;
      lapsed_result_cbx.checked = false;
      cloudtalk_result_cbx.checked = false;

    }
    else if(marketing_call.checked) {
      marketing_result_cbx.checked = true;

      welcome_call.checked = false;
      lapsed_call.checked = false;
      cloudtalk_call.checked = false;

      callback_result_cbx.checked = false;
      welcome_result_cbx.checked = false;
      lapsed_result_cbx.checked = false;
      cloudtalk_result_cbx.checked = false;

    }
    else if(lapsed_call.checked) {
      lapsed_result_cbx.checked = true;

      welcome_call.checked = false;
      marketing_call.checked = false;
      cloudtalk_call.checked = false;

      callback_result_cbx.checked = false;
      welcome_result_cbx.checked = false;
      marketing_result_cbx.checked = false;
      cloudtalk_result_cbx.checked = false;

    }
    else if(cloudtalk_call.checked) {
      cloudtalk_result_cbx.checked = true;

      welcome_call.checked = false;
      marketing_call.checked = false;
      lapsed_call.checked = false;

      callback_result_cbx.checked = false;
      welcome_result_cbx.checked = false;
      marketing_result_cbx.checked = false;
      lapsed_result_cbx.checked = false;

    }
    else {
      callback_result_cbx.checked = true;

      welcome_call.checked = false;
      marketing_call.checked = false;
      lapsed_call.checked = false;
      cloudtalk_call.checked = false;

      welcome_result_cbx.checked = false;
      marketing_result_cbx.checked = false;
      lapsed_result_cbx.checked = false;
      cloudtalk_result_cbx.checked = false;

    }
  }
  else {
    if(mandatory_callback_result_instruction) {
      mandatory_callback_result_instruction.style.display = 'none';
    }
  }


  toggleCBResultTextArea('callback_result');
  toggleCBResultTextArea('marketing_call_result');
  toggleCBResultTextArea('lapsed_call_result');
  toggleCBResultTextArea('cloudtalk_call_result');
  toggleCBResultTextArea('welcome_call_result');
}


function selectCBResultCB(callback_result_name) {

  var callback_completed_cbx = document.getElementById('callback_completed');
  var callback_result_cbx = document.getElementById(callback_result_name);
  var mandatory_callback_result_instruction = document.getElementById("mandatory_callback_result_instruction");

  if(callback_completed_cbx.checked) {
    callback_result_cbx.checked = true;
    if(mandatory_callback_result_instruction) {
      mandatory_callback_result_instruction.style.display = 'block';
    }


  }
  else {
      callback_result_cbx.checked = false;
      if(mandatory_callback_result_instruction) {
        mandatory_callback_result_instruction.style.display = 'none';
      }
  }
  toggleCBResultTextArea(callback_result_name);
}

function toggleCBResultTextArea(callback_result_name) {
  var callback_result_cbx = document.getElementById(callback_result_name);
  var display = callback_result_cbx.checked ? "block" : "none";


  const callback_result_text_rows = document.getElementsByClassName(callback_result_name+"_text_row");
  for (let i = 0; i < callback_result_text_rows.length; i++) {
    callback_result_text_rows[i].style.display = display;
  }

}

</script>
