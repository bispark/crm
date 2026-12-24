<style>
       .custom-checkbox  {
          color: #198754;
           border-color: #198754;
       }

</style>
<?php if($traffic_light) :?>
<div class="card info-card revenue-card shadow" >
  <div class="card-body d-flex justify-content-between align-items-right"  >
    <div></div>
    <div >
          Frequency - <img  style="width:250px;"  src="<?=IMAGE_URL?><?=$traffic_light?>" alt="customer score"/> <?=$customer_score?>

    </div>

  </div> <!-- end of card body -->
</div>
<?php endif; ?>
