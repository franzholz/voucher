<?php

/***************************************************************
* Extension Manager/Repository config file for ext "voucher".
***************************************************************/

$EM_CONF[$_EXTKEY] = [
    'title' => 'Vouchercode Manager',
    'description' => 'Manage voucher codes for frontend users (fe_users) via the TYPO3 List module. Works together with tt_products and agency.',
    'category' => 'be',
    'author' => 'Franz Holzinger',
    'author_email' => 'franz@ttproducts.de',
    'state' => 'stable',
    'clearCacheOnLoad' => 0,
    'author_company' => 'jambage.com',
    'version' => '1.0.0',
    'constraints' => [
        'depends' => [
            'php' => '8.2.0-8.6.99',
            'typo3' => '13.4.0-14.3.99',
            'div2007' => '2.0.0-0.0.0',
        ],
        'conflicts' => [
        ],
        'suggests' => [
            'agency' => '1.0.3-1.99.99',
            'tt_products' => '2.16.0-3.99.99',
        ],
    ],
];
