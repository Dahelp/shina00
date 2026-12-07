
<?php include("lastmodified.php"); ?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width">
<title><?=$title?></title>
<meta name="description"  content="<?=$description?>" />
<meta name="keywords"  content="<?=$keywords?>" />
<link rel="canonical" href="<?=PATH?><?php if($route !="") { echo "".$route."".PREFIX.""; } ?>" />
<?php if($goods['name'] !="") { ?>
    <meta property="og:title" content="<?=$goods['name']?>"/>
	<meta property="og:description" content="<?=$description?>"/>
	<meta property="og:image" content="<?=PRODUCTIMG?><?=$goods['img']?>"/>
	<meta property="og:type" content="SHINA00"/>
	<meta property="og:url" content= "<?=PATH?><?=$route?>" />
<?php } 
else { ?>
<meta property="og:title" content="<?php echo $title; ?>"/>
<meta property="og:description" content="<?php echo $description; ?>"/>
<meta property="og:image" content="../views/bypshop/images/logo.png"/>
<meta property="og:type" content="SHINA00"/>
<meta property="og:url" content= "<?=PATH?><?=$route?>" />
<?php } ?>
<meta name="geo.placename" content="ул. Комунальная, 26, стр. 2, Климовск, Московская область, Россия, 119021" />
<meta name="geo.position" content="55.360413;37.562371" />
<meta name="geo.region" content="RU-Московская область" />
<meta name="ICBM" content="55.360413, 37.562371" />
<base href="<?=PATH?>" />
<link rel="shortcut icon" href="../views/bypshop/images/favicon.ico" type="image/x-icon" />
<link rel="stylesheet" href="../views/bypshop/css/font-awesome/css/font-awesome.min.css" type="text/css" media="screen" />
<link rel="stylesheet" href="../views/bypshop/fancybox/jquery.fancybox.min.css" type="text/css" media="screen" />
<link rel="stylesheet" href="../views/bypshop/css/style.css" type="text/css" media="screen" />
<link href='https://fonts.googleapis.com/css?family=PT+Sans' rel='stylesheet' type='text/css'>
<script src="../views/bypshop/js/jquery-3.3.1.min.js"></script>
<script src="../views/bypshop/fancybox/jquery.fancybox.min.js"></script>
<script src="../views/bypshop/js/jquery.cookie.js"></script>
<script> var query = '<?=$_SERVER['QUERY_STRING']?>';</script>
<script src="../views/bypshop/js/scrolnewprod_suckertree_6pic.js"></script>

<script>
(function($){
  $(function() {
    $('.menu_icon').on('click', function() {
      $(this).closest('.menu').toggleClass('menu_state_open');
    });
  });
})(jQuery);
</script>

<meta name="yandex-verification" content="f6c268fda21c32d4" />
<meta name="google-site-verification" content="KUR9NN49Z9sPS0xdDn4-RunxjNssQ16a6ECnbeCWmbo" />
<meta name='wmail-verification' content='1de168d1913195b3eebe2ad781a87e27' />
<meta name="msvalidate.01" content="2F95E77F8A89EF8607689E608EF458C9" />
<meta name="0d2949366e8c43b6bdf382444d82702f" content="">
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
					<!--?php include("informations.php"); ?-->    
							
			</div>
