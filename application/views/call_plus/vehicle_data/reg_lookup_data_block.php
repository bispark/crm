
<div class="row">
  <div class="col-8" >
      <?php if (empty($vehicle_data)): ?>
    <div class="card recent-sales overflow-auto " >
      <?php !$search_text ? show_info("Search term is blank. Input a valid VRM/VIN number or select a make, model and year.") :
      show_info("No records found. Input a valid VRM or VIN number.")
      ?>
    </div>
      <?php else: ?>
        <div class="card recent-sales overflow-auto " >
          <div class="card-body">
            <div class=" d-flex justify-content-between align-items-center">
              <h5 class="card-title" style="padding-bottom:5px;">Vehicle Registration</h5>
              <div>
                <a href="#"  class="copy_btn" >
                  <i style=" margin-left:10px" class="bi bi-clipboard"></i>
                </a>
                <?php /*
                <a href="#"  class="send_btn" >
                  <i style=" margin-left:10px" class="bi bi-envelope"></i>
                </a>
                */ ?>
              </div>

            </div>
            <h6 class="card-subtitle mb-3 text-muted"><?=$subtitle?></h6>

            <!-- Default List group -->
             <div class="row">
                <ul class="list-group col-sm-2">
                  <li class="list-group-item">Make <br>  <?=get_vehicle_data($vehicle_data, array('VehicleRegistration', 'Make'))?></li>
                  <li class="list-group-item">First Registered <br><?=get_vehicle_data($vehicle_data, array('VehicleRegistration',  'DateFirstRegisteredUk'), '', true)?></li>
                  <li class="list-group-item">Door Plan <br> <?=get_vehicle_data($vehicle_data, array('VehicleRegistration',  'DoorPlanLiteral'))?></li>
                </ul><!-- End Default List group -->
                <ul class="list-group col-sm-2">
                  <li class="list-group-item">Model <br> <?=get_vehicle_data($vehicle_data, array('VehicleRegistration',  'Model'))?></li>
                  <li class="list-group-item">Engine Number <br> <?=get_vehicle_data($vehicle_data, array('VehicleRegistration',  'EngineNumber'))?></li>
                  <li class="list-group-item">CO2 <br> <?=get_vehicle_data($vehicle_data, array('VehicleRegistration',  'Co2Emissions'))?> g/km</li>
                    <li class="list-group-item">Engine Capacity <br> <?=get_vehicle_data($vehicle_data, array('VehicleRegistration',  'EngineCapacity'))?> cc</li>
                </ul><!-- End Default List group -->
                <ul class="list-group col-sm-2">
                  <li class="list-group-item">VRM <br> <?=get_vehicle_data($vehicle_data, array('VehicleRegistration',  'Vrm'))?></li>
                  <li class="list-group-item">Gears <br> <?=get_vehicle_data($vehicle_data, array('VehicleRegistration',  'GearCount'))?></li>
                  <li class="list-group-item">VIN Last 5 <br> <?=get_vehicle_data($vehicle_data, array('VehicleRegistration',  'Vin'), 5)?></li>
                </ul><!-- End Default List group -->
                <ul class="list-group col-sm-2">
                  <li class="list-group-item">
                    Full VIN <br> <span id="full_vin"><?=get_vehicle_data($vehicle_data, array('VehicleRegistration',  'Vin'))?></span>

                    <a href="#"  class="copy_vin_btn" >
                      <i style=" margin-left:10px" class="bi bi-clipboard"></i>
                    </a>
                  </li>
                  <li class="list-group-item">Forward Gears <br> <?=get_vehicle_data($vehicle_data, array('VehicleRegistration',  'GearCount'))?></li>
                  <li class="list-group-item">Driven Axle <br> <?=get_vehicle_data($vehicle_data, array('TechnicalDetails', 'General', 'DrivingAxle'))?></li>
                </ul><!-- End Default List group -->
                <ul class="list-group col-sm-2">
                  <li class="list-group-item">Year Manufacture <br> <?=get_vehicle_data($vehicle_data, array('VehicleRegistration',  'YearOfManufacture'))?></li>
                  <li class="list-group-item"> Gearbox Type<br> <?=get_vehicle_data($vehicle_data, array('VehicleRegistration',  'Transmission'))?></li>
                  <li class="list-group-item">Type Approval <br> <?=get_vehicle_data($vehicle_data, array('TechnicalDetails', 'General', 'TypeApprovalCategory'))?></li>
                </ul><!-- End Default List group -->
                <ul class="list-group col-sm-2">
                  <li class="list-group-item">Vehicle Class <br> <?=get_vehicle_data($vehicle_data, array('VehicleRegistration',  'VehicleClass'))?></li>
                  <li class="list-group-item"> Fuel<br> <?=get_vehicle_data($vehicle_data, array('VehicleRegistration',  'FuelType'))?></li>

                  <li class="list-group-item">Colour <br> <?=get_vehicle_data($vehicle_data, array('VehicleRegistration',  'Colour'))?></li>
                  <li class="list-group-item">Euro Status <br> <?=get_vehicle_data($vehicle_data, array('TechnicalDetails', 'General', 'EuroStatus'))?></li>
                </ul><!-- End Default List group -->
            </div> <!--end of row -->
          </div> <!-- end of card body -->
        </div> <!--end of card -->

        <div class="card recent-sales overflow-auto " >
          <div class="card-body">
            <h5 class="card-title"  style="padding-bottom:5px;">SMMT Details</h5>
            <h6 class="card-subtitle mb-3 text-muted"><?=$subtitle?></h6>
            <!-- Default List group -->
             <div class="row">
                <ul class="list-group col-sm-2">
                  <li class="list-group-item">Model Variant <br> <?=get_vehicle_data($vehicle_data, array('SmmtDetails',  'ModelVariant'))?></li>
                  <li class="list-group-item">Model Start Date  <br> <?=get_vehicle_data($vehicle_data, array('SmmtDetails',  'VisibilityDate'))?></li>

                </ul><!-- End Default List group -->
                <ul class="list-group col-sm-2">
                  <li class="list-group-item">Series <br> <?=get_vehicle_data($vehicle_data, array('SmmtDetails',  'Series'))?></li>
                  <li class="list-group-item">Termination Date <br> <?=get_vehicle_data($vehicle_data, array('SmmtDetails',  'TerminateDate'))?></li>

                </ul><!-- End Default List group -->
                <ul class="list-group col-sm-2">
                  <li class="list-group-item">Gearbox <br> <?=get_vehicle_data($vehicle_data, array('SmmtDetails',  'Transmission'))?></li>
                  <li class="list-group-item">Drive Type <br> <?=get_vehicle_data($vehicle_data, array('SmmtDetails',  'DriveType'))?></li>

                </ul><!-- End Default List group -->
                <ul class="list-group col-sm-2">
                  <li class="list-group-item">Number of Gears <br> <?=get_vehicle_data($vehicle_data, array('SmmtDetails',  'NumberOfGears'))?></li>


                </ul><!-- End Default List group -->
                <ul class="list-group col-sm-2">
                  <li class="list-group-item">Country of Origin <br> <?=get_vehicle_data($vehicle_data, array('SmmtDetails',  'CountryOfOrigin'))?></li>

                </ul><!-- End Default List group -->
                <ul class="list-group col-sm-2">
                  <li class="list-group-item">Fuel <br> <?=get_vehicle_data($vehicle_data, array('SmmtDetails',  'FuelType'))?></li>

                </ul><!-- End Default List group -->
                <ul class="list-group col-sm-2">
                  <li class="list-group-item">Engine Size <br> <?=get_vehicle_data($vehicle_data, array('SmmtDetails',  'EngineCapacity'))?></li>

                </ul><!-- End Default List group -->
                <ul class="list-group col-sm-2">
                  <li class="list-group-item">Body <br> <?=get_vehicle_data($vehicle_data, array('SmmtDetails',  'BodyStyle'))?></li>

                </ul><!-- End Default List group -->
            </div> <!--end of row -->
          </div> <!-- end of card body -->

        </div> <!-- end of card -->

        <div class="card recent-sales ">
          <div class="card-body">
            <h5 class="card-title"  style="padding-bottom:5px;">Technical Data</h5>
            <h6 class="card-subtitle mb-3 text-muted"><?=$subtitle?></h6>
            <!-- Default List group -->
             <div class="row">

                <ul class="list-group col-sm-2">
                  <li class="list-group-item">Engine Manufacturer <br> <?=get_vehicle_data($vehicle_data, array('TechnicalDetails', 'General', 'Engine', 'Make'))?></li>
                </ul><!-- End Default List group -->
                <ul class="list-group col-sm-2">
                  <li class="list-group-item">Cylinders <br> <?=get_vehicle_data($vehicle_data, array('TechnicalDetails','General', 'Engine',   'NumberOfCylinders'))?></li>
                </ul><!-- End Default List group -->
                <ul class="list-group col-sm-2">
                  <li class="list-group-item">Valves/cyl <br> <?=get_vehicle_data($vehicle_data, array('TechnicalDetails','General', 'Engine',  'ValvesPerCylinder'))?></li>
                </ul><!-- End Default List group -->
                <ul class="list-group col-sm-2">
                  <li class="list-group-item">Cam Type <br> <?=get_vehicle_data($vehicle_data, array('TechnicalDetails','General', 'Engine',  'ValveGear'))?></li>
                </ul><!-- End Default List group -->
                <ul class="list-group col-sm-2">
                  <li class="list-group-item">Engine Location <br> <?=get_vehicle_data($vehicle_data, array('TechnicalDetails','General', 'Engine', 'Location'))?></li>
                </ul><!-- End Default List group -->

                <ul class="list-group col-sm-2">
                  <?php /*
                  <li class="list-group-item">Engine Code <br> <?=get_vehicle_data($vehicle_data, array('General', 'Engine', 'DateFirstRegisteredUk'))?></li>
                  */?>
                  <li class="list-group-item">Aspiration <br> <?=get_vehicle_data($vehicle_data, array('TechnicalDetails', 'General', 'Engine', 'Aspiration'))?></li>

                </ul><!-- End Default List group -->

            </div> <!--end of row -->
          </div> <!-- end of card body -->
        </div> <!--end of card -->

    <?php endif; ?>


  </div><!-- End Recent Sales col -->

  <?php if(!empty($vehicle_data)): ?>
  <div class="col-4" > <!-- cat col -->
    <div class="card">
    <div class="card-body">
      <h5 class="card-title">CV Electronics Parts</h5>
      <?php if(empty($product_categories)): ?>
           <p>None found or line items / parts are excluded.</p>
      <?php else: ?>
        <ul class="list-group">
          <?php foreach ($product_categories as $category): ?>
            <li class="list-group-item">
              <div class="d-flex w-100 justify-content-between">
                <a  target="<?= isset($link_taget)? $link_taget : ''?>" href="<?=site_url('vehicle_data/cve_parts/'.fix_empty_arg($reg_followup_filter_make).'/'.fix_empty_arg($reg_followup_filter_model).'/'.fix_empty_arg($reg_followup_filter_year).'/'.fix_empty_arg($category).'/any')?>"><?=$category?> </a>

                <div>
                  <?php if (isset($cat_subcat_assoc[$category])): ?>
                    <?php foreach ($cat_subcat_assoc[$category] as $subcategory): ?>
                      <a target="<?= isset($link_taget)? $link_taget : ''?>" href="<?=site_url('vehicle_data/cve_parts/'.fix_empty_arg($reg_followup_filter_make).'/'.fix_empty_arg($reg_followup_filter_model).'/'.fix_empty_arg($reg_followup_filter_year).'/'.fix_empty_arg($category).'/'.fix_empty_arg($subcategory))?>"><?=$subcategory?> </a>
                    <?php endforeach; ?>
                  <?php endif; ?>
               </div>


                <?php if (isset($category_popular_part_assoc[$category])): ?>
                  <?php
                  $code = $category_popular_part_assoc[$category]->part_number;
                  $count = $category_popular_part_assoc[$category]->total_quantity;
                  $product     =null;
                  if(isset($part_number_product_assoc[$code])) {
                    $product = $part_number_product_assoc[$code];
                  }

                  ?>

                  <div>
                    <?php if($product): ?>
                      <img alt="product" style="width:96px;" src="<?=get_product_image_url_for_product($product)?>" /><br/>
                      <small><?= $code.'&nbsp;&nbsp;' .'('.$count.')'?> </small>
                    <?php endif; ?>
                  </div>

                <?php endif; ?>
              </div>


            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </div> <!-- end of card body -->
  </div> <!-- end of card -->
</div> <!-- end of cat col -->
<?php endif;?>

</div> <!-- end of row -->
