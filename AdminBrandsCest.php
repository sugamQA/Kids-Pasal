<?php

class AdminBrandsCest
{
    public function BrandCreate(AcceptanceTester $I)
    {
        $AdminLogin_Cest= new AdminLoginCest();
        $AdminLogin_Cest->AdminLogin($I);
        $I->amOnUrl('http://dev.rewasoft.com.np:2025/admin/brands');
        $I->see('1');   //Brands Number
        $I->click('.btn.btn-sm.btn-dark.mb-2');
        $I->see('name');
        $I->fillField('name','Adidas');
        $I->fillField('slug','test');
        $I->fillField('description','Despasdfghf');
        $I->attachFile('image','sky.jpg');
        $I->click('.form-check-input');
        $I->click('id');   //Save Button
        $I->see('1') ;        //pending






        
    }
 
//         public function BrandSearch(AcceptanceTester $I)
//         {

//     // $AdminLogin_Cest= new AdminLoginCest();
//     // $AdminLogin_Cest->AdminLogin($I);

//     $I->amOnUrl('http://dev.rewasoft.com.np:2025/login');
//     $I->fillField('email','kp@gmail.com');
//     $I->fillField('password','123456789');
//     $I->click('.btn.btn-primary.d-grid.w-100');
//     $I->amOnUrl('http://dev.rewasoft.com.np:2025/admin/brands');
//     $I->see('3');
//     $I->fillField('#datatable_filter > label > input[type=search]','Johns Ltd');
//     // $I->fillField('//*[@id="datatable_filter"]/label/input','4');

// }
}

