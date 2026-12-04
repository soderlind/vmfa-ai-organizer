<?php
/**
 * Tests for AIAnalysisService.
 *
 * @package VmfaAiOrganizer
 */

declare(strict_types=1);

namespace VmfaAiOrganizer\Tests\Services;

use VmfaAiOrganizer\Tests\BrainMonkeyTestCase;
use VmfaAiOrganizer\Services\AIAnalysisService;
use Brain\Monkey\Functions;

/**
 * AI Analysis Service test class.
 */
class AIAnalysisServiceTest extends BrainMonkeyTestCase {

	/**
	 * Test double for AIAnalysisService.
	 *
	 * @param array<string, mixed> $metadata     Media metadata to return.
	 * @param array<string, int>   $folder_paths Folder paths to return.
	 */
	private function make_test_service( array $metadata, array $folder_paths ): AIAnalysisService {
		return new class($metadata, $folder_paths) extends AIAnalysisService {
			/** @var array<string, mixed> */
			private array $test_metadata;
			/** @var array<string, int> */
			private array $test_folder_paths;

			public function __construct( array $metadata, array $folder_paths ) {
				$this->test_metadata     = $metadata;
				$this->test_folder_paths = $folder_paths;
			}

			public function get_media_metadata( int $attachment_id ): array {
				return $this->test_metadata;
			}

			public function get_folder_paths( bool $refresh = false ): array {
				return $this->test_folder_paths;
			}
		};
	}

	/**
	 * Test service instantiation.
	 */
	public function test_service_instantiation(): void {
		$service = new AIAnalysisService();

		$this->assertInstanceOf( AIAnalysisService::class, $service );
	}

	/**
	 * Test get_media_metadata extracts filename.
	 */
	public function test_get_media_metadata_extracts_filename(): void {
		$attachment_id = 123;
		$post          = $this->create_mock_attachment( $attachment_id, 'beach-sunset.jpg' );

		Functions\when( 'get_post' )->justReturn( $post );
		Functions\when( 'get_post_meta' )->justReturn( '' );
		Functions\when( 'wp_get_attachment_metadata' )->justReturn( [] );
		Functions\when( 'get_attached_file' )->justReturn( '/uploads/beach-sunset.jpg' );
		Functions\when( 'wp_get_attachment_url' )->justReturn( 'https://example.com/wp-content/uploads/beach-sunset.jpg' );

		$service  = new AIAnalysisService();
		$metadata = $service->get_media_metadata( $attachment_id );

		$this->assertArrayHasKey( 'filename', $metadata );
		$this->assertEquals( 'beach-sunset.jpg', $metadata['filename'] );
		$this->assertArrayHasKey( 'mime_type', $metadata );
		$this->assertEquals( 'image/jpeg', $metadata['mime_type'] );
	}

	/**
	 * Test get_image_data falls back to remote URL when local file path is unavailable.
	 */
	public function test_get_image_data_falls_back_to_remote_url_when_no_local_file(): void {
		$attachment_id = 123;
		$post          = $this->create_mock_attachment( $attachment_id, 'beach.jpg' );

		Functions\when( 'get_post' )->justReturn( $post );
		Functions\when( 'get_attached_file' )->justReturn( '' );
		Functions\when( 'wp_get_attachment_image_url' )->justReturn( 'https://example.com/wp-content/uploads/beach.jpg' );
		Functions\when( 'wp_get_attachment_url' )->justReturn( 'https://example.com/wp-content/uploads/beach.jpg' );
		Functions\when( 'wp_parse_url' )->alias( static fn( $url ) => [ 'scheme' => 'https' ] );

		Functions\when( 'wp_remote_get' )->justReturn( [ 'dummy' => true ] );
		Functions\when( 'is_wp_error' )->alias( static fn( $value ) => false );
		Functions\when( 'wp_remote_retrieve_response_code' )->justReturn( 200 );
		Functions\when( 'wp_remote_retrieve_header' )->alias( static fn( $response, $header ) => 'image/jpeg' );
		Functions\when( 'wp_remote_retrieve_body' )->justReturn( 'abcde' );

		$service    = new AIAnalysisService();
		$image_data = $service->get_image_data( $attachment_id );

		$this->assertNotNull( $image_data );
		$this->assertSame( 'image/jpeg', $image_data['mime_type'] );
		$this->assertSame( base64_encode( 'abcde' ), $image_data['base64'] ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode -- Verifying image encoding.
	}

	/**
	 * Test create_folder_from_path strips emojis/emoticons.
	 */
	public function test_create_folder_from_path_strips_emojis(): void {
		Functions\when( 'get_terms' )->justReturn( [] );
		Functions\when( 'is_wp_error' )->alias( static fn( $value ) => false );
		Functions\when( 'update_term_meta' )->justReturn( true );

		$calls = [];
		Functions\when( 'wp_insert_term' )->alias(
			static function ( $name, $taxonomy, $args ) use ( &$calls ) {
				$calls[] = [
					'name'     => $name,
					'taxonomy' => $taxonomy,
					'args'     => $args,
				];
				return [ 'term_id' => count( $calls ) ];
			}
		);

		$service = new AIAnalysisService();

		$term_id = $service->create_folder_from_path( '🌿 Plants/🍂 Leaves' );

		$this->assertSame( 2, $term_id );
		$this->assertCount( 2, $calls );
		$this->assertSame( 'Plants', $calls[0]['name'] );
		$this->assertSame( 'vmfo_folder', $calls[0]['taxonomy'] );
		$this->assertSame( [ 'parent' => 0 ], $calls[0]['args'] );
		$this->assertSame( 'Leaves', $calls[1]['name'] );
		$this->assertSame( 'vmfo_folder', $calls[1]['taxonomy'] );
		$this->assertSame( [ 'parent' => 1 ], $calls[1]['args'] );
	}

	/**
	 * Test that PDF files are always routed to Documents before any AI logic.
	 */
	public function test_analyze_media_routes_pdf_to_documents(): void {
		$this->stub_options( [ 'vmfa_scan_progress' => [ 'mode' => 'organize_unassigned' ] ] );
		Functions\when( 'get_attached_file' )->justReturn( '/uploads/report.pdf' );

		$service = $this->make_test_service(
			[
				'mime_type' => 'application/pdf',
				'filename'  => 'report.pdf',
			],
			[]
		);

		$result = $service->analyze_media( 123 );

		$this->assertSame( 'create', $result['action'] );
		$this->assertSame( 'Documents', $result['new_folder_path'] );
		$this->assertSame( 'Documents', $result['folder_name'] );
		$this->assertSame( 'report.pdf', $result['filename'] );
	}

	/**
	 * Test that reorganize_all preview (simulated empty folders) forces video routing to create Videos,
	 * even if a Videos folder exists in the database.
	 */
	public function test_analyze_media_reorganize_all_preview_creates_videos_folder(): void {
		$this->stub_options( [ 'vmfa_scan_progress' => [ 'mode' => 'reorganize_all' ] ] );
		Functions\when( 'get_attached_file' )->justReturn( '/uploads/clip.mp4' );

		$service = $this->make_test_service(
			[
				'mime_type' => 'video/mp4',
				'filename'  => 'clip.mp4',
			],
			[
				'Videos' => 55,
			]
		);

		$result = $service->analyze_media( 124 );

		$this->assertSame( 'create', $result['action'] );
		$this->assertSame( 'Videos', $result['new_folder_path'] );
		$this->assertSame( 'Videos', $result['folder_name'] );
		$this->assertSame( 'clip.mp4', $result['filename'] );
	}
}
