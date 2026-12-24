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

 <?php if(!empty($addresses)) : ?>

     <select id="searched_address" name="searched_address" class="my-dropdown"  size="5">
       <?php foreach ($addresses as $address): ?>
         <option title="<?=$address->Text?>|<?=$address->Description?>" value="<?=$address->Id?>"><?=$address->Text?>|<?=$address->Description?><hr></option>
       <?php endforeach; ?>

       </select>
  <?php else: ?>
    <span> No address found. </span>
 <?php endif; ?>
