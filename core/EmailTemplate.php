<?php

namespace core;

class EmailTemplate
{
    public static function render($title, $content, $actionText = '', $actionUrl = '')
    {
        $appName = "Nestly";
        $appUrl = rtrim(getenv('APP_URL') ?: 'http://localhost:7272', '/');
        $year = date('Y');

        $actionButton = '';
        if ($actionText && $actionUrl) {
            $actionButton = <<<HTML
            <div style="text-align: center; margin-top: 32px;">
                <a href="{$actionUrl}" style="display: inline-block; background-color: #6C3BFF; color: #ffffff; padding: 14px 32px; border-radius: 12px; font-weight: 600; text-decoration: none; font-size: 16px;">
                    {$actionText}
                </a>
            </div>
HTML;
        }

        return <<<HTML
<!DOCTYPE html>
<html lang="en" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="x-apple-disable-message-reformatting">
    <meta name="color-scheme" content="light dark">
    <meta name="supported-color-schemes" content="light dark">
    <title>{$title}</title>
    <style>
        :root {
            color-scheme: light dark;
            supported-color-schemes: light dark;
        }
        @media (prefers-color-scheme: dark) {
            .body {
                background-color: #0F172A !important;
            }
            .wrapper {
                background-color: transparent !important;
                border: none !important;
                color: #F8FAFC !important;
            }
            .text-main {
                color: #F8FAFC !important;
            }
            .text-muted {
                color: #94A3B8 !important;
            }
            .divider {
                border-top-color: #334155 !important;
            }
        }
    </style>
</head>
<body class="body" style="margin: 0; padding: 40px 10px; background-color: #ffffff; font-family: 'Plus Jakarta Sans', 'Google Sans', Roboto, Arial, sans-serif; -webkit-font-smoothing: antialiased;">
    <div style="max-width: 550px; margin: 0 auto;">
        <div class="wrapper" style="padding: 40px 20px; color: #1E293B;">
            
            <!-- Logo -->
            <div style="text-align: center; margin-bottom: 32px;">
                <a href="{$appUrl}" target="_blank" style="text-decoration: none;">
                    <img src="https://nestly.example/assets/logo.png" alt="Nestly" style="height: 36px; width: auto; max-width: 100%; border: 0;" />
                </a>
            </div>

            <!-- Title -->
            <h1 class="text-main" style="font-size: 24px; text-align: center; font-weight: 700; margin-bottom: 24px; margin-top: 0; letter-spacing: -0.02em; color: #0F172A;">
                {$title}
            </h1>

            <div class="divider" style="border-top: 1px solid #F1F5F9; margin-bottom: 32px;"></div>

            <!-- Content Area -->
            <div class="text-main" style="font-size: 16px; line-height: 1.6; color: #334155;">
                {$content}
            </div>

            {$actionButton}
            
            <!-- Notice -->
            <div class="text-muted" style="margin-top: 40px; font-size: 14px; color: #64748B; line-height: 1.5; text-align: center; border-top: 1px solid #F1F5F9; padding-top: 24px;">
                <p style="margin: 0;">If you didn't request this or don't recognize this activity, you can safely ignore this email.</p>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-muted" style="margin-top: 32px; text-align: center; font-size: 12px; color: #94A3B8; padding: 0 16px; line-height: 1.6;">
            <p style="margin: 0 0 8px 0;">
                You received this email because it's required for your account or a service you use on Nestly.
            </p>
            <p style="margin: 0; font-weight: 600;">
                © {$year} Nestly Inc. Lagos, Nigeria.
            </p>
        </div>
    </div>
</body>
</html>
HTML;
    }
}
