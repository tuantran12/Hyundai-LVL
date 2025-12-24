(function($){
	$(document).ready(function(){
		//image upload
		$('body').on('click','.ireel-upload',function(e){
			// Prevents the default action from occuring.
			e.preventDefault();
			var thisUpload = $(this).parents('.svl-upload-image');
			// Sets up the media library frame
			meta_image_frame = wp.media.frames.meta_image_frame = wp.media({
				title: meta_image.title,
				button: { text:  meta_image.button },
				library: { type: 'image' },
				multiple: false
			});
			// Runs when an image is selected.
			meta_image_frame.on('select', function(){
				// Grabs the attachment selection and creates a JSON representation of the model.
				var media_attachment = meta_image_frame.state().get('selection').first().toJSON();
				// Sends the attachment URL to our custom image input field.
				
				if ( media_attachment.id ) {					
					var attachment_image = media_attachment.sizes && media_attachment.sizes.thumbnail ? media_attachment.sizes.thumbnail.url : media_attachment.url;

					thisUpload.addClass('has-image');
					thisUpload.find('input[type="hidden"]').val(media_attachment.id);
					thisUpload.find('img.image_view').attr('src',media_attachment.url);
				}
			});
			// Opens the media library frame.
			meta_image_frame.open();
		});	
		
		$('body').on('click','.svl-delete-image',function(){
	  		var parentDiv = $(this).parents('.svl-upload-image');
	  		parentDiv.removeClass('has-image');
	  		parentDiv.find('input[type="hidden"]').val('');
	  		return false;
	  	});
		
		// 360 gallery file uploads
				
		$('body').on( 'click', '.add_images_360 a', function( event ) {
			event.preventDefault();
			var product_gallery_frame;			
			var $el = $(this);			
			var thisParents = $el.parents('.images_360');			
			var $image_gallery_ids = thisParents.find('#images_360_gallery');
			var $product_images    = thisParents.find('ul.images_360_list');			

			// If the media frame already exists, reopen it.
			if ( product_gallery_frame ) {
				product_gallery_frame.open();
				return;
			}

			// Create the media frame.
			product_gallery_frame = wp.media.frames.product_gallery = wp.media({
				// Set the title of the modal.
				title: $el.data( 'choose' ),
				button: {
					text: $el.data( 'update' )
				},
				states: [
					new wp.media.controller.Library({
						title: $el.data( 'choose' ),
						filterable: 'all',
						multiple: true
					})
				]
			});

			// When an image is selected, run a callback.
			product_gallery_frame.on( 'select', function() {
				var selection = product_gallery_frame.state().get( 'selection' );
				var attachment_ids = $image_gallery_ids.val();

				selection.map( function( attachment ) {
					attachment = attachment.toJSON();

					if ( attachment.id ) {
						attachment_ids   = attachment_ids ? attachment_ids + ',' + attachment.id : attachment.id;
						var attachment_image = attachment.sizes && attachment.sizes.thumbnail ? attachment.sizes.thumbnail.url : attachment.url;
						var attachment_title = attachment.filename ? attachment.filename : '';

						$product_images.append( '<li class="image" data-attachment_id="' + attachment.id + '"><img src="' + attachment_image + '" /><span class="images_360_title">' + attachment_title + '</span><ul class="actions"><li><a href="#" class="delete" title="' + $el.data('delete') + '">' + $el.data('text') + '</a></li></ul></li>' );
					}
				});

				$image_gallery_ids.val( attachment_ids );
			});

			// Finally, open the modal.
			product_gallery_frame.open();
		});
		//Delete Color
		$('body').on( 'click', '.devvn_action_delete', function( event ) {
			event.preventDefault();
			$( this ).closest( '.color_list' ).slideUp('400',function(){
				$(this).remove();
			});			
		});
		//Less
		$('body').on('click', '.devvn_action_less', function( event ){
			event.preventDefault();
			var thisParents = $(this).parents('.color_list');
			if(thisParents.hasClass('less_wrap')){
				thisParents.find('.images_360').slideDown('400',function(){
					thisParents.removeClass('less_wrap');
				});				
			}else{
				thisParents.find('.images_360').slideUp('400',function(){
					thisParents.addClass('less_wrap');
				});				
			}
		});
		
		// Remove images
		$( 'body' ).on( 'click', '#images_360_container a.delete', function() {
			var parentsThis = $( this ).parents('.color_list');
			var $image_gallery_ids = parentsThis.find('#images_360_gallery');
			
			$( this ).closest( 'li.image' ).remove();

			var attachment_ids = '';
							
			parentsThis.find('ul li.image' ).each( function() {
				var attachment_id = jQuery( this ).attr( 'data-attachment_id' );
				attachment_ids = attachment_ids + attachment_id + ',';
			});

			$image_gallery_ids.val( attachment_ids );

			return false;
		});
		
		//Add color
		$('.add_ireel_color').click(function(){
			var wrapClone = $('.color_wrap .color_list').first().clone();
			wrapClone.find('.clone_delete').val('').attr('value','');
			wrapClone.find('.svl-upload-image').removeClass('has-image');
			wrapClone.find('.images_360_list li').remove();		
			$('.color_wrap').append('<li class="color_list">'+wrapClone.html()+'</li>');	
			doSortAble();
			return false;
		});
		
		// Image ordering
		function doSortAble(){
			$('ul.images_360_list').sortable({
				items: 'li.image',
				cursor: 'move',
				scrollSensitivity: 40,
				forcePlaceholderSize: true,
				forceHelperSize: false,
				helper: 'clone',
				opacity: 0.65,
				placeholder: 'ireel-metabox-sortable-placeholder',
				start: function( event, ui ) {
					ui.item.css( 'background-color', '#f6f6f6' );
				},
				stop: function( event, ui ) {
					ui.item.removeAttr( 'style' );
				},
				update: function(event, ui) {
					var attachment_ids = '';
					
					var parentsThis = ui.item.parents('.color_list');
					var $image_gallery_ids = parentsThis.find('#images_360_gallery');
									
					parentsThis.find('ul li.image' ).each( function() {
						var attachment_id = jQuery( this ).attr( 'data-attachment_id' );
						attachment_ids = attachment_ids + attachment_id + ',';
					});
	
					$image_gallery_ids.val( attachment_ids );
				}
			});
			
			$('.color_wrap').sortable({
				items: 'li.color_list',
				cursor: 'move',
				scrollSensitivity: 40,
				forcePlaceholderSize: true,
				forceHelperSize: false,
				helper: 'clone',
				handle: ".color_list_handle",
				opacity: 0.65,
				placeholder: 'ireel-gallery-sortable-placeholder',
				start: function( event, ui ) {
					ui.item.css( 'background-color', '#f6f6f6' );
				},
				stop: function( event, ui ) {
					ui.item.removeAttr( 'style' );
				}
			});
		}
		doSortAble();

	});
})(jQuery);