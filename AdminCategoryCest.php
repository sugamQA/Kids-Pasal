<?php

class AdminCategoryCest
{
    public function CateGory(AcceptanceTester $I)
    {
        $AdminLogin_Cest= new AdminLoginCest();
        $AdminLogin_Cest->AdminLogin($I);
       $I->amOnUrl('http://dev.rewasoft.com.np:2025/admin/categories');
       $I->click('.bx.bx-xs.bx-plus');
     
       $I->wantTo('Create Category');
       $I->amOnUrl('http://dev.rewasoft.com.np:2025/admin/categories/create');
     //  $I->click('.form-check-label');  //uncheck
      // $I->selectOption('','1');   
      
       $I->attachFile('image','sky.jpg');
       $I->fillField('title','Category');
    $I->fillField('slug','Categorys');
    $I->fillField('description','descriptio111111n');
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
       $I->amOnUrl('http://dev.rewasoft.com.np:2025/admin/categories');
       $I->see('1');
     
       $I->click('.layout-wrapper.layout-content-navbar');
        $I->see('Image');
        $I->click('.btn.btn-sm.btn-dark'); //save button
        $I->see('1');


    }
    public function Delete(AcceptanceTester $I)
    {
        $AdminLogin_Cest= new AdminLoginCest();
        $AdminLogin_Cest->AdminLogin($I);
       $I->amOnUrl('http://dev.rewasoft.com.np:2025/admin/categories');
  
       $I->click('.layout-wrapper.layout-content-navbar');   //delete Button
        $I->see('Yes, delete it!');
        

    }


        public function ONOF(AcceptanceTester $I)
        {
            $AdminLogin_Cest= new AdminLoginCest();
        $AdminLogin_Cest->AdminLogin($I);
       $I->amOnUrl('http://dev.rewasoft.com.np:2025/admin/categories');  
             $I->click('.form-check-input.updateStatusBtn');  //ON 
             $I->click('.form-check-input.updateStatusBtn');  //OFF  Button

}
}
