<?php
/*
 * Plugin Name:       Custom Plugin
 * Plugin URI:        https://example.com/plugins/the-basics/
 * Description:       For creating the custom posts with categories
 * Version:           1.10.3
 * Requires at least: 5.2
 * Requires PHP:      7.2
 * Author:            Developer
 * Author URI:        https://author.example.com/
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Update URI:        https://example.com/my-plugin/
 * Text Domain:       custom-plugin
 * Domain Path:       /languages
 */


register_activation_hook(__FILE__, array('Custom plugin', 'plugin_activation'));
register_deactivation_hook(__FILE__, array('Custom plugin', 'plugin_deactivation'));
wp_enqueue_style( 'my-style', plugins_url( '/css/style.css', __FILE__ ), false, '1.0', 'all' ); 

function reports_info_custom_post_type()
{
	register_post_type(
		'reports',
		array(
			'labels'      => array(
				'name'          => __('Reports', 'textdomain'),
				'singular_name' => __('Reports', 'textdomain'),
			),
			'public'      => true,
			'has_archive' => true,
			'rewrite' => array('slug' => 'reports'),
			'show_in_rest' => true,
			'menu_icon'   => 'dashicons-format-aside',
			'taxonomies' => array('category', 'post_tag'),
			'supports' => array('title', 'editor', 'thumbnail'),
		)
	);
}

add_action('init', 'reports_info_custom_post_type');

function additional_info_metabox()
{
	add_meta_box('custom_post_metabox', 'Additional Information', 'add_info_display_meta_box', 'reports', 'normal', 'high');
}
add_action('add_meta_boxes', 'additional_info_metabox');

function add_info_display_meta_box()
{
	// wp_nonce_field( plugin_basename(__FILE__), 'wp_custom_attachment_nonce' );
	// $html = '<p class="description">Upload your PDF here.</p>';
	// $html .= '<input id="wp_custom_attachment" name="wp_custom_attachment" size="25" type="file" value="" />';

	// $filearray = get_post_meta( get_the_ID(), 'wp_custom_attachment', true );
	// //$this_file = $filearray['url'];	

	// if ( $this_file != '' ) { 
	//      $html .= '<div><p>Current file: ' . $this_file . '</p></div>'; 
	// }
	// echo $html; 
?>
	<!--Upload File--->
	<form method="post" enctype="multipart/form-data">
		<label for="upload pdf file">Upload PDF File</label>
		<input type="file" name="pdffile" id="pdffile" multiple="multiple">
		<!-- <input type="submit" value="Uploadfile" id="Uploadfile"> -->
	</form>


	<!--Year-->
	<div style="margin:10px">
		<label for="year">Year</label>
		<select name="year" id="year">
			<option value="2023">2023</option>
			<option value="2024">2024</option>
		</select>
	</div>

	<!---Quarters--->
	<div>
		<label for="quarters">Quarters: </label>
		<select name='quarters' id='quarters'>
			<option value="Q1">Q1</option>
			<option value="Q2">Q2</option>
			<option value="Q3">Q3</option>
			<option Value="Q4">Q4</option>
		</select>
	</div>
	<?php
}

function save_my_meta_data($post_id)
{
	$field_data = $_POST['pdffile'];
	if (isset($_POST['pdffile'])) {
		$file = $_FILES['pdf_file'];
		if (get_post_meta($post_id, 'pdffile', true) != '') {
			$pdf_data = file_get_contents($file['tmp_name']);
			update_post_meta($post_id, 'pdf_file', '$field_data');
		} else {
			$pdf_data = file_get_contents($file['tmp_name']);

			add_post_meta($post_id, 'pdf_file', $field_data);
			add_post_meta($post_id, 'pdf_file', $pdf_data);
		}
	}

	$field_data = $_POST['year'];
	if (isset($_POST['year'])) {
		if (get_post_meta($post_id, 'metabox-year', true) != '') {
			update_post_meta($post_id, 'metabox-year', '$field_data');
		} else {
			add_post_meta($post_id, 'year', $field_data);
		}
	}

	$field_data = $_POST['quarters'];
	if (isset($_POST['quarters'])) {
		if (get_post_meta($post_id, 'metabox-quarters', true) != '') {
			update_post_meta($post_id, 'metabox-quarters', '$field_data');
		} else {
			add_post_meta($post_id, 'quarters', $field_data);
		}
	}

	// if ( ! empty( $_FILES['wp_custom_attachment']['name'] ) ) {
	// 	$supported_types = array( 'application/pdf' );
	// 	$arr_file_type = wp_check_filetype( basename( $_FILES['wp_custom_attachment']['name'] ) );
	// 	$uploaded_type = $arr_file_type['type'];

	// 	if ( in_array( $uploaded_type, $supported_types ) ) {
	// 		$upload = wp_upload_bits($_FILES['wp_custom_attachment']['name'], null, file_get_contents($_FILES['wp_custom_attachment']['tmp_name']));
	// 		if ( isset( $upload['error'] ) && $upload['error'] != 0 ) {
	// 			wp_die( 'There was an error uploading your file. The error is: ' . $upload['error'] );
	// 		} else {
	// 			add_post_meta( $id, 'wp_custom_attachment', $upload );
	// 			update_post_meta( $id, 'wp_custom_attachment', $upload );
	// 		}
	// 	}
	// 	else {
	// 		wp_die( "The file type that you've uploaded is not a PDF." );
	// 	}
	// }


}
add_action('save_post', 'save_my_meta_data');

//FOR UPLOAD FILE
function fn_upload_file()
{
	if (isset($_POST['upload_file'])) {
		$upload = wp_upload_bits($_FILES['file']['name'], null, file_get_contents['file']['tmp_name']);
		$url = wp_get_attachment_url($url, $post->ID);
		//save into database url

		if (!empty($upload_dir['basedir'])) {
			$user_dirname = $upload_dir['basedir'] . '/uploads';
			$movefile = wp_handle_upload($uploadedfile, $upload_overrides);
			if (!file_exists($user_dirname)) {
				wp_mkdir_p($user_dirname);
			}
			$filename = wp_unique_filename($user_dirname, $_FILES['file']['name']);
			update_post_meta($post_id, 'pdffile', sanitize_text_field($upload['url']));
		}
	}
}
add_action('init', 'fn_upload_file');


//Shortcode custom Plugin
function customplug_shortcode($arg)
{
	$args = array(
		'post_type' => 'Reports',
		'post_status' => 'publish',
		'posts_per_page' => -1,
		'meta_key' => 'pdf_file',
		'meta_value' => $field_value,
		 'orderby' => 'title',
		'order' => 'DESC',
	);

	// get posts
	$loop = new WP_Query($args);
	if ($loop->have_posts()) {
		while ($loop->have_posts()) : $loop->the_post(); ?>
			<table>
				<tr>
					<th>Year</th>
					<th>Quarters</th>
					<th>PDF File</th>
					<th>Download File</th>
				</tr>
				<tr>
					<td><?php echo get_post_meta(get_the_ID(), 'year', true); ?></td>
					<td><?php echo get_post_meta(get_the_ID(), 'quarters', true); ?></td>
					<td><img src="data:image/png;base64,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" width="34px"> <?php echo get_post_meta(get_the_ID(), 'pdf_file', true); ?></td>
					<td><a href="<?php echo file_get_attachment(); ?>">Download File</a></td>
					<!-- <td><a href="[types field="pdffile" output="raw"][/types]">CLICK HERE TO DOWNLOAD</a></td> -->

				</tr>
			</table>

<?php
		endwhile;
	}

	wp_reset_postdata();

	// TABBED HEADERS
	echo '<ul class="tabs" data-tabs id="example-tabs">';
	echo '<li class="tabs-title is-active link-no-style">';
	echo '<a href="#all" aria-selected="true">All</a>';
	echo '</li>';
	$args = array(
	  'hide_empty' => 1,
	  'orderby'   => 'name',
	  'order'     => 'ASC',
	  'post_type' => 'Records',
	  'taxonomy'  => 'category',
	);
	$categories = get_categories($args);
	foreach ($categories as $category) {
	  echo
		'<li class="tabs-title link-no-style">
			<a href="#' . $category->slug . '" aria-selected="true" role="tab" data-toggle="tab">    
			  ' . $category->name . '
			</a>
		  </li>';
	}
	echo '</ul>';

	// TABBED CONTENT
	echo '<div class="tabs-content" data-tabs-content="example-tabs">';
	echo '<div class="tabs-panel is-active" id="' . $category->slug . '">';
	echo '<ul class="accordion" data-accordion data-allow-all-closed="true">';
	foreach ($categories as $category) {
	  $the_query = new WP_Query(array(
		'post_type'     => 'Records',
		'post_status'   => 'publish',
		'category_name' => 'category',
	  ));
	  while ($the_query->have_posts()) : $the_query->the_post();
		echo '<li class="accordion-item" data-accordion-item>';
		echo '<a href="#" class="accordion-title"><p>';
		the_title();
		echo '</p></a>';
		echo '<div class="accordion-content" data-tab-content>';
		echo "the_title()";
		echo '</div>';
		echo '</li>';
		
	  endwhile;
	  wp_reset_postdata();
	}
	echo '</ul>';
	echo '</div>';
	echo '</div>';

}

add_shortcode('reports', 'customplug_shortcode');


//for getting attachment url
function file_get_attachment()
{
	global $post;
	$args = array(
		'post_type'      => 'reports',
		'post_mime_type' => 'application/pdf',
		'post_parent'    => $post->ID,
	);

	$attachments     = get_posts($args);
	$attachment_link = wp_get_attachment_url($attachments);
}
add_action('init', 'file_get_attachment');
