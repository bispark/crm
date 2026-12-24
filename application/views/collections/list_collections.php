<?php
/*
 * Created on July 31, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */
?>
<script>
var PICKUPS_UPDATE_URL = '<?=site_url('collections/list_pickups')?>';
var SPARES_SHIPMENT_UPDATE_URL = '<?=site_url('collections/list_spares_shipments')?>';
</script>

<style>
.checkbox-lg {
    transform: scale(2); /* Scales the checkbox to 2x its original size */
    -webkit-transform: scale(2); /* For Safari and Chrome */
    -moz-transform: scale(2); /* For Firefox */
    -o-transform: scale(2); /* For Opera */
    -ms-transform: scale(2); /* For IE */
}
</style>

<?=$nav_block?>
<div id="collection_table_block">
 <?=$collection_table_block?>
</div>
 <form name="dlg_form" id="dlg_form" action="post" onsubmit="return false;">
		<span id="dlg" class="closeable_dlg"></span>
	</form>

<script>
  setInterval(function(){
    refresh_collection_table();
  }, 5000);
</script>
