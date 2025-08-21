<?php

class AdminLoginCest
{
    public function AdminLogin(AcceptanceTester $I)
    {
       $I->amOnUrl('http://dev.rewasoft.com.np:2025/login');
       $I->fillField('email','kp@gmail.com');
       $I->fillField('password','123456789');
       $I->click('.btn.btn-primary.d-grid.w-100');
       $I->see('Categories');
    }

    // tests
    public function AdminLoginInvalid(AcceptanceTester $I)
    {
        $I->amOnUrl('http://dev.rewasoft.com.np:2025/login');
       //$I->fillField('email','kp1@gmail.com');
       $I->fillField('password','123456789');
       $I->click('.btn.btn-primary.d-grid.w-100');
      // $I->see('These credentials do not match our records.');
       $I->see('The email field is required.');
    }

    public function Googlebutton(AcceptanceTester $I){

        $I->amOnUrl('http://dev.rewasoft.com.np:2025/login');
        $I->click('.btn.btn-danger.d-grid.w-100');
        $I->see('error');

    }
    public function FB(AcceptanceTester $I){
        $I->amOnUrl('http://dev.rewasoft.com.np:2025/login');
        $I->click('.btn.btn-info.d-grid.w-100');
        $I->see('Sorry, something went wrong.');
    }
}
