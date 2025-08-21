<?php

class AdminSliderCest
{
    public function Slider(AcceptanceTester $I)
    {
        $AdminLogin_Cest= new AdminLoginCest();
        $AdminLogin_Cest->AdminLogin($I);
       $I->amOnUrl('http://dev.rewasoft.com.np:2025/admin/sliders');
       $I->click('.bx.bx-xs.bx-plus');
     
       $I->wantTo('Create Slider');
       $I->amOnUrl('http://dev.rewasoft.com.np:2025/admin/sliders/create');
      
       $I->attachFile('image','sky.jpg');
       $I->fillField('name','slider');
       $I->fillField('link','www.google.com.np/');
       $I->click('.form-check-label');
       $I->click('id');
       $I->see('1');
       $I->wantTo('page Error');



    }

    // tests
    public function Edit(AcceptanceTester $I)
    {
        $AdminLogin_Cest= new AdminLoginCest();
        $AdminLogin_Cest->AdminLogin($I);
       $I->amOnUrl('http://dev.rewasoft.com.np:2025/admin/sliders');
     
       $I->click('.layout-wrapper.layout-content-navbar');
        $I->see('Image');
        $I->click('.btn.btn-sm.btn-dark'); //save button


    }
    public function Delete(AcceptanceTester $I)
    {
        $AdminLogin_Cest= new AdminLoginCest();
        $AdminLogin_Cest->AdminLogin($I);
       $I->amOnUrl('http://dev.rewasoft.com.np:2025/admin/sliders');
  
       $I->click('.layout-wrapper.layout-content-navbar');
        $I->see('Yes, delete it!');
        

    }


        public function ONOF(AcceptanceTester $I)
        {
            $AdminLogin_Cest= new AdminLoginCest();
        $AdminLogin_Cest->AdminLogin($I);
       $I->amOnUrl('http://dev.rewasoft.com.np:2025/admin/sliders');  
             $I->click('.form-check-input.updateStatusBtn');  //ON 
             $I->click('.form-check-input.updateStatusBtn');  //OFF  Button

}
}
