<?php

namespace App\classes;
use App\Models\setting;
use App\Models\staticUser;
use App\Models\product;
use App\Models\pack;
use App\Models\ProductFeatureValue;
use Log;
use Hekmatinasser\Verta\Verta;

class homeSetting{
    public static function all(){
        self::checkThirdPrices();
        $setting = [];
        $logo = setting::where('meta_key', 'logo')->first();
        $heroBanner = setting::where('meta_key', 'heroBanner')->first();
        $heroTitle = setting::where('meta_key', 'heroTitle')->first();
        $heroSubtitle = setting::where('meta_key', 'heroSubtitle')->first();
        $heroPrimaryButton = setting::where('meta_key', 'heroPrimaryButton')->first();
        $heroPrimaryButtonLink = setting::where('meta_key', 'heroPrimaryButtonLink')->first();
        $heroSecondaryButton = setting::where('meta_key', 'heroSecondaryButton')->first();
        $heroSecondaryButtonLink = setting::where('meta_key', 'heroSecondaryButtonLink')->first();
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

        $categoryImg1 = setting::where('meta_key', 'categoryImg1')->first();
        $svgCategory1 = setting::where('meta_key', 'svgCategory1')->first();
        $categroyTitle1 = setting::where('meta_key', 'categroyTitle1')->first();
        $subTitleCategory1 = setting::where('meta_key', 'subTitleCategory1')->first();
        $categoryLink1 = setting::where('meta_key', 'categoryLink1')->first();
        
        $categoryImg2 = setting::where('meta_key', 'categoryImg2')->first();
        $svgCategory2 = setting::where('meta_key', 'svgCategory2')->first();
        $categroyTitle2 = setting::where('meta_key', 'categroyTitle2')->first();
        $subTitleCategory2 = setting::where('meta_key', 'subTitleCategory2')->first();
        $categoryLink2 = setting::where('meta_key', 'categoryLink2')->first();
        
        $categoryImg3 = setting::where('meta_key', 'categoryImg3')->first();
        $svgCategory3 = setting::where('meta_key', 'svgCategory3')->first();
        $categroyTitle3 = setting::where('meta_key', 'categroyTitle3')->first();
        $subTitleCategory3 = setting::where('meta_key', 'subTitleCategory3')->first();
        $categoryLink3 = setting::where('meta_key', 'categoryLink3')->first();
        
        $categoryImg4 = setting::where('meta_key', 'categoryImg4')->first();
        $svgcategory4 = setting::where('meta_key', 'svgcategory4')->first();
        $categroyTitle4 = setting::where('meta_key', 'categroyTitle4')->first();
        $subTitleCategory4 = setting::where('meta_key', 'subTitleCategory4')->first();
        $categoryLink4 = setting::where('meta_key', 'categoryLink4')->first();
        
        $categoryImg5 = setting::where('meta_key', 'categoryImg5')->first();
        $svgCategory5 = setting::where('meta_key', 'svgCategory5')->first();
        $categroyTitle5 = setting::where('meta_key', 'categroyTitle5')->first();
        $subTitleCategory5 = setting::where('meta_key', 'subTitleCategory5')->first();
        $categoryLink5 = setting::where('meta_key', 'categoryLink5')->first();
        
        $categoryImg6 = setting::where('meta_key', 'categoryImg6')->first();
        $svgCategory6 = setting::where('meta_key', 'svgCategory6')->first();
        $categroyTitle6 = setting::where('meta_key', 'categroyTitle6')->first();
        $subTitleCategory6 = setting::where('meta_key', 'subTitleCategory6')->first();
        $categoryLink6 = setting::where('meta_key', 'categoryLink6')->first();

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
        
        $loginTitle = setting::where('meta_key', 'loginTitle')->first();
        $loginSubTitle = setting::where('meta_key', 'loginSubTitle')->first();
        $loginImage = setting::where('meta_key', 'loginImage')->first();
        $loginPhoneNumber = setting::where('meta_key', 'loginPhoneNumber')->first();
        $signUpTitle = setting::where('meta_key', 'signUpTitle')->first();
        $SignUpSubTitle = setting::where('meta_key', 'SignUpSubTitle')->first();
        $signUpImage = setting::where('meta_key', 'signUpImage')->first();
        $SignUpPhoneNumber = setting::where('meta_key', 'SignUpPhoneNumber')->first();
        $rulesAndRegulations = setting::where('meta_key', 'rulesAndRegulations')->first();
        
        $contactUsTitle = setting::where('meta_key', 'contactUsTitle')->first();
        $contactUsSubTitle = setting::where('meta_key', 'contactUsSubTitle')->first();
        $contactUsPhoneNumber = setting::where('meta_key', 'contactUsPhoneNumber')->first();
        $contactUsEmail = setting::where('meta_key', 'contactUsEmail')->first();
        
        $setting['logo'] = $logo ? $logo->meta_value : null;
        $setting['heroBanner'] = $heroBanner ? $heroBanner->meta_value : null;
        $setting['heroTitle'] = $heroTitle ? $heroTitle->meta_value : null;
        $setting['heroSubtitle'] = $heroSubtitle ? $heroSubtitle->meta_value : null;
        $setting['heroPrimaryButton'] = $heroPrimaryButton ? $heroPrimaryButton->meta_value : null;
        $setting['heroPrimaryButtonLink'] = $heroPrimaryButtonLink ? $heroPrimaryButtonLink->meta_value : null;
        $setting['heroSecondaryButton'] = $heroSecondaryButton ? $heroSecondaryButton->meta_value : null;
        $setting['heroSecondaryButtonLink'] = $heroSecondaryButtonLink ? $heroSecondaryButtonLink->meta_value : null;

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
        $setting['leftBannerButtonLink']=$leftBannerButtonLink ? $leftBannerButtonLink->meta_value : null;
        
        $setting['categoryImg1']=$categoryImg1 ? $categoryImg1->meta_value : null;
        $setting['svgCategory1']=$svgCategory1 ? $svgCategory1->meta_value : null;
        $setting['categroyTitle1']=$categroyTitle1 ? $categroyTitle1->meta_value : null;
        $setting['subTitleCategory1']=$subTitleCategory1 ? $subTitleCategory1->meta_value : null;
        $setting['categoryLink1']=$categoryLink1 ? $categoryLink1->meta_value1 : null;
        
        $setting['categoryImg2']=$categoryImg2 ? $categoryImg2->meta_value : null;
        $setting['svgCategory2']=$svgCategory2 ? $svgCategory2->meta_value : null;
        $setting['categroyTitle2']=$categroyTitle2 ? $categroyTitle2->meta_value : null;
        $setting['subTitleCategory2']=$subTitleCategory2 ? $subTitleCategory2->meta_value : null;
        $setting['categoryLink2']=$categoryLink2 ? $categoryLink2->meta_value : null;
        
        $setting['categoryImg3']=$categoryImg3 ? $categoryImg3->meta_value : null;
        $setting['svgCategory3']=$svgCategory3 ? $svgCategory3->meta_value : null;
        $setting['categroyTitle3']=$categroyTitle3 ? $categroyTitle3->meta_value : null;
        $setting['subTitleCategory3']=$subTitleCategory3 ? $subTitleCategory3->meta_value : null;
        $setting['categoryLink3']=$categoryLink3 ? $categoryLink3->meta_value : null;
        
        $setting['categoryImg4']=$categoryImg4 ? $categoryImg4->meta_value : null;
        $setting['svgcategory4']=$svgcategory4 ? $svgcategory4->meta_value : null;
        $setting['categroyTitle4']=$categroyTitle4 ? $categroyTitle4->meta_value : null;
        $setting['subTitleCategory4']=$subTitleCategory4 ? $subTitleCategory4->meta_value : null;
        $setting['categoryLink4']=$categoryLink4 ? $categoryLink4->meta_value : null;
        
        $setting['categoryImg5']=$categoryImg5 ? $categoryImg5->meta_value : null;
        $setting['svgCategory5']=$svgCategory5 ? $svgCategory5->meta_value : null;
        $setting['categroyTitle5']=$categroyTitle5 ? $categroyTitle5->meta_value : null;
        $setting['subTitleCategory5']=$subTitleCategory5 ? $subTitleCategory5->meta_value : null;
        $setting['categoryLink5']=$categoryLink5 ? $categoryLink5->meta_value : null;
        
        $setting['categoryImg6']=$categoryImg6 ? $categoryImg6->meta_value : null;
        $setting['svgCategory6']=$svgCategory6 ? $svgCategory6->meta_value : null;
        $setting['categroyTitle6']=$categroyTitle6 ? $categroyTitle6->meta_value : null;
        $setting['subTitleCategory6']=$subTitleCategory6 ? $subTitleCategory6->meta_value : null;
        $setting['categoryLink6']=$categoryLink6 ? $categoryLink6->meta_value : null;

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
        
        $setting['loginTitle'] = $loginTitle ? $loginTitle->meta_value : null;
        $setting['loginSubTitle'] = $loginSubTitle ? $loginSubTitle->meta_value : null;
        $setting['loginImage'] = $loginImage ? $loginImage->meta_value : null;
        $setting['loginPhoneNumber'] = $loginPhoneNumber ? $loginPhoneNumber->meta_value : null;
        $setting['signUpTitle'] = $signUpTitle ? $signUpTitle->meta_value : null;
        $setting['SignUpSubTitle'] = $SignUpSubTitle ? $SignUpSubTitle->meta_value : null;
        $setting['signUpImage'] = $signUpImage ? $signUpImage->meta_value : null;
        $setting['SignUpPhoneNumber'] = $SignUpPhoneNumber ? $SignUpPhoneNumber->meta_value : null;
        $setting['rulesAndRegulations'] = $rulesAndRegulations ? $rulesAndRegulations->meta_value : null;
        
        $setting['contactUsTitle'] = $contactUsTitle ? $contactUsTitle->meta_value : null;
        $setting['contactUsSubTitle'] = $contactUsSubTitle ? $contactUsSubTitle->meta_value : null;
        $setting['contactUsPhoneNumber'] = $contactUsPhoneNumber ? $contactUsPhoneNumber->meta_value : null;
        $setting['contactUsEmail'] = $contactUsEmail ? $contactUsEmail->meta_value : null;
        
        return $setting;
    }
    public static function document(){
        self::checkThirdPrices();
        $setting = [];
        $logo = setting::where('meta_key', 'logo')->first();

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

        $loginTitle = setting::where('meta_key', 'loginTitle')->first();
        $loginSubTitle = setting::where('meta_key', 'loginSubTitle')->first();
        $loginImage = setting::where('meta_key', 'loginImage')->first();
        $loginPhoneNumber = setting::where('meta_key', 'loginPhoneNumber')->first();
        $signUpTitle = setting::where('meta_key', 'signUpTitle')->first();
        $SignUpSubTitle = setting::where('meta_key', 'SignUpSubTitle')->first();
        $signUpImage = setting::where('meta_key', 'signUpImage')->first();
        $SignUpPhoneNumber = setting::where('meta_key', 'SignUpPhoneNumber')->first();
        
        $contactUsTitle = setting::where('meta_key', 'contactUsTitle')->first();
        $contactUsSubTitle = setting::where('meta_key', 'contactUsSubTitle')->first();
        $contactUsPhoneNumber = setting::where('meta_key', 'contactUsPhoneNumber')->first();
        $contactUsEmail = setting::where('meta_key', 'contactUsEmail')->first();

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


        $setting['initialPrice'] = $initialPrice ? $initialPrice->meta_value : null;
        $setting['pricePerWeight'] = $pricePerWeight ? $pricePerWeight->meta_value : null;

        $setting['loginTitle'] = $loginTitle ? $loginTitle->meta_value : null;
        $setting['loginSubTitle'] = $loginSubTitle ? $loginSubTitle->meta_value : null;
        $setting['loginImage'] = $loginImage ? $loginImage->meta_value : null;
        $setting['loginPhoneNumber'] = $loginPhoneNumber ? $loginPhoneNumber->meta_value : null;
        $setting['signUpTitle'] = $signUpTitle ? $signUpTitle->meta_value : null;
        $setting['SignUpSubTitle'] = $SignUpSubTitle ? $SignUpSubTitle->meta_value : null;
        $setting['signUpImage'] = $signUpImage ? $signUpImage->meta_value : null;
        $setting['SignUpPhoneNumber'] = $SignUpPhoneNumber ? $SignUpPhoneNumber->meta_value : null;
        
        $setting['contactUsTitle'] = $contactUsTitle ? $contactUsTitle->meta_value : null;
        $setting['contactUsSubTitle'] = $contactUsSubTitle ? $contactUsSubTitle->meta_value : null;
        $setting['contactUsPhoneNumber'] = $contactUsPhoneNumber ? $contactUsPhoneNumber->meta_value : null;
        $setting['contactUsEmail'] = $contactUsEmail ? $contactUsEmail->meta_value : null;
        
        return $setting;
    }
    public static function staticUsers(){
        self::checkThirdPrices();
        return staticUser::all();
    } 
    public static function checkThirdPrices(){
        $products=product::whereNotNull('third_price')->get();
        $packs=pack::whereNotNull('third_price')->get();
        $features=ProductFeatureValue::whereNotNull('third_price')->get();
        // dd($products, $packs, $features);

        $today = Verta::now();
        foreach ($products as $product) {
            $startDate = str_replace(
                ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'],
                ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'],
                $product->thirdPrice_startDate
            );
    
            $endDate = str_replace(
                ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'],
                ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'],
                $product->thirdPrice_endDate
            );
    
            if($product->thirdPrice_startDate!=null && $product->thirdPrice_endDate!=null){
                $startDate = Verta::parse($startDate);
                $endDate = Verta::parse($endDate);
                if (!$today->between($startDate, $endDate)) {
                    $product->third_price=null;
                    $product->thirdPrice_startDate=null;
                    $product->thirdPrice_endDate=null;
                    $product->save();
                    // dd($product);
                }
            }
            
        }
        foreach ($packs as $pack) {
            $startDate = str_replace(
                ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'],
                ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'],
                $pack->thirdPrice_startDate
            );
    
            $endDate = str_replace(
                ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'],
                ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'],
                $pack->thirdPrice_endDate
            );
    
            if($pack->thirdPrice_startDate!=null && $pack->thirdPrice_endDate!=null){
                $startDate = Verta::parse($startDate);
                $endDate = Verta::parse($endDate);
                if (!$today->between($startDate, $endDate)) {
                    $pack->third_price=null;
                    $pack->thirdPrice_startDate=null;
                    $pack->thirdPrice_endDate=null;
                    $pack->save();
                }
            }
            
        }
        foreach ($features as $feature) {
            $startDate = str_replace(
                ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'],
                ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'],
                $feature->thirdPrice_startDate
            );
    
            $endDate = str_replace(
                ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'],
                ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'],
                $feature->thirdPrice_endDate
            );
    
            if($feature->thirdPrice_startDate!=null && $feature->thirdPrice_endDate!=null){
                $startDate = Verta::parse($startDate);
                $endDate = Verta::parse($endDate);
                if (!$today->between($startDate, $endDate)) {
                    $feature->third_price=null;
                    $feature->thirdPrice_startDate=null;
                    $feature->thirdPrice_endDate=null;
                    $feature->save();
                }
            }
        }
        // dd($products, $packs, $features);
    }

}