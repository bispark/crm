<?php
/*
 * Created on May 28, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */
 ?>


<script >
	var name_rules = "<?= $this->config->item('product_name_rules'); ?>";
	var part_number_rules = "<?= $edit_action ? $this->config->item('product_edit_part_number_rules') : $this->config->item('product_part_number_rules'); ?>";
	var sequence_rules = "<?= $this->config->item('product_sequence_rules'); ?>";
	var price_rules = "<?= $this->config->item('product_price_rules'); ?>";
  var url_rules = "<?= $this->config->item('product_url_rules'); ?>";

	var description_rules = "<?= $this->config->item('product_description_rules'); ?>";
  var faults_rules = "<?= $this->config->item('product_faults_rules'); ?>";
  var additional_services_rules = "<?= $this->config->item('product_additional_services_rules'); ?>";
  var servics_rules = "<?= $this->config->item('product_services_rules'); ?>";
  var category_rules = "<?= $this->config->item('product_category_rules'); ?>";
  var subcategory_rules = "<?= $this->config->item('product_subscategory_rules'); ?>";
  var oem_part_numbers_rules = "<?= $this->config->item('product_oem_part_numbers_rules'); ?>";
  var equivalent_part_numbers_rules = "<?= $this->config->item('product_equivalent_part_numbers_rules'); ?>";
  var tags_rules = "<?= $this->config->item('product_tags_rules'); ?>";



</script>

<?php

$repair_selected  = false;
$exchange_selected = false;
$new_selected = false;

 if($edit_action) {
 	$repair_selected = $product->is_repair == VALUE_YES ? true: false;
 	$exchange_selected = $product->is_exchange == VALUE_YES ? true: false;
 	$new_selected = $product->is_new == VALUE_YES ? true: false;
 }


 $img_width = $this->config->item("product_image_width");
 $img_height = $this->config->item("product_image_height");


 ?>

<div class="modal fade modal-xl edit_dlg" id="crm_dlg" tabindex="-1">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><?=$product? "Edit" : "Add"?> Product</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">

          <div class="row mb-3">
            <label for="part_number" class="col-md-4 col-lg-3 col-form-label">Part Number: <span class="crm-required">*</span></label>
            <div class="col-7 col-lg-4">
              <div class="d-flex align-items-center">
                <input type="text" name="part_number" id="part_number" class="form-control"  value="<?=set_value('part_number', $product ? $product->part_number : '')?>"
                  onblur="crm.util.validate_input(this, 'part number', null,{current_part_number: $j('input#current_part_number').val()}); vehicle_type_and_sequence_hint(this.value)"
                />
                <span class="badge bg-secondary ms-5" id="vehicle_type_label"><?=$vehicle_type?></span>
              </div>
              <?=info_box("info_part_number", '') ?>
              <div class="clearfix"></div>
              <?=error_box("check_part_number", form_error('part_number')) ?>
              <div class="clearfix"></div>
            </div>
         </div>

         <div class="row mb-3">
           <label for="name" class="col-md-4 col-lg-3 col-form-label">Part Name: <span class="crm-required">*</span></label>
           <div class="col-md-8 col-lg-9">
             <input type="text" name="name" id="name" class="form-control"  value="<?=set_value('name', $product ? $product->name : '')?>"
               onblur="crm.util.validate_input(this, 'name')"
             />
             <?=info_box("info_name", '') ?>
             <div class="clearfix"></div>
             <?=error_box("check_name", form_error('name')) ?>
             <div class="clearfix"></div>
           </div>
        </div>
        <div class="row mb-3">
          <label for="is_recomended" class="col-md-4 col-lg-3 col-form-label">Recommendation:</label>
          <div class="col-md-8 col-lg-9">

            <input type="checkbox" name="is_recomended"  value="1" <?=set_checkbox('is_recomended',1,  $edit_action ? $product->is_recomended == VALUE_YES : false)?>  /> Recommend this part

            <?=info_box("info_is_recomended", '') ?>
            <div class="clearfix"></div>

          </div>
       </div>

        <div class="row mb-3">
          <label for="sequence" class="col-md-4 col-lg-3 col-form-label">Sequence:</label>
          <div class="col-4 col-lg-3">
            <input type="text" name="sequence" id="sequence" class="form-control"  size="3" value="<?=set_value('sequence', $edit_action ? $product->sequence : 1)?>"
              onblur="crm.util.validate_input(this, 'sequence')"
            />
            <?=info_box("info_sequence", 'For recommended parts only. <br>'.$sequence_hint) ?>
            <div class="clearfix"></div>
            <?=error_box("check_sequence", form_error('sequence')) ?>
            <div class="clearfix"></div>
          </div>
       </div>


        <div class="row mb-3">
          <label for="equivalent_part_numbers" class="col-md-4 col-lg-3 col-form-label">Equivalent Part Numbers:</label>
          <div class="col-md-8 col-lg-9">
            <?= form_textarea( array(
              'name' => 'equivalent_part_numbers',
                  'id'          => 'equivalent_part_numbers',
                 //22.11.2019 'value'       => set_value('title', $edit_action ? $answer->title : ''),
                'value'       =>	$edit_action ? $product->equivalent_part_numbers : '',
                  'rows'        => '2',
                  'cols'        => '7',
                  'class' => "form-control",
                  'onblur'=>"crm.util.validate_input(this, 'equivalent_part_numbers')"
            ));?>

            <?=info_box("info_equivalent_part_numbers", 'Use commas to separate multiple numbers or wildcard patterns. e.g., WAEC14, DAEC07*') ?>
            <div class="clearfix"></div>
            <?=error_box("check_equivalent_part_numbers", form_error('equivalent_part_numbers')) ?>
            <div class="clearfix"></div>
          </div>
       </div>

       <div class="row mb-3">
         <label for="oem_part_numbers" class="col-md-4 col-lg-3 col-form-label">OEM Part Numbers:</label>
         <div class="col-md-8 col-lg-9">
           <?= form_textarea( array(
             'name' => 'oem_part_numbers',
                 'id'          => 'oem_part_numbers',
                //22.11.2019 'value'       => set_value('title', $edit_action ? $answer->title : ''),
               'value'       =>	$edit_action ? $product->oem_part_numbers : '',
                 'rows'        => '2',
                 'cols'        => '7',
                 'class' => "form-control",
                 'onblur'=>"crm.util.validate_input(this, 'oem_part_numbers')"
           ));?>

           <?=info_box("info_oem_part_numbers", 'Use commas to separate multiple numbers.') ?>
           <div class="clearfix"></div>
           <?=error_box("check_oem_part_numbers", form_error('oem_part_numbers')) ?>
           <div class="clearfix"></div>
         </div>
      </div>
        <div class="row mb-3">
          <label for="category" class="col-md-4 col-lg-3 col-form-label">Category:</label>
          <div class="col-md-8 col-lg-9">
            <input type="text" name="category" id="category" class="form-control"  value="<?=set_value('category', $product ? $product->category : '')?>"
              onblur="crm.util.validate_input(this, 'category')"
            />
            <?=info_box("info_category", 'Maximum 32 characters.') ?>
            <div class="clearfix"></div>
            <?=error_box("check_category", form_error('category')) ?>
            <div class="clearfix"></div>
          </div>
       </div>
       <div class="row mb-3">
         <label for="subcategory" class="col-md-4 col-lg-3 col-form-label">Subcategory:</label>
         <div class="col-md-8 col-lg-9">
           <input type="text" name="subcategory" id="subcategory" class="form-control"  value="<?=set_value('subcategory', $product ? $product->subcategory : '')?>"
             onblur="crm.util.validate_input(this, 'subcategory')"
           />
           <?=info_box("info_subcategory", 'Maximum 32 characters.') ?>
           <div class="clearfix"></div>
           <?=error_box("check_subcategory", form_error('subcategory')) ?>
           <div class="clearfix"></div>
         </div>
      </div>

      <div class="row mb-3">
        <label for="tags" class="col-md-4 col-lg-3 col-form-label">Tags:</label>
        <div class="col-md-8 col-lg-9">
          <input type="text" name="tags" id="tags" class="form-control"  value="<?=set_value('tags', $product ? $product->tags : '')?>"
            onblur="crm.util.validate_input(this, 'tags')"
          />
          <?=info_box("info_tags", 'Maximum 256 characters. Use commas to separate multiple tags.') ?>
          <div class="clearfix"></div>
          <?=error_box("check_tags", form_error('tags')) ?>
          <div class="clearfix"></div>
        </div>
     </div>

        <div class="row mb-3">
          <label for="url" class="col-md-4 col-lg-3 col-form-label">URL: </label>
          <div class="col-md-8 col-lg-9">
            <input type="text" name="url" id="url" class="form-control"  value="<?=set_value('url', $product ? $product->url : '')?>"
              onblur="crm.util.validate_input(this, 'url')"
            />
            <?=info_box("info_url", 'Recommended products on display can be hyper linked to this URL.') ?>
            <div class="clearfix"></div>
            <?=error_box("check_url", form_error('url')) ?>
            <div class="clearfix"></div>
          </div>
       </div>


        <div class="row mb-3">
          <label for="description" class="col-md-4 col-lg-3 col-form-label">Description:</label>
          <div class="col-md-8 col-lg-9">
            <?= form_textarea( array(
              'name' => 'description',
                  'id'          => 'description',
                 //22.11.2019 'value'       => set_value('title', $edit_action ? $answer->title : ''),
                'value'       =>	$edit_action ? $product->description : '',
                  'rows'        => '3',
                  'cols'        => '10',
                  'class' => "form-control",
                  'onblur'=>"crm.util.validate_input(this, 'description')"
            ));?>

            <?=info_box("info_description", '') ?>
            <div class="clearfix"></div>
            <?=error_box("check_description", form_error('description')) ?>
            <div class="clearfix"></div>
          </div>
       </div>

       <div class="row mb-3">
         <label for="price" class="col-md-4 col-lg-3 col-form-label">Price:</label>
         <div class="col-4 col-lg-3">
           <input type="text" name="price" id="price" class="form-control"  size="3" value="<?=set_value('price', $edit_action ? $product->price : 0)?>"
             onblur="crm.util.validate_input(this, 'price')"
           />
           <?=info_box("info_price", '') ?>
           <div class="clearfix"></div>
           <?=error_box("check_price", form_error('price')) ?>
           <div class="clearfix"></div>
         </div>
      </div>

      <div class="row mb-3">
          <label for="faults" class="col-md-4 col-lg-3 col-form-label">Faults: </label>
          <div class="col-md-8 col-lg-9">
            <?= form_textarea( array(
              'name' => 'faults',
                  'id'          => 'faults',
                'value'       =>	$edit_action ? $product->faults : '',
                  'rows'        => '3',
                  'cols'        => '7',
                  'class' => "form-control",
                  'onblur'=>"crm.util.validate_input(this, 'faults')"
            ));?>

            <?=info_box("info_faults", 'Maximum 1000 characters.') ?>
            <div class="clearfix"></div>
            <?=error_box("check_faults", form_error('faults')) ?>
            <div class="clearfix"></div>
          </div>

     </div>



    <div class="row mb-3">
        <label for="services" class="col-md-4 col-lg-3 col-form-label"> Services: </label>
        <div class="col-md-8 col-lg-9">
          <?= form_textarea( array(
            'name' => 'services',
                'id'          => 'services',
              'value'       =>	$edit_action ? $product->services : '',
                'rows'        => '3',
                'cols'        => '7',
                'class' => "form-control",
                'onblur'=>"crm.util.validate_input(this, 'services')"
          ));?>

          <?=info_box("info_additional_services", 'Maximum 500 characters.') ?>
          <div class="clearfix"></div>
          <?=error_box("check_services", form_error('services')) ?>
          <div class="clearfix"></div>
        </div>

   </div>

   <div class="row mb-3">
       <label for="additional_services" class="col-md-4 col-lg-3 col-form-label">Additional Services: </label>
       <div class="col-md-8 col-lg-9">
         <?= form_textarea( array(
           'name' => 'additional_services',
               'id'          => 'additional_services',
             'value'       =>	$edit_action ? $product->additional_services : '',
               'rows'        => '3',
               'cols'        => '7',
               'class' => "form-control",
               'onblur'=>"crm.util.validate_input(this, 'additional_services')"
         ));?>

         <?=info_box("info_additional_services", 'Maximum 500 characters.') ?>
         <div class="clearfix"></div>
         <?=error_box("check_additional_services", form_error('additional_services')) ?>
         <div class="clearfix"></div>
       </div>

  </div>







      <div class="row mb-3">
        <label for="misc" class="col-md-4 col-lg-3 col-form-label">Type:</label>
        <div class="col-md-8 col-lg-9">

          <input type="checkbox" name="is_repair"  value="1" <?= $repair_selected?  'checked' : ''?>  /> Repair
          <input type="checkbox" name="is_exchange"  value="1" <?= $exchange_selected?  'checked' : ''?>  /> Exchange
          <input type="checkbox" name="is_new"  value="1" <?= $new_selected?  'checked' : ''?>  /> New

          <?=info_box("info_misc", '') ?>
          <div class="clearfix"></div>

        </div>
     </div>



     <div class="row mb-3">
       <label for="product_image" class="col-md-4 col-lg-3 col-form-label">Product Image:</label>
       <div class="col-md-8 col-lg-9">


         <img style="width:<?=$img_width?>px;"
         src="<?=get_product_image_url_for_product($edit_action ? $product: null)?>" alt="product image" ><br>
         <input  name="product_image" id="product_image"  type="file" accept="image/gif, image/jpeg,image/png" />
         <?=info_box("info_product_image", '') ?>
         <div class="help-block"><?=get_valid_image_instruction($img_width,$img_height)?></div>


       </div>
     </div>




        <div class="modal-footer">

          <input type="hidden"  name="current_part_number" id="current_part_number" value="<?=$edit_action ? $product->part_number : ''?>" />

          <input type="button" name="update" data-id="<?=$edit_action ? $product->id : '' ?>" value="Save" class="btn btn-primary update_product_dlg_btn" /> &nbsp;
          <button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</div>
