<?php
// frontend/user/order_jar.php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once '../../backend/config/database.php';

$userId = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit();
}

$street = $user['street'] ?? '';
$area = $user['area'] ?? '';
$city = $user['city'] ?? '';
$pincode = $user['pincode'] ?? '';

// Fetch jar price from settings
$jarPrice = 60.00;
$settingsRes = $conn->query("SELECT setting_value FROM settings WHERE setting_key = 'jar_price' LIMIT 1");
if ($settingsRes && $settingsRes->num_rows > 0) {
    $jarPrice = (float)$settingsRes->fetch_assoc()['setting_value'];
}

$path = "../";
include '../includes/header.php';
?>

<div class="bg-slate-50 min-h-screen py-10 px-4 relative">
    <div class="absolute top-0 left-0 w-full h-56 bg-brand-600 rounded-b-[2.5rem]"></div>

    <div class="max-w-xl mx-auto relative z-10">
        <div class="flex items-center gap-3 mb-6 text-white px-2">
            <a href="profile.php" class="bg-white/20 hover:bg-white/30 backdrop-blur-md p-2 rounded-xl transition text-white">
                <i class="ph-bold ph-arrow-left text-lg"></i>
            </a>
            <div>
                <h1 class="text-3xl font-bold font-heading">Book 20L Jar</h1>
                <p class="opacity-90 text-sm mt-1">Get fresh water delivered today</p>
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow-xl shadow-slate-200 border border-slate-100 overflow-hidden">
            <!-- Header Accent -->
            <div class="h-2 w-full bg-gradient-to-r from-blue-600 to-cyan-400"></div>

            <form action="../../backend/controllers/place_order_process.php" method="POST" id="orderForm" class="p-8 space-y-6">
                <input type="hidden" name="order_type" value="jar">

                <!-- Product Summary Card -->
                <div class="bg-blue-50/50 border border-blue-100 rounded-2xl p-4 flex gap-4 items-center">
                    <div class="w-14 h-14 bg-brand-100 text-brand-600 rounded-xl flex items-center justify-center text-3xl">
                        <i class="ph-fill ph-drop"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-800 text-base">20L Premium Water Jar</h4>
                        <p class="text-xs text-slate-500">₹<?php echo number_format($jarPrice, 2); ?> per unit • 7-step purified mineral water</p>
                    </div>
                </div>

                <!-- Quantity & Price Block -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Quantity</label>
                        <select name="quantity" id="quantity" onchange="calculatePrice()" class="w-full p-3.5 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-brand-500 focus:bg-white transition-all font-bold text-slate-800" required>
                            <?php for($i = 1; $i <= 15; $i++): ?>
                                <option value="<?php echo $i; ?>"><?php echo $i; ?> Jar<?php echo $i > 1 ? 's' : ''; ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="bg-slate-50 border border-slate-100 rounded-xl p-4 flex flex-col justify-center text-right">
                        <span class="text-xs font-bold text-slate-400 uppercase">Total Amount</span>
                        <span class="text-2xl font-black text-brand-600 mt-1" id="total-price">₹<?php echo number_format($jarPrice, 2); ?></span>
                    </div>
                </div>

                <!-- Delivery Details -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Delivery Date</label>
                        <input type="date" name="delivery_date" min="<?php echo date('Y-m-d'); ?>" value="<?php echo date('Y-m-d'); ?>" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-brand-500 focus:bg-white transition-all font-semibold text-slate-700" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Time Slot</label>
                        <select name="time_slot" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-brand-500 focus:bg-white transition-all font-semibold text-slate-700" required>
                            <option value="08:00 AM - 11:00 AM">Morning (8-11 AM)</option>
                            <option value="11:00 AM - 02:00 PM">Afternoon (11 AM - 2 PM)</option>
                            <option value="02:00 PM - 05:00 PM" selected>Evening (2-5 PM)</option>
                            <option value="05:00 PM - 08:00 PM">Night (5-8 PM)</option>
                        </select>
                    </div>
                </div>

                <!-- Delivery Address -->
                <div class="space-y-4">
                    <h3 class="font-bold text-slate-800 text-sm border-b pb-2 flex items-center gap-2">
                        <i class="ph-bold ph-map-pin text-slate-400"></i> Delivery Address
                    </h3>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Street / Building</label>
                        <input type="text" name="street" value="<?php echo htmlspecialchars($street); ?>" class="w-full p-3.5 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-brand-500 focus:bg-white transition-all text-sm" placeholder="Flat No., Building, Street Name" required>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Area / Locality</label>
                            <input type="text" name="area" value="<?php echo htmlspecialchars($area); ?>" class="w-full p-3.5 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-brand-500 focus:bg-white transition-all text-sm" placeholder="e.g. Salt Lake" required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">City</label>
                            <input type="text" name="city" value="<?php echo htmlspecialchars($city); ?>" class="w-full p-3.5 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-brand-500 focus:bg-white transition-all text-sm" placeholder="e.g. Kolkata" required>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Pincode</label>
                        <input type="text" name="pincode" value="<?php echo htmlspecialchars($pincode); ?>" class="w-full p-3.5 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-brand-500 focus:bg-white transition-all text-sm" placeholder="e.g. 700091" required>
                    </div>
                </div>

                <!-- Payment Method -->
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Payment Method</label>
                    <div class="grid grid-cols-2 gap-4">
                        <label class="flex items-center gap-3 p-4 border-2 border-brand-500 bg-brand-50/30 rounded-2xl cursor-pointer relative transition-all" id="label-cod">
                            <input type="radio" name="payment_mode" value="Cash on Delivery" checked onclick="selectPayment('cod')" class="accent-brand-600">
                            <div class="text-left">
                                <h5 class="font-bold text-slate-800 text-sm">Cash on Delivery</h5>
                                <p class="text-[10px] text-slate-500">Pay with Cash on Delivery</p>
                            </div>
                        </label>
                        <label class="flex items-center gap-3 p-4 border border-slate-200 rounded-2xl cursor-pointer relative hover:border-brand-300 transition-all opacity-80" id="label-online">
                            <input type="radio" name="payment_mode" value="UPI / Online Payment" onclick="selectPayment('online')" class="accent-brand-600">
                            <div class="text-left">
                                <h5 class="font-bold text-slate-800 text-sm">UPI / Online Payment</h5>
                                <p class="text-[10px] text-slate-500">Pay via UPI, Cards, NetBanking</p>
                            </div>
                        </label>
                    </div>
                </div>

                <button type="submit" class="w-full bg-brand-600 hover:bg-brand-700 text-white font-bold py-4 rounded-2xl shadow-lg shadow-brand-500/20 hover:-translate-y-0.5 transition-all flex items-center justify-center gap-2 mt-4 text-base active:scale-[0.98]">
                    <span>Confirm Order</span>
                    <i class="ph-bold ph-check-circle text-lg"></i>
                </button>
            </form>
        </div>
    </div>
</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    const jarPrice = <?php echo $jarPrice; ?>;
    
    function calculatePrice() {
        const qty = parseInt(document.getElementById('quantity').value) || 1;
        const total = qty * jarPrice;
        document.getElementById('total-price').innerText = '₹' + total.toFixed(2);
    }

    function selectPayment(mode) {
        const codLabel = document.getElementById('label-cod');
        const onlineLabel = document.getElementById('label-online');

        if (mode === 'cod') {
            codLabel.classList.add('border-brand-500', 'bg-brand-50/30');
            codLabel.classList.remove('border-slate-200', 'opacity-80');
            
            onlineLabel.classList.add('border-slate-200', 'opacity-80');
            onlineLabel.classList.remove('border-brand-500', 'bg-brand-50/30');
        } else {
            onlineLabel.classList.add('border-brand-500', 'bg-brand-50/30');
            onlineLabel.classList.remove('border-slate-200', 'opacity-80');
            
            codLabel.classList.add('border-slate-200', 'opacity-80');
            codLabel.classList.remove('border-brand-500', 'bg-brand-50/30');
        }
    }

    document.getElementById('orderForm').addEventListener('submit', function(e) {
        const paymentMode = document.querySelector('input[name="payment_mode"]:checked').value;
        if (paymentMode === 'UPI / Online Payment') {
            e.preventDefault();
            
            const qty = parseInt(document.getElementById('quantity').value) || 1;
            const amount = qty * jarPrice * 100; // in paisa
            
            const options = {
                "key": <?php echo json_encode(defined('RAZORPAY_KEY_ID') ? RAZORPAY_KEY_ID : ''); ?>,
                "amount": amount,
                "currency": "INR",
                "name": "Drishti Aqua",
                "description": "Payment for Water Jar Delivery",
                "handler": function (response) {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'razorpay_payment_id';
                    input.value = response.razorpay_payment_id;
                    document.getElementById('orderForm').appendChild(input);
                    document.getElementById('orderForm').submit();
                },
                "prefill": {
                    "name": <?php echo json_encode($user['name'] ?? ''); ?>,
                    "email": <?php echo json_encode($user['email'] ?? ''); ?>,
                    "contact": <?php echo json_encode($user['phone'] ?? ''); ?>
                },
                "theme": {
                    "color": "#2563eb"
                }
            };
            const rzp = new Razorpay(options);
            rzp.open();
        }
    });
</script>

<?php include '../includes/footer.php'; ?>
