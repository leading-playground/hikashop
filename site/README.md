# Orbit Prints · HikaShop Starter demo

The demo opens **HikaShop → Products** in Joomla 6. Choose **Site** to browse three art prints, add one to the cart and open **Shopping cart**. Use **Admin** to edit a price. **Reset site** restores your browser’s demo after confirmation. Use sample information only. This shop does not process real payments.

## Make it yours

1. Copy this `site/` folder into a [Playground fork](https://github.com/joomengine/playground/fork). Leave the root README and workflows unchanged.
2. Edit [playground.json](playground.json) for the logo, colours and footer link. Edit [deploys/hikashop.json](deploys/hikashop.json) for the opening page. The [storefront settings](installer/storefront.json) control the store title and menu.
3. Complete the domain and publishing steps below before allowing a deployment.

The [recipe](deploys/hikashop.json) reuses the [verified HikaShop Starter 6.8.5 ZIP](https://hikashop.leading.name/assets/packages/367c56c9a58c45aeb385265a9b131e1fa946b17769be21a6e968d8b8b60fdbed.zip) from the last successful publication. The [original download](https://www.hikashop.com/component/updateme/download/level-starter/ext-zip?Itemid=99) returned different bytes. Every build checks the original SHA-256 and publishes the verified ZIP at the same path. Keep a separate copy before taking the demo offline or changing its domain.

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

The four-hour check picks up a newly published Playground engine. The demo's installer versions stay pinned. To update an extension, verify the latest stable Joomla 6 package, replace the URL and SHA-256 together, and test the administrator and public pages with the compatibility plugin off. Existing local data stays in the browser until you confirm a reset.

[How to customise the site folder](https://github.com/joomengine/playground/blob/main/docs/fork-playground.md)
