# Orbit Prints · HikaShop Starter demo

The demo opens **HikaShop → Products** in Joomla 6. Choose **Site** to browse three art prints, add one to the cart and open **Shopping cart**. Use **Admin** to edit a price. **Reset site** restores your browser’s demo after confirmation. Use sample information only. This shop does not process real payments.

## Make it yours

1. Copy this `site/` folder into a [Playground fork](https://github.com/joomengine/playground/fork). Leave the root README and workflows unchanged.
2. Edit [playground.json](playground.json) for the logo, colours and footer link. Edit [deploys/hikashop.json](deploys/hikashop.json) for the opening page. The [storefront settings](installer/storefront.json) control the store title and menu.
3. Complete the domain and publishing steps below before allowing a deployment.

The [recipe](deploys/hikashop.json) uses the [verified HikaShop Starter 6.8.5 ZIP](packages/367c56c9a58c45aeb385265a9b131e1fa946b17769be21a6e968d8b8b60fdbed.zip) recovered from the last successful publication. The [original download](https://www.hikashop.com/component/updateme/download/level-starter/ext-zip?Itemid=99) returned different bytes. The archived installer keeps the original SHA-256 and remains available if the demo domain changes.

The [catalogue installer](installer/script.php) connects the products, prices and images during the build. It uses the space photographs bundled with Joomla and runs only on a fresh shop. The [shop stylesheet](installer/user.css) uses a local Cassiopeia photograph for the banner. To keep the gallery full width, the installer moves the main menu to the header and unpublishes the sidebar login form. After editing `PRINTS`, the storefront settings or the stylesheet, run `bash site/installer/build.sh` from the repository root and update the second ZIP’s URL and SHA-256 in the recipe to match your fork. Commit the ZIP with the source.

Independent demo. The HikaShop icon comes from HikaShop Starter by Hikari Software (GPLv3). The animated loader comes from Joomla.

## Local preview

![Administrator on a fresh launch](screenshots/admin.png)

![Public home page after selecting Site](screenshots/site.jpg)

## Publish this fork

1. Keep the changes on `main` inside `site/`. Leave the root README and upstream workflows unchanged.
2. Set **Settings → Pages → Source** to **GitHub Actions**. Set the custom domain and wait for **Enforce HTTPS**. Keep Actions disabled until the domain is ready.
3. Use the organisation variable `PLAYGROUND_FORK_PAGES=true`. Check that the [published engine](https://playground.joomengine.org/src/site-features.mjs) includes the `immediate` and `toolbarReset` settings from [Playground #36](https://github.com/joomengine/playground/pull/36).
4. Enable **Publish fork playground**. Choose **Run workflow** on `main` for the first deployment. Open the URL under **Settings → Pages** after both jobs pass.

The four-hour publishing check picks up new Playground engines. Visitors keep their local data until they confirm a reset.

## Keep this demo current

[site/updates.json](updates.json) opts this demo into updates. [site/acceptance.json](acceptance.json) sets the browser checks. With `PLAYGROUND_FORK_PAGES=true`, enable **Refresh fork extensions** and **Sync fork with Playground** once those upstream workflows reach your fork.

The validated baseline is in [packages/](packages/). Builds check the SHA-256 of each archived ZIP and reuse matching demo ZIPs in `site/installer/`. Refresh runs check the version in the HikaShop Starter download daily for stable updates. A temporary checkout must restore the demo, show **ORBIT-01** in Admin and **Violet Sky** on Site, then return to Admin after Reset. Only passing changes reach `main` and trigger publication. A failed candidate leaves the working version in place.

With `"sync": true`, the fork checks upstream `main` every four hours and preserves `site/`. Set `PLAYGROUND_FORK_SYNC=false` to stop scheduled merges. For workflow changes, sync manually or supply the `PLAYGROUND_SYNC_TOKEN` secret with Contents and Workflows write access.

[How to customise the site folder](https://github.com/joomengine/playground/blob/main/docs/fork-playground.md)
