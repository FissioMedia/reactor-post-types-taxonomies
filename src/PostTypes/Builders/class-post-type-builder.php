<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\PostTypes\Builders;

use FissioMedia\Reactor\PostTypesTaxonomies\Columns\Builders\Column_Builder;
use FissioMedia\Reactor\PostTypesTaxonomies\Columns\Factories\Column_Builder_Factory;
use FissioMedia\Reactor\PostTypesTaxonomies\Common\Builders\Args_Builder;
use FissioMedia\Reactor\PostTypesTaxonomies\Common\Builders\Type_Builder;
use FissioMedia\Reactor\PostTypesTaxonomies\Labels\Label_Preset_Interface;
use FissioMedia\Reactor\PostTypesTaxonomies\Meta\Factories\Object_Meta_Builder_Factory;
use FissioMedia\Reactor\PostTypesTaxonomies\PostTypes\Models\Post_Type;
use FissioMedia\Reactor\PostTypesTaxonomies\PostTypes\Models\Post_Type_Config;
use FissioMedia\Reactor\PostTypesTaxonomies\PostTypes\Models\Post_Type_Extension;

/**
 * Builds the args of register_post_type(), see
 * https://developer.wordpress.org/reference/functions/register_post_type/
 *
 * @extends Type_Builder<Post_Meta_Builder>
 */
final class Post_Type_Builder extends Type_Builder
{
	private ?Label_Preset_Interface $label_preset = null;

	/**
	 * @param non-empty-lowercase-string $name
	 */
	public function __construct(
		string $name,
		Args_Builder $args,
		Column_Builder_Factory $column_factory,
		private Object_Meta_Builder_Factory $meta_factory,
		private Post_Type_Labels_Builder $labels,
		private Post_Type_Capabilities_Builder $capabilities,
		private Post_Type_Supports_Builder $supports,
		private Post_Type_Rewrite_Builder $rewrite
	) {
		parent::__construct( $name, $args, $column_factory );
	}

	/**
	 * @param callable(Post_Type_Labels_Builder): mixed $configure
	 */
	public function labels( callable $configure ): static
	{
		return $this->configure( $this->labels, $configure );
	}

	/**
	 * Generates the noun specific labels, labels set with labels() take
	 * precedence over the generated ones.
	 */
	public function label_preset( Label_Preset_Interface $preset ): static
	{
		$this->label_preset = $preset;

		return $this;
	}

	/**
	 * @param callable(Post_Type_Capabilities_Builder): mixed $configure
	 */
	public function capabilities( callable $configure ): static
	{
		return $this->configure( $this->capabilities, $configure );
	}

	/**
	 * @param callable(Post_Type_Supports_Builder): mixed $configure
	 */
	public function supports( callable $configure ): static
	{
		return $this->configure( $this->supports, $configure );
	}

	/**
	 * @param callable(Post_Type_Rewrite_Builder): mixed $configure
	 */
	public function rewrite( callable $configure ): static
	{
		return $this->configure( $this->rewrite, $configure );
	}

	public function exclude_from_search( bool $value ): static
	{
		$this->args->set( __FUNCTION__, $value );

		return $this;
	}

	public function show_in_parent_menu( string $value ): static
	{
		$this->args->set( 'show_in_menu', $value );

		return $this;
	}

	public function show_in_admin_bar( bool $value ): static
	{
		$this->args->set( __FUNCTION__, $value );

		return $this;
	}

	public function autosave_rest_controller_class( string $value ): static
	{
		$this->args->set( __FUNCTION__, $value );

		return $this;
	}

	public function disable_autosave_rest_controller(): static
	{
		$this->args->set( 'autosave_rest_controller_class', false );

		return $this;
	}

	public function revisions_rest_controller_class( string $value ): static
	{
		$this->args->set( __FUNCTION__, $value );

		return $this;
	}

	public function disable_revisions_rest_controller(): static
	{
		$this->args->set( 'revisions_rest_controller_class', false );

		return $this;
	}

	public function late_route_registration( bool $value ): static
	{
		$this->args->set( __FUNCTION__, $value );

		return $this;
	}

	public function menu_position( int $value ): static
	{
		$this->args->set( __FUNCTION__, $value );

		return $this;
	}

	public function menu_icon( string $value ): static
	{
		$this->args->set( __FUNCTION__, $value );

		return $this;
	}

	public function capability_type( string $value ): static
	{
		$this->args->set( __FUNCTION__, $value );

		return $this;
	}

	public function capability_types( string $singular, string $plural ): static
	{
		$this->args->set( 'capability_type', array( $singular, $plural ) );

		return $this;
	}

	public function map_meta_cap( bool $value ): static
	{
		$this->args->set( __FUNCTION__, $value );

		return $this;
	}

	/**
	 * @param callable(\WP_Post): void $value
	 */
	public function register_meta_box_cb( callable $value ): static
	{
		$this->args->set( __FUNCTION__, $value );

		return $this;
	}

	/**
	 * @param list<string> $value
	 */
	public function taxonomies( array $value ): static
	{
		$this->args->set( __FUNCTION__, $value );

		return $this;
	}

	public function has_archive( bool $value ): static
	{
		$this->args->set( __FUNCTION__, $value );

		return $this;
	}

	public function archive_slug( string $value ): static
	{
		$this->args->set( 'has_archive', $value );

		return $this;
	}

	public function can_export( bool $value ): static
	{
		$this->args->set( __FUNCTION__, $value );

		return $this;
	}

	public function delete_with_user( bool $value ): static
	{
		$this->args->set( __FUNCTION__, $value );

		return $this;
	}

	/**
	 * @param list<array{0: string, 1?: array<string, mixed>, 2?: list<mixed>}> $value
	 */
	public function template( array $value ): static
	{
		$this->args->set( __FUNCTION__, $value );

		return $this;
	}

	public function no_template_lock(): static
	{
		$this->args->set( 'template_lock', false );

		return $this;
	}

	public function template_lock_all(): static
	{
		$this->args->set( 'template_lock', 'all' );

		return $this;
	}

	public function template_lock_insert(): static
	{
		$this->args->set( 'template_lock', 'insert' );

		return $this;
	}

	public function template_lock_content_only(): static
	{
		$this->args->set( 'template_lock', 'contentOnly' );

		return $this;
	}

	/**
	 * @param callable(Column_Builder): mixed $configure
	 */
	public function add_posts_list_table_column( string $key, string $label, callable $configure ): static
	{
		return $this->configure_column( $key, $label, $configure );
	}

	public function remove_posts_list_table_column( string $key ): static
	{
		return $this->remove_column( $key );
	}

	/**
	 * @param callable(Post_Meta_Builder): mixed $configure
	 */
	public function register_post_meta( string $key, callable $configure ): static
	{
		return $this->configure_meta( $key, $configure );
	}

	public function build(): Post_Type
	{
		if ( $this->has_meta() ) {
			$this->support_custom_fields();
		}

		if ( $this->label_preset ) {
			$labels = $this->label_preset->post_type_labels( $this->is_hierarchical() );

			$this->labels( fn( Post_Type_Labels_Builder $builder ) => $builder->defaults( $labels ) );
		}

		return new Post_Type(
			new Post_Type_Config( $this->name, $this->build_args() ),
			$this->build_extension()
		);
	}

	private function build_extension(): Post_Type_Extension
	{
		$meta = $this->build_meta();

		return new Post_Type_Extension( $this->name, $meta, $this->build_columns( $meta ) );
	}

	protected function create_meta_builder( string $key ): Post_Meta_Builder
	{
		return $this->meta_factory->create_builder( Post_Meta_Builder::class, $key );
	}

	/**
	 * Registered post meta requires the custom-fields feature. When the
	 * supports were not configured, keep the WP defaults (title, editor),
	 * which would otherwise be lost by passing an explicit supports array.
	 */
	private function support_custom_fields(): void
	{
		$configured = $this->is_configured( $this->supports );

		$this->supports(
			fn( Post_Type_Supports_Builder $supports ) => $configured
				? $supports->custom_fields()
				: $supports->title()->editor()->custom_fields()
		);
	}
}
