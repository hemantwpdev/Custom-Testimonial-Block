/**
 * Retrieves the translation of text.
 *
 * @see https://developer.wordpress.org/block-editor/reference-guides/packages/packages-i18n/
 */
import { __ } from '@wordpress/i18n';

/**
 * React hook that is used to mark the block wrapper element.
 * It provides all the necessary props like the class name.
 *
 * @see https://developer.wordpress.org/block-editor/reference-guides/packages/packages-block-editor/#useblockprops
 */
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';

import { PanelBody, RangeControl, SelectControl, ToggleControl } from '@wordpress/components';

import { useSelect } from '@wordpress/data';

/**
 * Lets webpack process CSS, SASS or SCSS files referenced in JavaScript files.
 * Those files can contain any CSS code that gets applied to the editor.
 *
 * @see https://www.npmjs.com/package/@wordpress/scripts#using-css
 */
import './editor.scss';

/**
 * The edit function describes the structure of your block in the context of the
 * editor. This represents what the editor will render when the block is used.
 *
 * @see https://developer.wordpress.org/block-editor/reference-guides/block-api/block-edit-save/#edit
 *
 * @return {Element} Element to render.
 */
export default function Edit({ attributes, setAttributes }) {
	const { count, show_avatar, attach_client_website_url, category, autoplay, autoplay_speed } = attributes;

	const categories = useSelect((select) => {
    const terms = select('core').getEntityRecords(
        'taxonomy',
        'ctb_testimonial_category',
        { per_page: count, hide_empty: true } // ✅ only categories with posts
    );
    if (!terms) return [];
    return terms.map(term => ({
        label: term.name,
        value: term.slug,
    }));
}, []);

	return (
		<div { ...useBlockProps() }>
		<InspectorControls>
			<PanelBody title={ __( 'Testimonial Settings', 'custom-testimonial-block' ) }>
				<RangeControl
		            __nextHasNoMarginBottom
		            __next40pxDefaultSize
		            label={ __( 'Testimonials to Display', 'custom-testimonial-block' ) }
		            value={ count }
		            onChange={ ( value ) => setAttributes( {count:value } ) }
		            min={ 1 }
		            max={ 100 }
		        />
		        <ToggleControl
		            __nextHasNoMarginBottom
		            label={ __( 'Enable Client Profile Image', 'custom-testimonial-block' ) }
		            help={
		                show_avatar
		                    ? __( 'Show client profile picture.', 'custom-testimonial-block' )
		                    : __( 'Hide client profile picture.', 'custom-testimonial-block' )
		            }
		            checked={ show_avatar }
		            onChange={ ( value ) => setAttributes( { show_avatar: value } ) }
		        />
		        <ToggleControl
		            __nextHasNoMarginBottom
		            label={ __( 'Attach Client Website URL', 'custom-testimonial-block' ) }
		            checked={ attach_client_website_url }
		            onChange={ ( value ) => setAttributes( { attach_client_website_url: value } ) }
		        />
		        <SelectControl
		            label={ __( 'Show Testimonials From', 'custom-testimonial-block' ) }
		            value={ category }
		            options={ [
		                { label: __( 'All categories', 'custom-testimonial-block' ), value: '' },
		                ...categories
		            ] }
		            onChange={ ( Selectedcategory ) => setAttributes({category:Selectedcategory}) }
		            __next40pxDefaultSize
		            __nextHasNoMarginBottom
		        />
		        <ToggleControl
		            __nextHasNoMarginBottom
		            label={ __( 'Autoplay', 'custom-testimonial-block' ) }
		            checked={ autoplay }
		            onChange={ ( value ) => setAttributes( { autoplay: value } ) }
		        />
				{ autoplay && (
			        <RangeControl
			            __nextHasNoMarginBottom
			            __next40pxDefaultSize
			            label={ __( 'Autoplay Speed (ms)', 'custom-testimonial-block' ) }
			            value={ autoplay_speed }
			            onChange={ ( value ) => setAttributes( {autoplay_speed:value } ) }
			            min={ 1000 }
			            max={ 20000 }
			            step={500}
			        />
				) }
			</PanelBody>
		</InspectorControls>
		<div>
            <p>{__('This block will render testimonials on the front end.', 'custom-testimonial-block')}</p>
        </div>
		</div>
	);
}
