<?php defined('BYPSHOP') or die('Access denied'); 

$title = 'Каталог статей, блог';
$description = 'Наш блог предлагает целый каталог полезных статей и много интересной информации';
$keywords = 'Каталог, статьи, блог, информация';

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
	    <li><span itemscope="" itemprop="itemListElement" itemtype="http://schema.org/ListItem">Все статьи блога<meta itemprop="name" content="Все статьи блога"><link itemprop="item" href="<?=PATH?><?=$route?>"><meta itemprop="position" content="2"></span></li>
    </ul>


    <?php if($all_articles): ?>
        <?php foreach($all_articles as $item): ?>
		<div class="post_news">
		    <div class="post_img"><img src="<?=ARTICLESIMGMINI?><?=$item['img']?>" alt="" title="" /></div>
			<div class="post_info">
                <div class="post_name"><h2><a href="/<?=$item['url_alt']?>.html"><?=$item['name']?></a></h2></div>
                <div class="news_date"><?=$item['date']?></div>
				<div class="post_anons"><?=$item['anons']?></div>

     		</div>
            
		</div>
			
        <?php endforeach; ?>
        <?php if($pages_count > 1) pagination($page, $pages_count); ?>
    <?php else: ?>
        <p>Статей пока нет!</p>
    <?php endif; ?>
	<div class="clr"></div>
	</div>
	</div>
</div>
<?php include("includes/footer.php"); ?>