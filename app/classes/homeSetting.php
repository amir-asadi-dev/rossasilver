<?php

namespace App\classes;
use App\Models\setting;
use App\Models\staticUser;
use App\Models\category;
use Log;

class homeSetting{
    public static function all(){
        $setting = [];
        $categorys = category::where('show_in_home' , 1)->get();
        $logo = setting::where('meta_key', 'logo')->first();
        $heroBanner = setting::where('meta_key', 'heroBanner')->first();
        $heroTitle = setting::where('meta_key', 'heroTitle')->first();
        $heroSubtitle = setting::where('meta_key', 'heroSubtitle')->first();
        $heroPrimaryButton = setting::where('meta_key', 'heroPrimaryButton')->first();
        $heroPrimaryButtonLink = setting::where('meta_key', 'heroPrimaryButtonLink')->first();
        $heroSecondaryButton = setting::where('meta_key', 'heroSecondaryButton')->first();
        $heroSecondaryButtonLink = setting::where('meta_key', 'heroSecondaryButtonLink')->first();
        $categoryTitle = setting::where('meta_key', 'categoryTitle')->first();
        
        $loginTitle = setting::where('meta_key', 'loginTitle')->first();
        $loginSubTitle = setting::where('meta_key', 'loginSubTitle')->first();
        $loginImage = setting::where('meta_key', 'loginImage')->first();
        $loginPhoneNumber = setting::where('meta_key', 'loginPhoneNumber')->first();
        
        $signUpTitle = setting::where('meta_key', 'signUpTitle')->first();
        $SignUpSubTitle = setting::where('meta_key', 'SignUpSubTitle')->first();
        $signUpImage = setting::where('meta_key', 'signUpImage')->first();
        $SignUpPhoneNumber = setting::where('meta_key', 'SignUpPhoneNumber')->first();
        
        $title_product_grid = setting::where('meta_key', 'title_product_grid')->first();
        $subtitle_product_grid = setting::where('meta_key', 'subtitle_product_grid')->first();
        $text = setting::where('meta_key', 'text')->first();
        $textLink = setting::where('meta_key', 'textLink')->first();
        $product_grid_title2 = setting::where('meta_key', 'product_grid_title2')->first();

        $product1_img = setting::where('meta_key', 'product1_img')->first();
        $product1_title = setting::where('meta_key', 'product1_title')->first();
        $product1_subtitle = setting::where('meta_key', 'product1_subtitle')->first();
        $product1_button = setting::where('meta_key', 'product1_button')->first();
        $product1_button_link = setting::where('meta_key', 'product1_button_link')->first();

        $product2_img = setting::where('meta_key', 'product2_img')->first();
        $product2_title = setting::where('meta_key', 'product2_title')->first();
        $product2_subtitle = setting::where('meta_key', 'product2_subtitle')->first();
        $product2_button = setting::where('meta_key', 'product2_button')->first();
        $product2_button_link = setting::where('meta_key', 'product2_button_link')->first();

        $product3_img = setting::where('meta_key', 'product3_img')->first();
        $product3_title = setting::where('meta_key', 'product3_title')->first();
        $product3_subtitle = setting::where('meta_key', 'product3_subtitle')->first();
        $product3_button = setting::where('meta_key', 'product3_button')->first();
        $product3_button_link = setting::where('meta_key', 'product3_button_link')->first();

        
        $product4_img = setting::where('meta_key', 'product4_img')->first();
        $product4_title = setting::where('meta_key', 'product4_title')->first();
        $product4_subtitle = setting::where('meta_key', 'product4_subtitle')->first();
        $product4_button = setting::where('meta_key', 'product4_button')->first();
        $product4_button_link = setting::where('meta_key', 'product4_button_link')->first();
        
        $title_banner = setting::where('meta_key', 'title_banner')->first();
        $sub_title_banner = setting::where('meta_key', 'sub_title_banner')->first();
        $button_banner = setting::where('meta_key', 'button_banner')->first();
        $link_button_banner = setting::where('meta_key', 'link_button_banner')->first();
        $between_banner = setting::where('meta_key', 'between_banner')->first();
        

        $topBanner = setting::where('meta_key', 'topBanner')->first();
        $topBannerLink = setting::where('meta_key', 'topBannerLink')->first();
        $secondBanner = setting::where('meta_key', 'secondBanner')->first();
        $secondBannerTitle = setting::where('meta_key', 'secondBannerTitle')->first();
        $secondBannerSubtitle = setting::where('meta_key', 'secondBannerSubtitle')->first();
        $secondBannerButton = setting::where('meta_key', 'secondBannerButton')->first();
        $secondBannerButtonLink = setting::where('meta_key', 'secondBannerButtonLink')->first();
        $rightBanner = setting::where('meta_key', 'rightBanner')->first();
        $rightBannerLink = setting::where('meta_key', 'rightBannerLink')->first();
        $leftBanner = setting::where('meta_key', 'leftBanner')->first();
        $leftBannerTitle = setting::where('meta_key', 'leftBannerTitle')->first();
        $leftBannerSubtitle = setting::where('meta_key', 'leftBannerSubtitle')->first();
        $leftBannerButton = setting::where('meta_key', 'leftBannerButton')->first();
        $leftBannerButtonLink = setting::where('meta_key', 'leftBannerButtonLink')->first();
        
        $titlenews = setting::where('meta_key', 'titlenews')->first();
        $newsbutton = setting::where('meta_key', 'newsbutton')->first();
        $newsbuttonlink = setting::where('meta_key', 'newsbuttonlink')->first();

        $twoCardsSectionTitle = setting::where('meta_key', 'twoCardsSectionTitle')->first();
        $twoCardsSectionLinkUrl = setting::where('meta_key', 'twoCardsSectionLinkUrl')->first();
        $twoCardsSectionLinkText = setting::where('meta_key', 'twoCardsSectionLinkText')->first();
        $twoCardsRightTitle = setting::where('meta_key', 'twoCardsRightTitle')->first();
        $twoCardsRightSubtitle = setting::where('meta_key', 'twoCardsRightSubtitle')->first();
        $twoCardsRightImage = setting::where('meta_key', 'twoCardsRightImage')->first();
        $twoCardsRightButton = setting::where('meta_key', 'twoCardsRightButton')->first();
        $twoCardsRightButtonLink = setting::where('meta_key', 'twoCardsRightButtonLink')->first();
        $twoCardsLeftTitle = setting::where('meta_key', 'twoCardsLeftTitle')->first();
        $twoCardsLeftSubtitle = setting::where('meta_key', 'twoCardsLeftSubtitle')->first();
        $twoCardsLeftImage = setting::where('meta_key', 'twoCardsLeftImage')->first();
        $twoCardsLeftButton = setting::where('meta_key', 'twoCardsLeftButton')->first();
        $twoCardsLeftButtonLink = setting::where('meta_key', 'twoCardsLeftButtonLink')->first();

        $serviceTitle1 = setting::where('meta_key', 'serviceTitle1')->first();
        $serviceSubTitle1 = setting::where('meta_key', 'serviceSubTitle1')->first();
        $serviceImage1 = setting::where('meta_key', 'serviceImage1')->first();
        $serviceTitle2 = setting::where('meta_key', 'serviceTitle2')->first();
        $serviceSubTitle2 = setting::where('meta_key', 'serviceSubTitle2')->first();
        $serviceImage2 = setting::where('meta_key', 'serviceImage2')->first();
        $serviceTitle3 = setting::where('meta_key', 'serviceTitle3')->first();
        $serviceSubTitle3 = setting::where('meta_key', 'serviceSubTitle3')->first();
        $serviceImage3 = setting::where('meta_key', 'serviceImage3')->first();
        $serviceTitle4 = setting::where('meta_key', 'serviceTitle4')->first();
        $serviceSubTitle4 = setting::where('meta_key', 'serviceSubTitle4')->first();
        $serviceImage4 = setting::where('meta_key', 'serviceImage4')->first();
        $serviceTitle5 = setting::where('meta_key', 'serviceTitle5')->first();
        $serviceSubTitle5 = setting::where('meta_key', 'serviceSubTitle5')->first();
        $serviceImage5 = setting::where('meta_key', 'serviceImage5')->first();

        $footerBrandName = setting::where('meta_key', 'footerBrandName')->first();
        $footerBrandDescription = setting::where('meta_key', 'footerBrandDescription')->first();
        $footerServicesTitle = setting::where('meta_key', 'footerServicesTitle')->first();
        $footerCategoriesTitle = setting::where('meta_key', 'footerCategoriesTitle')->first();
        $footerAboutTitle = setting::where('meta_key', 'footerAboutTitle')->first();
        $footerPhone = setting::where('meta_key', 'footerPhone')->first();
        $footerEmail = setting::where('meta_key', 'footerEmail')->first();
        $footerAddress = setting::where('meta_key', 'footerAddress')->first();
        $footerInstagram = setting::where('meta_key', 'footerInstagram')->first();
        $footerTelegram = setting::where('meta_key', 'footerTelegram')->first();
        $footerRubika = setting::where('meta_key', 'footerRubika')->first();
        $footerBale = setting::where('meta_key', 'footerBale')->first();
        $footerEitaa = setting::where('meta_key', 'footerEitaa')->first();
        $footerDesignerText = setting::where('meta_key', 'footerDesignerText')->first();
        $footerDesignerPhone = setting::where('meta_key', 'footerDesignerPhone')->first();
        $footerDesignerUrl = setting::where('meta_key', 'footerDesignerUrl')->first();
        $footerServices = setting::where('meta_key', 'footerServices')->first();
        $footerCategories = setting::where('meta_key', 'footerCategories')->first();

        $packTitle = setting::where('meta_key', 'packTitle')->first();
        $packSubtitle = setting::where('meta_key', 'packSubtitle')->first();
        $packLinkTitle = setting::where('meta_key', 'packLinkTitle')->first();
        $packLinkUrl = setting::where('meta_key', 'packLinkUrl')->first();

        $setting['categorys'] = $categorys;

        $setting['logo'] = $logo ? $logo->meta_value : null;
        $setting['heroBanner'] = $heroBanner ? $heroBanner->meta_value : null;
        $setting['heroTitle'] = $heroTitle ? $heroTitle->meta_value : null;
        $setting['heroSubtitle'] = $heroSubtitle ? $heroSubtitle->meta_value : null;
        $setting['heroPrimaryButton'] = $heroPrimaryButton ? $heroPrimaryButton->meta_value : null;
        $setting['heroPrimaryButtonLink'] = $heroPrimaryButtonLink ? $heroPrimaryButtonLink->meta_value : null;
        $setting['heroSecondaryButton'] = $heroSecondaryButton ? $heroSecondaryButton->meta_value : null;
        $setting['heroSecondaryButtonLink'] = $heroSecondaryButtonLink ? $heroSecondaryButtonLink->meta_value : null;


        $setting['categoryTitle']=$categoryTitle ? $categoryTitle->meta_value : null;
        $setting['subtitle_product_grid']=$subtitle_product_grid ? $subtitle_product_grid->meta_value : null;
        $setting['text']=$text ? $text->meta_value : null;
        $setting['textLink']=$textLink ? $textLink->meta_value : null;
        $setting['product_grid_title2']=$product_grid_title2 ? $product_grid_title2->meta_value : null;
        $setting['title_product_grid']=$title_product_grid ? $title_product_grid->meta_value : null;
        
        $setting['loginTitle']=$loginTitle ? $loginTitle->meta_value : null;
        $setting['loginSubTitle']=$loginSubTitle ? $loginSubTitle->meta_value : null;
        $setting['loginImage']=$loginImage ? $loginImage->meta_value : null;
        $setting['loginPhoneNumber']=$loginPhoneNumber ? $loginPhoneNumber->meta_value : null;

        $setting['signUpTitle']=$signUpTitle ? $signUpTitle->meta_value : null;
        $setting['SignUpSubTitle']=$SignUpSubTitle ? $SignUpSubTitle->meta_value : null;
        $setting['signUpImage']=$signUpImage ? $signUpImage->meta_value : null;
        $setting['SignUpPhoneNumber']=$SignUpPhoneNumber ? $SignUpPhoneNumber->meta_value : null;

        $setting['title_banner']=$title_banner ? $title_banner->meta_value : null;
        $setting['sub_title_banner']=$sub_title_banner ? $sub_title_banner->meta_value : null;
        $setting['button_banner']=$button_banner ? $button_banner->meta_value : null;
        $setting['link_button_banner']=$link_button_banner ? $link_button_banner->meta_value : null;
        $setting['between_banner']=$between_banner ? $between_banner->meta_value : null;

        $setting['product1_img']=$product1_img ? $product1_img->meta_value : null;
        $setting['product1_title']=$product1_title ? $product1_title->meta_value : null;
        $setting['product1_subtitle']=$product1_subtitle ? $product1_subtitle->meta_value : null;
        $setting['product1_button']=$product1_button ? $product1_button->meta_value : null;
        $setting['product1_button_link']=$product1_button_link ? $product1_button_link->meta_value : null;

        $setting['product2_img']=$product2_img ? $product2_img->meta_value : null;
        $setting['product2_title']=$product2_title ? $product2_title->meta_value : null;
        $setting['product2_subtitle']=$product2_subtitle ? $product2_subtitle->meta_value : null;
        $setting['product2_button']=$product2_button ? $product2_button->meta_value : null;
        $setting['product2_button_link']=$product2_button_link ? $product2_button_link->meta_value : null;

        $setting['product3_img']=$product3_img ? $product3_img->meta_value : null;
        $setting['product3_title']=$product3_title ? $product3_title->meta_value : null;
        $setting['product3_subtitle']=$product3_subtitle ? $product3_subtitle->meta_value : null;
        $setting['product3_button']=$product3_button ? $product3_button->meta_value : null;
        $setting['product3_button_link']=$product3_button_link ? $product3_button_link->meta_value : null;

        
        $setting['product4_img']=$product4_img ? $product4_img->meta_value : null;
        $setting['product4_title']=$product4_title ? $product4_title->meta_value : null;
        $setting['product4_subtitle']=$product4_subtitle ? $product4_subtitle->meta_value : null;
        $setting['product4_button']=$product4_button ? $product4_button->meta_value : null;
        $setting['product4_button_link']=$product4_button_link ? $product4_button_link->meta_value : null;
        
        
        $setting['topBanner']=$topBanner ? $topBanner->meta_value : null;
        $setting['topBannerLink']=$topBannerLink ? $topBannerLink->meta_value : null;
        $setting['secondBanner']=$secondBanner ? $secondBanner->meta_value : null;
        $setting['secondBannerTitle']=$secondBannerTitle ? $secondBannerTitle->meta_value : null;
        $setting['secondBannerSubtitle']=$secondBannerSubtitle ? $secondBannerSubtitle->meta_value : null;
        $setting['secondBannerButton']=$secondBannerButton ? $secondBannerButton->meta_value : null;
        $setting['secondBannerButtonLink']=$secondBannerButtonLink ? $secondBannerButtonLink->meta_value : null;
        $setting['rightBanner']=$rightBanner ? $rightBanner->meta_value : null;
        $setting['rightBannerLink']=$rightBannerLink ? $rightBannerLink->meta_value : null;
        $setting['leftBanner']=$leftBanner ? $leftBanner->meta_value : null;
        $setting['leftBannerTitle']=$leftBannerTitle ? $leftBannerTitle->meta_value : null;
        $setting['leftBannerSubtitle']=$leftBannerSubtitle ? $leftBannerSubtitle->meta_value : null;
        $setting['leftBannerButton']=$leftBannerButton ? $leftBannerButton->meta_value : null;

        $setting['titlenews']=$titlenews ? $titlenews->meta_value : null;
        $setting['newsbutton']=$newsbutton ? $newsbutton->meta_value : null;
        $setting['newsbuttonlink']=$newsbuttonlink ? $newsbuttonlink->meta_value : null;

        $setting['twoCardsSectionTitle'] =  $twoCardsSectionTitle ? $twoCardsSectionTitle->meta_value : null;
        $setting['twoCardsSectionLinkUrl'] =  $twoCardsSectionLinkUrl ? $twoCardsSectionLinkUrl->meta_value : null;
        $setting['twoCardsSectionLinkText'] =  $twoCardsSectionLinkText ? $twoCardsSectionLinkText->meta_value : null;
        $setting['twoCardsRightTitle'] =  $twoCardsRightTitle ? $twoCardsRightTitle->meta_value : null;
        $setting['twoCardsRightSubtitle'] =  $twoCardsRightSubtitle ? $twoCardsRightSubtitle->meta_value : null;
        $setting['twoCardsRightImage'] =  $twoCardsRightImage ? $twoCardsRightImage->meta_value : null;
        $setting['twoCardsRightButton'] =  $twoCardsRightButton ? $twoCardsRightButton->meta_value : null;
        $setting['twoCardsRightButtonLink'] =  $twoCardsRightButtonLink ? $twoCardsRightButtonLink->meta_value : null;
        $setting['twoCardsLeftTitle'] =  $twoCardsLeftTitle ? $twoCardsLeftTitle->meta_value : null;
        $setting['twoCardsLeftSubtitle'] =  $twoCardsLeftSubtitle ? $twoCardsLeftSubtitle->meta_value : null;
        $setting['twoCardsLeftImage'] =  $twoCardsLeftImage ? $twoCardsLeftImage->meta_value : null;
        $setting['twoCardsLeftButton'] =  $twoCardsLeftButton ? $twoCardsLeftButton->meta_value : null;
        $setting['twoCardsLeftButtonLink'] =  $twoCardsLeftButtonLink ? $twoCardsLeftButtonLink->meta_value : null;

        $setting['serviceTitle1'] = $serviceTitle1 ? $serviceTitle1->meta_value : null;
        $setting['serviceSubTitle1'] = $serviceSubTitle1 ? $serviceSubTitle1->meta_value : null;
        $setting['serviceImage1'] = $serviceImage1 ? $serviceImage1->meta_value : null;
        $setting['serviceTitle2'] = $serviceTitle2 ? $serviceTitle2->meta_value : null;
        $setting['serviceSubTitle2'] = $serviceSubTitle2 ? $serviceSubTitle2->meta_value : null;
        $setting['serviceImage2'] = $serviceImage2 ? $serviceImage2->meta_value : null;
        $setting['serviceTitle3'] = $serviceTitle3 ? $serviceTitle3->meta_value : null;
        $setting['serviceSubTitle3'] = $serviceSubTitle3 ? $serviceSubTitle3->meta_value : null;
        $setting['serviceImage3'] = $serviceImage3 ? $serviceImage3->meta_value : null;
        $setting['serviceTitle4'] = $serviceTitle4 ? $serviceTitle4->meta_value : null;
        $setting['serviceSubTitle4'] = $serviceSubTitle4 ? $serviceSubTitle4->meta_value : null;
        $setting['serviceImage4'] = $serviceImage4 ? $serviceImage4->meta_value : null;
        $setting['serviceTitle5'] = $serviceTitle5 ? $serviceTitle5->meta_value : null;
        $setting['serviceSubTitle5'] = $serviceSubTitle5 ? $serviceSubTitle5->meta_value : null;
        $setting['serviceImage5'] = $serviceImage5 ? $serviceImage5->meta_value : null;

        $setting['footerBrandName'] = $footerBrandName ? $footerBrandName->meta_value : null;
        $setting['footerBrandDescription'] = $footerBrandDescription ? $footerBrandDescription->meta_value : null;
        $setting['footerServicesTitle'] = $footerServicesTitle ? $footerServicesTitle->meta_value : null;
        $setting['footerCategoriesTitle'] = $footerCategoriesTitle ? $footerCategoriesTitle->meta_value : null;
        $setting['footerAboutTitle'] = $footerAboutTitle ? $footerAboutTitle->meta_value : null;
        $setting['footerPhone'] = $footerPhone ? $footerPhone->meta_value : null;
        $setting['footerEmail'] = $footerEmail ? $footerEmail->meta_value : null;
        $setting['footerAddress'] = $footerAddress ? $footerAddress->meta_value : null;
        $setting['footerInstagram'] = $footerInstagram ? $footerInstagram->meta_value : null;
        $setting['footerTelegram'] = $footerTelegram ? $footerTelegram->meta_value : null;
        $setting['footerRubika'] = $footerRubika ? $footerRubika->meta_value : null;
        $setting['footerBale'] = $footerBale ? $footerBale->meta_value : null;
        $setting['footerEitaa'] = $footerEitaa ? $footerEitaa->meta_value : null;
        $setting['footerDesignerText'] = $footerDesignerText ? $footerDesignerText->meta_value : null;
        $setting['footerDesignerPhone'] = $footerDesignerPhone ? $footerDesignerPhone->meta_value : null;
        $setting['footerDesignerUrl'] = $footerDesignerUrl ? $footerDesignerUrl->meta_value : null;
        $setting['footerServices'] = $footerServices ? json_decode($footerServices->meta_value) : null;
        $setting['footerCategories'] = $footerCategories ? json_decode($footerCategories->meta_value) : null;

        $setting['packTitle'] = $packTitle ? $packTitle->meta_value : null;
        $setting['packSubtitle'] = $packSubtitle ? $packSubtitle->meta_value : null;
        $setting['packLinkTitle'] = $packLinkTitle ? $packLinkTitle->meta_value : null;
        $setting['packLinkUrl'] = $packLinkUrl ? $packLinkUrl->meta_value : null;

        return $setting;
    }
    public static function document(){
        $setting = [];
        $logo = setting::where('meta_key', 'logo')->first();
        $categorys = category::where('show_in_home' , 1)->get();
        $footerBrandName = setting::where('meta_key', 'footerBrandName')->first();
        $footerBrandDescription = setting::where('meta_key', 'footerBrandDescription')->first();
        $footerServicesTitle = setting::where('meta_key', 'footerServicesTitle')->first();
        $footerCategoriesTitle = setting::where('meta_key', 'footerCategoriesTitle')->first();
        $footerAboutTitle = setting::where('meta_key', 'footerAboutTitle')->first();
        $footerPhone = setting::where('meta_key', 'footerPhone')->first();
        $footerEmail = setting::where('meta_key', 'footerEmail')->first();
        $footerAddress = setting::where('meta_key', 'footerAddress')->first();
        $footerInstagram = setting::where('meta_key', 'footerInstagram')->first();
        $footerTelegram = setting::where('meta_key', 'footerTelegram')->first();
        $footerEmailSocial = setting::where('meta_key', 'footerEmailSocial')->first();
        $footerCopyright = setting::where('meta_key', 'footerCopyright')->first();
        $footerDesignerText = setting::where('meta_key', 'footerDesignerText')->first();
        $footerDesignerPhone = setting::where('meta_key', 'footerDesignerPhone')->first();
        $footerDesignerUrl = setting::where('meta_key', 'footerDesignerUrl')->first();
        $footerServices = setting::where('meta_key', 'footerServices')->first();
        $footerCategories = setting::where('meta_key', 'footerCategories')->first();
        $topBanner = setting::where('meta_key', 'topBanner')->first();
        $topBannerLink = setting::where('meta_key', 'topBannerLink')->first();
        $footerRubika = setting::where('meta_key', 'footerRubika')->first();
        $footerBale = setting::where('meta_key', 'footerBale')->first();
        $footerEitaa = setting::where('meta_key', 'footerEitaa')->first();

        $initialPrice = setting::where('meta_key', 'initialPrice')->first();
        $pricePerWeight = setting::where('meta_key', 'pricePerWeight')->first();
        
        $serviceTitle1 = setting::where('meta_key', 'serviceTitle1')->first();
        $serviceSubTitle1 = setting::where('meta_key', 'serviceSubTitle1')->first();
        $serviceImage1 = setting::where('meta_key', 'serviceImage1')->first();
        $serviceTitle2 = setting::where('meta_key', 'serviceTitle2')->first();
        $serviceSubTitle2 = setting::where('meta_key', 'serviceSubTitle2')->first();
        $serviceImage2 = setting::where('meta_key', 'serviceImage2')->first();
        $serviceTitle3 = setting::where('meta_key', 'serviceTitle3')->first();
        $serviceSubTitle3 = setting::where('meta_key', 'serviceSubTitle3')->first();
        $serviceImage3 = setting::where('meta_key', 'serviceImage3')->first();
        $serviceTitle4 = setting::where('meta_key', 'serviceTitle4')->first();
        $serviceSubTitle4 = setting::where('meta_key', 'serviceSubTitle4')->first();
        $serviceImage4 = setting::where('meta_key', 'serviceImage4')->first();
        $serviceTitle5 = setting::where('meta_key', 'serviceTitle5')->first();
        $serviceSubTitle5 = setting::where('meta_key', 'serviceSubTitle5')->first();
        $serviceImage5 = setting::where('meta_key', 'serviceImage5')->first();

        $setting['categorys'] = $categorys;
        $setting['logo'] = $logo ? $logo->meta_value : null;
        $setting['topBanner']=$topBanner ? $topBanner->meta_value : null;
        $setting['topBannerLink']=$topBannerLink ? $topBannerLink->meta_value : null;
        $setting['footerBrandName'] = $footerBrandName ? $footerBrandName->meta_value : null;
        $setting['footerBrandDescription'] = $footerBrandDescription ? $footerBrandDescription->meta_value : null;
        $setting['footerServicesTitle'] = $footerServicesTitle ? $footerServicesTitle->meta_value : null;
        $setting['footerCategoriesTitle'] = $footerCategoriesTitle ? $footerCategoriesTitle->meta_value : null;
        $setting['footerAboutTitle'] = $footerAboutTitle ? $footerAboutTitle->meta_value : null;
        $setting['footerPhone'] = $footerPhone ? $footerPhone->meta_value : null;
        $setting['footerEmail'] = $footerEmail ? $footerEmail->meta_value : null;
        $setting['footerAddress'] = $footerAddress ? $footerAddress->meta_value : null;
        $setting['footerInstagram'] = $footerInstagram ? $footerInstagram->meta_value : null;
        $setting['footerTelegram'] = $footerTelegram ? $footerTelegram->meta_value : null;
        $setting['footerEmailSocial'] = $footerEmailSocial ? $footerEmailSocial->meta_value : null;
        $setting['footerCopyright'] = $footerCopyright ? $footerCopyright->meta_value : null;
        $setting['footerDesignerText'] = $footerDesignerText ? $footerDesignerText->meta_value : null;
        $setting['footerDesignerPhone'] = $footerDesignerPhone ? $footerDesignerPhone->meta_value : null;
        $setting['footerDesignerUrl'] = $footerDesignerUrl ? $footerDesignerUrl->meta_value : null;
        $setting['footerServices'] = $footerServices ? json_decode($footerServices->meta_value) : null;
        $setting['footerCategories'] = $footerCategories ? json_decode($footerCategories->meta_value) : null;
        $setting['footerRubika'] = $footerRubika ? $footerRubika->meta_value : null;
        $setting['footerBale'] = $footerBale ? $footerBale->meta_value : null;
        $setting['footerEitaa'] = $footerEitaa ? $footerEitaa->meta_value : null;
        
        $setting['serviceTitle1'] = $serviceTitle1 ? $serviceTitle1->meta_value : null;
        $setting['serviceSubTitle1'] = $serviceSubTitle1 ? $serviceSubTitle1->meta_value : null;
        $setting['serviceImage1'] = $serviceImage1 ? $serviceImage1->meta_value : null;
        $setting['serviceTitle2'] = $serviceTitle2 ? $serviceTitle2->meta_value : null;
        $setting['serviceSubTitle2'] = $serviceSubTitle2 ? $serviceSubTitle2->meta_value : null;
        $setting['serviceImage2'] = $serviceImage2 ? $serviceImage2->meta_value : null;
        $setting['serviceTitle3'] = $serviceTitle3 ? $serviceTitle3->meta_value : null;
        $setting['serviceSubTitle3'] = $serviceSubTitle3 ? $serviceSubTitle3->meta_value : null;
        $setting['serviceImage3'] = $serviceImage3 ? $serviceImage3->meta_value : null;
        $setting['serviceTitle4'] = $serviceTitle4 ? $serviceTitle4->meta_value : null;
        $setting['serviceSubTitle4'] = $serviceSubTitle4 ? $serviceSubTitle4->meta_value : null;
        $setting['serviceImage4'] = $serviceImage4 ? $serviceImage4->meta_value : null;
        $setting['serviceTitle5'] = $serviceTitle5 ? $serviceTitle5->meta_value : null;
        $setting['serviceSubTitle5'] = $serviceSubTitle5 ? $serviceSubTitle5->meta_value : null;
        $setting['serviceImage5'] = $serviceImage5 ? $serviceImage5->meta_value : null;


        $setting['initialPrice'] = $initialPrice ? $initialPrice->meta_value : null;
        $setting['pricePerWeight'] = $pricePerWeight ? $pricePerWeight->meta_value : null;
        return $setting;
    }
    public static function staticUsers(){
        return staticUser::all();
    } 
}