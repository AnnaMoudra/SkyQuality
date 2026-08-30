<?php

namespace Test;

use Tester;
use Tester\Assert;

require __DIR__ . '/bootstrap.php';

$form = (new \CommentFormFactory())->create('Testovací uživatel');

Assert::same('Testovací uživatel', $form['name']->getValue());
Assert::same(true, $form['name']->getControlPrototype()->getAttribute('readonly'));
Assert::true($form['name']->isOmitted());
Assert::true($form['content']->isRequired());
Assert::true(isset($form['send']));
