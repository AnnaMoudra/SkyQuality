<?php

namespace App\Presenters;

use Nette,
	App\Model;


/**
 * Base presenter for all application presenters.
 */
abstract class BasePresenter extends Nette\Application\UI\Presenter
{

  /**
   * @var Nette\Database\Context
   */
  private $database;
  private $session;

  /**
   * @param Nette\Database\Context
   */
  public function injectDatabase(Nette\Database\Context $context)
  {
    $this->database = $context;
  }

  public function injectSession(Nette\Http\Session $session)
  {
    $this->session = $session;
  }
  
    /**
     * 
     * @author Anna Moudrá <anna.moudra@gmail.com>
     * @description Načítá data z databáze pro tabulku statistik v sidebaru.
     * @memberOf BasePresenter
     * 
     */
   protected function beforeRender(){
	   parent::beforeRender();
	   $this->session->start();
	   $this->template->location = $this->database->table('location')->count('*');
	   $this->template->sqm = $this->database->table('sqm')->count('*');
	   $this->template->obscount = $this->database->table('observations')->count('*');
     $this->template->photos = $this->database->table('photos')->count('*'); 	
    }

    /**
     * Returns the current account name or redirects guests to sign in.
     */
    protected function requireCurrentUserName(): string
    {
      if (!$this->getUser()->isLoggedIn()) {
        $this->redirect('Sign:in');
      }

      $user = $this->database->table('users')->get($this->getUser()->getId());
      if (!$user) {
        $this->getUser()->logout(clearIdentity: true);
        $this->redirect('Sign:in');
      }

      return (string) $user->name;
    }

}



