<?php
/*
 * Created on February 02, 2024
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>


<script >
	var title_rules = "<?= $this->config->item('task_title_rules'); ?>";
  var description_rules = "<?= $this->config->item('task_description_rules'); ?>";
  var review_note_rules = "<?= $this->config->item('task_review_note_rules'); ?>";

</script>

<?php

  $pending = is_null($task) || $task->status_id == Tasks::PENDING;
  $in_progress = $task &&  $task->status_id == Tasks::INPROGRESS;
  $completed = $task && $task->status_id == Tasks::COMPLETED;

  $is_reviewed = $edit_action && ($task->is_reviewed == VALUE_YES)? true: false;

 ?>

<div class="modal fade modal-xl  edit_dlg " id="crm_dlg" tabindex="-1">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><?=$edit_action? "Edit" : "Add"?> Task</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">

          <div class="row mb-3">
            <label for="title" class="col-md-4 col-lg-3 col-form-label">Title: <span class="crm-required">*</span></label>
            <div class="col-7 col-lg-4">
              <input type="text" name="title" id="title" class="form-control"  value="<?=set_value('title', $task ? $task->title : '')?>"
                onblur="crm.util.validate_input(this, 'title')"
              />
              <?=info_box("info_title", '') ?>
              <div class="clearfix"></div>
              <?=error_box("check_title", form_error('title')) ?>
              <div class="clearfix"></div>
            </div>
         </div>


        <div class="row mb-3">
            <label for="description" class="form-label">Note: </label>
            <div class="">
              <?= form_textarea( array(
                'name' => 'description',
                    'id'          => 'description',
                  'value'       =>	$edit_action ? $task->description : '',
                    'rows'        => '3',
                    'cols'        => '7',
                    'class' => "form-control",
                    'onblur'=>"crm.util.validate_input(this, 'description')"
              ));?>

              <?=info_box("info_description", '') ?>
              <div class="clearfix"></div>
              <?=error_box("check_description", form_error('description')) ?>
              <div class="clearfix"></div>
            </div>

       </div>
       <?php if (get_is_admin()): ?>
         <div class="row mb-3">
           <label for="assigned_user_id" class="col-md-4 col-lg-3 col-form-label">Assignee: </label>
           <div class="col-7 col-lg-4">

             <?php $assigned_user_id = $task ? $task->user_id : get_user_id(); ?>

             <select name="assigned_user_id" id= "assigned_user_id"  class="form-select" aria-label="" >
               <?php foreach ($users as $user): ?>
                 <option  value="<?=$user->id?>" <?=$assigned_user_id == $user->id ? "selected" : ""?>><?=ucwords_null($user->first_name. " ".$user->last_name)?></option>
               <?php endforeach; ?>


             </select>
             <?=info_box("info_assigned_user_id", '') ?>
             <div class="clearfix"></div>
             <?=error_box("check_assigned_user_id", form_error('assigned_user_id')) ?>
             <div class="clearfix"></div>
           </div>
        </div>
      <?php endif; ?>

      <div class="row mb-3">
        <div  class="col-md-4 col-lg-3 col-form-label">Status:</div>
        <div class="col-md-8 col-lg-9">
          <div class="btn-group ms-4" role="group" aria-label="Basic radio toggle button group">
            <input type="radio" class="btn-check" name="status_id" value="<?=Tasks::PENDING?>" id="btnradio1" autocomplete="off" <?= $pending?  'checked' : ''?>>
            <label class="btn btn-outline-primary" for="btnradio1">Pending</label>

            <input type="radio" class="btn-check" name="status_id"  value="<?=Tasks::INPROGRESS?>" id="btnradio2" autocomplete="off" <?= $in_progress?  'checked' : ''?>>
            <label class="btn btn-outline-primary" for="btnradio2">In Progress</label>

            <input type="radio" class="btn-check" name="status_id"  value="<?=Tasks::COMPLETED?>" id="btnradio3" autocomplete="off" <?= $completed?  'checked' : ''?>>
            <label class="btn btn-outline-primary" for="btnradio3">Completed</label>


          </div>

          <div class="clearfix"></div>
        </div>

     </div>

     <?php if (get_is_admin()): ?>

           <div class="row mb-3">

                       <div  class="mb-3" >
                         <?php /*
                        <label for="is_reviewed" class="col-md-4 col-lg-3 col-form-label"> </label>
                        */ ?>
                         <input type="checkbox" name="is_reviewed" id="is_reviewed"  onclick='toggleCBResultTextArea("is_reviewed")' value="1" <?= $is_reviewed?  'checked' : ''?>  /> Review completed

                         <?=info_box("info_callback_result", '') ?>
                         <div class="clearfix"></div>
                       </div>

                       <div class="mb-3 review_text_row"  style="display:<?=$is_reviewed == VALUE_YES? 'block': 'none'?>;">
                         <label for="review_note" class="form-label">Review Note: </label>

                           <?= form_textarea( array(
                             'name' => 'review_note',
                                 'id'          => 'review_note',
                               'value'       =>	$edit_action ? $task->review_note : '',
                                 'rows'        => '3',
                                 'cols'        => '7',
                                 'class' => "form-control",
                                 'onblur'=>"crm.util.validate_input(this, 'review_note')"
                           ));?>

                           <?=info_box("info_review_note", '') ?>
                           <div class="clearfix"></div>
                           <?=error_box("check_review_note", form_error('review_note')) ?>
                           <div class="clearfix"></div>

                       </div>

          </div>
        <?php endif; ?>


        <div class="modal-footer">


          <input type="button" name="update"    data-id="<?=!is_null($task) ? $task->id : ''?>" value="Save" class="btn btn-primary update_task_dlg_btn" /> &nbsp;
          <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</div>

<script >

function toggleCBResultTextArea(is_reviewed_cbx_id) {
  var cbx = document.getElementById(is_reviewed_cbx_id);
  var display = cbx.checked ? "block" : "none";

  const review_note_text_rows = document.getElementsByClassName("review_text_row");
  for (let i = 0; i < review_note_text_rows.length; i++) {
    review_note_text_rows[i].style.display = display;
  }

}

</script>
