
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title><?=isset($heading) ? $heading : '';?></title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link id="favicon" href="<?=IMAGE_URL?>favicon.png" rel="icon">
  <link href="<?=IMAGE_URL?>apple-touch-icon.png" rel="apple-touch-icon">


  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <link href="<?=base_url('resources/assets/vendor/bootstrap/css/bootstrap.min.css')?>" rel="stylesheet">
  <link href="<?=base_url('resources/assets/vendor/bootstrap-icons/bootstrap-icons.css')?>" rel="stylesheet">

  <link href="<?=base_url('resources/assets/vendor/simple-datatables/style.css')?>" rel="stylesheet">


  <link href="<?=base_url('resources/assets/css/style.css')?>" rel="stylesheet">
  <link href="<?=base_url('resources/css/main.css')?>" rel="stylesheet">




  <?php if (isset($vendor_css_files)): ?>
    <?php foreach($vendor_css_files as $css_file): ?>
      <link href="<?=base_url('resources/assets/vendor/'.$css_file.'.css')?>" rel="stylesheet">
    <?php endforeach; ?>
  <?php endif; ?>

  <?php
    if (isset($css_files)) {
      foreach($css_files as $css_file) {
        echo stylesheet($css_file);
      }
    }

  ?>
  <script >
        var BASE_URL = "<?=base_url() ?>";
        var CURRENT_URL = "<?=current_url() ?>";
        var IMAGE_URL = "<?=IMAGE_URL?>";

    </script>

</head>

<body class="<?= isset($is_nav_collapsed) && $is_nav_collapsed ? 'toggle-sidebar': ''?>">
  <?php $has_nav = false ?>
  <?php if (isset($top_nav) && $top_nav): ?>
    <?php $has_nav = true;
     echo $top_nav; ?>
  <?php endif; ?>
  <?php if (isset($left_nav) && $left_nav): ?>
    <?=$left_nav?>
  <?php endif; ?>



  <main  id="<?= $has_nav? "main": "main1"?>" class="main">

    <?php if (isset($page)): ?>
        <?=$page?>
    <?php endif; ?>

    <!--Visible only on xs -->
   <span class="d-none d-lg-block" id="only_lg"></span>

  </main><!-- End #main -->

  <!-- ======= Footer =======  #f0f3fb;-->
  <?php if (isset($show_footer) && $show_footer): ?>
    <footer id="footer" class="footer crm-footer"  >
      <div class="copyright">
        &copy; Copyright <strong><span>CV Electronics</span></strong>. All Rights Reserved
      </div>
    </footer>
  <?php endif; ?>

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

    <script src="<?=base_url('resources/assets/vendor/bootstrap/js/bootstrap.bundle.min.js')?>"></script>
    <script src="<?=base_url('resources/assets/js/main.js')?>"></script>

  <?php

    if (isset($js_files)) {
      foreach($js_files as $js_file) {
        echo javascript($js_file);
      }
    }
  ?>
  <?php if (isset($vendor_js_files)): ?>
    <?php foreach($vendor_js_files as $js_file): ?>
      <script src="<?=base_url('resources/assets/vendor/'.$js_file.'.js')?>"></script>
    <?php endforeach; ?>
  <?php endif; ?>

  <?php if (isset($script_block)): ?>
    <?= $script_block?>
  <?php endif; ?>

  <script>
  var $j = jQuery.noConflict();
  $j(document).ready(function() {
    $j('body').on('click','.toggle-sidebar-btn',function(event) {
      if(!$j('#only_lg').is(":visible")) {
        //not desktop
        return;
      }
      var is_nav_collapsed = $j("body").hasClass("toggle-sidebar") ? 1 : 0;
      var url = BASE_URL+"ajax_util/toggle_nav/"+is_nav_collapsed;
      crm.util.ajax_exec('main',  url, {});
    });
  });

  </script>


</body>

</html>
