<div class="row ">
  <label for="reg_followup_filter_make" class="col-sm-2 col-form-label">Find Parts:</label>
  <div class="col-8 col-sm-2 ">

    <select name="reg_followup_filter_make" id="reg_followup_filter_make" class="form-select my-2 my-sm-0" aria-label="">
      <?php if(!$reg_followup_filter_make): ?>
        <option selected disabled >Make</option>
      <?php endif; ?>
      <?php foreach ($makes as $make): ?>
        <option  value="<?=$make?>" <?=$reg_followup_filter_make == $make ? "selected" : ""?>><?=$make?></option>
      <?php endforeach; ?>

    </select>

  </div>
  <div class="col-8 col-sm-2 ">
    <select name="reg_followup_filter_model" id="reg_followup_filter_model" class="form-select my-2 my-sm-0" aria-label="">
      <?php if(!$reg_followup_filter_model): ?>
        <option selected disabled>Model</option>
      <?php endif; ?>
      <?php foreach ($models as $model): ?>
        <option  value="<?=$model?>" <?=$reg_followup_filter_model == $model ? "selected" : ""?>><?=$model?></option>
      <?php endforeach; ?>

    </select>
  </div>
  <div class="col-8 col-sm-2 ">
    <select name="reg_followup_filter_year" id="reg_followup_filter_year" class="form-select my-2 my-sm-0" aria-label="">
      <?php if(!$reg_followup_filter_year): ?>
        <option selected disabled>Year</option>
      <?php endif; ?>
      <?php foreach ($years as $year): ?>
        <option  value="<?=$year?>" <?=$reg_followup_filter_year == $year ? "selected" : ""?>><?=$year?></option>
      <?php endforeach; ?>

    </select>
  </div>
  <div class="col-sm-2">
    <button   name="make_model_year" value="make_model_year" class="btn btn-outline-primary  my-2 my-sm-0 reg_search_btn"><i class="bi bi-arrow-right"></i></button>
    <?php if( $reg_followup_filter_make || $reg_followup_filter_model || $reg_followup_filter_year): ?>
      <button  name="clear" value="clear" id="reg_clear" class="btn btn-outline-secondary ms-2">&times;</button>
    <?php endif; ?>
  </div>
</div>  <!--end of row -->
