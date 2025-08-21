<?php

class AdminAgeCest
{
    public function AdminAge(AcceptanceTester $I)
    {
        $AdminLogin_Cest= new AdminLoginCest();
        $AdminLogin_Cest->AdminLogin($I);
        $I->amOnUrl('http://dev.rewasoft.com.np:2025/admin/age-groups');
        $I->click('.bx.bx-xs.bx-plus');
     
        $I->wantTo('Create Age Group');
        $I->amOnUrl('http://dev.rewasoft.com.np:2025/admin/age-groups/create');
    
      
     
        $I->fillField('name','Fillname');
        $I->fillField('slug','fillslugs');

        $I->click('.form-check-label');
        $I->click('id');
        $I->see('1');
  



    }

    // tests
    public function Edit(AcceptanceTester $I)
    {
        $AdminLogin_Cest= new AdminLoginCest();
        $AdminLogin_Cest->AdminLogin($I);
       $I->amOnUrl('http://dev.rewasoft.com.np:2025/admin/age-groups');
       $I->see('1');
     
       $I->click('.layout-wrapper.layout-content-navbar');
        $I->see('Name');
        $I->click('.btn.btn-sm.btn-dark'); //save button
        $I->see('1');


    }
    public function Delete(AcceptanceTester $I)
    {
        // $AdminLogin_Cest= new AdminLoginCest();
        // $AdminLogin_Cest->AdminLogin($I);
        $I->amOnUrl('http://dev.rewasoft.com.np:2025/login');
        $I->fillField('email','kp@gmail.com');
        $I->fillField('password','123456789');
        $I->click('.btn.btn-primary.d-grid.w-100');
       $I->click('//*[@id="layout-menu"]/ul/li[11]/a/div');
       $I->amOnUrl('http://dev.rewasoft.com.np:2025/admin/age-groups');
      // $I->see('hello');
        $I->click('.layout-wrapper.layout-content-navbar');   //delete Button
       $I->see('1');
        

    }


        public function ONOF(AcceptanceTester $I)
        {
            $AdminLogin_Cest= new AdminLoginCest();
             $AdminLogin_Cest->AdminLogin($I);
             $I->amOnUrl('http://dev.rewasoft.com.np:2025/admin/age-groups');  
             $I->click('.form-check-input.updateStatusBtn');  //ON 
             $I->click('.form-check-input.updateStatusBtn');  //OFF  Button

}
}
