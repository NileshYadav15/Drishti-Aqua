<?php
// frontend/user/profile.php

// Controller include karna taaki saari queries aur functions load ho jayein
require_once '../../backend/controllers/profile_controller.php';

// HEADER INCLUDE
$path = "../";
include '../includes/header.php';
?>

<div class="bg-slate-50 min-h-screen py-10 px-4 relative">
    
    <div class="absolute top-0 left-0 w-full h-56 bg-brand-600 rounded-b-[2.5rem]"></div>

    <div class="max-w-6xl mx-auto relative z-10">
        
        <div class="flex justify-between items-end mb-8 text-white px-2">
            <div>
                <h1 class="text-3xl font-bold font-heading">My Profile</h1>
                <p class="opacity-90 text-sm mt-1">Manage your account & orders</p>
            </div>
            <a href="../../backend/controllers/logout_process.php" class="bg-white/20 hover:bg-white/30 backdrop-blur-md px-4 py-2 rounded-xl text-sm font-bold transition flex items-center gap-2">
                <i class="ph-bold ph-sign-out"></i> Logout
            </a>
        </div>

        <?php if(isset($_GET['msg'])): ?>
            <?php if($_GET['msg'] == 'order_placed'): ?>
                <div class="bg-green-100 border border-green-200 text-green-800 p-4 rounded-2xl mb-6 flex items-center gap-3 shadow-lg animate-fade-in-down">
                    <i class="ph-fill ph-check-circle text-2xl"></i>
                    <div>
                        <p class="font-bold">Order Placed Successfully!</p>
                        <p class="text-xs">Your delivery partner will contact you soon.</p>
                    </div>
                </div>
            <?php elseif($_GET['msg'] == 'feedback_saved'): ?>
                <div class="bg-green-100 border border-green-200 text-green-800 p-4 rounded-2xl mb-6 flex items-center gap-3 shadow-lg animate-fade-in-down">
                    <i class="ph-fill ph-star text-2xl text-yellow-500"></i>
                    <div>
                        <p class="font-bold">Feedback Submitted!</p>
                        <p class="text-xs">Thank you for rating your order.</p>
                    </div>
                </div>
            <?php elseif($_GET['msg'] == 'already_rated'): ?>
                <div class="bg-blue-100 border border-blue-200 text-blue-800 p-4 rounded-2xl mb-6 flex items-center gap-3 shadow-lg animate-fade-in-down">
                    <i class="ph-fill ph-info text-2xl"></i>
                    <div>
                        <p class="font-bold">Already Rated</p>
                        <p class="text-xs">You have already submitted feedback for this order.</p>
                    </div>
                </div>
            <?php elseif($_GET['msg'] == 'profile_updated'): ?>
                <div class="bg-green-100 border border-green-200 text-green-800 p-4 rounded-2xl mb-6 flex items-center gap-3 shadow-lg animate-fade-in-down">
                    <i class="ph-fill ph-check-circle text-2xl"></i>
                    <div>
                        <p class="font-bold">Profile Updated Successfully!</p>
                        <p class="text-xs">Your address details have been updated.</p>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <div class="lg:col-span-1 space-y-6">
                
                <div class="bg-white p-6 rounded-3xl shadow-xl shadow-slate-200 text-center relative pt-14 border border-slate-100">
                    <div class="absolute -top-10 left-1/2 -translate-x-1/2 w-24 h-24 bg-white rounded-full p-1 shadow-lg">
                        <div class="w-full h-full bg-brand-100 rounded-full flex items-center justify-center text-brand-600 text-3xl font-bold border-4 border-brand-50">
                            <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                        </div>
                    </div>
                    
                    <h2 class="text-xl font-bold text-slate-800"><?php echo htmlspecialchars($user['name']); ?></h2>
                    <p class="text-slate-500 text-xs mb-6"><?php echo htmlspecialchars($user['email']); ?></p>
                    
                    <div class="bg-orange-50 border border-orange-100 rounded-xl p-4 mb-6">
                        <p class="text-xs font-bold text-orange-400 uppercase tracking-wider mb-1">Jars to Return</p>
                        <div class="flex items-center justify-center gap-2">
                            <i class="ph-fill ph-recycle text-orange-500 text-2xl"></i>
                            <span class="text-3xl font-black text-slate-800"><?php echo $jars_holding; ?></span>
                            <span class="text-xs text-slate-400 font-bold mt-2">Qty</span>
                        </div>
                        <p class="text-[10px] text-slate-400 mt-2">Please return these empty jars on next delivery.</p>
                    </div>

                    <div class="text-left text-sm">
                        <div class="flex justify-between items-center mb-1">
                            <span class="text-slate-400">Address</span>
                            <button onclick="toggleModal('editModal')" class="text-brand-600 text-xs font-bold hover:underline">Edit</button>
                        </div>
                        <p class="text-slate-700 font-medium leading-relaxed bg-slate-50 p-3 rounded-xl border border-slate-100">
                            <?php 
                            if (empty($street) && empty($area) && empty($city) && empty($pincode)) {
                                echo '<span class="text-slate-400 italic">Address Not Set</span>';
                            } else {
                                $address_parts = array_filter([$street, $area, $city]);
                                $addr_str = implode(', ', $address_parts);
                                if (!empty($pincode)) {
                                    $addr_str .= ($addr_str ? ' - ' : '') . $pincode;
                                }
                                echo htmlspecialchars($addr_str);
                            }
                            ?>
                        </p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-6">
                
                <div class="bg-white p-6 rounded-3xl shadow-lg shadow-brand-100 border border-brand-100 flex flex-col sm:flex-row items-center justify-between gap-6 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-brand-50 rounded-full blur-2xl -mr-10 -mt-10"></div>
                    <div class="flex items-center gap-4 relative z-10">
                        <div class="w-12 h-12 bg-brand-100 text-brand-600 rounded-2xl flex items-center justify-center">
                            <i class="ph-fill ph-drop text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-lg text-slate-800">Need Water?</h3>
                            <p class="text-slate-500 text-sm">Place a new order instantly.</p>
                        </div>
                    </div>
                    <button onclick="toggleModal('orderChoiceModal')" class="w-full sm:w-auto px-6 py-3 bg-brand-600 hover:bg-brand-700 text-white font-bold rounded-xl shadow-lg shadow-brand-200 hover:-translate-y-1 transition-all flex items-center justify-center gap-2 relative z-10">
                        <span>Book Now</span>
                        <i class="ph-bold ph-plus-circle"></i>
                    </button>
                </div>

                <div class="bg-white p-8 rounded-3xl shadow-xl shadow-slate-200 border border-slate-100 min-h-[400px]">
                    <h3 class="font-bold text-lg text-slate-800 mb-6 flex items-center gap-2">
                        <i class="ph-fill ph-clock-counter-clockwise text-slate-400"></i> Recent Orders
                    </h3>

                    <?php if(empty($orders)): ?>
                        <div class="text-center py-12">
                            <div class="inline-flex p-4 bg-slate-50 rounded-full text-slate-300 mb-3">
                                <i class="ph-fill ph-receipt text-4xl"></i>
                            </div>
                            <p class="text-slate-500 font-medium">No orders yet.</p>
                        </div>
                    <?php else: ?>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-slate-50/50 text-slate-400 font-bold text-xs uppercase tracking-wider">
                                    <tr>
                                        <th class="p-4 rounded-l-xl">ID</th>
                                        <th class="p-4">Item & Quantity</th>
                                        <th class="p-4">Status</th>
                                        <th class="p-4 text-right rounded-r-xl">Price</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-50">
                                    <?php foreach($orders as $order): ?>
                                    <tr class="hover:bg-slate-50/50 transition-colors">
                                        <td class="p-4 font-bold text-slate-700">#<?php echo str_pad($order['id'], 4, '0', STR_PAD_LEFT); ?></td>
                                        
                                        <td class="p-4">
                                            <div class="flex flex-col">
                                                <?php 
                                                    $item_name = $order['item_name'];
                                                    if(strpos($item_name, 'Tanker') !== false) {
                                                        echo "<span class='font-bold text-slate-800 text-base'>$item_name</span>";
                                                        echo "<span class='text-xs text-cyan-600 font-bold'>Bulk Order</span>";
                                                    } else {
                                                        echo "<span class='font-bold text-slate-800'>$item_name</span>";
                                                        echo "<span class='text-xs text-brand-600 font-bold bg-brand-50 px-2 py-0.5 rounded-md w-fit mt-1'>Qty: " . $order['quantity'] . "</span>";
                                                    }
                                                ?>
                                            </div>
                                            <div class="text-[10px] text-slate-400 mt-1">
                                                <?php echo date("d M, Y • h:i A", strtotime($order['delivery_date'] ?? $order['created_at'])); ?>
                                            </div>
                                        </td>

                                        <td class="p-4">
                                            <div class="flex flex-col items-start gap-1.5">
                                                <div class="flex items-center gap-2">
                                                    <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wide <?php echo getStatusClass($order['status']); ?>">
                                                        <?php echo $order['status']; ?>
                                                    </span>
                                                    
                                                    <?php if(strtolower($order['status']) == 'delivered'): ?>
                                                         <?php if(!empty($order['feedback_id'])): ?>
                                                             <span class="bg-slate-100 text-slate-500 text-[10px] font-bold px-2.5 py-1 rounded-full border border-slate-200 flex items-center gap-1">
                                                                 ✓ Rated
                                                             </span>
                                                         <?php else: ?>
                                                             <button onclick="openFeedbackModal(<?php echo $order['id']; ?>)" class="bg-amber-400 hover:bg-amber-500 text-amber-900 text-[10px] font-bold px-2.5 py-1 rounded-full shadow-sm transition flex items-center gap-1 border border-amber-500">
                                                                 ⭐ Rate
                                                             </button>
                                                         <?php endif; ?>
                                                    <?php endif; ?>
                                                </div>

                                                <div class="text-[10px] text-slate-400 pl-1 font-medium">
                                                    <?php echo isset($order['payment_mode']) ? $order['payment_mode'] : 'Cash on Delivery'; ?>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="p-4 text-right font-black text-slate-700 text-base">₹<?php echo $order['total_price']; ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="orderChoiceModal" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4 transition-all">
    <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl p-8 relative animate-fade-in-up">
        <button onclick="toggleModal('orderChoiceModal')" class="absolute top-4 right-4 text-slate-400 hover:text-red-500 transition-colors p-2"><i class="ph-bold ph-x text-xl"></i></button>
        <div class="text-center mb-8">
            <h3 class="text-2xl font-bold text-slate-800">Start New Order</h3>
            <p class="text-slate-500 text-sm">Select delivery type</p>
        </div>
        <div class="grid grid-cols-1 gap-4">
            <a href="order_jar.php" class="group flex items-center gap-4 p-4 border-2 border-brand-100 rounded-2xl hover:border-brand-500 hover:bg-brand-50 transition-all cursor-pointer">
                <div class="w-14 h-14 bg-brand-100 text-brand-600 rounded-xl flex items-center justify-center text-3xl group-hover:scale-110 transition-transform"><i class="ph-fill ph-drop"></i></div>
                <div class="text-left"><h4 class="font-bold text-slate-800 group-hover:text-brand-700">20L Water Jar</h4><p class="text-xs text-slate-500">For Home & Office</p></div>
                <div class="ml-auto text-brand-400 group-hover:text-brand-600"><i class="ph-bold ph-caret-right text-xl"></i></div>
            </a>
            <a href="order_tanker.php" class="group flex items-center gap-4 p-4 border-2 border-slate-100 rounded-2xl hover:border-cyan-500 hover:bg-cyan-50 transition-all cursor-pointer">
                <div class="w-14 h-14 bg-cyan-100 text-cyan-600 rounded-xl flex items-center justify-center text-3xl group-hover:scale-110 transition-transform"><i class="ph-fill ph-truck"></i></div>
                <div class="text-left"><h4 class="font-bold text-slate-800 group-hover:text-cyan-700">Water Tanker</h4><p class="text-xs text-slate-500">Bulk Supply (1000L+)</p></div>
                <div class="ml-auto text-slate-300 group-hover:text-cyan-600"><i class="ph-bold ph-caret-right text-xl"></i></div>
            </a>
        </div>
    </div>
</div>

<div id="editModal" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-lg rounded-3xl shadow-2xl p-8 relative animate-fade-in-up max-h-[90vh] overflow-y-auto">
        <button onclick="toggleModal('editModal')" class="absolute top-4 right-4 text-slate-400 hover:text-red-500"><i class="ph-bold ph-x text-xl"></i></button>
        <h3 class="text-xl font-bold text-slate-800 mb-6 border-b pb-2">Update Address</h3>
        <form action="../../backend/controllers/update_profile_process.php" method="POST" class="space-y-4">
            <input type="hidden" name="name" value="<?php echo htmlspecialchars($user['name']); ?>">
            <input type="hidden" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>">
            <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Street / Building</label><input type="text" name="street" value="<?php echo htmlspecialchars($street); ?>" placeholder="Flat No., Building, Street Name" class="w-full p-3 bg-slate-50 border rounded-xl outline-none focus:ring-2 focus:ring-brand-500"></div>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Area</label><input type="text" name="area" value="<?php echo htmlspecialchars($area); ?>" placeholder="e.g. Salt Lake" class="w-full p-3 bg-slate-50 border rounded-xl outline-none focus:ring-2 focus:ring-brand-500"></div>
                <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">City</label><input type="text" name="city" value="<?php echo htmlspecialchars($city); ?>" placeholder="e.g. Kolkata" class="w-full p-3 bg-slate-50 border rounded-xl outline-none focus:ring-2 focus:ring-brand-500"></div>
            </div>
            <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Pincode</label><input type="text" name="pincode" value="<?php echo htmlspecialchars($pincode); ?>" placeholder="e.g. 700091" class="w-full p-3 bg-slate-50 border rounded-xl outline-none focus:ring-2 focus:ring-brand-500"></div>
            <button type="submit" class="w-full bg-brand-600 hover:bg-brand-700 text-white font-bold py-3 rounded-xl mt-4 shadow-lg transition-all">Save Details</button>
        </form>
    </div>
</div>

<div id="feedbackModal" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4 transition-all">
    <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl p-8 relative animate-fade-in-up">
        <button onclick="toggleModal('feedbackModal')" class="absolute top-4 right-4 text-slate-400 hover:text-red-500 transition-colors p-2"><i class="ph-bold ph-x text-xl"></i></button>
        <div class="text-center mb-6">
            <div class="text-4xl mb-2">🚚💧</div>
            <h3 class="text-2xl font-bold text-slate-800">Rate Your Order</h3>
            <p class="text-slate-500 text-sm">How was the delivery and water quality?</p>
        </div>
        
        <form action="../../backend/controllers/submit_feedback_process.php" method="POST" class="space-y-4">
            <input type="hidden" name="order_id" id="feedback_order_id">
            
            <select name="rating" class="w-full p-3 border-2 border-amber-200 rounded-xl outline-none focus:ring-2 focus:ring-amber-400 focus:border-amber-400 text-lg font-bold text-slate-700 text-center cursor-pointer bg-amber-50" required>
                <option value="" disabled selected>Tap to Select Rating</option>
                <option value="5">⭐⭐⭐⭐⭐ (Excellent)</option>
                <option value="4">⭐⭐⭐⭐ (Good)</option>
                <option value="3">⭐⭐⭐ (Average)</option>
                <option value="2">⭐⭐ (Poor)</option>
                <option value="1">⭐ (Very Bad)</option>
            </select>

            <textarea name="comment" rows="3" class="w-full p-3 bg-slate-50 border rounded-xl outline-none focus:ring-2 focus:ring-brand-500 text-sm resize-none" placeholder="Write your review here... (Optional)"></textarea>
            
            <button type="submit" class="w-full bg-brand-600 hover:bg-brand-700 text-white font-bold py-3 rounded-xl mt-4 shadow-lg transition-all">Submit Feedback</button>
        </form>
    </div>
</div>

<script>
    function toggleModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal.classList.contains('hidden')) {
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden'; 
        } else {
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }
    }

    function openFeedbackModal(orderId) {
        document.getElementById('feedback_order_id').value = orderId;
        toggleModal('feedbackModal');
    }
</script>

<?php include '../includes/footer.php'; ?>