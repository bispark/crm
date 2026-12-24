
<?php /*
<script>
function get_folder_url (status_id) {
	return "<?=site_url('short_message/index/')?>"+status_id + "/" + "<?=$message_type_id?>";
}
</script>
*/ ?>
<?php
$title_phone = $message_type_id == MESSAGE_TYPE_MMS ? $this->config->item('short_message_title_phone'): $this->config->item('whatsapp_title_phone');
?>
<div class="pagetitle"> <h1><?=$message_type_id == MESSAGE_TYPE_MMS ? 'Short Messages': 'WhatsApp' ?></h1></div>
<div class="d-flex justify-content-start align-items-center">
	<h3> <?=$title_phone ?> </h3>
		<a href="#"  class="copy_btn mb-2" onclick="  navigator.clipboard.writeText('<?=$title_phone?>')">
			<i style=" margin-left:10px" class="bi bi-clipboard"></i>
		</a>
</div>

<?= $template_selection_block ?>

<?php show_flash_message()?>

<?= $table_block?>
