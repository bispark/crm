
 <option value=""></option>
 <?php foreach ($label_templates as $label_template): ?>
   <option   value="<?=$label_template->id?>" ><?=ucwords_null($label_template->name)?></option>
 <?php endforeach; ?>
