<?php

class AdminBlogsCest
{
    public function Blogs(AcceptanceTester $I)
    {
        $AdminLogin_Cest= new AdminLoginCest();
        $AdminLogin_Cest->AdminLogin($I);
        $I->amOnUrl('http://dev.rewasoft.com.np:2025/admin/blogs');
        $I->see('1');
        $I->click('.btn.btn-sm.btn-dark.mb-2');
        $I->wantTo('want to Create Blog');
        $I->fillField('title','titletool');
        $I->fillField('slug','title-tool');
        $I->fillField('content','testestest');
        $I->attachFile('image','sky.jpg');
    


        $I->click('.form-check-input');
        $I->click('id'); 
        $I->see('1');





    }

    // tests
    public function Edit(AcceptanceTester $I)
    {
        $AdminLogin_Cest= new AdminLoginCest();
        $AdminLogin_Cest->AdminLogin($I);
        $I->amOnUrl('http://dev.rewasoft.com.np:2025/admin/blogs');
        $I->click('.layout-wrapper.layout-content-navbar');
        $I->amOnUrl('http://dev.rewasoft.com.np:2025/admin/blogs/3/edit');
   
        $I->see('title');
        $I->click('.btn.btn-sm.btn-dark'); //save button


    }
    public function Delete(AcceptanceTester $I)
    {
        $I->amOnUrl('http://dev.rewasoft.com.np:2025/login');
        $I->fillField('email','kp@gmail.com');
        $I->fillField('password','123456789');
        $I->click('.btn.btn-primary.d-grid.w-100');
        $I->see('Categories');
        $I->amOnUrl('http://dev.rewasoft.com.np:2025/admin/blogs');
        $I->click('.layout-wrapper.layout-content-navbar');
        //$I->see('Yes, delete it!');
        

    }


        public function ONOF(AcceptanceTester $I)
        {
            $I->amOnUrl('http://dev.rewasoft.com.np:2025/login');
            $I->fillField('email','kp@gmail.com');
            $I->fillField('password','123456789');
            $I->click('.btn.btn-primary.d-grid.w-100');
            $I->see('Categories');
            $I->amOnUrl('http://dev.rewasoft.com.np:2025/admin/blogs');   
             $I->click('.form-check-input.updateStatusBtn');  //ON 
           //  $I->click('.form-check-input.updateStatusBtn');  //OFF  Button

}
    }