<?php

declare(strict_types=1);

/*
 * (c) INSPIRED MINDS
 */

$GLOBALS['TL_LANG']['tl_content']['config_legend'] = 'Element settings';
$GLOBALS['TL_LANG']['tl_content']['filter_legend'] = 'Filter settings';
$GLOBALS['TL_LANG']['tl_content']['sort_legend'] = 'Sorting settings';
$GLOBALS['TL_LANG']['tl_content']['jumpTo'] = ['Redirect page', 'Please choose the page to which visitors will be redirected when clicking a link or submitting a form.'];
$GLOBALS['TL_LANG']['tl_content']['personio_applicationFields'] = ['Job application fields', 'Select the form fields that should be visible for job applications.'];
$GLOBALS['TL_LANG']['tl_content']['personio_listFilter'] = ['Filter', 'Filter the job list by specific field values.'];
$GLOBALS['TL_LANG']['tl_content']['personio_listFilter_field'] = ['Field', 'Field name of the job property.'];
$GLOBALS['TL_LANG']['tl_content']['personio_listFilter_operator'] = ['Operator', 'The comparison operator for this filter.'];

$GLOBALS['TL_LANG']['tl_content']['personio_listFilter_operators'] = [
    'is' => 'equal to',
    'is-not' => 'not equal to',
    'contains' => 'contains',
    'contains-not' => 'does not contain',
];

$GLOBALS['TL_LANG']['tl_content']['personio_listFilter_value'] = ['Value', 'Value to filter by.'];

$GLOBALS['TL_LANG']['tl_content']['personio_sortDirs'] = [
    'asc' => 'Ascending',
    'desc' => 'Descending',
];

$GLOBALS['TL_LANG']['tl_content']['personio_sortField'] = ['Sort field', 'Optional field by which the jobs should be sorted.'];
$GLOBALS['TL_LANG']['tl_content']['personio_sortDir'] = ['Sort direction', 'The sorting direction (ascending or descending).'];
$GLOBALS['TL_LANG']['tl_content']['redirect_legend'] = 'Redirect settings';
$GLOBALS['TL_LANG']['tl_content']['personio_languageOverride'] = ['Language override', 'Overrides which language to fetch from Personio.'];
$GLOBALS['TL_LANG']['tl_content']['personio_languageFallbacks'] = ['Language fallbacks', 'Language fallbacks for the job descriptions.'];
