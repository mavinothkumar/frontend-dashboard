=== Frontend Dashboard ===
Contributors: vinoth06, buffercode
Tags: dashboard, frontend dashboard, custom login, custom register, custom dashboard
Donate link: https://www.paypal.com/paypalme2/buffercode
Requires at least: 6.1
Tested up to: 7.1
Requires PHP: 8.0
Stable tag: 3.10.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Build custom frontend user dashboards with login, registration, user profiles, frontend post editing, and role-based permissions.

== Description ==
= Frontend Dashboard — Built for Modern WordPress Portals =

Frontend Dashboard provides a complete frontend portal for WordPress sites with modular controls for user management, post publishing, custom menus, and branding.

Take full control of the user experience by allowing members, authors, and customers to manage their profiles, submit posts, and navigate custom dashboards directly on the frontend — without ever accessing the `wp-admin` dashboard.

= Key Features =

* **Modern App Shell & Responsive Layout**: Clean, fast frontend dashboard interface powered by Tailwind CSS with responsive slide-over navigation.
* **Modern Rich Text & Block Editors**: Choose between **Editor.js** (block editor with headers, images, quotes, lists, tables), **TipTap** (WYSIWYG modern editor), or the classic WordPress Editor for frontend post publishing.
* **Custom Authentication Flow**: Custom Login, Registration, and Forgot Password pages with custom redirects before/after login, register, and logout.
* **WP Admin Restriction**: Restrict access to the WordPress backend (`/wp-admin/`) and admin toolbar based on user roles.
* **Custom User Roles**: Create, manage, and assign custom user roles with specific dashboard capabilities.
* **Custom Profile & Post Fields**: Create unlimited custom fields for user profiles and post types with role-based visibility and permissions.
* **Built-in Templates & Page Mappings**: Built-in modern dashboard templates, extra form fields, and page loaders merged directly into Core.
* **File Upload Controls**: Role-based permissions to allow or restrict media uploads in the frontend dashboard.
* **Frontend Post & Taxonomy Management**: Add, edit, and delete posts or custom post types and taxonomies with role permissions.
* **Add-ons & Extensions Hub**: Browse, install, and activate official Frontend Dashboard add-ons with 1-click management and real-time catalog updates.
* **System Status & Diagnostics**: Built-in system environment diagnostic tools, database health checks, and activity logging.
* **Theme Matching & Custom Styling**: Customize dashboard theme colors and UI options to seamlessly match your site design.

= Official Add-ons & Extensions =
* [Custom Post and Taxonomies](https://buffercode.com/plugin/frontend-dashboard-custom-post-and-taxonomies) (Free)
* [Notification](https://buffercode.com/plugin/frontend-dashboard-notification) (Free)
* [Captcha](https://buffercode.com/plugin/frontend-dashboard-captcha) (Free)
* [Social Chat](https://buffercode.com/plugin/frontend-dashboard-social-chat) (Free)
* [Frontend Dashboard for WooCommerce](https://buffercode.com/plugin/frontend-dashboard-for-woocommerce) (Free)
* [Membership](https://buffercode.com/plugin/frontend-dashboard-membership) (Pro)
* [Pay Per Post](https://buffercode.com/plugin/frontend-dashboard-pay-per-post) (Pro)
* [User Management](https://buffercode.com/plugin/frontend-dashboard-user-management) (Pro)
* [Social Connect](https://buffercode.com/plugin/frontend-dashboard-social-connect) (Pro)

*Note: Frontend Dashboard Templates, Extra, and Pages have been merged directly into Core in v3.0.0.*

== Installation ==

1. Upload the `frontend-dashboard` directory to your `/wp-content/plugins/` directory, or upload `frontend-dashboard.zip` via **WordPress Admin → Plugins → Add New → Upload Plugin**.
2. Activate the plugin through the **Plugins** menu in WordPress.
3. Navigate to **Frontend Dashboard → Settings** to configure your login, registration, and dashboard pages.
4. Save settings and assign your custom dashboard pages.

== Frequently Asked Questions ==

= How do I create a custom login, register, and forgot password page? =

1. Go to **Admin Dashboard → Pages → Add New**.
2. Title the page (e.g., "Login").
3. Add the shortcode `[fed_login]` into the page content.
4. Set the Page Template to **FED Login** (in the right-hand Page Attributes panel).
5. Publish the page.
6. Navigate to **Frontend Dashboard → Settings → Login → Settings** and select your newly created page as the Login Page URL.
7. Save your settings.

= Can I separate Login, Register, and Forgot Password onto different pages? =

Yes! Create individual pages and use dedicated shortcodes:
* Login only: `[fed_login_only]`
* Register only: `[fed_register_only]`
* Forgot Password only: `[fed_forgot_password_only]`

= How do I create the main user dashboard page? =

1. Go to **Admin Dashboard → Pages → Add New**.
2. Enter a title (e.g., "User Dashboard").
3. Add the shortcode `[fed_dashboard]` into the page content.
4. Set the Page Template to **FED Dashboard** under Page Attributes.
5. Publish the page.
6. Go to **Frontend Dashboard → Settings → Login → Settings** and set the "Redirect After Logged in URL" or dashboard page.

= Which rich text editors are supported for frontend post publishing? =

Frontend Dashboard v3 supports:
* **Editor.js**: A modern block-based editor supporting headings, images, lists, quotes, and tables.
* **TipTap**: A fast, extensible WYSIWYG rich text editor with interactive bubble menus.
* **Classic WP Editor**: The familiar WordPress TinyMCE visual/text editor.

You can configure editor preferences under **Frontend Dashboard → Settings → Post → Settings**.

= How do I add custom user profile fields? =

1. Go to **Frontend Dashboard → User Profile**.
2. Click **Add New Extra User Profile Field**.
3. Select the desired field type from the dropdown (text, textarea, select, checkbox, radio, date, etc.).
4. Configure the field label, meta key, and role permissions.
5. Click **Save**.

= How do I add custom post fields? =

1. Go to **Frontend Dashboard → Post Fields**.
2. Click **Add New Extra User Post Field**.
3. Select the input type, enter field settings, and specify which post types and user roles can view or edit the field.
4. Click **Save**.

= How do I create custom dashboard menus? =

1. Go to **Frontend Dashboard → Dashboard Menu**.
2. Click **Add New Menu**.
3. Configure the menu title, icon, URL, and user roles permitted to access it.
4. Click **Add New Menu**.

= How can I retrieve custom fields in theme templates? =

* To retrieve user custom fields:
  `$user_meta = get_user_meta( $user_id, 'your_custom_field_key', true );`
* To retrieve post custom fields:
  `$post_meta = get_post_meta( $post_id, 'your_custom_field_key', true );`

= Where are Payments and Invoices configured? =

Payment Gateways, Invoices & Billing profiles, and Transaction Ledgers are now dedicatedly powered and managed by the **GateFuz** plugin. The legacy Payments menu in Frontend Dashboard has been deprecated and centralized into GateFuz (under **GateFuz > Gateways** and **GateFuz > Invoices**). All existing company invoice settings (`fed_invoice_settings`) and transaction tables are automatically preserved and loaded by GateFuz with zero data loss.

= List of Available Shortcodes =

* `[fed_login]` — Complete authentication portal (login, registration, password reset).
* `[fed_login_only]` — Standalone login form.
* `[fed_register_only]` — Standalone registration form.
* `[fed_forgot_password_only]` — Standalone password recovery form.
* `[fed_dashboard]` — Main frontend user dashboard portal.
* `[fed_user role="user_role"]` — Role-specific user directory / profile page.
* `[fed_transactions]` — Frontend user transaction and payment history.
* `[fed_list_taxonomy taxonomy="category"]` — Displays taxonomy terms in a list layout.

For more documentation and FAQs, visit [https://faq.frontenddashboard.com](https://faq.frontenddashboard.com).

== Screenshots ==

1. Frontend Dashboard Control Center.
2. User Profile fields
3. Frontend Dashboard Settings — Register
4. Frontend Dashboard Settings — Restrict Username
5. Frontend Dashboard Settings — Restrict WP Admin area
6. Post Form fields
7. Login, Register page
8. Frontend Dashboard


== Changelog ==

= 3.10.1 (2026-12-12) =
* Feature: Database Tools — Tables Inspector: Extracted database table diagnostics into `FED\Services\Diagnostics\DatabaseInspector` and `templates/admin/tools/database-tables.php`.
* Feature: Schema Drift & Status Detection: Compares live `SHOW COLUMNS` against canonical Core and add-on table schemas (via `fed_tools_database_tables` filter) to report Installed, Missing, or Schema Drift states with missing column details.
* Feature: Rich Table Metadata & Per-Table Operations: Displays Source, Group, Description, Row Count, and Size (KB) with filters, plus per-table Create/Repair (`dbDelta`), Clear Data (`TRUNCATE`), and Drop (`DROP TABLE`) actions protected by confirmation modals, `manage_options`, and `fed_nonce`.

= 3.10.0 (2026-12-07) =
* Feature: Tools Hub Landing Page & Navigation Shell: Refactored the Tools & Maintenance area into a clean card-grid Tools Hub (`FED\Controllers\Admin\ToolsController`) with live telemetry pills, quick-switcher navigation shell, and `fed_tools_registry` extensibility hook for add-ons, while keeping all existing System Health, Database, Cron, Logs, and Seeder features intact.

= 3.9.1 (2026-12-05) =
* Feature: Role-Based Profile Header Bar Visibility: Added a "Hide User Profile Header Bar by Role" setting under User Profile Layout -> Settings allowing administrators to hide the top profile identity bar (avatar, username, role badge, and Member Since) for selected user roles.
* Enhancement: Added `fed_show_profile_identity_header` filter hook for programmatic control over profile identity header visibility.

= 3.9.0 (2026-12-02) =
* Feature: Post Form Placement Controls: Configure where each custom post field renders — Above Content (below Title), Below Content (Main Canvas), or Sidebar Meta Box (Right Column) — across frontend post forms and WordPress Admin meta boxes (`normal` and `side` contexts).
* Feature: Taxonomy Binding for Choice Fields: Directly bind Select (single & multi-select), Radio, and Checkbox post fields to WordPress Categories, Tags, or Custom Taxonomies. Terms are dynamically populated at runtime and saved directly as WordPress object terms (`wp_set_object_terms`).
* Enhancement: Post Field Card Indicators: Added Placement (`Above Content`, `Sidebar`) and Taxonomy Binding badges to the Post Fields management list.
* Fix: Multi-Checkbox Type Comparison: Normalized string/integer key matching in `CheckboxField` for reliable pre-selection of numeric taxonomy term IDs.

= 3.8.1 (2026-11-28) =
* Fix: Post Fields Database Schema Harmonization: Added missing legacy and builder columns (`label_name`, `input_step`, `input_min`, `input_max`, `input_row`, `is_tooltip`, `tooltip_title`, `tooltip_body`, `input_value`, `user_role`, `input_location`, `extended`) to `fed_post` in `CreateFedPostTable` and `Activator::migrate_tables()`, resolving the "Sorry, Something went wrong in storing values in DB" error when creating or saving custom post fields on v3.x installations.
* Fix: Automatic Non-Destructive Schema Upgrade: Added `HarmonizeFedPostTable` migration (`2026_11_28_000009_harmonize_fed_post_table`) so existing v3.x sites automatically receive the missing `fed_post` columns via `dbDelta()` without losing any existing dashboard menus, profile fields, or plugin settings.
* Fix: Empty Role Serialization & Insert ID Handling: Ensured `fed_process_user_profile()` serializes empty `user_role` arrays safely when saving to the database and unset empty `id` values before `$wpdb->insert()` in `fed_save_profile_post()`.

= 3.8.0 (2026-11-28) =
* Feature: 1-Click Field Cloning (Duplicate): Instantly duplicate any User Profile or Post Field with 100% of its settings, validation rules, smart tags, choices, column span width, and role permissions under an auto-generated schema-safe unique meta key.
* Feature: JSON Field Set Export: Export entire field sets (or filtered by menu location or post type) to clean, environment-agnostic JSON files with metadata for seamless portability between staging and production.
* Feature: JSON Field Set Import & Conflict Resolution: Import field sets from JSON with file inspection, schema validation, and configurable conflict resolution strategies (Skip Existing, Overwrite, or Auto-Rename).
* Enhancement: Streamlined Field Card Actions: Added responsive Clone action buttons directly on profile and post field rows with instant visual feedback and smooth in-place card insertion.
* Security: Hardened Field Operations: Enforced strict administrator capability checks (`manage_options`), nonce verification (`fed_nonce`), 32-character key truncation, reserved keyword blocking, and full input sanitization on all cloning and import endpoints.

= 3.7.1 (2026-11-25) =
* Security: Hardened User Profile Array Sanitization: Recursively sanitized array-submitted custom profile field values with `map_deep( wp_unslash( ... ), 'sanitize_text_field' )` before serialization across backend profile updates (`FED_AdminUserProfile::fed_personal_options_update()`), frontend profile updates (`fed_process_update_user_profile()`), and `UserProfileModel::prepareProfileData()`. (Thanks to Zeeshan Tariq)
* Security: Strict Author Archive Output Escaping: Escaped custom profile field values in `fed_process_author_details()` (handling serialized/array values safely) and enforced `wp_kses()` escaping at the author archive output sink (`function-frontend.php`), preventing Stored XSS via custom profile fields.

= 3.7.0 (2026-11-24) =
* Feature: Multi-Author Editorial Oversight & Post Permissions: Added configurable role permissions under Post Settings -> Permissions allowing administrators to grant Editors, Reviewers, or custom roles visibility over all authors' posts on the frontend.
* Feature: Editorial Collision Prevention: Allows editorial teams to review in-progress drafts, pending reviews, and scheduled articles submitted across all authors directly from the frontend dashboard, eliminating duplicate entries and content confusion.
* Enhancement: Capability-Driven Post Query Engine: Enhanced `fed_process_dashboard_display_post()` and REST API `/fed/v1/posts` endpoints to intelligently respect `edit_others_posts` and configured role permissions while maintaining 100% backward compatibility with `fed_show_all_post_to_admin`.
* Security: Object-Level Authorization & IDOR Defense: Strictly enforced ownership and capability verification (`edit_others_posts`, `delete_others_posts`) across frontend post save, edit, and deletion handlers, ensuring non-privileged users cannot mutate or delete other authors' content.
* Enhancement: Action Button Contextual Visibility: Frontend post management tables dynamically adapt edit and delete action buttons based on object ownership and user capabilities.
* Fix: Admin User Profile Array Warning: Resolved PHP "Warning: Array to string conversion" on the WordPress backend profile page (/wp-admin/profile.php) by type-guarding extended field settings and validation structures before attribute escaping.

= 3.6.0 (2026-11-21) =
* Feature: Live Interactive Form Preview (WYSIWYG): Integrated a real-time interactive preview box directly into the Form Field Builder inspector, rendering live HTML/CSS form inputs as administrators modify labels, placeholders, helper text, and choice options.
* Feature: Responsive Device Viewport Switcher: Preview and interact with form fields across Desktop (100%), Tablet (640px), and Mobile (380px) viewports with simulated 12-column grid spans.
* Feature: Interactive Select2 Multi-Select Preview: Added exact frontend visual parity with Select2 tag pills, remove buttons, search, and dynamic sync as options are added/removed.
* Enhancement: Choices Builder Consolidation & Full-Width Repeater: Removed redundant internal preview cards from Dropdown Choices and Radio Choices, expanding the choices repeater to 100% full width with integrated choice counter badges and auto-slug generation.
* Enhancement: Responsive Builder Architecture: Adaptive 2-column icon grid on compact/tablet viewports freeing up maximum workspace for live previews and field configuration, with dual-toggle controls and smooth transitions.
* Feature: HTML Markup Inspector & One-Click Copy: Real-time code generator inspecting formatted HTML output for the active field configuration with instant clipboard copy.
* Feature: Comprehensive 15-Field Type Interactive Support: Full live interactive preview support across Single Line, Multi-Line Textarea, Email, Password (with eye toggle), Number, Website URL, Dropdown Select (single & multi), Radio Buttons, Checkbox, Date Picker, File Upload dropzone, Color Picker with hex swatch, Rich Text WYSIWYG Mock, HTML Label/Notice container, and Dynamic Tables.
* Feature: Real-Time Choices Repeater Sync: Instant bi-directional live rendering as select options and radio choices are added, deleted, or reordered in the Choices Builder.
* Enhancement: Persistent Preview State & Controls: Admin preview collapse/expand state is remembered across sessions via local storage, alongside one-click test value reset.

= 3.5.1 (2026-11-19) =
* Fix: Duplicate Dashboard Rendering on Menu Navigation & Page Seed: Resolved an issue where accessing dashboard menu items caused the complete dashboard layout to render doubled, stacked one on top of the other, when the dashboard page contained both the Gutenberg block and shortcode.
* Fix: Core Page Seeder Clean Content: Corrected the System Tools page creation routine to prevent concatenating `<!-- wp:fed/dashboard /-->` and `[fed_dashboard]` into the same post content.
* Enhancement: Runtime Dashboard Deduplication Guard: Implemented an active execution guard in the dashboard shortcode and block renderers to ensure the dashboard shell is rendered at most once per HTTP request, auto-healing legacy configurations seamlessly.

= 3.5.0 (2026-11-16) =
* Feature: Advanced Validation & Input Constraints Engine: Added a dedicated "Input Validation & Constraints" configuration card to the Form Field Builder supporting custom regex patterns, standard pattern presets, custom error messages, min/max character lengths, and numeric boundaries.
* Feature: Validation Pattern Presets: Built-in one-click regex presets with matching user-friendly validation messages: Letters Only, Alphanumeric, Digits Only, International Phone, Hex Color Code, US ZIP Code, UK Postcode, and Slug / Lowercase with Hyphens.
* Feature: Custom Validation Error Messages: Configure custom validation feedback displayed directly to end users upon submission failure, automatically bound to browser HTML5 validation tooltips via the `title` attribute.
* Feature: End-to-End Server-Side Validation Defense: Enforced tamper-proof validation checks (Rule of 5) across profile update forms, registration forms, and frontend post publishing endpoints, preventing client-side validation bypass.
* Enhancement: Multi-Type Builder Validation Memory: Switching field types dynamically synchronizes and preserves configured validation constraints and presets across palette forms.

= 3.4.2 (2026-11-13) =
* Fix: Dashboard Menu Restrictive Slug Validation on Updates: Resolved an issue where updating default or system dashboard menus (such as "Posts" with default slug `post`, or `profile`, `payment`, `logout`) triggered a false-positive restrictive slug validation error ("Sorry, You cannot use the restrictive slug name 'post'"). Menu updates now verify whether the existing menu slug is unchanged, preserving system slug protection while allowing label, icon, sort order, and role permission updates.

= 3.4.1 (2026-11-12) =
* Fix: Dashboard Menu External URL & Role Access Persistence: Resolved an issue where serialized form bracket syntax (`%5B`, `%5D`) in AJAX menu submissions was prematurely stripped during raw query ingestion, preventing External URLs (`fed_menu_value_url`) and specific Role Access permissions (`user_role`) from persisting upon menu creation or update.
* Fix: External URL Direct Redirect & Link Attributes: Added `target` and `rel="noopener noreferrer"` attributes to frontend dashboard menu anchor tags and implemented automatic server-side redirection (`wp_redirect()`) when accessing routes assigned to an external destination.
* Enhancement: Menu Configuration Validation & Visibility: Added real-time client- and server-side validation ensuring valid URLs are provided when the external URL toggle is active, and enhanced admin menu cards with inline External URL badge previews.

= 3.4.0 (2026-11-12) =
* Feature: Default Values & Dynamic Smart Tags Engine: Added dedicated Default Value configuration across all Form Field Builder types with support for both static defaults and dynamic smart tags.
* Feature: Rich Contextual Smart Tags: Seamlessly pre-fill fields on profile, registration, and post forms using smart tags:
  - User: {current_user_name}, {current_user_email}, {current_user_display_name}, {current_user_first_name}, {current_user_last_name}, {current_user_id}, {current_user_role}.
  - Date & Time: {current_date}, {current_time}, {current_year}, {current_month}, {current_day}.
  - Site & System: {site_title}, {site_url}, {admin_email}.
  - Post Context: {post_id}, {post_title}, {post_type}, {post_author}.
  - URL Parameters: {query_param:key} to pre-fill incoming marketing queries or referral codes (e.g. {query_param:ref}).
* Feature: Searchable Smart Tags Dropdown: Added searchable, categorized dropdown menu directly inside the Form Field Builder with real-time query filtering, scroll-constrained layout, keyboard navigation (Escape to close, Enter to select), and one-click tag insertion at cursor position.
* Enhancement: Multi-Type Builder Value Memory: Switching field types in the palette seamlessly preserves and synchronizes configured default values.

= 3.3.1 (2026-11-06) =
* Fix: Target Page Post Context & Shortcode Compatibility: Resolved shortcode execution issues (including Groups plugin [groups_member] and [groups_user_groups]) on pages displayed in the frontend dashboard via "Menu Content & Target Link" by ensuring global $post is properly bound to the target page via setup_postdata() and restored with wp_reset_postdata().

= 3.3.0 (2026-11-05) =
* Feature: Responsive Grid & Field Layout Controls: Added flexible field width selection (100% Full Width, 50% Half Width, 33% One-Third Width, and 25% One-Quarter Width) to the Form Field Builder across all 15 input field types.
* Feature: Multi-Column Form Layout Engine: Upgraded frontend user profile forms, registration cards, frontend post authoring screens, and WordPress admin metaboxes to support modern multi-column responsive grid alignment (Tailwind and Bootstrap 12-column grids).
* Enhancement: Palette Width Memory: Switching field types in the builder palette dynamically preserves and synchronizes the selected layout width across forms.
* Compatibility: Seamless Backward Compatibility: Existing fields gracefully default to intuitive proportions (100% for multiline textareas, code editors, and tables; 50% for standard single-line inputs) without requiring database migrations.

= 3.2.0 (2026-11-05) =
* Feature: Smart Auto-Slugify for Meta Keys: Added real-time automatic slug generation from the Label Name to Input Meta Key (supporting up to 32 characters conforming to database schema) with an "Auto-Generate" trigger button.
* Feature: Dedicated Field Help & Description Text: Added a dedicated "Help / Description Text" configuration across all 15 field types in the Form Field Builder, rendered directly beneath form inputs on user profile forms, registration forms, post submission forms, and WordPress admin metaboxes.
* Feature: Keyboard Productivity Save Shortcut: Added instant keyboard saving via Ctrl+S (Cmd+S on macOS) anywhere inside the form field builder with animated toast notification and visual badge.
* Enhancement: Multi-Type Value Persistence: Seamlessly preserved typed labels, meta keys, sort orders, and help text across field type changes in the left-hand palette.

= 3.1.1 (2026-10-30) =
* Fix: Background Email Queue Idempotency: Enforced pending-UUID short-circuit guard in MailQueueManager::dispatch() to guarantee multiple calls with an identical UUID prior to processing do not insert duplicate queued records.
* Fix: Email Deliverability Logs Table Constraint: Enforced database-level UNIQUE KEY uuid (uuid) constraint via migration AddUniqueConstraintToFedEmailLogsTable to eliminate race conditions and duplicate key collisions at the storage layer.
* Fix: Concurrency & Worker Claim Guard: Implemented an atomic conditional transition (UPDATE wp_fed_email_logs SET status = 'processing' ... WHERE status IN ('queued', 'failed')) before driver execution in MailQueueManager::processQueue(), preventing double-dispatch across concurrent WP-Cron executions.
* Enhancement: In-Batch Deduplication & Stale Recovery: Added in-memory UUID tracking during queue runner batch loops, along with automated reclamation for orphaned in-flight tasks exceeding 15 minutes.

= 3.1.0 (2026-10-28) =
* Feature: Pluggable Email Driver Architecture: Introduced extensible `MailDriverInterface` supporting native `wp_mail` transport, direct authenticated SMTP relay with STARTTLS/SSL, and extensible third-party drivers via the `fed_email_drivers` filter.
* Feature: Asynchronous WP-Cron Queue & Exponential Auto-Retries: Added background queueing for sub-50ms user checkout and form submission responses, with automatic exponential backoff retries at 2m, 10m, and 30m intervals.
* Feature: Deliverability & Audit Logs Subsystem: Introduced database table `wp_fed_email_logs` and interactive admin UI with live recipient search, delivery status filters, attempts counter, and bulk management.
* Feature: Dedicated Top-Level Email Menu: Created a dedicated admin management page under `WP-Admin > Frontend Dashboard > Email` with responsive controls, enterprise confirmation modals, and toast notifications.
* Feature: Deliverability Diagnostic Tool: Added real-time test email dispatch tool with immediate SMTP TLS handoff verification and failure detail exposure.
* Enhancement: Pre-Send Cancellation Hooks: Added `fed_pre_send_mail` and `fed_pre_send_forgot_password_mail` filters allowing developers to inspect or suppress delivery prior to transport.

= 3.0.22 (2026-10-28) =
* Fix: Safe Payment Settings & Role Pricing Lookup: Resolved PHP 8.x warnings ("Trying to access array offset on false / null") in user-profile.php and function-admin.php when rendering authentication portals without active payment configuration.
* Fix: reCAPTCHA Script Synchronization: Improved frontend callback binding for Google reCAPTCHA v2 checkbox challenge rendering on login and registration pages.

= 3.0.21 (2026-10-27) =
* Enhancement: Floating Help & Quick Resources Redesign: Redesigned the Quick Resources Hub into a sleek right-center floating vertical tab with uppercase "HELP" badge, resolving UI positioning collisions with bottom-corner notification bells, chat widgets, and third-party floating action buttons.
* Enhancement: Interactive Slide-Out Resource Drawer: Upgraded the Quick Resources menu into an accessible slide-out drawer featuring dual close controls (top-header and bottom-footer close buttons), outside-click dismiss, Escape shortcut, and smooth animated transitions.

= 3.0.20 (2026-10-21) =
* Feature: Add-ons Marketplace Pro Extension Catalog: Extended the official Add-ons & Extensions marketplace (`WP-Admin > Frontend Dashboard > Add-ons`) to display official BufferCode Pro extensions (Membership, Pay Per Post, User Management, and Social Connect) alongside free extensions directly from the BufferCode API.
* Enhancement: Add-ons Marketplace Category Navigation: Added dedicated category tabs for "Monetization" and "User Management" to the Add-ons marketplace filter bar for instant category browsing.
* Enhancement: Add-on Version & Status Detection: Improved local version detection across varied constant naming patterns (`_PLUGIN_FILE`, `_PLUGIN`, `_VERSION`) and plugin file headers, with cross-platform directory normalization.

= 3.0.19 (2026-10-19) =
* Feature: Centralized Pro Licensing & Automated Updates Engine: Integrated automated package delivery and version metadata inspection connecting Frontend Dashboard Core directly with the Buffercode API (`https://buffercode.com/api/v2/plugin/update/`) via WordPress core `plugins_api` and `pre_set_site_transient_update_plugins` pipelines for active Pro extensions.
* Fix: Direct Renew URL: Updated Centralized License Hub to route addon renewals directly to the Buffercode Downloads dashboard (`https://buffercode.com/dashboard/dashboard/downloads`).
* Enhancement: Pro Add-on Registry: Coordinated unified license registration across official Pro extensions (Membership, Pay Per Post, User Management, and Social Connect).
* Fix: Mobile Logout Access: Added a dedicated 1-tap sign-out button directly to the mobile top navigation header (`.fed_mobile_header`) next to the user avatar, and added safe area inset padding (`env(safe-area-inset-bottom)`) to the off-canvas drawer footer to ensure logout remains visible and accessible across all mobile viewports.
* Fix: Registration Field Access: Ensured admin-only edit restrictions (`disable_user_access`) apply strictly to post-registration profile updates, preventing enabled registration fields (such as email) from being rendered as disabled or uneditable during user sign-up.
* Enhancement: Protected Non-Editable Profile Fields: Extended user profile model validation to automatically enforce and protect fields filtered through `fed_no_update_fields` against unauthorized updates by non-admin users.
* Enhancement: Profile Metadata Customization: Introduced `fed_show_profile_member_since` filter hook and `.fed_profile_member_since` CSS class to allow toggling or styling the "Member Since" badge in the profile header banner.
* Enhancement: Brand Subtitle Customization: Introduced `fed_show_sidebar_brand_subtitle` filter hook to allow toggling the "Frontend Dashboard" subtitle text in the sidebar brand header when no custom logo is uploaded.

= 3.0.18 (2026-10-19) =
* Feature: Universal Client-Side PDF First-Page Preview Rendering. When WordPress core does not generate thumbnail images for PDF attachments (such as hosting and local environments without Ghostscript or ImageMagick), Frontend Dashboard custom media picker asynchronously renders a crisp first-page thumbnail in the browser using Mozilla PDF.js. Displays document cover previews across media grid cards, single attachment inspection details, and multi-selection trays with an overlay badge.
* Fix: Enhanced `MediaController.php` attachment formatting with multi-tier fallback to resolve generated preview images from attachment metadata sizes, `wp_prepare_attachment_for_js()`, or post thumbnail IDs.
* Feature: Post Submission Workflow: Automatically redirect frontend authors and users directly to the post list view upon successful post submission or review request.
* Compatibility: Fully compatible with Frontend Dashboard Custom Post and Taxonomies v3.0.6, GateFuz v1.1.3, and Frontend Dashboard Pay Per Post v3.0.0.

= 3.0.17 (2026-10-19) =
* Fix: Resolved PDF Embedder preview thumbnail display in the custom media picker. When WordPress or plugins generate image previews for PDF documents, the custom media picker now retrieves and displays the rendered preview image consistently with the WordPress core Media Library instead of falling back to a generic document placeholder icon.
* Fix: Resolved PHP warning `Undefined variable $hasFullQuery` in `DashboardRoutes.php` by properly defining `$has_full_query` for menu request validation and applying defensive parameter sanitization across fallback dashboard routes.
* Fix: Resolved PDF Embedder compatibility regression where inserting a PDF via Frontend Dashboard custom media picker was inserting a plain file link instead of the `[pdf-embedder url="..."]` shortcode. Ensured `window.frontend_dashboard` is localized on the enqueued Vite bundle, synchronized media configuration and nonces across Classic Visual (TinyMCE) and Code (Quicktags/Textarea) modes, added a fail-safe server-side shortcode fallback when PDF Embedder is active, and automatically normalized raw viewer wrapper HTML back to shortcode syntax to prevent attribute stripping on save.
* Enhancement: Added `fed_is_system_menu` filter and locked system menu protection in Dashboard Menu manager (`?page=fed_dashboard_menu`), ensuring extension modules like Frontend Dashboard Pay Per Post ("My Submissions") and Frontend Dashboard Membership ("My Membership") are locked against accidental deletion while remaining fully customizable for title/label, icon, drag-and-drop order sorting, and role permissions.
* Fix: Resolved menu label spacing in Dashboard Menu manager, ensuring menu names with spaces (e.g. "My Membership", "Custom Menus", "My Submissions") preserve user-entered spacing without being trimmed or combined into single words.
* Fix: Prevented modal closing (Close 'X' button, Cancel button, backdrop click, Escape key) while save or update is in progress, adding in-modal spinner and loading state.
* Enhancement: Persisted success toast notifications across page reloads via session storage so confirmation messages display reliably after updating menu details.
* Enhancement: Added fallback support for `menu_tab` parameter in dashboard URL router (`DashboardRoutes.php`).
* Fix: Enhanced `PaymentGatewayManager::getEnabledGateways()` to verify gateway configuration state (`isConfigured()`) alongside enabled status (`isEnabled()`), ensuring unconfigured or inactive payment gateways are excluded from frontend checkout screens.
* Compatibility: Fully compatible with GateFuz v1.1.3 and Frontend Dashboard Pay Per Post v3.0.0.

= 3.0.16 (2026-10-17) =
* Fix: Corrected mobile top navigation header alignment where the hamburger menu toggle and dashboard brand title were pushed into the center of the mobile screen due to WordPress `wpautop` injecting phantom paragraph tags into flex containers; enforced strict left-aligned flex containers, auto margins, and automatic tag pruning.
* Fix: Resolved vertical spacing distortion and gap in the mobile drawer brand header between the Dashboard title and subtitle caused by rogue `<br>` and `<p>` tags injected by WordPress `wpautop`; enforced rigid text resets, whitespace pruning, and scoped paragraph margin resets.
* Fix: Corrected frontend login, logout, and registration notification modal layout, centering icon badges defensively and preventing external addon styles or theme flex-shrink rules from misaligning the icon to the left.
* Enhancement: Modernized notification modal appearance with soft ambient icon halo rings, polished typography hierarchy, and an integrated progress bar track for automated redirects.
* Enhancement: Centralized Payment Gateways & Invoices into GateFuz: Deprecated the legacy built-in Payments menu in Frontend Dashboard in favor of the dedicated GateFuz payment gateway engine. When GateFuz is active, legacy Payments submenus are suppressed and bookmarks to `?page=fed_payments` seamlessly redirect to GateFuz Invoices (`?page=gate-fuz-invoices`). All existing company billing profiles and invoice settings remain fully preserved.

= 3.0.15 (2026-10-16) =
* Fix: Resolved header breadcrumb text unexpectedly displaying centered in the dashboard canvas by neutralizing rogue empty paragraph tags generated by WordPress `wpautop`, enforcing strict left-aligned flex containers, and removing conflicting spacing classes.
* Fix: Corrected vertical misalignment in the sidebar brand header between the dashboard icon and site title text, adding defensive vertical centering and typography resets against theme style conflicts.
* Enhancement: Connected the Dashboard Brand Logo (configured under Frontend Dashboard > Settings > Dashboard > Settings) to display automatically centered above all frontend authentication forms (`[fed_login]`, `[fed_login_only]`, `[fed_register_only]`, and `[fed_forgot_password_only]`), with smart fallback to theme custom logo and developer filters (`fed_brand_logo_url`, `fed_brand_logo_html`).
* Fix: Restored full compatibility with PDF Embedder plugin, routing custom media modal insertion through WordPress native `media_send_to_editor` pipeline.
* Enhancement: Introduced extensible media picker developer API (`window.FedMedia`, `fed_send_media_to_editor`, `fed_media_format_attachment`, and toolbar action hooks) for seamless third-party plugin integrations.

= 3.0.14 (2026-10-15) =
* Fix: Resolved category and hierarchical taxonomy selection not updating when creating or editing posts from Frontend Dashboard view.
* Fix: Preserved associative array term IDs in select field options builder, ensuring taxonomy term IDs are saved instead of term names.
* Fix: Guaranteed taxonomy term assignment across user roles (Subscribers, Authors, Contributors) by ensuring terms in tax_input are explicitly set after post insertion.

= 3.0.13 (2026-10-14) =
* Fix: Resolved `Unauthorized class execution` error on Payments Dashboard (`?page=fed_payments&menu=dashboard`) by registering payment controller methods in the authorized action hooks map.
* Fix: Eliminated raw `// phpcs:ignore` comment leak in payment layout output and cleaned embedded comments inside database query strings.
* Enhancement: Removed legacy Membership Pro admin menu (`?page=fed_membership_pro`) and deprecated mock upsell teaser classes to streamline admin navigation.

= 3.0.12 (2026-10-11) =
* Fix: Resolved syntax error (`Uncaught SyntaxError: Invalid or unexpected token`) caused by WordPress `wptexturize` formatting ampersands in inline script tags, by moving all mobile drawer controllers to the external enqueued frontend script.
* Fix: Prevented mobile hamburger header from appearing on desktop viewports (>= 1024px) by enforcing strict scoped desktop display rules.
* Fix: Resolved mobile drawer click collision and double-toggle race condition with debounce throttling and native event delegation.
* Enhancement: Optimized responsive layout for ultra-small mobile screens (320px width), fixing avatar sizing and enabling responsive stacking for the profile identity card to prevent horizontal text clipping.
* Enhancement: Added defensive left-alignment CSS resets to prevent parent theme styles from centering dashboard breadcrumbs, titles, and headers.

= 3.0.11 (2026-10-10) =
* Fix: Resolved mobile layout display regression on mobile viewports (< 1024px) where the desktop sidebar width was forcing side-by-side horizontal compression.
* Feature: Added responsive mobile navigation top bar with hamburger menu toggle, off-canvas slide-over drawer navigation, and dismissible backdrop.
* Enhancement: Optimized mobile viewport padding across main dashboard cards, ensuring clean full-width content rendering across all mobile phone and tablet screen sizes.
* Fix: Resolved a JavaScript reference error (`emptyState` variable) in the media modal that prevented the single-item Attachment Details sidebar from displaying the Alt Text, Title, Caption, and Description fields.
* Enhancement: Multi-select thumbnail badges now display clean document indicators, and selecting a single item reliably populates all metadata and display settings with live auto-saving.

= 3.0.9 (2026-10-09) =
* Enhancement: Upgraded upload queue with individual animated progress bars, live transfer percentages, file badges, and concurrent upload tracking (Thanks to Muhammad Umer).
* Enhancement: Added full Attachment Details sidebar enabling live editing of Alt Text, Title, Caption, Description, Alignment (none/left/center/right), Link To (none/file/page/custom URL), and Size (full/large/medium/thumbnail) before inserting into the editor.
* Fix: Resolved filter dropdown performance and media filtering: enforced strict client-side type isolation so PDFs are completely excluded when the Images filter is active, added AbortController request cancellation, and bypassed disk I/O with cached metadata.
* Fix: Resolved media library empty state overlapping the dropzone on the Upload tab, and prevented initial modal open from flashing "No media files found" while loading.
* Enhancement: Enhanced "Load More Media" pagination with inline loading indicators and item deduplication without blanking out the grid.
* Enhancement: Enabled automatic AJAX persistence for attachment Alt text, Title, Caption, and Description edits in the media modal.

= 3.0.8 =
* Security: Enforced strict capability and authorization checks across all AJAX, admin-post, and API request dispatchers.
* Security: Replaced generic prefix callable matching with strict allowlists mapped to required capabilities (`manage_options`, `edit_posts`, etc.).
* Security: Hardened user registration against privilege escalation by preventing elevated role assignments and enforcing WordPress `users_can_register` option.
* Security: Added explicit capability checks across all admin setting handlers, invoice operations, and role management functions (Thanks to Đỗ Trung Kiên - patchstack.com).
* Fix: Modernized Classic Editor media modal with support for multi-upload, multi-select media insertion, and non-image previews (PDFs, docs, audio, and video) (Thanks to Muhammad Umer - https://github.com/mavinothkumar/frontend-dashboard/issues/16).
* Fix: Prevented smart quote (`”`) conversion and attribute corruption during post publishing and updates, keeping image tags and attributes fully preserved across save and reload cycles.

= 3.0.7 =
* Fix: Resolved "Sorry, you are not allowed to access this page" permission error by correcting Add-ons marketplace URL to `fed_plugin_pages` in compatibility notices.
* Enhancement: Registered `fed_addons` as a fallback submenu alias to guarantee seamless access on legacy or bookmarked URLs.
* Fix: Restricted frontend stylesheet and script loading strictly to Frontend Dashboard screens to prevent CSS collisions (including table.fixed overrides) on third-party pages.

= 3.0.6 =
* Security: Enforced strict capability and permission checks on REST API post creation, editing, and publishing endpoints (credit: Ali Hidayat).

= 3.0.5 =
* Security: Fixed user registration parameter handling to prevent unauthorized user updates and privilege escalation.
* Security: Hardened AJAX / Post API dispatch routing and function execution handlers with strict allowlist and capability checks.

= 3.0.4 =
* Feature: Introduced "More WordPress Plugins by BufferCode" section in Add-ons marketplace to showcase standalone ecosystem plugins (AdFuz & GateFuz).
* Feature: Added support for WordPress 6.5+ native plugin dependency declarations (`required_plugins`) to dynamically separate official add-ons from standalone ecosystem plugins.
* Enhancement: Streamlined Add-ons marketplace grid with unified 4-column responsive card layouts and dedicated ecosystem filter tab.
* Fix: Resolved "Class FEDInstallAddons does not exist" error during extension 1-click install and activation.
* Fix: Loaded missing module dependencies into core bootstrapper including orders, pro plugin placeholders, and standalone shortcodes.
* Enhancement: Hardened AJAX extension installer with explicit capability checks and clean JSON error response handling.

= 3.0.3 =
* Fix: WordPress.org plugin review standards and code quality compliance improvements.
* Fix: Addressed input unslashing, sanitization, and nonce verification checks across admin and frontend requests.
* Fix: Removed obsolete array_column polyfill and auto_update_plugin hook alteration.
* Enhancement: Added comprehensive `.gitignore` rules for modern development workflows.

= 3.0.2 =
* Enhancement: Extended hook architecture to support modular extension registration, automated update checks, and decoupled addon management.
* Enhancement: Modernized Extensions Hub interface with smart section categorization, live search filtering, native confirmation dialogs, and real-time status feedback.
* Performance: Optimized admin menu filter pipeline and background cron worker workflows.

= 3.0.1 =
* Fix: WordPress.org plugin review and security compliance improvements.

= 3.0.0 =
* Major Release: Complete frontend architecture redesign with Tailwind CSS and modern App Shell layout.
* Feature: Integrated modern rich text editors — Editor.js (block editor) and TipTap (WYSIWYG editor) alongside classic WP Editor.
* Feature: Merged Templates, Extra Form Fields, and Custom Pages directly into Core.
* Feature: Brand new Add-ons & Extensions marketplace with 1-click install, activation, and real-time catalog caching.
* Feature: System Status & Diagnostic tools with Database health checks and comprehensive Activity/Audit Logging.
* Feature: Enhanced role-based admin bar controls, custom menu management, and advanced redirection settings.
* Enhancement: Streamlined responsive mobile navigation with slide-over drawer menus.
* Security: Comprehensive nonce validation, strict capability checks, and robust data sanitization across all AJAX endpoints.
* Compatibility: Fully tested and compatible with WordPress 6.7 and PHP 8.0 / 8.1 / 8.2 / 8.3.

More Changelogs:
https://faq.frontenddashboard.com/changelog/overview/

== Upgrade Notice ==

= 3.8.1 =
Fixes "Sorry, Something went wrong in storing values in DB" when creating custom post fields by automatically harmonizing the `fed_post` database table schema and hardening empty role serialization. Safe, non-destructive upgrade.

= 3.8.0 =
Introduces 1-click field cloning and portable JSON import/export with conflict resolution across User Profile and Post Fields.

= 3.7.1 =
Security release hardening custom user profile field array sanitization on save and enforcing strict output escaping on public author archive pages.

= 3.7.0 =
Adds role-based visibility control ("Allow User Roles to View Other Authors' Posts") for multi-author editorial teams, IDOR security protections, contextual post action buttons, and resolves the admin user profile array warning.

= 3.6.0 =
Introduces the real-time Live Interactive Form Preview (WYSIWYG) in the Form Field Builder with device viewports (Desktop, Tablet, Mobile), HTML markup inspector, interactive Select2 multi-select preview, and consolidated full-width Choices Repeater layout.

= 3.0.21 =
Redesigns the Quick Resources Help Hub to a floating right-center vertical tab with dedicated close controls, resolving UI conflicts with bottom-corner action buttons and notification widgets.

= 3.0.17 =
Resolves undefined route query warnings in DashboardRoutes, restores PDF Embedder shortcode insertion compatibility from the custom media picker across all editor modes, and ensures unconfigured or inactive payment gateways are excluded from frontend checkout screens. Fully compatible with GateFuz v1.1.3 and Frontend Dashboard Pay Per Post v3.0.0.

= 3.0.16 =
Fixes frontend authentication notification modal UI and centering, enhances modal progress track styling, and centralizes payment gateways, invoices, and billing profiles into the dedicated GateFuz engine while deprecating the legacy FED Payments menu.

= 3.0.15 =
Fixes dashboard breadcrumb alignment and sidebar brand icon positioning, restores Brand Logo display on login and registration pages, restores PDF Embedder plugin compatibility, and provides an extensible media modal developer API.

= 3.0.14 =
Fixes post category and hierarchical taxonomy persistence, resolves multi-select array serialization, and guarantees term assignment across non-admin user roles.

= 3.0.13 =
Resolves Payments Dashboard controller authorization and cleans deprecated upsell classes.

= 3.0.12 =
Fixes mobile hamburger drawer responsiveness and wptexturize script syntax errors, prevents mobile header from showing on desktop viewports, and optimizes layout for 320px mobile screens.

= 3.0.10 =
Fixes Attachment Details sidebar rendering in the media modal when a single media file is selected, ensuring Alt Text, Title, Caption, and Description fields display and save properly.

= 3.0.9 =
Media modal improvements: Individual upload progress bars, full attachment details editing panel (Alt text, Title, Caption, Alignment, Link To, Size), instant filter dropdown performance, strict media type filtering, view isolation, and smooth "Load More Media" pagination.

= 3.0.8 =
Security and feature update: Fixed missing authorization and privilege escalation vulnerabilities across AJAX dispatchers (Thanks to Đỗ Trung Kiên - patchstack.com), upgraded Classic Editor media modal with multi-upload, multi-select, and file previews (Thanks to Muhammad Umer - https://github.com/mavinothkumar/frontend-dashboard/issues/16), and fixed post content smart quote formatting. Upgrade immediately.

= 3.0.7 =
Maintenance and compatibility update: Fixes Add-ons navigation access link, registers fed_addons alias, and prevents global CSS collisions.

= 3.0.6 =
Security update: Fixed REST API post endpoints with strict capability and permission verification. Upgrade immediately.

= 3.0.5 =
Security update: Fixed user registration parameter handling and hardened API/AJAX function routing with strict allowlists. Upgrade immediately.

= 3.0.4 =
Maintenance & feature update: Added BufferCode ecosystem plugins showcase (AdFuz & GateFuz) in Add-ons hub, fixed extension installation and activation class loader issue, registered missing module dependencies, and enhanced AJAX error handling.

= 3.0.3 =
Maintenance update: WordPress.org standards compliance, input unslashing/sanitization improvements, and cleanup.

= 3.0.2 =
Enhancement: Modernized Extensions Hub, modular hook architecture, and performance optimizations.

= 3.0.1 =
Minor update: Security escaping and WordPress standards compliance fixes.

= 3.0.0 =
Major release: Modern App Shell UI redesign, built-in block & rich text editors (Editor.js & TipTap), integrated templates & extra field support, and full compatibility with WordPress 6.7 and PHP 8.x. Legacy templates, extra fields, and pages add-ons are now part of Core.
