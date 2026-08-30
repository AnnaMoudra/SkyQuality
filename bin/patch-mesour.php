<?php

/**
 * Applies the small PHP 8/Nette 3 compatibility layer required by the
 * abandoned Mesour DataGrid 2.4 package.
 */

$base = __DIR__ . '/../vendor/mesour/datagrid/src/';

$replacements = [
	'Extensions/BaseControl.php' => [
		[
			"use \\Nette\\Application\\UI\\Control;\n",
			"use \\Nette\\Application\\UI\\Control;\nuse \\Nette\\ComponentModel\\IContainer;\n",
		],
		[
			"class BaseControl extends Control {\n",
			"class BaseControl extends Control {\n\n\tprotected \$parent;\n\n\tpublic function __construct(IContainer \$parent = NULL, \$name = NULL) {\n\t\t\$this->parent = \$parent;\n\t\tif (\$parent !== NULL) {\n\t\t\t\$parent->addComponent(\$this, \$name);\n\t\t}\n\t}\n",
		],
		['public function loadState(array $params) {', 'public function loadState(array $params): void {'],
		['$this->private_session = $this->presenter->getSession()->getSection($identifier);', '$this->private_session = $this->getPresenter()->getSession()->getSection($identifier);'],
		['protected function createTemplate($class = NULL) {', 'protected function createTemplate(?string $class = NULL): \\Nette\\Application\\UI\\Template {'],
		["\t * @persistent Array\n", ''],
		['public function __construct(IContainer $parent = NULL, $name = NULL)', 'public function __construct(?IContainer $parent = NULL, $name = NULL)'],
		['$session[\'settings\'] = $settings;', "\$session['settings'] = \$this->settings = \$settings;"],
		["\t\t\t\t\$params['settings'][\$key] = \$val;", "\t\t\t\t\$params['settings'][\$key] = \$val;\n\t\t\t\t\$this->settings[\$key] = \$val;"],
		['$parent->addComponent($this, $name);', "\$parent->addComponent(\$this, \$name);\n\t\t\t\$this->presenter = \$this->lookup('Nette\\\\Application\\\\UI\\\\Presenter');"],
		['$this->grid_name = str_replace(\':\', \'-\', $this->presenter->getName() . $this->name);', '$this->grid_name = str_replace(\':\', \'-\', $this->getPresenter()->getName() . $this->name);'],
	],
	'Grid/BaseGrid.php' => [
		['abstract class BaseGrid extends Control {', "abstract class BaseGrid extends Control {\n\n\tprotected \$parent;"],
		["\t\tparent::__construct(\$parent, \$name);", "\t\t\$this->parent = \$parent;\n\t\tif (\$parent !== NULL) {\n\t\t\t\$parent->addComponent(\$this, \$name);\n\t\t}"],
		['parent::__construct($parent, $name);', "\$this->parent = \$parent;\n\t\tif (\$parent !== NULL) {\n\t\t\t\$parent->addComponent(\$this, \$name);\n\t\t}"],
		['protected $parent;', "protected \$parent;\n\n\tprotected \$presenter;"],
		['$parent->addComponent($this, $name);', "\$parent->addComponent(\$this, \$name);\n\t\t\t\$this->presenter = \$this->lookup('Nette\\\\Application\\\\UI\\\\Presenter');"],
	],
	'Extensions/Pager.php' => [
		["\t * @persistent\n", ''],
		['\tpublic $number;', "\t#[\\Nette\\Application\\Attributes\\Persistent]\n\tpublic \$number;"],
		['public function __construct(\\Nette\\ComponentModel\\IContainer $parent = NULL, $name = NULL)', 'public function __construct(?\\Nette\\ComponentModel\\IContainer $parent = NULL, $name = NULL)'],
		['$number = (int)trim($this->number);', '$number = (int) trim((string) ($this->number ?? $this->getPresenter()->getHttpRequest()->getQuery($this->getUniqueId() . \'-number\')));'],
		['$number = (int) trim((string) $this->number);', '$number = (int) trim((string) ($this->number ?? $this->getPresenter()->getHttpRequest()->getQuery($this->getUniqueId() . \'-number\')));'],
	],
	'Extensions/Filter.php' => [
		["\t * @persistent\n\t */\n\tpublic \$dropdown", "\t */\n\t#[\\Nette\\Application\\Attributes\\Persistent]\n\tpublic \$dropdown"],
		["case 'priority':\n\t\t\t\t\t\tcontinue;", "case 'priority':\n\t\t\t\t\t\tcontinue 2;"],
	],
	'Extensions/Editable.php' => [
		["\t * @persistent Array\n\t */\n\tpublic \$editable_data", "\t */\n\t#[\\Nette\\Application\\Attributes\\Persistent]\n\tpublic \$editable_data"],
	],
	'Extensions/Sortable.php' => [
		["\t * @persistent Array\n\t */\n\tpublic \$sortable_data", "\t */\n\t#[\\Nette\\Application\\Attributes\\Persistent]\n\tpublic \$sortable_data"],
	],
	'Extensions/Selection/Selection.php' => [
		["\t * @persistent\n\t */\n\tpublic \$selected", "\t */\n\t#[\\Nette\\Application\\Attributes\\Persistent]\n\tpublic \$selected"],
		['public function __construct(IContainer $parent = NULL, $name = NULL)', 'public function __construct(?IContainer $parent = NULL, $name = NULL)'],
	],
	'Components/Button.php' => [
		['public function __construct($option = array(), Presenter $presenter = NULL, $data = array())', 'public function __construct($option = array(), ?Presenter $presenter = NULL, $data = array())'],
	],
	'Components/StatusButton.php' => [
		['public function __construct(array $option = array(), Presenter $presenter = NULL, $data = NULL)', 'public function __construct(array $option = array(), ?Presenter $presenter = NULL, $data = NULL)'],
	],
	'Components/DropDown/DropDown.php' => [
		['public function __construct($option = array(), Presenter $presenter = NULL, $data = array())', 'public function __construct($option = array(), ?Presenter $presenter = NULL, $data = array())'],
	],
	'Setting.php' => [
		["use Nette\\Localization\\ITranslator,\n    Nette\\Object;", "use Nette\\Localization\\ITranslator;"],
		['abstract class Setting extends Object {', 'abstract class Setting {'],
	],
	'Extensions/Selection/SelectionHelper.php' => [
		["use Nette\\Object;" . PHP_EOL, ''],
	],
	'Extensions/Selection/SelectionLink.php' => [
		["use Mesour\\DataGrid\\Column,\n    \\Nette\\Object,\n    Nette\\Localization\\ITranslator,", "use Mesour\\DataGrid\\Column,\n    Nette\\Localization\\ITranslator,"],
		['class SelectionLink extends Object {', 'class SelectionLink {'],
	],
	'Extensions/Selection/SelectionLinks.php' => [
		["use Mesour\\DataGrid\\Column,\n\tNette\\Object;", "use Mesour\\DataGrid\\Column;"],
		['class SelectionLinks extends Object {', 'class SelectionLinks {'],
	],
	'Extensions/Translator.php' => [
		['function translate($message, $count = null) {', "function translate(string|\\Stringable \$message, mixed ...\$parameters): string|\\Stringable {\n\t\t\$message = (string) \$message;"],
	],
	'Extensions/FilterFormRenderer.php' => [
		['public $wrappers = array(', 'public array $wrappers = array('],
	],
	'Columns/Actions.php' => [
		['$action->setPresenter($this->grid->presenter);', '$action->setPresenter($this->grid->getPresenter());'],
	],
	'Columns/SubItemButton.php' => [
		['$button->setPresenter($this->grid->presenter)', '$button->setPresenter($this->grid->getPresenter())'],
	],
	'Columns/Status.php' => [
		['$button->setPresenter($this->getGrid()->presenter);', '$button->setPresenter($this->getGrid()->getPresenter());'],
	],
	'Render/Table/Cell.php' => [
		['$this->column->onRender($this->rowData, $this->column);', '\\Nette\\Utils\\Arrays::invoke($this->column->onRender, $this->rowData, $this->column);'],
	],
	'Render/Tree/Cell.php' => [
		['$this->column->onRender($this->rowData, $this->column);', '\\Nette\\Utils\\Arrays::invoke($this->column->onRender, $this->rowData, $this->column);'],
	],
	'Components/DropDown/DropDown.php' => [
		['$link->onRender($this->data, $link);', '\\Nette\\Utils\\Arrays::invoke($link->onRender, $this->data, $link);'],
	],
	'Columns/Text.php' => [
		['Callback::invokeArgs($this->option[self::CALLBACK], $args)', 'call_user_func_array($this->option[self::CALLBACK], $args)'],
	],
	'Columns/Template.php' => [
		['Callback::invokeArgs($this->option[self::CALLBACK], $args)', 'call_user_func_array($this->option[self::CALLBACK], $args)'],
	],
	'Columns/Image.php' => [
		['Callback::invokeArgs($this->option[self::CALLBACK], $args)', 'call_user_func_array($this->option[self::CALLBACK], $args)'],
	],
	'Components/StatusButton.php' => [
		['Callback::invokeArgs($this->option[self::CALLBACK], $args)', 'call_user_func_array($this->option[self::CALLBACK], $args)'],
	],
	'Extensions/SubItem/Item.php' => [
		["use Nette\\Object;" . PHP_EOL, ''],
		['abstract class Item extends Object {', 'abstract class Item {'],
		['Callback::invokeArgs($this->checkCallback, array($rowData, $this))', 'call_user_func_array($this->checkCallback, array($rowData, $this))'],
		['Callback::invokeArgs($this->callback, $args)', 'call_user_func_array($this->callback, $args)'],
	],
	'Extensions/Export.php' => [
		['if (is_file($this->file_path)) {', 'if ($this->file_path !== NULL && is_file($this->file_path)) {'],
		['fputcsv($file, $header_arr, $this->delimiter);', 'fputcsv($file, $header_arr, $this->delimiter, chr(34), chr(92));'],
		['fputcsv($file, $line_data, $this->delimiter);', 'fputcsv($file, $line_data, $this->delimiter, chr(34), chr(92));'],
		['strip_tags($column->getBodyContent($data, TRUE))', 'strip_tags((string) $column->getBodyContent($data, TRUE))'],
		['strip_tags($this->fixVariable($data[$column_name]))', 'strip_tags((string) $this->fixVariable($data[$column_name]))'],
	],
	'Extensions/templates/Pager/PagerAdvanced.latte' => [
		['{form pageForm class => "form-pager"}', '{form pageForm, class => "form-pager"}'],
	],
	'DataSources/NetteDbDataSource.php' => [
		['public function __construct(Selection $nette_table, Context $context = NULL)', 'public function __construct(Selection $nette_table, ?Context $context = NULL)'],
		['return $this->nette_table->order($row . \' \' . $sorting);', "\$this->nette_table->getSqlBuilder()->setOrder([\$row . ' ' . strtoupper(\$sorting)], []);\n\t\treturn \$this;"],
		["case 'equal_to';", "case 'equal_to':"],
		["case 'not_equal_to';", "case 'not_equal_to':"],
		["case 'bigger';", "case 'bigger':"],
		["case 'not_bigger';", "case 'not_bigger':"],
		["case 'smaller';", "case 'smaller':"],
		["case 'not_smaller';", "case 'not_smaller':"],
		["case 'start_with';", "case 'start_with':"],
		["case 'not_start_with';", "case 'not_start_with':"],
		["case 'end_with';", "case 'end_with':"],
		["case 'not_end_with';", "case 'not_end_with':"],
		["case 'equal';", "case 'equal':"],
		["case 'not_equal';", "case 'not_equal':"],
	],
	'Grid/ExtendedGrid.php' => [
		['public function enableFilter(Form $filer_form = NULL, $template = NULL, $date = \'Y-m-d\')', 'public function enableFilter(?Form $filer_form = NULL, $template = NULL, $date = \'Y-m-d\')'],
	],
	'Grid/BasicGrid.php' => [
		['public function __construct(IContainer $parent = NULL, $name = NULL)', 'public function __construct(?IContainer $parent = NULL, $name = NULL)'],
		['$this->onRenderHeader($header);', '\\Nette\\Utils\\Arrays::invoke($this->onRenderHeader, $header);'],
		['$this->onRenderBody($body);', '\\Nette\\Utils\\Arrays::invoke($this->onRenderBody, $body);'],
		['$this->onRenderRow($row, $rowData);', '\\Nette\\Utils\\Arrays::invoke($this->onRenderRow, $row, $rowData);'],
	],
	'Grid/GridTree.php' => [
		['$this->onRenderHeader($header);', '\\Nette\\Utils\\Arrays::invoke($this->onRenderHeader, $header);'],
		['$this->onRenderBody($body);', '\\Nette\\Utils\\Arrays::invoke($this->onRenderBody, $body);'],
	],
	'Grid/BaseGrid.php' => [
		['public function __construct(IContainer $parent = NULL, $name = NULL)', 'public function __construct(?IContainer $parent = NULL, $name = NULL)'],
		['$this->grid_name = str_replace(\':\', \'-\', $this->presenter->getName() . $this->name);', '$this->grid_name = str_replace(\':\', \'-\', $this->getPresenter()->getName() . $this->name);'],
	],
	'Extensions/SubItem/TemplateItem.php' => [
		['public function __construct(IComponent $parent, $name, $description = NULL, ITemplate $template = NULL, $template_path = NULL, $block = NULL)', 'public function __construct(IComponent $parent, $name, $description = NULL, ?ITemplate $template = NULL, $template_path = NULL, $block = NULL)'],
	],
	'Extensions/SubItem/GridItem.php' => [
		['public function __construct(IComponent $parent, $name, $description = NULL, BasicGrid $grid = NULL)', 'public function __construct(IComponent $parent, $name, $description = NULL, ?BasicGrid $grid = NULL)'],
	],
	'Extensions/SubItem/CallbackItem.php' => [
		['public function __construct(IContainer $parent, $name, $description = NULL, $callback = NULL)', 'public function __construct(?IContainer $parent, $name, $description = NULL, $callback = NULL)'],
	],
	'Extensions/SubItem/ComponentItem.php' => [
		['public function __construct(IContainer $parent, $name, $description = NULL, $component = NULL)', 'public function __construct(?IContainer $parent, $name, $description = NULL, $component = NULL)'],
		['Callback::invokeArgs($component, array($this->parent->getParent(), $name . $i))', 'call_user_func_array($component, array($this->parent->getParent(), $name . $i))'],
	],
	'Extensions/SubItem/SubItem.php' => [
		['public function __construct(IContainer $parent = NULL, $name = NULL)', 'public function __construct(?IContainer $parent = NULL, $name = NULL)'],
	],
	'DataSources/DibiDataSource.php' => array_map(
		static fn($case) => ["case '$case';", "case '$case':"],
		['equal_to', 'not_equal_to', 'bigger', 'not_bigger', 'smaller', 'not_smaller', 'start_with', 'not_start_with', 'end_with', 'not_end_with', 'equal', 'not_equal']
	),
	'DataSources/ArrayDataSource.php' => array_map(
		static fn($case) => ["case '$case';", "case '$case':"],
		['equal_to', 'not_equal_to', 'bigger', 'not_bigger', 'smaller', 'not_smaller', 'start_with', 'not_start_with', 'end_with', 'not_end_with', 'equal', 'not_equal']
	),
	'DataSources/ArrayManager/Searchers/Filter.php' => [
		['public function accept() {', 'public function accept(): bool {'],
	],
	'DataSources/ArrayManager/Container.php' => [
		['public function offsetExists($offset) {', 'public function offsetExists(mixed $offset): bool {'],
		['public function offsetGet($offset) {', 'public function offsetGet(mixed $offset): mixed {'],
		['public function offsetSet($offset, $value) {', 'public function offsetSet(mixed $offset, mixed $value): void {'],
		['public function offsetUnset($offset) {', 'public function offsetUnset(mixed $offset): void {'],
		['function rewind() {', 'public function rewind(): void {'],
		['return reset($this->data);', 'reset($this->data);'],
		['function current() {', 'public function current(): mixed {'],
		['function key() {', 'public function key(): mixed {'],
		['function next() {', 'public function next(): void {'],
		['return next($this->data);', 'next($this->data);'],
		['function valid() {', 'public function valid(): bool {'],
	],
];

// Keep the generated BaseControl constructor PHP 8.5-compatible as well.
$replacements['Extensions/BaseControl.php'][1][1] = str_replace(
	'IContainer $parent',
	'?IContainer $parent',
	$replacements['Extensions/BaseControl.php'][1][1]
);
$replacements['Extensions/BaseControl.php'][] = [
	'protected $parent;',
	"protected \$parent;\n\n\tprotected \$presenter;",
];
$replacements['Extensions/BaseControl.php'][1][1] = str_replace(
	"protected \$parent;\n\n\tpublic",
	"protected \$parent;\n\n\tprotected \$presenter;\n\n\tpublic",
	$replacements['Extensions/BaseControl.php'][1][1]
);

foreach ($replacements as $relative => $changes) {
	$file = $base . $relative;
	if (!is_file($file)) {
		throw new RuntimeException("Mesour file not found: $file");
	}

	$contents = file_get_contents($file);
	if ($relative === 'Grid/BaseGrid.php') {
		if (!str_contains($contents, 'protected $parent;')) {
			$contents = str_replace(
				'abstract class BaseGrid extends Control {',
				"abstract class BaseGrid extends Control {\n\n\tprotected \$parent;",
				$contents
			);
		}
		$contents = str_replace(
			'parent::__construct($parent, $name);',
			'$this->parent = $parent;' . "\n\t\tif (\$parent !== NULL) {\n\t\t\t\$parent->addComponent(\$this, \$name);\n\t\t}",
			$contents
		);
	}
	foreach ($changes as [$search, $replace]) {
		if ($relative === 'Extensions/BaseControl.php' && str_contains($search, 'class BaseControl') && str_contains($contents, 'protected $parent;')) {
			continue;
		}
		if ($replace !== '' && str_contains($contents, $replace)
			&& !str_contains($search, 'return reset($this->data);')
			&& !str_contains($search, 'return next($this->data);')) {
			continue;
		}
		if (str_contains($contents, $search)) {
			$contents = str_replace($search, $replace, $contents);
		} else {
			continue;
		}
	}
	file_put_contents($file, $contents);
}
