# CDNsun CDN for OpenCart

Free CDN extension for OpenCart using native Events with no core modifications.

The extension rewrites storefront static asset URLs so images, stylesheets,
JavaScript files, fonts, and other theme assets load through a configured CDN
Service Domain. It does not change OpenCart core files and does not require an
OCMOD XML modification or VQmod.

The installation ZIP includes a metadata-only `install.xml` descriptor for
OpenCart Marketplace package compatibility. It contains no file modification
operations.

## Compatibility

- OpenCart 3.x
- Tested with OpenCart 3.0.5.0
- HTTPS storefront and CDN Service Domain

OpenCart 4 uses a different extension structure and is not supported by this
package.

## Features

- Uses OpenCart's native Events system
- Rewrites local `image/` and `catalog/view/` asset URLs
- Supports `src`, `href`, `poster`, `srcset`, and common lazy-load attributes
- Supports inline CSS `url(...)` references
- Preserves navigation, form, canonical, and third-party URLs
- Accepts origin-relative and absolute storefront asset URLs
- Uses HTTPS for the CDN Service Domain
- Does not collect data or require CDN credentials
- Removes its event and stored settings when uninstalled

## Requirements

Before installing the extension:

1. Create or configure a CDN service.
2. Set the OpenCart storefront URL as its origin.
3. Make sure the CDN Service Domain serves the storefront assets over HTTPS.

## Installation

1. Download `cdnsun-cdn-opencart-3.ocmod.zip` from the latest GitHub release.
2. In OpenCart administration, open **Extensions > Installer**.
3. Click **Upload** and select the downloaded ZIP file.
4. Open **Extensions > Extensions** and select **Modules**.
5. Find **CDNsun CDN** and click **Install**.
6. Click **Edit**, enter the CDN Service Domain as a hostname without
   `https://` or a trailing slash, select **Enabled**, and save.

Example CDN Service Domain:

```text
example-cdn.example.com
```

For the complete illustrated setup, see the
[OpenCart CDN integration guide](https://cdnsun.com/knowledgebase/integrations/opencart-cdn-integration).

## What is rewritten

The extension processes rendered catalog views and rewrites local static asset
URLs beginning with:

```text
image/
catalog/view/
```

It handles standard asset attributes, common lazy-load attributes, `srcset`,
and inline CSS `url(...)` references. External URLs and storefront navigation
remain on their original domains.

## Limitations

- URLs generated dynamically by JavaScript after page rendering are not
  rewritten.
- JSON and API responses are not modified.
- The extension does not upload files to a CDN or purge CDN caches.
- Custom themes with proprietary asset attributes may require additional
  compatibility work.

## Uninstallation

Open **Extensions > Extensions > Modules** and uninstall **CDNsun CDN**. The
extension removes its registered event and saved configuration.

## Building the installation package

Requirements: Bash and `zip`.

```bash
./scripts/build.sh
```

The package is created at:

```text
dist/cdnsun-cdn-opencart-3.ocmod.zip
```

## Support and links

- [CDNsun](https://cdnsun.com)
- [OpenCart CDN integration guide](https://cdnsun.com/knowledgebase/integrations/opencart-cdn-integration)
- [GitHub issues](https://github.com/CDNsun/opencart-cdn-extension/issues)

## License

[MIT License](LICENSE)
