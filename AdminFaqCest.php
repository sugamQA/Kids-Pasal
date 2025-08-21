<?php

class AdminFaqCest
{
    public function AdminFaq(AcceptanceTester $I)
    {
        $AdminLogin_Cest= new AdminLoginCest();
        $AdminLogin_Cest->AdminLogin($I);
        $I->amOnUrl('http://dev.rewasoft.com.np:2025/admin/faq-categories');
        $I->see('FaqCategory');
        $I->click('.btn.btn-sm.btn-dark.mb-2');
        $I->see('Create FaqCategory ');
        $I->wantTo('fill Form FAQ');
        $I->fillField('title','TitleFaq');
        $I->fillField('slug','Titlefaqs');
        $I->click('logo');
        $I->click('.form-check-label');
        $I->click('id');
        $I->see('TitleFaq');  //pending


       // $I->click('');







    }

    // tests
    public function tryToTest(AcceptanceTester $I)
    {
    }
}
