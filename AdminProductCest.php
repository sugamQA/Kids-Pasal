<?php

use SebastianBergmann\CodeCoverage\Driver\Selector;

class AdminProductCest
{
    public function AdminProduct(AcceptanceTester $I)
    {
        $AdminLogin_Cest= new AdminLoginCest();
        $AdminLogin_Cest->AdminLogin($I);
        $I->amOnUrl('http://dev.rewasoft.com.np:2025/admin/products');
        $I->click('.bx.bx-xs.bx-plus');
     
        $I->wantTo('Create Product');
        $I->amOnUrl('http://dev.rewasoft.com.np:2025/admin/products/create');
        $I->wantTo('fill form to Create Product');
        $I->fillField('title','Title');
        $I->fillField('slug','fillslugs');
        $I->fillField('standard_price','200');
        $I->fillField('available_qty','5');
        $I->attachFile('image','sky.jpg');
        $selectedOption = $I->grabTextFrom('option:contains("Precision Aircraft Systems Assemblers")');
        $I->selectOption('.select2-selection.select2-selection--multiple', $selectedOption);
           //pending

      
     
        $I->fillField('name','Fillname');
        $I->fillField('slug','fillslugs');

        $I->click('.form-check-label');
        $I->click('id');
        $I->see('1');
}
}
