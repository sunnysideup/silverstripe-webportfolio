<?php

declare(strict_types=1);

namespace Sunnysideup\WebPortfolio\Pages;

use Page;








use SilverStripe\Forms\CheckboxSetField;
use SilverStripe\Forms\LiteralField;
use Sunnysideup\WebPortfolio\Model\WebPortfolioItem;

/**
 * @author Nicolaas [at] sunnysideup.co.nz
 * @package webportfolio
 * @sub-packages webportfolio
 */

class WebPortfolioPage extends Page
{
    private static $table_name = 'WebPortfolioPage';

    private static $cms_icon = 'webportfolio/images/treeicons/WebPortfolioPage';

    private static $db = [
        'HighlightsOnly' => 'Boolean',
    ];

    private static $has_one = [];

    private static $many_many = [
        'WebPortfolioItems' => WebPortfolioItem::class,
    ];

    private static array $scaffold_cms_fields_settings = [
        'ignoreRelations' => [
            'WebPortfolioItems',
        ],
    ];

    public function getCMSFields()
    {
        $fields = parent::getCMSFields();
        $itemOptionSet = WebPortfolioItem::get();
        $itemOptionSetMap = $itemOptionSet->count() ? $itemOptionSet->map('ID', 'Title')->toArray() : [];
        $highlightsOnlyField = $fields->dataFieldByName('HighlightsOnly');
        if ($highlightsOnlyField) {
            $fields->addFieldToTab('Root.Portfolio', $highlightsOnlyField->setTitle('Highlights Only'));
        }
        $fields->addFieldsToTab(
            'Root.Portfolio',
            [
                LiteralField::create('UpdatePortfolio', '<h3>Update Portfolio</h3>'),
                LiteralField::create('EditPortfolio', '<p><a href="/admin/webportfolio" target="_blank">edit portfolio</a></p>'),
                LiteralField::create('RefreshPortfolio', '<p><a href="' . $this->Link('json/?flush=json') . '" target="_blank">clear portfolio cache</a> (portfolio data is cached to increase loading speed)</p>'),
                CheckboxSetField::create(
                    $name = 'WebPortfolioItems',
                    $title = 'Items shown',
                    $source = $itemOptionSetMap
                ),
            ]
        );
        return $fields;
    }
}
