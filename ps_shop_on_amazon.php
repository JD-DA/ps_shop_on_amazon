<?php
/**
 * PrestaShop Module - Shop on Amazon
 *
 * @author    Jean-Daniel de Ambrogi
 * @copyright 2025
 * @license   AFL-3.0
 */

if (!defined('_PS_VERSION_')) {
    exit;
}

class Ps_Shop_On_Amazon extends Module
{
    public function __construct()
    {
        $this->name = 'ps_shop_on_amazon';
        $this->tab = 'front_office_features';
        $this->version = '1.0.0';
        $this->author = 'Jean-Daniel';
        $this->need_instance = 0;
        $this->ps_versions_compliancy = ['min' => '8.0.0', 'max' => _PS_VERSION_];
        $this->bootstrap = true;

        parent::__construct();

        $this->displayName = $this->l('Shop on Amazon');
        $this->description = $this->l('Display a "Shop on Amazon" button on product pages with configurable ASIN per product.');
        $this->confirmUninstall = $this->l('Are you sure you want to uninstall this module?');
    }

    public function install()
    {
        return parent::install()
            && $this->installDb()
            && $this->registerHook('displayProductAdditionalInfo')
            && $this->registerHook('displayAdminProductsExtra')
            && $this->registerHook('actionProductUpdate')
            && $this->registerHook('header');
    }

    public function uninstall()
    {
        return parent::uninstall()
            && $this->uninstallDb();
    }

    /**
     * Create database table for storing ASIN per product
     */
    private function installDb()
    {
        $sql = 'CREATE TABLE IF NOT EXISTS `' . _DB_PREFIX_ . 'product_amazon` (
            `id_product` INT(10) UNSIGNED NOT NULL,
            `asin` VARCHAR(10) NOT NULL,
            `date_add` DATETIME NOT NULL,
            `date_upd` DATETIME NOT NULL,
            PRIMARY KEY (`id_product`)
        ) ENGINE=' . _MYSQL_ENGINE_ . ' DEFAULT CHARSET=utf8mb4;';

        return Db::getInstance()->execute($sql);
    }

    /**
     * Drop database table
     */
    private function uninstallDb()
    {
        $sql = 'DROP TABLE IF EXISTS `' . _DB_PREFIX_ . 'product_amazon`;';
        return Db::getInstance()->execute($sql);
    }

    /**
     * Module configuration page
     */
    public function getContent()
    {
        $output = '';

        if (Tools::isSubmit('submitAmazonConfig')) {
            $this->postProcess();
            $output .= $this->displayConfirmation($this->l('Settings updated successfully.'));
        }

        return $output . $this->renderForm();
    }

    /**
     * Save configuration
     */
    protected function postProcess()
    {
        Configuration::updateValue('PS_SHOP_AMAZON_AFFILIATE_ID', Tools::getValue('PS_SHOP_AMAZON_AFFILIATE_ID'));

        // Save marketplace domains per language
        $languages = Language::getLanguages(false);
        foreach ($languages as $language) {
            $configKey = 'PS_SHOP_AMAZON_DOMAIN_' . $language['id_lang'];
            Configuration::updateValue($configKey, Tools::getValue($configKey));
        }
    }

    /**
     * Render configuration form
     */
    protected function renderForm()
    {
        $languages = Language::getLanguages(false);
        $fields_form = [
            'form' => [
                'legend' => [
                    'title' => $this->l('Amazon Settings'),
                    'icon' => 'icon-cogs'
                ],
                'input' => [
                    [
                        'type' => 'text',
                        'label' => $this->l('Amazon Affiliate ID'),
                        'name' => 'PS_SHOP_AMAZON_AFFILIATE_ID',
                        'desc' => $this->l('Your Amazon Affiliate tracking ID (tag). Example: yourstore-20'),
                        'size' => 50,
                    ],
                ],
                'submit' => [
                    'title' => $this->l('Save'),
                ]
            ],
        ];

        // Add marketplace domain field for each language
        foreach ($languages as $language) {
            $fields_form['form']['input'][] = [
                'type' => 'text',
                'label' => $this->l('Amazon Domain') . ' (' . $language['name'] . ')',
                'name' => 'PS_SHOP_AMAZON_DOMAIN_' . $language['id_lang'],
                'desc' => $this->l('Amazon marketplace domain for this language. Example: amazon.com, amazon.fr, amazon.de, amazon.co.uk'),
                'size' => 50,
            ];
        }

        $helper = new HelperForm();
        $helper->show_toolbar = false;
        $helper->table = $this->table;
        $helper->module = $this;
        $helper->default_form_language = (int)Configuration::get('PS_LANG_DEFAULT');
        $helper->allow_employee_form_lang = Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG', 0);
        $helper->identifier = $this->identifier;
        $helper->submit_action = 'submitAmazonConfig';
        $helper->currentIndex = $this->context->link->getAdminLink('AdminModules', false)
            . '&configure=' . $this->name . '&tab_module=' . $this->tab . '&module_name=' . $this->name;
        $helper->token = Tools::getAdminTokenLite('AdminModules');

        // Load current values
        $helper->fields_value['PS_SHOP_AMAZON_AFFILIATE_ID'] = Configuration::get('PS_SHOP_AMAZON_AFFILIATE_ID');
        foreach ($languages as $language) {
            $configKey = 'PS_SHOP_AMAZON_DOMAIN_' . $language['id_lang'];
            $helper->fields_value[$configKey] = Configuration::get($configKey);
        }

        return $helper->generateForm([$fields_form]);
    }

    /**
     * Hook: Display Amazon button on product page
     */
    public function hookDisplayProductAdditionalInfo($params)
    {
        $product = $params['product'];
        $id_product = $product['id_product'];

        // Get ASIN for this product
        $asin = $this->getProductAsin($id_product);

        // Don't display button if no ASIN configured
        if (empty($asin)) {
            return '';
        }

        // Get Amazon domain for current language
        $id_lang = $this->context->language->id;
        $amazonDomain = Configuration::get('PS_SHOP_AMAZON_DOMAIN_' . $id_lang);

        // Fallback to amazon.com if no domain configured
        if (empty($amazonDomain)) {
            $amazonDomain = 'amazon.com';
        }

        // Build Amazon URL
        $amazonUrl = 'https://www.' . $amazonDomain . '/dp/' . $asin;

        // Add affiliate tag if configured
        $affiliateId = Configuration::get('PS_SHOP_AMAZON_AFFILIATE_ID');
        if (!empty($affiliateId)) {
            $amazonUrl .= '?tag=' . urlencode($affiliateId);
        }

        $this->context->smarty->assign([
            'amazon_url' => $amazonUrl,
            'amazon_text' => $this->l('Shop on '),
            'module_dir' => $this->_path,
        ]);

        return $this->display(__FILE__, 'views/templates/hook/product_amazon_button.tpl');
    }

    /**
     * Hook: Add CSS to page header
     */
    public function hookHeader()
    {
        $this->context->controller->addCSS($this->_path . 'views/css/front.css');
    }

    /**
     * Hook: Display ASIN field in product admin page
     */
    public function hookDisplayAdminProductsExtra($params)
    {
        $id_product = (int)Tools::getValue('id_product');
        $asin = $this->getProductAsin($id_product);

        $this->context->smarty->assign([
            'asin' => $asin,
            'id_product' => $id_product,
        ]);

        return $this->display(__FILE__, 'views/templates/admin/product_tab.tpl');
    }

    /**
     * Hook: Save ASIN when product is updated
     */
    public function hookActionProductUpdate($params)
    {
        $id_product = (int)$params['id_product'];
        $asin = Tools::getValue('amazon_asin');

        $this->saveProductAsin($id_product, $asin);
    }

    /**
     * Get ASIN for a product
     */
    private function getProductAsin($id_product)
    {
        $sql = 'SELECT `asin` FROM `' . _DB_PREFIX_ . 'product_amazon` WHERE `id_product` = ' . (int)$id_product;
        return Db::getInstance()->getValue($sql);
    }

    /**
     * Save or update ASIN for a product
     */
    private function saveProductAsin($id_product, $asin)
    {
        if (empty($asin)) {
            // Delete if ASIN is empty
            return Db::getInstance()->delete('product_amazon', '`id_product` = ' . (int)$id_product);
        }

        // Check if entry exists
        $exists = $this->getProductAsin($id_product);
        $date = date('Y-m-d H:i:s');

        if ($exists) {
            // Update
            return Db::getInstance()->update('product_amazon', [
                'asin' => pSQL($asin),
                'date_upd' => $date,
            ], '`id_product` = ' . (int)$id_product);
        } else {
            // Insert
            return Db::getInstance()->insert('product_amazon', [
                'id_product' => (int)$id_product,
                'asin' => pSQL($asin),
                'date_add' => $date,
                'date_upd' => $date,
            ]);
        }
    }
}
