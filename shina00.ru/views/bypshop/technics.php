<?php defined('BYPSHOP') or die('Access denied');

$title = "".$technics["title_technics"]." купить";
$description = $technics["description_technics"];

include("includes/header.php");   ?>
<div class="contentwrapper">
<?php include("includes/leftbar.php"); ?>
	<div class="content">
	<?php if(!empty($_SESSION['total_quantity'])): ?>
					    <?php include("includes/korzina_mobile.php");?>
					<?php endif; ?>
	
	    <div class="cont_index" itemscope itemtype="http://schema.org/Product">
	
<?php if($technics): // если есть запрошенный товар ?>

<ul class="kroshka">
    <li><a href="<?=PATH?>"><i class="fa fa-home"></i></a></li> / 
	<li><?php echo "".$technics["tip_technics"]." ".$technics["name_technics"]." ".$technics["model_technics"]."";?></li>
</ul> <!-- .kroshka -->

<?php
if(isset($_SESSION['answer'])){
    echo $_SESSION['answer'];
    unset($_SESSION['answer']);
}
?>
<h1><?php echo "".$technics["tip_technics"]." ".$technics["name_technics"]." ".$technics["model_technics"]."";?></h1>
<div class="detail_prod">
                    <div class="img_tech">
                        <?php if($technics['img_tech'] == "") { ?>
                            <img src="../userfiles/nof.jpg" alt="" title=""/>
                        <?php } else { ?>                            
                            <img class="imtech" src="<?=TECHNICSIMG?><?=$technics['img_tech']?>" title="<?php echo "".$technics["tip_technics"]." ".$technics["name_technics"]." ".$technics["model_technics"]."";?>" alt="<?php echo "".$technics["tip_technics"]." ".$technics["name_technics"]." ".$technics["model_technics"]."";?>" style="float: left;" />
                        <?php } ?>					
					</div>
                    <div class="short-opais_tech">						
						<div class="panelnews"><!-- harakteristics -->
						  <div class="vpr_hart2">
								    <table>									    
                                       	<tr>
                                         	<td class="td3" colspan="2"><h2>Характеристики</h2></td>
                                        </tr>                                            
                                        <tr class="tr1"><td class="td1">Тип техники:</td><td class="td2"><?=$technics['tip_technics']?></td></tr>
					                    <tr class="tr1"><td class="td1">Марка:</td><td class="td2"><?=$technics['name_technics']?></td></tr>
										<tr class="tr1"><td class="td1">Модель:</td><td class="td2"><?=$technics["model_technics"]?></td></tr>										
										
										<?php 
											$vtech = mysql_query("SELECT size, tip_technics, size_alt, size_back, size_alt_back FROM technics_shina, technics WHERE technics.id_tech = technics_shina.id_tech AND technics_shina.id_tech = '".$technics['id_tech']."'");
											$rv = mysql_fetch_array($vtech);
											$nv = mysql_num_rows($vtech);
											if($nv>0) {
										?>									
											<?php if($rv['size']) { 
												$sqlprs = mysql_query("SELECT url_alt_size, size FROM tiposize WHERE size = '".$rv['size']."'");
												$rew = mysql_fetch_array($sqlprs);
											?>
											<tr class="tr1"><td class="td1">Размер<?php if($rv['size_back']) { ?> передних<?php } ?>: </td><td class="td2">
											<?php if($rew["url_alt_size"]) { ?>
											<a href="/<?=$rew["url_alt_size"]?><?=PREFIX?>" title="Размер передних шин <?=$rv['size']?>"><?=$rv['size']?></a>
											<?php }else { ?>
											<?=$rv['size']?>
											<?php } ?>
											</td></tr>
											<?php } ?>
											<?php if($rv['size_back']) { 
												$sqlprs2 = mysql_query("SELECT url_alt_size FROM tiposize WHERE size = '".$rv['size_back']."'");
												$rew2 = mysql_fetch_array($sqlprs2);
											?>
											<tr class="tr1"><td class="td1">Размер задних: </td><td class="td2">
											<?php if($rew2["url_alt_size"]) { ?>
											<a href="/<?=$rew2["url_alt_size"]?><?=PREFIX?>" title="Размер задних шин <?=$rv['size_back']?>"><?=$rv['size_back']?></a>
											<?php }else { ?>
											<?=$rv['size_back']?>
											<?php } ?>
											</td></tr>
											<?php } ?>
											<?php if($rv['size_alt']) { ?>
											<tr>
												<td class="td3" colspan="2"><h2>Альтернативные размеры шин</h2></td>
											</tr>
											<tr class="tr1">
												<td class="td1">Размер<?php if($rv['size_alt_back']) { ?> передних<?php } ?>: </td>
												<td class="td2">
													<?php 
														$str_arr=explode(", ",$rv['size_alt']);
														for($v=0; $v<count($str_arr); $v++){
															
															$sqltsa[$v] = mysql_query("SELECT url_alt_size FROM tiposize WHERE size = '".$str_arr[$v]."'");
															$ntsa[$v] = mysql_fetch_array($sqltsa[$v]);														
															
															$str .= "".$str_arr[$v].", ";

														}
														echo substr($str, 0, strripos($str, ','));
													?>
													
												</td>
											</tr>
											<?php if($rv['size_alt_back']) { ?>
											<tr class="tr1">
												<td class="td1">Размер задних: </td>
												<td class="td2">
													<?php 
														$str_arrb=explode(", ",$rv['size_alt_back']);
														for($b=0; $b<count($str_arrb); $b++){
															
															$sqltsab[$b] = mysql_query("SELECT url_alt_size FROM tiposize WHERE size = '".$str_arrb[$b]."'");
															$ntsab[$b] = mysql_fetch_array($sqltsab[$b]);															
															
															$strb .= "".$str_arrb[$b].", ";

														}
														echo substr($strb, 0, strripos($strb, ','));
													?>
												</td>
											</tr>
											<?php } ?>
											<?php } ?>
										
										<?php } ?>
                                    </table>
								</div>
						    
						</div>				

					</div>
</div> <!-- .detail_prod -->	
	


<?php else: ?>
<?php endif; ?>
</div>
	</div>
</div>

<?php include("includes/footer.php"); ?>