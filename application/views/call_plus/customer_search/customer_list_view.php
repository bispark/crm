<style>
  .my-dropdown {
        /*width: 200px;*/ /* Set a fixed width */
        /* Or use relative units */
         width: 100%;
        /* You can also use max-width and min-width for responsiveness */
        /* max-width: 300px; */
        /* min-width: 300px; */

    }
</style>

 <?php if(!empty($customers)) : ?>

     <select id="searched_customer" name="searched_customer" data-call_uuid="<?=isset($call_uuid)? $call_uuid : ''?>" class="my-dropdown"  size="5">
       <?php foreach ($customers as $customer): ?>
          <?php $label = ucwords_null($customer->company).'|'.ucwords_null($customer->first_name. " ".$customer->last_name).'|'.$customer->email;?>
           <option  title="<?=$label?>" value="<?=$customer->id?>">
             <?=$label?><hr>
           </option>

       <?php endforeach; ?>

       </select>
  <?php else: ?>
    <span> No customers found. </span>
 <?php endif; ?>
