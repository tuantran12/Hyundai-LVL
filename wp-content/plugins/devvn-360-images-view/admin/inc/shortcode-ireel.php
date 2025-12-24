<?php
function devvn_ireel_shortcode_view($atts){
	$atts = shortcode_atts( array(
		'id' => ''
	), $atts, 'devvn_ireel' );
	$id = intval($atts['id']);
	
	if(FALSE === get_post_status( $id )) return false;
	
	$ireel = get_post( $id );	
	$data_post = maybe_unserialize( $ireel->post_content );	
	
	$width = (isset($data_post['setting']['width']))?intval($data_post['setting']['width']):'';
	$height = (isset($data_post['setting']['height']))?intval($data_post['setting']['height']):'';
	$frames = (isset($data_post['setting']['frames']))?intval($data_post['setting']['frames']):1;
	$frame = (isset($data_post['setting']['frame']))?intval($data_post['setting']['frame']):1;
	$setting_speed = (isset($data_post['setting']['speed']))?floatval($data_post['setting']['speed']):'0.2';
	$setting_loop = (isset($data_post['setting']['loop']))?'true':'false';
	
	$images = (isset($data_post['frames']))?$data_post['frames']:'';
	if(!$images || !is_array($images) || empty($images)) return false;	
	
	ob_start();
	?>	
	<div class="devvn_ireel_wrap">
	<?php 
	$stt = 1;
	$allImages = count($images);
	foreach ($images as $ireel):
		if(!isset($ireel['images']) || empty($ireel['images'])) continue;		
		$image_gallery =  array_filter( explode( ',', $ireel['images'] ) ) ;
		$main_img = isset($image_gallery[$frame-1]) ? $image_gallery[$frame-1] : $image_gallery['0'];
		$image_gallery_array = array();
		foreach ($image_gallery as $img):
			$image_gallery_array[] =  wp_get_attachment_image_url($img,'full');
		endforeach;	
		$image_gallery = implode(',', $image_gallery_array );
		
		$image_color = isset($ireel['image_color']) && !empty($ireel['image_color']) ? intval($ireel['image_color']) : '';
		$image_title = isset($ireel['title']) ? sanitize_text_field($ireel['title']) : '';
		
		?>
		<?php if($stt == 1):?>
		<div class="devvn_ireel_headerimg devvn_ireel_img_responsive">
			<img src="<?php echo wp_get_attachment_image_url($main_img,'full');?>" width="<?php echo $width;?>" height="<?php echo $height;?>"
					class="reel no-lazyload devvn-no-lazyload" id="image_<?php echo $id;?>"
					data-images="<?php echo $image_gallery;?>"
		        	data-frames="<?php echo $frames;?>"
					data-frame="<?php echo $frame;?>"
					data-responsive="true"
					data-steppable="false"
					data-delay="3"
					data-loops="<?php echo $setting_loop;?>"
					data-speed="<?php echo $setting_speed;?>">
		</div>
		<?php endif;?>
		<?php if($allImages > 1):?>
		<?php if($stt == 1):?>
		<div class="nav_color_wrap">
		<span class="title_color"><?php echo $image_title;?></span>
		<ul class="nav_color">
		<?php endif;?>
			<li class="color_click" data-preimage="<?php echo $image_gallery;?>" data-for="image_<?php echo $id;?>" data-title="<?php echo $image_title;?>" id="color_<?php echo $id.'_'. $stt;?>">
			<?php if($image_color):?>
				<img src="<?php echo wp_get_attachment_image_url($image_color,'full');?>" alt="<?php echo $image_title;?>">
			<?php else :?>
				<?php _e('No Set Color','devvn');?>
			<?php endif;?>
			</li>
		<?php if($stt == $allImages):?></ul></div><?php endif;?>
		<?php endif;?>
	<?php $stt++; endforeach;?>
	</div>	
	<?php
	wp_reset_query();
	wp_reset_postdata();
	return ob_get_clean();
	
}
add_shortcode('devvn_ireel', 'devvn_ireel_shortcode_view');