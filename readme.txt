=== SMSTunnel Notifications for Formidable Forms ===
Contributors: narcisbodea, nicunarcisbodea
Tags: sms, formidable, notifications, smstunnel, text messages
Requires at least: 5.0
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.3
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Send SMS notifications via SMSTunnel when Formidable Forms are submitted. App on Google Play.

== Description ==

**[Get the SMSTunnel app on Google Play](https://play.google.com/store/apps/details?id=io.smstunnel.app)**

SMSTunnel Notifications for Formidable Forms allows you to send SMS notifications when Formidable Forms are submitted. This plugin adds SMS actions to Formidable Forms, and they work with the free Formidable Forms plugin.

The texts are sent from your own Android phone and number. You link the phone to your site by QR code in the main SMSTunnel plugin, and you can remove that connection anytime from the SMSTunnel app.

**End-to-end encryption.** Turn it on in the SMSTunnel plugin and these texts are encrypted for your phone before they leave WordPress, so only your phone can read the words. After your phone sends it, a text travels over the mobile network like any other SMS.

**Features:**

* Send SMS notifications to administrators when forms are submitted
* Send autoresponder SMS to form submitters
* Support for multiple recipients
* Full field shortcode support for dynamic message content
* Easy configuration through Formidable Forms actions

**Requirements:**

* WordPress 5.0 or higher
* PHP 7.4 or higher
* Formidable Forms plugin
* SMSTunnel plugin (for sending SMS)

This is a third-party integration built by SMSTunnel.io. It is not affiliated with, endorsed by, or sponsored by Formidable Forms or its trademark owner.

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/smstunnel-notifications-for-formidable-forms` directory, or install the plugin through the WordPress plugins screen directly.
2. Activate the plugin through the 'Plugins' screen in WordPress.
3. Make sure Formidable Forms and SMSTunnel plugins are installed and activated.
4. Install the SMSTunnel app on your Android phone from Google Play (https://play.google.com/store/apps/details?id=io.smstunnel.app) and link it in SMSTunnel > Quick Setup.
5. Edit a form, open Settings > Actions & Notifications and add SMSTunnel SMS (a text to you) or SMSTunnel SMS (2) Autoresponder (a text to the person who filled in the form).

== External Services ==

This plugin relies on the SMSTunnel service to deliver SMS notifications. When a notification is triggered, the recipient phone number and the message content are transmitted to the SMSTunnel API, which forwards them to your own paired Android device for delivery.

This service is provided by SMSTunnel.io (NARBOWEB SRL):

* **Service**: SMSTunnel.io (NARBOWEB SRL)
* **Service URL**: https://smstunnel.io
* **When data is sent**: Only when a notification is triggered and you have enabled SMS notifications.
* **Data sent**: The recipient phone number, the SMS message content, and any field values you include in the SMS template.
* **Privacy Policy**: https://smstunnel.io/privacy
* **Terms of Service**: https://smstunnel.io/terms

This plugin is a third-party integration and is not affiliated with, endorsed by, or sponsored by Formidable Forms. "Formidable Forms" is a trademark of its owner.

== Changelog ==

= 1.0.3 =
* Fixed: The plugin's stylesheet changed the font of the fields of other Formidable Forms actions. It now styles only its own fields and loads only on the form screens.
* Fixed: The list of form fields under the message no longer shows the Submit button.
* Changed: The link in the "SMSTunnel plugin is not active" notice opens the SMSTunnel plugin page directly.

= 1.0.2 =
* Fixed: The SMS actions can be added with the free Formidable Forms plugin. Formidable Forms 6.31 and later showed an upgrade prompt for them instead.
* Fixed: [default-message] in the message is replaced with the submitted answers. Before, it was sent as written.
* Fixed: Deleting the plugin also deletes its SMS actions from your forms.

= 1.0.1 =
* Security: Validate recipient phone numbers (E.164) and reject premium-rate numbers before sending, to prevent SMS abuse via public form fields

= 1.0.0 =
* Initial release
