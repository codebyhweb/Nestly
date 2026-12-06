<?php

namespace app\controllers;

use core\Controller;
use core\Application;

class HomeController extends Controller
{
    public function index()
    {
        Application::$app->seo->setTitle('Verified Apartments & Roommates')
            ->setDescription('Find your next home with Nestly. We offer verified apartment listings and a secure roommate matching system for students and young professionals.')
            ->addSchema([
                "@context" => "https://schema.org",
                "@type" => "FAQPage",
                "mainEntity" => [
                    [
                        "@type" => "Question",
                        "name" => "What is Nestly?",
                        "acceptedAnswer" => [
                            "@type" => "Answer",
                            "text" => "Nestly is a trusted platform designed for students and young professionals to find verified apartments and compatible roommates safely."
                        ]
                    ],
                    [
                        "@type" => "Question",
                        "name" => "How does Nestly prevent scams?",
                        "acceptedAnswer" => [
                            "@type" => "Answer",
                            "text" => "We vet every property and agent, provide secure in-app communication, and use an escrow payment system to hold funds until you inspect the property."
                        ]
                    ],
                    [
                        "@type" => "Question",
                        "name" => "How do I find a roommate on Nestly?",
                        "acceptedAnswer" => [
                            "@type" => "Answer",
                            "text" => "You can post a roommate request or browse existing requests, filtering by lifestyle preferences, study habits, and budget."
                        ]
                    ]
                ]
            ]);

        return $this->render('home');
    }

    public function about()
    {
        Application::$app->seo->setTitle('About Us')
            ->setDescription('Learn more about Nestly, our mission to revolutionize student housing, and the team behind the platform.')
            ->addBreadcrumbs([
                ['name' => 'About Us', 'item' => 'https://nestly.example/about']
            ]);

        return $this->render('about');
    }

    public function howItWorks()
    {
        Application::$app->seo->setTitle('How Nestly Works - Secure Student Housing')
            ->setDescription('Learn how to find verified apartments and match with roommates in 4 safe steps. Nestly simplifies the rental process for students.')
            ->addBreadcrumbs([
                ['name' => 'How it Works', 'item' => 'https://nestly.example/how-it-works']
            ])
            ->addSchema([
                "@context" => "https://schema.org",
                "@type" => "HowTo",
                "name" => "How to rent an apartment on Nestly",
                "description" => "A step-by-step guide to finding and securing verified student housing safely.",
                "step" => [
                    [
                        "@type" => "HowToStep",
                        "name" => "Browse Verified Listings",
                        "text" => "Search through thousands of verified apartment listings that fit your budget and location preferences.",
                        "url" => "https://nestly.example/find-room"
                    ],
                    [
                        "@type" => "HowToStep",
                        "name" => "Chat Securely",
                        "text" => "Communicate with verified agents or potential roommates directly through our secure in-app messaging system.",
                        "url" => "https://nestly.example/me/messages"
                    ],
                    [
                        "@type" => "HowToStep",
                        "name" => "Pay via Escrow",
                        "text" => "Lock down your choice by paying securely. Your funds are held in escrow until you inspect the property.",
                        "url" => "https://nestly.example/me/escrow"
                    ],
                    [
                        "@type" => "HowToStep",
                        "name" => "Inspect and Move In",
                        "text" => "Physically inspect the property. Once you confirm everything is perfect, move in and start living better.",
                        "url" => "https://nestly.example/trust-safety"
                    ]
                ]
            ]);

        return $this->render('how-it-works');
    }

    public function pricing()
    {
        Application::$app->seo->setTitle('Pricing & Plans - Verified Listing Fees')
            ->setDescription('Affordable listing plans for verified agents and property owners. Start listing your properties on Nestly today.')
            ->addBreadcrumbs([
                ['name' => 'Pricing', 'item' => 'https://nestly.example/pricing']
            ]);

        return $this->render('pricing');
    }

    public function contact()
    {
        Application::$app->seo->setTitle('Contact Us')
            ->setDescription('Have questions or need help? Get in touch with our support team. We are here to help you with any housing or technical issues.')
            ->addBreadcrumbs([
                ['name' => 'Contact Us', 'item' => 'https://nestly.example/contact']
            ]);

        return $this->render('contact');
    }

    public function findRoom()
    {
        Application::$app->seo->setTitle('Find Verified Rooms & Apartments')
            ->setDescription('Browse thousands of verified apartment listings. filter by location, price, and amenities to find your perfect home.')
            ->setKeywords('apartments for rent, student housing, self-contained rooms, flatmates')
            ->addBreadcrumbs([
                ['name' => 'Find Room', 'item' => 'https://nestly.example/find-room']
            ]);

        return $this->render('find-room');
    }

    public function findRoommate()
    {
        Application::$app->seo->setTitle('Find Compatible Roommates')
            ->setDescription('Connect with like-minded roommates. Our matching system helps you find someone with similar lifestyles and preferences.')
            ->setKeywords('find roommates, shared apartments, roommate matching, flat share')
            ->addBreadcrumbs([
                ['name' => 'Find Roommate', 'item' => 'https://nestly.example/find-roommate']
            ]);

        return $this->render('find-roommate');
    }

    public function listProperty()
    {
        Application::$app->seo->setTitle('List Your Property')
            ->setDescription('Are you a verified agent or property owner? Reach thousands of serious renters by listing your properties on Nestly.')
            ->addBreadcrumbs([
                ['name' => 'List Property', 'item' => 'https://nestly.example/list-property']
            ]);

        return $this->render('list-property');
    }

    public function trustSafety()
    {
        Application::$app->seo->setTitle('Trust & Safety - Scam Protection for Renters')
            ->setDescription('Our commitment to your safety. Learn how Nestly protects you through verification, secure payments, and fraud detection.')
            ->addBreadcrumbs([
                ['name' => 'Trust & Safety', 'item' => 'https://nestly.example/trust-safety']
            ]);

        return $this->render('trust-safety');
    }

    public function careers()
    {
        Application::$app->seo->setTitle('Careers')
            ->setDescription('Join the team that is redefining student housing. Explore career opportunities at Nestly.')
            ->addBreadcrumbs([
                ['name' => 'Careers', 'item' => 'https://nestly.example/careers']
            ]);

        return $this->render('careers');
    }

    public function helpCenter()
    {
        Application::$app->seo->setTitle('Help Center')
            ->setDescription('Find answers to common questions, tutorials, and guides on how to use Nestly effectively.')
            ->addBreadcrumbs([
                ['name' => 'Help Center', 'item' => 'https://nestly.example/help-center']
            ]);

        return $this->render('help-center');
    }

    public function privacyPolicy()
    {
        Application::$app->seo->setTitle('Privacy Policy')
            ->setDescription('Learn how we collect, use, and protect your personal data at Nestly.')
            ->addBreadcrumbs([
                ['name' => 'Privacy Policy', 'item' => 'https://nestly.example/privacy-policy']
            ]);

        return $this->render('privacy-policy');
    }

    public function termsOfService()
    {
        Application::$app->seo->setTitle('Terms of Service')
            ->setDescription('The terms and conditions for using the Nestly platform.')
            ->addBreadcrumbs([
                ['name' => 'Terms of Service', 'item' => 'https://nestly.example/terms-of-service']
            ]);

        return $this->render('terms');
    }

    public function cookiePolicy()
    {
        Application::$app->seo->setTitle('Cookie Policy')
            ->setDescription('How we use cookies to improve your experience on Nestly.')
            ->addBreadcrumbs([
                ['name' => 'Cookie Policy', 'item' => 'https://nestly.example/cookie-policy']
            ]);

        return $this->render('cookie-policy');
    }

    public function escrowTerms()
    {
        Application::$app->seo->setTitle('Escrow Terms')
            ->setDescription('Learn how Nestly protects your inspection fees and deposits.')
            ->addBreadcrumbs([
                ['name' => 'Escrow Terms', 'item' => 'https://nestly.example/escrow-terms']
            ]);

        return $this->render('escrow-terms');
    }

    public function acceptableUse()
    {
        Application::$app->seo->setTitle('Acceptable Use Policy')
            ->setDescription('The rules for accessing and using the Nestly platform.')
            ->addBreadcrumbs([
                ['name' => 'Acceptable Use Policy', 'item' => 'https://nestly.example/acceptable-use']
            ]);

        return $this->render('acceptable-use');
    }

    public function security()
    {
        Application::$app->seo->setTitle('Security')
            ->setDescription('Our technical approach to keeping your data and transactions secure.')
            ->addBreadcrumbs([
                ['name' => 'Security', 'item' => 'https://nestly.example/security']
            ]);

        return $this->render('security');
    }

    public function listingPolicy()
    {
        Application::$app->seo->setTitle('Listing Policy')
            ->setDescription('Standards and rules for listing properties on Nestly.')
            ->addBreadcrumbs([
                ['name' => 'Listing Policy', 'item' => 'https://nestly.example/listing-policy']
            ]);

        return $this->render('listing-policy');
    }

    public function communityGuidelines()
    {
        Application::$app->seo->setTitle('Community Guidelines')
            ->setDescription('How we interact, respect, and build a safe community on Nestly.')
            ->addBreadcrumbs([
                ['name' => 'Community Guidelines', 'item' => 'https://nestly.example/community-guidelines']
            ]);

        return $this->render('community-guidelines');
    }
}
