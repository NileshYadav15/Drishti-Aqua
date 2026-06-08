<?php
// Frontend page load hote hi backend logic ko call karna
require_once '../backend/controllers/home_controller.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=1280">
    <title>Drishti Aqua - Pure Water Delivery Service</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
    
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        heading: ['Poppins', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            500: '#3b82f6',
                            600: '#2563eb', // Primary Blue
                            700: '#1d4ed8',
                            900: '#1e3a8a', // Dark Navy
                        },
                    },
                    boxShadow: {
                        'card': '0 10px 40px -10px rgba(0, 0, 0, 0.08)',
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'float-delayed': 'float 6s ease-in-out 3s infinite',
                        'fade-in-up': 'fadeInUp 0.8s ease-out forwards',
                        'fade-in-right': 'fadeInRight 1s ease-out forwards',
                        'spin-slow': 'spin 3s linear infinite',
                        'water-wave': 'wave 3s ease-in-out infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-20px)' },
                        },
                        fadeInUp: {
                            '0%': { opacity: '0', transform: 'translateY(20px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        },
                        fadeInRight: {
                            '0%': { opacity: '0', transform: 'translateX(20px)' },
                            '100%': { opacity: '1', transform: 'translateX(0)' },
                        },
                        wave: {
                            '0%, 100%': { transform: 'translateX(-10px) translateY(2px)' },
                            '50%': { transform: 'translateX(10px) translateY(-2px)' },
                        }
                    }
                }
            }
        }
    </script>

    <style>
        html { scroll-behavior: smooth; }
        
        .reveal-on-scroll {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s cubic-bezier(0.5, 0, 0, 1);
        }
        
        .reveal-on-scroll.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        .delay-100 { transition-delay: 100ms; }
        .delay-200 { transition-delay: 200ms; }
        .delay-300 { transition-delay: 300ms; }
    </style>
</head>
<body class="font-sans text-slate-600 antialiased bg-white overflow-x-hidden min-w-[1280px]">

    <?php 
$path = ""; 
// Ensure includes folder is inside frontend folder
include 'includes/header.php'; 
?>

    <section class="relative pt-5 pb-20 overflow-hidden bg-brand-50/30">
        <div class="absolute top-0 right-0 -mr-20 -mt-20 w-[600px] h-[600px] bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-float"></div>
        <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-[400px] h-[400px] bg-cyan-100 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-float-delayed"></div>

        <div class="max-w-7xl mx-auto px-8 relative">
            <div class="grid grid-cols-2 gap-12 items-center">
                <div class="space-y-8 z-10 text-left">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-100 text-brand-700 text-sm font-semibold tracking-wide opacity-0 animate-fade-in-up" style="animation-delay: 0.1s;">
                        <span class="w-2 h-2 rounded-full bg-brand-600 animate-pulse"></span>
                        #1 Water Delivery Service
                    </div>
                    
                    <h1 class="font-heading text-7xl font-bold text-slate-900 leading-[1.1] opacity-0 animate-fade-in-up" style="animation-delay: 0.2s;">
                        Pure Water<br>
                        <span class="text-brand-600">Delivery</span><br>
                        Service
                    </h1>
                    
                    <p class="text-xl text-slate-600 max-w-lg mx-0 leading-relaxed opacity-0 animate-fade-in-up" style="animation-delay: 0.3s;">
                        Get clean, mineral-rich water delivered straight to your doorstep within hours. Trust Drishti Aqua for purity and speed.
                    </p>
                    
                    <div class="flex flex-row gap-4 justify-start pt-4 opacity-0 animate-fade-in-up" style="animation-delay: 0.4s;">
                        <a href="user/order_jar.php" class="px-8 py-4 bg-brand-600 text-white rounded-xl font-semibold shadow-lg shadow-brand-500/30 hover:bg-brand-700 hover:-translate-y-1 hover:shadow-xl transition-all duration-300 flex items-center justify-center gap-2 active:scale-95">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M9 2C8.44772 2 8 2.44772 8 3V5H6C4.89543 5 4 5.89543 4 7V19C4 20.1046 4.89543 21 6 21H18C19.1046 21 20 20.1046 20 19V7C20 5.89543 19.1046 5 18 5H16V3C16 2.44772 15.5523 2 15 2H9ZM10 5V4H14V5H10ZM6 7V19H18V7H6ZM6 10H18V12H6V10ZM6 14H18V16H6V14Z" />
                            </svg>
                            Book 20L Gallon
                        </a>
                        <a href="user/order_tanker.php" class="px-8 py-4 bg-white text-slate-700 border border-slate-200 rounded-xl font-semibold shadow-sm hover:border-brand-300 hover:text-brand-600 hover:-translate-y-1 hover:shadow-md transition-all duration-300 flex items-center justify-center gap-2 active:scale-95">
                            <i class="ph-fill ph-truck text-xl"></i>
                            Book Water Tanker
                        </a>
                    </div>

                    <div class="pt-12 border-t border-slate-200/60 flex flex-wrap justify-start gap-12 opacity-0 animate-fade-in-up" style="animation-delay: 0.5s;">
                        <div class="flex items-center gap-3 group cursor-default">
                            <div class="p-2 bg-blue-100 rounded-lg text-brand-600 group-hover:scale-110 transition-transform duration-300">
                                <i class="ph-fill ph-drop-half-bottom text-2xl"></i>
                            </div>
                            <div class="text-left">
                                <p class="font-bold text-slate-900 leading-tight">Flexible</p>
                                <p class="text-sm text-slate-500">Volumes</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 group cursor-default">
                            <div class="p-2 bg-green-100 rounded-lg text-green-600 group-hover:scale-110 transition-transform duration-300">
                                <i class="ph-fill ph-clock-countdown text-2xl"></i>
                            </div>
                            <div class="text-left">
                                <p class="font-bold text-slate-900 leading-tight">1hr Express</p>
                                <p class="text-sm text-slate-500">Delivery</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 group cursor-default">
                            <div class="p-2 bg-yellow-100 rounded-lg text-yellow-600 group-hover:scale-110 transition-transform duration-300">
                                <i class="ph-fill ph-star text-2xl"></i>
                            </div>
                            <div class="text-left">
                                <p class="font-bold text-slate-900 leading-tight"><?php echo $avg_rating; ?> Rating</p>
                                <p class="text-sm text-slate-500">Based on <?php echo $total_feedbacks; ?> reviews</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="relative z-10 h-auto flex justify-center items-center opacity-0 animate-fade-in-right" style="animation-delay: 0.6s;">
                    <div class="relative w-full max-w-lg hover:scale-[1.02] transition-transform duration-500">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 600 300" class="w-full h-auto drop-shadow-xl">
                          <defs>
                            <linearGradient id="tankGradient" x1="0%" y1="0%" x2="0%" y2="100%">
                              <stop offset="0%" style="stop-color:#e0f2fe;stop-opacity:1" />
                              <stop offset="100%" style="stop-color:#bae6fd;stop-opacity:1" />
                            </linearGradient>
                            <clipPath id="tankClip">
                              <rect x="160" y="70" width="350" height="120" rx="20" ry="20" />
                            </clipPath>
                            <clipPath id="bottleClip">
                                  <rect x="0" y="20" width="40" height="50" rx="5" />
                            </clipPath>
                          </defs>

                          <ellipse cx="300" cy="240" rx="250" ry="10" fill="#000000" opacity="0.1"/>
                          <path d="M510,130 Q560,130 560,200" fill="none" stroke="#2c3e50" stroke-width="6" />
                          <path d="M510,130 Q560,130 560,200" fill="none" stroke="#60a5fa" stroke-width="2" stroke-dasharray="8 4">
                              <animate attributeName="stroke-dashoffset" from="12" to="0" dur="0.5s" repeatCount="indefinite" />
                          </path>
                          <rect x="80" y="190" width="440" height="30" fill="#1e293b" />

                          <g transform="translate(0,0)">
                            <rect x="160" y="70" width="350" height="120" rx="25" ry="25" fill="url(#tankGradient)" stroke="#1e293b" stroke-width="2"/>
                            <g clip-path="url(#tankClip)">
                              <path d="M160,140 Q335,130 510,140 L510,200 L160,200 Z" fill="#60a5fa" opacity="0.6">
                                  <animate attributeName="d" 
                                           values="M160,140 Q335,130 510,140 L510,200 L160,200 Z;
                                                   M160,140 Q335,150 510,140 L510,200 L160,200 Z;
                                                   M160,140 Q335,130 510,140 L510,200 L160,200 Z" 
                                           dur="3s" repeatCount="indefinite" />
                              </path>
                              <rect x="160" y="145" width="350" height="20" fill="#1d4ed8" opacity="0.8" />
                            </g>
                            <line x1="180" y1="55" x2="490" y2="55" stroke="#2c3e50" stroke-width="2" />
                            <line x1="180" y1="55" x2="180" y2="70" stroke="#2c3e50" stroke-width="2" />
                            <line x1="240" y1="55" x2="240" y2="70" stroke="#2c3e50" stroke-width="2" />
                            <line x1="300" y1="55" x2="300" y2="70" stroke="#2c3e50" stroke-width="2" />
                            <line x1="360" y1="55" x2="360" y2="70" stroke="#2c3e50" stroke-width="2" />
                            <line x1="420" y1="55" x2="420" y2="70" stroke="#2c3e50" stroke-width="2" />
                            <line x1="480" y1="55" x2="480" y2="70" stroke="#2c3e50" stroke-width="2" />
                          </g>

                          <g transform="translate(40, 60)">
                            <path d="M40,0 L120,0 L120,130 L0,130 L0,50 Z" fill="#2980b9" stroke="#1e293b" stroke-width="2"/>
                            <path d="M40,10 L110,10 L110,60 L10,60 L40,10 Z" fill="#bae6fd" opacity="0.8"/>
                            <rect x="80" y="80" width="15" height="4" fill="#1e293b" rx="1"/>
                            <path d="M50,60 L50,130" stroke="#1e293b" stroke-width="1" opacity="0.3"/>
                            <rect x="-2" y="90" width="4" height="10" fill="#ef4444" />
                            <rect x="-2" y="110" width="4" height="10" fill="#1e293b" />
                          </g>

                          <g transform="translate(120, 210)">
                            <g>
                                <animateTransform attributeName="transform" type="rotate" from="0 0 0" to="360 0 0" dur="2s" repeatCount="indefinite" />
                                <circle cx="0" cy="0" r="35" fill="#1e293b" />
                                <circle cx="0" cy="0" r="22" fill="none" stroke="#64748b" stroke-width="4" stroke-dasharray="8 4" />
                                <circle cx="0" cy="0" r="10" fill="#334155" />
                            </g>
                          </g>

                          <g transform="translate(390, 210)">
                            <g>
                                <animateTransform attributeName="transform" type="rotate" from="0 0 0" to="360 0 0" dur="2s" repeatCount="indefinite" />
                                <circle cx="0" cy="0" r="35" fill="#1e293b" />
                                <circle cx="0" cy="0" r="22" fill="none" stroke="#64748b" stroke-width="4" stroke-dasharray="8 4" />
                                <circle cx="0" cy="0" r="10" fill="#334155" />
                            </g>
                          </g>

                          <g transform="translate(540, 180)">
                            <rect x="0" y="20" width="40" height="50" rx="5" fill="#e0f2fe" stroke="#3b82f6" stroke-width="1"/>
                            <g clip-path="url(#bottleClip)">
                                  <rect x="0" width="40" fill="#3b82f6" opacity="0.8">
                                      <animate attributeName="y" values="70; 25; 25; 70" keyTimes="0; 0.6; 0.8; 1" dur="4s" repeatCount="indefinite" />
                                      <animate attributeName="height" values="0; 45; 45; 0" keyTimes="0; 0.6; 0.8; 1" dur="4s" repeatCount="indefinite" />
                                  </rect>
                            </g>
                            <rect x="12" y="10" width="16" height="10" fill="#e0f2fe" stroke="#3b82f6" stroke-width="1"/>
                            <rect x="10" y="0" width="20" height="10" rx="2" fill="#3b82f6" />
                             <line x1="20" y1="10" x2="20" y2="25" stroke="#3b82f6" stroke-width="2">
                                 <animate attributeName="stroke-dasharray" values="10,0; 0,10" dur="0.5s" repeatCount="indefinite" />
                             </line>
                            <line x1="0" y1="35" x2="40" y2="35" stroke="#3b82f6" stroke-width="1" opacity="0.5"/>
                            <line x1="0" y1="50" x2="40" y2="50" stroke="#3b82f6" stroke-width="1" opacity="0.5"/>
                            <rect x="0" y="65" width="40" height="5" rx="2" fill="#2563eb" />
                          </g>
                        </svg>
                        </div>
                </div>
            </div>
        </div>
    </section>

    <section id="services" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-8">
            <div class="text-center mb-16 reveal-on-scroll">
                <h2 class="font-heading text-4xl font-bold text-slate-900 mb-4 relative inline-block after:content-[''] after:absolute after:-bottom-2 after:left-1/2 after:-translate-x-1/2 after:w-[60px] after:h-1 after:bg-brand-600 after:rounded-sm">Why Choose Us</h2>
                <p class="text-slate-500 mt-6 max-w-2xl mx-auto">We are committed to delivering the healthiest water for your family and business needs.</p>
            </div>

            <div class="grid grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-2xl shadow-card border border-slate-100 text-center hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 group reveal-on-scroll delay-100">
                    <div class="w-16 h-16 mx-auto bg-brand-50 rounded-full flex items-center justify-center mb-6 group-hover:bg-brand-600 transition-colors duration-300">
                        <i class="ph-fill ph-package text-3xl text-brand-600 group-hover:text-white transition-colors duration-300"></i>
                    </div>
                    <h3 class="font-heading text-xl font-bold text-slate-900 mb-3">Bulk Supply</h3>
                    <p class="text-slate-500 leading-relaxed">Whether you need 100 liters or 10,000 liters, our fleet is ready to serve large scale requirements instantly.</p>
                </div>

                <div class="bg-white p-8 rounded-2xl shadow-card border border-slate-100 text-center hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 group reveal-on-scroll delay-200">
                    <div class="w-16 h-16 mx-auto bg-brand-50 rounded-full flex items-center justify-center mb-6 group-hover:bg-brand-600 transition-colors duration-300">
                        <i class="ph-fill ph-timer text-3xl text-brand-600 group-hover:text-white transition-colors duration-300"></i>
                    </div>
                    <h3 class="font-heading text-xl font-bold text-slate-900 mb-3">On-Time Delivery</h3>
                    <p class="text-slate-500 leading-relaxed">We respect your time. Our logistics network ensures that your water arrives exactly when promised.</p>
                </div>

                <div class="bg-white p-8 rounded-2xl shadow-card border border-slate-100 text-center hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 group reveal-on-scroll delay-300">
                    <div class="w-16 h-16 mx-auto bg-brand-50 rounded-full flex items-center justify-center mb-6 group-hover:bg-brand-600 transition-colors duration-300">
                        <i class="ph-fill ph-seal-check text-3xl text-brand-600 group-hover:text-white transition-colors duration-300"></i>
                    </div>
                    <h3 class="font-heading text-xl font-bold text-slate-900 mb-3">Quality Certified</h3>
                    <p class="text-slate-500 leading-relaxed">Our water goes through a 7-step purification process and is lab-tested daily for absolute safety.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="reviews" class="py-20 bg-slate-50">
        <div class="max-w-7xl mx-auto px-8">
            <div class="text-center mb-16 reveal-on-scroll">
                 <h2 class="font-heading text-4xl font-bold text-slate-900 mb-4 relative inline-block after:content-[''] after:absolute after:-bottom-2 after:left-1/2 after:-translate-x-1/2 after:w-[60px] after:h-1 after:bg-brand-600 after:rounded-sm">Customer Feedback</h2>
                <p class="text-slate-500 mt-6 max-w-2xl mx-auto">See what our happy customers have to say about our service.</p>
            </div>

            <div class="grid grid-cols-3 gap-8">
                <?php 
                $delay = 100;
                foreach($reviews as $review): 
                    // Dynamic stars
                    $starsHtml = '';
                    for($i=1; $i<=5; $i++) {
                        $starsHtml .= ($i <= $review['rating']) 
                            ? '<i class="ph-fill ph-star"></i>' 
                            : '<i class="ph-regular ph-star text-slate-300"></i>';
                    }
                    // Extract initials and handle database vs dummy key differences
                    $customer_name = $review['customer_name'] ?? $review['name'] ?? 'Anonymous';
                    $comment = $review['comment'] ?? $review['message'] ?? '';
                    $initial = strtoupper(substr($customer_name, 0, 1));
                ?>
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 hover:shadow-lg transition-all duration-300 reveal-on-scroll delay-<?php echo $delay; ?>">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-14 h-14 rounded-full bg-brand-100 text-brand-600 flex items-center justify-center text-2xl font-bold ring-4 ring-brand-50">
                            <?php echo $initial; ?>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-900"><?php echo htmlspecialchars($customer_name); ?></h4>
                            <div class="flex text-yellow-400 text-sm gap-0.5">
                                <?php echo $starsHtml; ?>
                            </div>
                        </div>
                    </div>
                    <p class="text-slate-600 italic">"<?php echo htmlspecialchars($comment); ?>"</p>
                </div>
                <?php 
                $delay += 100;
                endforeach; 
                ?>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', () => {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 20) {
                navbar.classList.add('shadow-md');
            } else {
                navbar.classList.remove('shadow-md');
            }
        });

        // Scroll Reveal Animation logic
        document.addEventListener('DOMContentLoaded', () => {
            const observerOptions = {
                root: null,
                rootMargin: '0px',
                threshold: 0.1
            };

            const observer = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, observerOptions);

            const revealElements = document.querySelectorAll('.reveal-on-scroll');
            revealElements.forEach(el => observer.observe(el));
        });
    </script>
</body>
</html>