
<section>
  <div class="row">
    <div class="card ">
      <div class="card-body">
        <h5 class="card-title"></h5>
         <form action="<?=site_url('fleet_detail/index')?>" class="needs-validation" novalidate method="post" accept-charset="utf-8">
           <div class="row mb-3">


                   <label for="filter_haulier" class="col-sm-1 col-form-label">Haulier</label>

                   <div class="col-8 col-sm-4 ">
                     <select name="filter_haulier" id= "filter_haulier"  class="form-select" aria-label=""  >
											 	<option value="" <?=!$filter_haulier ? "selected" : ""?>>All (<?=array_sum($haulier_count_assoc)?>)</option>
											 <?php foreach ($haulier_count_assoc as $haulier=>$count): ?>
                         <option  value="<?=$haulier?>" <?=$filter_haulier && ($filter_haulier == $haulier) ? "selected" : ""?>><?=ucwords_null($haulier)?> (<?=$count?>) </option>
                       <?php endforeach; ?>
                     </select>
                   </div>

                   <label for="filter_make" class="col-sm-1 col-form-label">Make</label>

                   <div class="col-8 col-sm-4 ">
                     <select name="filter_make" id= "filter_make"  class="form-select" aria-label=""  >
											 	<option value="" <?=!$filter_make ? "selected" : ""?>>All (<?=array_sum($make_count_assoc)?>)</option>
											 <?php foreach ($make_count_assoc as $make=>$count): ?>
                         <option  value="<?=$make?>" <?=$filter_make && ($filter_make == $make) ? "selected" : ""?>><?=ucwords_null($make)?> (<?=$count?>) </option>
                       <?php endforeach; ?>
                     </select>
                   </div>


                   <div class="col-sm-2">
                     <button type="submit" class="btn btn-outline-primary  my-2 my-sm-0"><i class="bi bi-arrow-right"></i></button>
                     <?php if($filter_haulier || $filter_make) :?>
                       <button type="submit" name="clear" value="clear" class="btn btn-outline-secondary ms-2">&times;</button>
                     <?php endif;?>
                   </div>




           </div>
         </form>

      </div> <!-- end of card body -->
    </div> <!-- end of card -->

  </div> <!--end of row-->
</section>
