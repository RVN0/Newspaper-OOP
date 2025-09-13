<?php require_once 'classloader.php'; ?>

<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

if ($userObj->isAdmin()) {
  header("Location: ../admin/index.php");
}  
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brand: {
              green: '#355E3B',
              blue: '#6CCFF6',
              orange: '#FF8C42'
            }
          }
        }
      }
    }
  </script>
  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
  <title>Notifications</title>
</head>
<body class="bg-gradient-to-b from-blue-50 to-white min-h-screen">
  <?php include 'includes/navbar.php'; ?>
  
  <main class="container mx-auto px-6 py-10 max-w-4xl">
    <div class="flex justify-between items-center mb-8">
      <h1 class="text-3xl md:text-4xl font-extrabold text-brand-green">Notifications</h1>
      <button id="markAllRead" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">Mark All as Read</button>
    </div>

    <?php 
    $notifications = $notificationObj->getUserNotifications($_SESSION['user_id']);
    if (!empty($notifications)): 
    ?>
      <div class="space-y-4">
        <?php foreach ($notifications as $notification): ?>
          <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition <?php echo $notification['is_read'] == 0 ? 'border-l-4 border-yellow-500' : ''; ?>">
            <div class="flex justify-between items-start">
              <div class="flex-1">
                <div class="flex items-center space-x-2 mb-2">
                  <?php if ($notification['type'] == 'warning'): ?>
                    <span class="text-yellow-500 text-xl">⚠️</span>
                  <?php elseif ($notification['type'] == 'error'): ?>
                    <span class="text-red-500 text-xl">❌</span>
                  <?php elseif ($notification['type'] == 'success'): ?>
                    <span class="text-green-500 text-xl">✅</span>
                  <?php else: ?>
                    <span class="text-blue-500 text-xl">ℹ️</span>
                  <?php endif; ?>
                  <span class="text-sm text-gray-500">
                    <?php echo date('F j, Y \a\t g:i A', strtotime($notification['created_at'])); ?>
                  </span>
                  <?php if ($notification['is_read'] == 0): ?>
                    <span class="inline-block bg-yellow-500 text-white text-xs font-semibold px-2 py-1 rounded-full">New</span>
                  <?php endif; ?>
                </div>
                <p class="text-gray-800"><?php echo htmlspecialchars($notification['message']); ?></p>
              </div>
              <div class="flex space-x-2 ml-4">
                <?php if ($notification['is_read'] == 0): ?>
                  <button class="mark-read-btn px-3 py-1 bg-blue-600 text-white text-sm rounded hover:bg-blue-700 transition" data-id="<?php echo $notification['notification_id']; ?>">Mark Read</button>
                <?php endif; ?>
                <button class="delete-notification-btn px-3 py-1 bg-red-600 text-white text-sm rounded hover:bg-red-700 transition" data-id="<?php echo $notification['notification_id']; ?>">Delete</button>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="bg-white rounded-lg shadow p-8 text-center">
        <div class="text-gray-400 text-6xl mb-4">📭</div>
        <h3 class="text-xl font-semibold text-gray-600 mb-2">No notifications</h3>
        <p class="text-gray-500">You don't have any notifications at the moment.</p>
      </div>
    <?php endif; ?>
  </main>

  <script>
    $(document).ready(function() {
      $('.mark-read-btn').on('click', function() {
        var notificationId = $(this).data('id');
        var button = $(this);
        
        $.ajax({
          type: 'POST',
          url: 'core/handleForms.php',
          data: {
            markNotificationRead: 1,
            notification_id: notificationId
          },
          success: function(response) {
            if (response) {
              button.closest('.bg-white').removeClass('border-l-4 border-yellow-500');
              button.siblings('.delete-notification-btn').before('<span class="inline-block bg-gray-500 text-white text-xs font-semibold px-2 py-1 rounded-full">Read</span>');
              button.remove();
              location.reload();
            }
          }
        });
      });

      $('.delete-notification-btn').on('click', function() {
        var notificationId = $(this).data('id');
        var notificationDiv = $(this).closest('.bg-white');
        
        if (confirm('Are you sure you want to delete this notification?')) {
          $.ajax({
            type: 'POST',
            url: 'core/handleForms.php',
            data: {
              deleteNotification: 1,
              notification_id: notificationId
            },
            success: function(response) {
              if (response) {
                notificationDiv.fadeOut();
              }
            }
          });
        }
      });

      $('#markAllRead').on('click', function() {
        if (confirm('Mark all notifications as read?')) {
          $.ajax({
            type: 'POST',
            url: 'core/handleForms.php',
            data: {
              markAllNotificationsRead: 1
            },
            success: function(response) {
              if (response) {
                location.reload();
              }
            }
          });
        }
      });
    });
  </script>
</body>
</html>
