<?php

declare(strict_types=1);

/*
 * (c) INSPIRED MINDS
 */

use Contao\CoreBundle\DataContainer\PaletteManipulator;
use Doctrine\DBAL\Platforms\MySQLPlatform;
use InspiredMinds\ContaoPersonio\Controller\Page\PersonioJobPageController;

$GLOBALS['TL_DCA']['tl_page']['fields']['personio_languageOverride'] = [
    'exclude' => true,
    'inputType' => 'select',
    'eval' => ['tl_class' => 'w50', 'includeBlankOption' => true],
    'sql' => ['type' => 'string', 'length' => 16, 'default' => ''],
];

$GLOBALS['TL_DCA']['tl_page']['fields']['personio_languageFallbacks'] = [
    'exclude' => true,
    'inputType' => 'checkboxWizard',
    'eval' => ['tl_class' => 'clr', 'multiple' => true, 'helpwizard' => true],
    'explanation' => 'personio_languageFallbacks',
    'sql' => ['type' => 'text', 'length' => MySQLPlatform::LENGTH_LIMIT_TINYTEXT, 'notnull' => false],
];

$GLOBALS['TL_DCA']['tl_page']['fields']['personio_useJobDescriptionForMeta'] = [
    'exclude' => true,
    'inputType' => 'checkbox',
    'eval' => ['tl_class' => 'clr', 'submitOnChange' => true],
    'sql' => ['type' => 'boolean', 'default' => false],
];

$GLOBALS['TL_DCA']['tl_page']['fields']['personio_metaJobDescriptionLength'] = [
    'exclude' => true,
    'inputType' => 'text',
    'eval' => ['tl_class' => 'w50 w25', 'rgxp' => 'natural'],
    'sql' => ['type' => 'integer', 'unsigned' => true, 'default' => 320],
];

$GLOBALS['TL_DCA']['tl_page']['palettes'][PersonioJobPageController::TYPE] = $GLOBALS['TL_DCA']['tl_page']['palettes']['regular'];
$GLOBALS['TL_DCA']['tl_page']['palettes']['__selector__'][] = 'personio_useJobDescriptionForMeta';
$GLOBALS['TL_DCA']['tl_page']['subpalettes']['personio_useJobDescriptionForMeta'] = 'personio_metaJobDescriptionLength';

PaletteManipulator::create()
    ->addLegend('personio_legend', 'routing_legend', PaletteManipulator::POSITION_BEFORE)
    ->addField('personio_languageOverride', 'personio_legend', PaletteManipulator::POSITION_APPEND)
    ->addField('personio_languageFallbacks', 'personio_legend', PaletteManipulator::POSITION_APPEND)
    ->addField('personio_useJobDescriptionForMeta', 'serpPreview', PaletteManipulator::POSITION_BEFORE)
    ->applyToPalette(PersonioJobPageController::TYPE, 'tl_page')
;
