<div class="pagetitle "><h1><?=$message_type_id == MESSAGE_TYPE_MMS ? 'SMS': 'WhatsApp' ?></h1>
	<nav>
		<ol class="breadcrumb">
			<li class="breadcrumb-item"><a href="<?=site_url('enquiry')?>">Enquiries</a></li>
			<li class="breadcrumb-item active"><?=$message_type_id == MESSAGE_TYPE_MMS ? 'SMS': 'WhatsApp' ?></li>
		</ol>
	</nav>
</div>


<?= $template_selection_block ?>

    <?php show_flash_message()?>

		<?= $table_block?>
