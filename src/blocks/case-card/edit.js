import { __ } from '@wordpress/i18n';
import { useBlockProps, RichText, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, SelectControl, TextControl } from '@wordpress/components';

const PLATFORMS = [ 'WordPress', 'WooCommerce', 'Automation', 'Shopify' ].map( ( p ) => ( {
	label: p,
	value: p,
} ) );

export default function Edit( { attributes, setAttributes } ) {
	const { platform, siteLabel, title, task, built, url, image } = attributes;
	const blockProps = useBlockProps( { className: 'case-card' } );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Case settings', 'cv-theme' ) }>
					<SelectControl
						label={ __( 'Platform', 'cv-theme' ) }
						value={ platform }
						options={ PLATFORMS }
						onChange={ ( value ) => setAttributes( { platform: value } ) }
						__nextHasNoMarginBottom
					/>
					<TextControl
						label={ __( 'Site label', 'cv-theme' ) }
						value={ siteLabel }
						onChange={ ( value ) => setAttributes( { siteLabel: value } ) }
						__nextHasNoMarginBottom
					/>
					<TextControl
						label={ __( 'Case study URL', 'cv-theme' ) }
						type="url"
						value={ url }
						onChange={ ( value ) => setAttributes( { url: value } ) }
						__nextHasNoMarginBottom
					/>
					<TextControl
						label={ __( 'Image file name (no extension)', 'cv-theme' ) }
						value={ image }
						onChange={ ( value ) => setAttributes( { image: value } ) }
						__nextHasNoMarginBottom
					/>
				</PanelBody>
			</InspectorControls>

			<article { ...blockProps }>
				<div className="case-card__shot" aria-hidden="true">
					<div className="case-card__shot-bar">
						<span>{ siteLabel }</span>
						<i />
					</div>
					<div className="case-card__shot-body">
						<b />
						<b />
					</div>
				</div>

				<span className="case-card__chip">{ platform }</span>

				<div className="case-card__body">
					<RichText
						tagName="h3"
						className="case-card__title"
						value={ title }
						onChange={ ( value ) => setAttributes( { title: value } ) }
						placeholder={ __( 'Project title', 'cv-theme' ) }
						allowedFormats={ [] }
					/>
					<p className="case-card__text">
						<strong>{ __( 'Task:', 'cv-theme' ) }</strong>{ ' ' }
						<RichText
							tagName="span"
							value={ task }
							onChange={ ( value ) => setAttributes( { task: value } ) }
							placeholder={ __( 'What was the task?', 'cv-theme' ) }
							allowedFormats={ [] }
						/>
					</p>
					<p className="case-card__text case-card__text--built">
						<strong>{ __( 'Built:', 'cv-theme' ) }</strong>{ ' ' }
						<RichText
							tagName="span"
							value={ built }
							onChange={ ( value ) => setAttributes( { built: value } ) }
							placeholder={ __( 'What was built?', 'cv-theme' ) }
							allowedFormats={ [] }
						/>
					</p>
				</div>

				{ url && <span className="case-card__link">View case study →</span> }
			</article>
		</>
	);
}