<?php $page_title = "FastAstro Chat"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="FastAstro Chat - Simple AI-powered chat interface">
    <title><?php echo $page_title; ?></title>
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <div class="cosmic-background">
        <div class="stars"></div>
        <div class="stars2"></div>
        <div class="stars3"></div>
    </div>

    <!-- Main Content -->
    <main id="main">
        <!-- Chat Section -->
        <section id="chat" class="section section-chat">
            <div class="container">
                <div class="chat-container">
                    <div class="chat-card">
                        <div class="chat-header">
                            <div class="cosmic-icon-small">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1" fill="none" opacity="0.6"/>
                                    <circle cx="12" cy="12" r="6" stroke="currentColor" stroke-width="1" fill="none" opacity="0.8"/>
                                    <circle cx="12" cy="12" r="2" fill="currentColor"/>
                                </svg>
                            </div>
                            <h2 class="chat-title">FastAstro</h2>
                        </div>
                        <div id="loading-overlay" class="loading-overlay">
                            <div class="loading-spinner">
                                <div class="spinner-orbit">
                                    <div class="spinner-center"></div>
                                    <div class="spinner-ring"></div>
                                    <div class="spinner-ring-2"></div>
                                    <div class="spinner-ring-3"></div>
                                </div>
                                <p class="loading-text">Connecting to FastAstro...</p>
                            </div>
                        </div>
                        <iframe 
                            src="https://udify.app/chatbot/pK5Ds0PymcfuuxSO"
                            class="chat-iframe"
                            title="FastAstro Chat"
                            onload="hideLoading()">
                        </iframe>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <script src="assets/js/script.js"></script>
</body>
</html>