
<script>



</script>
<div class="card info-card revenue-card shadow" >

  <div class="card-body">


    <div class=" d-flex  justify-content-between align-items-center">
      <h5 class="card-title text-nowrap" >Fleet</h5>

    </div>

    <?php
    function get_is_customer_fleet($customer_fleets, $fleet_option) {
      foreach ($customer_fleets as $fleet_name => $fleet_options_array) {
         if(is_array($fleet_options_array) && in_array($fleet_option, $fleet_options_array)) {
           return true;
         }
      }

      return false;
    }

    ?>
    <p class="crm-field-info-text">Select fleets. Select checkbox to update customer fleets.
      <?php if($last_fleet_update_ts > 0): ?>
        <br>
        Last update: <?=utc_to_london_formatted_dmyhi($last_fleet_update_ts)?>
      <?php endif; ?>
        <div class="d-flex  align-items-center justify-content-end">
            <span class="me-3">Select All</span><input  type="checkbox"  id="select_all_fleets"   value="1" /> &nbsp; &nbsp;
        </div>

    </p>
    <ul class="list-group">
      <?php foreach ($fleets as $fleet): ?>
        <li class="list-group-item d-flex justify-content-between align-items-center">
          <img src="<?=IMAGE_URL?>vehicles/<?=strtolower( $fleet['brand'])?>-50.png?>" alt="">
          <div class="col-md-8 col-lg-8">
            <div  class="row" >
              <?php $select_attribute_name = $fleet['name'];
               $fld_name = "is_".$select_attribute_name."_modified";
              ?>

              <div class="col-11">

                <select  name="<?=$select_attribute_name?>[]" size="3"  id="<?=$select_attribute_name?>"  class="form-select" multiple aria-label=""
                  onchange="set_field_modified('<?=$fld_name?>')"
                   >
                  <?php foreach ($fleet['options'] as $option): ?>
                    <option  value="<?=$option?>" <?=set_select($select_attribute_name, $option, get_is_customer_fleet($customer_fleets, $option));?>><?=$option?></option>
<?php /*
<?= var_dump($customer_fleets);?>
                    *****<?=  $option?>=== */ ?>
                  <?php endforeach; ?>


                </select>

                <?=info_box("info_$select_attribute_name", '') ?>
                <div class="clearfix"></div>
                <?=error_box("check_$select_attribute_name", form_error($select_attribute_name.'[]')) ?>
                <div class="clearfix"></div>
              </div>
              <div class="col-1">

                <input  type="checkbox" class="vehicle_types" name="<?=$fld_name?>" id="<?=$fld_name?>"   value="1"  <?=set_checkbox($fld_name,1, get_is_field_modified($call_plus_form, $select_attribute_name, false))?>/>


              </div>
            </div><!-- end of row -->
          </div><!-- end of col -->
        </li>

      <?php endforeach; ?>


    </ul>


  </div> <!-- end of card body -->
</div>
