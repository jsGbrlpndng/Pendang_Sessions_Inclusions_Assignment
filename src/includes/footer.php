<footer class="bg-[#30442B] text-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
      <!-- Brand -->
      <div class="col-span-1">
        <h3 class="font-outfit text-2xl font-bold mb-4">Coffee St.</h3>
        <p class="text-gray-300">Your premium coffee destination, serving artisanal brews and unforgettable moments.</p>
      </div>

      <!-- Quick Links -->
      <div class="col-span-1">
        <h4 class="font-bold mb-4">Quick Links</h4>
        <ul class="space-y-2">
      <li><a href="/Pendang_Assignment_Sessions_Inclusions/public/index.php"
              class="text-gray-300 hover:text-white transition-colors duration-200">Home</a></li>
      <li><a href="/Pendang_Assignment_Sessions_Inclusions/public/pages/products.php"
              class="text-gray-300 hover:text-white transition-colors duration-200">Menu</a></li>
      <li><a href="/Pendang_Assignment_Sessions_Inclusions/public/pages/about.php"
              class="text-gray-300 hover:text-white transition-colors duration-200">About</a></li>
      <li><a href="/Pendang_Assignment_Sessions_Inclusions/public/pages/contact.php"
              class="text-gray-300 hover:text-white transition-colors duration-200">Contact</a></li>
        </ul>
      </div>

      <!-- Contact Info -->
      <div class="col-span-1">
        <h4 class="font-bold mb-4">Contact Us</h4>
        <ul class="space-y-2 text-gray-300">
          <li>123 Coffee Street</li>
          <li>City, State 12345</li>
          <li>Phone: (123) 456-7890</li>
          <li>Email: info@coffeest.com</li>
        </ul>
      </div>

      <!-- Hours -->
      <div class="col-span-1">
        <h4 class="font-bold mb-4">Opening Hours</h4>
        <ul class="space-y-2 text-gray-300">
          <li>Monday - Friday: 7:00 AM - 8:00 PM</li>
          <li>Saturday: 8:00 AM - 9:00 PM</li>
          <li>Sunday: 8:00 AM - 7:00 PM</li>
        </ul>
      </div>
    </div>

    <!-- Bottom Bar -->
    <div class="border-t border-gray-700 mt-12 pt-8 text-center text-gray-300">
      <p>&copy; <?php echo date('Y'); ?> Coffee St. All rights reserved.</p>
    </div>
  </div>
</footer>

<!-- Set user login state for JavaScript -->
<script>
  window.user = <?php echo json_encode([
    'isLoggedIn' => isLoggedIn(),
    'id' => isLoggedIn() ? getUserId() : null,
    'email' => isLoggedIn() ? getUserEmail() : null,
    'first_name' => isLoggedIn() ? getUserFirstName() : null,
    'full_name' => isLoggedIn() ? getUserFullName() : null
  ]); ?>;
</script>

<script src="/Pendang_Assignment_Sessions_Inclusions/src/resources/js/toast.js" defer></script>
<script src="/Pendang_Assignment_Sessions_Inclusions/src/resources/js/app.js" defer></script>
<script src="/Pendang_Assignment_Sessions_Inclusions/src/resources/js/auth.js" defer></script>
<script src="/Pendang_Assignment_Sessions_Inclusions/src/resources/js/cart-handler.js" defer></script>

<?php include BASE_PATH . '/src/components/auth-modals.php'; ?>