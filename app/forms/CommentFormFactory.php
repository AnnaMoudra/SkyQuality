<?php

use Nette\Application\UI\Form;

class CommentFormFactory
{
    /**
     * @param string $authorName
     * @return Form
     */
    public function create(string $authorName)
    {
        $form = new Form;
        $form->addProtection('Platnost formuláře vypršela, odešlete ho prosím znovu.');
      
        $form->addText('name', 'Jméno:')
            ->setDefaultValue($authorName)
            ->setHtmlAttribute('readonly')
            ->setOmitted();
        $form->addTextArea('content', 'Komentář:')
            ->setRequired();
        $form->addSubmit('send', 'Publikovat komentář');
   
        return $form;
    }
}
