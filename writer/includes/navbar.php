<nav class="text-white shadow-md" style="background: linear-gradient(90deg, #355E3B, #6CCFF6);">
  <div class="container mx-auto flex items-center justify-between px-6 py-4">
    <a href="index.php" class="flex items-center space-x-2 text-xl font-extrabold tracking-wide hover:opacity-90 transition text-white hover:text-white">
      <span class="text-2xl">✏️</span>
      <span>Writer Panel</span>
    </a>
    <div class="flex space-x-3">
      <a href="index.php" class="px-4 py-2 rounded-md bg-orange-500 hover:bg-orange-600 transition font-semibold text-white hover:text-white">Home</a>
      <a href="articles_submitted.php" class="px-4 py-2 rounded-md bg-sky-500 hover:bg-sky-600 transition font-semibold text-white hover:text-white">My Articles</a>
      <a href="shared_articles.php" class="px-4 py-2 rounded-md bg-green-500 hover:bg-green-600 transition font-semibold text-white hover:text-white">Shared Articles</a>
      <a href="edit_requests.php" class="px-4 py-2 rounded-md bg-purple-500 hover:bg-purple-600 transition font-semibold text-white hover:text-white relative">
        Edit Requests
        <?php if (isset($editRequestObj) && count($editRequestObj->getEditRequestsForAuthor($_SESSION['user_id'], 'pending')) > 0): ?>
          <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center"><?php echo count($editRequestObj->getEditRequestsForAuthor($_SESSION['user_id'], 'pending')); ?></span>
        <?php endif; ?>
      </a>
      <a href="notifications.php" class="px-4 py-2 rounded-md bg-yellow-500 hover:bg-yellow-600 transition font-semibold text-white hover:text-white relative">
        Notifications
        <?php if (isset($notificationObj) && $notificationObj->getUnreadCount($_SESSION['user_id']) > 0): ?>
          <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center"><?php echo $notificationObj->getUnreadCount($_SESSION['user_id']); ?></span>
        <?php endif; ?>
      </a>
      <a href="core/handleForms.php?logoutUserBtn=1" class="px-4 py-2 rounded-md bg-gray-800 hover:bg-gray-900 transition font-semibold text-white hover:text-white">Logout</a>
    </div>
  </div>
</nav>