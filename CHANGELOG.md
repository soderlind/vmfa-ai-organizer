# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.7.2] - 2026-12-04

### Changed

- Minimum WordPress version is now 7.0.
- Updated dependencies, including Action Scheduler 4.2, `@wordpress/element` 8, `@wordpress/icons` 15, `@vitejs/plugin-react` 6 (Vite 8), Pest 4 and `@wordpress/theme` 3.0.0.
- Updated GitHub Actions (`actions/checkout` v7, `actions/setup-node` v7).

## [1.7.1] - 2026-12-04

### Changed

- Tested up to WordPress 7.2.

## [1.7.0] - 2026-10-26

### Changed

- Styles use WordPress Design System (`--wpds-*`) tokens, so the UI follows WordPress 7.0+ styling automatically. With Virtual Media Folders 2.2.0+ on WordPress 6.8–6.9, the classic admin palette is used.
- The build adds WP 7 fallback values to every token (`postcss.config.js`), so the add-on still renders correctly with Virtual Media Folders < 2.2.0 on WordPress < 7.
- Accent colors follow the admin color scheme on all supported WordPress versions.

### Removed

- Separate WordPress 7 override stylesheet (`build/wp7-compat.css`).

### Developer

- New `npm run lint:tokens` check.

## [1.6.3] - 2026-08-12

### Fixed

- Prevent a fatal error when the "Virtual Media Folders" parent plugin is missing or older than 2.0.0; show an admin notice instead.

### Changed

- Tested up to WordPress 7.1.

## [1.6.2] - 2026-07-12

### Fixed

- Action Scheduler now installs into `vendor/woocommerce/action-scheduler/` (via `extra.installer-paths`) instead of being relocated to `wp-content/plugins/action-scheduler/` by `composer/installers`. This restores the release build's Action Scheduler bundling check and the runtime `ActionSchedulerLoader` path resolution.

## [1.6.1] - 2026-07-12

### Security

- Resolved the majority of Dependabot alerts by updating build/test dependencies (`npm audit fix`, `@wordpress/scripts` 31 → 32, `@wordpress/components` → 36). Remaining alerts are dev-only transitive dependencies pinned by `@wordpress/scripts`.

### Changed

- Added grouped `.github/dependabot.yml` config (npm/composer/github-actions) to consolidate future dependency update PRs.

## [1.6.0] - 2026-04-14

### Changed

- Compressed system prompt from ~1,200 to ~500 tokens (~60% reduction per API call)
- Trimmed user prompt: removed redundant instructions, shorter format
- Compact folder list format for libraries with 30+ folders (reduces per-call tokens)
- Gemini provider now uses `systemInstruction` field instead of concatenating with user prompt
- Session suggested folders capped at 30 most recent to prevent unbounded prompt growth

### Added

- AI result caching by image content hash — duplicate images skip API calls entirely
- Token usage tracking: prompt_tokens, completion_tokens, total_tokens accumulated per scan
- Cache hit counter in scan progress
- Token usage extracted from OpenAI, Anthropic, Gemini, Grok, Ollama, Exo, and WordPress AI (Core) responses
- WordPress AI provider now uses `generate_text_result()` to access the full `GenerativeAiResult` DTO

## [1.5.0] - 2026-03-14

### Changed

- Refactored Plugin class to extend `VirtualMediaFolders\Addon\AbstractPlugin` base class
- Replaced inline Action Scheduler loading with `ActionSchedulerLoader::maybe_load()`
- Removed duplicated singleton boilerplate and textdomain loading

## [1.4.0] - 2026-03-10

### Added

- WP 7.0+ design-token style overrides for scan progress, results, and preview modal

## [1.3.2] - 2026-03-08

### Security

- Updated npm dependencies.

## [1.3.1] - 2026-03-07

### Changed

- Tested up to WordPress 7.0

## [1.3.0] - 2026-03-01

### Added

- WordPress Core AI provider (WP 7.0+ AI Client) as first-class provider option
- Connectors settings link shown when WordPress Core provider is selected
- Dynamic provider registration: WordPress AI auto-appears when WP 7.0+ detected

### Changed

- Hide "WordPress AI Client detected" notice when WordPress Core is already selected
- Tested up to WordPress 7.0

## [1.2.1] - 2026-02-13

### Fixed

- Added Node.js build step to GitHub Actions release workflows
- Added `build/` to `.gitignore` (build artifacts should be generated, not committed)
- Use `--optimize-autoloader` for Composer in CI

## [1.2.0] - 2026-02-09

### Changed

- Replaced inline plugin updater with shared `class-github-updater.php`

## [1.1.1] - 2025-06-25

### Fixed

- Added `defined( 'ABSPATH' ) || exit` guards to all PHP source files
- Extracted inline Ollama/Exo provider scripts to enqueued external JS file

### Added

- `uninstall.php` for clean plugin removal (deletes options and scheduled actions)

## [1.1.0] - 2026-02-07

### Fixed

- Fixed duplicate "Settings saved" notice when integrated with parent plugin subtabs
- Parent plugin now handles settings_errors display, add-on no longer duplicates

### Changed

- Integrated as subtab within parent plugin's settings page
- Media Scanner, Settings, and AI Provider now appear as subtabs

## [1.0.1] - 2026-02-01

### Changed
- **Dependencies**: Updated WordPress packages (@wordpress/components 32.1.0, @wordpress/scripts 31.4.0, @wordpress/eslint-plugin 24.1.0, and others)
- **Dev Dependencies**: Updated vitest to 4.0.18, @testing-library/react to 16.3.2

## [1.0.0] - 2026-01-26

### Changed
- **Stable Release**: First stable release of Virtual Media Folders AI Organizer
- Comprehensive AI-powered media organization with vision analysis
- Full support for multiple AI providers (OpenAI, Azure OpenAI, Anthropic, Google Gemini, Ollama, Grok, Exo)
- Background processing with Action Scheduler and WP-Cron fallback
- Complete WP-CLI support for automation
- Preview mode with backup and restore functionality

## [0.6.0] - 2026-01-19

### Fixed
- **Scan Scheduling Reliability**: Improve background scan scheduling across hosts
  - Falls back to WP-Cron when Action Scheduler is missing
  - Keeps locale consistent across background scan callbacks
- **CDN Uploads Compatibility**: Handle attachments served from a CDN (non-local upload URLs)

## [0.5.7] - 2026-01-19

### Fixed
- **Background Scan Locale Consistency**: Keep the scan locale consistent for Action Scheduler/WP-Cron callbacks
  - Prevents the AI prompt language from changing between scan start and background batches
  - Reduces duplicated/near-duplicate folder names caused by locale mismatches

## [0.5.6] - 2026-01-19

### Fixed
- **Scheduler Fallback**: Prevent fatal errors when Action Scheduler is not available
  - Scan scheduling now falls back to WP-Cron when Action Scheduler functions are missing
  - Cancel operation also clears WP-Cron scheduled events for scan hooks

## [0.5.5] - 2026-01-19

### Fixed
- **Action Scheduler Packaging Compatibility**: Load Action Scheduler from either `vendor/` or `woocommerce/` when bundled
  - Prevents `RuntimeException: Action Scheduler is not available` on installs where AS is packaged under `woocommerce/`
  - Adds on-demand load attempt before throwing when scheduling actions

## [0.5.4] - 2026-01-19

### Changed
- **Release Build Verification**: Added explicit check for Action Scheduler in release workflow
  - Build now fails if `vendor/woocommerce/action-scheduler/action-scheduler.php` is missing from the zip
  - Ensures Action Scheduler dependency is always included in releases

## [0.5.3] - 2026-01-19

### Fixed
- **Action Scheduler Loading Order**: Fixed `Call to undefined function as_schedule_single_action()` error
  - Moved Action Scheduler initialization from `plugins_loaded` hook to plugin file level
  - Action Scheduler must be loaded early for its functions to be available
  - Added `require_action_scheduler()` helper method with clear error messages
  - Added `is_action_scheduler_available()` check for graceful handling in cancel operations

## [0.5.2] - 2026-01-19

### Fixed
- **Action Scheduler Namespace**: Fixed fatal error `Call to undefined function VmfaAiOrganizer\Services\as_schedule_single_action()`
  - Added global namespace prefix (`\`) to all Action Scheduler function calls
  - Affected: `as_schedule_single_action()`, `as_unschedule_all_actions()`, `as_get_datetime_object()`
  - Issue occurred on production sites where Action Scheduler wasn't pre-loaded by WooCommerce

## [0.5.1] - 2026-01-17

### Changed
- Housekeeping

## [0.5.0] - 2026-01-16

### Added
- **Parent Plugin Tab Integration**: Settings now appear as a tab within Virtual Media Folders "Folder Settings" page
  - Registers via `vmfo_settings_tabs` filter when parent plugin supports tabs
  - Sub-tabs for Media Scanner, Settings, and AI Provider
  - URL pattern: `?page=vmfo-settings&tab=ai-organizer&subtab=scanner`

### Changed
- Settings menu no longer appears as separate item under Media when parent supports tabs
- Backwards compatible: falls back to standalone menu if parent plugin is outdated

## [0.4.3] - 2026-01-05

### Improved

- **AI System Prompt**: Added subset/superset rule to prevent creating overly specific folders
  - AI now uses existing broader categories instead of creating specific subfolders (e.g., uses "Insects" instead of creating "Bees")
  - Added explicit examples: Bees → Insects, Sparrows → Birds, Roses → Flowers
  - Strengthened "Avoid These Mistakes" section with subset folder guidance

## [0.4.2] - 2026-01-04

### Fixed

- **Scan Status Timestamp**: Fixed issue where `completed_at` timestamp from previous scans persisted when starting a new scan, causing the status to show a completion time older than the start time

## [0.4.1] - 2026-01-04

### Fixed

- **WP-CLI `--watch` Action Processing**: Fixed issue where `--watch` wasn't processing Action Scheduler tasks correctly
  - Now uses `ActionScheduler::runner()->process_action()` for direct action execution
  - Added stale action recovery for actions left in "in-progress" state from killed CLI processes
  - Documented that `--watch` is for interactive terminal use only

### Changed

- Updated documentation to clarify `--watch` is for interactive use; scripts should use `--porcelain` polling

## [0.4.0] - 2026-01-04

### Added

- **WP-CLI Support**: Comprehensive command-line interface for automation and scripting
  - `wp vmfa-ai scan start` - Start a preview scan with background processing
  - `wp vmfa-ai scan status` - Show scan progress with optional `--watch` for live updates
  - `wp vmfa-ai scan apply` - Apply previewed folder assignments
  - `wp vmfa-ai scan cancel` - Cancel a running scan
  - `wp vmfa-ai scan reset` - Reset stuck scan state
  - `wp vmfa-ai scan results` - Display cached preview results
  - `wp vmfa-ai analyze <id>` - Analyze a single attachment
  - `wp vmfa-ai backup <action>` - Manage backups (export, restore, info, delete)
  - `wp vmfa-ai provider <action>` - Manage AI providers (list, test, info)
  - `wp vmfa-ai stats` - Show media library statistics

- **CLI Provider Override**: Override AI provider/model via command-line parameters
  - `--provider`, `--model`, `--api-key`, `--endpoint`, `--timeout`
  - CLI overrides take priority over constants, env vars, and database settings

- **Live Progress Monitoring**: `--watch` flag runs Action Scheduler queue automatically
  - Real-time progress bar with ETA
  - Color-coded results table
  - Works in WP-CLI context without external cron

- **Machine-Readable Output**: `--porcelain` flag for scripting and automation

- **WP-CLI Documentation**: Full command reference in `docs/WP-CLI.md`

## [0.3.0] - 2026-01-03

### Fixed

- **Deterministic Type Routing**: Documents and videos are handled before image AI analysis
  - Documents are always routed to `Documents`
  - Videos are always routed to `Videos`

- **Reorganize All Preview Accuracy**: Ensured type-based routing respects the simulated empty folder list
  - Prevents preview mode from incorrectly “finding” folders that are about to be deleted

### Changed

- **Stable Folder Names**: `Documents` / `Videos` folder names are now deterministic (not translated)

## [0.2.4] - 2026-01-03

### Fixed

- **Folder ID Mismatches**: Improved reliability when the AI returns an invalid `folder_id`
  - Prompts now include folder IDs alongside paths
  - Added fallback mapping by `folder_path` when an ID is missing or incorrect

- **New Folder Actions**: Reduced false "Skipped" results when creating new folders is allowed
  - Prompt now requires a non-empty `new_folder_path` when `action` is `new`

- **No Emojis in Folder Names**: Prevented emoji/emoticon folder names from being created
  - Enforced emoji stripping during folder creation and when storing suggested folder paths

- **Prompt Consistency**: Improved system prompt alignment and folder naming consistency
  - Restored `visual_description` in the JSON schema when an image is analyzed
  - Reinforced guidance to avoid synonyms and near-duplicate folders

- **Reorganize All Preview**: Reduced "Skipped: Folder not found" results when starting from an empty folder list
  - When no folders exist, prompt now forces `action="new"` or `"skip"` (never `"existing"`)
  - Parser is more forgiving if the model returns `existing` with a missing/invalid target

### Changed

- **Less Folder List Noise**: Filtered out generic numbered folders (e.g. "Subfolder 01") from the AI-visible folder list

## [0.2.3] - 2026-01-03

### Fixed

- **Ollama Structured JSON Output**: Added JSON schema-based structured output to Ollama requests
  - Uses Ollama's `format` parameter with full JSON schema to guarantee valid JSON responses
  - Eliminates JSON parse errors from malformed or truncated responses

- **Truncated Response Recovery**: Added `try_fix_truncated_json()` to salvage data from incomplete AI responses
  - Extracts individual fields using regex when JSON parsing fails
  - Allows scan to continue even when AI response is cut off mid-sentence

- **Ollama Token Limit**: Added `num_predict: 300` to Ollama requests to ensure complete responses
  - Added `maxLength` constraints to schema fields to encourage shorter output

### Changed

- **JSON Response Format for All Providers**: Added explicit JSON response format to all AI providers
  - OpenAI/Azure: Added `response_format: { type: "json_object" }`
  - Gemini: Added `responseMimeType: "application/json"`
  - Grok/Exo: Added `response_format: { type: "json_object" }` (OpenAI-compatible)

- **Unified System Prompt Schema**: Aligned system prompt with Ollama's structured output schema
  - Changed action values from `assign/create` to `existing/new/skip`
  - Changed from `folder_path` to `folder_id` + `new_folder_path`
  - Updated `parse_response()` to handle both old and new schema formats

- **Ollama Model Matching**: Fixed model matching in `test()` to use exact matching with suffix handling
  - Default model changed to `llama3.2-vision:latest` for vision capabilities

- **Ollama is_configured() Caching**: Added request-level cache to prevent redundant `/api/tags` calls
  - Reduced API calls from 2 per image to 1 per batch

- **Cancel Scan Cleanup**: Cancel now properly cleans up Action Scheduler jobs
  - Added `cleanup_action_scheduler_group()` to delete in-progress, pending, and failed actions

- **Shorter AI Reasons**: Updated prompt to request "One brief sentence (max 20 words)" for reason field


## [0.2.2] - 2026-01-03

### Fixed

- **JSON Parse Error with Ollama**: Fixed "Unexpected control character" JSON parse errors when Ollama returns responses containing soft hyphens or other control characters
  - Added sanitization to strip control characters (U+00AD soft hyphen, zero-width characters, etc.) before parsing AI responses

- **Settings Checkbox Handling**: Fixed checkbox field to properly save unchecked state
  - Added hidden input field to ensure checkbox state is always submitted


## [0.2.1] - 2026-01-02

### Fixed

- **Settings Tab Isolation**: Fixed bug where saving Organization Settings would clear AI Provider settings
  - Settings now properly merge with existing values instead of replacing the entire option

### Changed

- **Improved System Prompt**: Rewrote AI system prompt for better folder variety
  - Removed overly restrictive language that limited folder creation
  - Added balanced guidance for when to create vs reuse folders
  - Folder names now allow natural spaces (e.g., "Street Art" instead of "Street_Art")
  - Increased word limit per folder level from 1-2 to 1-3 words


## [0.2.0] - 2026-01-02

### Fixed

- **"Reorganize All" Complete Overhaul**: Fixed multiple issues with the Reorganize All feature
  - Now properly deletes all existing folders before rebuilding from scratch
  - Preview mode correctly simulates empty folders to show accurate predictions
  - Direct database queries bypass WordPress/Redis term cache for fresh data
  - Fixed infinite loop protection in folder path building

- **Folder Creation in Apply Mode**: Fixed folders not being created when applying cached preview results
  - `apply_cached_results()` now properly removes all folders before applying
  - Session-suggested folders are cleared for a fresh start

- **Documents/Videos Folder Creation**: Documents and Videos folders are now always created when needed during "Reorganize All", regardless of "Allow New Folders" setting

- **Hierarchy Inversion Prevention**: Comprehensive fix for hierarchy inversions
  - Detection now checks session-suggested folders during batch processing
  - Secondary conflict check when applying folder assignments
  - Prevents inversions like `Outdoor/Events` and `Events/Outdoor` from being created

### Changed

- **Force Allow New Folders**: "Reorganize All" mode now always allows creating new folders since it starts from scratch


## [0.1.9] - 2026-01-02

### Fixed

- **Documents/Videos Folder Creation**: Documents and Videos folders are now always created when needed during "Reorganize All", regardless of "Allow New Folders" setting (these are type-based folders, not AI-suggested)


## [0.1.8] - 2026-01-02

### Added

- **Hierarchy Inversion Prevention**: AI now detects and prevents creating inverted folder hierarchies
  - If `Events/Outdoor` exists, AI will not create `Outdoor/Events`
  - Automatic remapping to existing paths when conflicts are detected
  - Enhanced system prompt with explicit anti-inversion rules and examples
- **Folder Name Caching**: New `get_folder_name_map()` method with session caching for efficient lookups
- **Flexible Folder Matching**: `find_folder_by_name()` method to locate folders anywhere in hierarchy
  - Prefers shallowest depth (top-level first)
  - Enables Documents/Videos folders to be found regardless of position

### Fixed

- **Document/Video Assignment**: Documents and videos now correctly assigned even when their target folders exist as subfolders (e.g., `Media/Documents` instead of just `Documents`)


## [0.1.7] - 2026-01-02

### Added

- **Ollama Dynamic Model List**: Model dropdown now populated dynamically from running Ollama server
  - "Refresh Models" button to fetch available models via `/api/tags`
  - New `OllamaController` REST endpoint (`POST /vmfa/v1/ollama-models`)
- **Ollama Configurable Timeout**: New setting for Ollama request timeout (10-600 seconds, default 120)
  - Useful for larger models or slower hardware
  - Configurable via settings UI or `VMFA_AI_OLLAMA_TIMEOUT` env var/constant
- **Improved JSON Parsing**: Better extraction of JSON from AI responses wrapped in markdown code blocks


### Fixed

- **WordPress 6.7 Deprecation**: Added `__nextHasNoMarginBottom` prop to CheckboxControl


## [0.1.6] - 2026-01-02

### Added

- **Exo Settings Enhancements**: Improved Exo provider configuration inspired by content-poll
  - Health check button with visual status indicator (✅/❌)
  - Dynamic model dropdown populated from running Exo cluster
  - "Refresh Models" button to fetch available models
  - Renamed `exo_url` to `exo_endpoint` for consistency
- **ExoController REST API**: New REST endpoints for Exo configuration
  - `POST /vmfa/v1/exo-health` - Check connection to Exo cluster
  - `POST /vmfa/v1/exo-models` - Fetch available models from Exo cluster

### Changed

- **Environment Variables**: `VMFA_AI_EXO_URL` renamed to `VMFA_AI_EXO_ENDPOINT`

## [0.1.5] - 2026-01-01

### Changed

- **Reorganized Settings Tabs**: Split settings into three tabs for better organization
  - Media Scanner: Scan and organize your media library
  - Settings: Organization settings (folder depth, new folders, batch size)
  - AI Provider: Provider selection and API configuration
- **Simplified README**: Removed specific model lists, now points to AI Provider Guide
- **New Development Guide**: Moved development documentation to separate file (`docs/DEVELOPMENT.md`)

## [0.1.4] - 2025-12-31

### Improved

- **Better User Messaging**: Scan started notices now inform users they can leave the page and return later
- **Initialization Hint**: Added message indicating that AI provider initialization may take a couple of minutes

## [0.1.3] - 2025-12-31

### Improved

- **Alphabetical Folder Sorting**: Folders are now sorted alphabetically in the preview modal and when creating virtual folders
- **Full-width Scan Progress**: The scan progress component now uses the full available width for better visibility

## [0.1.2] - 2025-12-31

### Fixed

- **Namespace Fix**: Fixed `GitHubPluginUpdater` class namespace to match PSR-4 autoloading (`VmfaAiOrganizer\Update`)
- **Translated Folder Names**: Documents and Videos folders are now translatable using gettext

### Added

- **Norwegian Translations**: Complete Norwegian Bokmål (nb_NO) translation
  - All formats: .po, .mo, .l10n.php (WP 6.5+), and JSON for JavaScript
  - Updated .pot template with all translatable strings

- **Expandable Scan Results**: Recent Results now shows all processed files in an expandable accordion
  - Click any result to see details: Attachment ID, Action, Folder, Confidence, Reason
  - Color-coded by action type (blue=assign, green=create, gray=skip)
  - Scrollable list with fixed header

- **Session Folder Tracking**: AI remembers folders suggested during the current scan session
  - Prevents duplicate/synonymous folders like "Nature/Flowers" vs "Nature/Plants/Flowers"
  - Session is cleared when a new scan starts
  - Suggested folders are passed to AI with instructions to reuse them

- **Automatic File Type Folders**: Documents and videos are now auto-assigned without AI
  - Documents (PDF, Word, Excel, PowerPoint, text files, etc.) → "Documents" folder
  - Videos (MP4, WebM, MOV, AVI, etc.) → "Videos" folder
  - Creates folders automatically if "Allow New Folders" is enabled

- **Localized Folder Names**: AI providers now return folder names in the WordPress site language
  - Automatically detects WordPress locale (e.g., nb_NO, de_DE, fr_FR)
  - Supports 35+ languages with human-readable names
  - Falls back to locale code for unsupported languages

- **Dry-Run Result Caching**: Preview results are now cached so applying them doesn't require re-running AI analysis
  - Saves time and API costs by reusing cached analysis when accepting preview results
  - Cache is automatically cleared when starting a new preview scan
  - New REST endpoints: `/vmfa/v1/scan/apply-cached` and `/vmfa/v1/scan/cached-count`

### Changed

- **AI Provider Required**: Removed HeuristicProvider - an AI provider must now be configured to scan images
  - Scanning will not start without a configured AI provider
  - Clear error message guides users to configure provider in settings
  - Documents and videos still work without AI (type-based assignment)

- **Improved AI Prompts**: Enhanced system prompt to avoid similar/synonymous folder names
  - Explicit rules against creating synonym folders (e.g., "Wildlife" if "Animals" exists)
  - Standard category examples provided (Animals, Nature, People, Buildings, etc.)
  - Enforces one or two word folder names maximum
  - Strongly prefers existing folders over creating new ones

- **VMF Compatibility**: Fixed folder assignment to match Virtual Media Folders behavior
  - Uses `append=true` with `wp_set_object_terms()` to match VMF
  - Fires `vmfo_media_moved` action for VMF compatibility
  - Improved parent folder matching with proper `get_terms()` query

### Fixed

- Fixed folders being created but empty after applying changes
- Fixed progress bar exceeding 100% during scanning
- Fixed preview modal not showing all results (now shows actual count)
- Fixed modal buttons not visible when content overflows

## [0.1.0] - 2024-12-30

### Added

- **Vision-Based AI Analysis**: Analyzes actual image content using vision-capable AI models
  - Prioritizes visual content over metadata for folder suggestions
  - Supports JPEG, PNG, GIF, and WebP formats (up to 10MB)
  - Uses resized images when available to reduce API costs

- **AI Provider Support**:
  - OpenAI (GPT-4o, GPT-4o-mini, GPT-4-turbo, GPT-3.5-turbo)
  - Azure OpenAI with full endpoint and API version configuration
  - Anthropic Claude (Claude 3 Haiku, Sonnet, Opus, Claude 3.5 Sonnet)
  - Google Gemini (Gemini 1.5 Flash, Gemini 1.5 Pro, Gemini 2.0 Flash)
  - Ollama for local LLM inference (including LLaVA for vision)
  - Grok (xAI) - Grok Beta, Grok 2, Grok 2 Mini
  - Exo for distributed local inference

- **Scan Modes**:
  - Organize Unassigned: Process only media not in any folder
  - Re-analyze All: Re-analyze all media and update assignments
  - Reorganize All: Clear all folders and rebuild from scratch

- **Preview Mode**: Dry-run capability to preview changes before applying

- **Backup & Restore**: Automatic backup before reorganization with one-click restore

- **Background Processing**: Uses Action Scheduler for chunked batch processing

- **Admin UI**:
  - Tabbed interface (Media Scanner / AI Provider)
  - Real-time progress tracking with live updates
  - Statistics dashboard showing media organization status
  - Provider-specific settings with dynamic field visibility

- **Configuration Options**:
  - Support for PHP constants and environment variables
  - Database settings via admin UI
  - Priority-based configuration resolution

- **REST API Endpoints**:
  - `/vmfa/v1/scan` - Start, status, cancel, reset scan operations
  - `/vmfa/v1/analyze/{id}` - Single attachment analysis
  - `/vmfa/v1/backup` - Backup info and restore
  - `/vmfa/v1/stats` - Media statistics

- **Developer Features**:
  - Filters: `vmfa_ai_prompt`, `vmfa_analysis_result`, `vmfa_folder_path`
  - Actions: `vmfa_media_assigned`, `vmfa_scan_completed`
  - Full test coverage (13 PHP tests, 12 JavaScript tests)

### Dependencies

- Requires WordPress 6.8+
- Requires PHP 8.3+
- Requires Virtual Media Folders plugin
- Bundles Action Scheduler 3.9.3 for background processing


[0.4.3]: https://github.com/soderlind/vmfa-ai-organizer/compare/v0.4.2...v0.4.3
[0.4.2]: https://github.com/soderlind/vmfa-ai-organizer/compare/v0.4.1...v0.4.2
[0.4.1]: https://github.com/soderlind/vmfa-ai-organizer/compare/v0.4.0...v0.4.1
[0.4.0]: https://github.com/soderlind/vmfa-ai-organizer/compare/v0.3.0...v0.4.0
[0.3.0]: https://github.com/soderlind/vmfa-ai-organizer/compare/v0.2.4...v0.3.0
[0.2.4]: https://github.com/soderlind/vmfa-ai-organizer/compare/v0.2.3...v0.2.4
[0.2.3]: https://github.com/soderlind/vmfa-ai-organizer/compare/v0.2.2...v0.2.3
[0.2.2]: https://github.com/soderlind/vmfa-ai-organizer/compare/v0.2.1...v0.2.2
[0.2.1]: https://github.com/soderlind/vmfa-ai-organizer/compare/v0.2.0...v0.2.1
[0.2.0]: https://github.com/soderlind/vmfa-ai-organizer/compare/v0.1.9...v0.2.0
[0.1.9]: https://github.com/soderlind/vmfa-ai-organizer/compare/v0.1.8...v0.1.9
[0.1.8]: https://github.com/soderlind/vmfa-ai-organizer/compare/v0.1.7...v0.1.8
[0.1.7]: https://github.com/soderlind/vmfa-ai-organizer/compare/v0.1.6...v0.1.7
[0.1.6]: https://github.com/soderlind/vmfa-ai-organizer/compare/v0.1.5...v0.1.6
[0.1.5]: https://github.com/soderlind/vmfa-ai-organizer/compare/v0.1.4...v0.1.5
[0.1.4]: https://github.com/soderlind/vmfa-ai-organizer/compare/v0.1.3...v0.1.4
[0.1.3]: https://github.com/soderlind/vmfa-ai-organizer/compare/v0.1.2...v0.1.3
[0.1.2]: https://github.com/soderlind/vmfa-ai-organizer/compare/v0.1.1...v0.1.2
[0.1.1]: https://github.com/soderlind/vmfa-ai-organizer/compare/v0.1.0...v0.1.1
[0.1.0]: https://github.com/soderlind/vmfa-ai-organizer/releases/tag/v0.1.0
