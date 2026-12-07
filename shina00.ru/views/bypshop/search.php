<?php defined('BYPSHOP') or die('Access denied'); 

$title="Результаты поиска";
include("includes/header.php"); 

?>

<div class="contentwrapper">
<?php include("includes/leftbar.php"); ?>
	<div class="content">
	<?php if(!empty($_SESSION['total_quantity'])): ?>
					    <?php include("includes/korzina_mobile.php");?>
					<?php endif; ?>

	    <div class="cont_index">
		<ul class="kroshka" itemscope="" itemtype="http://schema.org/BreadcrumbList">
            <li><span itemscope="" itemprop="itemListElement" itemtype="http://schema.org/ListItem"><a itemprop="item" href="<?=PATH?>"><meta itemprop="name" content="Главная"><i class="fa fa-home"></i><meta itemprop="position" content="1"></a></span></li> / 
	        <li><span itemscope="" itemprop="itemListElement" itemtype="http://schema.org/ListItem">Результаты поиска<meta itemprop="name" content="Результаты поиска"><link itemprop="item" href="<?=PATH?><?=$route?>"><meta itemprop="position" content="2"></span></li>
        </ul>
	<header class="page-header">
							<h1 class="page-title">Результаты поиска: <span><?=$_GET["search"]?></span></h1>
	</header>

  <?php if($result_search['notfound']): // если ничего не найдено ?>
  <?php echo $result_search['notfound'] ?>
  <?php else: // если есть результаты поиска ?>

 <?php if($count_pages > 1) pagination($page, $count_pages); ?>
              
<?php foreach($result_search as $result): ?>

<!-- Табличный вид продуктов -->
		
<div class="newprod4">
    <div class="newprod_img2"><center><a href="<?=$sites?>/<?=$result['url_alt']?>.html" title="<?=$result['name']?>">
      <?php if($result['img'] == "") { ?>
           <img src="<?=PRODUCTIMG?>no_image.jpg" alt="" title="" />
      <?php } else { ?>
          <img src="<?=PRODUCTIMG?><?=$result['img']?>" alt="" />
      <?php } ?>
          </a></center></div>
    <div class="resiz_img">
	      <div  class="prod_xkt"><span>Код: <?=$result['article']?></span></div>
          <div class="newprod_name4"><a href="<?=$sites?>/<?=$result['url_alt']?>.html" title="<?=$result['name']?>"><?=$result['name']?></a></div>
          <div  class="prod_xkt"><span><?php 
  if($result["paysys_action"] !="") { echo "<font style=\"text-decoration:line-through\">".$result['price']."</font><br /><font style=\"color:#ff0000\">".$result["paysys_action"]."</font>"; }
                          else { echo "<span>".$result['price']."</span>"; } ?> руб.</span></div>
          
    </div>
</div>      
<!-- Табличный вид продуктов -->
<?php endforeach; ?>
<div class="clr"></div>
<?php if($pages_count > 1) pagination($page, $pages_count); ?>
<?php endif; ?>
    </div>
	</div>
</div>		
	
<?php include("includes/footer.php"); ?> 