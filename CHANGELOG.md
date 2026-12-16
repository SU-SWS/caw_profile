# Cardinal at Work Profile

12.2.0
--------------------------------------------------------------------------------
_Release Date: 2026-12-16_

- Replace deprecated drupal_static() calls with the memory cache
- Merge stanford_profile 13.2.1 (#195)
- Use a static menu_link patch on sws-devguide instead of the merge request diff
- Drupal 11.5 upgrade (#1150)

12.1.0
--------------------------------------------------------------------------------
_Release Date: 2026-12-10_

- Fix inheritance issues (#193)
- Label pull requests major, minor or patch from the info.yml version change (#1148)
- Fix HtmlHooksTest under assertions and flaky local footer tests; stop exposing the Opportunity layout field in GraphQL (#1147)
- Update modules & colorbox library (#1146)
- Updated BEF module
- Re-exported config
- Update person importer configuration for new oauth2 client plugin (#1131)
- D8Core-9103: Excluding paths and changing when GA fires (#1143)
- Update composer.json (#1142)
- Moved menu_link_weight patch (#1141)
- Update composer to include menu link weight patch (#1140)
- Lock menu_admin_per_menu due to update breaking the UI (#1139)
- phpcs fixes (#1138)
- D8CORE-9091: Allowed site managers access to editoria11y results (#1136)
- Replace github actions tests with reusable test runner (#1135)
- Remove page manager dependency (#1134)

12.0.3
--------------------------------------------------------------------------------
_Release Date: 2026-11-11_

- Added test for jsonapi event list that is used in the mini-calendar (#1133)
- Added github actions for gitleaks scan (#1132)
- Added exposed filter to events graphql view for filtered lists
- Use config override for person importer
- Updated editoria11y config

12.0.2
--------------------------------------------------------------------------------
_Release Date: 2026-10-29_

- Updated contrib config
- Updated metatag for 403 and 404 pages
- Update migrate source plugins (#1128)
- Add consistent descriptions to all taxonomy vocabularies (#1126)
- Add help text to Audio/Visual content type fields (#1127)

12.0.1
--------------------------------------------------------------------------------
_Release Date: 2026-10-26_

- Restored news topics url pattern prefix

12.0.0
--------------------------------------------------------------------------------
_Release Date: 2026-10-21_

- Restricted one-time edit links to the node edit form and hardened token handling. Edit links sent before this release will no longer work
- Fixed CAW book manager override being replaced by stanford_fields; now extends the stanford_fields book manager via a service provider
- Updated editoria11y settings (#1121)
- Add data-nosnippet to views and teaser field (#1123)
- Split AV items into separate pages (#1122)
- Updated book configuration settings (#1120)
- Adjust SDR style to ensure minimum 800px size
- Updated mathjax to v4
- Enable unpublished pages in linkit autocomplete
- Reset filter should stay on the current page (#187)
- Update entity usage settings for contrib supported feature (#1119)
- Fix page list & subsites (#186)
- Updated book, graphql, graphql_compose, Imagick, Editoria11y, and extlink (#1117)
- Prevent access to empty layout paragraphs
- Adjust heading on benefit detail page
- Refactor deprecated code and functions to prepare for D12 (#1116)
- Update to Drupal 11.4
- Fix and enhance issues for 12.x release (#185)
- Change opportunity cards to squares
- Remove media_content_filters permissions for site editor (#1113)
- Add publication_filters permissions for site_manager role (#1112)
- Remove event schedule view that is not used (#1111)
- Fixed event series cards
- Fix local footer content sizes and support minimal branded theme
- Fixed card displays for news and A/V (#1107)
- Reduce markup for basic page teaser cards around the image

11.1.0
--------------------------------------------------------------------------------
_Release Date: 2026-02-24_

- Ignore PDFs for Editoria11y so we don't trigger WAF (#1068)
- Allow anchor link navigation block (#1043)
- Removed short title from the Person Node (#1062)
- Fix problem with Courses Mgmt view (#1037)
- Updating styling for secondary navigation (#1046)
- Update spotlight title to use h1 and filter tags to list (#1042)

11.0.3
--------------------------------------------------------------------------------
_Release Date: 2025-10-06_

- Fixed comparison tool argument logic

11.0.2
--------------------------------------------------------------------------------
_Release Date: 2025-09-09_

- Updated external link settings
- Added acceptance test for publication csv importer
- Prevent federated search checkbox shrinking
- Added person and policy external source fields to graphql

11.0.1
--------------------------------------------------------------------------------
_Release Date: 2025-08-29_

- Added benefit plan id and display order field.

11.0.0
--------------------------------------------------------------------------------
_Release Date: 2025-08-25_

- Drupal 11

10.4.1
--------------------------------------------------------------------------------
_Release Date: 2025-07-17_

- Fixed CSS selectors for views since the layout classes changed
- CAW-1006: Fix column width selections

10.4.0
--------------------------------------------------------------------------------
_Release Date: 2025-06-25_

- D8CORE-8052 Style social link for "X.com" to match "twitter.com"
- Upgrade to drupal 10.5 (#959)
- UE-536: adjusting opportunity layout to be in only 2 cols (#956)
- Wrap page header and page footer in `data-nosnippet` to prevent google snippets from the menus
- D8CORE-8144: Removed duplication of fields in sidebar on opportunities (#955)
- D8CORE-8019: Move opportunity fields into a view for better styles (#924)
- D8CORE-8063 Fix html structure on opportunity list items (#952)
- D8CORE-8071 Added an "Imported" field populated by imports (#951)
- D8CORE-8014 Fix hover state on mobile menu hamburger
- D8CORE-8065 Move opportunity node page "Main content" anchor above page title
- Adjust opportunity filters to use radio buttons (#950)
- D8CORE-8036: RSS Feed For News (#936)
- Added heading level selection for stat card paragraph (#949)
- D8CORE-8045: Adding spacing to header bottom when there is no navigation menu. (#943)
- Add fontawesome icon template to hide icon from screen readers
- D8CORE-7987: Copy the utility links and buttons for the mobile display (#935)
- D8CORE-8133: Changed sort for the opportunities view (#945)
- Update stat card color choices
- Updated editorially settings
- Require headline in stat card (#940)
- Revert "D8CORE-8134: Use "And" logic for opportunities filters"
- D8CORE-8134: Use "And" logic for opportunities filters
- Added stat card icon
- D8CORE-8000: Add validation for numeric "Items to display" on list paragraph (#937)
- D8CORE-7843 D8CORE-8086 Add stat card and section background color options (#932)
- D8CORE-8042 - External source field for person with page redirect (#933)
- Update admin toolbar config
- D8CORE-7736: Add unpublished site banner to all pages (#931)
- D8CORE-7836: added past and upcoming filter and indicator to "Manage events" page. (#928)
- D8CORE-8047: Manage Basic Pages content management view (#927)
- D8CORE-6470: Update Event Importer help text (#929)
- D8CORE-7949 - removed 2 unusued user roles. (#926)


10.2.7
--------------------------------------------------------------------------------
_Release Date: 2024-06-10_

- CAWUHR-184 Better expand all button tests
- CAWUHR-177 Improve responsive styling on benefit comparison tool
- CAWUHR-177 Replace chosen with custom select list
- CAWUHR-128 CAWUHR-129 CAWUHR-130 Improve heading structure and semantic html on career celebrations
- CAWUHR-184 CAWUHR-181 Fix accordion button and chosen empty container
- Enabled jscookie module
- D8CORE-7413 Enabled search api processor to add spaces between html tags (#792)
- D8CORE-7414: Different sorting option for Basic Page lists (#791)
- Removed menu block patch
- Remove banner behavior on page title banner

10.2.6
--------------------------------------------------------------------------------
_Release Date: 2024-05-08_

- Added missing space on sweeteners view.

10.2.5
--------------------------------------------------------------------------------
_Release Date: 2024-04-23_

- Moved /engage/ to /community/

10.2.4
--------------------------------------------------------------------------------
_Release Date: 2024-04-22_

- Updated scheduler config
- minor improvement to performance on decouple menu
- Improve decoupled menu by using js data on the page instead of json api
- Removed acquia memcache settings composer dependency. (#788)
- Enabled image styles and blocks to graphql endpoint
- D8CORE-7362 Add necessary permission for site embedder role (#786)
- Fixed publication url rabbit hole
- D8CORE-6981: Fix lockup on very small screen size (#785)
- Added noscript on algolia search results page
- D8CORE-7360 Adjust Person  node detail page heading structure for "Links" field
- uninstall page cache query ignore

10.2.3
--------------------------------------------------------------------------------
_Release Date: 2024-04-02_

- Updated hyvor sign-in url.

10.2.2
--------------------------------------------------------------------------------
_Release Date: 2024-03-28_

- D8CORE-000 Update Past Event List (#783)
- Disable link trimming on any link/url field display in views or display modes
- Index algolia items only during cron
- Added event image to algolia index data
- D8CORE-7295 D8CORE-7301 Enable rabbit hole for publications content type
- D8CORE-7341 Fixed course term page headings

10.2.1
--------------------------------------------------------------------------------
_Release Date: 2024-03-18_

- Fixed Headings on past events
- Updated stanford syndication config.

10.2.0
--------------------------------------------------------------------------------
_Release Date: 2024-03-15_

- Add taxonomy terms to algolia search indexing
- D8CORE-7333 Change paragraph behaviors for teaser and lists
- D8CORE-7307 Remove anonymous access to /patterns or /admin/patterns page
- D8CORE-7300 Add Algolia checkbox to allow indexing separate from search results
- D8CORE-7212 Use h3 header for cards in teasers when appropriate
- D8CORE-7207 Add Page Title Banner Paragraph
- D8CORE-7211 Header behaviors for card and banners

10.1.2
--------------------------------------------------------------------------------
_Release Date: 2024-02-27_

- Allow site editors to view manage events view.
- Fixes for algolia search results.

10.1.1
--------------------------------------------------------------------------------
_Release Date: 2024-02-20_

- Update pager on manage events view
- Added external image url for events content from Localist
- D8CORE-7125 Use field_label module to choose which heading element for field labels (#761)


10.1.0
--------------------------------------------------------------------------------
_Release Date: 2024-02-12_

- CAWUHR-154 Add a little styling for layout builder block headers
- CAWURH-163 Manage events view with filters (#144)
- CAWUHR-161 add and configure stanford syndication
- D8CORE-6982 Add validation to publication DOI fields to avoid full urls
- D8CORE-7203 Some improvements to metatags on some content types
- Add empty alt text to logo in policy print page
- D8CORE-7088 Replace policy print page h2 with h1 tag
- Adjust allowed menus in layout builder restrictions
- D8CORE-7132 Add policy content types to teasser paragraph field
- D8CORE-7255 exclude lazy load oembed links from external links (#760)

10.0.3
--------------------------------------------------------------------------------
_Release Date: 2023-10-24_

- D8CORE-7051 Use display field copy instead of token fields (#737)
- Update order of fields in benefit comparison

10.0.2
--------------------------------------------------------------------------------
_Release Date: 2023-10-23_

- Next site settings and config ignores (#735)
- D8CORE-7040 Fix source ending tags

10.0.0
--------------------------------------------------------------------------------
_Release Date: 2023-10-20_

- All things Drupal 10
- New prosthetic field for benefits.

9.3.3
--------------------------------------------------------------------------------
_Release Date: 2023-09-22_

- Replace layout builder block with custom markup block.

9.3.2
--------------------------------------------------------------------------------
_Release Date: 2023-09-21_

- Added "Benefit Perks" field.

9.3.1
--------------------------------------------------------------------------------
_Release Date: 2023-09-20_

- Fixed saml role settings.

9.2.6
--------------------------------------------------------------------------------
_Release Date: 2023-08-24_

- D8CORE-6786: Updating to the new font through a Decanter update (#695)
- Added and configured Oembed lazyload for video media
- D8CORE-4495 | Update past events text on node view
- Updated publication importer for layout paragraphs instead of react paragraphs

9.2.5
--------------------------------------------------------------------------------
_Release Date: 2023-07-26_

- Add system check test (#691)
- Update decoupled menu to recognize "Expanded" menu setting
- D8CORE-6816 Restored permissions to run importers for site managers
- Add missing chosen library
- Updated google tag settings
- Updated email link
- Removed unused modules
- updated flat taxonomy module

9.2.4
--------------------------------------------------------------------------------
_Release Date: 2023-07-11_

- Fixed basic page subsite navigation missing.

9.2.3
--------------------------------------------------------------------------------
_Release Date: 2023-07-10_

- Updated Hyvor
- Fixed "Whole Card Link" behavior in cards.

9.2.2
--------------------------------------------------------------------------------
_Release Date: 2023-06-07_

- Retain "Changed" date when updating nodes in update hook.

9.2.1
--------------------------------------------------------------------------------
_Release Date: 2023-06-07_

- Updated display settings due to update hook in smart_trim module

9.2.0
--------------------------------------------------------------------------------
_Release Date: 2023-06-06_

- CAWD9-143 Added 2 fields to medical benefits (#118)
- Fix config and dependencies' (#119)
- try catch the theme uninstall
- Fix policy typo (#662)
- D8CORE-2622, D8CORE-4494 | Move brand bar and skip-links into header landmark banner (#665)
- D8CORE-6654 | Update stanford_basic package-lock (#667)
- Restored jsonapi path data to correct typescript issues
- adjusted jsonapi for config pages
- Updated page cache query ignore settings for jsonapi views
- Enabled view jsonapi endpoint
- Added tiny base64 blur image to json api data
- Updated json api extras config
- D8CORE-6336: changing hover on print icon for policy CT (#661)
- Fixed JsonAPI endpoints for stanford page
- Updated jsonapi endpoints (#664)
- Fixed bug in menu update hook for duplicate links
- Removed path alias changes
- Added path process manager in update hook
- Removed unused ckeditor libraries/modules
- Simplified and correct menu link upgrade path
- Fix tests (#660)
- Added patch for menu_link to add expanded option
- Migrate everything to layout paragraphs and upgrade all modules/themes (#654)
- Changed the "See more celebrations" link url
- Updated permissions
- Cleanup eck dependency
- Fixup composer version
- Updated permissions to allow site managers create media taxonomy
- Replace log entity type and remove ECK (#656)
- Uninstalled autoservices
- Fix repo with latest config/composer (#117)
- Enabled empty_fields module
- DEVOPS-000: SMRT quotes R dumb (#655)
- added codeCoverageIgnoreEnd
- Exported configs after db updates
- Fixed related policies display
- Added missing drupal/jsonapi_hypermedia module
- hotfix-12-03-2022 (#651)
- excise memcache (#650)
- Removed patches that were moved to drupal-patches
- Updated configs after scheduler module update
- update editoria11y and smart_trim modules (#648)
- D8CORE-6370: Moved the authority field. (#647)
- Improved tests for configuration ignore
- Fix preprocess_breadcrumbs to prevent failure with drush
- Add and enable memcache for dev, stage, and prod (#645)
- D8CORE-2932 and D8CORE-6357: Fixed extra spacing on people list items. (#641)
- D8CORE-6348: adding summary into the related policy cards (#640)
- D8CORE-6345: Display policy change log title in the lists (#642)
- Fixed the path to the masking image for circle image style
- Added and configured "Page Cache Query Ignore" module
- D8CORE-6347 Show body summary and add help text
- D8CORE-6346 Reorder form fields and add help text
- Added and adjusted printable view mode for policies
- Prepend "Canceled" to canceled events
- D8CORE-6237: Corrected courses migration (#638)
- D8CORE-6330: moved the back and forward button for mobile (#636)
- Moved modules into consolidated repo location for stanford_profile_helper (#637)
- Added update hook to make deployment smoother
- D8CORE-6329: unique ids for prev/next buttons (#635)
- D8CORE-6327: fix to the policy related cards for mobile (#634)
- D8CORE-6323: adding styling for change log block anywhere (#633)
- Updated Test steps (#116)
- D8CORE-6325 Set the active item on book side navigation (#632)
- D8CORE-3498: Added additional contact information field for events (#631)
- D8CORE-6304: layout and style set up for Policy (#628)
- D8CORE-6251: Added a toggle in the theme to turn off the external links (#623)
- D8CORE-6304: adding the logo for the print function on policy (#625)
- Added Fast 404 module (#630)
- D8CORE-6315 Remove duplicate "All" publication menu link
- Apply chosen to related policy field
- D8CORE-6312 Fix node title not reflecting the changes (#629)
- D8CORE-5250 Add "Last Updated" to search results items (#619)
- Modify directory permissions when copying the file during install (#626)
- Added view to display policy child pages (#624)
- Revert composer.json (#622)
- D8CORE-6288 Policy content type (#617)
- Removed deprecation warnings
- D8CORE-6247 Add "Code" to WYSIWYG Style dropdown
- D8CORE-6242 D8CORE-4977 D8CORE-6055 Improve people lists and add pronoun field (#615)
- Disable confirm-leave js on CI environments
- Removed token_or patch (#618)


9.1.6
--------------------------------------------------------------------------------
_Release Date: 2022-10-10_

- Added meals and transportation medical benefits fields (#113)
- Added fast 404 module

9.1.5
--------------------------------------------------------------------------------
_Release Date: 2022-10-04_

- Updated modules, config and patches
- CAWD9-141 Properly set the comparison tool header attributes
- CAWD9-140 Simplify aria live regions
- CAWD9-139 Adjust attributes for the comparison table
- Renamed benefits offering labels

9.1.4
--------------------------------------------------------------------------------
_Release Date: 2022-09-14_

- CAWD9-138 Replaced cardinal red with lagunita background color (#109)
- D8CORE-6244: fixing float with a clear (#614)
- D8CORE-4363: Show images in cards at all breakpoint (#610)
- D8CORE-6235 Fix "Save and Import" on importer forms. (#613)
- D8CORE-6058 Adjust, improve, and add metatags for content (#608)
- D8CORE-6217 Allow configuring maximum main menu depth (#611)
- D8CORE-5825 Add taxonomy field to media types for categorization (#609)
- D8CORE-6245: fix to the transparent localist event link (#612)
- D8CORE-6224 Added localist bookmark url for importer (#607)
- D8CORE-5955: Added journal publisher field, updated publisher label. (#602)
- D8CORE-5656 D8CORE-6215 D8CORE-6048 Adjustments to people node form and views (#606

9.1.3
--------------------------------------------------------------------------------
_Release Date: 2022-08-26_

- D8CORE-6219 Adjust help text and remove aria label help text
- D8CORE-6168 Default to 12 column widths on paragraph row items
- Fixed courses field widget with view query parameter
- allow rowspan and colspan to table headers

9.1.2
--------------------------------------------------------------------------------
_Release Date: 2022-08-11_

- Fixed events importer title property.

13.2.1
-------------------------------------------------------------------------------
_Release Date: 2026-12-14_
- Use a static menu_link patch on sws-devguide instead of the merge request diff

13.2.0
-------------------------------------------------------------------------------
_Release Date: 2026-12-14_
- Drupal 11.5 upgrade (#1150)

13.1.0
-------------------------------------------------------------------------------
_Release Date: 2026-12-10_
- Remove unused composer dependencies
- Label pull requests major, minor or patch from the info.yml version change (#1148)
- Fix HtmlHooksTest under assertions and flaky local footer tests; stop exposing the Opportunity layout field in GraphQL (#1147)
- Re-exported config
- update modules & colorbox library (#1146)
- Updated BEF module
- Update person importer configuration for new oauth2 client plugin (#1131)
- excluding paths and changing when GA fires (#1143)
- Update composer.json (#1142)
- Moved menu_link_weight patch (#1141)
- Update composer to include menu link weight patch (#1140)
- Lock menu_admin_per_menu due to update breaking the UI (#1139)
- phpcs fixes (#1138)
- allowed site managers access to editoria11y results (#1136)
- Replace github actions tests with reusable test runner (#1135)
- Remove page manager dependency (#1134)
- Added test for jsonapi event list that is used in the mini-calendar (#1133)
- Added github actions for gitleaks scan (#1132)
- Added exposed filter to events graphql view for filtered lists
- Use config override for person importer
- Updated editoria11y config

13.0.12
-------------------------------------------------------------------------------
- Updated metatag for 403 and 404 pages
- Updated contrib config

13.0.11
-------------------------------------------------------------------------------
- Require stanford_migrate ^9.4 and stanford_profile_helper ^11.1.1
- Update migrate source plugins (#1128)
- D8CORE-9064: Add consistent descriptions to all taxonomy vocabularies (#1126)
- D8CORE-8661: Add help text to Audio/Visual content type fields (#1127)

13.0.10
-------------------------------------------------------------------------------
- Require stanford_profile_helper ^11.1
- D8Core-8558: Updating editoria11y settings (#1121)
- D8CORE-9045: Add data-nosnippet to views and teaser field (#1123)
- STVP: Split AV items into separate pages (#1122)
- Updated book configuration settings (#1120)
- Adjust SDR style to ensure minimum 800px size
- Updated mathjax to v4
- Update entity usage settings for contrib supported feature (#1119)
- Tests: Fix media linking around an image in the wysiwyg (#1118)
- Updated book, graphql, graphql_compose, Imagick, Editoria11y, and extlink (#1117)

13.0.9
-------------------------------------------------------------------------------
- Refactor deprecated code and functions to prepare for D12 (#1116)
- Update to drupal 11.4
- Adjusted home page acceptance test (#1115)

13.0.8
-------------------------------------------------------------------------------
- Change opportunity cards images to squares
- D8CORE-8670: Remove media_content_filters permissions for site editor (#1113)
- D8CORE-8526: Add publication_filters permissions for site_manager role (#1112)
- Remove event schedule view that is not used (#1111)
- Fixed event series cards

13.0.7
-------------------------------------------------------------------------------
- Fixed template rendering for event schedule paragraphs.

13.0.5
-------------------------------------------------------------------------------
- Adjusted content widths in the local footer

13.0.4
-------------------------------------------------------------------------------
- Adjusted card displays for news and AV content types.

13.0.3
-------------------------------------------------------------------------------
- Reduced unwanted markup around images in basic page teasers.

13.0.2
-------------------------------------------------------------------------------
- Adjusted local footer and minimally branded theme.

13.0.0
-------------------------------------------------------------------------------
- Refactor display logic to use SDC instead of UI Patterns (#1094)
- Convert procedural hooks into OOP hooks (#1095)
- Removed DS module dependencies (#1101)
- Allow user to exclude a page from search and configure schema metatags (#1096)
- Added SDR Media type and added to AV node and wysiwygs (#1097)
- Create hotfix style sheet that loads from github pages (#1098)
- Build out event filter list and card grid (#1099)
- Schedule unpublish for News, Events, People, Opportunities (#1061)
- Added AV and Opportunity content to sitemap

12.2.4
-------------------------------------------------------------------------------
- Update content_lock settings.

12.2.3
-------------------------------------------------------------------------------
- Created barebones theme Jemison (#1089)
- D8CORE-8721: Added a comma between fields (#1088)
- Upgrade drupal core to 11.3 (#1047)
- Added hit item click event for algolia analytics
- Exclude items from search indexing if they are in the trash

12.2.2
-------------------------------------------------------------------------------
- D8CORE-8658: Update aria-label for secondary navigation

12.2.1
-------------------------------------------------------------------------------
- Check for decoupled menu item access for user

12.2.0
-------------------------------------------------------------------------------
- Ignore PDFs for Editoria11y so we don't trigger WAF (#1068)
- Allow anchor link navigation block (#1043)
- Removed short title from the Person Node (#1062)
- Fix problem with Courses Mgmt view (#1037)
- Updating styling for secondary navigation (#1046)
- Update spotlight title to use h1 and filter tags to list (#1042)

12.1.2
-------------------------------------------------------------------------------
- Updated help text on news dek field
- Added localist id field for lookup on the external system

12.1.1
-------------------------------------------------------------------------------
- Add course_filters to site manager role permissions
- Increase number of admin toolbar entity bundles available

12.1.0
-------------------------------------------------------------------------------
- Remove alt text for people image cards
- Add course filtering view (#1028)
- New People filtered list view and adjustments to edit form and help text (#1025)
- D8CORE-8462 D8CORE-8463 | add spotlight filters to news card display (#1027)
- update spotlight list paragraph grid from 4 to 3 (#1026)
- Moved the list class names on the view (#1020)
- Added new media content type, taxonomy, and views. (#1004)
- News adjust label of the title field (#1023)
- replace spotlight text in layout with content block; show body field on Spotlight variant (#1022)
- Removed link from spotlight filter terms in H3 Card display mode (#1021)
- smart trim spotlight quotes in card displays (#1019)
- Removed default "Spotlights" taxonomy term
- Style spotlight card images as 1/1 square (#1017)
- D8CORE-8234 Spotlights-related Views for paragraphs (#1015)
- Added related spotlights view display (#1013)
- Hide and show news fields correctly based on variants (#1012)
- Add body field to spotlight node display (#1016)
- Course Filters field (#1007)
- added no follow to link to person node (#1014)
- Use display mode instead of fields in event views (#1011)
- changed permissions on sunet field in site settings (#1009)
- Adjust date on RSS feeds (#1003)
- Build out spotlight variant on News CT (#1005)
- Removing fields from Opportunity content type (#1001)
- Add counts and other tools to manage content views (#997)
- Increase news dek field from 180 to 500 characters (#998)
- D8CORE-8316 | Adjust events page details section layout (#996)
- SUL23-818 | Update font awesome icon help text (#994)
- STVP26-74 STVP26-75: Add "Body" field to news and basic pages (#993)
- D8CORE-8196 | update card structure to match banner and fulfill a11y (#992)
- D8CORE-8196 | adjust banner overlay card content order for a11y (#990)


12.0.2
-------------------------------------------------------------------------------

- Updated external link settings
- Added acceptance test for publication csv importer
- Prevent federated search checkbox shrinking
- Added person and policy external source fields to graphql

12.0.2
-------------------------------------------------------------------------------
- Fix label display when fields are empty (#985)
- Adjust opportunity form display field order

12.0.1
-------------------------------------------------------------------------------

- A11y changes for federated search (#982)
- Set title on profile helper cron job


12.0.0
-------------------------------------------------------------------------------

- Remove response_code_condition (#978)
- adding events, person, and publication filter tag fields (#969)
- D8CORE-7937 Remove "Bright" brand bar option
- Adding sponsors to the Opportunity node (#965)
- Remove jsonapi endpoint for users (#974)
- RSS Feeds for Events (#972)
- Added ext link icons to Utility nav (#967)
- Added external source field and functionality to policy content type (#971)
- Upgrade everything to Drupal 11 (#968)
- D8CORE-7586 Expand algolia to allow for federated search feature (#966)
- Updated filtered opportunities GQL view settings
- Fixed typo in site org taxonomy term

11.8.3
-------------------------------------------------------------------------------
- Fixed minimally branded theme unpublished banner visibility
- Update book config

11.8.2
-------------------------------------------------------------------------------
- D8CORE-8052 Style social link for "X.com" to match "twitter.com"
- Upgrade to drupal 10.5

11.8.1
-------------------------------------------------------------------------------
- UE-536: adjusting opportunity layout to be in only 2 cols (#956)
- Wrap page header and page footer in `data-nosnippet` to prevent google snippets from the menus
- Removed duplication of fields in sidebar on opportunities

11.8.0
-------------------------------------------------------------------------------
- Move opportunity fields into a view for better styles (#924)
- D8CORE-8063 Fix html structure on opportunity list items (#952)
- D8CORE-8071 Added an "Imported" field populated by importers (#951)
- D8CORE-8014 Fix hover state on mobile menu hamburger
- D8CORE-8065 Move opportunity node page "Main content" anchor above page title
- Adjust opportunity filters to use radio buttons (#950)
- RSS Feed For News (#936)
- Added heading level selection for stat card paragraph (#949)
- Adding spacing to header bottom when there is no navigation menu. (#943)
- Add fontawesome icon template to hide icon from screen readers
- Copy the utility links and buttons for the mobile display (#935)
- Changed sort for the opportunities view (#945)
- Update stat card color choices
- Updated editorially settings
- Require headline in stat card (#940)
- Added stat card icon
- Add validation for numeric "Items to display" on list paragraph (#937)
- D8CORE-7843 D8CORE-8086 Add stat card and section background color options (#932)
- D8CORE-8042 - External source field for person with page redirect (#933)
- Add unpublished site banner to all pages (#931)
- added past and upcoming filter and indicator to "Manage events" page. (#928)
- Manage Basic Pages content management view (#927)
- Update Event Importer help text (#929)

11.7.0
-------------------------------------------------------------------------------
- D8CORE-8031 Force displaying both regions on opportunity  layout
- made the contact email a link (#921)
- Add fallback sorting to graphql views
- Fixed course card grid to display as a grid, instead of list
- Exclude external link icon from news teasers due to template implementation
- D8CORE-8024 Fix order of decoupled menu items (#919)
- D8CORE-8025 fixed tabing order and spacing on the header and utility nav (#920)
- Opportunities header items changes for alignment when no icon (#918)
- Expose entity ids in graphql to allow for view filtering'
- Utility navigation styles (#911)
- FEATURE: Opportunities content type enhanced with node display, views and filterable views. (#883)
- Updated edit form for Site Header Options (#916)
- D8CORE-7924 Add header utility links to site settings (#900)
- Remove unwanted fields from search indexing displays
- Updated decoupled menu to correctly display sub menu items
- Fixed full width basic page title position (#891)
- Update trash module config

11.6.2
-------------------------------------------------------------------------------
- Fixed logic error in main menu when home page is a node path.

11.6.1
-------------------------------------------------------------------------------
- Improve reliability of acceptance tests.

11.6.0
-------------------------------------------------------------------------------
- D8CORE-7292 - Updated the help pages. (#864)
- Traverse entire main menu to add appropriate unpublished indicators
- D8CORE-7835 Fix accordion expand/collapse all behavior to not behave like a toggle
- Update field Validation plugins to new constraints (#879)
- Modify field validation on social link field to improve error display.
- Changing the color of headings in wysiwyg for Minimal subtheme. (#872)
- Allow unpublishing of taxonomy terms (#874)
- Change Character Limit for Accordion (#875)
- Added stage file proxy for dev, stage, and local
- Implement shield on dev and stage (#873)
- D8CORE-7737 D8CORE-7738 D8CORE-7824 Install state changes (#871)
- Configure trash module with necessary test changes (#852)
- reorganized the opportunity node page (#833)
- fixed the text color in the more publications button (#870)

11.5.3
-------------------------------------------------------------------------------
- Added site manager permission to grant site reviewer role.

11.5.2
-------------------------------------------------------------------------------
- Removed non-existent permissions

11.5.1
-------------------------------------------------------------------------------
- D8CORE 7753 refactor accordion paragraph to use button and div elements (#863)
- Fix typo in lockup config page settings. (#862)
- Self-Service Enhanced Search (#861)
- Content Management pages for person, event and news (#858)
- Site Reviewer Role (#855)
- added net to the local footer social link validation (#859)
- updated user creation mail (#856)
- h1 on Homepage (#847)
- added help text and additional icons to social links in footer. (#846)
- Revert "Add and configure trash module for soft deleteing content (#835)" (#851)
- Update tests to work correctly with trash module (#850)
- removed max-width on intro text and drop cap text (#843)
- fixed bad link, updated text (#844)
- removed wysiwyg p line length (#842)
- Add and configure trash module for soft deleteing content (#835)
- removed the medium and small quote (#840)
- Updated editora11y module config (#841)
- Fix tests with profile helper module dev (#839)
- Remove obsolete module block_content_permissions (#838)
- Drupal 11.4 update
- Change to the Quote style in the wysiwyg
- Fixup citation entity config export
- Updated environment indicator settings after update
- Update linkit module (#834)
- add gutters to accordions on full width
- Adjust skip secondary nav anchor link
- allow all language options in ckeditor
- Update ultimate cron config after module update (#832)
- Updated config from db update

11.5.0
-------------------------------------------------------------------------------
- Updated metatag module config
- Exposed opportunity in graphql
- D8CORE-7194 Embed codes with captions respect 100% widths on iframes
- D8CORE-6644 Omit default favicons if one is uploaded in the theme settings
- D8CORE-5828 If home page starts with a wysiwyg, add some space at the top
- Added aria label to masthead section
- D8CORE-6821 Adjust skip to main content location
- Move back-to-top inside the <main> element
- D8CORE-7434 D8CORE-7435 D8CORE-7436 | Opportunity full content layout and configure card and list display (#813)
- D8CORE-7578 Adjust person display for lists and improve resolution (#828)
- added the global footer to minimal theme in dark with no logo (#820)
- Added FAQ Accordion List paragraph type based on CAW (#827)
- Added modal colorbox image display choices in the wysiwyg (#826)

11.4.5
-------------------------------------------------------------------------------
- Remove edit links in views (#821)
- removed decanter link and replaced with identity guide (#822)
- D8CORE-7517 | update event subtitle heading (#816)
- adding a few additional "Site Type" options

11.4.4
-------------------------------------------------------------------------------
- Updated image_effects module for compatibility with imagemagic 4.0.0.

11.4.3
-------------------------------------------------------------------------------
- Fixed basic page cards when the page has a "page title banner" image.

11.4.2
-------------------------------------------------------------------------------
- Adjusted codeception test for cache issue.

11.4.1
-------------------------------------------------------------------------------
- Added "Site Type" field to site information config page.

11.4.0
-------------------------------------------------------------------------------
- Enabled internal link force relative option
- D8CORE-7424 Added various HTML attributes to the WSYIWYG allowed list (#799)
- Opportunities Content type with small amount of styles (#801)
- Updated decoupled menu and algolia search components
- D8CORE-7455 Algolia Search: Decode html entities before stripping the html
- D8CORE-7422 Write test for basic page list paragraph display sorts (#798)
- D8CORE-7400 Remove alt attribute on news card images
- D8CORE-7418 Require course link url field
- D8CORE-7429 Display event subheadline as normal text instead of h2
- D8CORE-7425 Display dek and date field on news cards
- Update to drupal 10.3.0 (#794)
- Updated permission for config pages and decoupled user role
- Enable basic auth module and remove permissions for graphql
- D8CORE-7413 Enabled search api processor to add spaces between html tags (#792)
- Different sorting option for Basic Page lists (#791)

11.3.8
-------------------------------------------------------------------------------

- Updated stanford_samlauth.settings timeout.

11.3.7
-------------------------------------------------------------------------------
- Improve decoupled menu by using js data on the page instead of json api
- D8CORE-7362 Add necessary permission for site embedder role (#786)
- Fixed publication url rabbit hole
- Fix lockup on very small screen size (#785)
- Added noscript on algolia search results page
- D8CORE-7360 Adjust Person  node detail page heading structure for "Links" field

11.3.6
-------------------------------------------------------------------------------
- D8CORE-000 Update Past Event List

11.3.5
-------------------------------------------------------------------------------
- Disabled link trimming on content type displays and view settings.

11.3.4
-------------------------------------------------------------------------------
- Index algolia items only during cron
- Added event image to algolia index data
- D8CORE-7295 D8CORE-7301 Enable rabbit hole for publications content type

11.3.3
-------------------------------------------------------------------------------
- D8CORE-7341 Add h2 headings to courses quarter term pages

11.3.2
-------------------------------------------------------------------------------
- D8CORE-7341 Add h2 headings to past events and courses term pages

11.3.1
-------------------------------------------------------------------------------
- Fix images and oembed videos to be lazy loading

11.3.0
-------------------------------------------------------------------------------
- Add taxonomy terms to algolia search indexing
- D8CORE-7333 Change paragraph behaviors for teaser and lists (#774)
- Add role evaluation choice to saml config page
- D8CORE-7307 Remove anonymous access to /patterns or /admin/patterns page
- added test for stacking site_embedder role (#773)
- D8CORE-7331 Use aria-labelledby on the submenu buttons in the decoupled menu
- D8CORE-7300 Add Algolia checkbox to allow indexing separate from search results
- D8CORE-7212 Use h3 header for cards in teasers when appropriate (#765)
- D8CORE-7207 Add Page Title Banner Paragraph (#754)
- D8CORE-7211 Header behaviors for card and banners (#763)
- added pager for events and publication graphql views

11.2.1
-------------------------------------------------------------------------------
- Provide items per page for graphql views
- Expose event image via graphql
- Added external image url for events content from Localist

11.2.1
-------------------------------------------------------------------------------
- Fixed logger syntax during site install.

11.2.0
-------------------------------------------------------------------------------
- Removed decanter from stanford_basic in favor of jumpstart_ui templates
- D8CORE-7125 Use field_label module to choose which heading element for field labels (#761)
- D8CORE-6982 Add validation to publication DOI fields to avoid full urls
- D8CORE-7203 Some improvements to metatags on some content types
- Add empty alt text to logo in policy print page
- D8CORE-7088 Replace policy print page h2 with h1 tag
- Adjust allowed menus in layout builder restrictions
- D8CORE-7132 Add policy content types to teasser paragraph field
- D8CORE-7255 exclude lazy load oembed links from external links (#760)
- D8CORE-7215 Test to Display the topic menu label on list pages (#758)
- Added "fields" to page cache query ignore for jsonapi
- D8CORE-7111 Add local footer social icons for mastodon and google scholar (#756)
- Increase jsonapi page limit to 500 for nodes
- D8CORE-7205 Trim all html before sending index data to Algolia
- Replaced transliterate_filenames module functionality
- Add and configure graphql compose module (#751)
- Drupal 11.2.0 upgrade (#752)

11.1.0
-------------------------------------------------------------------------------
- D8CORE-7096 Update algolia search results styles and structure (#747)
- D8CORE-7074 Implement Search API Algolia (#743)
- Overrode the colorbox formatter template to remove aria-label (#746)
- Update alert styles (#744)
- reduced padding on filterby menu (#728)

11.0.8
-------------------------------------------------------------------------------
- D8CORE-7066 Adjust site contact fields & language (#741)
- Update contact field labels
- Adjusted access denied message
- Added the anchor for contact details on site settings

11.0.7
-------------------------------------------------------------------------------
- Invalidate cache tag when saving site contact details
- Allow figure and figcaption in embeddables

11.0.6
-------------------------------------------------------------------------------
- Fixed event day display with timezones.

11.0.4
-------------------------------------------------------------------------------
- D8CORE-7051 Use display field copy instead of token fields

11.0.3
-------------------------------------------------------------------------------
- Next site settings and config ignores (#735)
- D8CORE-7040 Fix source ending tags

11.0.2
-------------------------------------------------------------------------------
- Fix acceptance tests.

11.0.1
-------------------------------------------------------------------------------
- Fix site setting redirect logic

11.0.0
-------------------------------------------------------------------------------
- Use h2 heading for global message
- updated to newest decanter (#730)
- Update config ignore settings for latest module (#729)
- Update local footer config userguide links (#727)
- Added and configured autoprefixer for css compiler
- Updated search api config
- Fixed related policies to avoid self referencing
- SDSS-1007: Add support for global footer variant. (#724)
- Added su-masthead-inner class to masthead <section>. (#725)
- updates for new Decanter and updating webpack (#710)
- D8CORE-6951  D10 Clean up admin toolbar (#723)
- changed to list style none (#719)
- Additional edits to the editing buttons (#722)
- Display field copy released a D10 version
- Lifecycle management contact fields
- fixes to local task tabs (#720)
- D8CORE-6977 Switch to use CSHS instead of simple heiracry select (#721)
- D8CORE-6984 include policy content in sitemap
- D8CORE-3718 Minor a11y issues for decoupled main menu
- Updated user mail attribute value for samlauth
- Drupal 10 Config & test updates (#705)
- D10 Install

10.1.1
-------------------------------------------------------------------------------
- Update samlauth settings when a role is created or deleted

10.1.0
-------------------------------------------------------------------------------
- Use components field instead of layout builder for list pages (#709)
- updated permissions for contributors and site editors (#690)
- Update bad user guide links in help text (#694)
- Fixed styles for login page when on intranets
- changed the non discrimination link (#707)
- D8CORE-6842 Added and configured stanford_samlauth (#701)
- D8CORE-6844 Fixup mobile menu at medium breakpoint (#703)
- Update localist importer to use the localist json data parser
- Updating to the new font through a Decanter update (#695)
- Added and configured Oembed lazyload for video media
- D8CORE-4495 Update past events text on node view
- Updated publication importer for layout paragraphs instead of react paragraphs


10.0.4
-------------------------------------------------------------------------------
- Update hook to update field storage definitions.

10.0.3
-------------------------------------------------------------------------------
- Update decoupled menu to recognize "Expanded" menu setting
- D8CORE-6816 Restored permissions to run importers for site managers
- Add missing chosen library
- Updated google tag settings

10.0.2
-------------------------------------------------------------------------------
- Added to the update hook to handle layout builder menu blocks when updating menu links.
- Added user json api endpoint.

10.0.1
--------------------------------------------------------------------------------
- add ptype classes just in case
- Remove unwanted paragraph types on publication field
- Add new layout paragraphs styles class

10.0.0
--------------------------------------------------------------------------------

- Updating to new decanter version (#682)
- CAP-67 Import profile phone number to the non-mobile phone field
- D8CORE-4539 Removed "Role" attribute on figure element
- D8CORE-6760 | Update ckeditor5 styles (#679)
- D8CORE-6629 use list elements on search result page
- D8CORE-6628 Hide `li` element for mobile search field when on desktop
- D8CORE-6368 Use list elements for related policy display
- D8CORE-5950 Fixed aspect ratio of youtube videos on event pages
- D8CORE-6633 Add skip link anchor to the search page (#681)
- D8CORE-6339 Added main content anchor link destination
- Update banner aspect ratio for small breakpoint (#680)
- D8CORE-6695, 6694 Updated spacer paragraph with optional sizes (#677)
- Fixed typo in "Experimental"
- D8CORE-6770 Change lables from "Components" to "Paragraphs"
- Added "Admin notes" to the site settings config page
- D8CORE-6457 D8CORE-6476 D8CORE-6477 Tweaks to policy content fields
- Added undo and redo buttons to ckeditor
- Move help section to be below brand bar in header (#674)
- Revert "changing past events text (#669)" (#673)
- changing past events text (#669)
- D8CORE-5407 | @jdwjdwjdw | A11y: Update lockup cell2 max-width, line3 line-height (#672)
- Provide a new replacement menu with a decoupled main menu (#663)
- D8CORE-6416 Update google analytics tracking for stanford_basic theme
- D8CORE-2622, D8CORE-4494 | Move brand bar and skip-links into header landmark banner (#665)
- D8CORE-6654 | Update stanford_basic package-lock (#667)
- Added tiny base64 blur image to json api data
- changing hover on print icon for policy CT (#661)
- Updated jsonapi endpoints (#664)
- Migrate everything to layout paragraphs and upgrade all modules/themes (#654)


9.2.8
--------------------------------------------------------------------------------
- Don't replace attributes on menu link items.

9.2.7
--------------------------------------------------------------------------------
- Moved the help region below the brand bar.

9.2.6
--------------------------------------------------------------------------------
- Exported configs after db updates
- D8CORE-6416 Update google analytics tracking for stanford_basic theme
- Added better tag and release action
- Fix policy typo (#662)
- D8CORE-2622, D8CORE-4494 Move brand bar and skip-links into header landmark banner (#665)
- D8CORE-6654 Update stanford_basic package-lock (#667)
- changing hover on print icon for policy CT (#661)
- Updated permissions to allow site managers create media taxonomy

9.2.5
--------------------------------------------------------------------------------
- Replace log entity type and remove ECK (#656)
- Enabled empty_fields module
- DEVOPS-000: SMRT quotes R dumb (#655)

9.2.4
--------------------------------------------------------------------------------
_Release Date: 2022-12-13_
- Added missing drupal/jsonapi_hypermedia module
- Fixed related policies display

9.2.3
--------------------------------------------------------------------------------
_Release Date: 2022-12-03_
- Hotfix. Fixup composer.json

9.2.2
--------------------------------------------------------------------------------
_Release Date: 2022-12-02_
- Hotfix. Remove memcache

9.2.1
--------------------------------------------------------------------------------
_Release Date: 2022-11-30_
- D8CORE-6424 Hide legacy importer fields on importer form
- D8CORE-6338 updated help text on policy changelog fields
- D8CORE-6422 Allow news to hide social share icons
- Moved the authority field. (#647)
- Improved tests for configuration ignore
- Fix preprocess_breadcrumbs to prevent failure with drush
- Add and enable memcache for dev, stage, and prod (#645) (remove?)
- D8CORE-2932 and Fixed extra spacing on people list items. (#641)
- adding summary into the related policy cards (#640)
- Display policy change log title in the lists (#642)
- Added and configured "Page Cache Query Ignore" module

9.2.0
--------------------------------------------------------------------------------
_Release Date: 2022-10-25_

- D8CORE-6347 Show body summary and add help text
- D8CORE-6346 Reorder form fields and add help text
- Added and adjusted printable view mode for policies
- Prepend "Canceled" to canceled events
- Corrected courses migration (#638)
- moved the back and forward button for mobile (#636)
- Moved modules into consolidated repo location for stanford_profile_helper (#637)
- Added update hook to make deployment smoother
- unique ids for prev/next buttons (#635)
- fix to the policy related cards for mobile (#634)
- adding styling for change log block anywhere (#633)
- D8CORE-6325 Set the active item on book side navigation (#632)
- Added additional contact information field for events (#631)
- layout and style set up for Policy (#628)
- Added a toggle in the theme to turn off the external links (#623)
- adding the logo for the print function on policy (#625)
- Added Fast 404 module (#630)
- D8CORE-6315 Remove duplicate "All" publication menu link
- Apply chosen to related policy field
- D8CORE-6312 Fix node title not reflecting the changes (#629)
- D8CORE-5250 Add "Last Updated" to search results items (#619)
- Modify directory permissions when copying the file during install (#626)
- Added view to display policy child pages (#624)
- D8CORE-6288 Policy content type (#617)
- D8CORE-6247 Add "Code" to WYSIWYG Style dropdown
- D8CORE-6242 D8CORE-4977 D8CORE-6055 Improve people lists and add pronoun field (#615)
- Disable confirm-leave js on CI environments
- fixing float with a  clear (#614)
- Sjpw images in cards at all breakpoint (#610)
- D8CORE-6235 Fix "Save and Import" on importer forms. (#613)
- D8CORE-6058 Adjust, improve, and add metatags for content (#608)
- D8CORE-6217 Allow configuring maximum main menu depth (#611)
- D8CORE-5825 Add taxonomy field to media types for categorization (#609)
- fix to the transparent localist event link (#612)
- D8CORE-6224 Added localist bookmark url for importer (#607)
- Added journal publisher field, updated publisher label. (#602)
- D8CORE-5656 D8CORE-6215 D8CORE-6048 Adjustments to people node form and views (#606)

9.1.3
--------------------------------------------------------------------------------
_Release Date: 2022-08-22_

- Fixed courses field widget with view query parameter.

9.1.2
--------------------------------------------------------------------------------
_Release Date: 2022-08-15_

- D8CORE-6219 Adjust help text and remove aria label help text
- D8CORE-6168 Default to 12 column widths on paragraph row items

9.1.1
--------------------------------------------------------------------------------
_Release Date: 2022-08-10_

- Fixed some styles for stretched link cards and colors.

9.1.0
--------------------------------------------------------------------------------
_Release Date: 2022-08-09_

- CAWD9-136 Corrected hero behavior for composer autoload issue
- Updated field validation for google analytics and allow multiple property ids (#600)
- Modify json api endpionts and add nextjs consumer support (#599)


9.0.0
--------------------------------------------------------------------------------
_Release Date: 2022-08-03_

- CAWD9-136 Added centered option for banner paragraph
- CAWD9-134 Card background color options
- CAWD9-135 Slight image zoom on hover for cards and news items
- Add some margin to the page top of sweeteners, improve comparison tool a11y (#91)
- Wait 1 second for ckeditor click events
- D8CORE-6006 Disable link attributes module (#597)
- Improve person importer url fetching with some error handeling
- Add functional tests for wysiwyg button focus (#593)
- Validate menu items for local absoluate urls (#594)
- Update StanfordTextEditorTest unit test(#595)
- D8CORE-5867 Simplify and unify rabbit hole message and action (#592)
- D8CORE-5975 Allow resetting taxonomy term order to alphabetical with the button (#591)
- Updated field encrypt module to version 3.0.0
- Updated configs for latest core and contrib modules
- Hide "Sticky" and "Promote" fields on node form
- Fix duplicates in course lists
- D8CORE-6035 Show image title field when uploading in media library.
- Ensure events importer widget works when the API is empty
- Removed entity_print from composer.json (#589)
- Adjust and update tests
- D8CORE-5684: Underline buttons on the events mini calendar. (#586)
- Updated config from search_api module
- Added additional html elements to embeddables allow list (#584)
- fix up to alignment. (#569)
- D8CORE-6003 Save terms in the order they were chosen (#583)
- D8CORE-6005 Allow Span tags in the wysiwyg
- D8CORE-5128 Enable embed code validators (#579)
- Refactored and improved codeception tests.
- fixed composer namespace to lowercase
- Removed fzaninotto/faker workaround in CI tests
- D8CORE-5948: removing the li from the ch line limit (#578)
- D8CORE-5862: Removed obsolete checkbox from theme settings (#575)
- Fix acceptance tests (#86)
- Fixed cirlceci tasks
- D8CORE-4972 Provide aria-label input for links on paragraphs (#573)
- removed unwanted composer files
- Updated drupal core 9.4
- Improve event sponsor field update hook (#574)
- D8CORE-3558 Fix error when the access token expires (#566)
- Move some CircleCi to GH Actions (#568)
- D8CORE-5860 Fix intranet icons for paragraphs and media
- D8CORE-4780 Changed search page button text to "Search"
- Updated event sponsor field "Add More" button label (#570)
- fixing font sizes within tables (#564)
- D8CORE-5598 making margins even on OL and UL (#565)
- D8CORE-5886 Enable ajax on people lists
- Added and configured ckeditor_blockimagepaste to prevent inline base64 images
- D8CORE-4858 Allow hiding paragraph and custom empty results message (#563)
- D8CORE-5864: fixing the news alignment. (#559)
- D8CORE-5859: changes to the font sizes in courses (#562)
- synced fontawesome settings with stanford profile
- Adjusted VBO form for event date fields that are required
- D8CORE-4867 Publication lists on people pages (#561)
- D8CORe-5871 Change order of filter processing to fix <picture><source> tags
- D8CORE-5858 Add missing "All" courses menu item
- Locked citeprocphp to version 2.4.1, pre ext-intl requirement. (#560)
- D8CORE-5763 Updated default content (#558)
- D8CORE-5680 Switch list landing pages to nodes with layout builder settings (#552)
- Updated font awesome settings
- D8CORE-5773: Added edit buttons on courses list page (#555)
- Updated some codeception tests (#554)
- Updated composer dependencies
- fixup for 9.x
- Changed circleci automation tasks to 9.x branch
- D8CORE-1835: Added abbr buttons to ckeditor (#550)
- Disabled courses department importer
- D8CORE-2215: Let editors sort content by author (#551)
- D8CORE-5824: Added a second provider for Stanford University Library oEmbeds (#548)
- Updated circleci docker
- Updated submodules (#547)
- gitpod configuration
- Consolidate dependency modules into a mono-repository (#523)
- Change stanford_profile dependency for continued maintenance


8.x-4.2
--------------------------------------------------------------------------------
_Release Date: 2022-05-11_

- Restored custom caw event view.

8.x-4.1
--------------------------------------------------------------------------------
_Release Date: 2022-05-11_

- Updates from stanford_profile (#78)
- fixed tests
- Enabled aggregation for duplicates in course view
- Added courses department importer for long name population
- D8CORE-2331: Updated help on media caption field text (#542)
- Allow admins to change the home page via site settings (#540)
- D8CORE-5833: Fix for courses view to respect chosen limit in card grid list paragraph (#539)
- Updated layout builder logic

8.x-4.0
--------------------------------------------------------------------------------
_Release Date: 2022-05-03_

- Updates from stanford_profile 2022-05-03
- Updated configs and styles
- updated dev dependencies (#536)
- Added twitter card metadata for person content
- Several tweaks to the taxonomy display and fields. (#532)
- Update block.block.minimally_branded_subtheme_pagetitle.yml (#535)
- Added custom block and edit link on `/courses` page (#534)
- Adding a listy style to the taxonomy terms (#533)
- adding the grid col 3 for three across (#530)
- added <object> and <param> to allowed tags in embeddables (#529)
- D8CORE-5729 People term pages: display only child terms groupings (#526)
- D8CORE-5187 Courses and Importer(#500)
- localist terms (#522)
- Updated circle ci steps
- Fixed book menu active trail
- D8CORE-5611 Allow multiple basic page types and change widget
- D8CORE-5696 Only display location address once (#520)
- D8CORE-5629 Adjust profile link url for stanford only profiles (#521)
- D8CORE-4118 Remove layout builder settings on other display modes (#519)
- D8CORE-4128 Change views to HTML lists (#518)
- Enabled transliterate_filenames from stanford_media
- D8CORE-3975 Created shared tags vocabulary and fields (#511)
- D8CORE-5666 Enabled and configured responsive_tables_filter module (#515)
- Dont trim the url on even cards
- Updated link_title_formatter module
- Updated domain_301_redirect version

8.x-3.2
--------------------------------------------------------------------------------
_Release Date: 2022-04-13_

- Fixed subsite menu expanded.

8.x-3.1
--------------------------------------------------------------------------------
_Release Date: 2022-03-24_

- Adjusted subsite caches
- D8CORE-5172: Updated references to localist and events-legacy urls
- DO not require lockup option select, prevent requiring lockup fields

8.x-3.0
--------------------------------------------------------------------------------
_Release Date: 2022-03-18_

- Fixed up config
- Updated circleci branches
- switch master branch to main
- Configure layout builder restrictions consistently (#509)
- Enable minimally branded theme for easier switching (#508)
- adjusted VBO dependency to inherit from stanford_actions
- Updated google analytics to latest 4.0 version
- D8CORE-3345 Updated path auto pattern for events, news, and people (#505)
- Added jsonapi_extras and disable write access
- D8CORE-4704 Fix person list to show nested content (#506)
- D8CORE-4526 Adjust full width layout for page title position (#497)
- D8CORE-5583 enabled views_custom_cache_tag module
- Process Localist html to fix <img> tag styles to attributes (#504)
- Removed scheduler from media and taxonomy terms
- conditional fields (#503)
- Updates from stanford_profile 2022-03-09
- Added permission for scheduler
- Added and enabled webp for performance improvement
- Modified the revision test to have a dynamic page title.
- Enabled pdb_react module.
- Added minimally branded subtheme (#492)
- D8CORE-5180 D8CORE-5227 Remove alt text on people images (#498)
- D8CORE-4713 Added id attribute for several wysiwyg tags (#496)
- D8CORE-4974 Added a third content block for the local footer (#491)
- BOT-8: Adjusted file upload access test for Intranet and allow_file_uploads. (#493)
- Updated config and tests for smartdate module update (#494)
- D8CORE-5278 Added scheduler module and configured for all content types (#486)
- preg_replace of null is deprecated in php 8, use strings (#490)
- Fix pathauto parent path generation (#489)
- Updated text on "Load More" buttons to be more descriptive (#483)


8.x-2.1
--------------------------------------------------------------------------------
_Release Date: 2022-02-08_

- Increase height of benefits comparison tool
- Updates from stanford_profile 2022-02-06
- Improved subsite cache mechanism for the lockup block
- Improved cache tags and context for the subsite branding block
- Allow event type to be changed
- Adjust events list view to have multiple display methods
- Adjust sweeteners and event series path auto pattern
- Updates from stanford_profile (#60)
- Fixed the visibility conditions for the search block (#482)
- D8CORE-5398 Rename Legacy events importer field (#481)
- Added administrative file list and delete actions (#480)
- Bugherd Minor Fixes
- Added permissions for CSV importer
- D8CORE-5221 D8CORE-4857 D8CORE-3517 Small adjustments to configs and content. (#476)
- Add more steps to the site search disable tests (#478)
- D8CORE-5193 Configure localist importer to forget about old events (#475)
- Accessibility Improvements
- Accessibility fixes for the comparison tool
- Added career celebrations importer
- Move news and events lists under /engage (#50)
- search block visibility
- Career Celebrations CSV Importer
- Added localist url to external source field (#471)
- Adjust localist end dates for Smart Date "All Day" (#474)
- CAW21-114 CAW21-115 Add permissions for new taxonomy
- CAW21-114 CAW21-115 Event Series and Basic page fields and view filters.
- Updated configs and added layout_paragraphs patch
- Added checkbox to hide site search in site settings config page (#472)
- D8CORE-5183: changes to external links config to skip localist (#473)
- D8CORE-5119: added help text for the localist import field. (#470)
- updates from stanford_profile (#47)
- clean config export
- Upgrade drupal core to 9.3.0 with config updates (#469)
- Hyvor Talk Commenting block (#46)
- Caw21-113: updates to the career celebrations cards (#45)
- Adjust book outline routes for better access and labels
- Disallow other content types from subsite
- fixed permissions and added job description library redirect
- Updates from stanford_profile (#44)
- Adjust events test to pass
- D8CORE-4521 Localist Events Importer (#463)
- Change profile helper module weight for priority
- D8CORE-4677 Use an access token to fetch stanford-only profile images from CAP (#467)
- Bugherd 24 Adjust chosen element widths
- updated benefits view
- Bugherd 28 Uncheck all options if the user hits the back button
- Bugherd 29 & 25 Benefits comparision tweaks
- D8CORE-4860 Wrap publication importer body text in <p> (#466)
- D8CORE-4996 Remove taxonomy term on basic page card and list displays (#465)
- Merge pull request #36 from SU-SWS/CAW21-106
- CAW21-106: adjustments to the h2, and search for the sweeteners.
- CAW21-106 Created side by side sweetener list with filter on the left
- D8CORE-4246 Add fontawesome module for wysiwyg icon support (#464)
- D8CORE-4876 Enable ajax on publication list view
- D8CORE-4824 Disable accordion on event series
- D8CORE-4878: Added configs for oEmbed Providers module (#462)
- D8CORE-4871: adding a class to the table element and the aside element (#460)
- Bugherd 18: Move manager toolkit to a subsite
- moved theme styles to the helper module for use on the admin pages
- Bugherd 22: Fix card display for events and news
- fixup the search indexing display mode
- Bugherd-14: Display news images in list paragraphs
- CAW21-101 One time edit link for career celebrations (#28)
- CAW21-111 Added text to top of compare table
- Set default image for career celebrations
- Fix up styling and improve careers view (#35)
- Add table headers in the comparison table (#34)
- Refactored and moved templates and benefits javascript for improved performance
- CAW21-108 Remove permissions for book module (#33)
- CAW21-86: Setting up the benefits node page.
- Fixed list paragraph not saving
- CAW21-110: updating the disabled styles (#31)
- Caw21-88: Styling updates to the comparison pages (#29)
- Updates from stanford_profile (#30)
- disable intranet tests
- D8CORE-4816 Add configurable allowed tags for unstructured embed (#461)
- Added publications help text
- Index intranet content (#458)
- adjusted publication importer label
- CAW21-87 Build benefits comparison tool (#26)
- adjusted chosen settings
- CAW21-107: moving the display of the cards (#27)
- Add citation to clonable entities
- tweaks to publication csv importer for easier data
- Added site manager permission to import publications
- CAW21-80 Career Celebrations styles
- BUGHERD-6 Enable limited html for card paragraph
- Adjusted the benefits importer process plugin
- Stanford Profile Updates 2021 09 28 (#25)
- Enabled localist embed validation
- Exported config after database updates with latest contrib
- D8CORE-3749 Publication CSV importer
- D8CORE-4693 Filter events by the second instead of the day (#457)
- D8CORE-4759 add specific view mode for search indexing for better control (#454)
- D8CORE-4096 Updated help section text (#455)
- Fixed uneditable tables in they wysiwygs
- corrected layout styles to match the old react paragraphs styles
- CAW21-85 Benefits content type
- D8CORE-3026 added and configured stanford_actions (#453)
- Added layout builder role (#451)
- Updates from stanford_profile 2021-09-15
- Configure the new media embeddable validator (#450)
- D8CORE-4534: adding a skip anchor block to the filtered pub page (#437)
- D8CORE-4534: adding a skip anchor block to the filtered pub page (#437)
- D8CORE-4749 Add and configure views bulk edit (#449)
- Update from stanford_profile (#22)
- Updated layout paragraph settings
- removed patches no longer needed
- Padding adjustment for paragraphs in layouts
- Update layout paragraphs patch
- Changed layout paragraphs patch
- Updates from stanford_profile (#19)
- Create FAQ paragraph with accordion lists (#14)
- CAW21-47 Add FontAwesome module for icons support in cards (#13)
- added another patch for layout paragraphs
- D8CORE-4643 Swapped out the "menu block" block with a regular "menu" block (#446)
- CAW21-38 Implement layout paragraphs to replace react paragraphs on basic pages. (#10)
- Adjusted media filtering to allow filter on image alt text
- Added media category for easily filtering images (#11)
- Added and configured permissions for limited HTML format
- CAW21-77 Styling for sweeteners node page
- D8CORE-4653 Add editoria11y module with permissions for contributors (#445)
- CAW21-78 Style Sweeteners list and filter view (#9)
- added cache rebuild
- D8CORE-4681 Enabled rabbit hole taxonomy support (#443)
- D8CORE-4350 Sort publications by month and day along with year (#444)
- CAW21-82 Build accordion paragraph component (#440)
- D8CORE-2277: updated fields help text (#441)
- CAW21-79 Added career celebrations content type (#8)
- D8CORE-2278: Tweaks to Event Series help text (#442)
- CAW21-76 Build sweetener content type and views (#7)
- D8CORE-4668 Allow new google analytics account id format `G-` (#439)
- Updates from stanford_profile 2021-07-21
- Adjusted mathjax module CDN url
- D8CORE-2594 Allow menu placement under unpublished pages (#435)
- D8CORE-4497 Replaced <h3> with <p> in views no results text
- D8CORE-4235 Require alt text on gallery images (#433)
- D8CORE-4504 Added mathjax for latex formula support (#434)
- D8CORE-4194 Add url text for the link on media w caption paragraph (#423)
- Added and enabled the PDB module (#432)
- D8CORE-4378: adding the skip to main content on these list page layouts that were missing (#431)
- CAW21-35 Enable and configure book module for subsites (#3)
- Corrected the events schedule display settings for the pattern refactor
- Exported configs after Drupal 9.2.0 upgrade (#429)
- Corrected acceptance tests with the latest dependency updates (#427)
- D8CORE-4090 D8CORE-2888 D8CORE-4126: accessbility changes to the news modules. (#425)

8.x-2.0
--------------------------------------------------------------------------------
_Release Date: 2021-06-08_

- Initial release cut from stanford_profile
