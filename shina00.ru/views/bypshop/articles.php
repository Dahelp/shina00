<?php defined('BYPSHOP') or die('Access denied'); 

$title = "".$articles_text["title"]."";
$description = "".$articles_text["description"]."";
$keywords = "".$articles_text["keywords"]."";

include("includes/header.php");   ?>

<div class="contentwrapper">
<?php include("includes/leftbar.php"); ?>
	<div class="content">
	<?php if(!empty($_SESSION['total_quantity'])): ?>
					    <?php include("includes/korzina_mobile.php");?>
					<?php endif; ?>
	    <div class="cont_index">

    <ul class="kroshka" itemscope="" itemtype="http://schema.org/BreadcrumbList">
        <li><span itemscope="" itemprop="itemListElement" itemtype="http://schema.org/ListItem"><a itemprop="item" href="<?=PATH?>"><meta itemprop="name" content="Главная"><i class="fa fa-home"></i><meta itemprop="position" content="1"></a></span></li> / 
		<li><span itemscope="" itemprop="itemListElement" itemtype="http://schema.org/ListItem"><a itemprop="item" href="<?=PATH?>blog<?=PREFIX?>"><span itemprop="name">Блог</span><meta itemprop="position" content="2"></a></span></li> / 
	    <li><span itemscope="" itemprop="itemListElement" itemtype="http://schema.org/ListItem"><?=$articles_text["name"]?><meta itemprop="name" content="<?=$articles_text["name"]?>"><link itemprop="item" href="<?=PATH?><?=$route?>"><meta itemprop="position" content="3"></span></li>
    </ul>
	<article itemscope itemtype="http://schema.org/NewsArticle">
<h1 itemprop="headline"><?=$articles_text["name"]?></h1>
<div class="articles_p">
<p><?=$articles_text["date"]?></p>
<?php if($articles_text["img"]) { ?><img src="<?=ARTICLESIMG?><?=$articles_text["img"]?>" alt="<?=$articles_text["name"]?>" title="<?=$articles_text["name"]?>" class="articlimg" /><?php } ?>
<span itemprop="articleBody"><?=$articles_text["text"]?></span>
  </div>
  </article>
   </div></div></div>
<?php include("includes/footer.php"); ?>
