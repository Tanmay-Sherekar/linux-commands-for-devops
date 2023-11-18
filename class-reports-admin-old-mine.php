<?php

/**
* The admin-specific functionality of the plugin.
*
* @link       https://anarsolutions.com
* @since      1.0.0
*
* @package    Reports management for Westlife
* @subpackage Reports/admin
*/

/**
* The admin-specific functionality of the plugin.
*
* Defines the plugin name, version, and two examples hooks for how to
* enqueue the admin-specific stylesheet and JavaScript.
*
* @package    Reports management for Westlife
* @subpackage Reports/admin
* @author     Mahesh Tile <mahesh.tile@anarsolutions.com>
*/

class Reports_Admin {

    private $plugin_name;
    private $version;

    private $config = '{"title":"Report Fields","prefix":"report_fields","domain":"report-fields","class_name":"Report_Fields","post-type":["post"],
		"context":"normal","priority":"default","cpt":"report_post","fields":[{"type":"select","label":"Category",
			"default":"Financial News & Information","options":"Financial News & Information: Financial News & Information\r\nAnnual Report: Annual Report","id":"report_fields_category"},
			{"type":"select","label":"Year","default":"2023","options":"2024:2024\r\n2023:2023","id":"report_fields_year"},{"type":"select","label":"Quarter","options":"Q1:Q1\r\nQ2:Q2\r\nQ3:Q3\r\nQ4:Q4","id":"report_fields_quarter"},{"type":"media","label":"Report","return":"url","modal-title":"Select Report","modal-button":"Attach","id":"report_fields_report"}]}';

    public function __construct( $plugin_name, $version ) {
        $this->plugin_name = $plugin_name;
        $this->version = $version;

        // Register the custom post type
        add_action( 'init', array( $this, 'register_custom_post_type' ) );

        // Hook to save custom fields when the post is saved
        // add_action( 'save_post', array( $this, 'save_report_fields' ) );

        $this->config = json_decode( $this->config, true );
		// add_action( 'add_meta_boxes', [ $this, 'add_meta_boxes' ] );
		add_action( 'admin_enqueue_scripts', [ $this, 'admin_enqueue_scripts' ] );
		add_action( 'admin_head', [ $this, 'admin_head' ] );
		add_action( 'save_post', [ $this, 'save_post' ] );

    }

    public function enqueue_styles() {
        // ... your existing code for enqueueing styles
    }

    public function enqueue_scripts() {
        // ... your existing code for enqueueing scripts
    }

    // Add this method to register the custom post type

    public function register_custom_post_type() {
        $labels = array(
            'name'                  => _x( 'Reports', 'Post Type General Name', 'westlife_reports' ),
            // ... your existing labels
        );

        $rewrite = array(
            'slug'                  => 'report',
            'with_front'            => true,
            'pages'                 => true,
            'feeds'                 => true,
        );

        $args = array(
            'label'                 => __( 'Report', 'westlife_reports' ),
            'description'           => __( 'Reports', 'westlife_reports' ),
            'labels'                => $labels,
            'supports'              => array( 'title', /* 'thumbnail', */ 'revisions' ),
            // 'taxonomies'            => array( 'category', 'report_post' ),
            'hierarchical'          => true,
            'public'                => true,
            'show_ui'               => true,
            'show_in_menu'          => true,
            'menu_position'         => 5,
            'show_in_admin_bar'     => true,
            'show_in_nav_menus'     => true,
            'can_export'            => true,
            'has_archive'           => true,
            'exclude_from_search'   => false,
            'publicly_queryable'    => true,
            'rewrite'               => $rewrite,
            'capability_type'       => 'page',
            'show_in_rest'          => true,
            'rest_base'             => 'reports',
            'register_meta_box_cb'  => array( $this, 'add_report_fields' ), // Add this line

        );

        register_post_type( 'report_post', $args );

    }

    // Add this method to register custom fields

    public function add_report_fields() {
        add_meta_box(
            'report_fields',
            'Report Fields',
            array( $this, 'add_meta_box_callback' ),
            'report_post',
            'normal',
            'default'
        );
    }



    /* public function add_meta_boxes() {
		foreach ( $this->config['post-type'] as $screen ) {
			add_meta_box(
				sanitize_title( $this->config['title'] ),
				$this->config['title'],
				[ $this, 'add_meta_box_callback' ],
				$screen,
				'report_post',
				$this->config['priority']
			);
		}
	} */

	public function admin_enqueue_scripts() {
		wp_enqueue_media();
	}

	public function admin_head() {
        ?><script>
            jQuery.noConflict();
            (function($) {
                $(function() {
                    $('body').on('click', '.rwp-media-toggle', function(e) {
                        e.preventDefault();
                        let button = $(this);
                        let rwpMediaUploader = null;
                        rwpMediaUploader = wp.media({
                            title: button.data('modal-title'),
                            button: {
                                text: button.data('modal-button')
                            },
                            multiple: true
                        }).on('select', function() {
                            let attachment = rwpMediaUploader.state().get('selection').first().toJSON();
                            button.prev().val(attachment[button.data('return')]);
                        }).open();
                    });
                });
            })(jQuery);
        </script><?php
	}

	public function save_post( $post_id ) {
		foreach ( $this->config['fields'] as $field ) {
			switch ( $field['type'] ) {
				default:
					if ( isset( $_POST[ $field['id'] ] ) ) {
						$sanitized = sanitize_text_field( $_POST[ $field['id'] ] );
						update_post_meta( $post_id, $field['id'], $sanitized );
					}
			}
		}
	}

	public function add_meta_box_callback() {
		$this->fields_table();
	}

	private function fields_table() {
		?><table class="form-table" role="presentation">
			<tbody><?php
				foreach ( $this->config['fields'] as $field ) {
					?><tr>
						<th scope="row"><?php $this->label( $field ); ?></th>
						<td><?php $this->field( $field ); ?></td>
					</tr><?php
				}
			?></tbody>
		</table><?php
	}

	private function label( $field ) {
		switch ( $field['type'] ) {
			case 'media':
				printf(
					'<label class="" for="%s_button">%s</label>',
					$field['id'], $field['label']
				);
				break;
			default:
				printf(
					'<label class="" for="%s">%s</label>',
					$field['id'], $field['label']
				);
		}
	}

	private function field( $field ) {
		switch ( $field['type'] ) {
			case 'media':
				$this->input( $field );
				$this->media_button( $field );
				break;
			case 'select':
				$this->select( $field );
				break;
			default:
				$this->input( $field );
		}
	}

	private function input( $field ) {
		if ( $field['type'] === 'media' ) {
			$field['type'] = 'text';
		}
		printf(
			'<input class="regular-text %s" id="%s" name="%s" %s type="%s" value="%s">',
			isset( $field['class'] ) ? $field['class'] : '',
			$field['id'], $field['id'],
			isset( $field['pattern'] ) ? "pattern='{$field['pattern']}'" : '',
			$field['type'],
			$this->value( $field )
		);
	}

	private function media_button( $field ) {
		printf(
			' <button class="button rwp-media-toggle" data-modal-button="%s" data-modal-title="%s" data-return="%s" id="%s_button" name="%s_button" type="button">%s</button>',
			isset( $field['modal-button'] ) ? $field['modal-button'] : __( 'Select this file', 'report-fields' ),
			isset( $field['modal-title'] ) ? $field['modal-title'] : __( 'Choose a file', 'report-fields' ),
			$field['return'],
			$field['id'], $field['id'],
			isset( $field['button-text'] ) ? $field['button-text'] : __( 'Upload', 'report-fields' )
		);
	}

	private function select( $field ) {
		printf(
			'<select id="%s" name="%s">%s</select>',
			$field['id'], $field['id'],
			$this->select_options( $field )
		);
	}

	private function select_selected( $field, $current ) {
		$value = $this->value( $field );
		if ( $value === $current ) {
			return 'selected';
		}
		return '';
	}

	private function select_options( $field ) {
		$output = [];
		$options = explode( "\r\n", $field['options'] );
		$i = 0;
		foreach ( $options as $option ) {
			$pair = explode( ':', $option );
			$pair = array_map( 'trim', $pair );
			$output[] = sprintf(
				'<option %s value="%s"> %s</option>',
				$this->select_selected( $field, $pair[0] ),
				$pair[0], $pair[1]
			);
			$i++;
		}
		return implode( '<br>', $output );
	}

	private function value( $field ) {
		global $post;
		if ( metadata_exists( 'post', $post->ID, $field['id'] ) ) {
			$value = get_post_meta( $post->ID, $field['id'], true );
		} else if ( isset( $field['default'] ) ) {
			$value = $field['default'];
		} else {
			return '';
		}
		return str_replace( '\u0027', "'", $value );
	}

}
