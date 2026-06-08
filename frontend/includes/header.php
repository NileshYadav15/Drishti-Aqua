<?php
// Agar path set nahi hai, to default empty rakho
if (!isset($path)) { $path = ""; }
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
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Plus Jakarta Sans', 'sans-serif'] },
                    colors: {
                        brand: { 50: '#eff6ff', 100: '#dbeafe', 500: '#3b82f6', 600: '#2563eb', 700: '#1d4ed8', 900: '#1e3a8a' },
                    }
                }
            }
        }
    </script>
    <style>
        html { scroll-behavior: smooth; }
        .dot-pattern { background-color: #ffffff; background-image: radial-gradient(#e5e7eb 1px, transparent 1px); background-size: 24px 24px; }
        .reveal-on-scroll { opacity: 0; transform: translateY(30px); transition: all 0.8s cubic-bezier(0.5, 0, 0, 1); }
        .reveal-on-scroll.is-visible { opacity: 1; transform: translateY(0); }
    </style>
</head>
<body class="font-sans text-slate-600 antialiased bg-white overflow-x-hidden min-w-[1280px] flex flex-col min-h-screen dot-pattern">

    <nav class="fixed w-full z-50 bg-white/90 backdrop-blur-md border-b border-slate-100 shadow-sm transition-all duration-300">
        <div class="max-w-7xl mx-auto px-8">
            <div class="flex justify-between items-center h-20">
                
                <a href="<?php echo $path; ?>index.php" class="flex items-center gap-2 cursor-pointer hover:scale-105 transition-transform">
                    <div class="bg-brand-600 text-white p-1.5 rounded-lg"><i class="ph-fill ph-drop text-2xl"></i></div>
                    <span class="font-bold text-2xl text-slate-800 tracking-tight">Drishti <span class="text-brand-600">Aqua</span></span>
                </a>

                <div class="flex items-center space-x-8">
                    <a href="<?php echo $path; ?>index.php" class="text-slate-600 hover:text-brand-600 font-medium transition-colors">Home</a>
                    <a href="<?php echo $path; ?>index.php#services" class="text-slate-600 hover:text-brand-600 font-medium transition-colors">Services</a>
                    <a href="<?php echo $path; ?>index.php#reviews" class="text-slate-600 hover:text-brand-600 font-medium transition-colors">Reviews</a>
                    <a href="<?php echo $path; ?>index.php#contact" class="text-slate-600 hover:text-brand-600 font-medium transition-colors">Contact</a>
                </div>

                <div class="flex items-center">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <a href="<?php echo $path; ?>user/profile.php" class="flex items-center gap-2 px-6 py-2.5 rounded-full bg-brand-600 text-white font-semibold hover:bg-brand-700 shadow-lg shadow-brand-200 transition-all active:scale-95">
                            <i class="ph-fill ph-user-circle text-xl"></i> User Profile
                        </a>
                    <?php else: ?>
                        <a href="<?php echo $path; ?>user/login.php" class="flex items-center gap-2 px-6 py-2.5 rounded-full border-2 border-brand-600 text-brand-600 font-semibold hover:bg-brand-600 hover:text-white transition-all active:scale-95">
                           Login
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
    <div class="h-20"></div>