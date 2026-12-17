# Alt SEO

> Easy SEO for your Statamic sites

## Features

- General sitewide SEO tags
- Page specific SEO tags
- Title, Description, Social Title, Social Description and Social Image


## How to Installation

You can search for this addon in the `Tools > Addons` section of the Statamic control panel and click **install**, or run the following command from your project root:

``` bash
composer require alt-design/alt-seo
```

In layout.antlers.html remove your `<title>` and SEO tags and replace with

``` bash
{{ alt_seo:meta }}
```

You can also just use the following to output the title if you prefer

``` bash
{{ alt_seo:title }}
```

## What actually happens

The addon will look for data in the following order:

- Page specific SEO tags
- General sitewide SEO tags
- Defaults back to Site Name

With no title set anywhere, the title is the page title followed by the site name ("Contact us | Example Site"), and the site name is left off when the page title already contains it. With no social title set on the page or sitewide, the social title is the same as the page's SEO title.

For General/Site Wide SEO Tags Select Alt SEO from Alt Tools → SEO in the CP where you can set a general SEO Title and Description for the site. In the Social tab you can set the Title, Description and Image for Facebook and Twitter.

For Page Specific SEO Tags go to Collections > Pages > select your page and in the Alt SEO Tab you can set Title, Description, Social Title, Social Description and Social Image to override the general settings on that page.

You can use variables such as {title} | {site_name}

App name and url are taken from .env file so ensure this data is correct. Images must be stored in assets container.

## Where the settings are stored

On Statamic 6 the sitewide settings are Statamic addon settings, so they live wherever the site keeps those:

- `resources/addons/alt-seo.yaml` by default. Commit this file. On a zero-downtime deployment the folder is part of each release, so a change saved in the control panel on the server is lost at the next deploy unless it is committed or the folder is shared between releases.
- The `addon_settings` table when [statamic/eloquent-driver](https://github.com/statamic/eloquent-driver) has `addon_settings.driver` set to `eloquent`.

On Statamic 4 and 5 they stay in `content/alt-seo/settings.yaml`, as before.

### Updating a Statamic 6 site from 1.6 or earlier

Nothing has to be done for the site to keep working: until the site has addon settings of its own, the addon reads the old `content/alt-seo/settings.yaml`.

1. `composer update alt-design/alt-seo` copies `content/alt-seo/settings.yaml` to `resources/addons/alt-seo.yaml`. Commit the new file. The old file is left where it is and can be deleted once you are happy. (`composer install` does not run the copy; saving the settings once in the control panel does the same job.)
2. If the site keeps addon settings in the database, deploy and run `php please eloquent:import-addon-settings` once. It replaces what is in the database with what is in `resources/addons`, so do not run it again after settings have been changed in the control panel.

Text is stored exactly as typed. Statamic reads addon settings as Antlers when saving, so a value with an unfinished `{{` is rejected with a message on the field.

## Advanced usage

### Overriding Meta Fields

All fields handled by the addon are wrapped so that that they can be overridden in your templates.

Let's say, for example, you had a product page that you wanted to change the meta title structure from default, this can be achieved in your template using the {{ section }} tag

Simply add something along the line of this in your template and the appropriate meta field will get overridden:
``` bash
{{ section:alt_seo_title }}Awesome SEO title goes here!!!{{ /section:alt_seo_title }}
```

Note : Only the data sections of the meta fields are tagged so don't use full tags as that will cause some funky HTML

The fields that can be overridden as list here :

- alt_seo_title
- alt_seo_canonical
- alt_seo_description
- alt_seo_robots
- alt_seo_og_url
- alt_seo_og_type
- alt_seo_og_site_name
- alt_seo_og_title
- alt_seo_og_description
- alt_seo_og_image
- alt_seo_twitter_card
- alt_seo_twitter_domain
- alt_seo_twitter_url
- alt_seo_twitter_title
- alt_seo_twitter_description
- alt_seo_twitter_image

### Custom Schema Markup
If you'd like to enable custom schema markup as an option, just add the ```.env``` var of

```ALT_SEO_ENABLE_SCHEMA=true```

Then you can use the tag

```{{ alt_seo:schema }}```

### Canonical URL Query Strings
When an entry has no Canonical URL set, the canonical, `og:url` and `twitter:url` fall back to the current URL with its query string removed, so tracking parameters such as `utm_source` are left out. By default `page` is kept, so paginated listings point at themselves.

To keep other query strings, publish the config with `php artisan vendor:publish --tag=alt-seo-config` and add them to `alt_seo_canonical_allowed_query_strings` in `config/alt-seo.php`. Set it to an empty array to remove every query string.

### Collection-level Blueprint Overrides
Collection-level Blueprints introduce another layer of complexity with Addons, therefore we have made the decision to not support them by default. Setting an override at collection level (for example default field values) will have no effect.

To support maximum flexibility, you may set `ALT_SEO_SUPPORT_COLLECTION_BLUEPRINTS=true` in your `.env` file to support collection-level overrides. However, subsequent changes made to either the published base blueprint, or fields subsequently added or modified to the vendor base blueprint will not be present in collections where you have previously overriden Alt-SEO fields.

## Questions etc

Drop us a big shout-out if you have any questions, comments, or concerns. We're always looking to improve our addons, so if you have any feature requests, we'd love to hear them.

### Starter Kits
- [Alt Starter Kit](https://statamic.com/starter-kits/alt-design/alt-starter-kit) 

### Addons
- [Alt Cookies Addon](https://github.com/alt-design/Alt-Cookies-Addon)
- [Alt Redirect Addon](https://github.com/alt-design/Alt-Redirect-Addon)
- [Alt Akismet Addon](https://github.com/alt-design/Alt-Akismet-Addon)
- [Alt Inbound Addon](https://github.com/alt-design/Alt-Inbound-Addon)
- [Alt Sitemap Addon](https://github.com/alt-design/Alt-Sitemap-Addon)
- [Alt Password Protect Addon](https://github.com/alt-design/Alt-Password-Protect-Addon)
- [Alt Google 2FA Addon](https://github.com/alt-design/Alt-Google-2fa-Addon)

## Postcardware

Send us a postcard from your hometown if you like this addon. We love getting mail from other cool peeps!

Alt Design  
St Helens House  
Derby  
DE1 3EE  
UK   
