<?php defined('BYPSHOP') or die('Access denied'); 

$title="".$get_page['title']."";
if($title == '') {$title = $get_page['name'];}
include("includes/header.php"); ?>

<div class="contentwrapper">
<?php include("includes/leftbar.php"); ?>
	<div class="content">
	<?php if(!empty($_SESSION['total_quantity'])): ?>
					    <?php include("includes/korzina_mobile.php");?>
					<?php endif; ?>
	    <div class="cont_index">
        <ul class="kroshka" itemscope="" itemtype="http://schema.org/BreadcrumbList">
        <li><span itemscope="" itemprop="itemListElement" itemtype="http://schema.org/ListItem"><a itemprop="item" href="<?=PATH?>"><meta itemprop="name" content="Главная"><i class="fa fa-home"></i><meta itemprop="position" content="1"></a></span></li> / 
	    <li><span itemscope="" itemprop="itemListElement" itemtype="http://schema.org/ListItem"><?=$get_page['name']?><meta itemprop="name" content="<?=$get_page['name']?>"><link itemprop="item" href="<?=PATH?><?=$route?>"><meta itemprop="position" content="2"></span></li>
    </ul>
    <?php if($get_page): ?>
        <h1><?=$get_page['name']?></h1>
        <?=$get_page['text']?>
		<div class="clr"></div>
    <?php else: ?>
        <p>Такой страницы нет!</p>
    <?php endif; ?>
	</div>
	</div>
</div>
<?php include("includes/footer.php"); ?>