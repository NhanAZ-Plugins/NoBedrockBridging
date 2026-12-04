# No Bedrock Bridging

No Bedrock Bridging blocks Bedrock bridging attempts and opens an NPC dialogue with an animated guide. The plugin supports localized dialogue text and a bypass permission for trusted players.

[![CI](https://github.com/NhanAZ-Plugins/NoBedrockBridging/actions/workflows/ci.yml/badge.svg)](https://github.com/NhanAZ-Plugins/NoBedrockBridging/actions/workflows/ci.yml)

## Requirements

| Component | Supported setup |
| --- | --- |
| Server | Axolotl-PM 5.51.3, plugin API 5.0.0 |
| PHP | 8.4 or newer |
| Customies | Current AxolotlBucketLabs `Customies` plugin |
| DevTools | 4.1.3 for folder loading and PHAR builds |
| ResourcePackManager | AxolotlBucketLabs `main` revision locked in `composer.lock` |
| NpcDialogue | `0.0.2`, prepared by DevTools from the locked Composer dependency |

This fork targets Axolotl-PM. Upstream PocketMine-MP is not a tested target.

## Installation

Install the following components in the Axolotl-PM server directory:

1. Put `DevTools.phar` in `plugins/`.
2. Put the AxolotlBucketLabs `Customies` plugin folder or PHAR in `plugins/`.
3. Put this repository in `plugins/NoBedrockBridging/`.
4. Prepare the locked runtime virions into the server's shared virion directory:

   ```sh
   composer install --no-dev --no-scripts --no-plugins --no-autoloader
   php plugins/DevTools.phar prepare --project=plugins/NoBedrockBridging --virions=virions
   ```

   The prepared output must include the ResourcePackManager and NpcDialogue directories generated from this repository's `composer.lock`. Do not mix those prepared directories with older source virions that use different manifest names or versions.

The plugin registers its resource pack automatically through ResourcePackManager. It does not require a manual `resource_packs.yml` entry.

Start the server, then use the following DevTools commands as an operator when developing from the folder source:

```text
/devtools status
/devtools doctor NoBedrockBridging
/devtools build NoBedrockBridging
```

Test the generated `build/NoBedrockBridging.phar` on a clean server without the source folder or shared virions before deployment.

## Permission

Players with `nobedrockbridging.bypass` can bridge normally. Players who can fly also bypass the restriction.

## Development

Install the locked Composer dependencies and run the local quality gate:

```sh
composer install
composer run check
```

The GitHub Actions workflow checks PHPStan at `level: max`, validates PHP 8.4, prepares the locked virions, and builds a PHAR with DevTools 4.1.3 against Axolotl-PM 5.51.3. The generated PHAR contains the Composer virions, so a PHAR deployment does not need the shared runtime virions.

## Languages

- English
- Traditional Chinese
- Simplified Chinese
- French
