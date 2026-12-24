
<script >

	var part_number_rules = "<?= $this->config->item('reg_followup_part_number_rules'); ?>";

</script>

<?php


$all_products = isset($all_products) && $all_products == VALUE_YES;
?>


<select name="part_number" id="part_number" class="form-select crm-search-input my-2 my-sm-0" onblur="crm.util.validate_input(this, 'part_number')">
  <?php if(!$reg_followup_part_number): ?>
    <option selected disabled>Product</option>
  <?php endif; ?>

  <?php $selectable_products = $all_products ? $extended_products : $popular_products; ?>
  <?php foreach ($selectable_products as $popular_product): ?>
    <option  value="<?=$popular_product->part_number?>" <?=$reg_followup_part_number == $popular_product->part_number ? "selected" : ""?>><?=$popular_product->name?> (<?=$popular_product->part_number?>)</option>
  <?php endforeach; ?>

</select>
<?=info_box("info_part_number", '') ?>
<div class="clearfix"></div>
<?=error_box("check_part_number", form_error('part_number')) ?>
<div class="clearfix"></div>
