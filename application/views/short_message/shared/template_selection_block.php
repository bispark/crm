
<div class="d-flex justify-content-between align-items-center  <?= isset($margin_top) ? $margin_top : 'mt-4'?>">
	<?php if(!empty($category_template_assoc)): ?>

		<div>

			<select name="select_template" id= "select_template"  class="form-select" aria-label="" data-compose-to-phone = "<?= isset($compose_to_phone) ? $compose_to_phone : '' ?>">
					<option  value="" >Compose from template</option>
					<?php foreach (array_keys($category_template_assoc) as $category): ?>
						 <optgroup label="<?=$category?>">
							 <?php foreach ($category_template_assoc[$category] as $short_message_template): ?>
										<option   data-message-type-id = "<?=$message_type_id?>" data-template-id = "<?=$short_message_template->id?>" value="<?=$short_message_template->id?>" ><?=ucfirst_null($short_message_template->name)?></option>
							<?php endforeach; ?>

						 </optgroup>
					<?php endforeach; ?>

			</select>
		</div>
	<?php else: ?>
		<div class="pagetitle "></div>
	<?php endif; ?>
	<button type="button" class="btn btn-outline-primary edit_short_message_btn"  data-message-type-id = "<?=$message_type_id?>" data-compose-to-phone = "<?= isset($compose_to_phone) ? $compose_to_phone : '' ?>" >Compose</button>
</div>
