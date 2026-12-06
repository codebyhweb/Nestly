<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php 
    if (isset($this->title)) {
        \core\Application::$app->seo->setTitle($this->title);
    }
    echo \core\Application::$app->seo->render(); 
    ?>
    <link rel="icon" type="image/png" href="/assets/favicon.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#6C3BFF',
                        secondary: '#F0F6FC',
                        accent: '#22C55E',
                        alert: '#EF4444',
                        dark: {
                            DEFAULT: '#020617',
                            muted: '#4B5563',
                            subtle: '#9CA3AF'
                        },
                        light: {
                            DEFAULT: '#FFFFFF',
                            surface: '#FAFAFA',
                            elevated: '#F3F4F6'
                        },
                        // Keep 'brand' for compatibility with existing auth views, but map to primary
                        brand: {
                            DEFAULT: '#6C3BFF',
                            50: '#F0F6FC',
                            500: '#6C3BFF',
                            600: '#582CFF',
                            900: '#020617',
                        }
                    },
                    fontFamily: {
                        jakarta: ['"Plus Jakarta Sans"', 'sans-serif'],
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    borderRadius: {
                        'nestly': '15px',
                    }
                }
            }
        }
    </script>
</head>
<body class="font-sans antialiased text-gray-800 bg-white flex min-h-screen">
    <?php include_once '_alerts.php'; ?>

    {{content}}

    <script>
        document.addEventListener('submit', function(e) {
            const form = e.target;
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn && !submitBtn.hasAttribute('data-no-loader')) {
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-70', 'cursor-not-allowed');
                
                // Add spinner if not already there
                if (!submitBtn.querySelector('.loading-spinner')) {
                    const originalText = submitBtn.innerHTML;
                    submitBtn.innerHTML = `
                        <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline-block loading-spinner" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        ${originalText}
                    `;
                }
            }
        });
    </script>
</body>
</html>
