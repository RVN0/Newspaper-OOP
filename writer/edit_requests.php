<?php require_once 'classloader.php'; ?>

<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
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
  </head>
  <body class="bg-gradient-to-b from-blue-50 to-white min-h-screen">
    <?php include 'includes/navbar.php'; ?>
    <main class="container mx-auto px-6 py-10 max-w-4xl">
      <h1 class="text-3xl md:text-4xl font-extrabold text-brand-green text-center mb-8">Edit Requests</h1>
      <p class="text-gray-600 text-center mb-8">Manage requests for edit access to your articles</p>
      
      <?php $editRequests = $editRequestObj->getEditRequestsForAuthor($_SESSION['user_id'], 'pending'); ?>
      
      <?php if (empty($editRequests)) { ?>
        <div class="text-center py-12">
          <div class="text-gray-400 text-6xl mb-4">📝</div>
          <h3 class="text-xl font-semibold text-gray-600 mb-2">No Pending Requests</h3>
          <p class="text-gray-500">You don't have any pending edit requests at the moment.</p>
        </div>
      <?php } else { ?>
        <section class="space-y-6">
          <?php foreach ($editRequests as $request) { ?>
            <div class="bg-white rounded-lg shadow p-6">
              <div class="flex justify-between items-start mb-4">
                <div>
                  <h3 class="text-xl font-bold text-gray-900 mb-2"><?php echo htmlspecialchars($request['article_title']); ?></h3>
                  <p class="text-sm text-gray-600">
                    <span class="font-medium">Requested by:</span> <?php echo htmlspecialchars($request['requester_username']); ?> · 
                    <time datetime="<?php echo htmlspecialchars($request['created_at']); ?>"><?php echo date('F j, Y g:i A', strtotime($request['created_at'])); ?></time>
                  </p>
                </div>
                <span class="inline-block bg-yellow-100 text-yellow-800 text-xs font-semibold px-2 py-1 rounded-full uppercase tracking-wide">
                  Pending
                </span>
              </div>
              
              <?php if (!empty($request['article_image'])) { ?>
                <div class="mb-4">
                  <img src="../<?php echo htmlspecialchars($request['article_image']); ?>" alt="<?php echo htmlspecialchars($request['article_title']); ?>" class="w-full h-48 object-cover rounded-lg">
                </div>
              <?php } ?>
              
              <p class="text-gray-800 whitespace-pre-line mb-4 text-sm"><?php echo nl2br(htmlspecialchars($request['article_content'])); ?></p>
              
              <?php if (!empty($request['message'])) { ?>
                <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-4">
                  <h4 class="text-sm font-medium text-blue-800 mb-1">Message from requester:</h4>
                  <p class="text-sm text-blue-700"><?php echo nl2br(htmlspecialchars($request['message'])); ?></p>
                </div>
              <?php } ?>
              
              <div class="flex gap-3">
                <button class="acceptRequestBtn inline-block px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition" 
                        data-request-id="<?php echo $request['request_id']; ?>"
                        data-requester="<?php echo htmlspecialchars($request['requester_username']); ?>"
                        data-article="<?php echo htmlspecialchars($request['article_title']); ?>">
                  Accept Request
                </button>
                <button class="rejectRequestBtn inline-block px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition" 
                        data-request-id="<?php echo $request['request_id']; ?>"
                        data-requester="<?php echo htmlspecialchars($request['requester_username']); ?>"
                        data-article="<?php echo htmlspecialchars($request['article_title']); ?>">
                  Reject Request
                </button>
              </div>
            </div>
          <?php } ?>
        </section>
      <?php } ?>
    </main>

    <script>
      $(document).ready(function() {
        // Handle accept request
        $('.acceptRequestBtn').on('click', function() {
          var requestId = $(this).data('request-id');
          var requester = $(this).data('requester');
          var article = $(this).data('article');
          
          if (confirm(`Are you sure you want to grant edit access to "${article}" to ${requester}?`)) {
            $.ajax({
              type: "POST",
              url: "core/handleForms.php",
              data: {
                request_id: requestId,
                action: 'accept_request'
              },
              success: function(response) {
                if (response.trim() === 'success') {
                  alert('Edit access granted successfully!');
                  location.reload();
                } else {
                  alert('Failed to grant edit access: ' + response);
                }
              },
              error: function() {
                alert('An error occurred while processing the request.');
              }
            });
          }
        });
        
        // Handle reject request
        $('.rejectRequestBtn').on('click', function() {
          var requestId = $(this).data('request-id');
          var requester = $(this).data('requester');
          var article = $(this).data('article');
          
          if (confirm(`Are you sure you want to reject the edit request for "${article}" from ${requester}?`)) {
            $.ajax({
              type: "POST",
              url: "core/handleForms.php",
              data: {
                request_id: requestId,
                action: 'reject_request'
              },
              success: function(response) {
                if (response.trim() === 'success') {
                  alert('Edit request rejected successfully!');
                  location.reload();
                } else {
                  alert('Failed to reject edit request: ' + response);
                }
              },
              error: function() {
                alert('An error occurred while processing the request.');
              }
            });
          }
        });
      });
    </script>
  </body>
</html>
