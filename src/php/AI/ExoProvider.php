<?php
/**
 * Exo AI Provider (distributed local LLM).
 *
 * @package VmfaAiOrganizer
 */

declare(strict_types=1);

namespace VmfaAiOrganizer\AI;

defined( 'ABSPATH' ) || exit;

/**
 * Exo-based folder suggestion provider for distributed local LLM inference.
 */
class ExoProvider extends AbstractProvider {

	/**
	 * Default Exo API URL.
	 */
	private const DEFAULT_URL = 'http://localhost:52415';

	/**
	 * {@inheritDoc}
	 */
	public function get_name(): string {
		return 'exo';
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_label(): string {
		return __( 'Exo (Distributed Local)', 'vmfa-ai-organizer' );
	}

	/**
	 * {@inheritDoc}
	 *
	 * @param array<string, mixed>      $media_metadata    Media metadata.
	 * @param array<string, int>        $folder_paths      Available folder paths mapped to term IDs.
	 * @param int                       $max_depth         Maximum folder depth allowed.
	 * @param bool                      $allow_new_folders Whether new folders can be proposed.
	 * @param array<string, mixed>|null $image_data        Image data for vision analysis.
	 * @param array<string>             $suggested_folders Folders already suggested in this scan session.
	 */
	public function analyze(
		array $media_metadata,
		array $folder_paths,
		int $max_depth,
		bool $allow_new_folders,
		?array $image_data = null,
		array $suggested_folders = []
	): array {
		if ( ! $this->is_configured() ) {
			return [
				'action'          => 'skip',
				'folder_id'       => null,
				'new_folder_path' => null,
				'confidence'      => 0.0,
				'reason'          => __( 'Exo is not configured or not running.', 'vmfa-ai-organizer' ),
			];
		}

		$base_url = $this->get_setting( 'exo_endpoint' ) ?: self::DEFAULT_URL;
		$model    = $this->get_setting( 'exo_model' ) ?: 'llama-3.2-3b';

		$user_prompt = $this->build_user_prompt( $media_metadata, $folder_paths, $max_depth, $allow_new_folders, $suggested_folders );

		// Exo uses OpenAI-compatible API.
		// Note: Vision support depends on the model being used.
		$user_content = $this->build_openai_compatible_user_content( $user_prompt, $image_data );

		$response = $this->make_request(
			rtrim( $base_url, '/' ) . '/v1/chat/completions',
			$this->build_openai_compatible_chat_body( $model, $user_content, 500, 0.3 )
		);

		if ( ! $response['success'] ) {
			return [
				'action'          => 'skip',
				'folder_id'       => null,
				'new_folder_path' => null,
				'confidence'      => 0.0,
				'reason'          => sprintf(
					/* translators: %s: error message */
					__( 'Exo error: %s', 'vmfa-ai-organizer' ),
					$response['error']
				),
			];
		}

		$content = $response['data']['choices'][0]['message']['content'] ?? '';

		$result                = $this->parse_response( $content, $folder_paths );
		$result['token_usage'] = $this->extract_token_usage( $response['data'] );

		return $result;
	}

	/**
	 * {@inheritDoc}
	 *
	 * @param array<string, mixed> $settings Provider settings to test.
	 */
	public function test( array $settings ): ?string {
		$base_url = $settings['exo_endpoint'] ?? self::DEFAULT_URL;

		// Check if Exo is running.
		$response = wp_remote_get(
			rtrim( $base_url, '/' ) . '/v1/models',
			[ 'timeout' => 5 ]
		);

		if ( is_wp_error( $response ) ) {
			return sprintf(
				/* translators: %s: Exo URL */
				__( 'Cannot connect to Exo at %s. Is it running?', 'vmfa-ai-organizer' ),
				$base_url
			);
		}

		$status_code = wp_remote_retrieve_response_code( $response );
		if ( 200 !== $status_code ) {
			return __( 'Exo is not responding correctly.', 'vmfa-ai-organizer' );
		}

		return null;
	}

	/**
	 * {@inheritDoc}
	 */
	public function is_configured(): bool {
		$base_url = $this->get_setting( 'exo_endpoint' ) ?: self::DEFAULT_URL;

		// Quick check if Exo is running.
		$response = wp_remote_get(
			rtrim( $base_url, '/' ) . '/v1/models',
			[ 'timeout' => 2 ]
		);

		return ! is_wp_error( $response ) && 200 === wp_remote_retrieve_response_code( $response );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_available_models(): array {
		return [
			'llama-3.2-3b' => 'Llama 3.2 (3B)',
			'llama-3.2-1b' => 'Llama 3.2 (1B)',
			'llama-3.1-8b' => 'Llama 3.1 (8B)',
			'mistral-7b'   => 'Mistral (7B)',
			'deepseek-r1'  => 'DeepSeek R1',
		];
	}
}
