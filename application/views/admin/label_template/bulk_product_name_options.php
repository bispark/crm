
  <?php foreach ($parts as $part): ?>
    <option   value="<?=$part->name?><?=$name_number_separator?><?=$part->part_number?>" <?=count($parts) == 1  ? "selected" : ""?>><?=ucwords_null($part->name)?> [<?=$part->part_number?>] </option>
  <?php endforeach; ?>
