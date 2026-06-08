<?php
// frontend/user/order_tanker.php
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

// Fetch tanker price from settings
$tankerPrice = 1.00;
$settingsRes = $conn->query("SELECT setting_value FROM settings WHERE setting_key = 'tanker_price' LIMIT 1");
if ($settingsRes && $settingsRes->num_rows > 0) {
    $tankerPrice = (float)$settingsRes->fetch_assoc()['setting_value'];
}

$path = "../";
include '../includes/header.php';
?>

<div class="bg-slate-50 min-h-screen py-10 px-4 relative">
    <div class="absolute top-0 left-0 w-full h-56 bg-cyan-600 rounded-b-[2.5rem]"></div>

    <div class="max-w-xl mx-auto relative z-10">
        <div class="flex items-center gap-3 mb-6 text-white px-2">
            <a href="profile.php" class="bg-white/20 hover:bg-white/30 backdrop-blur-md p-2 rounded-xl transition text-white">
                <i class="ph-bold ph-arrow-left text-lg"></i>
            </a>
            <div>
                <h1 class="text-3xl font-bold font-heading">Book Tanker</h1>
                <p class="opacity-90 text-sm mt-1">Get large volume water delivery</p>
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow-xl shadow-slate-200 border border-slate-100 overflow-hidden">
            <!-- Header Accent -->
            <div class="h-2 w-full bg-gradient-to-r from-cyan-500 to-blue-500"></div>

            <form action="../../backend/controllers/place_order_process.php" method="POST" id="orderForm" class="p-8 space-y-6">
                <input type="hidden" name="order_type" value="tanker">

                <!-- Product Summary Card -->
                <div class="bg-cyan-50/50 border border-cyan-100 rounded-2xl p-4 flex gap-4 items-center">
                    <div class="w-14 h-14 bg-cyan-100 text-cyan-600 rounded-xl flex items-center justify-center text-3xl">
                        <i class="ph-fill ph-truck"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-800 text-base">Bulk Water Tanker Delivery</h4>
                        <p class="text-xs text-slate-500">₹<?php echo number_format($tankerPrice, 2); ?> per Liter • High-capacity fast filling tankers</p>
                    </div>
                </div>

                <!-- Tanker Capacity & Price Block -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Tanker Capacity</label>
                        <select name="tanker_size" id="tanker_size" onchange="calculatePrice()" class="w-full p-3.5 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-cyan-500 focus:bg-white transition-all font-bold text-slate-800" required>
                            <option value="1000">1,000 Liters (₹<?php echo number_format(1000 * $tankerPrice); ?>)</option>
                            <option value="2000" selected>2,000 Liters (₹<?php echo number_format(2000 * $tankerPrice); ?>)</option>
                            <option value="5000">5,000 Liters (₹<?php echo number_format(5000 * $tankerPrice); ?>)</option>
                            <option value="10000">10,000 Liters (₹<?php echo number_format(10000 * $tankerPrice); ?>)</option>
                        </select>
                    </div>
                    <div class="bg-slate-50 border border-slate-100 rounded-xl p-4 flex flex-col justify-center text-right">
                        <span class="text-xs font-bold text-slate-400 uppercase">Total Amount</span>
                        <span class="text-2xl font-black text-cyan-600 mt-1" id="total-price">₹<?php echo number_format(2000 * $tankerPrice, 2); ?></span>
                    </div>
                </div>

                <!-- Delivery Details -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Delivery Date</label>
                        <input type="date" name="delivery_date" min="<?php echo date('Y-m-d'); ?>" value="<?php echo date('Y-m-d'); ?>" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-cyan-500 focus:bg-white transition-all font-semibold text-slate-700" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Time Slot</label>
                        <select name="time_slot" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-cyan-500 focus:bg-white transition-all font-semibold text-slate-700" required>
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
                        <input type="text" name="street" value="<?php echo htmlspecialchars($street); ?>" class="w-full p-3.5 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-cyan-500 focus:bg-white transition-all text-sm" placeholder="Flat No., Building, Street Name" required>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Area / Locality</label>
                            <input type="text" name="area" value="<?php echo htmlspecialchars($area); ?>" class="w-full p-3.5 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-cyan-500 focus:bg-white transition-all text-sm" placeholder="e.g. Salt Lake" required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">City</label>
                            <input type="text" name="city" value="<?php echo htmlspecialchars($city); ?>" class="w-full p-3.5 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-cyan-500 focus:bg-white transition-all text-sm" placeholder="e.g. Kolkata" required>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Pincode</label>
                        <input type="text" name="pincode" value="<?php echo htmlspecialchars($pincode); ?>" class="w-full p-3.5 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-cyan-500 focus:bg-white transition-all text-sm" placeholder="e.g. 700091" required>
                    </div>
                </div>

                <!-- Payment Method -->
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Payment Method</label>
                    <div class="grid grid-cols-2 gap-4">
                        <label class="flex items-center gap-3 p-4 border-2 border-cyan-500 bg-cyan-50/30 rounded-2xl cursor-pointer relative transition-all" id="label-cod">
                            <input type="radio" name="payment_mode" value="Cash on Delivery" checked onclick="selectPayment('cod')" class="accent-cyan-600">
                            <div class="text-left">
                                <h5 class="font-bold text-slate-800 text-sm">Cash on Delivery</h5>
                                <p class="text-[10px] text-slate-500">Pay with Cash on Delivery</p>
                            </div>
                        </label>
                        <label class="flex items-center gap-3 p-4 border border-slate-200 rounded-2xl cursor-pointer relative hover:border-cyan-300 transition-all opacity-80" id="label-online">
                            <input type="radio" name="payment_mode" value="UPI / Online Payment" onclick="selectPayment('online')" class="accent-cyan-600">
                            <div class="text-left">
                                <h5 class="font-bold text-slate-800 text-sm">UPI / Online Payment</h5>
                                <p class="text-[10px] text-slate-500">Pay via UPI, Cards, NetBanking</p>
                            </div>
                        </label>
                    </div>
                </div>

                <button type="submit" class="w-full bg-cyan-600 hover:bg-cyan-700 text-white font-bold py-4 rounded-2xl shadow-lg shadow-cyan-500/20 hover:-translate-y-0.5 transition-all flex items-center justify-center gap-2 mt-4 text-base active:scale-[0.98]">
                    <span>Confirm Order</span>
                    <i class="ph-bold ph-check-circle text-lg"></i>
                </button>
            </form>
        </div>
    </div>
</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    function calculatePrice() {
        const size = parseInt(document.getElementById('tanker_size').value) || 2000;
        const total = size * <?php echo $tankerPrice; ?>;
        document.getElementById('total-price').innerText = '₹' + total.toFixed(2);
    }

    function selectPayment(mode) {
        const codLabel = document.getElementById('label-cod');
        const onlineLabel = document.getElementById('label-online');

        if (mode === 'cod') {
            codLabel.classList.add('border-cyan-500', 'bg-cyan-50/30');
            codLabel.classList.remove('border-slate-200', 'opacity-80');
            
            onlineLabel.classList.add('border-slate-200', 'opacity-80');
            onlineLabel.classList.remove('border-cyan-500', 'bg-cyan-50/30');
        } else {
            onlineLabel.classList.add('border-cyan-500', 'bg-cyan-50/30');
            onlineLabel.classList.remove('border-slate-200', 'opacity-80');
            
            codLabel.classList.add('border-slate-200', 'opacity-80');
            codLabel.classList.remove('border-cyan-500', 'bg-cyan-50/30');
        }
    }

    document.getElementById('orderForm').addEventListener('submit', function(e) {
        const paymentMode = document.querySelector('input[name="payment_mode"]:checked').value;
        if (paymentMode === 'UPI / Online Payment') {
            e.preventDefault();
            
            const size = parseInt(document.getElementById('tanker_size').value) || 2000;
            const amount = size * <?php echo $tankerPrice; ?> * 100; // in paisa (₹<?php echo $tankerPrice; ?> per Liter)
            
            const options = {
                "key": <?php echo json_encode(defined('RAZORPAY_KEY_ID') ? RAZORPAY_KEY_ID : ''); ?>,
                "amount": amount,
                "currency": "INR",
                "name": "Drishti Aqua",
                "description": "Payment for Water Tanker Delivery",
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
                    "color": "#0891b2"
                }
            };
            const rzp = new Razorpay(options);
            rzp.open();
        }
    });
</script>

<?php include '../includes/footer.php'; ?>
