<?php
/**
 * Copyright (C) EC Brands Corporation - All Rights Reserved
 * Contact Licensing@ECInternet.com for use guidelines
 */
declare(strict_types=1);

namespace ECInternet\Sage300TaxRules\Setup\Patch\Data;

use Magento\Eav\Model\Config;
use Magento\Eav\Setup\EavSetupFactory;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;

class AddTaxAttributesToCustomerAddress implements DataPatchInterface
{
    /**
     * @var \Magento\Eav\Model\Config
     */
    private $eavConfig;

    /**
     * @var \Magento\Eav\Setup\EavSetupFactory
     */
    private $eavSetupFactory;

    /**
     * @var \Magento\Framework\Setup\ModuleDataSetupInterface
     */
    private $moduleDataSetup;

    public function __construct(
        Config $eavConfig,
        EavSetupFactory $eavSetupFactory,
        ModuleDataSetupInterface $moduleDataSetup
    ) {
        $this->eavConfig       = $eavConfig;
        $this->eavSetupFactory = $eavSetupFactory;
        $this->moduleDataSetup = $moduleDataSetup;
    }

    public static function getDependencies()
    {
        return [];
    }

    public function getAliases()
    {
        return [];
    }

    /**
     * @throws \Magento\Framework\Validator\ValidateException
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function apply()
    {
        $this->moduleDataSetup->getConnection()->startSetup();

        /** @var \Magento\Eav\Setup\EavSetup $eavSetup */
        $eavSetup = $this->eavSetupFactory->create();

        $eavSetup->addAttribute('customer_address', 'codetaxgrp', [
            'type' => 'varchar',
            'input' => 'text',
            'label' => 'Tax Group Code',
            'visible' => true,
            'required' => false,
            'user_defined' => true,
            'system' => false,
            'group' => 'General',
            'global' => true,
            'visible_on_front' => false
        ]);

        $customAttribute = $this->eavConfig->getAttribute('customer_address', 'codetaxgrp');
        $customAttribute->setData('used_in_forms', [
            'adminhtml_customer_address'
        ]);

        ////////////

        $eavSetup->addAttribute('customer_address', 'taxstts1', [
            'type' => 'varchar',
            'input' => 'text',
            'label' => 'Tax Class Code 1',
            'visible' => true,
            'required' => false,
            'user_defined' => true,
            'system' => false,
            'group' => 'General',
            'global' => true,
            'visible_on_front' => false
        ]);

        $customAttribute = $this->eavConfig->getAttribute('customer_address', 'taxstts1');
        $customAttribute->setData('used_in_forms', [
            'adminhtml_customer_address'
        ]);

        $this->moduleDataSetup->getConnection()->endSetup();
    }
}
