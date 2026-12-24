<style>
.page-link-current {
  color:#6c757d;
}

</style>
<?php
  function get_page_link_style ($page, $current_page, $pagination_link_db) {
    if ($page == $current_page) {
      return '<span class="page-link page-link-current" >'.$page.'</span>';
    }
    return '<a class="page-link" href="'.$pagination_link_db.$page.'">'.$page.'</a>';
  }

  $total_pages =  ceil($total_rows/$items_per_page);
#$current_page = $current_offset + 1;

  $has_prev = $current_page > 1;
  $prev_link = $pagination_link_db. ($current_page - 1);

  $has_next = $current_page * $items_per_page < $total_rows;
  $next_link = $pagination_link_db. ($current_page + 1);
?>

<nav aria-label="Page navigation" class="crm-pagination" >
  <ul class="pagination justify-content-end" >
    <?php if ($has_prev): ?>
      <li class="page-item">
        <a class="page-link" href="<?=$prev_link?>" aria-label="Previous">
          <span aria-hidden="true">«</span>
        </a>
      </li>
   <?php endif; ?>
   <?php
    for ($page =1; $page <=  $total_pages; $page =$page + $num_display_entries):?>
      <?php
      $first = $page;
      $last = $page + $num_display_entries - 1; ?>
      <?php for ($n = 0; $n < $num_display_entries; $n++): ?>
        <?php	if ($current_page >= $first && $current_page <= $last): ?>

            <?php if($page+$n <= $total_pages): ?>
              <li class="page-item"><?=get_page_link_style($page+$n, $current_page, $pagination_link_db)?></li>
            <?php endif; ?>


          <?php endif; ?>
      <?php endfor; ?>

  <?php endfor; ?>



    <?php if (	$has_next ): ?>
      <li class="page-item">
        <a class="page-link" href="<?=$next_link?>" aria-label="Next">
          <span aria-hidden="true">»</span>
        </a>
      </li>
    <?php endif; ?>
  </ul>
</nav><!-- End Pagination with icons -->
