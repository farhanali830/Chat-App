<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="ChatApp Specification - A modern real-time messaging platform">

        <title>ChatApp | Specification</title>

        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
        
        <!-- Font Awesome Icons -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <!-- Styles -->
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }
            
            :root {
                --primary: #4361ee;
                --primary-dark: #3a56d4;
                --secondary: #7209b7;
                --accent: #f72585;
                --success: #4cc9f0;
                --light: #f8f9fa;
                --dark: #212529;
                --gray: #6c757d;
                --gray-light: #e9ecef;
                --card-bg: #ffffff;
                --border-radius: 16px;
                --shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
                --shadow-lg: 0 20px 60px rgba(0, 0, 0, 0.12);
                --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }
            
            [data-theme="dark"] {
                --primary: #5a6ef0;
                --primary-dark: #4a5ce0;
                --secondary: #8a2be2;
                --accent: #ff4081;
                --light: #121212;
                --dark: #f8f9fa;
                --gray: #adb5bd;
                --gray-light: #2d2d2d;
                --card-bg: #1e1e1e;
                --shadow: 0 10px 40px rgba(0, 0, 0, 0.25);
                --shadow-lg: 0 20px 60px rgba(0, 0, 0, 0.35);
            }
            
            body {
                font-family: 'Inter', sans-serif;
                background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
                color: var(--dark);
                line-height: 1.6;
                min-height: 100vh;
                transition: var(--transition);
            }
            
            [data-theme="dark"] body {
                background: linear-gradient(135deg, #0f0f23 0%, #1a1a2e 100%);
            }
            
            .container {
                max-width: 1200px;
                margin: 0 auto;
                padding: 0 20px;
            }
            
            /* Header & Navigation */
            .header {
                padding: 20px 0;
                position: sticky;
                top: 0;
                z-index: 100;
                backdrop-filter: blur(10px);
                background: rgba(255, 255, 255, 0.85);
                border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            }
            
            [data-theme="dark"] .header {
                background: rgba(30, 30, 30, 0.85);
                border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            }
            
            .nav-container {
                display: flex;
                justify-content: space-between;
                align-items: center;
            }
            
            .logo {
                display: flex;
                align-items: center;
                gap: 12px;
                font-weight: 800;
                font-size: 1.8rem;
                color: var(--primary);
                text-decoration: none;
            }
            
            .logo-icon {
                width: 40px;
                height: 40px;
                background: linear-gradient(135deg, var(--primary), var(--secondary));
                border-radius: 12px;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
            }
            
            .nav-links {
                display: flex;
                gap: 20px;
                align-items: center;
            }
            
            .nav-link {
                color: var(--gray);
                text-decoration: none;
                font-weight: 500;
                padding: 8px 16px;
                border-radius: 10px;
                transition: var(--transition);
                display: flex;
                align-items: center;
                gap: 8px;
            }
            
            .nav-link:hover {
                color: var(--primary);
                background: rgba(67, 97, 238, 0.1);
            }
            
            .btn-primary {
                background: linear-gradient(135deg, var(--primary), var(--secondary));
                color: white;
                padding: 10px 24px;
                border-radius: 10px;
                text-decoration: none;
                font-weight: 600;
                transition: var(--transition);
                border: none;
                cursor: pointer;
                display: flex;
                align-items: center;
                gap: 8px;
            }
            
            .btn-primary:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 20px rgba(67, 97, 238, 0.3);
            }
            
            .theme-toggle {
                background: var(--gray-light);
                border: none;
                width: 44px;
                height: 44px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                transition: var(--transition);
                color: var(--gray);
            }
            
            .theme-toggle:hover {
                background: var(--primary);
                color: white;
            }
            
            /* Hero Section */
            .hero {
                padding: 80px 0 60px;
                text-align: center;
            }
            
            .hero-title {
                font-size: 3.5rem;
                font-weight: 800;
                margin-bottom: 20px;
                background: linear-gradient(135deg, var(--primary), var(--accent));
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
                line-height: 1.2;
            }
            
            .hero-subtitle {
                font-size: 1.2rem;
                color: var(--gray);
                max-width: 700px;
                margin: 0 auto 40px;
            }
            
            .feature-tags {
                display: flex;
                justify-content: center;
                flex-wrap: wrap;
                gap: 12px;
                margin-top: 30px;
            }
            
            .feature-tag {
                background: rgba(67, 97, 238, 0.1);
                color: var(--primary);
                padding: 8px 20px;
                border-radius: 50px;
                font-weight: 600;
                font-size: 0.9rem;
                display: flex;
                align-items: center;
                gap: 8px;
            }
            
            /* Chat Preview Section */
            .chat-preview-section {
                padding: 60px 0;
            }
            
            .section-title {
                font-size: 2.2rem;
                font-weight: 700;
                margin-bottom: 40px;
                text-align: center;
                color: var(--dark);
            }
            
            .chat-preview-container {
                display: flex;
                justify-content: center;
                margin-bottom: 60px;
            }
            
            .chat-preview {
                background: var(--card-bg);
                border-radius: var(--border-radius);
                box-shadow: var(--shadow-lg);
                width: 100%;
                max-width: 400px;
                overflow: hidden;
                border: 1px solid rgba(0, 0, 0, 0.05);
            }
            
            [data-theme="dark"] .chat-preview {
                border: 1px solid rgba(255, 255, 255, 0.05);
            }
            
            .chat-header {
                background: linear-gradient(135deg, var(--primary), var(--secondary));
                color: white;
                padding: 20px;
                display: flex;
                align-items: center;
                justify-content: space-between;
            }
            
            .chat-header-info {
                display: flex;
                align-items: center;
                gap: 12px;
            }
            
            .chat-avatar {
                width: 40px;
                height: 40px;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.2);
                display: flex;
                align-items: center;
                justify-content: center;
                font-weight: bold;
            }
            
            .chat-title {
                font-weight: 600;
                font-size: 1.1rem;
            }
            
            .chat-status {
                display: flex;
                align-items: center;
                gap: 6px;
                font-size: 0.85rem;
                opacity: 0.9;
            }
            
            .status-indicator {
                width: 8px;
                height: 8px;
                background: #4ade80;
                border-radius: 50%;
            }
            
            .chat-messages {
                padding: 20px;
                height: 320px;
                overflow-y: auto;
                background: var(--light);
            }
            
            [data-theme="dark"] .chat-messages {
                background: #252525;
            }
            
            .message {
                margin-bottom: 16px;
                display: flex;
                flex-direction: column;
                max-width: 80%;
            }
            
            .message.received {
                align-self: flex-start;
            }
            
            .message.sent {
                align-self: flex-end;
                align-items: flex-end;
            }
            
            .message-sender {
                font-size: 0.85rem;
                font-weight: 600;
                margin-bottom: 4px;
                color: var(--gray);
            }
            
            .message.received .message-sender {
                color: var(--primary);
            }
            
            .message-content {
                padding: 12px 16px;
                border-radius: 18px;
                font-size: 0.95rem;
                line-height: 1.4;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            }
            
            .message.received .message-content {
                background: var(--card-bg);
                border-bottom-left-radius: 4px;
                color: var(--dark);
            }
            
            .message.sent .message-content {
                background: linear-gradient(135deg, var(--primary), var(--secondary));
                color: white;
                border-bottom-right-radius: 4px;
            }
            
            .message-time {
                font-size: 0.75rem;
                color: var(--gray);
                margin-top: 4px;
            }
            
            .chat-input-area {
                padding: 20px;
                border-top: 1px solid var(--gray-light);
                display: flex;
                gap: 12px;
            }
            
            .chat-input {
                flex: 1;
                padding: 12px 16px;
                border-radius: 10px;
                border: 1px solid var(--gray-light);
                background: var(--card-bg);
                color: var(--dark);
                font-family: 'Inter', sans-serif;
                transition: var(--transition);
            }
            
            .chat-input:focus {
                outline: none;
                border-color: var(--primary);
                box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
            }
            
            .send-btn {
                background: linear-gradient(135deg, var(--primary), var(--secondary));
                color: white;
                border: none;
                width: 44px;
                height: 44px;
                border-radius: 10px;
                display: flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                transition: var(--transition);
            }
            
            .send-btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 6px 12px rgba(67, 97, 238, 0.3);
            }
            
            /* Specification Section */
            .spec-section {
                padding: 60px 0;
            }
            
            .spec-grid {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
                gap: 30px;
                margin-top: 40px;
            }
            
            .spec-card {
                background: var(--card-bg);
                border-radius: var(--border-radius);
                padding: 30px;
                box-shadow: var(--shadow);
                transition: var(--transition);
                border: 1px solid rgba(0, 0, 0, 0.03);
            }
            
            [data-theme="dark"] .spec-card {
                border: 1px solid rgba(255, 255, 255, 0.03);
            }
            
            .spec-card:hover {
                transform: translateY(-8px);
                box-shadow: var(--shadow-lg);
            }
            
            .spec-icon {
                width: 60px;
                height: 60px;
                border-radius: 16px;
                background: linear-gradient(135deg, var(--primary), var(--secondary));
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-size: 1.5rem;
                margin-bottom: 20px;
            }
            
            .spec-title {
                font-size: 1.3rem;
                font-weight: 700;
                margin-bottom: 12px;
                color: var(--dark);
            }
            
            .spec-desc {
                color: var(--gray);
                margin-bottom: 20px;
                line-height: 1.6;
            }
            
            .spec-features {
                list-style: none;
            }
            
            .spec-features li {
                padding: 8px 0;
                border-bottom: 1px solid var(--gray-light);
                color: var(--dark);
                display: flex;
                align-items: center;
                gap: 10px;
            }
            
            .spec-features li:last-child {
                border-bottom: none;
            }
            
            .spec-features i {
                color: var(--primary);
            }
            
            /* Screenshots Section */
            .screenshots-section {
                padding: 60px 0;
            }
            
            .screenshot-grid {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
                gap: 30px;
                margin-top: 40px;
            }
            
            .screenshot-card {
                background: var(--card-bg);
                border-radius: var(--border-radius);
                overflow: hidden;
                box-shadow: var(--shadow);
                transition: var(--transition);
            }
            
            .screenshot-card:hover {
                transform: translateY(-5px);
                box-shadow: var(--shadow-lg);
            }
            
            .screenshot-img {
                height: 200px;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-size: 3rem;
            }
            
            .screenshot-info {
                padding: 20px;
            }
            
            .screenshot-title {
                font-weight: 600;
                font-size: 1.1rem;
                margin-bottom: 10px;
                color: var(--dark);
            }
            
            .screenshot-desc {
                color: var(--gray);
                font-size: 0.9rem;
                line-height: 1.5;
            }
            
            /* Footer */
            .footer {
                padding: 40px 0;
                border-top: 1px solid var(--gray-light);
                margin-top: 60px;
            }
            
            .footer-content {
                display: flex;
                justify-content: space-between;
                align-items: center;
                flex-wrap: wrap;
                gap: 20px;
            }
            
            .footer-logo {
                display: flex;
                align-items: center;
                gap: 12px;
                font-weight: 700;
                font-size: 1.5rem;
                color: var(--primary);
            }
            
            .social-links {
                display: flex;
                gap: 16px;
            }
            
            .social-link {
                width: 40px;
                height: 40px;
                border-radius: 50%;
                background: var(--gray-light);
                display: flex;
                align-items: center;
                justify-content: center;
                color: var(--gray);
                text-decoration: none;
                transition: var(--transition);
            }
            
            .social-link:hover {
                background: var(--primary);
                color: white;
                transform: translateY(-3px);
            }
            
            .footer-text {
                color: var(--gray);
                font-size: 0.9rem;
                text-align: center;
                width: 100%;
                margin-top: 20px;
            }
            
            /* Responsive Design */
            @media (max-width: 768px) {
                .hero-title {
                    font-size: 2.5rem;
                }
                
                .nav-links {
                    display: none;
                }
                
                .spec-grid, .screenshot-grid {
                    grid-template-columns: 1fr;
                }
                
                .footer-content {
                    flex-direction: column;
                    text-align: center;
                }
            }
            
            /* Animations */
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(20px); }
                to { opacity: 1; transform: translateY(0); }
            }
            
            .fade-in {
                animation: fadeIn 0.6s ease forwards;
            }
            
            .delay-1 { animation-delay: 0.1s; }
            .delay-2 { animation-delay: 0.2s; }
            .delay-3 { animation-delay: 0.3s; }
            .delay-4 { animation-delay: 0.4s; }
            
            /* Scrollbar Styling */
            ::-webkit-scrollbar {
                width: 8px;
            }
            
            ::-webkit-scrollbar-track {
                background: var(--gray-light);
                border-radius: 4px;
            }
            
            ::-webkit-scrollbar-thumb {
                background: var(--primary);
                border-radius: 4px;
            }
        </style>
    </head>
    <body>
        <!-- Header -->
        <header class="header">
            <div class="container">
                <div class="nav-container">
                    <a href="#" class="logo">
                        <div class="logo-icon">
                            <i class="fas fa-comments"></i>
                        </div>
                        ChatApp
                    </a>
                    
                    <div class="nav-links">
                        <a href="#" class="nav-link">
                            <i class="fas fa-home"></i> Home
                        </a>
                        <a href="#" class="nav-link">
                            <i class="fas fa-book"></i> Documentation
                        </a>
                        <a href="#" class="nav-link">
                            <i class="fas fa-code"></i> API
                        </a>
                        <a href="#" class="nav-link">
                            <i class="fas fa-question-circle"></i> Support
                        </a>
                        
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/home') }}" class="btn-primary">
                                    <i class="fas fa-user"></i> Dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="btn-primary">
                                    <i class="fas fa-sign-in-alt"></i> Login
                                </a>
                                
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="btn-primary" style="background: linear-gradient(135deg, var(--accent), #ff6b9d);">
                                        <i class="fas fa-user-plus"></i> Register
                                    </a>
                                @endif
                            @endauth
                        @endif
                        
                        <button class="theme-toggle" id="themeToggle">
                            <i class="fas fa-moon"></i>
                        </button>
                    </div>
                </div>
            </div>
        </header>

        <!-- Hero Section -->
        <section class="hero">
            <div class="container">
                <h1 class="hero-title fade-in">ChatApp</h1>
                <p class="hero-subtitle fade-in delay-1">
                    A modern, real-time messaging platform with end-to-end encryption, file sharing, 
                    and seamless multi-device synchronization.
                </p>
                
                <div class="feature-tags fade-in delay-2">
                    <div class="feature-tag">
                        <i class="fas fa-shield-alt"></i> End-to-End Encryption
                    </div>
                    <div class="feature-tag">
                        <i class="fas fa-bolt"></i> Real-time Messaging
                    </div>
                    <div class="feature-tag">
                        <i class="fas fa-users"></i> Group Chats
                    </div>
                    <div class="feature-tag">
                        <i class="fas fa-mobile-alt"></i> Multi-Device Sync
                    </div>
                </div>
            </div>
        </section>

        <!-- Chat Preview -->
        <section class="chat-preview-section">
            <div class="container">
                <h2 class="section-title fade-in">Development Team Chat</h2>
                
                <div class="chat-preview-container fade-in delay-1">
                    <div class="chat-preview">
                        <div class="chat-header">
                            <div class="chat-header-info">
                                <div class="chat-avatar">DT</div>
                                <div>
                                    <div class="chat-title">Development Team</div>
                                    <div class="chat-status">
                                        <div class="status-indicator"></div>
                                        <span>3 members, 2 online</span>
                                    </div>
                                </div>
                            </div>
                            <i class="fas fa-ellipsis-v" style="color: rgba(255,255,255,0.7); cursor: pointer;"></i>
                        </div>
                        
                        <div class="chat-messages">
                            <!-- Message 1 -->
                            <div class="message received">
                                <div class="message-sender">Alex</div>
                                <div class="message-content">
                                    How's the chat app development going?
                                </div>
                                <div class="message-time">10:24 AM</div>
                            </div>
                            
                            <!-- Message 2 -->
                            <div class="message sent">
                                <div class="message-sender">You</div>
                                <div class="message-content">
                                    Great! We just implemented end-to-end encryption.
                                </div>
                                <div class="message-time">10:25 AM</div>
                            </div>
                            
                            <!-- Message 3 -->
                            <div class="message received">
                                <div class="message-sender">Jamie</div>
                                <div class="message-content">
                                    Awesome! What's next on the roadmap?
                                </div>
                                <div class="message-time">10:26 AM</div>
                            </div>
                            
                            <!-- Message 4 -->
                            <div class="message sent">
                                <div class="message-sender">You</div>
                                <div class="message-content" id="typingMessage">
                                    Can you review the PR?
                                </div>
                                <div class="message-time">Just now</div>
                            </div>
                        </div>
                        
                        <div class="chat-input-area">
                            <input type="text" class="chat-input" placeholder="Type a message..." id="chatInput">
                            <button class="send-btn">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- App Specification -->
        <section class="spec-section">
            <div class="container">
                <h2 class="section-title fade-in">App Specification</h2>
                <p class="hero-subtitle fade-in delay-1" style="text-align: center; max-width: 800px;">
                    Our chat application is designed with modern web technologies, prioritizing security, 
                    performance, and user experience.
                </p>
                
                <div class="spec-grid">
                    <!-- Specification 1 -->
                    <div class="spec-card fade-in delay-1">
                        <div class="spec-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h3 class="spec-title">Security & Encryption</h3>
                        <p class="spec-desc">
                            End-to-end encryption for all messages, secure authentication, and data protection compliance.
                        </p>
                        <ul class="spec-features">
                            <li><i class="fas fa-check-circle"></i> AES-256 Encryption</li>
                            <li><i class="fas fa-check-circle"></i> Two-Factor Authentication</li>
                            <li><i class="fas fa-spinner"></i> GDPR Compliance</li>
                        </ul>
                    </div>
                    
                    <!-- Specification 2 -->
                    <div class="spec-card fade-in delay-2">
                        <div class="spec-icon">
                            <i class="fas fa-bolt"></i>
                        </div>
                        <h3 class="spec-title">Real-time Features</h3>
                        <p class="spec-desc">
                            Instant message delivery, typing indicators, online status, and real-time notifications.
                        </p>
                        <ul class="spec-features">
                            <li><i class="fas fa-check-circle"></i> WebSocket Integration</li>
                            <li><i class="fas fa-check-circle"></i> Push Notifications</li>
                            <li><i class="fas fa-spinner"></i> Voice/Video Calls</li>
                        </ul>
                    </div>
                    
                    <!-- Specification 3 -->
                    <div class="spec-card fade-in delay-3">
                        <div class="spec-icon">
                            <i class="fas fa-share-alt"></i>
                        </div>
                        <h3 class="spec-title">Media & File Sharing</h3>
                        <p class="spec-desc">
                            Share images, documents, videos, and other files with preview and download options.
                        </p>
                        <ul class="spec-features">
                            <li><i class="fas fa-check-circle"></i> Image Preview</li>
                            <li><i class="fas fa-check-circle"></i> File Encryption</li>
                            <li><i class="fas fa-spinner"></i> Cloud Storage</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Screenshots -->
        <section class="screenshots-section">
            <div class="container">
                <h2 class="section-title fade-in">Chat Interface Screenshots</h2>
                
                <div class="screenshot-grid">
                    <!-- Screenshot 1 -->
                    <div class="screenshot-card fade-in delay-1">
                        <div class="screenshot-img">
                            <i class="fas fa-comment-dots"></i>
                        </div>
                        <div class="screenshot-info">
                            <h3 class="screenshot-title">Chat Interface</h3>
                            <p class="screenshot-desc">
                                Real-time messaging with clean, modern design. Text input: "Hello, how are you?"
                            </p>
                        </div>
                    </div>
                    
                    <!-- Screenshot 2 -->
                    <div class="screenshot-card fade-in delay-2">
                        <div class="screenshot-img">
                            <i class="fas fa-comments"></i>
                        </div>
                        <div class="screenshot-info">
                            <h3 class="screenshot-title">Group Chat</h3>
                            <p class="screenshot-desc">
                                Real-time group messaging. Text input: "What's up?" Response: "Not much, just working on some projects."
                            </p>
                        </div>
                    </div>
                    
                    <!-- Screenshot 3 -->
                    <div class="screenshot-card fade-in delay-3">
                        <div class="screenshot-img">
                            <i class="fas fa-user-friends"></i>
                        </div>
                        <div class="screenshot-info">
                            <h3 class="screenshot-title">Direct Message</h3>
                            <p class="screenshot-desc">
                                One-on-one conversation. Text input: "Hey, what's new?" Response: "Nothing much, just trying to stay productive."
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="footer">
            <div class="container">
                <div class="footer-content">
                    <div class="footer-logo">
                        <i class="fas fa-comments" style="color: var(--primary);"></i>
                        <span>ChatApp</span>
                    </div>
                    
                    <div class="social-links">
                        <a href="#" class="social-link">
                            <i class="fab fa-github"></i>
                        </a>
                        <a href="#" class="social-link">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="social-link">
                            <i class="fab fa-discord"></i>
                        </a>
                        <a href="#" class="social-link">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                    
                    <div class="footer-text">
                        Laravel v{{ Illuminate\Foundation\Application::VERSION }} (PHP v{{ PHP_VERSION }}) | 
                        ChatApp v1.5.0 | © 2023 ChatApp. All rights reserved.
                    </div>
                </div>
            </div>
        </footer>

        <script>
            // Theme Toggle
            const themeToggle = document.getElementById('themeToggle');
            const themeIcon = themeToggle.querySelector('i');
            
            // Check for saved theme or prefer-color-scheme
            const prefersDarkScheme = window.matchMedia('(prefers-color-scheme: dark)');
            const currentTheme = localStorage.getItem('theme');
            
            if (currentTheme === 'dark' || (!currentTheme && prefersDarkScheme.matches)) {
                document.documentElement.setAttribute('data-theme', 'dark');
                themeIcon.classList.remove('fa-moon');
                themeIcon.classList.add('fa-sun');
            }
            
            themeToggle.addEventListener('click', function() {
                const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
                
                if (isDark) {
                    document.documentElement.setAttribute('data-theme', 'light');
                    localStorage.setItem('theme', 'light');
                    themeIcon.classList.remove('fa-sun');
                    themeIcon.classList.add('fa-moon');
                } else {
                    document.documentElement.setAttribute('data-theme', 'dark');
                    localStorage.setItem('theme', 'dark');
                    themeIcon.classList.remove('fa-moon');
                    themeIcon.classList.add('fa-sun');
                }
            });
            
            // Chat Typing Effect
            const typingMessage = document.getElementById('typingMessage');
            const chatInput = document.getElementById('chatInput');
            const messages = [
                "Can you review the PR?",
                "The new UI looks great!",
                "When is the next deployment?",
                "Let's schedule a meeting for tomorrow."
            ];
            
            let messageIndex = 0;
            
            function changeMessage() {
                typingMessage.textContent = messages[messageIndex];
                messageIndex = (messageIndex + 1) % messages.length;
                
                // Add typing animation
                typingMessage.style.opacity = '0.7';
                setTimeout(() => {
                    typingMessage.style.opacity = '1';
                }, 300);
            }
            
            // Change message every 5 seconds
            setInterval(changeMessage, 5000);
            
            // Simulate sending message
            chatInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter' && chatInput.value.trim() !== '') {
                    // In a real app, you would send the message to the server
                    chatInput.value = '';
                }
            });
            
            // Fade-in animation on scroll
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('fade-in');
                    }
                });
            }, observerOptions);
            
            // Observe all elements with fade-in class
            document.querySelectorAll('.fade-in').forEach(el => {
                observer.observe(el);
            });
            
            // Add initial animation to hero elements
            setTimeout(() => {
                document.querySelectorAll('.hero .fade-in').forEach(el => {
                    el.style.opacity = '1';
                    el.style.transform = 'translateY(0)';
                });
            }, 100);
        </script>
    </body>
</html>