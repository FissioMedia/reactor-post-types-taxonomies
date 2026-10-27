<?php

declare(strict_types=1);

use FissioMedia\Reactor\PostTypesTaxonomies\Common\Factories\Provider_Factory;
use FissioMedia\Reactor\PostTypesTaxonomies\Hooks\Error_Reporter;
use FissioMedia\Reactor\PostTypesTaxonomies\Hooks\Hooks_Interface;
use FissioMedia\Reactor\PostTypesTaxonomies\Hooks\Hooks_Factory;

final class Reactor_Post_Types_Taxonomies_Loader
{
	private static ?self $instance = null;

	/**
	 * @param array<string, array<string, string>> $class_map
	 */
	private function __construct(
		private string $namespace,
		private string $src,
		private array $class_map
	) {}

	public static function instance(): self
	{
		if ( null === self::$instance ) {
			self::$instance = new self(
				'FissioMedia\Reactor\PostTypesTaxonomies',
				__DIR__,
				array(

					/**
					 * Commons
					 */

					'Common/Args' => array(
						'Arg' => 'class-arg',
					),

					'Common/Builders' => array(
						'Arg_Builder_Interface' => 'arg-builder-interface',
						'Args_Builder' => 'class-args-builder',
						'Object_Builder' => 'class-object-builder',
						'Rewrite_Builder' => 'class-rewrite-builder',
						'Type_Builder' => 'class-type-builder',
					),

					'Common/Exceptions' => array(
						'Arg_Exception' => 'class-arg-exception',
						'Name_Exception' => 'class-name-exception',
						'Registration_Exception' => 'class-registration-exception',
					),

					'Common/Factories' => array(
						'Provider_Factory' => 'class-provider-factory',
					),

					'Common/Validators' => array(
						'Name_Validator' => 'class-name-validator',
					),

					/**
					 * Columns
					 */

					'Columns/Builders' => array(
						'Column_Builder' => 'class-column-builder',
					),

					'Columns/Factories' => array(
						'Column_Builder_Factory' => 'class-column-builder-factory',
						'Column_Position_Factory' => 'class-column-position-factory',
					),

					'Columns/Models' => array(
						'List_Table_Column' => 'class-list-table-column',
						'List_Table_Columns' => 'class-list-table-columns',
						'Meta_Sort' => 'class-meta-sort',
					),

					'Columns/Positions' => array(
						'Column_Position_Interface' => 'column-position-interface',
						'Column_Position_After' => 'class-column-position-after',
						'Column_Position_Append' => 'class-column-position-append',
						'Column_Position_Before' => 'class-column-position-before',
						'Column_Position_First' => 'class-column-position-first',
						'Column_Position_Last' => 'class-column-position-last',
						'Column_Position_Removed' => 'class-column-position-removed',
					),

					/**
					 * Hooks
					 */

					'Hooks/Exceptions' => array(
						'Register_Exception' => 'class-register-exception',
						'Meta_Register_Exception' => 'class-meta-register-exception',
					),

					'Hooks' => array(
						'Error_Reporter' => 'class-error-reporter',
						'Hooks_Factory' => 'class-hooks-factory',
						'Hooks_Interface' => 'hooks-interface',
						'Post_Types_Hooks' => 'class-post-types-hooks',
						'Taxonomies_Hooks' => 'class-taxonomies-hooks',
					),

					/**
					 * Labels
					 */

					'Labels' => array(
						'Label_Preset_Interface' => 'label-preset-interface',
					),

					'Labels/Presets' => array(
						'English_Labels' => 'class-english-labels',
						'Finnish_Labels' => 'class-finnish-labels',
					),

					/**
					 * Meta
					 */

					'Meta/Builders' => array(
						'Object_Meta_Builder' => 'class-object-meta-builder',
						'Object_Schema_Builder' => 'class-object-schema-builder',
						'Schema_Builder' => 'class-schema-builder',
						'Schema_Field_Builder' => 'class-schema-field-builder',
					),

					'Meta/Factories' => array(
						'Object_Meta_Builder_Factory' => 'class-object-meta-builder-factory',
						'Schema_Builder_Factory' => 'class-schema-builder-factory',
					),

					'Meta/Models' => array(
						'Meta_Config' => 'class-meta-config',
					),

					/**
					 * Post types
					 */

					'PostTypes/Builders' => array(
						'Post_Meta_Builder' => 'class-post-meta-builder',
						'Post_Type_Builder' => 'class-post-type-builder',
						'Post_Type_Capabilities_Builder' => 'class-post-type-capabilities-builder',
						'Post_Type_Extension_Builder' => 'class-post-type-extension-builder',
						'Post_Type_Labels_Builder' => 'class-post-type-labels-builder',
						'Post_Type_Rewrite_Builder' => 'class-post-type-rewrite-builder',
						'Post_Type_Supports_Builder' => 'class-post-type-supports-builder',
					),

					'PostTypes/Factories' => array(
						'Post_Type_Builder_Factory' => 'class-post-type-builder-factory',
					),

					'PostTypes/Models' => array(
						'Post_Type_Config' => 'class-post-type-config',
						'Post_Type' => 'class-post-type',
						'Post_Type_Extension' => 'class-post-type-extension',
					),

					'PostTypes' => array(
						'Post_Types_Provider' => 'class-post-types-provider',
					),

					/**
					 * Taxonomies
					 */

					'Taxonomies/Builders' => array(
						'Taxonomy_Builder' => 'class-taxonomy-builder',
						'Taxonomy_Capabilities_Builder' => 'class-taxonomy-capabilities-builder',
						'Taxonomy_Default_Term_Builder' => 'class-taxonomy-default-term-builder',
						'Taxonomy_Extension_Builder' => 'class-taxonomy-extension-builder',
						'Taxonomy_Labels_Builder' => 'class-taxonomy-labels-builder',
						'Taxonomy_Rewrite_Builder' => 'class-taxonomy-rewrite-builder',
						'Term_Meta_Builder' => 'class-term-meta-builder',
					),

					'Taxonomies/Factories' => array(
						'Taxonomy_Builder_Factory' => 'class-taxonomy-builder-factory',
					),

					'Taxonomies/Models' => array(
						'Taxonomy_Config' => 'class-taxonomy-config',
						'Taxonomy' => 'class-taxonomy',
						'Taxonomy_Extension' => 'class-taxonomy-extension',
					),

					'Taxonomies' => array(
						'Taxonomies_Provider' => 'class-taxonomies-provider',
					),
				)
			);
		}

		return self::$instance;
	}

	public function autoload(string $class): void
	{
		if ($this->in_namespace($class)) {
			list($namespace, $class_name) = $this->class_parts($class);

			$this->load_file(
				$this->file_name($namespace, $class_name)
			);
		}
	}

	/**
	 * @param callable(\Throwable): mixed $error_handler
	 */
	public function init_hooks(callable $error_handler): void
	{
		$errors = new Error_Reporter($error_handler);

		foreach ($this->create_hooks($errors) as $hook) {
			$errors->attempt(fn() => $hook->init());
		}
	}

	/**
	 * @return list<Hooks_Interface>
	 */
	private function create_hooks(Error_Reporter $errors): array
	{
		$factory = new Hooks_Factory(
			new Provider_Factory(
				array_values(get_post_types(array('_builtin' => true))),
				array_values(get_taxonomies(array('_builtin' => true)))
			),
			$errors
		);

		return $factory->create_hooks();
	}

	private function in_namespace(string $class): bool
	{
		return str_starts_with($class, $this->namespace);
	}

	private function file_name(string $namespace, string $class_name): string
	{
		if ('/' !== DIRECTORY_SEPARATOR) {
			$namespace = str_replace(
				DIRECTORY_SEPARATOR,
				'/',
				$namespace
			);
		}

		$file_name = $this->class_map[$namespace][$class_name] ?? '';

		return $namespace . DIRECTORY_SEPARATOR . $file_name;
	}

	/**
	 * @return array{string, string}
	 */
	private function class_parts(string $class): array
	{
		$parts = array_filter(
			explode(
				DIRECTORY_SEPARATOR,
				str_replace(
					array($this->namespace, '\\'),
					array('', DIRECTORY_SEPARATOR),
					$class
				)
			)
		);

		$class = array_pop($parts) ?? '';

		return array(implode(DIRECTORY_SEPARATOR, $parts), $class);
	}

	private function load_file(string $file_name): void
	{
		$file = $this->path_to_file($file_name);

		if (file_exists($file)) {
			require_once $file;
		}
	}

	private function path_to_file(string $name): string
	{
		return $name ? $this->src . DIRECTORY_SEPARATOR . $name . '.php' : '';
	}
}
