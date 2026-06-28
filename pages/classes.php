<div class="main">
       <div class="about_banner_img"><img src="images/class_img.jpg" class="img-responsive" alt=""/></div>
		 <div class="about_banner_wrap">
      	    <h1 class="m_11">Classes</h1>
      	</div>
		<div class="border"> </div> 
		 <div class="container">
		   <div class="classes_wrapper">
		 	<div class="row class_box">
             <?php foreach($data as $row){ ?>     
 			  <div class="col-md-12">
                    <div class="class_left">
					    <img src="images/classes/<?php echo $row["cid"]; ?>.jpg" height="100%" width="78%" class="img-responsive" alt="" title="continue">
				    </div>
                <div class="class_right">
					<h3><?php echo $row["ctitle"]; ?></h3>
					<p><?php echo $row["cdesc"]; ?></p>
					<div class="class_img">
					  <img src="images/trainers/t<?php echo $row["tid"]; ?>.jpg" alt=""/>
					  <div class="class_desc">
						  <?php  $row1  = getTrainerInfo($row["tid"]);?>
					  	<h5><?php  echo $row1["tname"];?></h5>
						  <h4>Coaching Exprience : <?php  echo $row1["texp"];?></h4>
					  	
					  </div>
					    <div class="clear"></div>
					     <ul class="buttons_class">
    					  	 <li class="btn5"><a href=".?action=login">Join</a></li>	
	    			         <li class="btn6"><a href="#"><?php echo $row["ctiming"]; ?></a></li>	
			                <div class="clear"></div>
			            </ul>
					</div>
				</div>
				<div class="clear"></div>
                </div>	
              <?php }?>
             </div>
           </div>
         </div>
</div>
