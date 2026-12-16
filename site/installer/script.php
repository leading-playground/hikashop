<?php
/**
 * Seed a new HikaShop Starter catalogue with Joomla's own sample images.
 * SPDX-License-Identifier: GPL-3.0-or-later
 */

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Table\Menu;
use Joomla\Database\DatabaseInterface;
use Joomla\Filesystem\Folder;

final class Files_OrbitPrintsInstallerScript
{
    // Each row gives the title, image number, price in euros and available stock.
    private const PRINTS = [
        ['Violet Sky', 1, 18, 12],
        ['Crab Nebula', 3, 24, 8],
        ['Blue Cluster', 5, 32, 5],
    ];

    public function install(): bool
    {
        $db = Factory::getContainer()->get(DatabaseInterface::class);
        if (!Factory::getApplication()->isClient('cli')
            || (int) $db->setQuery('SELECT COUNT(*) FROM #__users')->loadResult() !== 1
            || (int) $db->setQuery('SELECT COUNT(*) FROM #__hikashop_product')->loadResult() !== 0) {
            throw new RuntimeException('Orbit Prints needs an empty shop in a fresh Playground build.');
        }

        // HikaShop creates these records in its headless installer.
        $category = $db->setQuery("SELECT category_id FROM #__hikashop_category WHERE category_namekey = 'product'")->loadResult();
        $euro = $db->setQuery("SELECT currency_id FROM #__hikashop_currency WHERE currency_code = 'EUR'")->loadResult();
        if ((int) $category !== 2 || !$euro) {
            throw new RuntimeException('HikaShop must finish installing its default category and currencies first.');
        }

        $target = JPATH_ROOT . '/images/com_hikashop/upload';
        if (!is_dir($target) && !Folder::create($target)) {
            throw new RuntimeException('Cannot create the HikaShop image directory.');
        }

        foreach (self::PRINTS as $order => [$name, $image, $price, $stock]) {
            $slug = strtolower(str_replace(' ', '-', $name));
            $photo = JPATH_ROOT . '/images/sampledata/cassiopeia/nasa' . $image . '-400.jpg';
            if (!copy($photo, $target . '/' . $slug . '.jpg')) {
                throw new RuntimeException('Cannot copy the Joomla sample image for ' . $name . '.');
            }
            $product = (object) [
                'product_name' => $name, 'product_alias' => $slug, 'product_code' => 'ORBIT-0' . ($order + 1),
                'product_description' => '<p>' . $name . ' is a 30 × 30 cm art print on matte paper. Frame sold separately.</p><p>Sample image from Joomla’s Cassiopeia collection.</p>',
                'product_type' => 'main', 'product_published' => 1, 'product_access' => 'all',
                'product_quantity' => $stock, 'product_created' => time(), 'product_modified' => time(),
                'product_sort_price' => $price, 'product_average_score' => 0, 'product_url' => '',
                'product_meta_description' => '', 'product_keywords' => '',
            ];
            $db->insertObject('#__hikashop_product', $product, 'product_id');

            $link = (object) [
                'product_id' => $product->product_id, 'category_id' => $category, 'ordering' => $order + 1,
            ];
            $db->insertObject('#__hikashop_product_category', $link);

            $amount = (object) [
                'price_product_id' => $product->product_id, 'price_currency_id' => $euro,
                'price_value' => $price, 'price_access' => 'all', 'price_zone_id' => '',
            ];
            $db->insertObject('#__hikashop_price', $amount);

            $file = (object) [
                'file_ref_id' => $product->product_id, 'file_type' => 'product', 'file_ordering' => 1,
                'file_name' => $name, 'file_description' => $name . ' art print', 'file_path' => $slug . '.jpg',
            ];
            $db->insertObject('#__hikashop_file', $file);
        }

        // Place the two shop links in Cassiopeia’s header. Unpublish only the
        // stock site login module, leaving the administrator login untouched.
        $db->setQuery("UPDATE #__modules SET position = 'menu', showtitle = 0 WHERE client_id = 0 AND module = 'mod_menu' AND position = 'sidebar-right'")->execute();
        $db->setQuery("UPDATE #__modules SET published = 0 WHERE client_id = 0 AND module = 'mod_login' AND position = 'sidebar-right'")->execute();

        $css = JPATH_ROOT . '/media/templates/site/cassiopeia/css/user.css';
        if (!is_file($css) && !copy(__DIR__ . '/user.css', $css)) {
            throw new RuntimeException('Cannot install the Orbit Prints stylesheet.');
        }
        $this->storefront($db);
        return true;
    }

    private function storefront(DatabaseInterface $db): void
    {
        // HikaShop's menu form loads the administrator theme. The build has no
        // administrator page, so use Joomla's Menu table to save the same links.
        $shop = json_decode(file_get_contents(__DIR__ . '/storefront.json'), true, 32, JSON_THROW_ON_ERROR);
        $component = (int) $db->setQuery("SELECT extension_id FROM #__extensions WHERE type = 'component' AND element = 'com_hikashop'")->loadResult();
        foreach ($shop['menus'] as $entry) {
            $menu = new Menu($db);
            $home = $entry['alias'] === 'home';
            if ($home) {
                if (!$menu->load(['client_id' => 0, 'home' => 1, 'language' => '*'])) {
                    throw new RuntimeException('Cannot find the Joomla home menu item.');
                }
            } else {
                $menu->setLocation(1, 'last-child');
            }

            $link = 'index.php?' . http_build_query([
                'option' => 'com_hikashop', 'view' => $entry['view'], 'layout' => $entry['layout'],
            ], '', '&');
            $data = [
                'title' => $entry['title'], 'alias' => $entry['alias'], 'link' => $link, 'params' => $entry['params'],
                'type' => 'component', 'component_id' => $component, 'menutype' => 'mainmenu',
                'home' => (int) $home, 'published' => 1, 'language' => '*', 'client_id' => 0,
                'parent_id' => 1, 'access' => 1,
            ];
            if (!$menu->bind($data) || !$menu->check() || !$menu->store()) {
                throw new RuntimeException('Cannot save the shop menu item ' . $entry['title'] . '.');
            }
        }

        $style = $db->setQuery("SELECT id, params FROM #__template_styles WHERE template = 'cassiopeia' AND client_id = 0 AND home = '1'")->loadObject();
        if ($style) {
            $params = new \Joomla\Registry\Registry($style->params);
            $params->loadArray($shop['template']);
            $style->params = $params->toString();
            $db->updateObject('#__template_styles', $style, 'id');
        }
    }
}
