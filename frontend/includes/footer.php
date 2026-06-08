<footer id="contact" class="bg-slate-900 text-white pt-20 pb-8 mt-auto reveal-on-scroll">
        <div class="max-w-7xl mx-auto px-8">
            <div class="grid grid-cols-4 gap-12 mb-16">
                <div class="space-y-6">
                    <div class="flex items-center gap-2">
                        <div class="bg-brand-600 text-white p-1.5 rounded-lg"><i class="ph-fill ph-drop text-xl"></i></div>
                        <span class="font-bold text-2xl">Aqua<span class="text-brand-400">Deliver</span></span>
                    </div>
                    <p class="text-slate-400 leading-relaxed">Delivering purity to your doorstep. The city's trusted water network.</p>
                </div>
                <div>
                    <h3 class="font-bold text-lg mb-6 text-white">Quick Links</h3>
                    <ul class="space-y-4">
                        <li><a href="<?php echo $path; ?>index.php" class="text-slate-400 hover:text-brand-400 transition-colors">Home</a></li>
                        <li><a href="<?php echo $path; ?>user/order_jar.php" class="text-slate-400 hover:text-brand-400 transition-colors">Order Jar</a></li>
                        <li><a href="<?php echo $path; ?>user/order_tanker.php" class="text-slate-400 hover:text-brand-400 transition-colors">Book Tanker</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="font-bold text-lg mb-6 text-white">Contact</h3>
                    <ul class="space-y-4">
                        <li class="flex items-center gap-3 text-slate-400"><i class="ph-fill ph-phone text-brand-400 text-xl"></i><span>+91 98765 43210</span></li>
                        <li class="flex items-center gap-3 text-slate-400"><i class="ph-fill ph-envelope text-brand-400 text-xl"></i><span>help@drishtiaqua.com</span></li>
                    </ul>
                </div>
                <div>
                    <h3 class="font-bold text-lg mb-6 text-white">Legal</h3>
                    <div class="flex gap-4 text-sm text-slate-400">
                        <a href="#" class="hover:text-white">Privacy</a>
                        <a href="#" class="hover:text-white">Terms</a>
                    </div>
                </div>
            </div>
            <div class="border-t border-slate-800 pt-8 text-center text-slate-500 text-sm">
                &copy; <?php echo date("Y"); ?> Drishti Aqua Service. All rights reserved.
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                    }
                });
            });
            document.querySelectorAll('.reveal-on-scroll').forEach(el => observer.observe(el));
        });
    </script>
</body>
</html>