

<div class="pagetitle">
	<h1>Import</h1>
</div>

<?php show_flash_message()?>
<?php  if(isset($errors) && !empty($errors)): ?>
	<?php show_errors($errors)?>
<?php endif; ?>

<?=$enquiries_block?>
<?=$leadinfo_companies_block?>
<?=$leadinfo_page_views_block?>
