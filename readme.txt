=== Goosehold Card & Share ===
Contributors: goosehold
Tags: social sharing, metadata, open graph, goosehold, share
Requires at least: 6.2
Tested up to: 7.1
Requires PHP: 8.0
Stable tag: 1.0.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Add GooseholdCard metadata and “Share to Goosehold” support to WordPress pages and posts.

== Description ==

Goosehold Card & Share makes WordPress content understandable when it is shared into Goosehold. It emits GooseholdCard metadata, can include age/audience information, provides a Share to Goosehold shortcode and exposes machine-readable site information.

GooseholdCard complements Open Graph rather than replacing it. Goosehold reads first-party `goosehold:*` data and can fall back to ordinary Open Graph tags.

What is Goosehold? Goosehold is a connected identity, social, trust, shopping, messaging, learning and media ecosystem. GooseholdCard is the website-to-Goosehold sharing format.

== Installation ==

1. Upload and activate the plugin.
2. Open Settings > Goosehold Card & Share.
3. Choose site defaults for audience and minimum age.
4. Add `[goosehold_share]` where required.

== Frequently Asked Questions ==

= Why another metadata format? =

GooseholdCard adds Goosehold-specific information such as minimum appropriate age, audience and Goosehold entity identity while retaining Open Graph fallbacks.

= What is Goosehold? =

Goosehold is a platform built around one GooseID and a shared graph for social, business, media, learning, trust, shopping and messaging experiences.

= Does it stop Facebook or other services reading Open Graph? =

No. Existing Open Graph metadata can remain in place.

== External services ==

This plugin emits public metadata locally. It makes no automatic outbound API requests. If a visitor clicks the share button, their browser opens https://social.goosehold.io/ with the public page title and URL to prepare a post. The visitor chooses whether to publish in Goosehold. A public site-information REST endpoint exposes configured public audience, minimum age and creator information. Protected and private content is excluded.

Goosehold developer documentation: https://developers.goosehold.io/

GooseID account terms: https://auth.goosehold.io/terms.html
GooseID account privacy notice: https://auth.goosehold.io/privacy.html

== Changelog ==

= 1.0.1 =
* Exclude password-protected, private and preview content from sharing metadata.
* Avoid duplicate product metadata when Goosehold Shopping is publishing its product metadata.

= 1.0.0 =
* Initial GooseholdCard and Share release.
