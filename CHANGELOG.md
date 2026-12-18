# Changelog

## 1.4.0 – 2026-12-18

- Content blocks: the script and the styles of the blocks, `client()->contentBlockAssets()`
  (`ContentBlockAssets` model with the list of `ContentBlockAsset` files – `type`, `content`, `hash` – and the
  `etag`), which the site stores and serves from its own domain. The script runs without `eval()`. With the `etag`
  of the stored files, it gives `null` while they have not changed. The `ContentBlockAssetType` enum names the known
  types. The script takes the language of the page from the `data-language` attribute of the blocks, so one set of
  the files serves all the languages of the site.
- Client info (`iam`): the settings of the client, `ClientIam::$settings` (`ClientSettings` model with
  `contentLanguage`, `contentTopicTags`, `blacklistDomains` and `blacklistWords`), the ones `updateSettings()`
  changes. `contentLanguage` is `null` for a mode of a later API version (its value is in
  `$raw['contentLanguage']`). The settings are required in the response, so this version needs the API that gives
  them.
- `contentBlocks()->buildScriptUrl()` is deprecated: the page loaded that script from the API, packed into `eval()`.

## 1.3.0 – 2026-12-16

- Targeted content: the title of the item, `TargetedContentItem::$title`, and its thumbnail,
  `TargetedContentItem::$image` (`TargetedContentImage` model with `url`, `width` and `height`, or `null` when
  the content has none yet), so the content block can show the image with the title. The title is required in
  the response, so this version needs the API that gives it.
- The response models extend the new abstract `ResponseModel`, which gives them `fromArray()`, so it is the same for
  all of them. Nothing changes for the code using the models.

## 1.2.0 – 2026-12-15

- Content push: the featured image of the item, `ContentItem::$image` (optional, the last argument), shown by the
  content block. Without it, the API takes the image the page of the item shares on the social networks
  (`og:image`).
- `ContentItem::$title` is required (`string` instead of `?string`), as the API rejects the item without the title
  now: it is 5–255 characters.

## 1.1.1 – 2026-12-09

- Content normalizer: the words around any block tag, opening or closing (e.g. `<h1>`, `</ul>`, `<blockquote>`,
  `<figcaption>`, `<section>`, `<hr>`), are not glued together anymore, the same way the API cleans the page.

## 1.1.0 – 2026-11-23

- Client info (`iam`): the content block state on the site, `ClientIam::$contentBlock` (`ContentBlock` model with
  `idle` and `lastRequestedAt`). It tells whether the block is not placed yet, works or has stopped working.

## 1.0.0 – 2026-11-12

- Client: confirmation, info (`iam`), dashboard, settings update.
- Content: push (with batching), pushed external IDs, statistics, targeted content.
- Health checks: common, connection callback, content URL.
- Webhook handlers of the client confirmation and the connection health check.
- Content blocks: signed script URL, redirect signatures and URLs.
- Transports: PSR-18, cURL, mock. Middleware: retry, cache (own or PSR-16 storage), headers, closures.
- Typed response models; each keeps the decoded response data in `$raw`. The model constructors are internal:
  create the models with `fromArray()`.
