
<div class="pagetitle">
	<h1>Search Results</h1>
	<nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="<?=site_url('dashboard')?>">Dashboard</a></li>
          <li class="breadcrumb-item active">Search</li>
        </ol>
  </nav>
</div>
<?php show_flash_message()?>

<?php show_errors($errors)?>

<?=$customers_block ?>
<?php foreach ($potentials_blocks as $block_name=>$page_total): ?>
	<?=$$block_name?>
<?php endforeach ;?>
<?php /*
<?=$enquiries_block ?>
<?=$marketing_leads_block ?>
<?=$vq_leads_block ?>
*/ ?>




<?php echo isset($pagination_block)? $pagination_block : ''?>
