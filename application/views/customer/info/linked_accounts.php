<div class="card">
  <div class="card-body">

    <div class=" d-flex justify-content-between align-items-center">
      <h5 class="card-title">Linked Accounts </h5>

        <a href="#" class="edit_linked_account_btn" title="Edit" data-customer_id="<?=$parent_customer_id?>">
          <i style="margin-left:10px" class="bi bi-link-45deg"></i>
        </a>

    </div>
    <ul class="list-group">
      <?php if (empty($linked_accounts)): ?>
        <li class="list-group-item d-flex justify-content-between align-items-center">
          No linked accounts.
        </li>

      <?php else: ?>

        <?php foreach ($linked_accounts as $o): ?>
          <?php if($o->linked_customer_id != $customer->id): ?>
            <li class="list-group-item d-flex justify-content-between align-items-center">
              <div>
               <a class="pe-3" target="_blank" href="<?=$customer_view_url."?q=".$o->linked_customer_id?>"><?=$o->linked_customer_id?></a>

               <a class=" " href="<?=site_url('customer/details/'.$o->linked_customer_id)?>">
                <?=ucwords_null($o->linked_customer_company ? $o->linked_customer_company : 'No Name' )?>
                <?php if($o->linked_customer_id == $parent_customer_id): ?>
                  *
                <?php endif; ?>
               </a>
             </div>


                  <a href="#" title="Delete" class="delete_linked_account_btn" data-linked_account_id="<?=$o->linked_account_id?>" ><i  class="bi bi-trash ms-2 "></i></a>
            
            </li>
        <?php endif; ?>
       <?php endforeach; ?>

     <?php endif; ?>

    </ul>

  </div>
</div>
