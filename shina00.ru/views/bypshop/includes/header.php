<?php include("lastmodified.php"); ?>
<!DOCTYPE html>
<html lang="ru">
<head>
<?php if($goods['ghide'] =="lock") { ?>
    <meta name="robots" content="noindex, nofollow" />
<?php } ?>
<?php if($_SERVER['REQUEST_URI'] =="/sitemap.html") { ?>
    <meta name="robots" content="noindex, nofollow" />
<?php } ?>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width">
<title><?=$title?></title>
<meta name="description"  content="<?=$description?>" />
<meta name="keywords"  content="<?=$keywords?>" />
<link rel="canonical" href="<?php if($route == $_SERVER['REQUEST_URI']) { ?><?=PATH?><?=$route?><?=PREFIX?> <?php }else { ?>https://<?=$_SERVER['SERVER_NAME']?><?=$_SERVER['REQUEST_URI']?><?php } ?>" />
<base href="<?=PATH?>" />
<link rel="shortcut icon" href="../views/bypshop/images/favicon.ico" type="image/x-icon" />
<link rel="stylesheet" href="../views/bypshop/css/bootstrap/css/bootstrap.css" type="text/css" media="screen" />
<link rel="stylesheet" href="../views/bypshop/css/font-awesome/css/font-awesome.min.css" type="text/css" media="screen" />

<link rel="stylesheet" href="../views/bypshop/css/select2-bootstrap-5-theme.min.css" type="text/css" media="screen" />
<link rel="stylesheet" href="../views/bypshop/fancybox/jquery.fancybox.min.css" type="text/css" media="screen" />
<link rel="stylesheet" href="../views/bypshop/css/style.css" type="text/css" media="screen" />
<link href='https://fonts.googleapis.com/css?family=PT+Sans' rel='stylesheet' type='text/css'>
<script>
(function($){
  $(function() {
    $('.menu_icon').on('click', function() {
      $(this).closest('.menu').toggleClass('menu_state_open');
    });
  });
})(jQuery);
</script>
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
<meta name="yandex-verification" content="397f3a60bb5b5d9e" />
<script src="../views/bypshop/js/jquery-ui.js"></script>
<script src="../views/bypshop/js/scrolnewprod_suckertree_6pic.js"></script> <!-- left menu -->
<style type="text/css">	
			:root {
				--a: #efab2e;
				--blue: #007bff;
				--indigo: #6610f2;
				--purple: #6f42c1;
				--pink: #e83e8c;
				--red: #dc3545;
				--orange: #fd7e14;
				--yellow: #ffc107;
				--green: #28a745;
				--teal: #20c997;
				--cyan: #17a2b8;
				--white: #fff;
				--gray: #6c757d;
				--gray-dark: #343a40;
				--primary: #C0392B;
				--hov-primary: #C0392B;
				--soft-primary: rgba(230,46,4,0.15);
				--secondary: #8f97ab;
				--soft-secondary: rgba(143, 151, 171, 0.15);
				--success: #198754;
				--soft-success: rgba(10, 187, 117, 0.15);
				--info: #25bcf1;
				--soft-info: rgba(37, 188, 241, 0.15);
				--warning: #ffc519;
				--soft-warning: rgba(255, 197, 25, 0.15);
				--danger: #e31720;
				--soft-danger: rgba(239, 72, 106, 0.15);
				--light: #f2f3f8;
				--dark: #111723;
				--soft-dark: rgba(42, 50, 66, 0.15);
				--breakpoint-xs: 0;
				--breakpoint-sm: 576px;
				--breakpoint-md: 768px;
				--breakpoint-lg: 992px;
				--breakpoint-xl: 1200px;
				--font-family-sans-serif: -apple-system, BlinkMacSystemFont, "Segoe UI",
					Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif,
					"Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol",
					"Noto Color Emoji";
				--font-family-monospace: SFMono-Regular, Menlo, Monaco, Consolas,
					"Liberation Mono", "Courier New", monospace;
			}
		</style>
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
<?php include("metrika.php");?>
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