<div class="row mb-3">
  <label for="engineer_id" class="col-md-4 col-lg-3 col-form-label">Engineer: <span class="crm-required"></span></label>
  <div class="col-md-8 col-lg-9">
    <?php $selected_engineer_id = $followup_request ? $followup_request->engineer_id : ''; ?>

    <select name="engineer_id" id= "engineer_id"  class="form-select" aria-label="" >
      <option  value="0" >None</option>
      <?php foreach ($engineers as $engineer): ?>
        <option  value="<?=$engineer->id?>" <?=$selected_engineer_id == $engineer->id ? "selected" : ""?>><?=$engineer->first_name?></option>
      <?php endforeach; ?>


    </select>
    <?=info_box("info_engineer_id", '') ?>
    <div class="clearfix"></div>
    <?=error_box("check_engineer_id", form_error('engineer_id')) ?>
    <div class="clearfix"></div>
  </div>
</div>
<div class="row mb-3">
 <label for="part_number" class="col-md-4 col-lg-3 col-form-label">Product: <span class="crm-required"></span></label>
 <div class="col-md-8 col-lg-9">
   <?php $selected_part_number = $followup_request ? $followup_request->part_number : ''; ?>

   <select name="part_number" id= "part_number"  class="form-select" aria-label="" >
     <?php foreach ($items as $item): ?>
       <option  value="<?=$item->part_number?>" <?=$selected_part_number == $item->part_number ? "selected" : ""?>><?=$item->name?></option>
     <?php endforeach; ?>


   </select>
   <?=info_box("info_part_number", '') ?>
   <div class="clearfix"></div>
   <?=error_box("check_part_number", form_error('part_number')) ?>
   <div class="clearfix"></div>
 </div>
</div>
