<?php

class AdminTagsCest
{
    public function Tags(AcceptanceTester $I)
    {
        $AdminLogin_Cest= new AdminLoginCest();
        $AdminLogin_Cest->AdminLogin($I);
        $I->amOnUrl('http://dev.rewasoft.com.np:2025/admin/tags');
        $I->click('.bx.bx-xs.bx-plus');
     
        $I->wantTo('Create Title');
        $I->amOnUrl('http://dev.rewasoft.com.np:2025/admin/tags/create');
    
      
     
        $I->fillField('title','CreateTags');
        $I->fillField('slug','Createtagss');

        $I->click('.form-check-label');
        $I->click('id');
        $I->see('1');
  



    }

    // tests
    public function Edit(AcceptanceTester $I)
    {
        $AdminLogin_Cest= new AdminLoginCest();
        $AdminLogin_Cest->AdminLogin($I);
       $I->amOnUrl('http://dev.rewasoft.com.np:2025/admin/tags');
       $I->see('1');
     
       $I->click('.layout-wrapper.layout-content-navbar');
        $I->see('Title');
        $I->click('.btn.btn-sm.btn-dark'); //save button
        $I->see('1');


    }
    public function Delete(AcceptanceTester $I)
    {
        $AdminLogin_Cest= new AdminLoginCest();
        $AdminLogin_Cest->AdminLogin($I);
       $I->amOnUrl('http://dev.rewasoft.com.np:2025/admin/tags');
  
       $I->click('.layout-wrapper.layout-content-navbar');  //delete Button
       // $I->see('Yes, delete it!');
        $I->see(1);

    }


        public function ONOF(AcceptanceTester $I)
        {
            $I->amOnUrl('http://dev.rewasoft.com.np:2025/login');
            $I->fillField('email','kp@gmail.com');
            $I->fillField('password','123456789');
            $I->click('.btn.btn-primary.d-grid.w-100');
            $I->see('Categories');
            $I->amOnUrl('http://dev.rewasoft.com.np:2025/admin/tags');
            $I->see('Precision Aircraft Systems Assemblers');
            $I->click('.form-check-input.updateStatusBtn');  //ON 
          //   $I->click('.form-check-input.updateStatusBtn');  //OFF  Button

}
}
