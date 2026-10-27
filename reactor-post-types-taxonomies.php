<?php
/**
 * Plugin Name: Reactor Post Types and Taxonomies
 * Description: Fluid builders for registering custom post types and taxonomies.
 * Author: FissioMedia
 * Author URI: https://www.fissiomedia.fi/
 * Version: 1.0.0
 * License: GPLv3
 * Requires at least: 6.5
 * Tested up to: 6.8
 * Requires PHP: 8.3
 *
 * Copyright 2025 Markkinointitoimisto FissioMedia Oy  (https://www.fissiomedia.fi/)
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program.  If not, see <https://www.gnu.org/licenses/>.
 *
 * @package Reactor Post Types and Taxonomies
 */

declare(strict_types=1);

if ( ! function_exists( 'reactor_post_types_taxonomies_register_1_dot_0_dot_0' ) && function_exists( 'add_action' ) ) {

	if ( ! class_exists( 'Reactor_Post_Types_Taxonomies_Versions', false ) ) {
		require_once __DIR__ . '/src/class-reactor-post-types-taxonomies-versions.php';

		add_action( 'plugins_loaded', array( 'Reactor_Post_Types_Taxonomies_Versions', 'initialize_latest_version' ), 1, 0 );
	}

	add_action( 'plugins_loaded', 'reactor_post_types_taxonomies_register_1_dot_0_dot_0', 0, 0 );

	function reactor_post_types_taxonomies_register_1_dot_0_dot_0(): void {
		$versions = Reactor_Post_Types_Taxonomies_Versions::instance();

		$versions->register( '1.0.0', 'reactor_post_types_taxonomies_initialize_1_dot_0_dot_0' );
	}

	function reactor_post_types_taxonomies_initialize_1_dot_0_dot_0(): void {
		if ( ! class_exists( 'Reactor_Post_Types_Taxonomies_Loader', false ) ) {
			require_once __DIR__ . '/src/class-reactor-post-types-taxonomies-loader.php';
		}

		$loader = Reactor_Post_Types_Taxonomies_Loader::instance();

		spl_autoload_register( array( $loader, 'autoload' ) );

		$error_handler = function( Throwable $exception ) {
			error_log( print_r( $exception, true ) );

			add_action(
				'admin_notices',
				fn() => printf(
					'<div class="notice notice-error">
						<p><strong>%s</strong>: %s</p>
					</div>',
					'Reactor Post Types and Taxonomies',
					esc_html( $exception->getMessage() )
				)
			);
		};

		add_action( 'init', fn() => $loader->init_hooks( $error_handler ), 1, 0 );
	}

}
