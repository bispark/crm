<div class="card info-card revenue-card shadow">


  <div class="card-body">
    <div class=" d-flex justify-content-between align-items-center">
      <h5 class="card-title">Engineers </h5>
      <button type="button" class="btn btn-outline-primary border-0 btn-lg " id="expand_engineers_list_button" style="display:<?=$is_engineers_list_block_collapsed ? 'block': 'none' ?>;">
  	    <i class="bi bi-chevron-down"></i>
  	  </button>
      <button type="button" class="btn btn-outline-primary border-0 btn-lg " id="collapse_engineers_list_button" style="display:<?=$is_engineers_list_block_collapsed ? 'none': 'block' ?>;">
        <i class="bi bi-chevron-up"></i>
      </button>
    </div>

    <ul class="list-group"  id="engineers_list_block" style="display:<?=$is_engineers_list_block_collapsed ? 'none': 'block' ?>;">
      <?php foreach ($engineers as $engineer): ?>
        <?php $style = !$engineer->is_available ? "color:red;" : ""; ?>
        <?php /*
        <a href="<?=site_url('admin/workflow/engineer_incomplete_jobs/'.$engineer->id)?>" style= "<?=$style?>"><?=ucwords_null($engineer->first_name. " ".$engineer->last_name)?></a>
*/ ?>
      <a href="<?=site_url('admin/workflow/engineer_jobs_open/'.$engineer->id)?>" style= "<?=$style?>"><?=ucwords_null($engineer->first_name. " ".$engineer->last_name)?></a>
        <li class="list-group-item d-flex justify-content-between align-items-center">
          In All Queue
          <span><?=$engineer->n_jobs_in_queue ?></span>
        </li>

        <li class="list-group-item d-flex justify-content-between align-items-center">
          In Progress
          <span><?=$engineer->n_jobs_in_progress ?></span>
        </li>
        <li class="list-group-item d-flex justify-content-between align-items-center">
          Completed Today
          <span><?=$engineer->n_jobs_completed_today ?></span>
        </li>

      <?php endforeach; ?>



    </ul><!-- End Default List group -->

  </div> <!--end of card body -->

</div>
