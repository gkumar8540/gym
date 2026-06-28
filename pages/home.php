<div class="main">
	 	 <div class="container">
			<!-- start content-top -->
			<div class="row content-top">
				 <div class="col-md-5">
				  <img src="images/pic.png" class="img-responsive" alt=""/> 
			     </div>
				 <div class="col-md-7 content_left_text">
				   <h3>Welcome to Prince 's Fitness World! </h3>
				   <p>“There are two types of pain in this world: pain that hurts you, and pain that changes you.”</p>
				 </div>
            </div>
		 </div>
		<!-- end content-top -->
		<div class="container">
		<div class="classes_wrapper">
		 	<div class="row class_box">
             <?php foreach($data as $row){ ?>     
 			  <div class="col-md-6">
                    <div class="class_left">
					    <img src="images/classes/<?php echo $row["cid"]; ?>.jpg" class="img-responsive" height="100%" alt="" title="continue">
				    </div>
                <div class="class_right">
					<h3><?php echo $row["ctitle"]; ?></h3>
					<p><?php echo substr($row["cdesc"],0,100); ?>.....</p>
					<div class="class_img">
					  <img src="images/classes/t<?php echo $row["cid"]; ?>.jpg" alt=""/>
					  <div class="class_desc">
					  	<h4>Trainer</h4>
					  	<h5>laoreet dolore</h5>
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