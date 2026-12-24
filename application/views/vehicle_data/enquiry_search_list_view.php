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

 <?php if(!empty($enquiries)) : ?>

     <select id="searched_enquiry" name="searched_enquiry" class="my-dropdown"  size="5">
       <?php foreach ($enquiries as $enquiry): ?>
         <?php
          $tkns =  array();
          if($enquiry->id) {
            $tkns[] = get_enquiry_number_formatted($enquiry->id);
          }
          if($enquiry->company) {
            $tkns[] = $enquiry->company;
          }
          if($enquiry->contact_name) {
            $tkns[] = $enquiry->contact_name;
          }
          if($enquiry->phone) {
            $tkns[] = $enquiry->phone;
          }
          if($enquiry->email) {
            $tkns[] = $enquiry->email;
          }
          $enquiry_details = !empty($tkns) ? @implode(" | ", $tkns) :'';

          ?>
         <?php if($enquiry_details): ?>
           <?php $json_enquiry = htmlspecialchars(json_encode($enquiry), ENT_QUOTES, 'UTF-8'); ?>
           <option  title="<?=$enquiry_details?>" value='<?=$json_enquiry?>'><?=$enquiry_details?><hr></option>
        <?php endif; ?>
       <?php endforeach; ?>

       </select>
  <?php else: ?>
    <span> No enquiry found. </span>
 <?php endif; ?>
