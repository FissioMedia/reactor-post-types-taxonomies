<?php

declare(strict_types=1);

final class Reactor_Post_Types_Taxonomies_Versions
{
	private static ?self $instance = null;

	/**
	 * @var array<string, callable(): void>
	 */
	private array $versions = array();

	public static function instance(): self
	{
		return self::$instance ??= new self();
	}

	public static function initialize_latest_version(): void
	{
		$self = self::instance();

		call_user_func( $self->latest_version_callback() );
	}

	/**
	 * @param callable(): void $initiator
	 */
	public function register( string $version, callable $initiator ): void
	{
		if ( ! isset( $this->versions[$version] ) ) {
			$this->versions[$version] = $initiator;
		}
	}

	private function latest_version(): string
	{
		// Numeric-looking keys, such as "2", become integers.
		$versions = array_map( 'strval', array_keys( $this->versions ) );

		usort( $versions, fn( string $a, string $b ): int => version_compare( $a, $b ) );

		return end( $versions ) ?: '';
	}

	/**
	 * @return callable(): void
	 */
	private function latest_version_callback(): callable
	{
		return $this->versions[ $this->latest_version() ] ?? function (): void {};
	}
}
