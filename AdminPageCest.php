<?php

class AdminPageCest
{
    public function AdminPage(AcceptanceTester $I)
    {

        $AdminLogin_Cest= new AdminLoginCest();
        $AdminLogin_Cest->AdminLogin($I);
       $I->amOnUrl('http://dev.rewasoft.com.np:2025/admin/pages');
       $I->see('1');
      // $I->fillField('search','1');
      $I->click('.btn.btn-sm.btn-dark.mb-2');
      $I->see('Title');
      $I->wantTo('Add page Fill form');
      $I->fillField('title','Test');
      //$I->see('The title field must be at least 3 characters.');
      $I->fillField('slug','Test');
    // $I->fillField('','TEstetesstse');
     $I->click('.form-check-label');
     $I->click('id');
     $I->see('Test');






    

    }

    // tests
    public function tryToTest(AcceptanceTester $I)
    {
    }
}
