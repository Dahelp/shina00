<?php defined('BYPSHOP') or die('Access denied'); 

$title= "".$news_text['title']."";
$description = "".$news_text['title']."";
$keywords = "".$news_text['title']."";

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
		<li><span itemscope="" itemprop="itemListElement" itemtype="http://schema.org/ListItem"><a itemprop="item" href="<?=PATH?>news<?=PREFIX?>"><span itemprop="name">Все новости</span><meta itemprop="position" content="2"></a></span></li> / 
	    <li><span itemscope="" itemprop="itemListElement" itemtype="http://schema.org/ListItem"><?=$news_text['title']?><meta itemprop="name" content="<?=$news_text['title']?>"><link itemprop="item" href="<?=PATH?><?=$route?><?=PREFIX?>"><meta itemprop="position" content="3"></span></li>
    </ul>
    <?php if($news_text): ?>
        <h1><?=$news_text['title']?></h1>
        <div class="articles_p">
            <p><?=$news_text["date"]?></p>
			<img src="<?=NEWSIMG?><?=$news_text['img']?>" alt="<?=$news_text["name"]?>" title="<?=$news_text["name"]?>" class="articlimg" />
            <?=$news_text["text"]?> 
        </div>
    <?php else: ?>
        <p>Такой новости нет!</p>
    <?php endif; ?>
	</div>
	</div>
</div>
<?php include("includes/footer.php"); ?>