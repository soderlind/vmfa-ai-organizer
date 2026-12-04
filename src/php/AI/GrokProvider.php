<?php
/**
 * Grok (xAI) AI Provider.
 *
 * @package VmfaAiOrganizer
 */

declare(strict_types=1);

namespace VmfaAiOrganizer\AI;

defined( 'ABSPATH' ) || exit;

/**
 * Grok-based folder suggestion provider.
 */
class GrokProvider extends AbstractProvider {

	/**
	 * The xAI API endpoint.
	 */
	private const API_URL = 'https://api.x.ai/v1/chat/completions';

	/**
	 * {@inheritDoc}
	 */
	public function get_name(): string {
		return 'grok';
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_label(): string {
		return __( 'Grok (xAI)', 'vmfa-ai-organizer' );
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
				'reason'          => __( 'Grok API key not configured.', 'vmfa-ai-organizer' ),
			];
		}

		$api_key = $this->get_setting( 'grok_key' );
		$model   = $this->get_setting( 'grok_model' ) ?: 'grok-beta';

		$user_prompt = $this->build_user_prompt( $media_metadata, $folder_paths, $max_depth, $allow_new_folders, $suggested_folders );

		// Note: Grok vision API format is OpenAI-compatible.
		$user_content = $this->build_openai_compatible_user_content( $user_prompt, $image_data );

		$response = $this->make_request(
			self::API_URL,
			$this->build_openai_compatible_chat_body( $model, $user_content, 500, 0.3 ),
			[
				'Authorization' => "Bearer {$api_key}",
			]
		);

		if ( ! $response['success'] ) {
			return [
				'action'          => 'skip',
				'folder_id'       => null,
				'new_folder_path' => null,
				'confidence'      => 0.0,
				'reason'          => sprintf(
					/* translators: %s: error message */
					__( 'Grok API error: %s', 'vmfa-ai-organizer' ),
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
		$api_key = $settings['grok_key'] ?? '';
		$model   = $settings['grok_model'] ?? 'grok-beta';

		if ( empty( $api_key ) ) {
			return __( 'Grok API key is required.', 'vmfa-ai-organizer' );
		}

		$response = $this->make_request(
			self::API_URL,
			[
				'model'      => $model,
				'messages'   => [
					[
						'role'    => 'user',
						'content' => 'Say "OK" if you can read this.',
					],
				],
				'max_tokens' => 10,
			],
			[
				'Authorization' => "Bearer {$api_key}",
			]
		);

		if ( ! $response['success'] ) {
			return $response['error'];
		}

		return null;
	}

	/**
	 * {@inheritDoc}
	 */
	public function is_configured(): bool {
		$api_key = $this->get_setting( 'grok_key' );
		return ! empty( $api_key );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_available_models(): array {
		return [
			'grok-beta'   => 'Grok Beta',
			'grok-2'      => 'Grok 2',
			'grok-2-mini' => 'Grok 2 Mini',
		];
	}
}
