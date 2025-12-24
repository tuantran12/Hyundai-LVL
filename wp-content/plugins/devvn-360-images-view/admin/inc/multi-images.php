<div class="devvn_ireel_headerimg devvn_ireel_img_responsive">
	<img src="<?php echo (is_numeric($main_img)) ? wp_get_attachment_image_url($main_img,'full') : $main_img;?>" width="<?php echo $width;?>" height="<?php echo $height;?>"
			class="reel" id="image_<?php echo $id;?>"
			data-images="<?php echo $image_gallery;?>"
        	data-frames="<?php echo $frames;?>"
			data-frame="<?php echo $frame;?>"
			data-responsive="true"
			data-steppable="false"
			data-delay="3"
			data-loops="<?php echo $setting_loop;?>"
			data-speed="<?php echo $setting_speed;?>">
</div>