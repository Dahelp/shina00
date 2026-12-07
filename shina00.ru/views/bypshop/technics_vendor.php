<?php defined('BYPSHOP') or die('Access denied');
$vendor = $_GET["vendor"];

if($_GET["vendor"]) { 
$title="Шины на ".$vendor."";
$description = "";

include("includes/header.php"); ?>
<div class="contentwrapper">
<?php include("includes/leftbar.php"); ?>
	<div class="content">
	<?php if(!empty($_SESSION['total_quantity'])): ?>
					    <?php include("includes/korzina_mobile.php");?>
					<?php endif; ?>

	    <div class="cont_index" itemscope itemtype="http://schema.org/Product">
		
		<ul class="kroshka" itemscope="" itemtype="http://schema.org/BreadcrumbList">
			<li><span itemscope="" itemprop="itemListElement" itemtype="http://schema.org/ListItem"><a itemprop="item" href="<?=PATH?>"><meta itemprop="name" content="Главная"><i class="fa fa-home"></i><meta itemprop="position" content="1"></a></span></li> / 
			<li><span itemscope="" itemprop="itemListElement" itemtype="http://schema.org/ListItem">Шины на <?=$vendor?><meta itemprop="name" content="Шины на <?=$vendor?>"><link itemprop="item" href="<?=PATH?><?=$route?>"><meta itemprop="position" content="4"></span></li>
		</ul>

<?php
if(isset($_SESSION['answer'])){
    echo $_SESSION['answer'];
    unset($_SESSION['answer']);
}
?>
<h1>Шины на <?=$vendor?></h1>

<?php

$sql = "SELECT DISTINCT tip_technics  FROM technics WHERE name_technics = '$vendor' ORDER BY id_tech ASC";
$result = mysql_query($sql);
while ( $row = mysql_fetch_array($result) ) {
             
             $tip = $row['tip_technics'];

             echo "<h2>$tip</h2>";
             $query = "SELECT * FROM technics, technics_shina WHERE technics.id_tech = technics_shina.id_tech AND technics.tip_technics = '$tip' AND technics.name_technics = '$vendor' ORDER BY technics.id_tech";
             $res = mysql_query($query);
             $n = mysql_num_rows ( $res );

             if ( 0 < $n )
	             {

                 echo "<table cellpadding=\"0\" cellspacing=\"0\" class=\"table_price\">
	                   <tr align=\"center\">
	                   <td style=\"border-left:1px solid #38393a; border-top:1px solid #38393a; border-bottom:1px solid #38393a; background:#0C3DBE;\">№</td>
					   <td style=\"border-left:1px solid #38393a; border-top:1px solid #38393a; border-bottom:1px solid #38393a; background:#0C3DBE\">Марка</td>
		               <td style=\"border-left:1px solid #38393a; border-top:1px solid #38393a; border-bottom:1px solid #38393a; background:#0C3DBE\">Модель</td>		               
		               <td style=\"height: 30px; border-left:1px solid #38393a; border-top:1px solid #38393a; border-bottom:1px solid #38393a; border-right:1px solid #38393a; background:#0C3DBE\">Размер шины</td>
	                   </tr>";

                       for ( $i=0; $i<$n; $i++ )
                         {
                            mysql_data_seek($res,$i);
                            $r = mysql_fetch_array($res);
	         
	                        $id_tech = $r['id_tech'];
                            $cat_shina = $r['cat_shina'];
                            $name_technics = $r['name_technics'];
                            $model_technics = $r['model_technics'];
                            $info_technics = $r['info_technics'];
                            $img_tech = $r['img_tech'];
							$url_alt_technics = $r['url_alt_technics'];
                            $position = ($i+1);
                            $size = $r['size'];
							$size_alt = $r['size_alt'];
							$size_back = $r['size_back'];
							$size_alt_back = $r['size_alt_back'];
							
							$ursql=mysql_query("SELECT sef FROM url_alias WHERE view = 'technica=".$id_tech."'");
							$resur = mysql_fetch_array($ursql);
							$url_alt = $resur["sef"];
							
							if($name_technics =="John Deere"){ $images_name_technics = "John-Deere";}
							elseif($name_technics =="New Holland"){ $images_name_technics = "New-Holland";}
							elseif($name_technics =="Четра"){ $images_name_technics = "Chetra";}
							else{ $images_name_technics = $name_technics; }
							
	                        echo "<tr align=\"center\">
	                        <td style=\"border-left:1px solid #38393a; border-bottom:1px solid #38393a; width: 25px\">$position</td>
							<td style=\"border-left:1px solid #38393a; border-bottom:1px solid #38393a; width: 213px\"><img src=\"../userfiles/technics/vendor/$images_name_technics.jpg\" alt=\"Фото $name_technics $model_technics\" width=\"100\"></td>
		                    <td style=\"border-left:1px solid #38393a; border-bottom:1px solid #38393a; width: 213px\"><a href=\"$url_alt_technics".PREFIX."\">$name_technics $model_technics</a></td>
		                    <td style=\"height: 31px; width: 271px; border-left:1px solid #38393a; border-bottom:1px solid #38393a; border-right:1px solid #38393a;\">";
                           
						    if($size !=""){                          
                            
							$query2 = mysql_query("SELECT * FROM goods_attribute, tiposize WHERE goods_attribute.attribute_text = tiposize.size AND goods_attribute.attribute_id = '2' AND goods_attribute.attribute_text = '$size'");
                            $at = mysql_num_rows($query2);
							$uas1 = mysql_fetch_array($query2);
								if($size_back !="") { echo "передние: "; }
                                if($at>0) {
                                    echo "<a href=\"/".$uas1["url_alt_size"]."".PREFIX."\">$size</a> ";									
                                }
								else { echo "$size "; }
								
								if($size_alt !="") {
									$query3 = mysql_query("SELECT * FROM goods_attribute, tiposize WHERE goods_attribute.attribute_text = tiposize.size AND goods_attribute.attribute_id = '2' AND goods_attribute.attribute_text = '$size_alt'");
									$at3 = mysql_num_rows($query3);
									$uas2 = mysql_fetch_array($query3);
									if($at3>0) { echo "( <a href=\"/".$uas2["url_alt_size"]."".PREFIX."\">$size_alt</a> ) ";
									}else{ echo "( $size_alt ) "; }
								}
								
								if($size_back !="") {
										echo "<br />задние: ";
										$queryb = mysql_query("SELECT * FROM goods_attribute, tiposize WHERE goods_attribute.attribute_text = tiposize.size AND goods_attribute.attribute_id = '2' AND goods_attribute.attribute_text = '$size_back'");
										$atb = mysql_num_rows($queryb);
										$uas3 = mysql_fetch_array($queryb);
										if($atb>0) {
											echo "<a href=\"/".$uas3["url_alt_size"]."".PREFIX."\">$size_back</a> ";
										}else { echo "$size_back "; }
								}
								if($size_alt_back !="") {
									$query4 = mysql_query("SELECT * FROM goods_attribute, tiposize WHERE goods_attribute.attribute_text = tiposize.size AND goods_attribute.attribute_id = '2' AND goods_attribute.attribute_text = '$size_alt_back'");
									$at4 = mysql_num_rows($query4);
									$uas4 = mysql_fetch_array($query4);
									if($at4>0) { echo "( <a href=\"/".$uas4["url_alt_size"]."".PREFIX."\">$size_alt_back</a> ) ";
									}else{ echo "( $size_alt_back ) "; }
								}
							}
							
                           echo "</td>
	                        </tr>";
	                   
	                    }
	             
	                  echo "</table><br /><br />";
          
                  }
                  
  }

?>
</div>
	</div>
</div>

<?php include("includes/footer.php"); ?>
<?php }else{ redirect(); } ?>