

<div class="d-flex justify-content-between align-items-center">

	<div class="pagetitle "><h1>Availabilities ~ <?=ucwords_null($user->first_name. " ".$user->last_name)?></h1>
		<nav>
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="<?=site_url('admin/user')?>">Users</a></li>
				<li class="breadcrumb-item active">Availabilities</li>
			</ol>
		</nav>
	</div>
</div>



		<?= $standard_availability_block?>
		<?php show_flash_message()?>

		<div class="d-flex justify-content-between align-items-center mb-4">
			<h5 class="card-title">Day Specific Availabilities</h5>
			<?php /*
			<button type="button"  class="btn btn-primary edit_availability_btn" data-default_date_ts = "<?=$ts?>" data-id="" data-user_id="<?=$user->id?>">+ New Availability</button>
			*/ ?>
		</div>

			<form name="dlg_form" id="dlg_form" action="post" onsubmit="return false;">
				<span id="dlg" class="closeable_dlg"></span>
			</form>

			<?=$calendar_block?>
