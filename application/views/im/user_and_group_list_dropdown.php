<ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow messages" style="max-height:80vh; overflow-y: auto;">
           <li class="dropdown-header">
             Select a user or group to send message.
           </li>

           <?php foreach ($users_and_groups as $o): ?>
             <li>
               <hr class="dropdown-divider">
             </li>

             <li class="message-item">
               <a href="<?=site_url("im/index/".$o->im_type."/".$o->id)?>">
                 <?php if($o->im_type == "user"): ?>
                   <img style="width:30px;" src="<?=get_profile_image_url($o->id, $o->avatar)?>" alt="avatar" >
                   <div>
                     <h4><?=ucwords_null($o->first_name. " ".$o->last_name)?></h4>
                   </div>
                 <?php else: ?>


                   <div class="d-flex  align-items-center">
                     <?=im_get_group_icon($o->id,'font-size: 1.7rem;  margin-left: 0.9rem;')?>
                      <h4 style="margin-left: 1.2rem"><?=ucwords_null($o->name)?></h4>
                   </div>
               <?php endif;?>
               </a>
             </li>
           <?php endforeach; ?>


    </ul><!-- End Messages Dropdown Items -->
