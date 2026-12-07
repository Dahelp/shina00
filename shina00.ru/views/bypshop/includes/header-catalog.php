
<?php include("lastmodified.php"); ?>
<!DOCTYPE html>
<html lang="ru">
<head>
<?php if($goods['ghide'] =="lock") { ?>
    <meta name="robots" content="noindex, nofollow" />
<?php } ?>

<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width">
<title><?=$title?></title>
<meta name="description"  content="<?=$description?>" />
<meta name="keywords"  content="<?=$keywords?>" />
<link rel="canonical" href="<?=PATH?><?php if($route !="") { echo "".$route."".PREFIX.""; } ?>" />
<base href="<?=PATH?>" />
<link rel="shortcut icon" href="../views/bypshop/images/favicon.ico" type="image/x-icon" />
<link rel="stylesheet" href="../views/bypshop/css/font-awesome/css/font-awesome.min.css" type="text/css" media="screen" />
<link rel="stylesheet" href="../views/bypshop/fancybox/jquery.fancybox.min.css" type="text/css" media="screen" />
<link rel="stylesheet" href="../views/bypshop/css/style.css" type="text/css" media="screen" />
<link href='https://fonts.googleapis.com/css?family=PT+Sans' rel='stylesheet' type='text/css'>


<script src="../views/bypshop/js/jquery-3.3.1.min.js"></script>
<script src="../views/bypshop/fancybox/jquery.fancybox.min.js"></script>
<script src="../views/bypshop/js/jquery.tools.min.js"></script>
<script src="../views/bypshop/js/jquery.cookie.js"></script>
<script>
(function($){
  $(function() {
    $('.menu_icon').on('click', function() {
      $(this).closest('.menu').toggleClass('menu_state_open');
    });
  });
})(jQuery);
</script>

<script src="../views/bypshop/js/jquery-ui.js"></script>

<script src="../views/bypshop/js/scrolnewprod_suckertree_6pic.js"></script> <!-- left menu -->
<script src="../views/bypshop/js/workscripts.js"></script>

<?php include("metrika.php");?></div>
</head>
<body>
    <div class="wrapper">
        <div class="mains">
		    <div class="header">
			    <div class="shapka">
				    <?php include("shapka.inc.php"); ?>					
				</div>


						<?php include("menu_top.inc.php"); ?>
<!-- ?php include("informations.php"); ?-->
			
			</div>