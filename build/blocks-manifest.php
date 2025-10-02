<?php
// This file is generated. Do not modify it manually.
return array(
	'custom-testimonial-block' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'create-block/custom-testimonial-block',
		'version' => '0.1.0',
		'title' => 'Custom Testimonial Block',
		'category' => 'widgets',
		'icon' => 'editor-quote',
		'description' => 'Add client testimonials with rating, image/logo.',
		'example' => array(
			
		),
		'supports' => array(
			'html' => false,
			'color' => array(
				'text' => false
			),
			'spacing' => array(
				'margin' => true,
				'padding' => true
			)
		),
		'attributes' => array(
			'count' => array(
				'type' => 'number',
				'default' => 3
			),
			'show_avatar' => array(
				'type' => 'boolean',
				'default' => true
			),
			'attach_client_website_url' => array(
				'type' => 'boolean',
				'default' => true
			),
			'category' => array(
				'type' => 'string',
				'default' => ''
			),
			'autoplay' => array(
				'type' => 'boolean',
				'default' => false
			),
			'autoplay_speed' => array(
				'type' => 'number',
				'default' => 5000
			)
		),
		'textdomain' => 'custom-testimonial-block',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	)
);
