<?php  $original_file_names_array = @explode(",", $im->original_file_names); ?>
<?php for ($i =  0; $i < count($original_file_names_array); $i++):?>
  <?php $original_file_name =  $original_file_names_array[$i];
    $encoded_file_name = im_get_file_name_from_original($original_file_names_array, $im->id, $i);
  ?>
  <?php if ($i == 0): ?>
    <?php if($original_file_name): ?>
      <br/>
    <?php endif;?>
  <?php endif; ?>

  <?=im_get_attachment_icon($encoded_file_name)?>
  <?php if($original_file_name): ?>

    <span class="mt-5"><?=$original_file_name?> </span>
    <a class="float-end" href="<?=site_url('auth/im_file/'.$im->id.'/'.$i)?>"><i class="bi bi-download text-white"></i> </a>
    <br/>
    <br/>

  <?php endif; ?>
<?php endfor;?>


<?php if($im->content): ?>
  <?php if($im->original_file_names): ?>
    <br/>
  <?php endif; ?>
  <?=nl2br(im_decode($im->content))?> 
<?php endif; ?>
