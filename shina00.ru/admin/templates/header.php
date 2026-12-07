<?php
/*
=====================================================
 BYPCMS - Система управления сайтом
-----------------------------------------------------
 http://www.bypcms.ru/
-----------------------------------------------------
 Copyright (c) 2011
=====================================================
 Данный код защищен авторскими правами
=====================================================
 Файл: header.php
-----------------------------------------------------
 Назначение: админпанель -> Шапка страницы
=====================================================
*/

defined('BYPSHOP') or die('Access denied');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link rel="stylesheet" href="../views/bypshop/css/font-awesome/css/font-awesome.min.css" type="text/css" media="screen" />
<link rel="stylesheet" href="../views/bypshop/fancybox/jquery.fancybox.min.css" type="text/css" media="screen" />
<link rel="stylesheet" type="text/css" href="<?=ADMIN_TEMPLATE?>style.css" />
<script type="text/javascript" src="<?=ADMIN_TEMPLATE;?>js/jquery-1.7.2.min.js"></script>

<!-- Add fancybox3 -->
<script src="../views/bypshop/fancybox/jquery.fancybox.min.js"></script>

<script type="text/javascript" src="<?=ADMIN_TEMPLATE;?>js/jquery-ui-1.9.2.custom.min.js"></script>
<script type="text/javascript" src="<?=ADMIN_TEMPLATE;?>js/jquery.cookie.js"></script>
<script type="text/javascript" src="<?=ADMIN_TEMPLATE;?>js/workscripts.js"></script>
<?php 
	$jsscript = scandir("".JSSCRIPT."");
	if($jsscript[2]){ 
			
    	foreach($jsscript as $js) { 
    	    if(!is_dir('./' . $js)) {
?>
<script type="text/javascript" src="<?=PATHADMIN;?>js/<?=$js?>"></script>				      
<?php       }
		}
    }
?>
<script type="text/javascript" src="<?=ADMIN_TEMPLATE;?>js/ckeditor/ckeditor.js"></script>
<script type="text/javascript" src="<?=ADMIN_TEMPLATE;?>js/ajaxupload.js"></script>
<script type="text/javascript" src="<?=ADMIN_TEMPLATE;?>js/checkbox.js"></script>
<script type="text/javascript" src="<?=ADMIN_TEMPLATE;?>js/script.js"></script> <!-- informer, -->
<script src="https://api-maps.yandex.ru/2.1/?lang=ru_RU" type="text/javascript"></script>
<script src="../views/bypshop/js/maskedinput.min.js" ></script> <!-- telefon -->
<script>
	    jQuery(function($){
            jQuery(".phonez").mask("+7(999) 999-9999");
        });
</script>
<script>
$(document).ready(function() {
  $("[data-toggle]").click(function() {
    var toggle_el = $(this).data("toggle");
    $(toggle_el).toggleClass("open-sidebar");
  });
     
});
 
$(".swipe-area").swipe({
    swipeStatus:function(event, phase, direction, distance, duration, fingers)
        {
            if (phase=="move" && direction =="right") {
                 $(".container").addClass("open-sidebar");
                 return false;
            }
            if (phase=="move" && direction =="left") {
                 $(".container").removeClass("open-sidebar");
                 return false;
            }
        }
});
</script>
<link href="https://fonts.googleapis.com/css?family=Yanone+Kaffeesatz" rel="stylesheet">
<title>Панель администратирования</title>
</head>

<body>
<div class="admin_panel">
<div class="container">
    <div id="sidebar">
        <div class="am_h3"><h3>Настройки</h3></div>                   
                       <div class="menu_td"><i class="fa fa-cog fa-fw" aria-hidden="true"></i> <a <?=active_url("view=options")?> href="?view=options">Основные настройки</a></div>
					   <div class="menu_td"><i class="fa fa-cog fa-fw" aria-hidden="true"></i> <a <?=active_url("view=users")?> href="?view=users">Пользователи</a></div>
                       <div class="menu_td"><i class="fa fa-cog fa-fw" aria-hidden="true"></i> <a <?=active_url("view=pages")?> href="?view=pages">Страницы</a></div>
                       

                    <div class="am_h3"><h3>Утилиты</h3></div>
                       <div class="menu_td"><i class="fa fa-newspaper-o fa-fw" aria-hidden="true"></i> <a <?=active_url("view=news")?> href="?view=news">Новости</a></div>
                       <div class="menu_td"><i class="fa fa-newspaper-o fa-fw" aria-hidden="true"></i> <a <?=active_url("view=informers")?> href="?view=informers">Информеры</a></div>
                       <div class="menu_td"><i class="fa fa-newspaper-o fa-fw" aria-hidden="true"></i> <a <?=active_url("view=articles")?> href="?view=articles">Каталог статей</a></div>
					   
					<?php 
					    $shops = scandir("".SHOPS."");
						if($shops[2]){ ?>
							<div class="am_h3"><h3>Товары</h3></div>
						<?php }
			
    				    foreach($shops as $shopl) { 
    				    if(!is_dir('./' . $shopl)) {
						$shopf=str_replace(".php","",$shopl);
						$shoplng = include ("language/".$shopl."");
					?>
					<div class="menu_td"><i class="fa fa-pencil fa-fw" aria-hidden="true"></i> <a <?=active_url("shop=".$shopf."")?> href="?shop=<?=$shopf?>"><?=$shoplng["SHOPSNAME"]?></a></div>					      
    				<?php    }
    				    }
					?>
					
					<?php 
					    $plugins = scandir("".PLUGINS."");
						if($plugins[2]){ ?>
							<div class="am_h3"><h3>Плагины</h3></div>
						<?php }
			
    				    foreach($plugins as $plugin) { 
    				    if(!is_dir('./' . $plugin)) {
						$plug=str_replace(".php","",$plugin);
						$pluglng = include ("language/".$plugin."");
					?>
					<div class="menu_td"><i class="fa fa-pencil fa-fw" aria-hidden="true"></i> <a <?=active_url("plag=".$plug."")?> href="?plag=<?=$plug?>"><?=$pluglng["PLAGINSNAME"]?></a></div>					      
    				<?php    }
    				    }
					?>
	<div class="swipe-area"></div>
        <a href="#" data-toggle=".container" id="sidebar-toggle">
            <span class="bar"></span>
            <span class="bar"></span>
            <span class="bar"></span>
    </a>
	<div class="lfbr-bottom"></div>
    </div>
	
    <div class="main-content">        
        <div class="content">
		
        <div class="inform">
	        <div class="login_admin">Вы вошли как: <b><?=$_SESSION['auth']['admin']?></b><br /> 
			<?php
			$ver = mysql_query("SELECT znachenie FROM options WHERE alt_name = 'my_version_script'");
			$v = mysql_fetch_array($ver);
			$version = $v["znachenie"];
			$scr = mysql_query("SELECT znachenie FROM options WHERE alt_name = 'my_script'");
			$sc = mysql_fetch_array($scr);
			$myscript = $sc["znachenie"];
			$lcn = mysql_query("SELECT znachenie FROM options WHERE alt_name = 'license'");
			$ln = mysql_fetch_array($lcn);
			$licinse = $ln["znachenie"];
			$html = file_get_contents('https://bypcms.ru/version_'.$myscript.'?key='.$licinse.'');

            if($html) {			
			    if($version == $html) { echo "Текущая версия ".$myscript." $version"; } else { echo "Доступная версия ".$myscript." $html - <a href=\"?view=update\">обновить</a>"; }
            }
             
			?>
			</div>			
            <div class="admin_logout"><a href="<?=PATH?>admin/?view=pages">Главная</a><a target=_blank href="<?=PATH?>">Просмотр сайта</a><a href="?do=logout">Выход</a></div>
		    <div class="inform_block">
			<?php foreach($plugins as $plugin) { 
    				    if(!is_dir('./' . $plugin)) {
						$plug=str_replace(".php","",$plugin);
						if($plug == "callback") { ?>
			    <a href="?plag=callback&status=show" title="Обратный звонок">
			    <div class="block_callback"><i class="fa fa-phone" aria-hidden="true"></i><div class="count_callback"><?php echo $call = count_callback_new(); ?></div>
			    </div>
				</a>
			<?php } } } ?>	
			</div>
		</div>
		<div class="content-inner">
            <?php if($_GET["plag"]) { $pluglng = include ("language/".$_GET["plag"].".php"); } ?>