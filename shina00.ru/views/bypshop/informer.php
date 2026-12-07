<?php defined('BYPSHOP') or die('Access denied'); 

$title="".$text_informer['title']."";
if($title == '') {$title = "".$text_informer['name']."";}
$description="".$text_informer['description']."";
$keywords="".$text_informer['keywords']."";

include("includes/header.php"); ?>
<div class="contentwrapper">
<?php include("includes/leftbar.php"); ?>
	<div class="content">
    <?php if(!empty($_SESSION['total_quantity'])): ?>
		<?php include("includes/korzina_mobile.php");?>
	<?php endif; ?>
	    <div class="cont_index">
<div class="kroshka">
  <a href="/">Главная</a> / <span><?=$text_informer['informer_name']?></span> / <span><?=$text_informer['link_name']?></span>
</div>
    <ul class="kroshka" itemscope="" itemtype="http://schema.org/BreadcrumbList">
        <li><span itemscope="" itemprop="itemListElement" itemtype="http://schema.org/ListItem"><a itemprop="item" href="<?=PATH?>"><meta itemprop="name" content="Главная"><i class="fa fa-home"></i><meta itemprop="position" content="1"></a></span></li> / 
		<li><span itemscope="" itemprop="itemListElement" itemtype="http://schema.org/ListItem"><?=$text_informer['informer_name']?><meta itemprop="name" content="<?=$text_informer['informer_name']?>"><meta itemprop="position" content="2"></a></span></li> / 
	    <li><span itemscope="" itemprop="itemListElement" itemtype="http://schema.org/ListItem"><?=$text_informer['link_name']?><meta itemprop="name" content="<?=$text_informer['link_name']?>"><link itemprop="item" href="<?=PATH?><?=$route?>"><meta itemprop="position" content="3"></span></li>
    </ul>
    <?php if($text_informer): ?>
        <h1><?=$text_informer['link_name']?></h1>
        <?=$text_informer['text']?>
    <?php else: ?>
        <p>Такой страницы нет!</p>
    <?php endif; ?>
	</div>
	</div>
</div>

<?php include("includes/footer.php"); ?>