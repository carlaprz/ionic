<?php
/**
 * Floresta Rugby Club — ajustes puntuales en la portada (Elementor).
 *
 * El contenido de la home vive en la base de datos; estos filtros aplican
 * los cambios solicitados sin tocar medios ni el editor manualmente.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Modifica el HTML de la portada antes de renderizarlo.
 *
 * @param string $content Contenido de la entrada o página.
 * @return string
 */
function floresta_filter_front_page_content( $content ) {
	if ( ! is_front_page() || ! is_string( $content ) || $content === '' ) {
		return $content;
	}

	/*
	 * 1) Testimonios: se deja de renderizar (bloque equivalente comentado en código).
	 * Del widget del título (63c5db4) hasta antes del divisor previo a "NOS APOYAN" (d86f15e).
	 */
	$content = preg_replace(
		'/<div class="elementor-element elementor-element-63c5db4[\s\S]*?(?=<div class="elementor-element elementor-element-d86f15e)/',
		'<!-- TESTIMONIOS (sección deshabilitada temporalmente) -->',
		$content,
		1
	);

	/*
	 * 2) "NOS APOYAN": mover al pie de la página (después del resto del layout Elementor).
	 */
	$nos_apoyan_pattern = '/(<div class="elementor-element elementor-element-d86f15e[\s\S]*?<div class="elementor-element elementor-element-ef845e4[\s\S]*?<\/div>\s*<\/div>\s*<\/div>)/';
	if ( preg_match( $nos_apoyan_pattern, $content, $matches ) ) {
		$nos_apoyan_block = $matches[1];
		$content          = preg_replace( $nos_apoyan_pattern, '', $content, 1 );
		$reordered        = preg_replace(
			'/(<div data-elementor-type="wp-page"[^>]*class="elementor elementor-14">[\s\S]*)(<\/div>\s*)$/',
			'$1' . $nos_apoyan_block . '$2',
			$content,
			1
		);
		$content          = is_string( $reordered ) ? $reordered : $content . $nos_apoyan_block;
	}

	// 3) Título FIXTURE 2026 → FIXTURE 2027.
	$content = str_replace( 'FIXTURE 2026', 'FIXTURE 2027', $content );

	return $content;
}
add_filter( 'the_content', 'floresta_filter_front_page_content', 999 );