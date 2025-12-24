<?php
/*
Plugin Name: 360 Images View
Plugin URI: http://levantoan.com/360-images-view-wordpress-plugin
Description: Create interactive 360° object stop-motion animation or panorama from images.
Author: Le Van Toan
Version: 1.0
Author URI: http://levantoan.com/
Text Domain: devvn
*/

defined( 'ABSPATH' ) or die( 'No script kiddies please!' );

define('DEVVN_IREEL_VER', '1.0');

//include
include 'admin/inc/cpt-ireel.php';
include 'admin/inc/shortcode-ireel.php';

//metabox
function devvn_ireel_meta_box() {
	//post type
	$screens = array( 'ireel' );

	foreach ( $screens as $screen ) {
		add_meta_box(
			'devvn-ireel-metabox',
			__( '360 Images View', 'devvn' ),
			'devvn_ireel_meta_box_callback',
			$screen,
			'normal',
			'high'
		);
		add_meta_box(
			'devvn-ireel-shortcode',
			__( '360 Image Shortcode', 'devvn' ),
			'devvn_ireel_shortcode_callback',
			$screen,
			'side',
			'high'
		);
	}
}
add_action( 'add_meta_boxes', 'devvn_ireel_meta_box' );

function devvn_ireel_meta_box_callback( $post ) {
	//add none field
	wp_nonce_field( 'ireel_save_meta_box_data', 'ireel_meta_box_nonce' );
	$data_post = maybe_unserialize( $post->post_content );	
	
	$setting_width = (isset($data_post['setting']['width']))?intval($data_post['setting']['width']):'';
	$setting_height = (isset($data_post['setting']['height']))?intval($data_post['setting']['height']):'';
	$setting_frames = (isset($data_post['setting']['frames']))?intval($data_post['setting']['frames']):'';
	$setting_frame = (isset($data_post['setting']['frame']))?intval($data_post['setting']['frame']):'';
	$setting_speed = (isset($data_post['setting']['speed']))?floatval($data_post['setting']['speed']):'0.2';
	$setting_loop = (isset($data_post['setting']['loop']))?intval($data_post['setting']['loop']):'';
	
	$frames = (isset($data_post['frames']))?$data_post['frames']:array();
	?>
	<p><strong>Setting</strong></p>
	<table class="svl-table">		
		<tbody>
			<tr>
			    <td class="svl-label">Width:</td>
				<td class="svl-input"><input type="number" min="0" name="ireel[setting][width]" id="ireel[setting][width]" value="<?php echo $setting_width;?>"/> px</td>
				<td class="svl-label">Height:</td>
				<td class="svl-input"><input type="number" min="0" name="ireel[setting][height]" id="ireel[setting][height]" value="<?php echo $setting_height;?>"/> px</td>
			</tr>
			<tr>
			    <td class="svl-label">Total Images:</td>
				<td class="svl-input"><input type="number" min="0" name="ireel[setting][frames]" id="ireel[setting][frames]" value="<?php echo $setting_frames;?>"/> image(s)</td>
				<td class="svl-label">Start Image:</td>
				<td class="svl-input"><input type="number" min="1" name="ireel[setting][frame]" id="ireel[setting][frame]" value="<?php echo $setting_frame;?>"/></td>
			</tr>
			<tr>
			    <td class="svl-label">Speed (Auto play):<br><small>Set 0 to disable auto play</small></td>
				<td class="svl-input"><input type="number" min="0" name="ireel[setting][speed]" id="ireel[setting][speed]" step="0.1" value="<?php echo $setting_speed;?>"/> s</td>
				<td class="svl-label">Loop:</td>
				<td class="svl-input"><input type="checkbox" name="ireel[setting][loop]" id="ireel[setting][loop]" value="1" <?php checked($setting_loop, 1, true);?>></td>				
			</tr>
		</tbody>		
	</table>	
	<p><strong>360<sup>o</sup> Images</strong></p>
	<ul class="color_wrap">
	<?php if($frames && is_array($frames) && !empty($frames)):?>	
		<?php 
		$stt = 1;
		foreach ($frames as $frame):
		$image_color = isset($frame['image_color']) && !empty($frame['image_color']) ? intval($frame['image_color']) : '';
		$image_title = isset($frame['title']) ? sanitize_text_field($frame['title']) : '';
		$image_gallery= '';
		$image_gallery_value = '';
		if(isset($frame['images'])):
			$image_gallery_value = $frame['images'];
			$image_gallery =  array_filter( explode( ',', $image_gallery_value ) ) ;
		endif;
		?>
		<li class="color_list <?php echo ($stt != 1) ?'less_wrap':'';?>">
		<div class="devvn_table">
			<div class="devvn_table_cell devvn_action color_list_handle">
				<ul>
					<li><a href="#" class="devvn_action_less dashicons dashicons-arrow-up-alt2" title="<?php _e('More / Less','devvn')?>"></a></li>
					<li><a href="#" class="devvn_action_delete dashicons dashicons-no-alt" title="<?php _e('Delete','devvn')?>"></a></li>
				</ul>
			</div>
			<div class="devvn_table_cell">
				<table class="svl-table">		
					<tbody>
						<tr>
						    <td class="svl-label">Image Color:</td>
							<td class="svl-input">
								<div class="svl-upload-image <?php echo ($image_color)?'has-image':''?>">						
									<div class="view-has-value">
										<input type="hidden" class="clone_delete" name="ireel[frames][image_color][]" id="ireel[frames][image_color][]" value="<?php echo $image_color;?>"/>								
										<img src="<?php echo ($image_color)?wp_get_attachment_image_url($image_color,'thumbnail'):'';?>" class="image_view pins_img"/>
										<a href="#" class="svl-delete-image">x</a>
									</div>
									<div class="hidden-has-value"><input type="button" class="ireel-upload button" value="<?php _e( 'Select images', 'devvn' )?>" /></div>
								</div>					
							</td>			
						    <td class="svl-label">Title 360<sup>o</sup>:</td>
							<td class="svl-input"><input type="text" class="clone_delete" name="ireel[frames][title][]" id="ireel[frames][title][]" value="<?php echo $image_title?>"/></td>
						</tr>
					</tbody>		
				</table>
				<div class="images_360">
					<div id="images_360_container" class="devvn_gallery_style">
						<ul class="images_360_list ui-sortable">
						
							<?php
							if($image_gallery && !empty($image_gallery)):
								foreach ( $image_gallery as $attachment_id ) {
									$attachment = wp_get_attachment_image( $attachment_id, 'thumbnail' );
									$attachment_title = basename ( get_attached_file( $attachment_id ) );
											
									// if attachment is empty skip
									if ( empty( $attachment ) ) {
										continue;
									}
					
									echo '<li class="image" data-attachment_id="' . esc_attr( $attachment_id ) . '">
										' . $attachment . '
										<span class="images_360_title">'.$attachment_title.'</span>
										<ul class="actions">
											<li><a href="#" class="delete tips" data-tip="' . esc_attr__( 'Delete image', 'devvn' ) . '">' . __( 'Delete', 'devvn' ) . '</a></li>
										</ul>
									</li>';
								}
							endif;
							?>
						
						</ul>	
						<input type="hidden" class="clone_delete" id="images_360_gallery" name="ireel[frames][images][]" value="<?php echo $image_gallery_value;?>">
					</div>
					<p class="add_images_360 hide-if-no-js">
						<a href="#" data-choose="Add Images" data-update="Add Images" data-delete="Delete image" data-text="Delete" class="button button-primary button-large">Add images to gallery</a>
					</p>
				</div>
			</div><!-- End devvn table cell -->
		</div>
		</li>
		<?php $stt++; endforeach;?>
	<?php else :?>
	<li class="color_list">
	<div class="devvn_table">
		<div class="devvn_table_cell devvn_action color_list_handle">
			<ul>
				<li><a href="#" class="devvn_action_less dashicons dashicons-arrow-up-alt2" title="<?php _e('More / Less','devvn')?>"></a></li>
				<li><a href="#" class="devvn_action_delete dashicons dashicons-no-alt" title="<?php _e('Delete','devvn')?>"></a></li>
			</ul>
		</div>
		<div class="devvn_table_cell">
			<table class="svl-table">		
				<tbody>
					<tr>
					    <td class="svl-label">Image Color:</td>
						<td class="svl-input">
							<div class="svl-upload-image">						
								<div class="view-has-value">
									<input type="hidden" class="clone_delete" name="ireel[frames][image_color][]" id="ireel[frames][image_color][]" value=""/>								
									<img src="" class="image_view pins_img"/>
									<a href="#" class="svl-delete-image">x</a>
								</div>
								<div class="hidden-has-value"><input type="button" class="ireel-upload button" value="<?php _e( 'Select images', 'devvn' )?>" /></div>
							</div>					
						</td>			
					    <td class="svl-label">Title 360<sup>o</sup>:</td>
						<td class="svl-input"><input type="text" class="clone_delete" name="ireel[frames][title][]" id="ireel[frames][title][]" value=""/></td>
					</tr>
				</tbody>		
			</table>
			<div class="images_360">
				<div id="images_360_container" class="devvn_gallery_style">
					<ul class="images_360_list ui-sortable">					
					</ul>	
					<input type="hidden" class="clone_delete" id="images_360_gallery" name="ireel[frames][images][]" value="">
				</div>
				<p class="add_images_360 hide-if-no-js">
					<a href="#" data-choose="Add Images" data-update="Add Images" data-delete="Delete image" data-text="Delete" class="button button-primary button-large">Add images</a>
				</p>
			</div>
		</div><!-- End devvn table cell -->
	</div>
	</li>
	<?php endif;//end if have frames?>	
	</ul>
	<a href="#" class="add_ireel_color button button-primary button-large">Add color</a>
	<?php
}
function devvn_ireel_shortcode_callback( $post ){
	if(get_post_status($post->ID) == "publish"):
	?>
		<span><?php _e('Copy shortcode to view','devvn')?></span>
		<input readonly="readonly" class="shortcodemap" value='[devvn_ireel id="<?=$post->ID?>"]'/>
	<?php else:?>
		<span><?php _e('Publish to view shortcode','devvn')?></span>
	<?php 
	endif;	
}
function devvn_ireel_save_meta_box_data( $post_id ) {

	if ( ! isset( $_POST['ireel_meta_box_nonce'] ) ) {
		return;
	}
	if ( ! wp_verify_nonce( $_POST['ireel_meta_box_nonce'], 'ireel_save_meta_box_data' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( isset( $_POST['post_type'] ) && 'ireel' == $_POST['post_type'] ) {
		if ( ! current_user_can( 'edit_page', $post_id ) ) {
			return;
		}
	} else {
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
	}
	if ( ! isset( $_POST['ireel'] ) ) {
		return;
	}
	$pointdata = (isset($_POST['ireel'])) ? $_POST['ireel'] : '';
	
	if(isset($pointdata['frames'])):
		$pointdata_frames =  devvn_ireel_array_format($pointdata['frames']);
		unset($pointdata['frames']);
		$pointdata_frames = array('frames' => $pointdata_frames);
		$pointdata = array_merge($pointdata, $pointdata_frames);
	endif;
	
	remove_action( 'save_post', 'devvn_ireel_save_meta_box_data' );
	wp_update_post(array(
		'ID'			=>	$post_id,
		'post_content'	=>	maybe_serialize(wp_unslash($pointdata)),
		'post_type'		=>	'ireel'
	));	
	add_action( 'save_post', 'devvn_ireel_save_meta_box_data' );
	
}
add_action( 'save_post', 'devvn_ireel_save_meta_box_data' );

/*Add admin script*/
function devvn_ireel_admin_script() {
	global $typenow;
	if( $typenow == 'ireel' ) {
		
		wp_enqueue_media();	
		
	    wp_enqueue_script( 'jquery-ui-core' );
		wp_enqueue_script('jquery-ui-droppable');	    
		
		wp_register_script( 'maps_points', plugin_dir_url( __FILE__ ) . 'admin/js/ireel-jquery.js', array( 'jquery' ) );
		wp_localize_script( 'maps_points', 'meta_image',
			array(
				'title' 		=> __( 'Select image', 'devvn' ),
				'button' 		=> __( 'Select', 'devvn' ),
				'site_url'		=>	home_url(),
				'ajaxurl'		=>	admin_url('admin-ajax.php')
			)
		);
		wp_enqueue_script( 'maps_points' );
	}
}
add_action( 'admin_enqueue_scripts','devvn_ireel_admin_script' );

/*Add admin style*/
function devvn_ireel_admin_styles(){
	global $typenow;
	if( $typenow == 'ireel' ) {
		wp_enqueue_style( 'ireel-style', plugin_dir_url( __FILE__ ) . 'admin/css/ireel-admin.css' );
	}
}
add_action( 'admin_print_styles', 'devvn_ireel_admin_styles' );

/*Add frontend scripts*/
function devvn_ireel_frontend_scripts() {	
	wp_enqueue_script( 'jquery-reel', plugin_dir_url( __FILE__ ) . 'frontend/js/jquery.reel.js', array('jquery'), '1.3.0', true );
	
	wp_enqueue_style('devvn-ireel-style',plugin_dir_url( __FILE__ ) . 'frontend/css/devvn_ireel_style.css',array(), DEVVN_IREEL_VER,'all');
	wp_enqueue_script( 'devvn-ireel-jquery', plugin_dir_url( __FILE__ ) . 'frontend/js/jquery.devvn_ireel.js', array('jquery','jquery-reel'), DEVVN_IREEL_VER, true );

    wp_localize_script( 'jquery-reel', 'ireel_array',
        array(
            'site_url'		=>	home_url(),
            'ajaxurl'		=>	admin_url('admin-ajax.php'),
            'pluginURI_img'     =>  plugin_dir_url(__FILE__) . 'frontend/images/'
        )
    );

}
add_action( 'wp_enqueue_scripts', 'devvn_ireel_frontend_scripts' );

/*
 * By TanND 
 * Source https://gist.github.com/levantoan/2a66dafad7a9a3a88468170ecce0cdab
 * */
function devvn_ireel_array_format($aInput = array()){
	
	$aOutput =  array();
	
	$firstKey;
	// get first key
	foreach ($aInput as $key => $value){
		$firstKey = $key;
		break;
	}
	
	// get length max
	foreach ($aInput as $key => $value){
		if (count($aInput[$firstKey]) < count($value)){
			$firstKey = $key;
		}
	}
	
	// get length first key
	$nCountKey = count($aInput[$firstKey]);
	
	// n key of first key
	for ($i =0; $i<$nCountKey;$i++){
		// element in array output
		$element;
		// get each key in array input
		foreach ($aInput as $key => $value){
			if (array_key_exists($i, $value)) {
				$element[$key] = $value[$i];
			}
		}
		// add in array output
		array_push($aOutput,$element);
		unset($element);
	}
	return $aOutput;
}